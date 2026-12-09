<?php

function login(): void
{
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $errors = [];

    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }
    if ($password === '') {
        $errors['password'] = 'Vui lòng nhập mật khẩu.';
    } elseif (strlen($password) > 72 || str_contains($password, "\0")) {
        $errors['password'] = 'Mật khẩu không hợp lệ.';
    }

    if ($errors) {
        http_response_code(422);
        view('auth/login', 'Đăng nhập', ['email' => $email, 'errors' => $errors]);
        return;
    }

    $pdo = db();
    $user = findLoginUser($pdo, $email);
    // Dùng cùng phép kiểm tra hash để phản hồi đồng nhất khi email không tồn tại.
    $hash = $user['password_hash'] ?? '$2y$10$FrqTCDwx3zD7H/CrS3wkL.X16lpkZwufTpIgnUIGPJo/aiKS2kgfy';
    if (!password_verify($password, $hash) || !$user) {
        http_response_code(401);
        view('auth/login', 'Đăng nhập', ['email' => $email, 'message' => 'Email hoặc mật khẩu không đúng.']);
        return;
    }

    if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
        updatePasswordHash($pdo, (int) $user['id'], $hash, password_hash($password, PASSWORD_DEFAULT));
    }

    // Đổi mã phiên khi chuyển từ khách sang người dùng đã xác thực.
    session_regenerate_id(true);
    $_SESSION = ['user_id' => (int) $user['id']];
    redirect('account');
}

function logout(): void
{
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    unset($cookie["lifetime"]);
    $cookie['expires'] = time() - 3600;
    setcookie(session_name(), '', $cookie);
    session_destroy();
    redirect();
}
