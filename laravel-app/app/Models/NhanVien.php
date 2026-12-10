<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class NhanVien extends Model
{
    use AnhXaCotNghiepVu, HasFactory, SoftDeletes;

    protected $table = 'nhan_vien';

    protected $fillable = [
        'tai_khoan_id',
        'cua_hang_id',
        'chuc_vu_id',
        'hinh_thuc_tra_luong',
        'ma_nhan_vien',
        'so_dien_thoai',
        'dia_chi',
        'ngay_sinh',
        'ngay_vao_lam',
        'dang_hoat_dong',
    ];

    protected $hidden = ['hinh_thuc_tra_luong'];

    protected $casts = [
        'ngay_sinh' => 'date',
        'ngay_vao_lam' => 'date',
        'dang_hoat_dong' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'tai_khoan_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(CuaHang::class, 'cua_hang_id');
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(ChucVu::class, 'chuc_vu_id');
    }

    public function workSchedules(): HasMany
    {
        return $this->hasMany(LichLamViec::class, 'nhan_vien_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(ChamCong::class, 'nhan_vien_id');
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(YeuCauNghiPhep::class, 'nhan_vien_id');
    }

    public function shiftExchangeRequests(): HasMany
    {
        return $this->hasMany(YeuCauDoiCa::class, 'nhan_vien_gui_id');
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(BangLuong::class, 'nhan_vien_id');
    }
}
