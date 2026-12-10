
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\Auth\LoginController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('buku.index');
});

// Login dan logout untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'show'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.proses');

});

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Katalog buku (Admin dan Pembaca)
    Route::get('/buku', [BukuController::class, 'index'])
        ->name('buku.index');

    // CRUD buku khusus Admin
    Route::middleware('can:kelola-buku')->group(function () {

        // Tambah buku
        Route::get('/buku/create', [BukuController::class, 'create'])
            ->name('buku.create');

        Route::post('/buku', [BukuController::class, 'store'])
            ->name('buku.store');

        // Edit buku
        Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])
            ->name('buku.edit');

        Route::put('/buku/{buku}', [BukuController::class, 'update'])
            ->name('buku.update');

        // Hapus buku
        Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])
            ->name('buku.destroy');

    });

    // Detail buku (Admin dan Pembaca)
    Route::get('/buku/{buku}', [BukuController::class, 'show'])
        ->name('buku.show');

    // CRUD kategori
    Route::resource('kategori', KategoriController::class);

    // Logout
    Route::post('/logout', function () {

        auth()->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');

    })->name('logout');

});
