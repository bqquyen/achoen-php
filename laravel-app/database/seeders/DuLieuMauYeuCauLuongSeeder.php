<?php

namespace Database\Seeders;

use App\Models\NhatKyHoatDong;
use App\Models\NhanVien;
use App\Models\YeuCauNghiPhep;
use App\Models\KyLuong;
use App\Models\ChucVu;
use App\Models\VaiTro;
use App\Models\CaLamViec;
use App\Models\YeuCauDoiCa;
use App\Models\TaiKhoan;
use App\Models\LichLamViec;
use App\Services\DongHoChamCong;
use App\Services\DichVuChamCong;
use App\Services\QuyTacPhanCa;
use App\Services\XuLyYeuCauNhanSu;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DuLieuMauYeuCauLuongSeeder extends Seeder
{
    public const PERIOD = 'Kỳ lương theo giờ · Bến Sông';
    public const COLLEAGUE = 'colleague@achoen.test';

    public function run(DongHoChamCong $clock, DichVuChamCong $attendance, QuyTacPhanCa $rules, XuLyYeuCauNhanSu $requests): void
    {
        if (! app()->environment('local') || DB::connection()->getDatabaseName() !== 'achoen_php'
            || ! in_array(DB::connection()->getConfig('host'), ['localhost', '127.0.0.1'], true)) {
            throw new \RuntimeException('Chỉ thêm dữ liệu mẫu cho achoen_php cục bộ.');
        }

        $admin = TaiKhoan::where('email', 'admin@achoen.com')->firstOrFail();
        $worker = TaiKhoan::where('email', 'employee@achoen.com')->firstOrFail();
        if (! $admin->isAdmin() || ! $worker->isEmployee() || ! $worker->duDieuKienTruyCap()
            || ! $worker->employee?->store?->dang_hoat_dong) {
            throw new \RuntimeException('Cần tài khoản mẫu và cửa hàng đang hoạt động.');
        }
        $today = $clock->now()->setTimezone(config('attendance.timezone'))->startOfDay();
        DB::transaction(function () use ($admin, $worker, $today, $clock, $attendance, $rules, $requests) {
            VaiTro::where('slug', 'admin')->lockForUpdate()->firstOrFail();
            $store = $worker->employee->cua_hang_id;
            $position = ChucVu::firstOrCreate(['ma' => 'PV-TG'], [
                'ten' => 'Nhân viên phục vụ theo giờ', 'luong_co_ban' => 0, 'luong_theo_gio' => 36000, 'dang_hoat_dong' => true,
            ]);
            $colleague = TaiKhoan::firstOrCreate(['email' => self::COLLEAGUE], [
                'ten' => 'Ngô Minh Khoa', 'password' => 'Colleague123!',
                'vai_tro_id' => VaiTro::where('slug', 'employee')->firstOrFail()->id,
            ]);
            $employee = $colleague->employee()->firstOrCreate(['ma_nhan_vien' => 'NV003'], [
                'cua_hang_id' => $store, 'chuc_vu_id' => $position->id, 'dang_hoat_dong' => true,
                'hinh_thuc_tra_luong' => 'hourly', 'ngay_vao_lam' => $today->subDays(45)->toDateString(),
            ]);
            $colleague->refresh();
            if (! $colleague->isEmployee() || ! $colleague->duDieuKienTruyCap()
                || $employee->cua_hang_id !== $store || $employee->chuc_vu_id !== $position->id) {
                throw new \RuntimeException('Tài khoản đồng nghiệp mẫu không đúng cấu hình.');
            }

            $afternoon = CaLamViec::firstOrCreate(['ma' => 'BS-CH-02'], [
                'cua_hang_id' => $store, 'ten' => 'Ca chiều phục vụ', 'gio_bat_dau' => '14:00:00',
                'gio_ket_thuc' => '20:00:00', 'so_phut_nghi' => 30, 'dang_hoat_dong' => true,
            ]);
            $night = CaLamViec::firstOrCreate(['ma' => 'BS-DEM-02'], [
                'cua_hang_id' => $store, 'ten' => 'Ca khuya phục vụ', 'gio_bat_dau' => '22:00:00',
                'gio_ket_thuc' => '06:00:00', 'so_phut_nghi' => 30, 'dang_hoat_dong' => true,
            ]);

            $period = KyLuong::where('ten', self::PERIOD)->first();
            if (! $period) {
                $period = $this->createPeriod($today);
                if ($period) {
                    // Ghi nhận mức lương trước ngày bắt đầu kỳ để tính đúng đơn giá theo lịch sử.
                    $when = CarbonImmutable::parse($period->ngay_bat_dau->toDateString(), config('attendance.timezone'))
                        ->subDay()->utc();
                    $this->evidence($admin, 'positions', $position->id, ['base_salary' => $position->luong_co_ban, 'hourly_rate' => $position->luong_theo_gio], $when);
                    $this->evidence($admin, 'employees', $employee->id, [
                        'position_id' => $position->id, 'pay_basis' => 'hourly', 'hire_date' => $employee->ngay_vao_lam->toDateString(),
                        'active' => true, 'deleted_at' => null,
                    ], $when);
                    $past = $this->assign($employee, $night, $period->ngay_ket_thuc->toDateString(), $rules);
                    if ($past) {
                        [$start, $end] = $clock->interval($past);
                        $attendance->correct($admin, $past->id, [
                            'check_in_at' => $start->toIso8601String(), 'check_out_at' => $end->toIso8601String(),
                            'schedule_version' => $clock->scheduleVersion($past), 'revision' => 0,
                            'reason' => 'Đối soát giờ vào, ra theo sổ giao ca',
                        ], null);
                    }
                }
            }

            $leaveReason = 'Giải quyết việc gia đình';
            if (! YeuCauNghiPhep::where('nhan_vien_id', $worker->employee->id)->where('ly_do', $leaveReason)->exists()) {
                $day = $today->addDays(8)->toDateString();
                $this->assign($worker->employee, $afternoon, $day, $rules);
                try {
                    $requests->leave($worker, ['leave_type' => 'personal', 'start_date' => $day, 'end_date' => $day, 'reason' => $leaveReason]);
                } catch (ValidationException $exception) {
                    $this->command?->warn($exception->getMessage());
                }
            }

            $exchangeReason = 'Đổi lịch để giải quyết việc cá nhân';
            if (! YeuCauDoiCa::where('nhan_vien_gui_id', $worker->employee->id)->where('ly_do', $exchangeReason)->exists()) {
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
                $this->command?->info("Kỳ lương #{$period->id}, nhân viên mẫu #{$employee->id}, cửa hàng #{$store}.");
            }
        }, 3);
    }

    private function createPeriod(CarbonImmutable $today): ?KyLuong
    {
        for ($offset = 2; $offset < 30; $offset += 3) {
            $end = $today->subDays($offset);
            $start = $end->subDays(2);
            if (! KyLuong::whereDate('ngay_bat_dau', '<=', $end)->whereDate('ngay_ket_thuc', '>=', $start)->exists()) {
                return KyLuong::create(['ten' => self::PERIOD, 'ngay_bat_dau' => $start, 'ngay_ket_thuc' => $end, 'trang_thai' => 'open']);
            }
        }

        $this->command?->warn('Không có khoảng ngày trống cho kỳ lương mẫu.');

        return null;
    }

    private function assign(NhanVien $employee, CaLamViec $shift, string $day, QuyTacPhanCa $rules): ?LichLamViec
    {
        $employee = NhanVien::lockForUpdate()->findOrFail($employee->id);
        $date = CarbonImmutable::parse($day);
        $nearby = LichLamViec::where('nhan_vien_id', $employee->id)
            ->whereBetween('ngay_lam_viec', [$date->subDay()->toDateString(), $date->addDay()->toDateString()])
            ->with('shift')->lockForUpdate()->get();
        if ($nearby->contains(fn ($row) => $row->ngay_lam_viec->toDateString() === $day)) {
            return null;
        }
        try {
            $rules->kiemTraPhanCa($employee->id, $shift, $day, $nearby);
        } catch (ValidationException $exception) {
            $this->command?->warn($exception->getMessage());

            return null;
        }

        return LichLamViec::create([
            'nhan_vien_id' => $employee->id, 'ca_lam_viec_id' => $shift->id, 'cua_hang_id' => $employee->cua_hang_id,
            'ngay_lam_viec' => $day, 'trang_thai' => 'scheduled', 'ghi_chu' => 'Phân ca phục vụ',
        ])->refresh();
    }

    private function evidence(TaiKhoan $admin, string $table, int $id, array $values, CarbonImmutable $when): void
    {
        $audit = new NhatKyHoatDong([
            'tai_khoan_id' => $admin->id, 'hanh_dong' => 'compensation.observed', 'ten_bang' => $table,
            'ban_ghi_id' => $id, 'gia_tri_moi' => $values,
        ]);
        $audit->created_at = $when;
        $audit->updated_at = $when;
        $audit->save();
    }
}
