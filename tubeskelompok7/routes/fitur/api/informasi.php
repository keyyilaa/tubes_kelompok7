<?php

// FITUR 2 (REST API): PELAYANAN INFORMASI — URL di bawah ini berawalan /api/v1

use App\Http\Controllers\Api\V1\Admin\InfoController as AdminInfoController;
use App\Http\Controllers\Api\V1\InfoController;
use Illuminate\Support\Facades\Route;

Route::get('/info', [InfoController::class, 'show']);
Route::get('/announcements', [InfoController::class, 'announcements']);

Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::put('/info', [AdminInfoController::class, 'update']);
    Route::get('/announcements', [AdminInfoController::class, 'announcements']);
    Route::post('/announcements', [AdminInfoController::class, 'store']);
    Route::put('/announcements/{announcement}', [AdminInfoController::class, 'updateAnnouncement']);
    Route::delete('/announcements/{announcement}', [AdminInfoController::class, 'destroy']);
});
