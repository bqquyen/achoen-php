<?php

// Chỉ dùng cho lần chuyển đổi Phase 1 trên máy local sau khi backup.
require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$db = Illuminate\Support\Facades\DB::connection();
if ($db->getDatabaseName() !== 'achoen_php' || !in_array($db->getConfig('host'), ['localhost', '127.0.0.1'], true)) {
    throw new RuntimeException('Chỉ chạy với database achoen_php cục bộ.');
}

$backups = glob(dirname(__DIR__, 3).'/.local-backups/achoen_php-before-laravel-*.sql');
if (!array_filter($backups, fn ($file) => filesize($file) > 0)) {
    throw new RuntimeException('Chưa có file sao lưu Phase 1.');
}

$source = 'achoen_php';
$stage = 'achoen_php_laravel_check';
$phaseOne = [
    'roles','users','stores','positions','employees','shifts','leave_requests','work_schedules',
    'attendances','shift_exchange_requests','payroll_periods','payrolls','audit_logs',
];
$tables = fn ($name) => array_column($db->select(
    'SELECT TABLE_NAME AS name FROM information_schema.TABLES WHERE TABLE_SCHEMA=? AND TABLE_TYPE=?',
    [$name, 'BASE TABLE']
), 'name');
$currentTables = $tables($source);
$stagedTables = $tables($stage);
if (array_diff($currentTables, $phaseOne) || array_diff($phaseOne, $currentTables)
    || array_diff($phaseOne, $stagedTables) || !in_array('migrations', $stagedTables, true)) {
    throw new RuntimeException('Schema nguồn hoặc schema thử nghiệm không cùng cấu trúc đã duyệt.');
}

$changes = [];
foreach ($phaseOne as $table) {
    $oldCount = $db->table("$source.$table")->count();
    $newCount = $db->table("$stage.$table")->count();
    if ($oldCount !== $newCount) {
        throw new RuntimeException("Số bản ghi không khớp cho bảng $table.");
    }
    $changes[] = "`$source`.`$table` TO `$source`.`phase1_$table`";
}
foreach ($stagedTables as $table) {
    if (!preg_match('/^[a-z_]+$/D', $table)) {
        throw new RuntimeException('Tên bảng staging không hợp lệ.');
    }
    $changes[] = "`$stage`.`$table` TO `$source`.`$table`";
}
if (($argv[1] ?? '') !== '--apply') {
    echo "Đối chiếu 13 bảng thành công. Dùng --apply để đổi bảng trong một lệnh.\n";
    exit;
}
$db->statement('RENAME TABLE '.implode(', ', $changes));
echo "Đã chuyển schema của achoen_php. Các bảng Phase 1 được giữ với tiền tố phase1_.\n";
