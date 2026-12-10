<?php

use App\Models\TaiKhoan;

return [
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', TaiKhoan::class),
        ],
    ],
];
