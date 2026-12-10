<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LichLamViec extends Model
{
    use AnhXaCotNghiepVu, HasFactory;

    protected $table = 'lich_lam_viec';

    protected $fillable = [
        'nhan_vien_id',
        'ca_lam_viec_id',
        'cua_hang_id',
        'ngay_lam_viec',
        'gio_vao',
        'gio_ra',
        'trang_thai',
        'ghi_chu',
    ];

    protected $casts = [
        'phien_ban_cham_cong' => 'integer',
        'ngay_lam_viec' => 'date',
        'gio_vao' => 'string',
        'gio_ra' => 'string',
    ];

    protected static function booted(): void
    {
        static::updating(function (self $schedule) {
            if ($schedule->isDirty(['nhan_vien_id', 'cua_hang_id', 'ca_lam_viec_id', 'ngay_lam_viec', 'trang_thai', 'gio_vao', 'gio_ra'])) {
                $schedule->phien_ban_cham_cong++;
            }
        });
    }

    public function scopeCoChamCongCanDoiSoat(Builder $query): Builder
    {
        return $query->whereHas('attendance', fn (Builder $attendance) => $attendance
            ->whereColumn('cham_cong.nhan_vien_id', 'lich_lam_viec.nhan_vien_id')
            ->where(fn (Builder $scope) => $scope->whereNull('cham_cong.ca_lam_viec_id')
                ->orWhereColumn('cham_cong.ca_lam_viec_id', 'lich_lam_viec.ca_lam_viec_id'))
            ->whereNotNull('thoi_diem_vao')->whereNull('thoi_diem_ra'));
    }

    protected function ngayLamViec(): Attribute
    {
        return Attribute::set(fn ($value) => $this->asDateTime($value)->toDateString());
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(CaLamViec::class, 'ca_lam_viec_id')->withTrashed();
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(CuaHang::class, 'cua_hang_id');
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(ChamCong::class, 'lich_lam_viec_id');
    }
}
