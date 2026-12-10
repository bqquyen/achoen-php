<?php

namespace App\Http\Controllers;

use App\Models\TaiKhoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class DieuKhienPhien
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email:rfc', 'max:150'],
            'password' => ['required', 'string', 'max:72'],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.max' => 'Mật khẩu không hợp lệ.',
        ]);

        $guard = Auth::guard('web');
        if (str_contains($credentials['password'], "\0")
            || ! $guard->attemptWhen($credentials, fn (TaiKhoan $user) => $user->duDieuKienTruyCap())) {
            throw ValidationException::withMessages(['credentials' => 'Email hoặc mật khẩu không đúng.']);
        }

        // Đổi mã phiên sau đăng nhập và ghi nhận phiên bản quyền hiện tại.
        $request->session()->regenerate();
        $request->session()->put('account_session_version', $guard->user()->session_version);

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
