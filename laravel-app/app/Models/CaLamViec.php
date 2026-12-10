<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Support\Carbon;

class CaLamViec extends Model
{
    use AnhXaCotNghiepVu, HasFactory, SoftDeletes;

    protected $table = 'ca_lam_viec';

    protected $fillable = [
        'cua_hang_id',
        'chuc_vu_id',
        'ten',
        'ma',
        'gio_bat_dau',
        'gio_ket_thuc',
        'so_phut_nghi',
        'dang_hoat_dong',
    ];

    protected $casts = [
        'so_phut_nghi' => 'integer',
        'dang_hoat_dong' => 'boolean',
    ];

    public function khoangThoiGian(string $day, ?string $timezone = null): array
    {
        $start = Carbon::parse($day.' '.$this->gio_bat_dau, $timezone);
        $end = Carbon::parse($day.' '.$this->gio_ket_thuc, $timezone);

        return [$start, $end->lt($start) ? $end->addDay() : $end];
    }

    public function soPhutLamViec(): int
    {
        [$start, $end] = $this->khoangThoiGian('2000-01-01');

        return (int) $start->diffInMinutes($end) - ($this->so_phut_nghi ?? 0);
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
        return $this->hasMany(LichLamViec::class, 'ca_lam_viec_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(ChamCong::class, 'ca_lam_viec_id');
    }
}