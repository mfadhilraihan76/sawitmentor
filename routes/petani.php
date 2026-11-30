<?php

use Illuminate\Support\Facades\Route;

// Semua route khusus PETANI ditulis di file ini saja.
Route::middleware(['auth'])->prefix('petani')->name('petani.')->group(function () {
    // contoh: Route::get('/dashboard', [\App\Http\Controllers\Petani\DashboardController::class, 'index'])->name('dashboard');
});
