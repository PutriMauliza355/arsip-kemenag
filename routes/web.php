<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;


Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage linked successfully.';
});

//kategori
Route::resource('kategori', KategoriController::class);

//Dokumen daftar dokumen
Route::get('/arsip-dokumen', [DokumenController::class, 'lihat'])->name('dokumen.lihat');

// Form tambah dokumen
Route::get('/dokumen/tambah', [DokumenController::class, 'create'])->name('dokumen.create');

// Proses simpan dokumen
Route::post('/dokumen', [DokumenController::class, 'store'])->name('dokumen.store');

//Kelola dokumen
Route::get('/kelola/dokumen', [DokumenController::class, 'kelola_dokumen'])->name('kelola.lihat');
Route::get('/kelola/dokumen/tambah', [DokumenController::class, 'tambah_dokumen'])->name('kelola.tambah_dokumen');
Route::post('/kelola/dokumen/tambah', [DokumenController::class, 'store'])->name('kelola.simpan_dokumen');
// Form edit dokumen
Route::get('/kelola/dokumen/{id}/edit', [DokumenController::class, 'edit'])->name('kelola.edit_dokumen');
// Proses update dokumen
Route::put('/kelola/dokumen/{id}', [DokumenController::class, 'update'])->name('kelola.update_dokumen');
Route::delete('/kelola/dokumen/{id}', [DokumenController::class, 'hapus_dokumen'])->name('kelola.hapus_dokumen');

// Group route dengan prefix "kelola"
Route::prefix('kelola')->name('kelola.')->group(function () {
    // kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
});


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/dashboard', [DashboardController::class, 'index'])
->middleware('auth')
->name('dashboard');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
