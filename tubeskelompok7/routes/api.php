<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;

/*
| REST API KemambangGo versi 1 — semua URL diawali /api/v1.
| Kirim header "Accept: application/json". Endpoint terlindungi memakai
| "Authorization: Bearer <token>" dari POST /api/v1/auth/login.
*/
Route::prefix('v1')->group(function () {
    // ---------- FONDASI: akun dan token ----------
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:api-login');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:api-login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
    });

    // ---------- FITUR ----------
    // Endpoint tiap fitur ada di routes/fitur/api/*.php dan dimuat otomatis di dalam prefix v1.
    foreach (glob(__DIR__.'/fitur/api/*.php') ?: [] as $file) {
        require $file;
    }
});
