<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $totalBarang = Barang::count();

        $totalStok = Barang::sum('stok');

        // Menghitung jumlah transaksi barang masuk bulan ini
        $masukBulanIni = BarangMasuk::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        // Menghitung jumlah transaksi barang keluar bulan ini
        $keluarBulanIni = BarangKeluar::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        $daftarBarang = Barang::when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id_barang', 'like', "%{$search}%")
                        ->orWhere('nama_barang', 'like', "%{$search}%")
                        ->orWhere('merek', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%");
                });
            })
            ->orderBy('stok', 'asc')
            ->limit(15)
            ->get();

        return view('pages.home.index', compact(
            'totalBarang',
            'totalStok',
            'masukBulanIni',
            'keluarBulanIni',
            'daftarBarang'
        ));
    }
}