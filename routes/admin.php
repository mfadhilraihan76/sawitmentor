<?php

use Illuminate\Support\Facades\Route;

// Semua route khusus ADMIN ditulis di file ini saja.
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // contoh: Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
});
