<?php

declare(strict_types=1);

date_default_timezone_set('Asia/Ho_Chi_Minh');

$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
session_name('achoen_php');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'path' => $basePath . '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
header('Cache-Control: no-store');

function db(): PDO
{
    $path = dirname(__DIR__) . '/config/database.php';
    if (!is_file($path)) {
        throw new RuntimeException('Missing native PHP database configuration');
    }
    $config = require $path;
    // Cố định tên cơ sở dữ liệu để ứng dụng chỉ dùng dữ liệu của đồ án.
    $dsn = "mysql:host={$config['host']};port={$config['port']};dbname=achoen_php;charset=utf8mb4";

    return new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    global $basePath;
    return $basePath . '/' . $path;
}

function redirect(string $page = ''): void
{
    header('Location: ' . url($page === '' ? '' : 'index.php?page=' . $page), true, 303);
    exit;
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function view(string $template, string $title, array $data = []): void
{
    require __DIR__ . '/Views/layouts/base.php';
}
