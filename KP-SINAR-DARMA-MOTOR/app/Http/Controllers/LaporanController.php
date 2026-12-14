<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input(
            'dari',
            now()->startOfMonth()->toDateString()
        );

        $sampai = $request->input(
            'sampai',
            now()->toDateString()
        );

        $idBarang = $request->input('id_barang');

        // 1. Riwayat Barang Masuk
        $queryMasuk = BarangMasuk::with([
            'barang',
            'supplier',
            'pengguna'
        ])
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai);

        if ($idBarang) {
            $queryMasuk->where('id_barang', $idBarang);
        }

        $riwayatMasuk = $queryMasuk
            ->orderBy('tanggal', 'desc')
            ->orderBy('id_barang_masuk', 'desc')
            ->get();

        // 2. Riwayat Barang Keluar
        $queryKeluar = BarangKeluar::with([
            'barang',
            'pengguna'
        ])
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai);

        if ($idBarang) {
            $queryKeluar->where('id_barang', $idBarang);
        }

        $riwayatKeluar = $queryKeluar
            ->orderBy('tanggal', 'desc')
            ->orderBy('id_barang_keluar', 'desc')
            ->get();

        // 3. Barang Terlaris
        $barangTerlaris = BarangKeluar::select(
                'id_barang',
                DB::raw('SUM(jumlah) as total_keluar'),
                DB::raw('COUNT(*) as jumlah_transaksi')
            )
            ->with('barang')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->when($idBarang, function ($query) use ($idBarang) {
                $query->where('id_barang', $idBarang);
            })
            ->groupBy('id_barang')
            ->orderByDesc('total_keluar')
            ->limit(10)
            ->get();

        // 4. Rekomendasi Supplier Termurah
        // Menggunakan harga_satuan sesuai kolom database.
        $hargaSupplier = BarangMasuk::select(
                'id_barang',
                'id_supplier',
                DB::raw('MIN(harga_satuan) as harga_terendah'),
                DB::raw('AVG(harga_satuan) as rata_rata_harga'),
                DB::raw('MAX(tanggal) as terakhir_masuk')
            )
            ->with(['barang', 'supplier'])
            ->when($idBarang, function ($query) use ($idBarang) {
                $query->where('id_barang', $idBarang);
            })
            ->groupBy('id_barang', 'id_supplier')
            ->orderBy('id_barang')
            ->orderBy('harga_terendah')
            ->get();

        $rekomendasiSupplier = $hargaSupplier
            ->groupBy('id_barang')
            ->map(function ($items) {
                return $items->sortBy('harga_terendah')->first();
            })
            ->values();

        // 5. Stok Akhir Barang
        $stokAkhir = Barang::when(
                $idBarang,
                function ($query) use ($idBarang) {
                    $query->where('id_barang', $idBarang);
                }
            )
            ->orderBy('id_barang')
            ->get();

        // 6. Semua Barang untuk Filter
        $semuaBarang = Barang::orderBy('nama_barang')->get();

        // 7. Ringkasan Laporan
        $ringkasan = [
            'total_masuk_unit' => $riwayatMasuk->sum('jumlah'),

            'total_masuk_nilai' => $riwayatMasuk->sum(function ($item) {
                return $item->jumlah * $item->harga_satuan;
            }),

            'total_keluar_unit' => $riwayatKeluar->sum('jumlah'),

            'total_stok_akhir' => $stokAkhir->sum('stok'),
        ];

        return view('laporan.index', compact(
            'dari',
            'sampai',
            'idBarang',
            'riwayatMasuk',
            'riwayatKeluar',
            'barangTerlaris',
            'rekomendasiSupplier',
            'hargaSupplier',
            'stokAkhir',
            'semuaBarang',
            'ringkasan'
        ));
    }

    public function cetak(Request $request)
    {
        $dari = $request->input(
            'dari',
            now()->startOfMonth()->toDateString()
        );

        $sampai = $request->input(
            'sampai',
            now()->toDateString()
        );

        $jenis = $request->input('jenis', 'semua');

        // 1. Riwayat Barang Masuk
        $riwayatMasuk = BarangMasuk::with([
            'barang',
            'supplier',
            'pengguna'
        ])
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->orderBy('tanggal', 'asc')
            ->get();

        // 2. Riwayat Barang Keluar
        $riwayatKeluar = BarangKeluar::with([
            'barang',
            'pengguna'
        ])
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->orderBy('tanggal', 'asc')
            ->get();

        // 3. Barang Terlaris
        $barangTerlaris = BarangKeluar::select(
                'id_barang',
                DB::raw('SUM(jumlah) as total_keluar'),
                DB::raw('COUNT(*) as jumlah_transaksi')
            )
            ->with('barang')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->groupBy('id_barang')
            ->orderByDesc('total_keluar')
            ->get();

        // 4. Rekomendasi Supplier Termurah
        $rekomendasiSupplier = BarangMasuk::select(
                'id_barang',
                'id_supplier',
                DB::raw('MIN(harga_satuan) as harga_terendah'),
                DB::raw('AVG(harga_satuan) as rata_rata_harga')
            )
            ->with(['barang', 'supplier'])
            ->groupBy('id_barang', 'id_supplier')
            ->orderBy('id_barang')
            ->orderBy('harga_terendah')
            ->get()
            ->groupBy('id_barang')
            ->map(function ($items) {
                return $items->sortBy('harga_terendah')->first();
            })
            ->values();

        // 5. Stok Akhir
        $stokAkhir = Barang::orderBy('id_barang')->get();

        return view('laporan.cetak', compact(
            'dari',
            'sampai',
            'jenis',
            'riwayatMasuk',
            'riwayatKeluar',
            'barangTerlaris',
            'rekomendasiSupplier',
            'stokAkhir'
        ));
    }
}
