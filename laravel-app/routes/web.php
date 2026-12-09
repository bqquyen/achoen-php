<?php

use App\Http\Controllers\DashboardController;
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
    Route::resource('employees', EmployeeController::class);
    Route::resource('stores', StoreController::class);
    Route::resource('positions', PositionController::class);
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::view('profile/password', 'profile.password')->name('profile.password.edit');
    Route::put('profile/password', [ProfileController::class, 'changePassword'])->middleware('throttle:10,1')->name('profile.password');
    Route::post('logout', [SessionController::class, 'destroy'])->name('logout');
});
