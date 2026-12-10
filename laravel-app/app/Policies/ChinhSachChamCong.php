<?php

namespace App\Policies;

use App\Models\TaiKhoan;
use App\Models\LichLamViec;

class ChinhSachChamCong
{
    public function viewAny(TaiKhoan $user): bool
    {
        return $user->duDieuKienTruyCap();
    }

    public function view(TaiKhoan $user, LichLamViec $schedule): bool
    {
        return $user->duDieuKienTruyCap() && match (true) {
            $user->isAdmin() => true,
            $user->isManager() => $user->employee->cua_hang_id === $schedule->cua_hang_id,
            $user->isEmployee() => $user->employee->id === $schedule->nhan_vien_id,
            default => false,
        };
    }

    public function punch(TaiKhoan $user, LichLamViec $schedule): bool
    {
        return $user->isEmployee() && $this->view($user, $schedule);
    }

    public function correct(TaiKhoan $user, LichLamViec $schedule): bool
    {
        return ($user->isAdmin() || $user->isManager()) && $this->view($user, $schedule);
    }
}
