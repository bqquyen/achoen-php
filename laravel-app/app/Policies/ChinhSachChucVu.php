<?php

namespace App\Policies;

use App\Models\ChucVu;
use App\Models\TaiKhoan;

class ChinhSachChucVu
{
    public function viewAny(TaiKhoan $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function view(TaiKhoan $user, ChucVu $position): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function create(TaiKhoan $user): bool
    {
        return $user->isAdmin();
    }

    public function update(TaiKhoan $user, ChucVu $position): bool
    {
        return $user->isAdmin();
    }

    public function delete(TaiKhoan $user, ChucVu $position): bool
    {
        return $user->isAdmin();
    }

    public function restore(TaiKhoan $user, ChucVu $position): bool
    {
        return $user->isAdmin();
    }
}