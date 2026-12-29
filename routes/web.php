<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\QrController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UmkmController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/umkm', [UmkmController::class, 'index'])->name('umkm.index');
Route::get('/umkm/{slug}', [UmkmController::class, 'show'])->name('umkm.show');
Route::get('/peta', [MapController::class, 'index'])->name('map');
Route::get('/peta/data', [MapController::class, 'data'])->name('map.data');
Route::get('/tentang', [PageController::class, 'about'])->name('about');

// Panel Admin (URL menggunakan prefix UUID agar tidak mudah ditebak)
Route::middleware('auth')->prefix(env('ADMIN_PREFIX', 'a4f9c2e8-7b1d-4e3a-9c5f-2d8e1b6a4c90'))->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('umkm', AdminUmkmController::class)->except(['show']);
    Route::patch('umkm/{umkm}/publikasi', [AdminUmkmController::class, 'togglePublish'])->name('umkm.publikasi');

    Route::post('umkm/{umkm}/foto', [PhotoController::class, 'store'])->name('umkm.foto.store');
    Route::delete('foto/{photo}', [PhotoController::class, 'destroy'])->name('foto.destroy');
    Route::patch('foto/{photo}/sampul', [PhotoController::class, 'setCover'])->name('foto.sampul');

    Route::get('umkm/{umkm}/qr.{format}', [QrController::class, 'download'])
        ->where('format', 'svg|png')
        ->name('umkm.qr');
    Route::get('umkm/{umkm}/kartu-qr', [QrController::class, 'card'])->name('umkm.kartu-qr');

    Route::resource('kategori', CategoryController::class)->except(['create', 'show', 'edit']);

    Route::get('akun', [AccountController::class, 'edit'])->name('akun.edit');
    Route::put('akun', [AccountController::class, 'update'])->name('akun.update');
});

// Redirect /dashboard bawaan Breeze ke /admin
Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))
    ->middleware('auth')
    ->name('dashboard');

require __DIR__.'/auth.php';
