<?php

namespace Database\Seeders;

use App\Models\NhanVien;
use App\Models\ChucVu;
use App\Models\KyLuong;
use App\Http\Controllers\DieuKhienBangLuong;
use App\Services\DauVaoTinhLuong;
use Illuminate\Http\Request;
use App\Models\VaiTro;
use App\Models\CuaHang;
use App\Models\TaiKhoan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')
            || ! in_array(DB::connection()->getConfig('host'), ['localhost', '127.0.0.1'], true)
            || DB::connection()->getDatabaseName() !== 'achoen_php') {
            throw new \RuntimeException('Dữ liệu mẫu chỉ dành cho achoen_php cục bộ.');
        }

        DB::transaction(function () {
            $admin = VaiTro::firstOrCreate(['slug' => 'admin'], ['ten' => 'Quản trị viên']);
            $manager = VaiTro::firstOrCreate(['slug' => 'manager'], ['ten' => 'Quản lý']);
            $employee = VaiTro::firstOrCreate(['slug' => 'employee'], ['ten' => 'Nhân viên']);
            $store = CuaHang::firstOrCreate(['ten' => 'A Choén Bến Sông'], [
                'dia_chi' => '12 đường Bếp Tre, phường An Khánh, TP. Hồ Chí Minh', 'so_dien_thoai' => '0900000101',
            ]);
            CuaHang::firstOrCreate(['ten' => 'A Choén Vườn Mía'], [
                'dia_chi' => '45 đường Vườn Mía, phường Hải Châu, Đà Nẵng', 'so_dien_thoai' => '0900000102',
            ]);
            $management = ChucVu::firstOrCreate(['ma' => 'QL'], ['ten' => 'Quản lý cửa hàng', 'luong_co_ban' => 12000000]);
            $service = ChucVu::firstOrCreate(['ma' => 'PV'], ['ten' => 'Nhân viên phục vụ', 'luong_theo_gio' => 32000]);

            TaiKhoan::firstOrCreate(['email' => 'admin@achoen.com'], [
                'ten' => 'Nguyễn Minh An', 'vai_tro_id' => $admin->id, 'password' => 'Admin123',
            ]);
            foreach ([
                ['manager', 'Trần Thảo Linh', 'Manager123', $manager, $management, 'NV001', 'fixed'],
                ['employee', 'Lê Gia Hân', 'Employee123', $employee, $service, 'NV002', 'hourly'],
            ] as [$login, $name, $password, $role, $position, $code, $basis]) {
                $account = TaiKhoan::firstOrCreate(['email' => $login.'@achoen.com'], [
                    'ten' => $name, 'vai_tro_id' => $role->id, 'password' => $password,
                ]);
                NhanVien::firstOrCreate(['tai_khoan_id' => $account->id], [
                    'ma_nhan_vien' => $code, 'cua_hang_id' => $store->id, 'chuc_vu_id' => $position->id,
                    'ngay_vao_lam' => now()->subMonths(3)->toDateString(), 'hinh_thuc_tra_luong' => $basis,
                ]);
            }
        }, 3);

        $this->call([DuLieuMauLichLamSeeder::class, DuLieuMauYeuCauLuongSeeder::class]);

        // Dữ liệu mẫu dùng cùng công thức và phiên bản bản chụp của thao tác web.
        $period = KyLuong::where('ten', DuLieuMauYeuCauLuongSeeder::PERIOD)->first();
        $worker = TaiKhoan::where('email', DuLieuMauYeuCauLuongSeeder::COLLEAGUE)->firstOrFail()->employee;
        if ($period?->trang_thai === 'open' && !$period->payrolls()->where('nhan_vien_id', $worker->id)->exists()) {
            $request = Request::create('/payroll', 'POST', [
                'payroll_period_id' => $period->id, 'employee_id' => $worker->id,
                'payroll_store_id' => $worker->cua_hang_id, 'pay_basis' => 'hourly',
            ]);
            $request->setUserResolver(fn () => TaiKhoan::where('email', 'admin@achoen.com')->firstOrFail());
            app(DieuKhienBangLuong::class)->store($request, app(DauVaoTinhLuong::class));
        }
    }
}
