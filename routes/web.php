<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\QueueController;
use App\Http\Controllers\TellerController;

// Halaman Ambil Antrian (Kiosk)
Route::get('/', [QueueController::class, 'index'])->name('queue.index');
Route::post('/queue', [QueueController::class, 'store'])->name('queue.store');

// Halaman Monitor
Route::get('/monitor', [QueueController::class, 'monitor'])->name('queue.monitor');

// Group Route untuk Teller
Route::prefix('teller')->name('teller.')->group(function () {
    Route::get('/', [TellerController::class, 'index'])->name('index');
    Route::post('/call', [TellerController::class, 'callNext'])->name('call');
    Route::post('/complete', [TellerController::class, 'complete'])->name('complete');
});
