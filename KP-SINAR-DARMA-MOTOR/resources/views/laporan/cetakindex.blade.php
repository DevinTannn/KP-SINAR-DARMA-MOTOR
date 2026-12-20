<x-layout>
    @php
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $namaKategori = [
            'semua' => 'Seluruh Laporan',
            'masuk' => 'Barang Masuk',
            'keluar' => 'Barang Keluar',
            'terlaris' => 'Barang Terlaris',
            'supplier' => 'Supplier Termurah',
            'stok' => 'Stok Akhir',
        ];

        $periode = request('periode', 'bulanan');
        $bulan = (int) ($bulan ?? now()->month);
        $tahun = (int) ($tahun ?? now()->year);

        $daftarTahun = $daftarTahun ?? range(2026, max(2026, now()->year));

        $parameterFilter = [
            'periode' => $periode,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $urlMode = function ($modeTujuan) use ($parameterFilter, $jenis) {
            return route('laporan.index', array_merge($parameterFilter, [
                'mode' => $modeTujuan,
                'jenis' => $jenis,
            ]));
        };

        $urlJenisCetak = function ($jenisCetak) use ($parameterFilter) {
            return route('laporan.index', array_merge($parameterFilter, [
                'mode' => 'cetak',
                'jenis' => $jenisCetak,
            ]));
        };

        $periodeLaporan = $periode === 'tahunan'
            ? 'Tahun ' . $tahun
            : ($namaBulan[$bulan] ?? '') . ' ' . $tahun;

        $tanggalCetak = now()->translatedFormat('d F Y');
    @endphp

    <style>
        .report-card {
            border: 1px solid color-mix(in srgb, currentColor 18%, transparent);
            border-radius: 18px;
            background: var(--color-base-100);
            box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
            overflow: hidden;
        }

        .report-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            min-width: 46px;
            min-height: 46px;
            flex-shrink: 0;
            border-radius: 14px;
            background: color-mix(in srgb, var(--color-primary) 12%, transparent);
            color: var(--color-primary);
        }

        .report-icon svg {
            width: 23px;
            height: 23px;
            stroke: currentColor;
            stroke-width: 1.8;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .report-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 19px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s ease;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }

        .report-action svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            stroke-width: 1.9;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .report-action-primary {
            background: var(--color-primary);
            color: var(--color-primary-content, #ffffff);
            border: 1px solid var(--color-primary);
            box-shadow: 0 4px 10px color-mix(in srgb, var(--color-primary) 20%, transparent);
        }

        .report-action-primary:hover {
            filter: brightness(.9);
            transform: translateY(-2px);
        }

        .report-action-secondary {
            background: var(--color-base-100);
            color: var(--color-base-content);
            border: 1px solid color-mix(in srgb, currentColor 25%, transparent);
            box-shadow: 0 2px 6px rgba(0, 0, 0, .04);
        }

        .report-action-secondary:hover {
            background: color-mix(in srgb, var(--color-primary) 10%, transparent);
            color: var(--color-primary);
            border-color: var(--color-primary);
            transform: translateY(-2px);
        }

        .report-tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid color-mix(in srgb, currentColor 22%, transparent);
            border-radius: 11px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            color: var(--color-base-content);
            background: var(--color-base-100);
            transition: all .2s ease;
            text-decoration: none;
        }

        .report-tab svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            stroke: currentColor;
            stroke-width: 1.8;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .report-tab.active {
            color: var(--color-primary-content);
            background: var(--color-primary);
            border-color: var(--color-primary);
        }

        .report-tab:not(.active):hover {
            color: var(--color-primary);
            border-color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 8%, transparent);
        }

        .print-section {
            margin-bottom: 25px;
        }

        .laporan-print {
            display: none;
        }

        @media (max-width: 640px) {
            .report-action {
                flex: 1;
                padding: 10px 13px;
            }

            .report-tab {
                font-size: 12px;
                padding: 9px 11px;
            }
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm 12mm;
            }

            html,
            body {
                background: white !important;
                color: black !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .no-print,
            nav,
            aside,
            header {
                display: none !important;
            }

            .laporan-print {
                display: block !important;
                padding: 0 !important;
                margin: 0 !important;
                background: white !important;
                color: black !important;
                width: 100% !important;
            }

            .print-header {
                text-align: center;
                margin-bottom: 14px;
                padding-bottom: 10px;
                border-bottom: 2px solid #222;
                color: #000;
            }

            .print-header h1 {
                font-size: 17px;
                font-weight: 800;
                letter-spacing: .5px;
                margin: 0 0 2px;
            }

            .kop-subtitle {
                font-size: 10px;
                margin: 0 0 8px;
            }

            .kop-detail {
                font-size: 9px;
                text-align: left;
            }

            .kop-detail p {
                margin: 0;
                line-height: 1.5;
            }

            .kop-detail strong {
                font-weight: 700;
            }

            .print-section {
                margin-bottom: 20px;
                break-inside: auto;
            }

            .print-section h2 {
                font-size: 12px;
                font-weight: bold;
                margin-bottom: 7px;
                break-after: avoid;
            }

            .print-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9px;
            }

            .print-table th,
            .print-table td {
                border: 1px solid #777;
                padding: 5px 6px;
                text-align: left;
                color: #000 !important;
            }

            .print-table th {
                background: #eeeeee !important;
                font-weight: bold;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-table thead {
                display: table-header-group;
            }

            .print-table tr {
                break-inside: avoid;
            }

            .print-signature {
                margin-top: 28px;
                text-align: right;
                font-size: 10px;
                break-inside: avoid;
                color: #000;
            }

            .print-signature .signature-space {
                margin-top: 48px;
            }
        }
    </style>

    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="no-print flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="Logo Sinar Darma Motor"
                        class="w-10 h-10 object-contain"
                        onerror="this.style.display='none'"
                    >

                    <span class="text-xs font-bold uppercase tracking-wider text-primary">
                        Sinar Darma Motor
                    </span>
                </div>

                <h1 class="text-2xl font-bold text-base-content">
                    Cetak Laporan Inventori
                </h1>

                <p class="text-sm text-base-content/60 mt-1">
                    Atur periode dan jenis laporan sebelum mencetak.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ $urlMode('laporan') }}"
                    class="report-action report-action-secondary">

                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                    </svg>

                    <span>Laporan</span>
                </a>

                <a href="{{ $urlMode('cetak') }}"
                    class="report-action report-action-primary">
                    <svg viewBox="0 0 24 24">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                        <path d="M18 12h.01"></path>
                    </svg>
                    <span>Cetak Laporan</span>
                </a>
            </div>
        </div>

        {{-- FILTER PERIODE --}}
        <div class="report-card no-print">
            <div class="p-4 md:p-5">

                <form action="{{ route('laporan.index') }}" method="GET">

                    <input type="hidden" name="mode" value="cetak">
                    <input type="hidden" name="jenis" value="{{ $jenis }}">

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 items-end">

                        {{-- KATEGORI PERIODE --}}
                        <div>
                            <label for="periode"
                                class="block text-xs font-semibold mb-1.5 text-base-content/70">
                                Kategori Periode
                            </label>

                            <select name="periode" id="periode"
                                class="select select-bordered select-sm w-full">

                                <option value="bulanan" @selected($periode === 'bulanan')>
                                    Bulanan
                                </option>

                                <option value="tahunan" @selected($periode === 'tahunan')>
                                    Tahunan
                                </option>
                            </select>
                        </div>

                        {{-- TAHUN --}}
                        <div>
                            <label for="tahun"
                                class="block text-xs font-semibold mb-1.5 text-base-content/70">
                                Tahun
                            </label>

                            <select name="tahun" id="tahun"
                                class="select select-bordered select-sm w-full">

                                @foreach ($daftarTahun as $tahunPilihan)
                                    <option value="{{ $tahunPilihan }}"
                                        @selected($tahun == $tahunPilihan)>
                                        {{ $tahunPilihan }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- BULAN --}}
                        <div id="filter-bulan">
                            <label for="bulan"
                                class="block text-xs font-semibold mb-1.5 text-base-content/70">
                                Bulan
                            </label>

                            <select name="bulan" id="bulan"
                                class="select select-bordered select-sm w-full">

                                @foreach ($namaBulan as $angka => $nama)
                                    <option value="{{ $angka }}"
                                        @selected($bulan == $angka)>
                                        {{ $nama }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- FILTER --}}
                        <div>
                            <button type="submit"
                                class="btn btn-primary btn-sm w-full">

                                <svg viewBox="0 0 24 24"
                                    class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <path d="M4 5h16"></path>
                                    <path d="M7 12h10"></path>
                                    <path d="M10 19h4"></path>
                                </svg>

                                Filter
                            </button>
                        </div>

                    </div>

                </form>

                {{-- PERIODE AKTIF --}}
                <div class="mt-3 pt-3 border-t border-base-300 flex items-center justify-between gap-2">
                    <span class="text-xs text-base-content/60">
                        Periode aktif
                    </span>

                    <span class="badge badge-primary badge-outline text-xs">
                        {{ $periodeLaporan }}
                    </span>
                </div>

            </div>
        </div>

        {{-- NAVIGASI KATEGORI --}}
        <div class="no-print flex flex-wrap gap-2">

            <a href="{{ $urlJenisCetak('semua') }}"
                class="report-tab {{ $jenis === 'semua' ? 'active' : '' }}">

                <svg viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                </svg>

                Seluruh Laporan
            </a>

            <a href="{{ $urlJenisCetak('masuk') }}"
                class="report-tab {{ $jenis === 'masuk' ? 'active' : '' }}">

                <svg viewBox="0 0 24 24">
                    <path d="M12 3v12"></path>
                    <path d="m7 10 5 5 5-5"></path>
                    <path d="M5 17v3h14v-3"></path>
                </svg>

                Barang Masuk
            </a>

            <a href="{{ $urlJenisCetak('keluar') }}"
                class="report-tab {{ $jenis === 'keluar' ? 'active' : '' }}">

                <svg viewBox="0 0 24 24">
                    <path d="M12 15V3"></path>
                    <path d="m7 8 5-5 5 5"></path>
                    <path d="M5 17v3h14v-3"></path>
                </svg>

                Barang Keluar
            </a>

            <a href="{{ $urlJenisCetak('terlaris') }}"
                class="report-tab {{ $jenis === 'terlaris' ? 'active' : '' }}">

                <svg viewBox="0 0 24 24">
                    <path d="M12 22c4.5 0 8-3.5 8-8 0-3-2-5-4-7-1 3-3 4-3 4 0-4-2-7-5-9 0 5-4 8-4 12 0 4.5 3.5 8 8 8Z"></path>
                </svg>

                Barang Terlaris
            </a>

            <a href="{{ $urlJenisCetak('supplier') }}"
                class="report-tab {{ $jenis === 'supplier' ? 'active' : '' }}">

                <svg viewBox="0 0 24 24">
                    <path d="M20 12V7H4v10h16v-5"></path>
                    <path d="M4 7l8-4 8 4"></path>
                    <path d="M12 13h.01"></path>
                </svg>

                Supplier Termurah
            </a>

            <a href="{{ $urlJenisCetak('stok') }}"
                class="report-tab {{ $jenis === 'stok' ? 'active' : '' }}">

                <svg viewBox="0 0 24 24">
                    <path d="m3 8 9-5 9 5-9 5-9-5Z"></path>
                    <path d="M3 8v9l9 5 9-5V8"></path>
                    <path d="M12 13v9"></path>
                </svg>

                Stok Akhir
            </a>

        </div>

        {{-- RINGKASAN PERIODE --}}
        <div class="no-print report-card p-5">
            <div class="flex items-center gap-3">

                <span class="report-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                        <path d="M16 2v4M8 2v4M3 10h18"></path>
                    </svg>
                </span>

                <div>
                    <p class="text-sm text-base-content/60">
                        Periode laporan
                    </p>

                    <h2 class="font-bold">
                        {{ $periodeLaporan }}
                    </h2>
                </div>

            </div>

            <div class="divider my-3"></div>

            <p class="text-sm text-base-content/60">
                Jenis laporan:

                <span class="font-semibold text-base-content">
                    {{ $namaKategori[$jenis] ?? 'Seluruh Laporan' }}
                </span>
            </p>
        </div>

        {{-- AREA LAPORAN --}}
        <div class="laporan-print bg-white text-black p-4">

            {{-- KOP LAPORAN --}}
            <div class="print-header">
                <h1>SINAR DARMA MOTOR KM 5</h1>

                <p class="kop-subtitle">
                    Laporan Pencatatan Barang Masuk dan Keluar
                </p>

                <div class="kop-detail">
                    <p>
                        <strong>Periode Laporan:</strong>
                        {{ $periodeLaporan }}

                        &nbsp;&nbsp;

                        <strong>Jenis Laporan:</strong>
                        {{ $namaKategori[$jenis] ?? 'Seluruh Laporan' }}

                        &nbsp;&nbsp;

                        <strong>Tanggal Cetak:</strong>
                        {{ $tanggalCetak }}
                    </p>
                </div>
            </div>

            {{-- BARANG MASUK --}}
            @if (in_array($jenis, ['semua', 'masuk']))
                <div class="print-section">
                    <h2>1. RIWAYAT BARANG MASUK</h2>

                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Transaksi</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Supplier</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($riwayatMasuk as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $detail->id_barang_masuk }}</td>
                                    <td>{{ \Carbon\Carbon::parse($detail->tanggal)->format('d/m/Y') }}</td>
                                    <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $detail->supplier->nama_supplier ?? '-' }}</td>
                                    <td>{{ number_format($detail->jumlah) }}</td>
                                    <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($detail->total_harga, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        Tidak ada data barang masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- BARANG KELUAR --}}
            @if (in_array($jenis, ['semua', 'keluar']))
                <div class="print-section">
                    <h2>2. RIWAYAT BARANG KELUAR</h2>

                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Transaksi</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($riwayatKeluar as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $detail->id_barang_keluar }}</td>
                                    <td>{{ \Carbon\Carbon::parse($detail->tanggal)->format('d/m/Y') }}</td>
                                    <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ number_format($detail->jumlah) }}</td>
                                    <td>{{ $detail->keterangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        Tidak ada data barang keluar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- BARANG TERLARIS --}}
            @if (in_array($jenis, ['semua', 'terlaris']))
                <div class="print-section">
                    <h2>3. BARANG TERLARIS</h2>

                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Barang</th>
                                <th>Total Keluar</th>
                                <th>Jumlah Transaksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($barangTerlaris as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ number_format($item->total_keluar) }}</td>
                                    <td>{{ number_format($item->jumlah_transaksi) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        Tidak ada data barang terlaris.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- SUPPLIER TERMURAH --}}
            @if (in_array($jenis, ['semua', 'supplier']))
                <div class="print-section">
                    <h2>4. SUPPLIER TERMURAH</h2>

                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Barang</th>
                                <th>Supplier</th>
                                <th>Harga Terendah</th>
                                <th>Rata-rata Harga</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($rekomendasiSupplier as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                                    <td>Rp {{ number_format($item->harga_terendah, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->rata_rata_harga, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        Tidak ada data supplier termurah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- STOK AKHIR --}}
            @if (in_array($jenis, ['semua', 'stok']))
                <div class="print-section">
                    <h2>5. STOK AKHIR</h2>

                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Stok Akhir</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($stokAkhir as $barang)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $barang->id_barang }}</td>
                                    <td>{{ $barang->nama_barang }}</td>
                                    <td>{{ number_format($barang->stok) }}</td>
                                    <td>
                                        @if ($barang->stok <= 0)
                                            Habis
                                        @elseif ($barang->stok <= 5)
                                            Menipis
                                        @else
                                            Tersedia
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        Tidak ada data stok barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- TANDA TANGAN --}}
            <div class="print-signature">
                <p>Palembang, {{ $tanggalCetak }}</p>
                <p class="signature-space">
                    ( ........................................ )
                </p>
                <p>Pemilik Usaha</p>
            </div>

        </div>

        {{-- PREVIEW --}}
        <div class="no-print report-card">
            <div class="p-6 md:p-10 flex flex-col items-center text-center">

                <div class="report-icon !w-16 !h-16">
                    <svg viewBox="0 0 24 24" style="width:28px;height:28px;">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                        <path d="M18 12h.01"></path>
                    </svg>
                </div>

                <h2 class="text-lg font-bold mt-4">
                    Laporan Siap Dicetak
                </h2>

                <p class="text-sm text-base-content/60 max-w-md mt-2">
                    Laporan telah disiapkan berdasarkan periode dan jenis laporan
                    yang dipilih.
                </p>

                {{-- TOMBOL CETAK BAGIAN BAWAH --}}
                <button
                    type="button"
                    onclick="window.print()"
                    class="report-action report-action-primary mt-4">

                    <svg viewBox="0 0 24 24">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                        <path d="M18 12h.01"></path>
                    </svg>

                    Cetak Laporan
                </button>

            </div>
        </div>

    </div>

    {{-- JAVASCRIPT FILTER PERIODE --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const periodeSelect = document.getElementById('periode');
            const filterBulan = document.getElementById('filter-bulan');
            const bulanSelect = document.getElementById('bulan');

            function aturFilterPeriode() {
                const tahunan = periodeSelect.value === 'tahunan';

                filterBulan.classList.toggle('hidden', tahunan);
                bulanSelect.disabled = tahunan;
            }

            periodeSelect.addEventListener('change', aturFilterPeriode);

            aturFilterPeriode();
        });
    </script>

</x-layout>