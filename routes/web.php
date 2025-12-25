<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QueueController;
// Import Component Livewire
use App\Livewire\MonitorDisplay;
use App\Livewire\TellerControl;

// Halaman Kiosk (Tetap pakai Controller biasa karena hanya Form Submit)
Route::get('/', [QueueController::class, 'index'])->name('queue.index');
Route::post('/queue', [QueueController::class, 'store'])->name('queue.store');

// Halaman Monitor (Gunakan Livewire)
Route::get('/monitor', MonitorDisplay::class)->name('queue.monitor');

// Halaman Teller (Gunakan Livewire)
Route::prefix('teller')->name('teller.')->group(function () {
    // Route langsung ke component Livewire
    Route::get('/', TellerControl::class)->name('index');
});
