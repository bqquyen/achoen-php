<?php

namespace Database\Seeders;

use App\Models\NhanVien;
use App\Models\CaLamViec;
use App\Models\TaiKhoan;
use App\Models\LichLamViec;
use App\Services\DongHoChamCong;
use App\Services\DichVuChamCong;
use App\Services\QuyTacPhanCa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DuLieuMauLichLamSeeder extends Seeder
{
    public function run(DongHoChamCong $clock, DichVuChamCong $attendance, QuyTacPhanCa $rules): void
    {
        if (! app()->environment('local') || DB::connection()->getDatabaseName() !== 'achoen_php'
            || ! in_array(DB::connection()->getConfig('host'), ['localhost', '127.0.0.1'], true)) {
            throw new \RuntimeException('Chỉ thêm lịch mẫu vào achoen_php cục bộ.');
        }

        $admin = TaiKhoan::where('email', 'admin@achoen.com')->firstOrFail();
        $worker = TaiKhoan::where('email', 'employee@achoen.com')->with('employee.store')->firstOrFail();
        $employee = $worker->employee;
        if (! $admin->isAdmin() || ! $worker->isEmployee() || ! $worker->duDieuKienTruyCap() || ! $employee?->store?->dang_hoat_dong) {
            throw new \RuntimeException('Tài khoản mẫu hoặc cửa hàng không hoạt động.');
        }

        $today = $clock->now()->setTimezone(config('attendance.timezone'))->startOfDay();
        $added = 0;
        foreach ([-5, -3, -1, 1, 3] as $offset) {
            try {
                $added += DB::transaction(function () use ($employee, $offset, $today, $rules, $clock, $attendance, $admin) {
                    $worker = NhanVien::lockForUpdate()->findOrFail($employee->id);
                    $day = $today->addDays($offset)->toDateString();
                    // Chỉ thêm trên ngày trống. Giữ nguyên kể cả lịch cũ đã hủy.
                    $nearby = LichLamViec::where('nhan_vien_id', $worker->id)
                        ->whereBetween('ngay_lam_viec', [$today->addDays($offset - 1)->toDateString(), $today->addDays($offset + 1)->toDateString()])
                        ->lockForUpdate()->get();
                    if ($nearby->contains(fn ($schedule) => $schedule->ngay_lam_viec->toDateString() === $day)) {
                        return 0;
                    }

                    $night = $offset === -3 || $offset === 3;
                    $code = $night ? 'BS-DEM-01' : 'BS-CH-01';
                    $shift = CaLamViec::withTrashed()->firstOrCreate(['ma' => $code], [
                        'cua_hang_id' => $worker->cua_hang_id,
                        'ten' => $night ? 'Ca khuya đóng quán' : 'Ca chiều nhà hàng',
                        'gio_bat_dau' => $night ? '22:00:00' : '14:00:00',
                        'gio_ket_thuc' => $night ? '06:30:00' : '20:00:00',
                        'so_phut_nghi' => 30,
                        'dang_hoat_dong' => true,
                    ]);
                    if ($shift->trashed() || ! $shift->dang_hoat_dong || $shift->cua_hang_id !== $worker->cua_hang_id) {
                        return 0;
                    }

                    $rules->kiemTraPhanCa($worker->id, $shift, $day, $nearby->load('shift'));
                    $schedule = LichLamViec::create([
                        'nhan_vien_id' => $worker->id, 'ca_lam_viec_id' => $shift->id, 'cua_hang_id' => $worker->cua_hang_id,
                        'ngay_lam_viec' => $day, 'trang_thai' => 'scheduled', 'ghi_chu' => 'Phân ca phục vụ tại Bến Sông',
                    ])->refresh();

                    if ($offset < 0) {
                        [$start, $end] = $clock->interval($schedule);
                        if ($end->lt($clock->now())) {
                            $attendance->correct($admin, $schedule->id, [
                                'check_in_at' => $start->addMinutes($night ? 8 : 0)->toIso8601String(),
                                'check_out_at' => $end->subMinutes($night ? 5 : 0)->toIso8601String(),
                                'schedule_version' => $clock->scheduleVersion($schedule),
                                'revision' => 0,
                                'reason' => 'Đối soát giờ vào, ra theo sổ giao ca',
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
