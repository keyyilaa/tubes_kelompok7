<?php

// FITUR 4: PETA DENAH (peta taman, titik wahana dan fasilitas)

use App\Http\Controllers\Admin\MapAdminController;
use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Route;

Route::get('/peta', MapController::class)->name('map');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/peta', [MapAdminController::class, 'index'])->name('map');
    Route::post('/peta', [MapAdminController::class, 'store'])->name('map.store');
    Route::put('/peta/{point}', [MapAdminController::class, 'update'])->name('map.update');
    Route::delete('/peta/{point}', [MapAdminController::class, 'destroy'])->name('map.destroy');
});
