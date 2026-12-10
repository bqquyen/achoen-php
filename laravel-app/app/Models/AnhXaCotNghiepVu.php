<?php

namespace App\Models;

use App\Support\CotNghiepVu;

trait AnhXaCotNghiepVu
{
    /**
     * Forms and versioned snapshots keep their original field names.
     */
    public function fill(array $attributes)
    {
        return parent::fill(CotNghiepVu::anhXa($attributes));
    }
}
