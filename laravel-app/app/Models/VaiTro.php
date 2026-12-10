<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VaiTro extends Model
{
    use AnhXaCotNghiepVu, HasFactory;

    protected $table = 'vai_tro';

    protected $fillable = [
        'ten',
        'slug',
        'mo_ta',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(TaiKhoan::class, 'vai_tro_id');
    }
}