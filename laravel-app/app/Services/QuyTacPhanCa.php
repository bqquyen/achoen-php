<?php

namespace App\Services;

use App\Models\YeuCauNghiPhep;
use App\Models\CaLamViec;
use App\Models\LichLamViec;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class QuyTacPhanCa
{
    public function interval(CaLamViec $ca_lam, string $day): array
    {
        return $ca_lam->khoangThoiGian($day, config('attendance.timezone'));
    }

    public function overlaps(array $left, array $right): bool
    {
        return $left[0] < $right[1] && $right[0] < $left[1];
    }

    public function leaveInterval(string $start, string $end): array
    {
        $zone = config('attendance.timezone');

        return [CarbonImmutable::parse($start, $zone), CarbonImmutable::parse($end, $zone)->addDay()];
    }

    public function hasAttendance(LichLamViec $lich_lam): bool
    {
        return $lich_lam->gio_vao !== null || $lich_lam->gio_ra !== null || $lich_lam->attendance !== null;
    }

    public function kiemTraPhanCa(int $nhan_vien, CaLamViec $ca_lam, string $day, Collection $existing, bool $cancelled = false, ?Collection $approvedLeave = null): void
    {
        $interval = $this->interval($ca_lam, $day);
        foreach ($existing as $other) {
            $sameDay = $other->ngay_lam_viec->toDateString() === $day;
            if ($sameDay && $other->ca_lam_viec_id === $ca_lam->id) {
                $this->invalid('Nhân viên đã được phân công ca làm vào ngày này');
            }
            if (! $cancelled && $other->trang_thai !== 'cancelled'
                && $this->overlaps($interval, $this->interval($other->shift, $other->ngay_lam_viec->toDateString()))) {
                $this->invalid('Ca làm trùng lặp với ca làm đã có: '.$other->shift->ten);
            }
            if ($sameDay) {
                $this->invalid('Nhân viên đã được phân công ca làm vào ngày này');
            }
        }
        if (! $cancelled) {
            $this->kiemTraKhongTrungLichNghi($nhan_vien, $ca_lam, $day, $approvedLeave);
        }
    }

    public function kiemTraKhongTrungLichNghi(int $nhan_vien, CaLamViec $ca_lam, string $day, ?Collection $approvedLeave = null): void
    {
        $interval = $this->interval($ca_lam, $day);
        $leave = $approvedLeave ?? YeuCauNghiPhep::where('nhan_vien_id', $nhan_vien)->where('trang_thai', 'approved')
            ->whereDate('ngay_bat_dau', '<=', $interval[1]->toDateString())
            ->whereDate('ngay_ket_thuc', '>=', $day)->lockForUpdate()->get();
        foreach ($leave as $request) {
            if ($this->overlaps($interval, $this->leaveInterval($request->ngay_bat_dau->toDateString(), $request->ngay_ket_thuc->toDateString()))) {
                $this->invalid('Ca làm trùng với kỳ nghỉ đã duyệt.');
            }
        }
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['work_date' => $message]);
    }
}
