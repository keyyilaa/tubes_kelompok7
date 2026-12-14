<?php

// FITUR 4 (REST API): PETA DENAH — URL di bawah ini berawalan /api/v1

use App\Http\Controllers\Api\V1\Admin\MapPointController as AdminMapPointController;
use App\Http\Controllers\Api\V1\MapPointController;
use Illuminate\Support\Facades\Route;

Route::get('/map-points', [MapPointController::class, 'index']);
Route::get('/map-points/{point}', [MapPointController::class, 'show']);

Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/map-points', [AdminMapPointController::class, 'store']);
    Route::put('/map-points/{point}', [AdminMapPointController::class, 'update']);
    Route::delete('/map-points/{point}', [AdminMapPointController::class, 'destroy']);
});
