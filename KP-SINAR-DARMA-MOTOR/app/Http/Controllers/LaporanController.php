<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Tahun awal penggunaan aplikasi.
     */
    private const TAHUN_AWAL = 2026;

    /**
     * Mengambil riwayat barang masuk.
     */
    private function getRiwayatMasuk($dari, $sampai, $idBarang = null)
    {
        $query = BarangMasuk::with([
            'details.barang',
            'supplier',
            'pengguna',
        ])
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai);

        if ($idBarang) {
            $query->whereHas('details', function ($q) use ($idBarang) {
                $q->where('id_barang', $idBarang);
            });
        }

        $transaksi = $query
            ->orderBy('tanggal')
            ->orderBy('id_barang_masuk')
            ->get();

        return $transaksi->flatMap(function ($item) use ($idBarang) {
            return $item->details
                ->filter(function ($detail) use ($idBarang) {
                    return !$idBarang || $detail->id_barang == $idBarang;
                })
                ->map(function ($detail) use ($item) {
                    $detail->id_barang_masuk = $item->id_barang_masuk;
                    $detail->tanggal = $item->tanggal;
                    $detail->id_supplier = $item->id_supplier;
                    $detail->id_pengguna = $item->id_pengguna;
                    $detail->supplier = $item->supplier;
                    $detail->pengguna = $item->pengguna;
                    $detail->total_harga =
                        $detail->jumlah * $detail->harga_satuan;

                    return $detail;
                });
        })
            ->sortBy(function ($detail) {
                return strtolower($detail->barang->nama_barang ?? '');
            })
            ->values();
    }

    /**
     * Mengambil riwayat barang keluar.
     */
    private function getRiwayatKeluar($dari, $sampai, $idBarang = null)
    {
        $query = BarangKeluar::with([
            'details.barang',
            'pengguna',
        ])
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai);

        if ($idBarang) {
            $query->whereHas('details', function ($q) use ($idBarang) {
                $q->where('id_barang', $idBarang);
            });
        }

        $transaksi = $query
            ->orderBy('tanggal')
            ->orderBy('id_barang_keluar')
            ->get();

        return $transaksi->flatMap(function ($item) use ($idBarang) {
            return $item->details
                ->filter(function ($detail) use ($idBarang) {
                    return !$idBarang || $detail->id_barang == $idBarang;
                })
                ->map(function ($detail) use ($item) {
                    $detail->id_barang_keluar = $item->id_barang_keluar;
                    $detail->tanggal = $item->tanggal;
                    $detail->keterangan = $item->keterangan;
                    $detail->id_pengguna = $item->id_pengguna;
                    $detail->pengguna = $item->pengguna;

                    return $detail;
                });
        })
            ->sortBy(function ($detail) {
                return strtolower($detail->barang->nama_barang ?? '');
            })
            ->values();
    }

    /**
     * Mengambil 10 barang terlaris.
     */
    private function getBarangTerlaris($dari, $sampai, $idBarang = null)
    {
        $query = DB::table('barang_keluar_detail as detail')
            ->join(
                'barang_keluar as transaksi',
                'detail.id_barang_keluar',
                '=',
                'transaksi.id_barang_keluar'
            )
            ->select(
                'detail.id_barang',
                DB::raw('SUM(detail.jumlah) as total_keluar'),
                DB::raw(
                    'COUNT(DISTINCT transaksi.id_barang_keluar) as jumlah_transaksi'
                )
            )
            ->whereDate('transaksi.tanggal', '>=', $dari)
            ->whereDate('transaksi.tanggal', '<=', $sampai)
            ->groupBy('detail.id_barang')
            ->orderByDesc('total_keluar');

        if ($idBarang) {
            $query->where('detail.id_barang', $idBarang);
        }

        return $query
            ->limit(10)
            ->get()
            ->map(function ($item) {
                $item->barang = Barang::where(
                    'id_barang',
                    $item->id_barang
                )->first();

                return $item;
            })
            ->sortBy(function ($item) {
                return strtolower($item->barang->nama_barang ?? '');
            })
            ->values();
    }

    /**
     * Mengambil rekomendasi supplier termurah.
     */
    private function getRekomendasiSupplier($dari, $sampai, $idBarang = null)
    {
        $query = DB::table('barang_masuk_detail as detail')
            ->join(
                'barang_masuk as transaksi',
                'detail.id_barang_masuk',
                '=',
                'transaksi.id_barang_masuk'
            )
            ->select(
                'detail.id_barang',
                'transaksi.id_supplier',
                DB::raw('MIN(detail.harga_satuan) as harga_terendah'),
                DB::raw('AVG(detail.harga_satuan) as rata_rata_harga'),
                DB::raw('MAX(transaksi.tanggal) as terakhir_masuk')
            )
            ->whereDate('transaksi.tanggal', '>=', $dari)
            ->whereDate('transaksi.tanggal', '<=', $sampai)
            ->groupBy(
                'detail.id_barang',
                'transaksi.id_supplier'
            )
            ->orderBy('detail.id_barang')
            ->orderBy('harga_terendah');

        if ($idBarang) {
            $query->where('detail.id_barang', $idBarang);
        }

        $hargaSupplier = $query->get();

        return $hargaSupplier
            ->groupBy('id_barang')
            ->map(function ($items) {
                return $items->sortBy('harga_terendah')->first();
            })
            ->values()
            ->map(function ($item) {
                $item->barang = Barang::where(
                    'id_barang',
                    $item->id_barang
                )->first();

                $item->supplier = Supplier::where(
                    'id_supplier',
                    $item->id_supplier
                )->first();

                return $item;
            })
            ->sortBy(function ($item) {
                return strtolower($item->barang->nama_barang ?? '');
            })
            ->values();
    }

    /**
     * Mengambil stok akhir barang.
     */
    private function getStokAkhir($idBarang = null)
    {
        return Barang::when($idBarang, function ($query) use ($idBarang) {
            $query->where('id_barang', $idBarang);
        })
            ->orderBy('nama_barang')
            ->get();
    }

    /**
     * Menampilkan halaman laporan dan cetak.
     */
    public function index(Request $request)
    {
        $tahunSekarang = now()->year;

        // Membuat daftar tahun mulai 2026 sampai tahun sekarang.
        $daftarTahun = range(self::TAHUN_AWAL, max(self::TAHUN_AWAL, $tahunSekarang));

        $request->validate([
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => [
                'nullable',
                'integer',
                'min:' . self::TAHUN_AWAL,
                'max:' . max(self::TAHUN_AWAL, $tahunSekarang),
            ],
            'id_barang' => 'nullable|string|exists:barang,id_barang',
            'tampilan' => 'nullable|in:all,masuk,keluar,terlaris,supplier,stok',
            'mode' => 'nullable|in:laporan,cetak',
            'jenis' => 'nullable|in:semua,masuk,keluar,terlaris,supplier,stok',
        ]);

        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', $tahunSekarang);

        $mode = $request->input('mode', 'laporan');
        $tampilan = $request->input('tampilan', 'all');
        $jenis = $request->input('jenis', 'semua');

        $periode = Carbon::createFromDate($tahun, $bulan, 1);

        $dari = $periode->copy()
            ->startOfMonth()
            ->toDateString();

        $sampai = $periode->copy()
            ->endOfMonth()
            ->toDateString();

        $idBarang = $request->input('id_barang');

        // Mengambil data laporan.
        $riwayatMasuk = $this->getRiwayatMasuk(
            $dari,
            $sampai,
            $idBarang
        );

        $riwayatKeluar = $this->getRiwayatKeluar(
            $dari,
            $sampai,
            $idBarang
        );

        $barangTerlaris = $this->getBarangTerlaris(
            $dari,
            $sampai,
            $idBarang
        );

        $rekomendasiSupplier = $this->getRekomendasiSupplier(
            $dari,
            $sampai,
            $idBarang
        );

        $stokAkhir = $this->getStokAkhir($idBarang);

        $semuaBarang = Barang::orderBy('nama_barang')->get();

        // Menghitung ringkasan.
        $totalMasukUnit = $riwayatMasuk->sum('jumlah');

        $totalMasukNilai = $riwayatMasuk->sum(function ($detail) {
            return $detail->jumlah * $detail->harga_satuan;
        });

        $totalKeluarUnit = $riwayatKeluar->sum('jumlah');

        $ringkasan = [
            'total_masuk_unit' => $totalMasukUnit,
            'total_masuk_nilai' => $totalMasukNilai,
            'total_keluar_unit' => $totalKeluarUnit,
            'total_stok_akhir' => $stokAkhir->sum('stok'),
        ];

        // Semua data yang dibutuhkan halaman laporan dan cetak.
        $data = compact(
            'bulan',
            'tahun',
            'daftarTahun',
            'dari',
            'sampai',
            'idBarang',
            'mode',
            'tampilan',
            'jenis',
            'riwayatMasuk',
            'riwayatKeluar',
            'barangTerlaris',
            'rekomendasiSupplier',
            'stokAkhir',
            'semuaBarang',
            'ringkasan'
        );

        // Memisahkan halaman laporan dan halaman cetak.
        if ($mode === 'cetak') {
            return view('laporan.cetakindex', $data);
        }

        return view('laporan.index', $data);
    }
}