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


// ==========================================
// AUTHENTICATED USERS
// ==========================================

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

        // BARANG
        Route::resource('barang', BarangController::class)
            ->except(['index', 'show']);


        // SUPPLIER
        Route::resource('supplier', SupplierController::class)
            ->except(['index', 'show']);


        // BARANG MASUK
        Route::resource('barang-masuk', BarangMasukController::class)
            ->except(['index', 'show']);


        // BARANG KELUAR
        Route::resource('barang-keluar', BarangKeluarController::class)
            ->except(['index', 'show']);


        // ======================================
        // LAPORAN
        // ======================================

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::post('/laporan', [LaporanController::class, 'store'])
            ->name('laporan.store');


        // ======================================
        // DEAD STOCK
        // ======================================

        Route::get('/laporan/dead-stock', [LaporanController::class, 'deadStock'])
            ->name('laporan.dead-stock');


        // ======================================
        // HAPUS ARSIP LAPORAN
        // ======================================

        Route::delete('/laporan/arsip/{id}', [LaporanController::class, 'destroyArsip'])
            ->name('laporan.arsip.destroy');

    });


    // ==========================================
    // GUDANG DAN PEMILIK
    // ==========================================

    Route::middleware('role:Gudang,Pemilik')->group(function () {

        // ======================================
        // BARANG
        // ======================================

        Route::get('/barang', [BarangController::class, 'index'])
            ->name('barang.index');


        // ======================================
        // SUPPLIER
        // ======================================

        Route::get('/supplier', [SupplierController::class, 'index'])
            ->name('supplier.index');

        Route::get('/supplier/{supplier}', [SupplierController::class, 'show'])
            ->name('supplier.show');


        // ======================================
        // BARANG MASUK
        // ======================================

        Route::get('/barang-masuk', [BarangMasukController::class, 'index'])
            ->name('barang-masuk.index');

        Route::get('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'show'])
            ->name('barang-masuk.show');


        // ======================================
        // BARANG KELUAR
        // ======================================

        Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])
            ->name('barang-keluar.index');

        Route::get('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'show'])
            ->name('barang-keluar.show');


        // ======================================
        // ARSIP LAPORAN
        // ======================================

        // DAFTAR ARSIP
        Route::get('/laporan/arsip', [LaporanController::class, 'arsip'])
            ->name('laporan.arsip.index');


        // CETAK ARSIP
        Route::get('/laporan/arsip/{id}/cetak', [LaporanController::class, 'cetakArsip'])
            ->name('laporan.arsip.cetak');


        // DETAIL ARSIP
        Route::get('/laporan/arsip/{id}', [LaporanController::class, 'showArsip'])
            ->name('laporan.arsip.show');

    });


    // ==========================================
    // PEMILIK
    // ==========================================

    Route::middleware('role:Pemilik')->group(function () {

        // ======================================
        // VERIFIKASI ARSIP LAPORAN
        // ======================================

        Route::patch('/laporan/arsip/{id}/verifikasi', [LaporanController::class, 'verifikasiArsip'])
            ->name('laporan.arsip.verifikasi');


        // ======================================
        // PENOLAKAN ARSIP LAPORAN
        // ======================================

        Route::patch('/laporan/arsip/{id}/tolak', [LaporanController::class, 'tolakArsip'])
            ->name('laporan.arsip.tolak');


        // ======================================
        // PENGELOLAAN PENGGUNA
        // ======================================

        Route::patch('/pengguna/{pengguna}/toggle-status', [PenggunaController::class, 'toggleStatus'])
            ->name('pengguna.toggle-status');

        Route::resource('pengguna', PenggunaController::class);


        // ======================================
        // LOG AKTIVITAS
        // ======================================

        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log-aktivitas.index');

        Route::get('/log-aktivitas/{id}', [LogAktivitasController::class, 'show'])
            ->name('log-aktivitas.show');

    });

});