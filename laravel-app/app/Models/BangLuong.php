<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BangLuong extends Model
{
    use AnhXaCotNghiepVu, HasFactory;

    protected $table = 'bang_luong';

    protected $fillable = [
        'ky_luong_id',
        'nhan_vien_id',
        'cua_hang_id',
        'so_giay_lam_thuc_te',
        'hinh_thuc_tra_luong',
        'luong_theo_gio',
        'dau_vao_tinh_luong',
        'ma_bam_nguon',
        'luong_co_ban',
        'tien_tang_ca',
        'phu_cap',
        'khau_tru',
        'tong_luong',
        'trang_thai',
    ];

    protected $hidden = ['dau_vao_tinh_luong', 'ma_bam_nguon'];

    protected $appends = ['employee_name', 'employee_code', 'store_name', 'review_version', 'reconciliation_count', 'zero_rate', 'period_ends_at', 'unfinished_until'];

    public function getReviewVersionAttribute(): ?string
    {
        if ($this->ma_bam_nguon === null || $this->trang_thai !== 'draft') {
            return null;
        }

        $inputs = $this->dau_vao_tinh_luong;

        return hash('sha256', json_encode([
            $this->ma_bam_nguon, $this->cua_hang_id, $inputs['payroll_store_name'], $inputs['period_rate'], $inputs['manual_fixed_amount'],
            $inputs['compensation_reason'], $inputs['adjustment_reason'], $inputs['submitted_period_rate'] ?? null,
            array_map(fn ($issue) => [$issue['attendance_id'] ?? null, $issue['schedule_id'] ?? null, $issue['reason']], $inputs['issues']), $this->phu_cap, $this->khau_tru,
        ], JSON_THROW_ON_ERROR));
    }

    public function getPeriodEndsAtAttribute(): ?string
    {
        return $this->trang_thai === 'draft' ? ($this->dau_vao_tinh_luong['period_ends_at'] ?? null) : null;
    }

    public function getUnfinishedUntilAttribute(): ?string
    {
        return $this->trang_thai === 'draft' ? ($this->dau_vao_tinh_luong['unfinished_until'] ?? null) : null;
    }

    public function getReconciliationCountAttribute(): int
    {
        return count($this->dau_vao_tinh_luong['issues'] ?? []);
    }

    public function getZeroRateAttribute(): bool
    {
        return $this->dau_vao_tinh_luong['zero_rate'] ?? false;
    }

    public function getEmployeeNameAttribute(): ?string
    {
        return $this->dau_vao_tinh_luong['employee_name'] ?? null;
    }

    public function getEmployeeCodeAttribute(): ?string
    {
        return $this->dau_vao_tinh_luong['employee_code'] ?? null;
    }

    public function getStoreNameAttribute(): ?string
    {
        return $this->dau_vao_tinh_luong['payroll_store_name'] ?? null;
    }

    protected $casts = [
        'so_giay_lam_thuc_te' => 'integer',
        'dau_vao_tinh_luong' => 'array',
        'luong_theo_gio' => 'decimal:0',
        'luong_co_ban' => 'decimal:0',
        'tien_tang_ca' => 'decimal:0',
        'phu_cap' => 'decimal:0',
        'khau_tru' => 'decimal:0',
        'tong_luong' => 'decimal:0',
    ];

    public function payrollPeriod(): BelongsTo
    {
        return $this->belongsTo(KyLuong::class, 'ky_luong_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'nhan_vien_id')->withTrashed();
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(CuaHang::class, 'cua_hang_id')->withTrashed();
    }

    public function details(): HasMany
    {
        return $this->hasMany(ChiTietLuong::class, 'bang_luong_id');
    }
}
