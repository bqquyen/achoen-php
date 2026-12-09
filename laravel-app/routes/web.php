<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\ShiftExchangeRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayrollPeriodController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\WorkScheduleController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'))->name('home');
Route::middleware('guest')->group(function () {
    Route::get('login', [SessionController::class, 'create'])->name('login');
    Route::post('login', [SessionController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});
Route::middleware(['auth', 'account.eligible'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::resource('shifts', ShiftController::class);
    Route::post('shifts/{shift}/activate', [ShiftController::class, 'activate'])->name('shifts.activate');
    Route::post('shifts/{shift}/deactivate', [ShiftController::class, 'deactivate'])->name('shifts.deactivate');
    Route::resource('schedules', WorkScheduleController::class)->parameters(['schedules' => 'schedule']);
    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/{schedule}', [AttendanceController::class, 'show'])->name('attendance.show');
    Route::post('attendance/{schedule}/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('attendance/{schedule}/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');
    Route::patch('attendance/{schedule}/correction', [AttendanceController::class, 'correct'])->name('attendance.correct');
    foreach (['leave-requests' => LeaveRequestController::class, 'exchange-requests' => ShiftExchangeRequestController::class] as $path => $controller) {
        Route::get($path, [$controller, 'index'])->name($path.'.index');
        Route::get($path.'/create', [$controller, 'create'])->name($path.'.create');
        Route::post($path, [$controller, 'store'])->name($path.'.store');
        Route::get($path.'/{record}', [$controller, 'show'])->whereNumber('record')->name($path.'.show');
        Route::patch($path.'/{record}/decision', [$controller, 'decide'])->whereNumber('record')->name($path.'.decide');
    }
    Route::get('payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('payroll', [PayrollController::class, 'store'])->name('payroll.store');
    Route::get('payroll/{payroll}', [PayrollController::class, 'show'])->whereNumber('payroll')->name('payroll.show');
    Route::get('payroll/{payroll}/edit', [PayrollController::class, 'edit'])->whereNumber('payroll')->name('payroll.edit');
    Route::patch('payroll/{payroll}', [PayrollController::class, 'update'])->whereNumber('payroll')->name('payroll.update');
    Route::get('payroll-periods/create', [PayrollPeriodController::class, 'create'])->name('payroll-periods.create');
    Route::post('payroll-periods', [PayrollPeriodController::class, 'store'])->name('payroll-periods.store');
    Route::get('payroll-periods/{period}/calculate', [PayrollController::class, 'create'])->whereNumber('period')->name('payroll.create');
    Route::patch('payroll-periods/{period}', [PayrollPeriodController::class, 'update'])->whereNumber('period')->name('payroll-periods.update');
    Route::get('reports', [ReportController::class, 'stats'])->name('reports.index');
    Route::resource('employees', EmployeeController::class);
    Route::resource('stores', StoreController::class);
    Route::resource('positions', PositionController::class);
    Route::view('settings', 'settings.index')->name('settings');
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::view('profile/password', 'profile.password')->name('profile.password.edit');
    Route::put('profile/password', [ProfileController::class, 'changePassword'])->middleware('throttle:10,1')->name('profile.password');
    Route::post('logout', [SessionController::class, 'destroy'])->name('logout');
});
