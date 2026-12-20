<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Statistik barang
        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');

        // Transaksi barang masuk bulan ini
        $masukBulanIni = DB::table('barang_masuk')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        // Transaksi barang keluar bulan ini
        $keluarBulanIni = DB::table('barang_keluar')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        // Total unit barang masuk hari ini
        $barangMasukHariIni = DB::table('barang_masuk_detail')
            ->join(
                'barang_masuk',
                'barang_masuk_detail.id_barang_masuk',
                '=',
                'barang_masuk.id_barang_masuk'
            )
            ->whereDate('barang_masuk.tanggal', today())
            ->sum('barang_masuk_detail.jumlah');

        // Total unit barang keluar hari ini
        $barangKeluarHariIni = DB::table('barang_keluar_detail')
            ->join(
                'barang_keluar',
                'barang_keluar_detail.id_barang_keluar',
                '=',
                'barang_keluar.id_barang_keluar'
            )
            ->whereDate('barang_keluar.tanggal', today())
            ->sum('barang_keluar_detail.jumlah');

        // Pencarian barang
        $search = $request->input('search');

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

        // Daftar barang dengan stok menipis
        $stokMenipis = Barang::where('stok', '<=', 5)
            ->orderBy('stok', 'asc')
            ->get();

        // Lima detail barang masuk terbaru
        $recentMasuk = DB::table('barang_masuk_detail')
            ->join(
                'barang_masuk',
                'barang_masuk_detail.id_barang_masuk',
                '=',
                'barang_masuk.id_barang_masuk'
            )
            ->join(
                'barang',
                'barang_masuk_detail.id_barang',
                '=',
                'barang.id_barang'
            )
            ->leftJoin(
                'supplier',
                'barang_masuk.id_supplier',
                '=',
                'supplier.id_supplier'
            )
            ->select(
                'barang_masuk.id_barang_masuk',
                'barang_masuk.tanggal',
                'barang_masuk_detail.id_barang',
                'barang.nama_barang',
                'supplier.nama_supplier',
                'barang_masuk_detail.jumlah'
            )
            ->orderByDesc('barang_masuk.tanggal')
            ->orderByDesc('barang_masuk.created_at')
            ->limit(5)
            ->get();

        // Lima detail barang keluar terbaru
        $recentKeluar = DB::table('barang_keluar_detail')
            ->join(
                'barang_keluar',
                'barang_keluar_detail.id_barang_keluar',
                '=',
                'barang_keluar.id_barang_keluar'
            )
            ->join(
                'barang',
                'barang_keluar_detail.id_barang',
                '=',
                'barang.id_barang'
            )
            ->select(
                'barang_keluar.id_barang_keluar',
                'barang_keluar.tanggal',
                'barang_keluar_detail.id_barang',
                'barang.nama_barang',
                'barang_keluar_detail.jumlah'
            )
            ->orderByDesc('barang_keluar.tanggal')
            ->orderByDesc('barang_keluar.created_at')
            ->limit(5)
            ->get();

        // Menentukan dashboard berdasarkan role pengguna
        $user = Auth::user();

        if ($user->role === 'Pemilik') {
            return view('dashboard.pemilik', compact(
                'totalBarang',
                'totalStok',
                'masukBulanIni',
                'keluarBulanIni',
                'barangMasukHariIni',
                'barangKeluarHariIni',
                'daftarBarang',
                'stokMenipis',
                'recentMasuk',
                'recentKeluar'
            ));
        }

        if ($user->role === 'Gudang') {
            return view('dashboard.gudang', compact(
                'totalBarang',
                'totalStok',
                'masukBulanIni',
                'keluarBulanIni',
                'barangMasukHariIni',
                'barangKeluarHariIni',
                'daftarBarang',
                'stokMenipis',
                'recentMasuk',
                'recentKeluar'
            ));
        }

        abort(403, 'Anda tidak memiliki akses ke dashboard.');
    }
}