<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogAktivitasController;

// ==========================================
// AUTHENTICATION
// ==========================================

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

Route::middleware('auth')->group(function () {

    // ==========================================
    // LOGOUT
    // ==========================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // ==========================================
    // DASHBOARD
    // ==========================================

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    // ==========================================
    // GUDANG
    // ==========================================

    Route::middleware('role:Gudang')->group(function () {

        // Barang
        Route::resource('barang', BarangController::class)
            ->except(['index', 'show']);

        // Supplier
        Route::resource('supplier', SupplierController::class)
            ->except(['index', 'show']);

        // Barang Masuk
        Route::resource('barang-masuk', BarangMasukController::class)
            ->except(['index', 'show']);

        // Barang Keluar
        Route::resource('barang-keluar', BarangKeluarController::class)
            ->except(['index', 'show']);

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::post('/laporan', [LaporanController::class, 'store'])
            ->name('laporan.store');

        // Hapus Arsip Laporan
        Route::delete('/laporan/arsip/{id}', [LaporanController::class, 'destroyArsip'])
            ->name('laporan.arsip.destroy');
    });

    // ==========================================
    // GUDANG DAN PEMILIK
    // ==========================================

    Route::middleware('role:Gudang,Pemilik')->group(function () {

        // Barang
        Route::get('/barang', [BarangController::class, 'index'])
            ->name('barang.index');

        // Supplier
        Route::get('/supplier', [SupplierController::class, 'index'])
            ->name('supplier.index');

        Route::get('/supplier/{supplier}', [SupplierController::class, 'show'])
            ->name('supplier.show');

        // Barang Masuk
        Route::get('/barang-masuk', [BarangMasukController::class, 'index'])
            ->name('barang-masuk.index');

        Route::get('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'show'])
            ->name('barang-masuk.show');

        // Barang Keluar
        Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])
            ->name('barang-keluar.index');

        Route::get('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'show'])
            ->name('barang-keluar.show');

        // Arsip Laporan
        Route::get('/laporan/arsip', [LaporanController::class, 'arsip'])
            ->name('laporan.arsip.index');

        Route::get('/laporan/arsip/{id}', [LaporanController::class, 'showArsip'])
            ->name('laporan.arsip.show');

        // Cetak Arsip Laporan
        Route::get('/laporan/arsip/{id}/cetak', [LaporanController::class, 'cetakArsip'])
            ->name('laporan.arsip.cetak');
    });

    // ==========================================
    // PEMILIK
    // ==========================================

    Route::middleware('role:Pemilik')->group(function () {

        // Pengguna
        Route::patch('/pengguna/{pengguna}/toggle-status', [PenggunaController::class, 'toggleStatus'])
            ->name('pengguna.toggle-status');

        Route::resource('pengguna', PenggunaController::class);

        // Log Aktivitas
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log-aktivitas.index');

        Route::get('/log-aktivitas/{id}', [LogAktivitasController::class, 'show'])
            ->name('log-aktivitas.show');
    });
});