<?php

namespace App\Policies;

use App\Models\NhanVien;
use App\Models\TaiKhoan;

class ChinhSachNhanVien
{
    public function viewAny(TaiKhoan $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function view(TaiKhoan $user, NhanVien $employee): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $employee->cua_hang_id === $user->employee?->cua_hang_id;
        }

        // NhanVien can only view their own record
        return $employee->tai_khoan_id === $user->id;
    }

    public function create(TaiKhoan $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function update(TaiKhoan $user, NhanVien $employee): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $employee->cua_hang_id === $user->employee?->cua_hang_id && $employee->user?->isEmployee();
        }

        return false;
    }

    public function delete(TaiKhoan $user, NhanVien $employee): bool
    {
        return $user->isAdmin();
    }

    public function restore(TaiKhoan $user, NhanVien $employee): bool
    {
        return $user->isAdmin();
    }
}