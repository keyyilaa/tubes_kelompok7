<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// ---------- Pengunjung ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/informasi', [PageController::class, 'info'])->name('info');
Route::get('/peta', [PageController::class, 'map'])->name('map');

Route::get('/tiket', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tiket', [TicketController::class, 'store'])->middleware('throttle:orders')->name('tickets.store');
Route::get('/tiket/{order}', [TicketController::class, 'show'])->name('tickets.show');

Route::prefix('pembayaran/{order}')->name('payment.')->controller(PaymentController::class)->group(function () {
    Route::get('/metode', 'methods')->name('methods');
    Route::post('/metode', 'choose')->middleware('throttle:orders')->name('choose');
    Route::get('/', 'show')->name('show');
    Route::post('/cek', 'check')->name('check');
    Route::get('/status', 'status')->middleware('throttle:payment-status')->name('status');
    Route::post('/batal', 'cancel')->name('cancel');
    Route::get('/kedaluwarsa', 'expired')->name('expired');
    Route::post('/ulang', 'retry')->name('retry');
    Route::post('/simulasi', 'simulate')->name('simulate');
});
Route::post('/pembayaran-notifikasi', [PaymentController::class, 'notify'])->name('payment.notify');

Route::get('/keluhan', [ComplaintController::class, 'create'])->name('complaints.create');
Route::post('/keluhan', [ComplaintController::class, 'store'])->middleware('throttle:complaints')->name('complaints.store');

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'create'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('/tiket', [Admin\TicketAdminController::class, 'index'])->name('tickets');
        Route::post('/tiket/{order:id}/checkin', [Admin\TicketAdminController::class, 'checkin'])->name('tickets.checkin');
        Route::post('/tiket/pengaturan', [Admin\TicketAdminController::class, 'settings'])->name('tickets.settings');

        Route::get('/informasi', [Admin\InfoAdminController::class, 'index'])->name('info');
        Route::post('/informasi', [Admin\InfoAdminController::class, 'update'])->name('info.update');
        Route::post('/pengumuman', [Admin\InfoAdminController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::put('/pengumuman/{announcement}', [Admin\InfoAdminController::class, 'updateAnnouncement'])->name('announcements.update');
        Route::delete('/pengumuman/{announcement}', [Admin\InfoAdminController::class, 'destroyAnnouncement'])->name('announcements.destroy');

        Route::get('/keluhan', [Admin\ComplaintAdminController::class, 'index'])->name('complaints');
        Route::post('/keluhan/{complaint}', [Admin\ComplaintAdminController::class, 'update'])->name('complaints.update');

        Route::get('/peta', [Admin\MapAdminController::class, 'index'])->name('map');
        Route::post('/peta', [Admin\MapAdminController::class, 'store'])->name('map.store');
        Route::put('/peta/{point}', [Admin\MapAdminController::class, 'update'])->name('map.update');
        Route::delete('/peta/{point}', [Admin\MapAdminController::class, 'destroy'])->name('map.destroy');
    });
});
