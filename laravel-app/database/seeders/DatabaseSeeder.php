<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Position;
use App\Models\PayrollPeriod;
use App\Http\Controllers\PayrollController;
use App\Services\PayrollInputs;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')
            || ! in_array(DB::connection()->getConfig('host'), ['localhost', '127.0.0.1'], true)
            || DB::connection()->getDatabaseName() !== 'achoen_php') {
            throw new \RuntimeException('Dữ liệu demo chỉ dành cho achoen_php cục bộ.');
        }

        DB::transaction(function () {
            $admin = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Quản trị viên']);
            $manager = Role::firstOrCreate(['slug' => 'manager'], ['name' => 'Quản lý']);
            $employee = Role::firstOrCreate(['slug' => 'employee'], ['name' => 'Nhân viên']);
            $store = Store::firstOrCreate(['name' => 'A Choén Bến Sông'], [
                'address' => '12 đường Bếp Tre, phường An Khánh, TP. Hồ Chí Minh', 'phone' => '0900000101',
            ]);
            Store::firstOrCreate(['name' => 'A Choén Vườn Mía'], [
                'address' => '45 đường Vườn Mía, phường Hải Châu, Đà Nẵng', 'phone' => '0900000102',
            ]);
            $management = Position::firstOrCreate(['code' => 'QL'], ['name' => 'Quản lý cửa hàng', 'base_salary' => 12000000]);
            $service = Position::firstOrCreate(['code' => 'PV'], ['name' => 'Nhân viên phục vụ', 'hourly_rate' => 32000]);

            User::firstOrCreate(['email' => 'admin@achoen.com'], [
                'name' => 'Nguyễn Minh An', 'role_id' => $admin->id, 'password' => 'Admin123',
            ]);
            foreach ([
                ['manager', 'Trần Thảo Linh', 'Manager123', $manager, $management, 'NV001', 'fixed'],
                ['employee', 'Lê Gia Hân', 'Employee123', $employee, $service, 'NV002', 'hourly'],
            ] as [$login, $name, $password, $role, $position, $code, $basis]) {
                $account = User::firstOrCreate(['email' => $login.'@achoen.com'], [
                    'name' => $name, 'role_id' => $role->id, 'password' => $password,
                ]);
                Employee::firstOrCreate(['user_id' => $account->id], [
                    'employee_code' => $code, 'store_id' => $store->id, 'position_id' => $position->id,
                    'hire_date' => now()->subMonths(3)->toDateString(), 'pay_basis' => $basis,
                ]);
            }
        }, 3);

        $this->call([WorkforceDemoSeeder::class, RequestsPayrollDemoSeeder::class]);

        // Dữ liệu mẫu dùng cùng công thức và phiên bản bản chụp của thao tác web.
        $period = PayrollPeriod::where('name', RequestsPayrollDemoSeeder::PERIOD)->first();
        $worker = User::where('email', RequestsPayrollDemoSeeder::COLLEAGUE)->firstOrFail()->employee;
        if ($period?->status === 'open' && !$period->payrolls()->where('employee_id', $worker->id)->exists()) {
            $request = Request::create('/payroll', 'POST', [
                'payroll_period_id' => $period->id, 'employee_id' => $worker->id,
                'payroll_store_id' => $worker->store_id, 'pay_basis' => 'hourly',
            ]);
            $request->setUserResolver(fn () => User::where('email', 'admin@achoen.com')->firstOrFail());
            app(PayrollController::class)->store($request, app(PayrollInputs::class));
        }
    }
}
