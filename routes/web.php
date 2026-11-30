<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetaniDashboardController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', fn() => redirect(strtolower(trim((string) auth()->user()->role)) === 'admin' ? route('admin.dashboard') : route('petani.dashboard')))
    ->middleware('auth')->name('dashboard');

// ===== Petani (HARUS di atas admin, supaya /petani/dashboard tidak tertangkap resource petani) =====
Route::middleware(['auth', RoleMiddleware::class . ':petani'])->prefix('petani')->group(function () {
    Route::get('/dashboard', [PetaniDashboardController::class, 'index'])->name('petani.dashboard');
    Route::get('/kebun', [PetaniDashboardController::class, 'kebun'])->name('petani.kebun');
    Route::get('/laporan', [PetaniDashboardController::class, 'laporan'])->name('petani.laporan');
});

// ===== Admin =====
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    foreach (['petani' => 'PetaniController', 'kebun' => 'KebunController', 'panen' => 'PanenController', 'harga-tbs' => 'HargaTbsController'] as $uri => $ctrl) {
        $kelas = "App\\Http\\Controllers\\$ctrl";
        if (class_exists($kelas)) {
            Route::resource($uri, $kelas);
        }
    }
});
// History Soft Delete
Route::get('/history', [\App\Http\Controllers\HistoryController::class, 'index'])->name('history.index');
Route::post('/history/restore/{tipe}/{id}', [\App\Http\Controllers\HistoryController::class, 'restore'])->name('history.restore');
Route::delete('/history/force-delete/{tipe}/{id}', [\App\Http\Controllers\HistoryController::class, 'forceDelete'])->name('history.forceDelete');

// Halaman & Update Profile User
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [\App\Http\Controllers\ProfileController::class, 'deleteAvatar'])->name('profile.deleteAvatar');
});
