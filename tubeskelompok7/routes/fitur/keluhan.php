<?php

// FITUR 3: KELUHAN PELANGGAN (kirim keluhan + foto, admin membalas)

use App\Http\Controllers\Admin\ComplaintAdminController;
use App\Http\Controllers\ComplaintController;
use Illuminate\Support\Facades\Route;

Route::get('/keluhan', [ComplaintController::class, 'create'])->name('complaints.create');
Route::post('/keluhan', [ComplaintController::class, 'store'])->middleware('throttle:complaints')->name('complaints.store');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/keluhan', [ComplaintAdminController::class, 'index'])->name('complaints');
    Route::post('/keluhan/{complaint}', [ComplaintAdminController::class, 'update'])->name('complaints.update');
});
