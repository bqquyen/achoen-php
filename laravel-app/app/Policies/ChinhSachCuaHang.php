<?php

namespace App\Policies;

use App\Models\CuaHang;
use App\Models\TaiKhoan;

class ChinhSachCuaHang
{
    public function viewAny(TaiKhoan $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function view(TaiKhoan $user, CuaHang $store): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $user->employee?->cua_hang_id === $store->id;
        }

        return false;
    }

    public function create(TaiKhoan $user): bool
    {
        return $user->isAdmin();
    }

    public function update(TaiKhoan $user, CuaHang $store): bool
    {
        return $user->isAdmin();
    }

    public function delete(TaiKhoan $user, CuaHang $store): bool
    {
        return $user->isAdmin();
    }

    public function restore(TaiKhoan $user, CuaHang $store): bool
    {
        return $user->isAdmin();
    }
}