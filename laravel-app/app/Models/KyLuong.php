<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KyLuong extends Model
{
    use AnhXaCotNghiepVu, HasFactory;

    protected $table = 'ky_luong';

    protected $fillable = [
        'ten',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'trang_thai',
    ];

    protected $casts = [
        'ngay_bat_dau' => 'date',
        'ngay_ket_thuc' => 'date',
    ];

    public function payrolls(): HasMany
    {
        return $this->hasMany(BangLuong::class, 'ky_luong_id');
    }
}