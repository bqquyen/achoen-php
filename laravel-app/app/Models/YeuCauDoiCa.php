<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class YeuCauDoiCa extends Model
{
    use AnhXaCotNghiepVu, HasFactory, SoftDeletes;

    public const TEN_BANG_LICH_SU = 'shift_exchange_requests';

    protected $table = 'yeu_cau_doi_ca';

    protected $fillable = [
        'nhan_vien_gui_id',
        'nhan_vien_nhan_id',
        'lich_lam_viec_id',
        'nguoi_duyet_id',
        'ly_do',
        'trang_thai',
        'ghi_chu_nguoi_duyet',
        'cua_hang_id',
        'thoi_diem_xu_ly',
        'lich_su_lich_lam',
        'lich_dich_id',
        'phien_ban_dong_y',
        'thoi_diem_phan_hoi',
    ];

    protected $casts = [
        'thoi_diem_xu_ly' => 'immutable_datetime',
        'thoi_diem_phan_hoi' => 'immutable_datetime',
        'lich_su_lich_lam' => 'array',
    ];

    public function targetSchedule(): BelongsTo
    {
        return $this->belongsTo(LichLamViec::class, 'lich_dich_id');
    }

    public function fromEmployee(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_gui_id');
    }

    public function toEmployee(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_nhan_id');
    }

    public function workSchedule(): BelongsTo
    {
        return $this->belongsTo(LichLamViec::class, 'lich_lam_viec_id');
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
