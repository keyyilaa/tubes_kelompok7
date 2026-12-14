<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// ---------- FONDASI: Beranda dan login admin ----------
Route::get('/', HomeController::class)->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'create'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
    });
});

// ---------- FITUR ----------
// Tiap fitur punya file route sendiri di routes/fitur/ dan dimuat otomatis:
// tiket.php, informasi.php, keluhan.php, peta.php
foreach (glob(__DIR__.'/fitur/*.php') ?: [] as $file) {
    require $file;
}
