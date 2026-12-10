<?php

namespace App\Http\Controllers;

use App\Http\Requests\Workforce\WorkforceActionRequest;
use App\Http\Resources\TaiNguyenYeuCauNhanSu;
use App\Models\NhatKyHoatDong;
use App\Models\YeuCauNghiPhep;
use App\Models\YeuCauDoiCa;
use App\Models\CuaHang;
use App\Models\LichLamViec;
use App\Policies\ChinhSachYeuCauNhanSu;
use App\Services\XuLyYeuCauNhanSu;
use App\Support\CotNghiepVu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\CarbonImmutable;

abstract class DieuKhienYeuCauNhanSu
{
    protected const MODEL = YeuCauNghiPhep::class;

    public function __construct(protected XuLyYeuCauNhanSu $service, private ChinhSachYeuCauNhanSu $policy) {}

    public function index(Request $request)
    {
        $leave = static::MODEL === YeuCauNghiPhep::class;
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'accepted', 'approved', 'rejected', 'declined', 'cancelled'])],
            'store_id' => ['nullable', 'integer', 'min:1'], 'search' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date_format:Y-m-d'], 'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'leave_type' => ['nullable', 'in:annual,sick,personal,unpaid,other'],
            'direction' => ['nullable', 'in:incoming,outgoing'],
            'sort' => ['nullable', 'in:asc,desc'], 'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $user = $request->user();
        $query = $this->policy->scope(static::MODEL::query(), $user)->with($this->relations());
        foreach (['status', 'store_id', ...($leave ? ['leave_type'] : [])] as $field) {
            if (isset($filters[$field])) {
                $query->where(CotNghiepVu::ten($field), $filters[$field]);
            }
        }
        if (isset($filters['start_date'])) {
            $leave ? $query->whereDate('ngay_ket_thuc', '>=', $filters['start_date'])
                : $query->where('created_at', '>=', CarbonImmutable::parse($filters['start_date'], config('attendance.timezone'))->utc());
        }
        if (isset($filters['end_date'])) {
            $leave ? $query->whereDate('ngay_bat_dau', '<=', $filters['end_date'])
                : $query->where('created_at', '<', CarbonImmutable::parse($filters['end_date'], config('attendance.timezone'))->addDay()->utc());
        }
        if (! $leave && $user->isEmployee() && isset($filters['direction'])) {
            $query->where($filters['direction'] === 'incoming' ? 'nhan_vien_nhan_id' : 'nhan_vien_gui_id', $user->employee->id);
        }
        if (isset($filters['search'])) {
            $term = '%'.strtr($filters['search'], ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $person = fn (Builder $employee) => $employee->withTrashed()->where(fn (Builder $name) => $name
                ->whereRaw("ma_nhan_vien LIKE ? ESCAPE '!'", [$term])
                ->orWhereHas('user', fn (Builder $account) => $account->withTrashed()->whereRaw("ten LIKE ? ESCAPE '!'", [$term])));
            $query->where(function (Builder $scope) use ($leave, $person, $term) {
                $scope->whereRaw("ly_do LIKE ? ESCAPE '!'", [$term]);
                if ($leave) {
                    $scope->orWhereHas('employee', $person);
                } else {
                    $scope->orWhereHas('fromEmployee', $person)->orWhereHas('toEmployee', $person);
                }
            });
        }
        $sort = $filters['sort'] ?? 'desc';

        $rows = $query->orderBy('created_at', $sort)->orderBy('id', $sort)
            ->paginate($filters['per_page'] ?? 15)->withQueryString();
        $stores = $user->isEmployee() ? collect() : CuaHang::withTrashed()->when($user->isManager(),
            fn (Builder $stores) => $stores->whereKey($user->employee->cua_hang_id))->orderBy('ten')->get(['id', 'ten']);

        return view('requests.index', compact('rows', 'stores', 'filters', 'leave'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->isEmployee(), 403);

        return view('requests.create', ['leave' => true]);
    }

    public function store(WorkforceActionRequest $request)
    {
        $record = static::MODEL === YeuCauNghiPhep::class
            ? $this->service->leave($request->user(), $request->validated(), $request->ip())
            : $this->service->exchange($request->user(), $request->validated(), $request->ip());

        return redirect()->route($record instanceof YeuCauNghiPhep ? 'leave-requests.index' : 'exchange-requests.index')
            ->with('status', 'Đã gửi yêu cầu.');
    }

    public function show(Request $request, string $record)
    {
        return $this->detail($request, $this->find($request, $record));
    }

    public function decide(WorkforceActionRequest $request, string $record)
    {
        $updated = $this->service->decide($request->user(), $this->find($request, $record), $request->validated(), $request->ip());

        return redirect()->route($updated instanceof YeuCauNghiPhep ? 'leave-requests.show' : 'exchange-requests.show', $updated)
            ->with('status', 'Đã cập nhật yêu cầu.');
    }

    protected function optionsQuery(int $store): Builder
    {
        $now = now(config('attendance.timezone'));

        return LichLamViec::with(['shift', 'employee.user'])->where('cua_hang_id', $store)->where('trang_thai', 'scheduled')
            ->whereNull('gio_vao')->whereNull('gio_ra')->whereDoesntHave('attendance')
            ->whereBetween('ngay_lam_viec', [$now->toDateString(), $now->copy()->addDays(60)->toDateString()])
            ->whereHas('shift', fn ($q) => $q->where('dang_hoat_dong', true)->whereNull('deleted_at')
                ->where(fn ($time) => $time->where('gio_bat_dau', '>', $now->toTimeString())
                    ->orWhere('lich_lam_viec.ngay_lam_viec', '>', $now->toDateString())))
            ->whereHas('employee', fn ($q) => $q->where('dang_hoat_dong', true)->where('cua_hang_id', $store)
                ->whereHas('user', fn ($u) => $u->whereHas('role', fn ($r) => $r->where('slug', 'employee'))))
            ->whereNotExists(fn ($active) => $active->selectRaw('1')->from('yeu_cau_doi_ca')
                ->whereNull('deleted_at')->whereIn('trang_thai', ['pending', 'accepted'])
                ->where(fn ($schedule) => $schedule->whereColumn('lich_lam_viec_id', 'lich_lam_viec.id')
                    ->orWhereColumn('lich_dich_id', 'lich_lam_viec.id')))
            ->orderBy('ngay_lam_viec')->orderBy('id');
    }

    private function find(Request $request, string $key): YeuCauNghiPhep|YeuCauDoiCa
    {
        abort_unless(ctype_digit($key), 404);
        $record = static::MODEL::findOrFail($key);
        abort_unless($this->policy->view($request->user(), $record), 403);

        return $record;
    }

    private function relations(): array
    {
        $people = static::MODEL === YeuCauNghiPhep::class ? ['employee'] : ['fromEmployee', 'toEmployee'];
        $actor = fn ($query) => $query->withTrashed()->select(['id', 'ten']);
        $relations = ['store', 'approvedBy' => $actor];
        foreach ($people as $relation) {
            $relations[$relation] = fn ($query) => $query->withTrashed()->select(['id', 'tai_khoan_id', 'cua_hang_id', 'ma_nhan_vien']);
            $relations[$relation.'.user'] = $actor;
        }

        return $relations;
    }

    private function detail(Request $request, YeuCauNghiPhep|YeuCauDoiCa $record)
    {
        $user = $request->user();
        $leave = $record instanceof YeuCauNghiPhep;
        $pending = in_array($record->trang_thai, ['pending', 'accepted'], true);
        if ($leave) {
            $schedules = $pending ? $this->service->leaveSchedules($record) : collect();
            $version = $this->service->leaveVersion($record, $schedules);
            $preview = $schedules->map($this->service->snapshot(...))->all();
        } else {
            $record->load(['workSchedule.shift', 'workSchedule.attendance', 'targetSchedule.shift', 'targetSchedule.attendance']);
            $schedules = collect([$record->workSchedule, $record->targetSchedule])->filter()->values();
            $version = $this->service->exchangeVersion($record, $schedules);
            $preview = $record->lich_su_lich_lam['before'] ?? $schedules->map($this->service->snapshot(...))->all();
        }
        $scope = fn ($rows) => array_values(array_filter($rows, fn ($row) => ! $user->isManager() || $row['store_id'] === $user->employee->cua_hang_id));
        $history = [];
        foreach (['before', 'after'] as $moc) {
            $history[$moc] = $scope($record->lich_su_lich_lam[$moc] ?? []);
        }
        $review = $this->policy->review($user, $record, $schedules)
            && (! $leave || ! $user->isManager() || $record->employee?->cua_hang_id === $user->employee->cua_hang_id);
        $audit = NhatKyHoatDong::where('ban_ghi_id', $record->id)->where('ten_bang', $record::TEN_BANG_LICH_SU)
            ->with(['user' => fn ($q) => $q->withTrashed()->select(['id', 'ten'])])->orderBy('id')->get();
        $id = $user->employee?->id;
        $owner = $leave ? $record->nhan_vien_id : $record->nhan_vien_gui_id;

        return view('requests.show', [
            'leave' => $leave,
            'row' => (new TaiNguyenYeuCauNhanSu($record->load($this->relations())))->resolve($request),
            'version' => $version, 'preview' => $scope($preview), 'schedule_history' => $history,
            'can_review' => $review && ($leave ? $record->trang_thai === 'pending' : $record->trang_thai === 'accepted' && $record->lich_dich_id !== null),
            'requires_admin' => $pending && $user->isManager() && ! $review,
            'legacy_exchange' => $pending && !$leave && (!$record->lich_dich_id || !$record->phien_ban_dong_y),
            'can_cancel' => $pending && $user->isEmployee() && $id === $owner,
            'can_respond' => ! $leave && $record->lich_dich_id !== null && $record->trang_thai === 'pending' && $user->isEmployee() && $id === $record->nhan_vien_nhan_id,
            'audit' => $audit->map(fn ($entry) => [
                'status' => $entry->gia_tri_moi['status'] ?? null, 'reason' => $entry->gia_tri_moi['reason'] ?? null,
                'actor' => $entry->user?->ten, 'at' => $entry->created_at->toIso8601String(),
            ]),
        ]);
    }
}
