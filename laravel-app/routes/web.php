<?php

use App\Http\Controllers\DieuKhienChamCong;
use App\Http\Controllers\DieuKhienTongQuan;
use App\Http\Controllers\DieuKhienYeuCauNghiPhep;
use App\Http\Controllers\DieuKhienYeuCauDoiCa;
use App\Http\Controllers\DieuKhienBangLuong;
use App\Http\Controllers\DieuKhienKyLuong;
use App\Http\Controllers\DieuKhienBaoCao;
use App\Http\Controllers\DieuKhienCaLamViec;
use App\Http\Controllers\DieuKhienLichLamViec;
use App\Http\Controllers\DieuKhienNhanVien;
use App\Http\Controllers\DieuKhienChucVu;
use App\Http\Controllers\DieuKhienHoSo;
use App\Http\Controllers\DieuKhienCuaHang;
use App\Http\Controllers\DieuKhienPhien;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'))->name('home');
Route::middleware('guest')->group(function () {
    Route::get('login', [DieuKhienPhien::class, 'create'])->name('login');
    Route::post('login', [DieuKhienPhien::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});
Route::middleware(['auth', 'account.eligible'])->group(function () {
    Route::get('dashboard', DieuKhienTongQuan::class)->name('dashboard');
    Route::resource('shifts', DieuKhienCaLamViec::class);
    Route::post('shifts/{shift}/activate', [DieuKhienCaLamViec::class, 'activate'])->name('shifts.activate');
    Route::post('shifts/{shift}/deactivate', [DieuKhienCaLamViec::class, 'deactivate'])->name('shifts.deactivate');
    Route::resource('schedules', DieuKhienLichLamViec::class)->parameters(['schedules' => 'schedule']);
    Route::get('attendance', [DieuKhienChamCong::class, 'index'])->name('attendance.index');
    Route::get('attendance/{schedule}', [DieuKhienChamCong::class, 'show'])->name('attendance.show');
    Route::post('attendance/{schedule}/check-in', [DieuKhienChamCong::class, 'checkIn'])->name('attendance.check-in');
    Route::post('attendance/{schedule}/check-out', [DieuKhienChamCong::class, 'checkOut'])->name('attendance.check-out');
    Route::patch('attendance/{schedule}/correction', [DieuKhienChamCong::class, 'correct'])->name('attendance.correct');
    foreach (['leave-requests' => DieuKhienYeuCauNghiPhep::class, 'exchange-requests' => DieuKhienYeuCauDoiCa::class] as $path => $controller) {
        Route::get($path, [$controller, 'index'])->name($path.'.index');
        Route::get($path.'/create', [$controller, 'create'])->name($path.'.create');
        Route::post($path, [$controller, 'store'])->name($path.'.store');
        Route::get($path.'/{record}', [$controller, 'show'])->whereNumber('record')->name($path.'.show');
        Route::patch($path.'/{record}/decision', [$controller, 'decide'])->whereNumber('record')->name($path.'.decide');
    }
    Route::get('payroll', [DieuKhienBangLuong::class, 'index'])->name('payroll.index');
    Route::post('payroll', [DieuKhienBangLuong::class, 'store'])->name('payroll.store');
    Route::get('payroll/{payroll}', [DieuKhienBangLuong::class, 'show'])->whereNumber('payroll')->name('payroll.show');
    Route::get('payroll/{payroll}/edit', [DieuKhienBangLuong::class, 'edit'])->whereNumber('payroll')->name('payroll.edit');
    Route::patch('payroll/{payroll}', [DieuKhienBangLuong::class, 'update'])->whereNumber('payroll')->name('payroll.update');
    Route::get('payroll-periods/create', [DieuKhienKyLuong::class, 'create'])->name('payroll-periods.create');
    Route::post('payroll-periods', [DieuKhienKyLuong::class, 'store'])->name('payroll-periods.store');
    Route::get('payroll-periods/{period}/calculate', [DieuKhienBangLuong::class, 'create'])->whereNumber('period')->name('payroll.create');
    Route::patch('payroll-periods/{period}', [DieuKhienKyLuong::class, 'update'])->whereNumber('period')->name('payroll-periods.update');
    Route::get('reports', [DieuKhienBaoCao::class, 'stats'])->name('reports.index');
    Route::resource('employees', DieuKhienNhanVien::class);
    Route::resource('stores', DieuKhienCuaHang::class);
    Route::resource('positions', DieuKhienChucVu::class);
    Route::view('settings', 'settings.index')->name('settings');
    Route::get('profile', [DieuKhienHoSo::class, 'show'])->name('profile.show');
    Route::put('profile', [DieuKhienHoSo::class, 'update'])->name('profile.update');
    Route::view('profile/password', 'profile.password')->name('profile.password.edit');
    Route::put('profile/password', [DieuKhienHoSo::class, 'changePassword'])->middleware('throttle:10,1')->name('profile.password');
    Route::post('logout', [DieuKhienPhien::class, 'destroy'])->name('logout');
});
