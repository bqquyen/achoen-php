<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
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
    Route::resource('employees', EmployeeController::class);
    Route::resource('stores', StoreController::class);
    Route::resource('positions', PositionController::class);
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::view('profile/password', 'profile.password')->name('profile.password.edit');
    Route::put('profile/password', [ProfileController::class, 'changePassword'])->middleware('throttle:10,1')->name('profile.password');
    Route::post('logout', [SessionController::class, 'destroy'])->name('logout');
});
