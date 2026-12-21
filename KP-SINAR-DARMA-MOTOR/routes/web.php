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

    // Halaman Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Proses Login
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
    // BARANG, SUPPLIER, BARANG MASUK, BARANG KELUAR
    // GUDANG DAN PEMILIK: MELIHAT DATA
    // ==========================================

    Route::middleware('role:Gudang,Pemilik')->group(function () {

        // Barang
        Route::get('/barang', [BarangController::class, 'index'])
            ->name('barang.index');

        Route::get('/barang/{barang}', [BarangController::class, 'show'])
            ->name('barang.show');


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
    });


    // ==========================================
    // BARANG, SUPPLIER, BARANG MASUK, BARANG KELUAR
    // KHUSUS GUDANG: TAMBAH, EDIT, HAPUS
    // ==========================================

    Route::middleware('role:Gudang')->group(function () {

        // CRUD Barang
        Route::resource('barang', BarangController::class)
            ->except(['index', 'show']);

        // CRUD Supplier
        Route::resource('supplier', SupplierController::class)
            ->except(['index', 'show']);

        // CRUD Barang Masuk
        Route::resource('barang-masuk', BarangMasukController::class)
            ->except(['index', 'show']);

        // CRUD Barang Keluar
        Route::resource('barang-keluar', BarangKeluarController::class)
            ->except(['index', 'show']);
    });


    // ==========================================
    // LAPORAN
    // KHUSUS GUDANG
    // ==========================================

    Route::middleware('role:Gudang')->group(function () {

        // Halaman pembuatan laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        // Simpan laporan ke arsip
        Route::post('/laporan', [LaporanController::class, 'store'])
            ->name('laporan.store');

        // Hapus arsip laporan
        Route::delete('/laporan/arsip/{id}', [LaporanController::class, 'destroyArsip'])
            ->name('laporan.arsip.destroy');
    });


    // ==========================================
    // ARSIP LAPORAN
    // GUDANG DAN PEMILIK
    // ==========================================

    Route::middleware('role:Gudang,Pemilik')->group(function () {

        // Daftar arsip laporan
        Route::get('/laporan/arsip', [LaporanController::class, 'arsip'])
            ->name('laporan.arsip.index');

        // Detail arsip laporan
        Route::get('/laporan/arsip/{id}', [LaporanController::class, 'showArsip'])
            ->name('laporan.arsip.show');

        // Cetak arsip laporan
        Route::get('/laporan/arsip/{id}/cetak', [LaporanController::class, 'cetakArsip'])
            ->name('laporan.arsip.cetak');
    });


    // ==========================================
    // PENGELOLAAN PENGGUNA
    // KHUSUS PEMILIK
    // ==========================================

    Route::middleware('role:Pemilik')->group(function () {

        // Ubah status pengguna
        Route::patch('/pengguna/{pengguna}/toggle-status', [PenggunaController::class, 'toggleStatus'])
            ->name('pengguna.toggle-status');

        // CRUD Pengguna
        Route::resource('pengguna', PenggunaController::class);


        // ==========================================
        // LOG AKTIVITAS
        // ==========================================

        // Daftar log aktivitas
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log-aktivitas.index');

        // Detail log aktivitas
        Route::get('/log-aktivitas/{id}', [LogAktivitasController::class, 'show'])
            ->name('log-aktivitas.show');
    });

});