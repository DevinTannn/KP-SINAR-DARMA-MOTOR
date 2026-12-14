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

        $totalBarang    = Barang::count();
        $totalStok      = Barang::sum('stok');
        $masukBulanIni  = BarangMasuk::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah');
        $keluarBulanIni = BarangKeluar::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah');

        $daftarBarang = Barang::when($search, function ($query, $search) {
                $query->where('id_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%")
                    ->orWhere('merek', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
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