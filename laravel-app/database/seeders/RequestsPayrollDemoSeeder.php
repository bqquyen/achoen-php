<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\PayrollPeriod;
use App\Models\Position;
use App\Models\Role;
use App\Models\Shift;
use App\Models\ShiftExchangeRequest;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Services\AttendanceClock;
use App\Services\AttendanceService;
use App\Services\SchedulingRules;
use App\Services\WorkforceRequests;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RequestsPayrollDemoSeeder extends Seeder
{
    public const PERIOD = 'Demo Phase 5 · Lương theo giờ';
    public const COLLEAGUE = 'colleague@achoen.test';

    public function run(AttendanceClock $clock, AttendanceService $attendance, SchedulingRules $rules, WorkforceRequests $requests): void
    {
        if (! app()->environment('local') || DB::connection()->getDatabaseName() !== 'achoen_php'
            || ! in_array(DB::connection()->getConfig('host'), ['localhost', '127.0.0.1'], true)) {
            throw new \RuntimeException('Chỉ thêm dữ liệu demo cho achoen_php cục bộ.');
        }

        $admin = User::where('email', 'admin@achoen.com')->firstOrFail();
        $worker = User::where('email', 'employee@achoen.com')->firstOrFail();
        if (! $admin->isAdmin() || ! $worker->isEmployee() || ! $worker->isEligibleForAccess()
            || ! $worker->employee?->store?->is_active) {
            throw new \RuntimeException('Cần tài khoản demo và cửa hàng đang hoạt động.');
        }
        $today = $clock->now()->setTimezone(config('attendance.timezone'))->startOfDay();
        DB::transaction(function () use ($admin, $worker, $today, $clock, $attendance, $rules, $requests) {
            Role::where('slug', 'admin')->lockForUpdate()->firstOrFail();
            $store = $worker->employee->store_id;
            $position = Position::firstOrCreate(['code' => 'P5-DEMO-HOUR'], [
                'name' => 'Phục vụ · Demo Phase 5', 'base_salary' => 0, 'hourly_rate' => 36000, 'is_active' => true,
            ]);
            $colleague = User::firstOrCreate(['email' => self::COLLEAGUE], [
                'name' => 'Ngô Minh Khoa (Demo)', 'password' => 'Colleague123!',
                'role_id' => Role::where('slug', 'employee')->firstOrFail()->id,
            ]);
            $employee = $colleague->employee()->firstOrCreate(['employee_code' => 'P5-DEMO-NV'], [
                'store_id' => $store, 'position_id' => $position->id, 'is_active' => true,
                'pay_basis' => 'hourly', 'hire_date' => $today->subDays(45)->toDateString(),
            ]);
            $colleague->refresh();
            if (! $colleague->isEmployee() || ! $colleague->isEligibleForAccess()
                || $employee->store_id !== $store || $employee->position_id !== $position->id) {
                throw new \RuntimeException('Tài khoản đồng nghiệp demo không đúng cấu hình.');
            }

            $afternoon = Shift::firstOrCreate(['code' => 'P5-DEMO-PM'], [
                'store_id' => $store, 'name' => 'Ca chiều · Demo Phase 5', 'start_time' => '14:00:00',
                'end_time' => '20:00:00', 'break_minutes' => 30, 'is_active' => true,
            ]);
            $night = Shift::firstOrCreate(['code' => 'P5-DEMO-NIGHT'], [
                'store_id' => $store, 'name' => 'Ca đêm · Demo Phase 5', 'start_time' => '22:00:00',
                'end_time' => '06:00:00', 'break_minutes' => 30, 'is_active' => true,
            ]);

            $period = PayrollPeriod::where('name', self::PERIOD)->first();
            if (! $period) {
                $period = $this->createPeriod($today);
                if ($period) {
                    // Bằng chứng lương giả lập chỉ gắn với nhân viên và chức vụ demo mới.
                    $when = CarbonImmutable::parse($period->start_date->toDateString(), config('attendance.timezone'))
                        ->subDay()->utc();
                    $this->evidence($admin, 'positions', $position->id, ['base_salary' => $position->base_salary, 'hourly_rate' => $position->hourly_rate], $when);
                    $this->evidence($admin, 'employees', $employee->id, [
                        'position_id' => $position->id, 'pay_basis' => 'hourly', 'hire_date' => $employee->hire_date->toDateString(),
                        'active' => true, 'deleted_at' => null,
                    ], $when);
                    $past = $this->assign($employee, $night, $period->end_date->toDateString(), $rules);
                    if ($past) {
                        [$start, $end] = $clock->interval($past);
                        $attendance->correct($admin, $past->id, [
                            'check_in_at' => $start->toIso8601String(), 'check_out_at' => $end->toIso8601String(),
                            'schedule_version' => $clock->scheduleVersion($past), 'revision' => 0,
                            'reason' => 'Dữ liệu chấm công demo Phase 5',
                        ], null);
                    }
                }
            }

            $leaveReason = 'Demo Phase 5 · Nghỉ việc riêng';
            if (! LeaveRequest::where('employee_id', $worker->employee->id)->where('reason', $leaveReason)->exists()) {
                $day = $today->addDays(8)->toDateString();
                $this->assign($worker->employee, $afternoon, $day, $rules);
                try {
                    $requests->leave($worker, ['leave_type' => 'personal', 'start_date' => $day, 'end_date' => $day, 'reason' => $leaveReason]);
                } catch (ValidationException $exception) {
                    $this->command?->warn($exception->getMessage());
                }
            }

            $exchangeReason = 'Demo Phase 5 · Đổi ca với đồng nghiệp';
            if (! ShiftExchangeRequest::where('from_employee_id', $worker->employee->id)->where('reason', $exchangeReason)->exists()) {
                $source = $this->assign($worker->employee, $afternoon, $today->addDays(9)->toDateString(), $rules);
                $target = $this->assign($employee, $night, $today->addDays(10)->toDateString(), $rules);
                if ($source && $target) {
                    try {
                        $requests->exchange($worker, ['work_schedule_id' => $source->id, 'target_schedule_id' => $target->id, 'reason' => $exchangeReason]);
                    } catch (ValidationException $exception) {
                        $this->command?->warn($exception->getMessage());
                    }
                }
            }

            if ($period) {
                $this->command?->info("Kỳ lương #{$period->id}, nhân viên demo #{$employee->id}, cửa hàng #{$store}.");
            }
        }, 3);
    }

    private function createPeriod(CarbonImmutable $today): ?PayrollPeriod
    {
        for ($offset = 2; $offset < 30; $offset += 3) {
            $end = $today->subDays($offset);
            $start = $end->subDays(2);
            if (! PayrollPeriod::whereDate('start_date', '<=', $end)->whereDate('end_date', '>=', $start)->exists()) {
                return PayrollPeriod::create(['name' => self::PERIOD, 'start_date' => $start, 'end_date' => $end, 'status' => 'open']);
            }
        }

        $this->command?->warn('Không có khoảng ngày trống cho kỳ lương demo.');

        return null;
    }

    private function assign(Employee $employee, Shift $shift, string $day, SchedulingRules $rules): ?WorkSchedule
    {
        $employee = Employee::lockForUpdate()->findOrFail($employee->id);
        $date = CarbonImmutable::parse($day);
        $nearby = WorkSchedule::where('employee_id', $employee->id)
            ->whereBetween('work_date', [$date->subDay()->toDateString(), $date->addDay()->toDateString()])
            ->with('shift')->lockForUpdate()->get();
        if ($nearby->contains(fn ($row) => $row->work_date->toDateString() === $day)) {
            return null;
        }
        try {
            $rules->assertAssignment($employee->id, $shift, $day, $nearby);
        } catch (ValidationException $exception) {
            $this->command?->warn($exception->getMessage());

            return null;
        }

        return WorkSchedule::create([
            'employee_id' => $employee->id, 'shift_id' => $shift->id, 'store_id' => $employee->store_id,
            'work_date' => $day, 'status' => 'scheduled', 'notes' => 'Dữ liệu demo Phase 5',
        ])->refresh();
    }

    private function evidence(User $admin, string $table, int $id, array $values, CarbonImmutable $when): void
    {
        $audit = new AuditLog([
            'user_id' => $admin->id, 'action' => 'compensation.observed', 'table_name' => $table,
            'record_id' => $id, 'new_values' => $values,
        ]);
        $audit->created_at = $when;
        $audit->updated_at = $when;
        $audit->save();
    }
}
