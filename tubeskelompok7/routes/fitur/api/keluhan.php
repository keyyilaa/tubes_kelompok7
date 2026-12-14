<?php

// FITUR 3 (REST API): KELUHAN PELANGGAN — URL di bawah ini berawalan /api/v1

use App\Http\Controllers\Api\V1\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Api\V1\ComplaintController;
use Illuminate\Support\Facades\Route;

Route::get('/complaints/options', [ComplaintController::class, 'options']);

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware('role:customer')->group(function () {
        Route::get('/complaints', [ComplaintController::class, 'index']);
        Route::post('/complaints', [ComplaintController::class, 'store'])->middleware('throttle:complaints');
        Route::get('/complaints/{complaint}', [ComplaintController::class, 'show']);
    });

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/complaints', [AdminComplaintController::class, 'index']);
        Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show']);
        Route::patch('/complaints/{complaint}', [AdminComplaintController::class, 'update']);
    });
});
