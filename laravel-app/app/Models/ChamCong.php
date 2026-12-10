<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChamCong extends Model
{
    use AnhXaCotNghiepVu, HasFactory;

    protected $table = 'cham_cong';

    protected $fillable = [
        'nhan_vien_id',
        'lich_lam_viec_id',
        'ca_lam_viec_id',
        'thoi_diem_vao',
        'thoi_diem_ra',
        'bat_dau_du_kien',
        'ket_thuc_du_kien',
        'so_phut_nghi_du_kien',
        'so_giay_lam_thuc_te',
        'phien_ban',
        'so_phut_di_muon',
        'so_phut_ve_som',
        'so_phut_tang_ca',
        'trang_thai',
        'ghi_chu',
    ];

    protected $casts = [
        'thoi_diem_vao' => 'immutable_datetime',
        'thoi_diem_ra' => 'immutable_datetime',
        'bat_dau_du_kien' => 'immutable_datetime',
        'ket_thuc_du_kien' => 'immutable_datetime',
        'so_phut_nghi_du_kien' => 'integer',
        'so_giay_lam_thuc_te' => 'integer',
        'phien_ban' => 'integer',
        'so_phut_di_muon' => 'integer',
        'so_phut_ve_som' => 'integer',
        'so_phut_tang_ca' => 'integer',
    ];

    public function khopLichLamViec(LichLamViec $schedule): bool
    {
        return $this->nhan_vien_id === $schedule->nhan_vien_id
            && ($this->ca_lam_viec_id === null || $this->ca_lam_viec_id === $schedule->ca_lam_viec_id);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_id');
    }

    public function workSchedule(): BelongsTo
    {
        return $this->belongsTo(LichLamViec::class, 'lich_lam_viec_id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(CaLamViec::class, 'ca_lam_viec_id');
    }
}
