<?php

namespace App\Policies;

use App\Models\LichLamViec;
use App\Models\TaiKhoan;

/**
 * Work Schedule Policy
 *
 * Authorization rules for work schedule management:
 * - ADMIN: manage all schedules
 * - MANAGER: manage schedules within assigned stores
 * - EMPLOYEE: view only their own schedule
 */
class ChinhSachLichLamViec
{
    public function viewAny(TaiKhoan $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function view(TaiKhoan $user, LichLamViec $schedule): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $schedule->cua_hang_id === $user->employee?->cua_hang_id;
        }

        // NhanVien can only view their own schedule
        return $user->isEmployee() && $schedule->nhan_vien_id === $user->employee?->id;
    }

    public function create(TaiKhoan $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function update(TaiKhoan $user, LichLamViec $schedule): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $schedule->cua_hang_id === $user->employee?->cua_hang_id;
        }

        return false;
    }

    public function delete(TaiKhoan $user, LichLamViec $schedule): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Managers can delete schedules in their store
        if ($user->isManager()) {
            return $schedule->cua_hang_id === $user->employee?->cua_hang_id;
        }

        return false;
    }
}
