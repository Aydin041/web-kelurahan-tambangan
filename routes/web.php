<?php

use App\Http\Controllers\Admin\AspirasiController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EksporController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\KategoriUmkmController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\ProkerController;
use App\Http\Controllers\Admin\UmkmController;
use App\Http\Controllers\Admin\UmkmProdukController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\GaleriPublikController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\UmkmPublikController;
use Illuminate\Support\Facades\Route;

// Halaman publik Fase 1
Route::get('/', BerandaController::class)->name('beranda');
Route::get('/umkm', [UmkmPublikController::class, 'index'])->name('umkm.index');
Route::get('/umkm/{slug}', [UmkmPublikController::class, 'show'])->name('umkm.show');
Route::get('/umkm/{slug}/cetak-qr', [UmkmPublikController::class, 'cetakQr'])->name('umkm.cetak-qr');
Route::get('/m/{kode}', QrController::class)->name('qr.redirect');
Route::get('/masyarakat', [MasyarakatController::class, 'index'])->name('masyarakat.index');
Route::get('/masyarakat/{slug}', [MasyarakatController::class, 'show'])->name('masyarakat.show');
Route::get('/galeri', [GaleriPublikController::class, 'index'])->name('galeri.index');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');

// Autentikasi admin
Route::get('/masuk', [LoginController::class, 'create'])->name('login');
Route::post('/masuk', [LoginController::class, 'store'])->name('login.store');
Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Panel admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'aktif'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::middleware('can:umkm.kelola')->group(function (): void {
            Route::get('/umkm', [UmkmController::class, 'index'])->name('umkm.index');
            Route::get('/umkm/buat', [UmkmController::class, 'create'])->name('umkm.create');
            Route::post('/umkm', [UmkmController::class, 'store'])->name('umkm.store');
            Route::get('/umkm/{umkm}/ubah', [UmkmController::class, 'edit'])->name('umkm.edit');
            Route::put('/umkm/{umkm}', [UmkmController::class, 'update'])->name('umkm.update');
            Route::delete('/umkm/{umkm}', [UmkmController::class, 'destroy'])->name('umkm.destroy');
            Route::get('/umkm/{umkm}/qr', [UmkmController::class, 'unduhQr'])->name('umkm.qr.unduh');

            Route::get('/umkm/{umkm}/produk', [UmkmProdukController::class, 'index'])->name('umkm.produk.index');
            Route::post('/umkm/{umkm}/produk', [UmkmProdukController::class, 'store'])->name('umkm.produk.store');
            Route::get('/umkm/{umkm}/produk/{produk}/ubah', [UmkmProdukController::class, 'edit'])->name('umkm.produk.edit');
            Route::put('/umkm/{umkm}/produk/{produk}', [UmkmProdukController::class, 'update'])->name('umkm.produk.update');
            Route::delete('/umkm/{umkm}/produk/{produk}', [UmkmProdukController::class, 'destroy'])->name('umkm.produk.destroy');
        });

        Route::middleware('can:kategori.kelola')->group(function (): void {
            Route::get('/kategori', [KategoriUmkmController::class, 'index'])->name('kategori.index');
            Route::post('/kategori', [KategoriUmkmController::class, 'store'])->name('kategori.store');
            Route::get('/kategori/{kategori}/ubah', [KategoriUmkmController::class, 'edit'])->name('kategori.edit');
            Route::put('/kategori/{kategori}', [KategoriUmkmController::class, 'update'])->name('kategori.update');
            Route::patch('/kategori/{kategori}/status', [KategoriUmkmController::class, 'toggleStatus'])->name('kategori.toggle');
            Route::delete('/kategori/{kategori}', [KategoriUmkmController::class, 'destroy'])->name('kategori.destroy');
        });

        Route::middleware('can:proker.kelola')->group(function (): void {
            Route::get('/proker', [ProkerController::class, 'index'])->name('proker.index');
            Route::get('/proker/buat', [ProkerController::class, 'create'])->name('proker.create');
            Route::post('/proker', [ProkerController::class, 'store'])->name('proker.store');
            Route::get('/proker/{proker}/ubah', [ProkerController::class, 'edit'])->name('proker.edit');
            Route::put('/proker/{proker}', [ProkerController::class, 'update'])->name('proker.update');
            Route::delete('/proker/{proker}', [ProkerController::class, 'destroy'])->name('proker.destroy');
        });

        Route::middleware('can:galeri.kelola')->group(function (): void {
            Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
            Route::get('/galeri/buat', [GaleriController::class, 'create'])->name('galeri.create');
            Route::post('/galeri', [GaleriController::class, 'store'])->name('galeri.store');
            Route::get('/galeri/{galeri}/ubah', [GaleriController::class, 'edit'])->name('galeri.edit');
            Route::put('/galeri/{galeri}', [GaleriController::class, 'update'])->name('galeri.update');
            Route::delete('/galeri/{galeri}', [GaleriController::class, 'destroy'])->name('galeri.destroy');
        });

        Route::middleware('can:aspirasi.kelola')->group(function (): void {
            Route::get('/aspirasi', [AspirasiController::class, 'index'])->name('aspirasi.index');
            Route::get('/aspirasi/{aspirasi}', [AspirasiController::class, 'show'])->name('aspirasi.show');
            Route::patch('/aspirasi/{aspirasi}/selesai', [AspirasiController::class, 'selesai'])->name('aspirasi.selesai');
            Route::delete('/aspirasi/{aspirasi}', [AspirasiController::class, 'destroy'])->name('aspirasi.destroy');
        });

        Route::middleware('can:log.lihat')->group(function (): void {
            Route::get('/log', LogAktivitasController::class)->name('log.index');
        });

        Route::middleware('can:data.ekspor')->group(function (): void {
            Route::get('/ekspor', [EksporController::class, 'index'])->name('ekspor.index');
            Route::get('/ekspor/umkm', [EksporController::class, 'umkm'])->name('ekspor.umkm');
            Route::get('/ekspor/produk', [EksporController::class, 'produk'])->name('ekspor.produk');
        });

        Route::middleware('can:pengguna.kelola')->group(function (): void {
            Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
            Route::get('/pengguna/buat', [PenggunaController::class, 'create'])->name('pengguna.create');
            Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
            Route::get('/pengguna/{pengguna}/ubah', [PenggunaController::class, 'edit'])->name('pengguna.edit');
            Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
            Route::patch('/pengguna/{pengguna}/status', [PenggunaController::class, 'toggleStatus'])->name('pengguna.toggle');
        });

        Route::middleware('can:pengaturan.kelola')->group(function (): void {
            Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
            Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        });
    });
