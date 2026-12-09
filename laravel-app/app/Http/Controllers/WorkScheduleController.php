<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Shift;
use App\Models\Store;
use App\Models\WorkSchedule;
use App\Services\SchedulingRules;
use App\Support\AssignmentReferences;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WorkScheduleController
{
    private const CALENDAR_EVENT_LIMIT = 5000;

    public function index(Request $request)
    {
        $user = $request->user();
        $personal = $user->isEmployee();
        if (! $personal) {
            Gate::authorize('viewAny', WorkSchedule::class);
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

        $query = WorkSchedule::with(['employee.user', 'shift', 'store'])
            ->when($personal, fn ($rows) => $rows->where('employee_id', $user->employee->id))
            ->when($user->isManager(), fn ($rows) => $rows->where('store_id', $user->employee->store_id));
        if (! $personal) {
            foreach (['store_id', 'employee_id'] as $field) {
                if (isset($filters[$field])) {
                    $query->where($field, $filters[$field]);
                }
            }
            if (isset($filters['search'])) {
                $term = '%'.$filters['search'].'%';
                $query->whereHas('employee', fn ($employees) => $employees->where('employee_code', 'like', $term)
                    ->orWhereHas('user', fn ($account) => $account->where('name', 'like', $term)));
            }
        }
        // Ca từ hôm trước có thể kéo sang ô đầu tiên trong lịch.
        $rows = $query->whereBetween('work_date', [$first->subDay()->toDateString(), $last->toDateString()])
            ->orderBy('work_date')->orderBy('id')->limit(self::CALENDAR_EVENT_LIMIT + 1)->get();
        if ($rows->count() > self::CALENDAR_EVENT_LIMIT) {
            throw ValidationException::withMessages(['calendar' => 'Quá nhiều ca làm. Hãy chọn tuần, ngày hoặc cửa hàng.']);
        }

        $days = [];
        for ($day = $first; $day->lte($last); $day = $day->addDay()) {
            $days[$day->toDateString()] = ['date' => $day, 'events' => []];
        }
        foreach ($rows as $row) {
            [$start, $end] = $row->shift->intervalOn($row->work_date->toDateString(), $timezone);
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
            'stores' => $personal ? collect() : Store::when($user->isManager(), fn ($query) => $query->whereKey($user->employee->store_id))->orderBy('name')->get(),
            'employees' => $personal ? collect() : $this->employees($request)
                ->when(isset($filters['store_id']), fn ($query) => $query->where('store_id', $filters['store_id']))->get(),
        ]);
    }

    public function show(WorkSchedule $schedule)
    {
        Gate::authorize('view', $schedule);

        return view('workforce.schedule-show', ['schedule' => $schedule->load(['employee.user', 'shift', 'store'])]);
    }

    public function create(Request $request)
    {
        Gate::authorize('create', WorkSchedule::class);

        return $this->form($request, new WorkSchedule);
    }

    public function edit(Request $request, WorkSchedule $schedule)
    {
        Gate::authorize('update', $schedule);
        if (! in_array($schedule->status, ['scheduled', 'cancelled'], true) || $schedule->attendance()->exists()) {
            return redirect()->route('schedules.show', $schedule);
        }

        return $this->form($request, $schedule);
    }

    private function employees(Request $request)
    {
        return Employee::with('user')->when($request->user()->isManager(),
            fn ($query) => $query->where('store_id', $request->user()->employee->store_id))->orderBy('employee_code');
    }

    private function form(Request $request, WorkSchedule $schedule)
    {
        $filters = $request->validate([
            'store_id' => ['nullable', 'integer', 'min:1'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $store = $schedule->store_id ?? $filters['store_id'] ?? null;

        return view('workforce.schedule-form', [
            'schedule' => $schedule,
            'employees' => $this->employees($request)->where('is_active', true)
                ->when($store, fn ($query) => $query->where('store_id', $store))->get(),
            'shifts' => Shift::where('is_active', true)->with('store')
                ->when($request->user()->isManager(), fn ($query) => $query->where('store_id', $request->user()->employee->store_id))
                ->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', WorkSchedule::class);
        $data = $request->validate($this->assignmentRules());

        $schedule = DB::transaction(fn () => $this->assign($request, $data), 3);

        return redirect()->route('schedules.index', ['date' => $schedule->work_date->toDateString()])->with('status', 'Phân công ca làm thành công.');
    }

    public function update(Request $request, WorkSchedule $schedule)
    {
        Gate::authorize('update', $schedule);
        $data = $request->validate($this->assignmentRules('sometimes'));

        $schedule = DB::transaction(function () use ($request, $schedule, $data) {
            $schedule = WorkSchedule::lockForUpdate()->findOrFail($schedule->id);
            Gate::authorize('update', $schedule);

            Employee::withTrashed()->whereKey([$schedule->employee_id, $data['employee_id'] ?? $schedule->employee_id])
                ->orderBy('id')->lockForUpdate()->get();

            return $this->assign($request, $data, $schedule);
        }, 3);

        return redirect()->route('schedules.index', ['date' => $schedule->work_date->toDateString()])->with('status', 'Đã cập nhật phân công.');
    }

    public function destroy(WorkSchedule $schedule)
    {
        Gate::authorize('delete', $schedule);

        return DB::transaction(function () use ($schedule) {
            $schedule = WorkSchedule::lockForUpdate()->findOrFail($schedule->id);
            Gate::authorize('delete', $schedule);
            Employee::withTrashed()->lockForUpdate()->findOrFail($schedule->employee_id);

            $this->assertEditable($schedule);
            $schedule->update(['status' => 'cancelled']);

            return redirect()->route('schedules.index', ['date' => $schedule->work_date->toDateString()])->with('status', 'Đã hủy lịch làm việc.');
        }, 3);
    }

    private function assignmentRules(string $presence = 'required'): array
    {
        return [
            'employee_id' => [$presence, 'integer', Rule::exists('employees', 'id')->whereNull('deleted_at')],
            'shift_id' => [$presence, 'integer', Rule::exists('shifts', 'id')->whereNull('deleted_at')],
            'work_date' => [$presence, 'date_format:Y-m-d'],
            'status' => ['sometimes', Rule::in(['scheduled', 'cancelled'])],
        ];
    }

    private function assertEditable(WorkSchedule $schedule): void
    {
        if (! in_array($schedule->status, ['scheduled', 'cancelled'], true)
            || $schedule->check_in_time !== null || $schedule->check_out_time !== null
            || $schedule->cancelled_by_leave_request_id !== null
            || $schedule->attendance()->exists()
            || DB::table('shift_exchange_requests')->whereNull('target_schedule_id')->where('work_schedule_id', $schedule->id)->exists()) {
            throw ValidationException::withMessages(['status' => 'Không thể thay đổi lịch đã có dữ liệu chấm công hoặc đổi ca.']);
        }
    }

    private function assign(Request $request, array $data, ?WorkSchedule $schedule = null): WorkSchedule
    {
        // Lock a stable row even when the employee has no assignments yet.
        $employee = Employee::lockForUpdate()->find($data['employee_id'] ?? $schedule?->employee_id);
        $shift = Shift::lockForUpdate()->find($data['shift_id'] ?? $schedule?->shift_id);
        $manager = $request->user()->isManager();

        if ($manager) {
            $storeId = $request->user()->employee?->store_id;
            abort_unless($storeId !== null && $employee?->store_id === $storeId && $shift?->store_id === $storeId, 403);
        }

        if (! $employee?->is_active) {
            throw ValidationException::withMessages(['employee_id' => 'Không thể phân công cho nhân viên không hoạt động']);
        }
        if (! $shift?->is_active) {
            throw ValidationException::withMessages(['shift_id' => 'Không thể phân công ca làm không hoạt động']);
        }
        if ($employee->store_id !== $shift->store_id) {
            throw ValidationException::withMessages(['employee_id' => 'Nhân viên không thuộc cửa hàng của ca làm này']);
        }

        if ($schedule) {
            $this->assertEditable($schedule);
        }

        AssignmentReferences::lockStore($shift->store_id);
        AssignmentReferences::lockPosition($shift->position_id);

        $date = Carbon::parse($data['work_date'] ?? $schedule?->work_date)->startOfDay();
        $day = $date->toDateString();
        $status = $data['status'] ?? $schedule?->status ?? 'scheduled';
        $existing = WorkSchedule::where('employee_id', $employee->id)
            ->whereBetween('work_date', [$date->copy()->subDay()->toDateString(), $date->copy()->addDay()->toDateString()])
            ->when($schedule, fn (Builder $query) => $query->whereKeyNot($schedule->id))
            ->lockForUpdate()->get();
        $existing->load('shift');

        app(SchedulingRules::class)->assertAssignment($employee->id, $shift, $day, $existing, $status === 'cancelled');

        $schedule ??= new WorkSchedule;
        $schedule->fill([...$data, 'store_id' => $shift->store_id, 'work_date' => $day, 'status' => $status])->save();

        return $schedule->load(['employee.user', 'shift', 'store']);
    }

}
