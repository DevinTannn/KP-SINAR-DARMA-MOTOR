<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LaporanController extends Controller
{
    private const TAHUN_AWAL = 2026;

    private const JENIS_LAPORAN = [
        'semua' => 'Ringkasan',
        'masuk' => 'Barang Masuk',
        'keluar' => 'Barang Keluar',
        'supplier' => 'Rekomendasi Supplier',
        'terlaris' => 'Barang Terlaris',
        'stok' => 'Data Barang',
    ];

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Hak Akses
    |--------------------------------------------------------------------------
    */

    private function pastikanAkses(array $roles): void
    {
        abort_unless(
            Auth::check() &&
            in_array(Auth::user()->role, $roles, true),
            403,
            'Anda tidak memiliki akses untuk fitur ini.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Riwayat Barang Masuk
    |--------------------------------------------------------------------------
    */

    private function getRiwayatMasuk(
        string $dari,
        string $sampai,
        $idBarang = null
    ) {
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

        return $transaksi
            ->flatMap(function ($item) use ($idBarang) {
                return $item->details
                    ->filter(function ($detail) use ($idBarang) {
                        return !$idBarang ||
                            $detail->id_barang == $idBarang;
                    })
                    ->map(function ($detail) use ($item) {
                        $detail->id_barang_masuk =
                            $item->id_barang_masuk;

                        $detail->tanggal = $item->tanggal;
                        $detail->id_supplier = $item->id_supplier;
                        $detail->id_pengguna = $item->id_pengguna;
                        $detail->supplier = $item->supplier;
                        $detail->pengguna = $item->pengguna;

                        $detail->total_harga =
                            (float) $detail->jumlah *
                            (float) $detail->harga_satuan;

                        return $detail;
                    });
            })
            ->sortBy(function ($detail) {
                return strtolower(
                    $detail->barang->nama_barang ?? ''
                );
            })
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | Riwayat Barang Keluar
    |--------------------------------------------------------------------------
    */

    private function getRiwayatKeluar(
        string $dari,
        string $sampai,
        $idBarang = null
    ) {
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

        return $transaksi
            ->flatMap(function ($item) use ($idBarang) {
                return $item->details
                    ->filter(function ($detail) use ($idBarang) {
                        return !$idBarang ||
                            $detail->id_barang == $idBarang;
                    })
                    ->map(function ($detail) use ($item) {
                        $detail->id_barang_keluar =
                            $item->id_barang_keluar;

                        $detail->tanggal = $item->tanggal;
                        $detail->keterangan = $item->keterangan;
                        $detail->id_pengguna = $item->id_pengguna;
                        $detail->pengguna = $item->pengguna;

                        return $detail;
                    });
            })
            ->sortBy(function ($detail) {
                return strtolower(
                    $detail->barang->nama_barang ?? ''
                );
            })
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | Barang Terlaris
    |--------------------------------------------------------------------------
    */

    private function getBarangTerlaris(
        string $dari,
        string $sampai,
        $idBarang = null
    ) {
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
            ->whereDate('transaksi.tanggal', '<=', $sampai);

        if ($idBarang) {
            $query->where('detail.id_barang', $idBarang);
        }

        return $query
            ->groupBy('detail.id_barang')
            ->orderByDesc('total_keluar')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                $item->barang = Barang::where(
                    'id_barang',
                    $item->id_barang
                )->first();

                return $item;
            })
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | Rekomendasi Supplier
    |--------------------------------------------------------------------------
    */

    private function getRekomendasiSupplier(
        string $dari,
        string $sampai,
        $idBarang = null
    ) {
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
            ->whereDate('transaksi.tanggal', '<=', $sampai);

        if ($idBarang) {
            $query->where('detail.id_barang', $idBarang);
        }

        return $query
            ->groupBy(
                'detail.id_barang',
                'transaksi.id_supplier'
            )
            ->orderBy('detail.id_barang')
            ->orderBy('harga_terendah')
            ->get()
            ->groupBy('id_barang')
            ->map(function ($items) {
                return $items
                    ->sortBy('harga_terendah')
                    ->first();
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
                return strtolower(
                    $item->barang->nama_barang ?? ''
                );
            })
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | Stok Akhir
    |--------------------------------------------------------------------------
    */

    private function getStokAkhir($idBarang = null)
    {
        return Barang::when($idBarang, function ($query) use ($idBarang) {
            $query->where('id_barang', $idBarang);
        })
            ->orderBy('nama_barang')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Menyiapkan Data Laporan
    |--------------------------------------------------------------------------
    */

    private function siapkanDataLaporan(
        string $periode,
        int $bulan,
        int $tahun,
        $idBarang = null
    ): array {
        $tanggal = Carbon::createFromDate(
            $tahun,
            $bulan,
            1
        );

        if ($periode === 'tahunan') {
            $dari = Carbon::createFromDate($tahun, 1, 1)
                ->startOfYear()
                ->toDateString();

            $sampai = Carbon::createFromDate($tahun, 1, 1)
                ->endOfYear()
                ->toDateString();

            $periodeLabel = 'Tahun ' . $tahun;
        } else {
            $dari = $tanggal->copy()
                ->startOfMonth()
                ->toDateString();

            $sampai = $tanggal->copy()
                ->endOfMonth()
                ->toDateString();

            $periodeLabel = $tanggal->translatedFormat('F Y');
        }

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

        $ringkasan = [
            'total_masuk_unit' => $riwayatMasuk->sum('jumlah'),

            'total_masuk_nilai' => $riwayatMasuk->sum(function ($detail) {
                return (float) $detail->jumlah *
                    (float) $detail->harga_satuan;
            }),

            'total_keluar_unit' => $riwayatKeluar->sum('jumlah'),

            'total_stok_akhir' => $stokAkhir->sum('stok'),
        ];

        return [
            'periode' => $periode,
            'periodeLabel' => $periodeLabel,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'dari' => $dari,
            'sampai' => $sampai,
            'idBarang' => $idBarang,
            'riwayatMasuk' => $riwayatMasuk,
            'riwayatKeluar' => $riwayatKeluar,
            'barangTerlaris' => $barangTerlaris,
            'rekomendasiSupplier' => $rekomendasiSupplier,
            'stokAkhir' => $stokAkhir,
            'ringkasan' => $ringkasan,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Mengubah Snapshot JSON Menjadi Data Blade
    |--------------------------------------------------------------------------
    */

    private function ubahSnapshotMenjadiArray(
        Laporan $laporan
    ): array {
        $data = $laporan->data_laporan ?? [];

        if (is_string($data)) {
            $data = json_decode($data, true) ?? [];
        }

        if (is_object($data)) {
            $data = (array) $data;
        }

        if (!is_array($data)) {
            $data = [];
        }

        $data['ringkasan'] = (array) (
            $data['ringkasan'] ?? []
        );

        $data['periode'] = $data['periode'] ?? 'bulanan';

        $data['bulan'] = (int) (
            $data['bulan'] ?? $laporan->bulan ?? 1
        );

        $data['tahun'] = (int) (
            $data['tahun'] ?? $laporan->tahun
        );

        if (empty($data['periodeLabel'])) {
            if ($data['periode'] === 'tahunan') {
                $data['periodeLabel'] =
                    'Tahun ' . $data['tahun'];
            } else {
                $data['periodeLabel'] = Carbon::createFromDate(
                    $data['tahun'],
                    $data['bulan'],
                    1
                )->translatedFormat('F Y');
            }
        }

        $data['dari'] = $data['dari'] ?? null;
        $data['sampai'] = $data['sampai'] ?? null;

        if (!array_key_exists('jenis_laporan', $data)) {
            $data['jenis_laporan'] = array_keys(
                self::JENIS_LAPORAN
            );
        } else {
            $jenisTersimpan = is_array($data['jenis_laporan'])
                ? $data['jenis_laporan']
                : [];

            $data['jenis_laporan'] = array_values(
                array_unique(
                    array_filter(
                        $jenisTersimpan,
                        function ($jenis) {
                            return is_string($jenis) &&
                                array_key_exists(
                                    $jenis,
                                    self::JENIS_LAPORAN
                                );
                        }
                    )
                )
            );
        }

        foreach ([
            'riwayatMasuk',
            'riwayatKeluar',
            'barangTerlaris',
            'rekomendasiSupplier',
            'stokAkhir',
        ] as $key) {
            $nilai = $data[$key] ?? [];

            if (is_string($nilai)) {
                $nilai = json_decode($nilai, true) ?? [];
            }

            if ($nilai instanceof Collection) {
                $nilai = $nilai->toArray();
            }

            if ($nilai instanceof \Traversable) {
                $nilai = iterator_to_array($nilai);
            }

            if (!is_array($nilai)) {
                $nilai = [];
            }

            $data[$key] = json_decode(
                json_encode($nilai),
                false
            ) ?? [];
        }

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | Halaman Pembuatan Laporan - Gudang Saja
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->pastikanAkses(['Gudang']);

        $tahunSekarang = now()->year;

        $tahunMaksimal = max(
            self::TAHUN_AWAL,
            $tahunSekarang
        );

        $validated = $request->validate([
            'periode' => 'nullable|in:bulanan,tahunan',

            'bulan' => 'nullable|integer|min:1|max:12',

            'tahun' => [
                'nullable',
                'integer',
                'min:' . self::TAHUN_AWAL,
                'max:' . $tahunMaksimal,
            ],

            'id_barang' => 'nullable|string|exists:barang,id_barang',

            'mode' => 'nullable|in:laporan,cetak',

            'jenis' => 'nullable|in:semua,masuk,keluar,terlaris,supplier,stok',
        ]);

        $periode = $validated['periode'] ?? 'bulanan';

        $bulan = (int) (
            $validated['bulan'] ?? now()->month
        );

        $tahun = (int) (
            $validated['tahun'] ?? $tahunSekarang
        );

        $idBarang = $validated['id_barang'] ?? null;

        $data = $this->siapkanDataLaporan(
            $periode,
            $bulan,
            $tahun,
            $idBarang
        );

        $data['semuaBarang'] = Barang::orderBy(
            'nama_barang'
        )->get();

        $data['daftarTahun'] = range(
            self::TAHUN_AWAL,
            $tahunMaksimal
        );

        $data['mode'] = 'laporan';
        $data['tampilan'] = 'all';
        $data['jenis'] = $validated['jenis'] ?? 'semua';
        $data['arsipMode'] = false;
        $data['arsip'] = null;
        $data['laporan'] = null;

        // View pembuatan laporan Gudang
        return view('laporan.gudang.index', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Menyimpan Laporan ke Arsip - Gudang Saja
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->pastikanAkses(['Gudang']);

        $tahunSekarang = now()->year;

        $tahunMaksimal = max(
            self::TAHUN_AWAL,
            $tahunSekarang
        );

        $validated = $request->validate([
            'periode' => 'required|in:bulanan,tahunan',

            'bulan' => [
                'nullable',
                'required_if:periode,bulanan',
                'integer',
                'min:1',
                'max:12',
            ],

            'tahun' => [
                'required',
                'integer',
                'min:' . self::TAHUN_AWAL,
                'max:' . $tahunMaksimal,
            ],

            'id_barang' => 'nullable|string|exists:barang,id_barang',

            'jenis_laporan' => [
                'required',
                'array',
                'min:1',
            ],

            'jenis_laporan.*' => [
                'required',
                'string',
                'distinct',
                'in:semua,masuk,keluar,supplier,terlaris,stok',
            ],
        ]);

        $periode = $validated['periode'];

        $bulan = $periode === 'tahunan'
            ? 1
            : (int) $validated['bulan'];

        $tahun = (int) $validated['tahun'];

        $idBarang = $validated['id_barang'] ?? null;

        $jenisLaporan = array_values(
            array_unique($validated['jenis_laporan'])
        );

        $dataLengkap = $this->siapkanDataLaporan(
            $periode,
            $bulan,
            $tahun,
            $idBarang
        );

        $dataArsip = [
            'periode' => $dataLengkap['periode'],
            'periodeLabel' => $dataLengkap['periodeLabel'],
            'bulan' => $dataLengkap['bulan'],
            'tahun' => $dataLengkap['tahun'],
            'dari' => $dataLengkap['dari'],
            'sampai' => $dataLengkap['sampai'],
            'idBarang' => $dataLengkap['idBarang'],
            'jenis_laporan' => $jenisLaporan,
        ];

        if (in_array('semua', $jenisLaporan, true)) {
            $dataArsip['ringkasan'] = $dataLengkap['ringkasan'];
        }

        if (in_array('masuk', $jenisLaporan, true)) {
            $dataArsip['riwayatMasuk'] =
                $dataLengkap['riwayatMasuk'];
        }

        if (in_array('keluar', $jenisLaporan, true)) {
            $dataArsip['riwayatKeluar'] =
                $dataLengkap['riwayatKeluar'];
        }

        if (in_array('supplier', $jenisLaporan, true)) {
            $dataArsip['rekomendasiSupplier'] =
                $dataLengkap['rekomendasiSupplier'];
        }

        if (in_array('terlaris', $jenisLaporan, true)) {
            $dataArsip['barangTerlaris'] =
                $dataLengkap['barangTerlaris'];
        }

        if (in_array('stok', $jenisLaporan, true)) {
            $dataArsip['stokAkhir'] =
                $dataLengkap['stokAkhir'];
        }

        $namaBarang = 'Semua Barang';

        if ($idBarang) {
            $barang = Barang::where(
                'id_barang',
                $idBarang
            )->first();

            $namaBarang = $barang?->nama_barang ?? 'Barang';
        }

        $namaKategori = collect($jenisLaporan)
            ->map(function ($jenis) {
                return self::JENIS_LAPORAN[$jenis];
            })
            ->implode(', ');

        $namaLaporan = 'Laporan ' .
            $namaKategori .
            ' - ' .
            $namaBarang .
            ' - ' .
            $dataLengkap['periodeLabel'];

        $pengguna = Auth::user();

        abort_unless($pengguna, 401);

        $laporan = DB::transaction(function () use (
            $dataArsip,
            $namaLaporan,
            $pengguna
        ) {
            return Laporan::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'bulan' => $dataArsip['bulan'],
                'tahun' => $dataArsip['tahun'],
                'nama_laporan' => $namaLaporan,
                'data_laporan' => $dataArsip,
            ]);
        });

        return redirect()
            ->route(
                'laporan.arsip.show',
                $laporan->id_laporan
            )
            ->with(
                'success',
                'Laporan berhasil disimpan ke arsip.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Arsip - Gudang dan Pemilik
    |--------------------------------------------------------------------------
    */

    public function arsip()
    {
        $this->pastikanAkses(['Gudang', 'Pemilik']);

        $daftarArsip = Laporan::with('pengguna')
            ->orderByDesc('created_at')
            ->get();

        $data = [
            'daftarArsip' => $daftarArsip,
            'laporans' => $daftarArsip,
        ];

        // Daftar arsip khusus Pemilik
        if (Auth::user()->role === 'Pemilik') {
            return view(
                'laporan.pemilik.arsip.index',
                $data
            );
        }

        // Daftar arsip khusus Gudang
        return view(
            'laporan.gudang.arsip.index',
            $data
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Arsip - Gudang dan Pemilik
    |--------------------------------------------------------------------------
    */

    public function showArsip($id)
    {
        $this->pastikanAkses(['Gudang', 'Pemilik']);

        $laporan = Laporan::with('pengguna')
            ->findOrFail($id);

        $data = $this->ubahSnapshotMenjadiArray($laporan);

        $data = array_merge($data, [
            'laporan' => $laporan,
            'arsip' => $laporan,
            'arsipMode' => true,
            'mode' => 'laporan',
            'tampilan' => 'all',
            'jenis' => 'semua',
            'semuaBarang' => Barang::orderBy(
                'nama_barang'
            )->get(),
        ]);

        // Detail arsip khusus Pemilik
        if (Auth::user()->role === 'Pemilik') {
            return view(
                'laporan.pemilik.arsip.show',
                $data
            );
        }

        // Detail arsip khusus Gudang
        return view(
            'laporan.gudang.arsip.show',
            $data
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Cetak Arsip - Gudang dan Pemilik
    |--------------------------------------------------------------------------
    */

    public function cetakArsip(
        Request $request,
        $id
    ) {
        $this->pastikanAkses(['Gudang', 'Pemilik']);

        $laporan = Laporan::with('pengguna')
            ->findOrFail($id);

        $data = $this->ubahSnapshotMenjadiArray($laporan);

        $data = array_merge($data, [
            'laporan' => $laporan,
            'arsip' => $laporan,
            'arsipMode' => true,
            'mode' => 'cetak',
            'tampilan' => 'all',
            'jenis' => 'semua',
            'semuaBarang' => Barang::orderBy(
                'nama_barang'
            )->get(),
        ]);

        return view('laporan.cetakindex', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Arsip - Gudang Saja
    |--------------------------------------------------------------------------
    */

    public function destroyArsip($id)
    {
        $this->pastikanAkses(['Gudang']);

        $laporan = Laporan::findOrFail($id);

        $laporan->delete();

        return redirect()
            ->route('laporan.arsip.index')
            ->with(
                'success',
                'Arsip laporan berhasil dihapus.'
            );
    }
}