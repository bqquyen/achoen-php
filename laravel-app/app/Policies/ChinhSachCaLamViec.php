<?php

namespace App\Policies;

use App\Models\CaLamViec;
use App\Models\TaiKhoan;

/**
 * CaLamViec Policy
 *
 * Authorization rules for shift management:
 * - ADMIN: manage shifts across all stores
 * - MANAGER: manage permitted shifts within assigned stores
 * - EMPLOYEE: read only relevant assigned shift information
 */
class ChinhSachCaLamViec
{
    /**
     * Determine whether the user can view any shifts.
     */
    public function viewAny(TaiKhoan $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    /**
     * Determine whether the user can view the shift.
     */
    public function view(TaiKhoan $user, CaLamViec $shift): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $shift->cua_hang_id === $user->employee?->cua_hang_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create shifts.
     */
    public function create(TaiKhoan $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    /**
     * Determine whether the user can update the shift.
     */
    public function update(TaiKhoan $user, CaLamViec $shift): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $shift->cua_hang_id === $user->employee?->cua_hang_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the shift.
     */
    public function delete(TaiKhoan $user, CaLamViec $shift): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Managers can delete shifts in their store if not referenced by active schedules
        if ($user->isManager()) {
            return $shift->cua_hang_id === $user->employee?->cua_hang_id &&
                ! $shift->workSchedules()
                    ->where('trang_thai', 'scheduled')
                    ->exists();
        }

        return false;
    }

    /**
     * Determine whether the user can activate the shift.
     */
    public function activate(TaiKhoan $user, CaLamViec $shift): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $shift->cua_hang_id === $user->employee?->cua_hang_id;
        }

        return false;
    }

    /**
     * Determine whether the user can deactivate the shift.
     */
    public function deactivate(TaiKhoan $user, CaLamViec $shift): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $shift->cua_hang_id === $user->employee?->cua_hang_id;
        }

        return false;
    }
}