<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\HargaSupplier;
use App\Models\Laporan;
use App\Models\LogAktivitas;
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
    | Status Pemeriksaan Arsip
    |--------------------------------------------------------------------------
    */

    private function sudahDiperiksa(Laporan $laporan): bool
    {
        return (bool) $laporan->status_verifikasi ||
            (bool) $laporan->ditolak;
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
                        $detail->id_barang_masuk = $item->id_barang_masuk;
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
                        $detail->id_barang_keluar = $item->id_barang_keluar;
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

        $hasil = $query
            ->groupBy('detail.id_barang')
            ->orderByDesc('total_keluar')
            ->limit(10)
            ->get();

        $daftarBarang = Barang::whereIn(
            'id_barang',
            $hasil->pluck('id_barang')
        )
            ->get()
            ->keyBy('id_barang');

        return $hasil
            ->map(function ($item) use ($daftarBarang) {
                $item->barang = $daftarBarang->get($item->id_barang);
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
        $hargaMinimum = DB::table('harga_supplier')
            ->select(
                'id_barang',
                DB::raw('MIN(harga) as harga_terendah')
            )
            ->groupBy('id_barang');

        $query = HargaSupplier::query()
            ->with([
                'barang',
                'supplier',
            ])
            ->joinSub(
                $hargaMinimum,
                'harga_minimum',
                function ($join) {
                    $join->on(
                        'harga_supplier.id_barang',
                        '=',
                        'harga_minimum.id_barang'
                    )->on(
                        'harga_supplier.harga',
                        '=',
                        'harga_minimum.harga_terendah'
                    );
                }
            )
            ->select('harga_supplier.*');

        if ($idBarang) {
            $query->where('harga_supplier.id_barang', $idBarang);
        }

        return $query
            ->orderBy('harga_supplier.id_barang')
            ->orderBy('harga_supplier.harga')
            ->orderBy('harga_supplier.id_supplier')
            ->get()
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
        $tanggal = Carbon::createFromDate($tahun, $bulan, 1);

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

        $data['ringkasan'] = (array) ($data['ringkasan'] ?? []);
        $data['periode'] = $data['periode'] ?? 'bulanan';

        $data['bulan'] = (int) (
            $data['bulan'] ?? $laporan->bulan ?? 1
        );

        $data['tahun'] = (int) (
            $data['tahun'] ?? $laporan->tahun
        );

        if (empty($data['periodeLabel'])) {
            if ($data['periode'] === 'tahunan') {
                $data['periodeLabel'] = 'Tahun ' . $data['tahun'];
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
            $data['jenis_laporan'] = [];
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
    | Halaman Laporan Utama - Gudang
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->pastikanAkses(['Gudang']);

        $tahunSekarang = now()->year;
        $tahunMaksimal = max(self::TAHUN_AWAL, $tahunSekarang);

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
            'jenis' => 'nullable|in:semua,masuk,keluar,terlaris,supplier,stok',
        ]);

        $periode = $validated['periode'] ?? 'bulanan';
        $bulan = (int) ($validated['bulan'] ?? now()->month);
        $tahun = (int) ($validated['tahun'] ?? $tahunSekarang);
        $idBarang = $validated['id_barang'] ?? null;

        $data = $this->siapkanDataLaporan(
            $periode,
            $bulan,
            $tahun,
            $idBarang
        );

        $data['semuaBarang'] = Barang::orderBy('nama_barang')->get();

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
        $tahunMaksimal = max(self::TAHUN_AWAL, $tahunSekarang);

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

        $pengguna = Auth::user();

        abort_unless($pengguna, 401);

        DB::transaction(function () use (
            $periode,
            $bulan,
            $tahun,
            $idBarang,
            $jenisLaporan,
            $pengguna
        ) {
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
                'nama_pembuat' => $pengguna->nama_lengkap,
            ];

            if (in_array('semua', $jenisLaporan, true)) {
                $dataArsip['ringkasan'] = $dataLengkap['ringkasan'];
            }

            if (in_array('masuk', $jenisLaporan, true)) {
                $dataArsip['riwayatMasuk'] = $dataLengkap['riwayatMasuk'];
            }

            if (in_array('keluar', $jenisLaporan, true)) {
                $dataArsip['riwayatKeluar'] = $dataLengkap['riwayatKeluar'];
            }

            if (in_array('supplier', $jenisLaporan, true)) {
                $dataArsip['rekomendasiSupplier'] =
                    $dataLengkap['rekomendasiSupplier'];
            }

            if (in_array('terlaris', $jenisLaporan, true)) {
                $dataArsip['barangTerlaris'] = $dataLengkap['barangTerlaris'];
            }

            if (in_array('stok', $jenisLaporan, true)) {
                $dataArsip['stokAkhir'] = $dataLengkap['stokAkhir'];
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

            $laporan = Laporan::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'bulan' => $dataArsip['bulan'],
                'tahun' => $dataArsip['tahun'],
                'nama_laporan' => $namaLaporan,
                'data_laporan' => $dataArsip,
            ]);

            $laporan->forceFill([
                'status_verifikasi' => false,
                'ditolak' => false,
                'catatan_verifikasi' => null,
                'diperiksa_oleh' => null,
                'diperiksa_pada' => null,
            ])->save();

            LogAktivitas::catat(
                'Simpan',
                'Laporan',
                'Menyimpan laporan ke arsip: ' . $laporan->nama_laporan,
                null,
                [
                    'id_laporan' => $laporan->id_laporan,
                    'nama_laporan' => $laporan->nama_laporan,
                    'periode' => $dataArsip['periodeLabel'],
                    'status_verifikasi' => false,
                    'ditolak' => false,
                ]
            );
        });

        return redirect()
            ->route('laporan.arsip.index')
            ->with('success', 'Laporan berhasil disimpan ke arsip.');
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Arsip - Gudang dan Pemilik
    |--------------------------------------------------------------------------
    */

    public function arsip(Request $request)
    {
        $this->pastikanAkses(['Gudang', 'Pemilik']);

        $role = Auth::user()->role;

        $tahunMaksimal = max(self::TAHUN_AWAL, now()->year);

        /*
        |--------------------------------------------------------------------------
        | Validasi Filter
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'cari' => ['nullable', 'string', 'max:255'],

            'bulan' => [
                'nullable',
                'integer',
                'min:1',
                'max:12',
            ],

            'tahun' => [
                'nullable',
                'integer',
                'min:' . self::TAHUN_AWAL,
                'max:' . $tahunMaksimal,
            ],

            'status' => [
                'nullable',
                'in:semua,menunggu,terverifikasi,ditolak',
            ],
        ]);

        $kataKunci = trim(
            $validated['q'] ?? $validated['cari'] ?? ''
        );

        $bulan = $validated['bulan'] ?? null;
        $tahun = $validated['tahun'] ?? null;
        $status = $validated['status'] ?? 'semua';

        /*
        |--------------------------------------------------------------------------
        | Query Daftar Arsip
        |--------------------------------------------------------------------------
        */

        $query = Laporan::with([
            'pengguna',
            'pemeriksa',
        ]);

        // Pemilik tidak melihat arsip yang ditolak.
        if ($role === 'Pemilik') {
            $query->where(function ($q) {
                $q->where('ditolak', false)
                    ->orWhereNull('ditolak');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Pencarian
        |--------------------------------------------------------------------------
        */

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where(
                    'nama_laporan',
                    'like',
                    '%' . $kataKunci . '%'
                )
                ->orWhere(
                    'id_laporan',
                    'like',
                    '%' . $kataKunci . '%'
                )
                ->orWhereHas('pengguna', function ($subQuery) use ($kataKunci) {
                    $subQuery->where(
                        'nama_lengkap',
                        'like',
                        '%' . $kataKunci . '%'
                    );
                });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Bulan
        |--------------------------------------------------------------------------
        */

        if (!empty($bulan)) {
            $query->where('bulan', $bulan);
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Tahun Penyimpanan Arsip
        |--------------------------------------------------------------------------
        */

        if (!empty($tahun)) {
            $query->whereYear('created_at', $tahun);
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Status
        |--------------------------------------------------------------------------
        */

        if ($status === 'terverifikasi') {
            $query->where('status_verifikasi', true);

        } elseif ($status === 'menunggu') {
            $query->where(function ($q) {
                $q->where('status_verifikasi', false)
                    ->orWhereNull('status_verifikasi');
            })
            ->where(function ($q) {
                $q->where('ditolak', false)
                    ->orWhereNull('ditolak');
            });

        } elseif ($status === 'ditolak' && $role === 'Gudang') {
            $query->where('ditolak', true);
        }

        /*
        |--------------------------------------------------------------------------
        | Daftar Arsip dan Pagination
        |--------------------------------------------------------------------------
        */

        $daftarArsip = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Dropdown Tahun Dinamis
        |--------------------------------------------------------------------------
        */

        $queryTahun = Laporan::query()
            ->whereNotNull('created_at')
            ->whereYear('created_at', '>=', self::TAHUN_AWAL)
            ->whereYear('created_at', '<=', $tahunMaksimal);

        if ($role === 'Pemilik') {
            $queryTahun->where(function ($q) {
                $q->where('ditolak', false)
                    ->orWhereNull('ditolak');
            });
        }

        $daftarTahun = $queryTahun
            ->selectRaw('YEAR(created_at) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(fn ($item) => (int) $item)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Statistik Arsip
        |--------------------------------------------------------------------------
        */

        $queryTotal = Laporan::query();

        if ($role === 'Pemilik') {
            $queryTotal->where(function ($q) {
                $q->where('ditolak', false)
                    ->orWhereNull('ditolak');
            });
        }

        $totalArsip = (clone $queryTotal)->count();

        $totalTerverifikasi = (clone $queryTotal)
            ->where('status_verifikasi', true)
            ->count();

        $totalBelumDiverifikasi = (clone $queryTotal)
            ->where(function ($q) {
                $q->where('status_verifikasi', false)
                    ->orWhereNull('status_verifikasi');
            })
            ->where(function ($q) {
                $q->where('ditolak', false)
                    ->orWhereNull('ditolak');
            })
            ->count();

        $totalDitolak = Laporan::where('ditolak', true)->count();

        /*
        |--------------------------------------------------------------------------
        | Data untuk Blade
        |--------------------------------------------------------------------------
        */

        $data = [
            'daftarArsip' => $daftarArsip,
            'laporans' => $daftarArsip,

            'totalArsip' => $totalArsip,
            'totalTerverifikasi' => $totalTerverifikasi,
            'totalBelumDiverifikasi' => $totalBelumDiverifikasi,
            'totalMenunggu' => $totalBelumDiverifikasi,
            'totalDitolak' => $totalDitolak,

            // Variabel tahun untuk Blade.
            'daftarTahun' => $daftarTahun,
            'tahunTersedia' => $daftarTahun,
            'tahunList' => $daftarTahun,

            // Nilai filter.
            'filterCari' => $kataKunci,
            'filterBulan' => $bulan,
            'filterTahun' => $tahun,
            'filterStatus' => $status,

            'role' => $role,
        ];

        if ($role === 'Pemilik') {
            return view('laporan.pemilik.arsip.index', $data);
        }

        return view('laporan.gudang.arsip.index', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Arsip - Gudang dan Pemilik
    |--------------------------------------------------------------------------
    */

    public function showArsip($id)
    {
        $this->pastikanAkses(['Gudang', 'Pemilik']);

        $laporan = Laporan::with([
            'pengguna',
            'pemeriksa',
        ])->findOrFail($id);

        if (
            Auth::user()->role === 'Pemilik' &&
            $laporan->ditolak
        ) {
            abort(404);
        }

        $data = $this->ubahSnapshotMenjadiArray($laporan);

        $data = array_merge($data, [
            'laporan' => $laporan,
            'arsip' => $laporan,
            'arsipMode' => true,
            'mode' => 'laporan',
            'tampilan' => 'all',
            'jenis' => 'semua',
        ]);

        return view('laporan.showarsip', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Cetak Arsip - Gudang dan Pemilik
    |--------------------------------------------------------------------------
    */

    public function cetakArsip($id)
    {
        $this->pastikanAkses(['Gudang', 'Pemilik']);

        $laporan = Laporan::with([
            'pengguna',
            'pemeriksa',
        ])->findOrFail($id);

        if (
            Auth::user()->role === 'Pemilik' &&
            $laporan->ditolak
        ) {
            abort(404);
        }

        $data = $this->ubahSnapshotMenjadiArray($laporan);

        $data = array_merge($data, [
            'laporan' => $laporan,
            'arsip' => $laporan,
            'arsipMode' => true,
            'mode' => 'cetak',
            'tampilan' => 'all',
            'jenis' => 'semua',
            'tanggalCetak' => now(),
        ]);

        return view('laporan.cetakarsip', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Verifikasi / Terima Arsip - Pemilik Saja
    |--------------------------------------------------------------------------
    */

    public function verifikasiArsip($id)
    {
        $this->pastikanAkses(['Pemilik']);

        $pengguna = Auth::user();

        DB::transaction(function () use ($id, $pengguna) {
            $laporan = Laporan::where('id_laporan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($this->sudahDiperiksa($laporan)) {
                abort(422, 'Laporan ini sudah diperiksa sebelumnya.');
            }

            $waktuPemeriksaan = now();

            $dataLama = [
                'id_laporan' => $laporan->id_laporan,
                'nama_laporan' => $laporan->nama_laporan,
                'status_verifikasi' => (bool) $laporan->status_verifikasi,
                'ditolak' => (bool) $laporan->ditolak,
                'catatan_verifikasi' => $laporan->catatan_verifikasi,
                'diperiksa_oleh' => $laporan->diperiksa_oleh,
                'diperiksa_pada' => $laporan->diperiksa_pada,
            ];

            $laporan->forceFill([
                'status_verifikasi' => true,
                'ditolak' => false,
                'catatan_verifikasi' => null,
                'diperiksa_oleh' => $pengguna->id_pengguna,
                'diperiksa_pada' => $waktuPemeriksaan,
            ])->save();

            LogAktivitas::catat(
                'Verifikasi',
                'Laporan',
                'Menerima dan memverifikasi arsip laporan: ' .
                    $laporan->nama_laporan,
                $dataLama,
                [
                    'id_laporan' => $laporan->id_laporan,
                    'nama_laporan' => $laporan->nama_laporan,
                    'status_verifikasi' => true,
                    'ditolak' => false,
                    'catatan_verifikasi' => null,
                    'diperiksa_oleh' => $pengguna->id_pengguna,
                    'nama_pemeriksa' => $pengguna->nama_lengkap,
                    'diperiksa_pada' => $waktuPemeriksaan->toDateTimeString(),
                ]
            );
        });

        return redirect()
            ->route('laporan.arsip.index')
            ->with('success', 'Laporan berhasil diterima dan diverifikasi.');
    }

    /*
    |--------------------------------------------------------------------------
    | Menolak Arsip - Pemilik Saja
    |--------------------------------------------------------------------------
    */

    public function tolakArsip(Request $request, $id)
    {
        $this->pastikanAkses(['Pemilik']);

        $validated = $request->validate(
            [
                'catatan_verifikasi' => [
                    'required',
                    'string',
                    'min:5',
                    'max:2000',
                ],
            ],
            [
                'catatan_verifikasi.required' =>
                    'Alasan penolakan wajib diisi.',

                'catatan_verifikasi.min' =>
                    'Alasan penolakan minimal 5 karakter.',

                'catatan_verifikasi.max' =>
                    'Alasan penolakan maksimal 2000 karakter.',
            ]
        );

        $pengguna = Auth::user();

        DB::transaction(function () use (
            $id,
            $validated,
            $pengguna
        ) {
            $laporan = Laporan::where('id_laporan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($this->sudahDiperiksa($laporan)) {
                abort(422, 'Laporan ini sudah diperiksa sebelumnya.');
            }

            $waktuPemeriksaan = now();

            $dataLama = [
                'id_laporan' => $laporan->id_laporan,
                'nama_laporan' => $laporan->nama_laporan,
                'status_verifikasi' => (bool) $laporan->status_verifikasi,
                'ditolak' => (bool) $laporan->ditolak,
                'catatan_verifikasi' => $laporan->catatan_verifikasi,
                'diperiksa_oleh' => $laporan->diperiksa_oleh,
                'diperiksa_pada' => $laporan->diperiksa_pada,
            ];

            $laporan->forceFill([
                'status_verifikasi' => false,
                'ditolak' => true,
                'catatan_verifikasi' => $validated['catatan_verifikasi'],
                'diperiksa_oleh' => $pengguna->id_pengguna,
                'diperiksa_pada' => $waktuPemeriksaan,
            ])->save();

            LogAktivitas::catat(
                'Tolak',
                'Laporan',
                'Menolak arsip laporan: ' . $laporan->nama_laporan,
                $dataLama,
                [
                    'id_laporan' => $laporan->id_laporan,
                    'nama_laporan' => $laporan->nama_laporan,
                    'status_verifikasi' => false,
                    'ditolak' => true,
                    'catatan_verifikasi' => $validated['catatan_verifikasi'],
                    'diperiksa_oleh' => $pengguna->id_pengguna,
                    'nama_pemeriksa' => $pengguna->nama_lengkap,
                    'diperiksa_pada' => $waktuPemeriksaan->toDateTimeString(),
                ]
            );
        });

        return redirect()
            ->route('laporan.arsip.index')
            ->with('success', 'Laporan berhasil ditolak.');
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Arsip - Gudang Saja
    |--------------------------------------------------------------------------
    */

    public function destroyArsip($id)
    {
        $this->pastikanAkses(['Gudang']);

        DB::transaction(function () use ($id) {
            $laporan = Laporan::where('id_laporan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($laporan->status_verifikasi) {
                abort(
                    403,
                    'Laporan yang sudah terverifikasi tidak dapat dihapus.'
                );
            }

            $dataLama = [
                'id_laporan' => $laporan->id_laporan,
                'nama_laporan' => $laporan->nama_laporan,
                'status_verifikasi' => (bool) $laporan->status_verifikasi,
                'ditolak' => (bool) $laporan->ditolak,
                'catatan_verifikasi' => $laporan->catatan_verifikasi,
                'diperiksa_oleh' => $laporan->diperiksa_oleh,
                'diperiksa_pada' => $laporan->diperiksa_pada,
            ];

            $aksi = $laporan->ditolak
                ? 'Menghapus arsip laporan yang ditolak: '
                : 'Menghapus arsip laporan: ';

            LogAktivitas::catat(
                'Hapus',
                'Laporan',
                $aksi . $laporan->nama_laporan,
                $dataLama,
                null
            );

            $laporan->delete();
        });

        return redirect()
            ->route('laporan.arsip.index')
            ->with('success', 'Arsip laporan berhasil dihapus.');
    }
}