<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class YeuCauNghiPhep extends Model
{
    use AnhXaCotNghiepVu, HasFactory, SoftDeletes;

    public const TEN_BANG_LICH_SU = 'leave_requests';

    protected $table = 'yeu_cau_nghi_phep';

    protected $fillable = [
        'nhan_vien_id',
        'nguoi_duyet_id',
        'loai_nghi_phep',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'tong_so_ngay',
        'ly_do',
        'trang_thai',
        'ghi_chu_nguoi_duyet',
        'cua_hang_id',
        'thoi_diem_xu_ly',
        'lich_su_lich_lam',
    ];

    protected $casts = [
        'ngay_bat_dau' => 'date',
        'ngay_ket_thuc' => 'date',
        'tong_so_ngay' => 'integer',
        'thoi_diem_xu_ly' => 'immutable_datetime',
        'lich_su_lich_lam' => 'array',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(CuaHang::class, 'cua_hang_id')->withTrashed();
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'nguoi_duyet_id');
    }
}
