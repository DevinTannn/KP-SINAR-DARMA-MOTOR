<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogAktivitasController;

/*
|--------------------------------------------------------------------------
| Route Autentikasi
|--------------------------------------------------------------------------
*/

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Route Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');


    /*
    |--------------------------------------------------------------------------
    | Hak Akses Gudang
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Gudang')->group(function () {

        // Kelola Barang
        Route::resource('barang', BarangController::class);

        // Kelola Supplier
        Route::resource('supplier', SupplierController::class);

        // Kelola Barang Masuk
        Route::resource('barang-masuk', BarangMasukController::class);

        // Kelola Barang Keluar
        Route::resource('barang-keluar', BarangKeluarController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | Hak Akses Pemilik
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Pemilik')->group(function () {

        // Kelola Pengguna
        Route::resource('pengguna', PenggunaController::class);

        // Aktif / Nonaktif Akun
        Route::patch(
            'pengguna/{pengguna}/toggle-status',
            [PenggunaController::class, 'toggleStatus']
        )->name('pengguna.toggle-status');

        // Kelola Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        // Cetak Laporan
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])
            ->name('laporan.cetak');

        // Log Aktivitas
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log-aktivitas.index');

        Route::get('/log-aktivitas/{id}', [LogAktivitasController::class, 'show'])
            ->name('log-aktivitas.show');

    });

});