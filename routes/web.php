
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;


// =====================================
// HALAMAN AWAL
// =====================================

Route::get('/', function () {

    if (app()->environment('local')) {
        return redirect()->route('user.dashboard');
    }

    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');
});


// =====================================
// LOGIN (UNTUK INTEGRASI KELOMPOK)
// =====================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('login.process');

});


// =====================================
// LOGOUT
// =====================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// =====================================
// URL ADMIN DAN USER
// KHUSUS PENGUJIAN LOKAL
// =====================================

if (app()->environment('local')) {

    // MASUK LANGSUNG SEBAGAI ADMIN
    Route::get('/admin', function (Request $request) {

        $admin = User::where('email', 'admin@helpdesk.com')
            ->where('role', 'admin')
            ->firstOrFail();

        Auth::login($admin);

        $request->session()->regenerate();

        return app(ArtikelController::class)->index($request);

    })->name('admin.dashboard');


    // MASUK LANGSUNG SEBAGAI USER
    Route::get('/user', function (Request $request) {

        $user = User::where('email', 'user@helpdesk.com')
            ->where('role', 'user')
            ->firstOrFail();

        Auth::login($user);

        $request->session()->regenerate();

        return app(ArtikelController::class)->index($request);

    })->name('user.dashboard');

} else {

    // AKSES ADMIN UNTUK WEBSITE PRODUKSI
    Route::get('/admin', [ArtikelController::class, 'index'])
        ->middleware(['auth', 'role:admin'])
        ->name('admin.dashboard');

    // AKSES USER UNTUK WEBSITE PRODUKSI
    Route::get('/user', [ArtikelController::class, 'index'])
        ->middleware(['auth', 'role:user'])
        ->name('user.dashboard');

}


// =====================================
// KHUSUS ADMIN:
// TAMBAH, EDIT, HAPUS ARTIKEL
// =====================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/artikel/create', [ArtikelController::class, 'create'])
        ->name('artikel.create');

    Route::post('/artikel', [ArtikelController::class, 'store'])
        ->name('artikel.store');

    Route::get('/artikel/{id}/edit', [ArtikelController::class, 'edit'])
        ->name('artikel.edit');

    Route::put('/artikel/{id}', [ArtikelController::class, 'update'])
        ->name('artikel.update');

    Route::delete('/artikel/{id}', [ArtikelController::class, 'destroy'])
        ->name('artikel.destroy');

});


// =====================================
// ARTIKEL YANG BISA DILIHAT ADMIN DAN USER
// =====================================

Route::middleware('auth')->group(function () {

    Route::get('/artikel', [ArtikelController::class, 'index'])
        ->name('artikel.index');

    Route::get('/artikel/{id}', [ArtikelController::class, 'show'])
        ->name('artikel.show');

});
