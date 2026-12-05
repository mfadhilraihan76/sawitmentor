<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HargaTbsController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\KebunController;
use App\Http\Controllers\Panel;
use App\Http\Controllers\PetaniAksiController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\PetaniDashboardController;
use App\Http\Controllers\PetaniFiturController;
use App\Http\Controllers\PetaKebunController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SliderDataController;
use App\Http\Middleware\PastikanProfilPetani;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', function () {
    $role = strtolower(trim((string) auth()->user()->role));
    return redirect($role === 'admin' ? route('admin.dashboard') : route('petani.dashboard'));
})->middleware('auth')->name('dashboard');

// ===== Petani =====
Route::middleware(['auth', RoleMiddleware::class . ':petani', PastikanProfilPetani::class])
    ->prefix('petani')
    ->name('petani.')
    ->group(function () {
        Route::get('/dashboard', [PetaniDashboardController::class, 'index'])->name('dashboard');
        Route::get('peta/data', [PetaKebunController::class, 'data'])->name('peta.data');
        Route::get('slider-data', SliderDataController::class)->name('slider-data');

        // Harga TBS live
        Route::get('harga', [PetaniFiturController::class, 'hargaTbs'])->name('harga');
        Route::get('harga/data', [PetaniFiturController::class, 'hargaData'])->name('harga.data');

        // Keuangan (menu lama): arahkan ke halaman keuangan Panel
        Route::get('keuangan-ringkasan', fn () => redirect()->route('petani.keuangan.index'))->name('keuangan');

        // Jadwal perawatan
        Route::get('jadwal', [PetaniFiturController::class, 'jadwal'])->name('jadwal');
        Route::post('jadwal', [PetaniFiturController::class, 'jadwalStore'])->name('jadwal.store');
        Route::patch('jadwal/{jadwal}/toggle', [PetaniFiturController::class, 'jadwalToggle'])->name('jadwal.toggle');
        Route::delete('jadwal/{jadwal}', [PetaniFiturController::class, 'jadwalDestroy'])->name('jadwal.destroy');

        // Edukasi & notifikasi
        Route::get('edukasi', [PetaniFiturController::class, 'edukasi'])->name('edukasi');
        Route::get('notifikasi', [PetaniFiturController::class, 'notifikasi'])->name('notifikasi');

        // Profil
        Route::get('profil', [PetaniAksiController::class, 'profil'])->name('profil');
        Route::put('profil', [PetaniAksiController::class, 'profilUpdate'])->name('profil.update');
        Route::post('profil', [PetaniAksiController::class, 'profilUpdate'])->name('profil.update.post');
        Route::post('profil/foto', [PetaniAksiController::class, 'fotoUpdate'])->name('profil.foto');
        Route::delete('profil/foto', [PetaniAksiController::class, 'fotoHapus'])->name('profil.foto.hapus');
        Route::put('profil/password', [PetaniAksiController::class, 'passwordUpdate'])->name('profil.password');

        // CRUD Panel
        Route::resource('kebun', Panel\KebunController::class)
            ->except('show')
            ->names(['index' => 'kebun']);

        Route::resource('panen', Panel\PanenController::class)->except('show');
        Route::resource('keuangan', Panel\KeuanganController::class)->except('show');
        Route::resource('perawatan', Panel\PerawatanController::class)->except('show');
        Route::patch('perawatan/{perawatan}/selesai', [Panel\PerawatanController::class, 'selesai'])
            ->name('perawatan.selesai');

        Route::resource('laporan', Panel\LaporanController::class)
            ->names(['index' => 'laporan']);

        Route::resource('harga-tbs', Panel\HargaTbsController::class)
            ->except('show')
            ->parameters(['harga-tbs' => 'harga']);
    });

// ===== Admin =====
Route::middleware(['auth', RoleMiddleware::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        foreach ([
            'petani' => PetaniController::class,
            'kebun' => KebunController::class,
            'panen' => \App\Http\Controllers\PanenController::class,
            'harga-tbs' => HargaTbsController::class,
        ] as $uri => $kelas) {
            if (class_exists($kelas)) {
                Route::resource($uri, $kelas);
            }
        }
    });

// ===== History & Profile User =====
Route::middleware(['auth'])->group(function () {
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::post('/history/restore/{tipe}/{id}', [HistoryController::class, 'restore'])->name('history.restore');
    Route::delete('/history/force-delete/{tipe}/{id}', [HistoryController::class, 'forceDelete'])->name('history.forceDelete');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.deleteAvatar');
});

require __DIR__ . '/admin.php';
require __DIR__ . '/petani.php';