<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Models\TaiKhoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class DieuKhienHoSo
{
    public function show(Request $request)
    {
        return view('profile.show', ['account' => $request->user()->load('role', 'employee.store', 'employee.position')]);
    }

    public function update(UpdateProfileRequest $request)
    {
        DB::transaction(function () use ($request) {
            $account = $request->user();
            $account->update($request->safe()->only(['name', 'email']));
            $account->employee?->update($request->safe()->only(['phone', 'address', 'date_of_birth']));
        }, 3);

        return redirect()->route('profile.show')->with('status', 'Cập nhật hồ sơ thành công.');
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $account = DB::transaction(function () use ($request) {
            $account = TaiKhoan::lockForUpdate()->findOrFail($request->user()->id);
            if (! Hash::check($request->validated('current_password'), $account->password)) {
                throw ValidationException::withMessages(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
            }
            $account->update(['password' => $request->validated('password')]);
            $account->thuHoiPhienTrinhDuyet();

            return $account;
        }, 3);

        $guard = Auth::guard('web');
        $guard->logoutCurrentDevice();
        $guard->login($account);
        $request->session()->regenerate(true);
        $request->session()->put('account_session_version', $account->session_version);

        return redirect()->route('profile.show')->with('status', 'Đổi mật khẩu thành công.');
    }
}
