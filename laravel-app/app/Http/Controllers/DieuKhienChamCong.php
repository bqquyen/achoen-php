<?php

namespace App\Http\Controllers;

use App\Http\Requests\Workforce\AttendanceCorrectionRequest;
use App\Http\Requests\Workforce\AttendanceListRequest;
use App\Http\Resources\TaiNguyenChamCong;
use App\Models\CuaHang;
use App\Models\TaiKhoan;
use App\Models\LichLamViec;
use App\Policies\ChinhSachChamCong;
use App\Services\DongHoChamCong;
use App\Services\DichVuChamCong;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Carbon\CarbonImmutable;

class DieuKhienChamCong
{
    public function __construct(
        private ChinhSachChamCong $policy,
        private DongHoChamCong $clock,
        private DichVuChamCong $service,
    ) {}

    private function relations(): array
    {
        return [
            'attendance' => fn ($query) => $query->select('cham_cong.*')
                ->selectSub($this->clock->overlappingIntervals()->limit(1), 'has_actual_overlap')
                ->selectSub($this->clock->overlappingApprovedLeave()->limit(1), 'has_approved_leave_overlap'),
            'shift',
            'store' => fn ($query) => $query->withTrashed()->select(['id', 'ten', 'dang_hoat_dong', 'deleted_at']),
            'employee' => fn ($query) => $query->withTrashed()->select(['id', 'tai_khoan_id', 'cua_hang_id', 'ma_nhan_vien', 'dang_hoat_dong', 'deleted_at']),
            'employee.user' => fn ($query) => $query->withTrashed()->select(['id', 'ten']),
        ];
    }

    public function index(AttendanceListRequest $request)
    {
        $user = $request->user();
        $filters = $request->validated();
        $now = $this->clock->now();
        $end = $now->setTimezone(config('attendance.timezone'));
        $query = $this->scoped($user)
            ->whereBetween('lich_lam_viec.ngay_lam_viec', [
                $filters['start_date'] ?? $end->subDays(29)->toDateString(),
                $filters['end_date'] ?? $end->toDateString(),
            ]);

        if (! empty($filters['store_id'])) {
            $query->where('lich_lam_viec.cua_hang_id', $filters['store_id']);
        }
        if (! empty($filters['status'])) {
            $this->clock->applyStatus($query, $filters['status'], $now);
        }
        $direction = $filters['direction'] ?? 'desc';
        if (! empty($filters['search']) || ($filters['sort'] ?? null) === 'employee_code') {
            $query->join('nhan_vien', 'nhan_vien.id', '=', 'lich_lam_viec.nhan_vien_id');
            if (! empty($filters['search'])) {
                $term = '%'.strtr($filters['search'], ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
                $query->join('tai_khoan', 'tai_khoan.id', '=', 'nhan_vien.tai_khoan_id')
                    ->where(fn (Builder $builder) => $builder
                        ->whereRaw("nhan_vien.ma_nhan_vien LIKE ? ESCAPE '!'", [$term])
                        ->orWhereRaw("tai_khoan.ten LIKE ? ESCAPE '!'", [$term]));
            }
            if (($filters['sort'] ?? null) === 'employee_code') {
                $query->orderBy('nhan_vien.ma_nhan_vien', $direction);
            }
        }

        $page = $query->orderBy('lich_lam_viec.ngay_lam_viec', $direction)->orderBy('lich_lam_viec.id', $direction)
            ->paginate($filters['per_page'] ?? 15)->withQueryString();

        $current = $user->isEmployee() ? $this->current($request) : null;

        return view('workforce.attendance', [
            'rows' => $page, 'current' => $current, 'now' => $now, 'filters' => $filters,
            'personal' => $user->isEmployee(),
            'stores' => $user->isEmployee() ? collect() : CuaHang::withTrashed()
                ->when($user->isManager(), fn (Builder $query) => $query->whereKey($user->employee->cua_hang_id))
                ->orderBy('ten')->get(['id', 'ten']),
        ]);
    }

    public function show(Request $request, LichLamViec $schedule)
    {
        abort_unless($this->policy->view($request->user(), $schedule), 403);
        abort_if($schedule->trang_thai === 'cancelled', 404);
        $schedule->load($this->relations());
        $now = $this->clock->now();

        return view('workforce.attendance-show', [
            'row' => (new TaiNguyenChamCong($schedule, $now))->resolve($request),
            'can_correct' => $this->policy->correct($request->user(), $schedule) && $this->service->coTheHieuChinh($schedule, $now),
        ]);
    }

    private function current(Request $request): array
    {
        $user = $request->user();
        abort_unless($user->isEmployee() && $this->policy->viewAny($user), 403);
        $now = $this->clock->now();
        $local = $now->setTimezone(config('attendance.timezone'));
        $today = $local->toDateString();
        $nearby = $this->scoped($user)->whereBetween('ngay_lam_viec', [
            $local->subDay()->toDateString(), $local->addDay()->toDateString(),
        ])->orderBy('ngay_lam_viec')->get();

        $schedule = $nearby->first(fn (LichLamViec $row) => $this->service->coTheChamCong($row, $now, true))
            ?? $nearby->first(fn (LichLamViec $row) => $this->service->coTheChamCong($row, $now, false))
            ?? $nearby->first(fn (LichLamViec $row) => $this->clock->interval($row)[1]->gt($now))
            ?? $nearby->last(fn (LichLamViec $row) => $row->ngay_lam_viec->toDateString() === $today)
            ?? $this->scoped($user)->where('ngay_lam_viec', '>', $today)->orderBy('ngay_lam_viec')->first()
            ?? $nearby->last(fn (LichLamViec $row) => $this->clock->record($row)?->thoi_diem_vao !== null);

        return [
            'server_time' => $now->toIso8601String(),
            'attendance' => $schedule ? (new TaiNguyenChamCong($schedule, $now))->resolve($request) : null,
            'can_check_in' => $schedule !== null && $this->service->coTheChamCong($schedule, $now, false),
            'can_check_out' => $schedule !== null && $this->service->coTheChamCong($schedule, $now, true),
            'check_in_opens_at' => $schedule ? $this->clock->opensAt($this->clock->interval($schedule)[0])->toIso8601String() : null,
            'check_out_closes_at' => $schedule ? $this->clock->closesAt($this->clock->interval($schedule)[1])->toIso8601String() : null,
        ];
    }

    public function checkIn(Request $request, LichLamViec $schedule)
    {
        return $this->punch($request, $schedule, false);
    }

    public function checkOut(Request $request, LichLamViec $schedule)
    {
        return $this->punch($request, $schedule, true);
    }

    public function correct(AttendanceCorrectionRequest $request, LichLamViec $schedule)
    {
        $data = $request->validated();
        // Form datetime-local không mang múi giờ. Giờ được nhập theo giờ Việt Nam.
        foreach (['check_in_at', 'check_out_at'] as $field) {
            $data[$field] = $data[$field] === null ? null :
                CarbonImmutable::parse($data[$field], config('attendance.timezone'))->toIso8601String();
        }
        $this->service->correct($request->user(), $schedule->id, $data, $request->ip());

        return redirect()->route('attendance.show', $schedule)->with('status', 'Đã điều chỉnh chấm công.');
    }

    private function punch(Request $request, LichLamViec $schedule, bool $checkout)
    {
        abort_unless($this->policy->punch($request->user(), $schedule), 403);
        abort_if($request->except('_token') !== [], 422, 'Thao tác chấm công không nhận dữ liệu thời gian hoặc nhân viên.');
        $updated = $this->service->punch($request->user(), $schedule->id, $checkout);
        $notice = $this->clock->reconciliationReason($updated->attendance) === 'approved_leave_overlap'
            ? 'Đã ghi nhận giờ ra. Ca cần đối soát vì trùng kỳ nghỉ phép đã duyệt.'
            : ($checkout ? 'Chấm công ra thành công.' : 'Chấm công vào thành công.');

        return redirect()->route('attendance.index')->with('status', $notice);
    }

    private function scoped(TaiKhoan $user): Builder
    {
        abort_unless($this->policy->viewAny($user), 403);

        return LichLamViec::query()->select('lich_lam_viec.*')->with($this->relations())
            ->where('lich_lam_viec.trang_thai', '!=', 'cancelled')
            ->when($user->isManager(), fn (Builder $query) => $query->where('lich_lam_viec.cua_hang_id', $user->employee->cua_hang_id))
            ->when($user->isEmployee(), fn (Builder $query) => $query->where('lich_lam_viec.nhan_vien_id', $user->employee->id));
    }
}
