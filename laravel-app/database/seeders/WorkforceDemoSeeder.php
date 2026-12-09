<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Services\AttendanceClock;
use App\Services\AttendanceService;
use App\Services\SchedulingRules;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WorkforceDemoSeeder extends Seeder
{
    public function run(AttendanceClock $clock, AttendanceService $attendance, SchedulingRules $rules): void
    {
        if (! app()->environment('local') || DB::connection()->getDatabaseName() !== 'achoen_php'
            || ! in_array(DB::connection()->getConfig('host'), ['localhost', '127.0.0.1'], true)) {
            throw new \RuntimeException('Chỉ thêm lịch mẫu vào achoen_php cục bộ.');
        }

        $admin = User::where('email', 'admin@achoen.com')->firstOrFail();
        $worker = User::where('email', 'employee@achoen.com')->with('employee.store')->firstOrFail();
        $employee = $worker->employee;
        if (! $admin->isAdmin() || ! $worker->isEmployee() || ! $worker->isEligibleForAccess() || ! $employee?->store?->is_active) {
            throw new \RuntimeException('Tài khoản demo hoặc cửa hàng không hoạt động.');
        }

        $today = $clock->now()->setTimezone(config('attendance.timezone'))->startOfDay();
        $added = 0;
        foreach ([-5, -3, -1, 1, 3] as $offset) {
            try {
                $added += DB::transaction(function () use ($employee, $offset, $today, $rules, $clock, $attendance, $admin) {
                    $worker = Employee::lockForUpdate()->findOrFail($employee->id);
                    $day = $today->addDays($offset)->toDateString();
                    // Chỉ thêm trên ngày trống. Giữ nguyên kể cả lịch cũ đã hủy.
                    $nearby = WorkSchedule::where('employee_id', $worker->id)
                        ->whereBetween('work_date', [$today->addDays($offset - 1)->toDateString(), $today->addDays($offset + 1)->toDateString()])
                        ->lockForUpdate()->get();
                    if ($nearby->contains(fn ($schedule) => $schedule->work_date->toDateString() === $day)) {
                        return 0;
                    }

                    $night = $offset === -3 || $offset === 3;
                    $code = $night ? 'DEMO-WF-TOI' : 'DEMO-WF-CHIEU';
                    $shift = Shift::withTrashed()->firstOrCreate(['code' => $code], [
                        'store_id' => $worker->store_id,
                        'name' => $night ? 'Ca tối mẫu' : 'Ca chiều mẫu',
                        'start_time' => $night ? '22:00:00' : '14:00:00',
                        'end_time' => $night ? '06:30:00' : '20:00:00',
                        'break_minutes' => 30,
                        'is_active' => true,
                    ]);
                    if ($shift->trashed() || ! $shift->is_active || $shift->store_id !== $worker->store_id) {
                        return 0;
                    }

                    $rules->assertAssignment($worker->id, $shift, $day, $nearby->load('shift'));
                    $schedule = WorkSchedule::create([
                        'employee_id' => $worker->id, 'shift_id' => $shift->id, 'store_id' => $worker->store_id,
                        'work_date' => $day, 'status' => 'scheduled', 'notes' => 'Dữ liệu demo Workforce',
                    ])->refresh();

                    if ($offset < 0) {
                        [$start, $end] = $clock->interval($schedule);
                        if ($end->lt($clock->now())) {
                            $attendance->correct($admin, $schedule->id, [
                                'check_in_at' => $start->addMinutes($night ? 8 : 0)->toIso8601String(),
                                'check_out_at' => $end->subMinutes($night ? 5 : 0)->toIso8601String(),
                                'schedule_version' => $clock->scheduleVersion($schedule),
                                'revision' => 0,
                                'reason' => 'Dữ liệu demo Workforce',
                            ], null);
                        }
                    }

                    return 1;
                }, 3);
            } catch (ValidationException $exception) {
                $this->command?->warn($today->addDays($offset)->toDateString().' · '.$exception->getMessage());
            }
        }

        $this->command?->info("Đã thêm $added lịch mẫu vào ngày trống.");
    }
}
