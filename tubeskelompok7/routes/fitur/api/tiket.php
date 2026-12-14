<?php

// FITUR 1 (REST API): PENJUALAN TIKET — URL di bawah ini berawalan /api/v1

use App\Http\Controllers\Api\V1\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Api\V1\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/tickets/availability', [TicketController::class, 'availability']);
Route::get('/payment-methods', [TicketController::class, 'paymentMethods']);

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware('role:customer')->group(function () {
        Route::get('/tickets', [TicketController::class, 'index']);
        Route::post('/tickets', [TicketController::class, 'store'])->middleware('throttle:orders');
        Route::get('/tickets/{order}', [TicketController::class, 'show']);
        Route::post('/tickets/{order}/payment', [TicketController::class, 'pay'])->middleware('throttle:orders');
        Route::post('/tickets/{order}/payment/simulate', [TicketController::class, 'simulate']);
        Route::patch('/tickets/{order}/cancel', [TicketController::class, 'cancel']);
    });

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/tickets', [AdminTicketController::class, 'index']);
        Route::get('/tickets/code/{code}', [AdminTicketController::class, 'findByCode']);
        Route::patch('/tickets/{order:id}/check-in', [AdminTicketController::class, 'checkIn']);
        Route::patch('/ticket-settings', [AdminTicketController::class, 'settings']);
    });
});
