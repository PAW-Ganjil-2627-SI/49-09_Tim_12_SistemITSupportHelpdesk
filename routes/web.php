<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeknisiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/teknisi/pilih', [TeknisiController::class, 'pilih'])
    ->name('teknisi.pilih');

Route::post('/teknisi/pilih', [TeknisiController::class, 'simpanPilihan'])
    ->name('teknisi.pilih.store');

Route::resource('teknisi', TeknisiController::class);