<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanMasalahController;
use App\Http\Controllers\TeknisiController;

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ArtikelController::class, 'index'])->name('dashboard');

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori/simpan', [KategoriController::class, 'store'])->name('kategori.store');
    Route::post('/kategori/hapus/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('/laporan', [LaporanMasalahController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/{id}/edit', [LaporanMasalahController::class, 'edit'])->name('laporan.edit');
    Route::put('/laporan/{id}', [LaporanMasalahController::class, 'update'])->name('laporan.update');
    Route::delete('/laporan/{id}', [LaporanMasalahController::class, 'destroy'])->name('laporan.destroy');
    Route::put('/laporan/{id}/status', [LaporanMasalahController::class, 'updateStatus'])->name('laporan.updateStatus');

    Route::get('/teknisi', [TeknisiController::class, 'index'])->name('teknisi.index');
    Route::get('/teknisi/tambah', [TeknisiController::class, 'create'])->name('teknisi.create');
    Route::post('/teknisi/simpan', [TeknisiController::class, 'store'])->name('teknisi.store');
    Route::get('/teknisi/{id}/edit', [TeknisiController::class, 'edit'])->name('teknisi.edit');
    Route::put('/teknisi/{id}', [TeknisiController::class, 'update'])->name('teknisi.update');
    Route::delete('/teknisi/{id}', [TeknisiController::class, 'destroy'])->name('teknisi.destroy');

    Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
    Route::get('/artikel/tambah', [ArtikelController::class, 'create'])->name('artikel.create');
    Route::post('/artikel/simpan', [ArtikelController::class, 'store'])->name('artikel.store');
    Route::get('/artikel/{id}/edit', [ArtikelController::class, 'edit'])->name('artikel.edit');
    Route::put('/artikel/{id}', [ArtikelController::class, 'update'])->name('artikel.update');
    Route::delete('/artikel/{id}', [ArtikelController::class, 'destroy'])->name('artikel.destroy');
    Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->name('artikel.show');
});

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [ArtikelController::class, 'index'])->name('dashboard');

    Route::get('/laporan/tambah', [LaporanMasalahController::class, 'create'])->name('laporan.create');
    Route::post('/laporan/simpan', [LaporanMasalahController::class, 'store'])->name('laporan.store');

    Route::get('/teknisi/pilih', [TeknisiController::class, 'pilih'])->name('teknisi.pilih');
    Route::post('/teknisi/pilih', [TeknisiController::class, 'simpanPilihan'])->name('teknisi.pilih.store');

    Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
    Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->name('artikel.show');
});
