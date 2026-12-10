<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NhatKyHoatDong extends Model
{
    use AnhXaCotNghiepVu, HasFactory;

    protected $table = 'nhat_ky_hoat_dong';

    protected $fillable = [
        'tai_khoan_id',
        'hanh_dong',
        'ten_bang',
        'ban_ghi_id',
        'gia_tri_cu',
        'gia_tri_moi',
        'dia_chi_ip',
    ];

    protected $casts = [
        'gia_tri_cu' => 'array',
        'gia_tri_moi' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'tai_khoan_id');
    }
}