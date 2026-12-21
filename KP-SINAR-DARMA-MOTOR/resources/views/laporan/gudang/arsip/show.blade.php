<x-layout>
    @php
        /*
        |--------------------------------------------------------------------------
        | Persiapan Data Arsip
        |--------------------------------------------------------------------------
        */

        $data = $laporan->data_laporan ?? [];

        if (is_string($data)) {
            $data = json_decode($data, true) ?? [];
        } elseif (is_object($data)) {
            $data = (array) $data;
        }

        if (!is_array($data)) {
            $data = [];
        }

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
            'semua' => 'Ringkasan',
            'masuk' => 'Barang Masuk',
            'keluar' => 'Barang Keluar',
            'supplier' => 'Rekomendasi Supplier',
            'terlaris' => 'Barang Terlaris',
            'stok' => 'Data Barang',
        ];

        $periode = data_get($data, 'periode', 'bulanan');
        $periodeLabel = data_get($data, 'periodeLabel');

        if (!$periodeLabel) {
            $periodeLabel = $periode === 'tahunan'
                ? 'Tahun ' . $laporan->tahun
                : (($namaBulan[$laporan->bulan] ?? '-') . ' ' . $laporan->tahun);
        }

        /*
         * Arsip lama tanpa jenis_laporan tetap menampilkan
         * seluruh kategori agar arsip lama tidak rusak.
         */
        $jenisLaporanTersimpan = data_get(
            $data,
            'jenis_laporan',
            array_keys($namaKategori)
        );

        if (!is_array($jenisLaporanTersimpan)) {
            $jenisLaporanTersimpan = array_keys($namaKategori);
        }

        $jenisLaporanTersimpan = array_values(
            array_filter(
                $jenisLaporanTersimpan,
                fn ($jenis) => array_key_exists($jenis, $namaKategori)
            )
        );

        $tampilkanRingkasan = in_array('semua', $jenisLaporanTersimpan, true);
        $tampilkanMasuk = in_array('masuk', $jenisLaporanTersimpan, true);
        $tampilkanKeluar = in_array('keluar', $jenisLaporanTersimpan, true);
        $tampilkanSupplier = in_array('supplier', $jenisLaporanTersimpan, true);
        $tampilkanTerlaris = in_array('terlaris', $jenisLaporanTersimpan, true);
        $tampilkanStok = in_array('stok', $jenisLaporanTersimpan, true);

        $kategoriTersimpan = collect($jenisLaporanTersimpan)
            ->map(fn ($jenis) => $namaKategori[$jenis])
            ->implode(', ');

        $ringkasan = data_get($data, 'ringkasan', []);

        $riwayatMasuk = collect(data_get($data, 'riwayatMasuk', []));
        $riwayatKeluar = collect(data_get($data, 'riwayatKeluar', []));
        $barangTerlaris = collect(data_get($data, 'barangTerlaris', []));
        $rekomendasiSupplier = collect(data_get($data, 'rekomendasiSupplier', []));
        $stokAkhir = collect(data_get($data, 'stokAkhir', []));

        $rupiah = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
        $angka = fn ($nilai) => number_format((float) $nilai, 0, ',', '.');

        $tanggal = fn ($nilai) => $nilai
            ? \Carbon\Carbon::parse($nilai)->format('d/m/Y')
            : '-';

        $totalMasuk = $angka(data_get($ringkasan, 'total_masuk_unit', 0));
        $totalKeluar = $angka(data_get($ringkasan, 'total_keluar_unit', 0));
        $totalStok = $angka(data_get($ringkasan, 'total_stok_akhir', 0));

        $namaPengguna = $laporan->pengguna?->nama_lengkap
            ?? 'Pengguna tidak tersedia';

        /*
         * Total rincian hanya menghitung kategori
         * yang memang tersimpan di dalam arsip.
         */
        $totalRincian = 0;

        if ($tampilkanMasuk) {
            $totalRincian += $riwayatMasuk->count();
        }

        if ($tampilkanKeluar) {
            $totalRincian += $riwayatKeluar->count();
        }

        if ($tampilkanTerlaris) {
            $totalRincian += $barangTerlaris->count();
        }

        if ($tampilkanSupplier) {
            $totalRincian += $rekomendasiSupplier->count();
        }

        if ($tampilkanStok) {
            $totalRincian += $stokAkhir->count();
        }

        $iconSvg = function ($nama) {
            $icons = [
                'file' => '<path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8z"/><path d="M8 3v5h8V3M8 13h8M8 17h5"/>',
                'print' => '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/>',
                'back' => '<path d="m15 18-6-6 6-6"/><path d="M9 12h12"/>',
                'up' => '<path d="M12 5v14M5 12l7-7 7 7"/>',
                'down' => '<path d="M12 19V5M5 12l7 7 7-7"/>',
                'box' => '<path d="M3 7h18M5 7v13h14V7M9 7V4h6v3"/>',
                'chart' => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
                'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
                'list' => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
                'supplier' => '<path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/><path d="M9 9v.01M9 13v.01M9 17v.01M16 14v.01M16 18v.01"/>',
            ];

            return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' .
                ($icons[$nama] ?? $icons['file']) .
                '</svg>';
        };
    @endphp

    <style>
        .report-page {
            width: 100%;
            min-width: 0;
            color: var(--color-base-content);
        }

        .report-page svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        /* Header disamakan dengan halaman Laporan Persediaan */
        .report-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
        }

        .report-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .report-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border-radius: 12px;
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 10%, transparent);
        }

        .report-heading-icon svg {
            width: 24px;
            height: 24px;
        }

        .report-heading-text {
            min-width: 0;
        }

        .report-heading h1 {
            margin: 0;
            font-size: clamp(1.45rem, 2vw, 1.85rem);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.25;
        }

        .report-heading p {
            margin-top: 7px;
            font-size: .88rem;
            opacity: .65;
            line-height: 1.5;
        }

        .report-main-nav {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 7px;
            padding: 6px;
            margin-bottom: 23px;
            border: 1px solid color-mix(in srgb, var(--color-base-content) 12%, transparent);
            border-radius: 14px;
            background: var(--color-base-100);
        }

        .report-main-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 0;
            min-height: 46px;
            padding: 9px 12px;
            border-radius: 9px;
            font-size: .84rem;
            font-weight: 650;
            color: color-mix(in srgb, var(--color-base-content) 68%, transparent);
            text-decoration: none;
            transition: .2s ease;
        }

        .report-main-link:hover {
            background: color-mix(in srgb, var(--color-base-content) 6%, transparent);
        }

        .report-main-link.active {
            background: var(--color-primary);
            color: var(--color-primary-content);
        }

        .report-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 9px 15px;
            border-radius: 9px;
            font-size: .84rem;
            font-weight: 650;
            text-decoration: none;
            transition: .2s ease;
        }

        .report-btn svg {
            width: 17px;
            height: 17px;
        }

        .report-btn-primary {
            background: var(--color-primary);
            color: var(--color-primary-content);
        }

        .report-btn-primary:hover {
            opacity: .88;
        }

        .report-btn-outline {
            border: 1px solid color-mix(in srgb, var(--color-base-content) 20%, transparent);
            background: var(--color-base-100);
            color: var(--color-base-content);
        }

        .report-btn-outline:hover {
            background: color-mix(in srgb, var(--color-base-content) 6%, transparent);
        }

        .report-card,
        .report-surface {
            min-width: 0;
            overflow: hidden;
            border: 1px solid color-mix(in srgb, var(--color-base-content) 12%, transparent);
            border-radius: 14px;
            background: var(--color-base-100);
        }

        .report-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 17px 19px;
            border-bottom: 1px solid color-mix(in srgb, var(--color-base-content) 10%, transparent);
        }

        .report-card-header h2 {
            font-size: .96rem;
            font-weight: 750;
        }

        .report-card-header p {
            margin-top: 4px;
            font-size: .78rem;
            color: color-mix(in srgb, var(--color-base-content) 56%, transparent);
        }

        .report-section-icon,
        .report-summary-icon {
            display: flex;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: color-mix(in srgb, var(--color-primary) 10%, transparent);
            color: var(--color-primary);
        }

        .report-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
        }

        .report-summary-card {
            min-width: 0;
            padding: 16px;
            border: 1px solid color-mix(in srgb, var(--color-base-content) 12%, transparent);
            border-radius: 13px;
            background: var(--color-base-100);
        }

        .report-summary-card .summary-label {
            margin-top: 12px;
            font-size: .78rem;
            color: color-mix(in srgb, var(--color-base-content) 58%, transparent);
        }

        .report-summary-card .summary-value {
            margin-top: 3px;
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: -.035em;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .report-summary-card .summary-note {
            margin-top: 3px;
            font-size: .73rem;
            color: color-mix(in srgb, var(--color-base-content) 52%, transparent);
        }

        .report-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-shrink: 0;
            padding: 6px 10px;
            border-radius: 8px;
            background: color-mix(in srgb, var(--color-primary) 10%, transparent);
            color: var(--color-primary);
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .report-badge svg {
            width: 14px;
            height: 14px;
        }

        .report-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .81rem;
        }

        .report-table th {
            padding: 12px 15px;
            background: color-mix(in srgb, var(--color-base-content) 4%, var(--color-base-100));
            color: color-mix(in srgb, var(--color-base-content) 65%, transparent);
            font-size: .73rem;
            font-weight: 750;
            text-align: left;
            white-space: nowrap;
        }

        .report-table td {
            padding: 12px 15px;
            border-top: 1px solid color-mix(in srgb, var(--color-base-content) 9%, transparent);
            vertical-align: middle;
        }

        .report-table tbody tr:hover {
            background: color-mix(in srgb, var(--color-base-content) 3%, transparent);
        }

        .report-empty {
            padding: 35px 16px;
            text-align: center;
            color: color-mix(in srgb, var(--color-base-content) 52%, transparent);
            font-size: .84rem;
        }

        .report-mobile-item {
            min-width: 0;
            padding: 15px 17px;
            border-bottom: 1px solid color-mix(in srgb, var(--color-base-content) 9%, transparent);
        }

        .report-mobile-item:last-child {
            border-bottom: 0;
        }

        .report-muted {
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
        }

        @media (max-width: 1023px) {
            .report-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .report-header {
                align-items: flex-start;
                flex-direction: row;
                margin-bottom: 17px;
            }

            .report-heading {
                gap: 11px;
            }

            .report-heading-icon {
                width: 41px;
                height: 41px;
                border-radius: 10px;
            }

            .report-heading-icon svg {
                width: 21px;
                height: 21px;
            }

            .report-heading-text {
                min-width: 0;
            }

            .report-heading h1 {
                font-size: 1.3rem;
            }

            .report-heading p {
                font-size: .76rem;
                line-height: 1.5;
            }

            .report-main-nav {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 5px;
                padding: 5px;
                margin-bottom: 18px;
            }

            .report-main-link {
                flex-direction: column;
                justify-content: center;
                gap: 5px;
                min-height: 65px;
                padding: 8px 3px;
                text-align: center;
                font-size: .68rem;
            }

            .report-main-link svg {
                width: 18px;
                height: 18px;
            }

            .report-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                width: 100%;
            }

            .report-actions .report-btn {
                min-width: 0;
                padding: 9px 7px;
                font-size: .73rem;
            }

            .report-card-header {
                padding: 14px 13px;
                gap: 8px;
            }

            .report-card-header h2 {
                font-size: .88rem;
            }

            .report-card-header p {
                font-size: .7rem;
            }

            .report-card-header .report-badge {
                padding: 5px 7px;
                font-size: .66rem;
            }

            .report-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
            }

            .report-summary-card {
                padding: 13px;
            }

            .report-summary-card .summary-value {
                font-size: 1.25rem;
            }

            .report-summary-card .summary-label {
                font-size: .72rem;
            }

            .report-summary-card .summary-note {
                font-size: .68rem;
            }

            .report-mobile-item {
                padding: 14px 13px;
            }

            .report-bottom-action {
                width: 100%;
            }

            .report-bottom-action .report-btn {
                width: 100%;
            }
        }

        @media (max-width: 380px) {
            .report-heading {
                gap: 9px;
            }

            .report-heading-icon {
                width: 37px;
                height: 37px;
            }

            .report-heading-icon svg {
                width: 19px;
                height: 19px;
            }

            .report-heading h1 {
                font-size: 1.15rem;
            }

            .report-heading p {
                font-size: .7rem;
            }

            .report-main-link {
                font-size: .62rem;
            }

            .report-main-nav {
                gap: 3px;
                padding: 4px;
            }

            .report-summary-grid {
                gap: 7px;
            }

            .report-summary-card {
                padding: 11px;
            }

            .report-summary-card .summary-value {
                font-size: 1.12rem;
            }

            .report-card-header {
                padding: 12px 10px;
            }

            .report-card-header .report-badge {
                font-size: .61rem;
            }
        }

        @media print {
            .report-main-nav,
            .report-actions,
            .report-bottom-action {
                display: none !important;
            }

            .report-page {
                color: #111 !important;
            }

            .report-card,
            .report-surface,
            .report-summary-card {
                break-inside: avoid;
                border: 1px solid #ddd !important;
                background: white !important;
            }

            .report-table th {
                background: #eee !important;
                color: #111 !important;
            }

            .report-muted,
            .report-card-header p,
            .report-summary-card .summary-label,
            .report-summary-card .summary-note {
                color: #555 !important;
            }

            .report-table-wrapper {
                overflow: visible !important;
            }
        }
    </style>

    <div class="report-page space-y-5 pb-6">

        {{-- Header --}}
        <div class="report-header">
            <div class="report-heading">
                <div class="report-heading-icon">
                    {!! $iconSvg('chart') !!}
                </div>

                <div class="report-heading-text">
                    <h1>Detail Arsip Laporan</h1>
                    <p>Rincian laporan persediaan yang telah disimpan.</p>
                </div>
            </div>

            <div class="report-actions grid grid-cols-2 gap-2 sm:flex">
                <a href="{{ route('laporan.arsip.index') }}"
                   class="report-btn report-btn-outline">
                    {!! $iconSvg('back') !!}
                    Kembali
                </a>

                <a href="{{ route('laporan.arsip.cetak', $laporan->id_laporan) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="report-btn report-btn-primary">
                    {!! $iconSvg('print') !!}
                    Cetak Laporan
                </a>
            </div>
        </div>

        {{-- Navigasi Utama --}}
        <nav class="report-main-nav">
            <a href="{{ route('laporan.index') }}" class="report-main-link">
                {!! $iconSvg('chart') !!}
                <span>Laporan</span>
            </a>

            <a href="{{ route('laporan.arsip.index') }}"
               class="report-main-link active"
               aria-current="page">
                {!! $iconSvg('file') !!}
                <span>Arsip Laporan</span>
            </a>
        </nav>

        {{-- Informasi Laporan --}}
        <section class="report-card">
            <div class="report-card-header">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="report-section-icon">
                        {!! $iconSvg('file') !!}
                    </div>

                    <div class="min-w-0">
                        <h2>Informasi Laporan</h2>
                        <p>Identitas dan informasi penyimpanan arsip laporan.</p>
                    </div>
                </div>

                <span class="report-badge">Arsip Tersimpan</span>
            </div>

            <div class="grid grid-cols-1 gap-x-6 gap-y-5 p-4 sm:grid-cols-2 sm:p-5 lg:grid-cols-3">
                <div class="min-w-0">
                    <p class="text-xs report-muted">Nama Laporan</p>
                    <p class="mt-1 break-words text-sm font-semibold">
                        {{ $laporan->nama_laporan ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs report-muted">Periode Laporan</p>
                    <p class="mt-1 text-sm font-semibold">{{ $periodeLabel }}</p>
                </div>

                <div>
                    <p class="text-xs report-muted">Jenis Periode</p>
                    <p class="mt-1 text-sm font-semibold">
                        {{ $periode === 'tahunan' ? 'Tahunan' : 'Bulanan' }}
                    </p>
                </div>

                <div class="min-w-0">
                    <p class="text-xs report-muted">Kategori Laporan</p>
                    <p class="mt-1 break-words text-sm font-semibold">
                        {{ $kategoriTersimpan ?: '-' }}
                    </p>
                </div>

                <div class="min-w-0">
                    <p class="text-xs report-muted">Dibuat Oleh</p>
                    <p class="mt-1 break-words text-sm font-semibold">
                        {{ $namaPengguna }}
                    </p>
                </div>

                <div>
                    <p class="text-xs report-muted">Tanggal Disimpan</p>
                    <p class="mt-1 text-sm font-semibold">
                        {{ $laporan->created_at?->format('d/m/Y H:i') ?? '-' }}
                    </p>
                </div>

                <div class="min-w-0">
                    <p class="text-xs report-muted">ID Arsip</p>
                    <p class="mt-1 break-all text-sm font-semibold">
                        {{ $laporan->id_laporan }}
                    </p>
                </div>
            </div>
        </section>

        {{-- Ringkasan --}}
        @if ($tampilkanRingkasan)
            <section>
                <div class="mb-3">
                    <h2 class="text-base font-bold">Ringkasan Laporan</h2>
                    <p class="mt-1 text-xs report-muted">
                        Rekapitulasi aktivitas persediaan pada {{ strtolower($periodeLabel) }}.
                    </p>
                </div>

                <div class="report-summary-grid">
                    <div class="report-summary-card">
                        <div class="report-summary-icon" style="color: #16a34a; background: #16a34a18;">
                            {!! $iconSvg('up') !!}
                        </div>

                        <p class="summary-label">Barang Masuk</p>
                        <p class="summary-value">{{ $totalMasuk }}</p>
                        <p class="summary-note">Unit</p>

                        <p class="mt-3 break-words text-xs font-semibold">
                            {{ $rupiah(data_get($ringkasan, 'total_masuk_nilai', 0)) }}
                        </p>
                    </div>

                    <div class="report-summary-card">
                        <div class="report-summary-icon" style="color: #d97706; background: #d9770618;">
                            {!! $iconSvg('down') !!}
                        </div>

                        <p class="summary-label">Barang Keluar</p>
                        <p class="summary-value">{{ $totalKeluar }}</p>
                        <p class="summary-note">Unit</p>
                    </div>

                    <div class="report-summary-card">
                        <div class="report-summary-icon" style="color: #0284c7; background: #0284c718;">
                            {!! $iconSvg('box') !!}
                        </div>

                        <p class="summary-label">Stok Akhir</p>
                        <p class="summary-value">{{ $totalStok }}</p>
                        <p class="summary-note">Unit</p>
                    </div>

                    <div class="report-summary-card">
                        <div class="report-summary-icon">
                            {!! $iconSvg('list') !!}
                        </div>

                        <p class="summary-label">Total Rincian Data</p>
                        <p class="summary-value">{{ $angka($totalRincian) }}</p>
                        <p class="summary-note">Data dari bagian laporan yang tersimpan</p>
                    </div>
                </div>
            </section>
        @endif

        {{-- Riwayat Barang Masuk --}}
        @if ($tampilkanMasuk)
            <section class="report-card">
                <div class="report-card-header">
                    <div class="min-w-0">
                        <h2>Riwayat Barang Masuk</h2>
                        <p>{{ $riwayatMasuk->count() }} rincian transaksi barang masuk.</p>
                    </div>

                    <span class="report-badge">{{ $riwayatMasuk->count() }} Data</span>
                </div>

                @if ($riwayatMasuk->isEmpty())
                    <div class="report-empty">Tidak ada data barang masuk.</div>
                @else
                    <div class="report-table-wrapper hidden md:block">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal</th>
                                    <th>Barang</th>
                                    <th>Supplier</th>
                                    <th>Jumlah</th>
                                    <th>Harga Satuan</th>
                                    <th>Total Harga</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($riwayatMasuk as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="whitespace-nowrap">{{ $tanggal(data_get($item, 'tanggal')) }}</td>
                                        <td class="font-medium">{{ data_get($item, 'barang.nama_barang', '-') }}</td>
                                        <td>{{ data_get($item, 'supplier.nama_supplier', '-') }}</td>
                                        <td class="whitespace-nowrap">{{ $angka(data_get($item, 'jumlah', 0)) }} Unit</td>
                                        <td class="whitespace-nowrap">{{ $rupiah(data_get($item, 'harga_satuan', 0)) }}</td>
                                        <td class="whitespace-nowrap font-semibold">{{ $rupiah(data_get($item, 'total_harga', 0)) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden">
                        @foreach ($riwayatMasuk as $item)
                            <div class="report-mobile-item space-y-3">
                                <div class="flex min-w-0 items-start justify-between gap-3">
                                    <p class="min-w-0 break-words text-sm font-semibold">
                                        {{ data_get($item, 'barang.nama_barang', '-') }}
                                    </p>

                                    <span class="shrink-0 text-xs report-muted">
                                        {{ $tanggal(data_get($item, 'tanggal')) }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-3 text-sm">
                                    <div class="min-w-0">
                                        <p class="text-xs report-muted">Supplier</p>
                                        <p class="mt-1 break-words">{{ data_get($item, 'supplier.nama_supplier', '-') }}</p>
                                    </div>

                                    <div>
                                        <p class="text-xs report-muted">Jumlah</p>
                                        <p class="mt-1">{{ $angka(data_get($item, 'jumlah', 0)) }} Unit</p>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs report-muted">Harga Satuan</p>
                                        <p class="mt-1 break-words">{{ $rupiah(data_get($item, 'harga_satuan', 0)) }}</p>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs report-muted">Total Harga</p>
                                        <p class="mt-1 break-words font-semibold">{{ $rupiah(data_get($item, 'total_harga', 0)) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- Riwayat Barang Keluar --}}
        @if ($tampilkanKeluar)
            <section class="report-card">
                <div class="report-card-header">
                    <div class="min-w-0">
                        <h2>Riwayat Barang Keluar</h2>
                        <p>{{ $riwayatKeluar->count() }} rincian transaksi barang keluar.</p>
                    </div>

                    <span class="report-badge">{{ $riwayatKeluar->count() }} Data</span>
                </div>

                @if ($riwayatKeluar->isEmpty())
                    <div class="report-empty">Tidak ada data barang keluar.</div>
                @else
                    <div class="report-table-wrapper hidden md:block">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($riwayatKeluar as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="whitespace-nowrap">{{ $tanggal(data_get($item, 'tanggal')) }}</td>
                                        <td class="font-medium">{{ data_get($item, 'barang.nama_barang', '-') }}</td>
                                        <td class="whitespace-nowrap">{{ $angka(data_get($item, 'jumlah', 0)) }} Unit</td>
                                        <td>{{ data_get($item, 'keterangan', '-') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden">
                        @foreach ($riwayatKeluar as $item)
                            <div class="report-mobile-item space-y-3">
                                <div class="flex min-w-0 items-start justify-between gap-3">
                                    <p class="min-w-0 break-words text-sm font-semibold">
                                        {{ data_get($item, 'barang.nama_barang', '-') }}
                                    </p>

                                    <span class="shrink-0 text-xs report-muted">
                                        {{ $tanggal(data_get($item, 'tanggal')) }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-3 text-sm">
                                    <div>
                                        <p class="text-xs report-muted">Jumlah</p>
                                        <p class="mt-1">{{ $angka(data_get($item, 'jumlah', 0)) }} Unit</p>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs report-muted">Keterangan</p>
                                        <p class="mt-1 break-words">{{ data_get($item, 'keterangan', '-') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- Barang Terlaris --}}
        @if ($tampilkanTerlaris)
            <section class="report-card">
                <div class="report-card-header">
                    <div class="min-w-0">
                        <h2>Peringkat Barang Terlaris</h2>
                        <p>{{ $barangTerlaris->count() }} data barang berdasarkan jumlah keluar.</p>
                    </div>

                    <span class="report-badge">{{ $barangTerlaris->count() }} Data</span>
                </div>

                @if ($barangTerlaris->isEmpty())
                    <div class="report-empty">Tidak ada data barang terlaris.</div>
                @else
                    <div class="report-table-wrapper hidden md:block">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>Peringkat</th>
                                    <th>Nama Barang</th>
                                    <th>Total Keluar</th>
                                    <th>Jumlah Transaksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($barangTerlaris as $item)
                                    <tr>
                                        <td>
                                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-primary/10 text-xs font-bold text-primary">
                                                {{ $loop->iteration }}
                                            </span>
                                        </td>

                                        <td class="font-medium">
                                            {{ data_get($item, 'barang.nama_barang', '-') }}
                                        </td>

                                        <td>{{ $angka(data_get($item, 'total_keluar', 0)) }} Unit</td>

                                        <td>{{ $angka(data_get($item, 'jumlah_transaksi', 0)) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden">
                        @foreach ($barangTerlaris as $item)
                            <div class="report-mobile-item flex min-w-0 items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-sm font-bold text-primary">
                                    {{ $loop->iteration }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="break-words text-sm font-semibold">
                                        {{ data_get($item, 'barang.nama_barang', '-') }}
                                    </p>

                                    <p class="mt-1 text-xs report-muted">
                                        {{ $angka(data_get($item, 'jumlah_transaksi', 0)) }} transaksi
                                    </p>
                                </div>

                                <p class="shrink-0 text-right text-sm font-semibold">
                                    {{ $angka(data_get($item, 'total_keluar', 0)) }} Unit
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- Rekomendasi Supplier --}}
        @if ($tampilkanSupplier)
            <section class="report-card">
                <div class="report-card-header">
                    <div class="min-w-0">
                        <h2>Rekomendasi Supplier</h2>
                        <p>{{ $rekomendasiSupplier->count() }} rekomendasi berdasarkan data pembelian.</p>
                    </div>

                    <span class="report-badge">{{ $rekomendasiSupplier->count() }} Data</span>
                </div>

                @if ($rekomendasiSupplier->isEmpty())
                    <div class="report-empty">Tidak ada data rekomendasi supplier.</div>
                @else
                    <div class="report-table-wrapper hidden md:block">
                        <table class="report-table">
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
                                @foreach ($rekomendasiSupplier as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td class="font-medium">
                                            {{ data_get($item, 'barang.nama_barang', '-') }}
                                        </td>

                                        <td>{{ data_get($item, 'supplier.nama_supplier', '-') }}</td>

                                        <td class="whitespace-nowrap font-semibold">
                                            {{ $rupiah(data_get($item, 'harga_terendah', 0)) }}
                                        </td>

                                        <td class="whitespace-nowrap">
                                            {{ $rupiah(data_get($item, 'rata_rata_harga', 0)) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden">
                        @foreach ($rekomendasiSupplier as $item)
                            <div class="report-mobile-item space-y-3">
                                <div class="min-w-0">
                                    <p class="break-words text-sm font-semibold">
                                        {{ data_get($item, 'barang.nama_barang', '-') }}
                                    </p>

                                    <p class="mt-1 break-words text-xs report-muted">
                                        {{ data_get($item, 'supplier.nama_supplier', '-') }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs report-muted">Harga Terendah</p>
                                        <p class="mt-1 break-words text-sm font-semibold">
                                            {{ $rupiah(data_get($item, 'harga_terendah', 0)) }}
                                        </p>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs report-muted">Rata-rata Harga</p>
                                        <p class="mt-1 break-words text-sm font-semibold">
                                            {{ $rupiah(data_get($item, 'rata_rata_harga', 0)) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- Stok Akhir --}}
        @if ($tampilkanStok)
            <section class="report-card">
                <div class="report-card-header">
                    <div class="min-w-0">
                        <h2>Stok Akhir Barang</h2>
                        <p>{{ $stokAkhir->count() }} jenis barang pada saat laporan dibuat.</p>
                    </div>

                    <span class="report-badge">{{ $stokAkhir->count() }} Data</span>
                </div>

                @if ($stokAkhir->isEmpty())
                    <div class="report-empty">Tidak ada data stok akhir.</div>
                @else
                    <div class="report-table-wrapper hidden md:block">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>ID Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Stok Akhir</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($stokAkhir as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ data_get($item, 'id_barang', '-') }}</td>
                                        <td class="font-medium">{{ data_get($item, 'nama_barang', '-') }}</td>
                                        <td class="font-semibold">
                                            {{ $angka(data_get($item, 'stok', 0)) }} Unit
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden">
                        @foreach ($stokAkhir as $item)
                            <div class="report-mobile-item flex min-w-0 items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="break-words text-sm font-semibold">
                                        {{ data_get($item, 'nama_barang', '-') }}
                                    </p>

                                    <p class="mt-1 break-all text-xs report-muted">
                                        ID: {{ data_get($item, 'id_barang', '-') }}
                                    </p>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="text-sm font-bold">
                                        {{ $angka(data_get($item, 'stok', 0)) }}
                                    </p>

                                    <p class="text-xs report-muted">Unit</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- Jika tidak ada kategori yang dapat ditampilkan --}}
        @if (empty($jenisLaporanTersimpan))
            <section class="report-card">
                <div class="report-empty">
                    Tidak ada kategori laporan yang tersimpan pada arsip ini.
                </div>
            </section>
        @endif

        {{-- Tombol Kembali --}}
        <div class="report-bottom-action flex justify-end">
            <a href="{{ route('laporan.arsip.index') }}"
               class="report-btn report-btn-outline w-full sm:w-auto">
                {!! $iconSvg('back') !!}
                Kembali ke Arsip Laporan
            </a>
        </div>

    </div>
</x-layout>