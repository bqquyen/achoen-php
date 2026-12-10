<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChiTietLuong extends Model
{
    use AnhXaCotNghiepVu, HasFactory;

    protected $table = 'chi_tiet_luong';

    protected $fillable = [
        'bang_luong_id',
        'mo_ta',
        'so_tien',
        'loai',
    ];

    protected $casts = [
        'so_tien' => 'decimal:0',
    ];

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(BangLuong::class, 'bang_luong_id');
    }
}