<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class TaiKhoan extends Authenticatable
{
    use AnhXaCotNghiepVu, HasFactory, Notifiable, SoftDeletes;

    protected $table = 'tai_khoan';

    protected $fillable = [
        'ten',
        'email',
        'password',
        'vai_tro_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'session_version',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'session_version' => 'integer',
        'dang_hoat_dong' => 'boolean',
    ];

    public function duDieuKienTruyCap(): bool
    {
        if (! $this->dang_hoat_dong) {
            return false;
        }

        $employee = $this->employee;
        if ($employee) {
            return $employee->dang_hoat_dong && ($this->isAdmin() || $this->isManager() || $this->isEmployee());
        }

        return $this->isAdmin();
    }

    public function thuHoiPhienTrinhDuyet(): void
    {
        $this->increment('session_version', 1, ['remember_token' => Str::random(60)]);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(VaiTro::class, 'vai_tro_id');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(NhanVien::class, 'tai_khoan_id');
    }

    public function hasRole(string $slug): bool
    {
        return $this->role && $this->role->slug === $slug;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isManager(): bool
    {
        return $this->hasRole('manager');
    }

    public function isEmployee(): bool
    {
        return $this->hasRole('employee');
    }
}
