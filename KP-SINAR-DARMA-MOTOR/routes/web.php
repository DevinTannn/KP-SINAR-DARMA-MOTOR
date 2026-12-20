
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
| Route Dashboard dan Aplikasi
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');


    /*
    |--------------------------------------------------------------------------
    | Hak Akses Khusus Gudang (CRUD)
    |--------------------------------------------------------------------------
    |
    | Route CRUD didaftarkan terlebih dahulu agar URL create
    | tidak terbaca sebagai parameter pada route detail.
    |
    */

    Route::middleware('role:Gudang')->group(function () {

        // Kelola Barang
        Route::resource('barang', BarangController::class)
            ->except(['index', 'show']);

        // Kelola Supplier
        Route::resource('supplier', SupplierController::class)
            ->except(['index', 'show']);

        // Kelola Barang Masuk
        Route::resource('barang-masuk', BarangMasukController::class)
            ->except(['index', 'show']);

        // Kelola Barang Keluar
        Route::resource('barang-keluar', BarangKeluarController::class)
            ->except(['index', 'show']);

    });


    /*
    |--------------------------------------------------------------------------
    | Hak Akses Gudang dan Pemilik (Melihat Data)
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Gudang,Pemilik')->group(function () {

        // Data Barang
        Route::get('/barang', [BarangController::class, 'index'])
            ->name('barang.index');

        Route::get('/barang/{barang}', [BarangController::class, 'show'])
            ->where('barang', '[^/]+')
            ->name('barang.show');


        // Data Supplier
        Route::get('/supplier', [SupplierController::class, 'index'])
            ->name('supplier.index');

        Route::get('/supplier/{supplier}', [SupplierController::class, 'show'])
            ->where('supplier', '[^/]+')
            ->name('supplier.show');


        // Riwayat Barang Masuk
        Route::get('/barang-masuk', [BarangMasukController::class, 'index'])
            ->name('barang-masuk.index');

        Route::get('/barang-masuk/{barang_masuk}', [BarangMasukController::class, 'show'])
            ->where('barang_masuk', '[^/]+')
            ->name('barang-masuk.show');


        // Riwayat Barang Keluar
        Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])
            ->name('barang-keluar.index');

        Route::get('/barang-keluar/{barang_keluar}', [BarangKeluarController::class, 'show'])
            ->where('barang_keluar', '[^/]+')
            ->name('barang-keluar.show');

    });


    /*
    |--------------------------------------------------------------------------
    | Hak Akses Khusus Pemilik
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Pemilik')->group(function () {

        // Kelola Pengguna
        Route::resource('pengguna', PenggunaController::class);

        // Aktif / Nonaktif Akun
        Route::patch(
            '/pengguna/{pengguna}/toggle-status',
            [PenggunaController::class, 'toggleStatus']
        )->name('pengguna.toggle-status');


        // Laporan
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
