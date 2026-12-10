<?php

namespace App\Policies;

use App\Models\TaiKhoan;
use Illuminate\Database\Eloquent\Builder;

class ChinhSachBangLuong
{
    public function scope(Builder $query, TaiKhoan $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isManager()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('bang_luong.nhan_vien_id', $user->employee->id)
            ->whereIn('bang_luong.trang_thai', ['confirmed', 'paid']);
    }
}
