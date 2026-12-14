<?php

// FITUR 2: PELAYANAN INFORMASI (jam buka, harga, fasilitas, pengumuman)

use App\Http\Controllers\Admin\InfoAdminController;
use App\Http\Controllers\InfoController;
use Illuminate\Support\Facades\Route;

Route::get('/informasi', InfoController::class)->name('info');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/informasi', [InfoAdminController::class, 'index'])->name('info');
    Route::post('/informasi', [InfoAdminController::class, 'update'])->name('info.update');
    Route::post('/pengumuman', [InfoAdminController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::put('/pengumuman/{announcement}', [InfoAdminController::class, 'updateAnnouncement'])->name('announcements.update');
    Route::delete('/pengumuman/{announcement}', [InfoAdminController::class, 'destroyAnnouncement'])->name('announcements.destroy');
});
