<?php

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

if (! $app->environment('local') || !in_array(DB::connection()->getDatabaseName(), ['achoen_php', 'achoen_php_laravel_check'], true)
    || !in_array(DB::connection()->getConfig('host'), ['localhost', '127.0.0.1'], true)) {
    throw new RuntimeException('Tài khoản demo chỉ được cập nhật trên database đồ án cục bộ.');
}

DB::transaction(function () {
    foreach (['admin' => 'Admin123', 'manager' => 'Manager123', 'employee' => 'Employee123'] as $role => $password) {
        $email = $role.'@achoen.com';
        $user = User::query()->whereIn('email', [$email, $role.'@achoen.test'])
            ->whereHas('role', fn ($query) => $query->where('slug', $role))
            ->lockForUpdate()->sole();
        $user->forceFill(['email' => $email, 'password' => Hash::make($password)])->save();
    }
});
