<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChucVu extends Model
{
    use AnhXaCotNghiepVu, HasFactory, SoftDeletes;

    protected $table = 'chuc_vu';

    protected $fillable = [
        'ten',
        'ma',
        'luong_co_ban',
        'luong_theo_gio',
        'mo_ta',
        'dang_hoat_dong',
    ];

    protected $hidden = ['luong_co_ban', 'luong_theo_gio'];

    protected $casts = [
        'luong_co_ban' => 'decimal:0',
        'luong_theo_gio' => 'decimal:0',
        'dang_hoat_dong' => 'boolean',
    ];

    public function employees(): HasMany
    {
        return $this->hasMany(NhanVien::class, 'chuc_vu_id');
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(CaLamViec::class, 'chuc_vu_id');
    }
}
