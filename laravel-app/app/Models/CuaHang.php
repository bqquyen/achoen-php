<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CuaHang extends Model
{
    use AnhXaCotNghiepVu, HasFactory, SoftDeletes;

    protected $table = 'cua_hang';

    protected $fillable = [
        'ten',
        'dia_chi',
        'so_dien_thoai',
        'email',
        'ten_quan_ly',
        'dang_hoat_dong',
    ];

    protected $casts = [
        'dang_hoat_dong' => 'boolean',
    ];

    public function employees(): HasMany
    {
        return $this->hasMany(NhanVien::class, 'cua_hang_id');
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(CaLamViec::class, 'cua_hang_id');
    }

    public function workSchedules(): HasMany
    {
        return $this->hasMany(LichLamViec::class, 'cua_hang_id');
    }
}