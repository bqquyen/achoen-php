<?php

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/Models/User.php';
require __DIR__ . '/app/Controllers/AuthController.php';

// Mỗi địa chỉ có phương thức và quyền truy cập được khai báo rõ ràng.
$routes = [
    'login' => ['GET', []],
    'sign-in' => ['POST', []],
    'account' => ['GET', ['admin', 'manager', 'employee']],
    'admin-access' => ['GET', ['admin']],
    'logout' => ['POST', []],
];

$page = $_GET['page'] ?? 'login';
$method = $_SERVER['REQUEST_METHOD'];

try {
    if (!is_string($page) || !isset($routes[$page])) {
        http_response_code(404);
        view('auth/message', 'Không tìm thấy trang');
        return;
    }

    [$allowedMethod, $roles] = $routes[$page];
    if ($method !== $allowedMethod && !($method === 'HEAD' && $allowedMethod === 'GET')) {
        header('Allow: ' . $allowedMethod . ($allowedMethod === 'GET' ? ', HEAD' : ''));
        http_response_code(405);
        view('auth/message', 'Phương thức không được hỗ trợ');
        return;
    }

    if ($method === 'POST') {
        $token = $_POST['csrf'] ?? null;
        if (!is_string($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
            http_response_code(403);
            view('auth/message', 'Phiên biểu mẫu không hợp lệ', ['message' => 'Vui lòng mở lại biểu mẫu và thử lại.']);
            return;
        }
    }

    $user = false;
    if (isset($_SESSION['user_id']) && $page !== 'logout') {
        $user = findSessionUser(db(), $_SESSION['user_id']);
        if (!$user) {
            unset($_SESSION['user_id']);
        }
    }

    if ($page === 'logout') {
        logout();
        return;
    }

    if ($roles !== []) {
        if (!$user) {
            redirect();
        }
        if (!in_array($user['role'], $roles, true)) {
            http_response_code(403);
            view('auth/unauthorized', 'Bạn không có quyền truy cập');
            return;
        }
    } elseif ($user) {
        redirect('account');
    }

    switch ($page) {
        case 'sign-in':
            login();
            break;
        case 'account':
            view('auth/account', 'Tài khoản', ['user' => $user]);
            break;
        case 'admin-access':
            view('auth/message', 'Quyền quản trị', ['message' => 'Tài khoản có quyền quản trị.']);
            break;
        default:
            view('auth/login', 'Đăng nhập');
    }
} catch (PDOException | RuntimeException $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    view('auth/message', 'Hệ thống tạm thời không khả dụng', ['message' => 'Vui lòng kiểm tra cấu hình hoặc thử lại sau.']);
}
