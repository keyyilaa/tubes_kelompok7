<?php

// FITUR 1: PENJUALAN TIKET (pemesanan, pembayaran, kode tiket, check-in admin)

use App\Http\Controllers\Admin\TicketAdminController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TicketController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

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

// Webhook Midtrans tidak membawa token CSRF; keasliannya dicek lewat signature_key.
Route::post('/pembayaran-notifikasi', [PaymentController::class, 'notify'])
    ->withoutMiddleware(ValidateCsrfToken::class)
    ->name('payment.notify');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/tiket', [TicketAdminController::class, 'index'])->name('tickets');
    Route::post('/tiket/{order:id}/checkin', [TicketAdminController::class, 'checkin'])->name('tickets.checkin');
    Route::post('/tiket/pengaturan', [TicketAdminController::class, 'settings'])->name('tickets.settings');
});
