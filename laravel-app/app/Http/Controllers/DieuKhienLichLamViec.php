<?php

namespace App\Http\Controllers;

use App\Models\NhanVien;
use App\Models\CaLamViec;
use App\Models\CuaHang;
use App\Models\LichLamViec;
use App\Services\QuyTacPhanCa;
use App\Support\AssignmentReferences;
use App\Support\CotNghiepVu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DieuKhienLichLamViec
{
    private const CALENDAR_EVENT_LIMIT = 5000;

    public function index(Request $request)
    {
        $user = $request->user();
        $personal = $user->isEmployee();
        if (! $personal) {
            Gate::authorize('viewAny', LichLamViec::class);
        }
        $filters = $request->validate([
            'view' => ['nullable', Rule::in(['month', 'week', 'day'])],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'store_id' => ['nullable', 'integer', 'min:1'],
            'employee_id' => ['nullable', 'integer', 'min:1'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $mode = $filters['view'] ?? 'month';
        $timezone = config('attendance.timezone');
        $today = CarbonImmutable::today($timezone);
        $date = isset($filters['date']) ? CarbonImmutable::parse($filters['date'], $timezone) : $today;
        [$first, $last, $previous, $next] = match ($mode) {
            'day' => [$date, $date, $date->subDay(), $date->addDay()],
            'week' => [$date->startOfWeek(CarbonImmutable::MONDAY), $date->endOfWeek(CarbonImmutable::SUNDAY)->startOfDay(), $date->subWeek(), $date->addWeek()],
            default => [$date->startOfMonth()->startOfWeek(CarbonImmutable::MONDAY), $date->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY)->startOfDay(),
                $date->startOfMonth()->subMonth(), $date->startOfMonth()->addMonth()],
        };

        $query = LichLamViec::with(['employee.user', 'shift', 'store'])
            ->when($personal, fn ($rows) => $rows->where('nhan_vien_id', $user->employee->id))
            ->when($user->isManager(), fn ($rows) => $rows->where('cua_hang_id', $user->employee->cua_hang_id));
        if (! $personal) {
            foreach (['store_id', 'employee_id'] as $field) {
                if (isset($filters[$field])) {
                    $query->where(CotNghiepVu::ten($field), $filters[$field]);
                }
            }
            if (isset($filters['search'])) {
                $term = '%'.$filters['search'].'%';
                $query->whereHas('employee', fn ($employees) => $employees->where('ma_nhan_vien', 'like', $term)
                    ->orWhereHas('user', fn ($account) => $account->where('ten', 'like', $term)));
            }
        }
        // Ca từ hôm trước có thể kéo sang ô đầu tiên trong lịch.
        $rows = $query->whereBetween('ngay_lam_viec', [$first->subDay()->toDateString(), $last->toDateString()])
            ->orderBy('ngay_lam_viec')->orderBy('id')->limit(self::CALENDAR_EVENT_LIMIT + 1)->get();
        if ($rows->count() > self::CALENDAR_EVENT_LIMIT) {
            throw ValidationException::withMessages(['calendar' => 'Quá nhiều ca làm. Hãy chọn tuần, ngày hoặc cửa hàng.']);
        }

        $days = [];
        for ($day = $first; $day->lte($last); $day = $day->addDay()) {
            $days[$day->toDateString()] = ['date' => $day, 'events' => []];
        }
        foreach ($rows as $row) {
            [$start, $end] = $row->shift->khoangThoiGian($row->ngay_lam_viec->toDateString(), $timezone);
            for ($day = $start->toImmutable()->startOfDay(); $day->lt($end); $day = $day->addDay()) {
                $key = $day->toDateString();
                if (! isset($days[$key])) {
                    continue;
                }
                $from = $start->gt($day) ? $start : $day;
                $to = $end->lt($day->addDay()) ? $end : $day->addDay();
                $days[$key]['events'][] = [
                    'row' => $row,
                    'from' => (int) $day->diffInMinutes($from),
                    'to' => (int) $day->diffInMinutes($to),
                    'time' => $from->format('H:i').'–'.($to->isSameDay($day) ? $to->format('H:i') : '24:00'),
                ];
            }
        }

        return view('workforce.schedules', [
            'days' => $days, 'mode' => $mode, 'date' => $date, 'today' => $today, 'personal' => $personal,
            'previous' => $previous, 'next' => $next, 'first' => $first, 'last' => $last,
            'stores' => $personal ? collect() : CuaHang::when($user->isManager(), fn ($query) => $query->whereKey($user->employee->cua_hang_id))->orderBy('ten')->get(),
            'employees' => $personal ? collect() : $this->employees($request)
                ->when(isset($filters['store_id']), fn ($query) => $query->where('cua_hang_id', $filters['store_id']))->get(),
        ]);
    }

    public function show(LichLamViec $schedule)
    {
        Gate::authorize('view', $schedule);

        return view('workforce.schedule-show', ['schedule' => $schedule->load(['employee.user', 'shift', 'store'])]);
    }

    public function create(Request $request)
    {
        Gate::authorize('create', LichLamViec::class);

        return $this->form($request, new LichLamViec);
    }

    public function edit(Request $request, LichLamViec $schedule)
    {
        Gate::authorize('update', $schedule);
        if (! in_array($schedule->trang_thai, ['scheduled', 'cancelled'], true) || $schedule->attendance()->exists()) {
            return redirect()->route('schedules.show', $schedule);
        }

        return $this->form($request, $schedule);
    }

    private function employees(Request $request)
    {
        return NhanVien::with('user')->when($request->user()->isManager(),
            fn ($query) => $query->where('cua_hang_id', $request->user()->employee->cua_hang_id))->orderBy('ma_nhan_vien');
    }

    private function form(Request $request, LichLamViec $schedule)
    {
        $filters = $request->validate([
            'store_id' => ['nullable', 'integer', 'min:1'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $store = $schedule->cua_hang_id ?? $filters['store_id'] ?? null;

        return view('workforce.schedule-form', [
            'schedule' => $schedule,
            'employees' => $this->employees($request)->where('dang_hoat_dong', true)
                ->when($store, fn ($query) => $query->where('cua_hang_id', $store))->get(),
            'shifts' => CaLamViec::where('dang_hoat_dong', true)->with('store')
                ->when($request->user()->isManager(), fn ($query) => $query->where('cua_hang_id', $request->user()->employee->cua_hang_id))
                ->orderBy('ten')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', LichLamViec::class);
        $data = $request->validate($this->assignmentRules());

        $schedule = DB::transaction(fn () => $this->assign($request, $data), 3);

        return redirect()->route('schedules.index', ['date' => $schedule->ngay_lam_viec->toDateString()])->with('status', 'Phân công ca làm thành công.');
    }

    public function update(Request $request, LichLamViec $schedule)
    {
        Gate::authorize('update', $schedule);
        $data = $request->validate($this->assignmentRules('sometimes'));

        $schedule = DB::transaction(function () use ($request, $schedule, $data) {
            $schedule = LichLamViec::lockForUpdate()->findOrFail($schedule->id);
            Gate::authorize('update', $schedule);

            NhanVien::withTrashed()->whereKey([$schedule->nhan_vien_id, $data['employee_id'] ?? $schedule->nhan_vien_id])
                ->orderBy('id')->lockForUpdate()->get();

            return $this->assign($request, $data, $schedule);
        }, 3);

        return redirect()->route('schedules.index', ['date' => $schedule->ngay_lam_viec->toDateString()])->with('status', 'Đã cập nhật phân công.');
    }

    public function destroy(LichLamViec $schedule)
    {
        Gate::authorize('delete', $schedule);

        return DB::transaction(function () use ($schedule) {
            $schedule = LichLamViec::lockForUpdate()->findOrFail($schedule->id);
            Gate::authorize('delete', $schedule);
            NhanVien::withTrashed()->lockForUpdate()->findOrFail($schedule->nhan_vien_id);

            $this->assertEditable($schedule);
            $schedule->update(['status' => 'cancelled']);

            return redirect()->route('schedules.index', ['date' => $schedule->ngay_lam_viec->toDateString()])->with('status', 'Đã hủy lịch làm việc.');
        }, 3);
    }

    private function assignmentRules(string $presence = 'required'): array
    {
        return [
            'employee_id' => [$presence, 'integer', Rule::exists('nhan_vien', 'id')->whereNull('deleted_at')],
            'shift_id' => [$presence, 'integer', Rule::exists('ca_lam_viec', 'id')->whereNull('deleted_at')],
            'work_date' => [$presence, 'date_format:Y-m-d'],
            'status' => ['sometimes', Rule::in(['scheduled', 'cancelled'])],
        ];
    }

    private function assertEditable(LichLamViec $schedule): void
    {
        if (! in_array($schedule->trang_thai, ['scheduled', 'cancelled'], true)
            || $schedule->gio_vao !== null || $schedule->gio_ra !== null
            || $schedule->yeu_cau_nghi_phep_huy_id !== null
            || $schedule->attendance()->exists()
            || DB::table('yeu_cau_doi_ca')->whereNull('lich_dich_id')->where('lich_lam_viec_id', $schedule->id)->exists()) {
            throw ValidationException::withMessages(['status' => 'Không thể thay đổi lịch đã có dữ liệu chấm công hoặc đổi ca.']);
        }
    }

    private function assign(Request $request, array $data, ?LichLamViec $schedule = null): LichLamViec
    {
        // Lock a stable row even when the employee has no assignments yet.
        $employee = NhanVien::lockForUpdate()->find($data['employee_id'] ?? $schedule?->nhan_vien_id);
        $shift = CaLamViec::lockForUpdate()->find($data['shift_id'] ?? $schedule?->ca_lam_viec_id);
        $manager = $request->user()->isManager();

        if ($manager) {
            $storeId = $request->user()->employee?->cua_hang_id;
            abort_unless($storeId !== null && $employee?->cua_hang_id === $storeId && $shift?->cua_hang_id === $storeId, 403);
        }

        if (! $employee?->dang_hoat_dong) {
            throw ValidationException::withMessages(['employee_id' => 'Không thể phân công cho nhân viên không hoạt động']);
        }
        if (! $shift?->dang_hoat_dong) {
            throw ValidationException::withMessages(['shift_id' => 'Không thể phân công ca làm không hoạt động']);
        }
        if ($employee->cua_hang_id !== $shift->cua_hang_id) {
            throw ValidationException::withMessages(['employee_id' => 'Nhân viên không thuộc cửa hàng của ca làm này']);
        }

        if ($schedule) {
            $this->assertEditable($schedule);
        }

        AssignmentReferences::lockStore($shift->cua_hang_id);
        AssignmentReferences::lockPosition($shift->chuc_vu_id);

        $date = Carbon::parse($data['work_date'] ?? $schedule?->ngay_lam_viec)->startOfDay();
        $day = $date->toDateString();
        $status = $data['status'] ?? $schedule?->trang_thai ?? 'scheduled';
        $existing = LichLamViec::where('nhan_vien_id', $employee->id)
            ->whereBetween('ngay_lam_viec', [$date->copy()->subDay()->toDateString(), $date->copy()->addDay()->toDateString()])
            ->when($schedule, fn (Builder $query) => $query->whereKeyNot($schedule->id))
            ->lockForUpdate()->get();
        $existing->load('shift');

        app(QuyTacPhanCa::class)->kiemTraPhanCa($employee->id, $shift, $day, $existing, $status === 'cancelled');

        $schedule ??= new LichLamViec;
        $schedule->fill([...$data, 'store_id' => $shift->cua_hang_id, 'work_date' => $day, 'status' => $status])->save();

        return $schedule->load(['employee.user', 'shift', 'store']);
    }

}
