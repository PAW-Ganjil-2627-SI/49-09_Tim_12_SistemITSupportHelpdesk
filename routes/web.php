<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanMasalahController;
use App\Http\Controllers\TeknisiController;

// Halaman utama berdasarkan role pengguna
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.laporan.index');
    }

    return redirect()->route('user.laporan.create');
});

// Login dan Register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.process');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ========================================
// ROUTE ADMIN
// ========================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard lama diarahkan ke Kelola Laporan Masalah
        Route::get('/dashboard', function () {
            return redirect()->route('admin.laporan.index');
        })->name('dashboard');

        // Kelola Laporan Masalah
        Route::get('/laporan', [LaporanMasalahController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/{id}/edit', [LaporanMasalahController::class, 'edit'])
            ->name('laporan.edit');

        Route::put('/laporan/{id}', [LaporanMasalahController::class, 'update'])
            ->name('laporan.update');

        Route::delete('/laporan/{id}', [LaporanMasalahController::class, 'destroy'])
            ->name('laporan.destroy');

        Route::put('/laporan/{id}/status', [LaporanMasalahController::class, 'updateStatus'])
            ->name('laporan.updateStatus');


        // Data Teknisi
        Route::get('/teknisi', [TeknisiController::class, 'index'])
            ->name('teknisi.index');

        Route::get('/teknisi/tambah', [TeknisiController::class, 'create'])
            ->name('teknisi.create');

        Route::post('/teknisi/simpan', [TeknisiController::class, 'store'])
            ->name('teknisi.store');

        Route::get('/teknisi/{id}/edit', [TeknisiController::class, 'edit'])
            ->name('teknisi.edit');

        Route::put('/teknisi/{id}', [TeknisiController::class, 'update'])
            ->name('teknisi.update');

        Route::delete('/teknisi/{id}', [TeknisiController::class, 'destroy'])
            ->name('teknisi.destroy');


        // Tambah dan Kelola Panduan
        Route::get('/artikel', [ArtikelController::class, 'index'])
            ->name('artikel.index');

        Route::get('/artikel/tambah', [ArtikelController::class, 'create'])
            ->name('artikel.create');

        Route::post('/artikel/simpan', [ArtikelController::class, 'store'])
            ->name('artikel.store');

        Route::get('/artikel/{id}/edit', [ArtikelController::class, 'edit'])
            ->name('artikel.edit');

        Route::put('/artikel/{id}', [ArtikelController::class, 'update'])
            ->name('artikel.update');

        Route::delete('/artikel/{id}', [ArtikelController::class, 'destroy'])
            ->name('artikel.destroy');

        Route::get('/artikel/{id}', [ArtikelController::class, 'show'])
            ->name('artikel.show');
    });


// ========================================
// ROUTE USER
// ========================================
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // Dashboard lama diarahkan ke Laporkan Masalah
        Route::get('/dashboard', function () {
            return redirect()->route('user.laporan.create');
        })->name('dashboard');

        // Laporkan Masalah
        Route::get('/laporan/tambah', [LaporanMasalahController::class, 'create'])
            ->name('laporan.create');

        Route::post('/laporan/simpan', [LaporanMasalahController::class, 'store'])
            ->block()
            ->name('laporan.store');


        // Pilih Teknisi
        Route::get('/teknisi/pilih', [TeknisiController::class, 'pilih'])
            ->block()
            ->name('teknisi.pilih');

        Route::post('/teknisi/pilih', [TeknisiController::class, 'simpanPilihan'])
            ->block()
            ->name('teknisi.pilih.store');


        // Panduan
        Route::get('/artikel', [ArtikelController::class, 'index'])
            ->name('artikel.index');

        Route::get('/artikel/{id}', [ArtikelController::class, 'show'])
            ->name('artikel.show');
    });
