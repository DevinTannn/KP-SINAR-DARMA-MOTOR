<x-layout>
    @php
        /*
        |--------------------------------------------------------------------------
        | Persiapan Data Arsip
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | Validasi Hak Akses
        |--------------------------------------------------------------------------
        */

        $penggunaAktif = auth()->user();

        $roleGudang = $penggunaAktif?->role === 'Gudang';
        $rolePemilik = $penggunaAktif?->role === 'Pemilik';

        if (!$roleGudang && !$rolePemilik) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $arsipMode = $arsipMode ?? false;
        $arsip = $arsip ?? null;

        if (!$arsipMode || !$arsip) {
            abort(404, 'Halaman cetak hanya tersedia untuk arsip laporan.');
        }

        /*
        |--------------------------------------------------------------------------
        | Mengambil Snapshot Arsip
        |--------------------------------------------------------------------------
        */

        $dataArsip = $arsip->data_laporan ?? [];

        if (is_string($dataArsip)) {
            $dataArsip = json_decode($dataArsip, true) ?? [];
        }

        if ($dataArsip instanceof \Illuminate\Support\Collection) {
            $dataArsip = $dataArsip->toArray();
        }

        if (is_object($dataArsip)) {
            $dataArsip = (array) $dataArsip;
        }

        if (!is_array($dataArsip)) {
            $dataArsip = [];
        }

        /*
         * Nama pembuat mengutamakan data snapshot.
         * Relasi pengguna digunakan sebagai fallback untuk arsip lama.
         */

        $namaPembuat = data_get(
            $dataArsip,
            'nama_pembuat',
            $arsip->pengguna?->nama_lengkap ?? 'Pengguna tidak tersedia'
        );

        /*
        |--------------------------------------------------------------------------
        | Kategori Laporan
        |--------------------------------------------------------------------------
        */

        $jenisLaporanTersimpan = data_get(
            $dataArsip,
            'jenis_laporan',
            []
        );

        if (!is_array($jenisLaporanTersimpan)) {
            $jenisLaporanTersimpan = [];
        }

        $jenisLaporanTersimpan = array_values(array_unique(
            array_filter(
                $jenisLaporanTersimpan,
                fn ($jenis) => is_string($jenis)
                    && array_key_exists($jenis, $namaKategori)
            )
        ));

        $tampilkanRingkasan = in_array(
            'semua',
            $jenisLaporanTersimpan,
            true
        );

        $tampilkanMasuk = in_array(
            'masuk',
            $jenisLaporanTersimpan,
            true
        );

        $tampilkanKeluar = in_array(
            'keluar',
            $jenisLaporanTersimpan,
            true
        );

        $tampilkanSupplier = in_array(
            'supplier',
            $jenisLaporanTersimpan,
            true
        );

        $tampilkanTerlaris = in_array(
            'terlaris',
            $jenisLaporanTersimpan,
            true
        );

        $tampilkanStok = in_array(
            'stok',
            $jenisLaporanTersimpan,
            true
        );

        $daftarKategoriCetak = collect($jenisLaporanTersimpan)
            ->map(fn ($jenis) => $namaKategori[$jenis])
            ->implode(', ');

        /*
        |--------------------------------------------------------------------------
        | Data Laporan dari Snapshot
        |--------------------------------------------------------------------------
        */

        $riwayatMasuk = collect(
            data_get($dataArsip, 'riwayatMasuk', [])
        );

        $riwayatKeluar = collect(
            data_get($dataArsip, 'riwayatKeluar', [])
        );

        $barangTerlaris = collect(
            data_get($dataArsip, 'barangTerlaris', [])
        );

        $rekomendasiSupplier = collect(
            data_get($dataArsip, 'rekomendasiSupplier', [])
        );

        $stokAkhir = collect(
            data_get($dataArsip, 'stokAkhir', [])
        );

        $ringkasan = data_get(
            $dataArsip,
            'ringkasan',
            []
        );

        if (is_object($ringkasan)) {
            $ringkasan = (array) $ringkasan;
        }

        if (!is_array($ringkasan)) {
            $ringkasan = [];
        }

        /*
        |--------------------------------------------------------------------------
        | Informasi Periode
        |--------------------------------------------------------------------------
        */

        $periodeAktif = data_get(
            $dataArsip,
            'periode',
            'bulanan'
        );

        if (!in_array($periodeAktif, ['bulanan', 'tahunan'], true)) {
            $periodeAktif = 'bulanan';
        }

        $bulan = (int) (
            data_get($dataArsip, 'bulan')
            ?? $arsip->bulan
            ?? now()->month
        );

        $tahun = (int) (
            data_get($dataArsip, 'tahun')
            ?? $arsip->tahun
            ?? now()->year
        );

        if (!array_key_exists($bulan, $namaBulan)) {
            $bulan = now()->month;
        }

        $periodeLaporan = data_get(
            $dataArsip,
            'periodeLabel'
        );

        if (!$periodeLaporan) {
            $periodeLaporan = $periodeAktif === 'tahunan'
                ? 'Tahun ' . $tahun
                : $namaBulan[$bulan] . ' ' . $tahun;
        }

        $dari = data_get($dataArsip, 'dari');
        $sampai = data_get($dataArsip, 'sampai');

        $tanggalPeriode = null;

        if ($dari && $sampai) {
            try {
                $tanggalPeriode =
                    \Carbon\Carbon::parse($dari)->format('d/m/Y')
                    . ' - ' .
                    \Carbon\Carbon::parse($sampai)->format('d/m/Y');
            } catch (\Throwable $e) {
                $tanggalPeriode = null;
            }
        }

        /*
         * Menggunakan tanggal cetak dari controller.
         * now() menjadi fallback jika variabel tidak tersedia.
         */

        $tanggalCetak = $tanggalCetak ?? now();

        /*
        |--------------------------------------------------------------------------
        | Format Data
        |--------------------------------------------------------------------------
        */

        $formatRupiah = function ($nilai) {
            return 'Rp ' . number_format(
                (float) $nilai,
                0,
                ',',
                '.'
            );
        };

        $formatAngka = function ($nilai) {
            return number_format(
                (float) $nilai,
                0,
                ',',
                '.'
            );
        };

        $formatTanggal = function ($tanggal) {
            if (!$tanggal) {
                return '-';
            }

            try {
                return \Carbon\Carbon::parse($tanggal)
                    ->format('d/m/Y');
            } catch (\Throwable $e) {
                return '-';
            }
        };

        /*
        |--------------------------------------------------------------------------
        | Navigasi Berdasarkan Role
        |--------------------------------------------------------------------------
        */

        $urlArsip = route('laporan.arsip.index');

        /*
        |--------------------------------------------------------------------------
        | Helper Ikon SVG
        |--------------------------------------------------------------------------
        */

        $iconSvg = function ($name) {
            $icons = [
                'chart' => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',

                'archive' => '<path d="M3 4h18v4H3z"/><path d="M5 8v12h14V8"/><path d="M10 12h4"/>',

                'file' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h8"/>',

                'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',

                'print' => '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',

                'back' => '<path d="m15 18-6-6 6-6"/><path d="M9 12h12"/>',

                'list' => '<path d="M8 6h13M8 12h13M8 18h13"/><path d="M3 6h.01M3 12h.01M3 18h.01"/>',

                'check' => '<path d="m5 12 4 4L19 6"/>',
            ];

            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                . ($icons[$name] ?? '')
                . '</svg>';
        };
    @endphp

    <style>
        .report-page,
        .report-page * {
            box-sizing: border-box;
        }

        .report-page {
            width: 100%;
            min-width: 0;
            color: var(--color-base-content);
        }

        .report-muted {
            opacity: .65;
        }

        /* HEADER */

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
            font-size: clamp(1.35rem, 2vw, 1.85rem);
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

        .report-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        /* NAVIGASI */

        .report-main-nav {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            padding: 7px;
            margin-bottom: 23px;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 15px;
        }

        .report-main-nav.single-nav {
            grid-template-columns: minmax(0, 1fr);
        }

        .report-main-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 48px;
            padding: 11px 15px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: transparent;
            color: var(--color-base-content);
            text-decoration: none;
            font-size: .87rem;
            font-weight: 700;
            transition: .2s ease;
        }

        .report-main-link:hover {
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 8%, transparent);
        }

        .report-main-link.active {
            color: var(--color-primary-content);
            background: var(--color-primary);
        }

        .report-main-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* TOMBOL */

        .report-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 15px;
            border: 1px solid color-mix(in srgb, currentColor 16%, transparent);
            border-radius: 9px;
            background: var(--color-base-100);
            color: var(--color-base-content);
            font-size: .83rem;
            font-weight: 650;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s ease;
        }

        .report-btn:hover {
            color: var(--color-primary);
            border-color: var(--color-primary);
            transform: translateY(-1px);
        }

        .report-btn-primary {
            color: var(--color-primary-content);
            background: var(--color-primary);
            border-color: var(--color-primary);
        }

        .report-btn-primary:hover {
            color: var(--color-primary-content);
            background: color-mix(in srgb, var(--color-primary) 88%, black);
            border-color: var(--color-primary);
        }

        .report-btn svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .report-btn:focus-visible,
        .report-main-link:focus-visible {
            outline: 3px solid color-mix(in srgb, var(--color-primary) 35%, transparent);
            outline-offset: 2px;
        }

        /* CARD */

        .report-card {
            min-width: 0;
            overflow: hidden;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 15px;
        }

        .report-section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 11px;
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 12%, transparent);
        }

        .report-section-icon svg {
            width: 19px;
            height: 19px;
        }

        /* INFORMASI ARSIP */

        .report-archive-info {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .report-archive-info-content {
            min-width: 0;
            flex: 1;
        }

        .report-archive-info h2 {
            margin-top: 3px;
            font-size: .95rem;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .report-archive-info p {
            margin-top: 5px;
            font-size: .78rem;
            opacity: .65;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .report-info-row {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .report-info-row svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        /* KATEGORI */

        .report-category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 12px;
        }

        .report-category-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 7px;
            background: color-mix(in srgb, var(--color-primary) 9%, transparent);
            color: var(--color-primary);
            font-size: .76rem;
            font-weight: 650;
        }

        .report-category-item svg {
            width: 14px;
            height: 14px;
        }

        /* PERIODE */

        .report-period {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .report-period-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .report-period h2 {
            margin: 0;
            font-size: 1.02rem;
            font-weight: 750;
        }

        .report-period p {
            margin-top: 4px;
            font-size: .8rem;
            opacity: .6;
        }

        .report-period-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            background: color-mix(in srgb, var(--color-primary) 9%, transparent);
            color: var(--color-primary);
            font-size: .8rem;
            font-weight: 700;
        }

        .report-period-label svg {
            width: 16px;
            height: 16px;
        }

        /* PANEL CETAK */

        .report-ready {
            padding: 35px 20px;
            text-align: center;
        }

        .report-ready-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto;
            border-radius: 16px;
            background: color-mix(in srgb, var(--color-primary) 12%, transparent);
            color: var(--color-primary);
        }

        .report-ready-icon svg {
            width: 28px;
            height: 28px;
        }

        .report-ready h2 {
            margin-top: 15px;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .report-ready p {
            max-width: 480px;
            margin: 8px auto 0;
            font-size: .83rem;
            line-height: 1.6;
            opacity: .65;
        }

        .laporan-print {
            display: none;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .report-header {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 17px;
            }

            .report-heading {
                width: 100%;
                gap: 11px;
            }

            .report-actions {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .report-actions .report-btn {
                width: 100%;
                min-width: 0;
            }

            .report-main-nav {
                gap: 6px;
                padding: 6px;
                margin-bottom: 17px;
            }

            .report-main-link {
                min-height: 46px;
                padding: 9px 7px;
                font-size: .78rem;
            }

            .report-archive-info {
                padding: 14px;
            }

            .report-period {
                align-items: flex-start;
                flex-direction: column;
            }

            .report-period-label {
                max-width: 100%;
                overflow-wrap: anywhere;
            }

            .report-ready {
                padding: 28px 16px;
            }
        }

        @media (max-width: 480px) {
            .report-heading-icon {
                width: 41px;
                height: 41px;
                border-radius: 10px;
            }

            .report-heading-icon svg {
                width: 21px;
                height: 21px;
            }

            .report-heading h1 {
                font-size: 1.25rem;
            }

            .report-heading p {
                font-size: .76rem;
            }

            .report-actions .report-btn {
                min-height: 42px;
                padding: 8px 5px;
                gap: 5px;
                font-size: .73rem;
            }

            .report-actions .report-btn svg {
                width: 15px;
                height: 15px;
            }

            .report-archive-info {
                gap: 10px;
                padding: 13px;
            }

            .report-section-icon {
                width: 34px;
                height: 34px;
            }

            .report-archive-info h2 {
                font-size: .88rem;
            }

            .report-archive-info p {
                font-size: .74rem;
            }

            .report-category-item {
                font-size: .7rem;
                padding: 6px 8px;
            }

            .report-period-heading {
                align-items: flex-start;
            }

            .report-period h2 {
                font-size: .95rem;
            }

            .report-period p {
                font-size: .74rem;
            }

            .report-ready p {
                font-size: .78rem;
            }
        }

        @media (max-width: 360px) {
            .report-heading h1 {
                font-size: 1.15rem;
            }

            .report-heading p {
                font-size: .7rem;
            }

            .report-actions .report-btn {
                font-size: .68rem;
            }

            .report-archive-info {
                padding: 11px;
            }
        }

        /* CETAK */

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm 12mm;
            }

            html,
            body {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #000 !important;
            }

            body * {
                visibility: hidden !important;
            }

            .laporan-print,
            .laporan-print * {
                visibility: visible !important;
            }

            .no-print,
            nav,
            aside,
            body > header {
                display: none !important;
            }

            .laporan-print {
                display: block !important;
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #000 !important;
                font-family: Arial, sans-serif !important;
            }

            .print-header {
                text-align: center;
                margin-bottom: 16px;
                padding-bottom: 10px;
                border-bottom: 2px solid #222;
            }

            .print-header h1 {
                margin: 0 0 4px;
                font-size: 17px;
                font-weight: 800;
            }

            .print-header p {
                margin: 2px 0;
                font-size: 9px;
            }

            .print-info {
                margin-top: 9px;
                text-align: left;
                font-size: 9px;
                line-height: 1.6;
            }

            .print-section {
                margin-bottom: 20px;
                break-inside: auto;
                page-break-inside: auto;
            }

            .print-section h2 {
                margin: 0 0 7px;
                font-size: 12px;
                font-weight: bold;
                break-after: avoid;
                page-break-after: avoid;
            }

            .print-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9px;
            }

            .print-table th,
            .print-table td {
                padding: 5px 6px;
                border: 1px solid #777;
                text-align: left;
                color: #000 !important;
            }

            .print-table th {
                background: #eee !important;
                font-weight: bold;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-table thead {
                display: table-header-group;
            }

            .print-table tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .print-signature {
                margin-top: 30px;
                text-align: right;
                font-size: 10px;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .signature-space {
                margin-top: 48px;
            }
        }
    </style>

    <div class="report-page">

        {{-- HEADER --}}

        <div class="report-header no-print">
            <div class="report-heading">
                <div class="report-heading-icon">
                    {!! $iconSvg('file') !!}
                </div>

                <div class="report-heading-text">
                    <h1>Cetak Arsip Laporan</h1>
                    <p>Cetak kembali laporan berdasarkan data yang telah tersimpan.</p>
                </div>
            </div>

            <div class="report-actions">
                <a href="{{ route('laporan.arsip.show', $arsip->id_laporan) }}"
                   class="report-btn">
                    {!! $iconSvg('back') !!}
                    Kembali
                </a>

                <button type="button"
                        onclick="window.print()"
                        class="report-btn report-btn-primary">
                    {!! $iconSvg('print') !!}
                    Cetak Laporan
                </button>
            </div>
        </div>

        {{-- INFORMASI ARSIP --}}

        <section class="report-card report-archive-info no-print">
            <div class="report-section-icon">
                {!! $iconSvg('file') !!}
            </div>

            <div class="report-archive-info-content">
                <p class="report-muted text-xs">Arsip laporan tersimpan</p>

                <h2>{{ $arsip->nama_laporan }}</h2>

                <p class="report-info-row">
                    {!! $iconSvg('calendar') !!}
                    <span>Periode: {{ $periodeLaporan }}</span>
                </p>

                <p>Dibuat oleh: {{ $namaPembuat }}</p>

                <p>
                    Disimpan:
                    {{ $arsip->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                </p>

                <div class="report-category-list">
                    @forelse($jenisLaporanTersimpan as $jenisTersimpan)
                        <span class="report-category-item">
                            {!! $iconSvg('check') !!}
                            {{ $namaKategori[$jenisTersimpan] }}
                        </span>
                    @empty
                        <span class="report-category-item">
                            Tidak ada kategori laporan
                        </span>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- PRATINJAU --}}

        <div class="report-period no-print">
            <div class="report-period-heading">
                <div class="report-section-icon">
                    {!! $iconSvg('list') !!}
                </div>

                <div>
                    <h2>Pratinjau Laporan</h2>
                    <p>Data mengikuti kategori yang tersimpan dalam arsip.</p>
                </div>
            </div>

            <div class="report-period-label">
                {!! $iconSvg('calendar') !!}
                {{ $periodeLaporan }}
            </div>
        </div>

        {{-- AREA CETAK --}}

        <div class="laporan-print">

            {{-- KOP LAPORAN --}}

            <div class="print-header">
                <h1>SINAR DARMA MOTOR KM 5</h1>
                <p>Laporan Pencatatan Barang Masuk dan Keluar</p>
                <p>{{ $arsip->nama_laporan }}</p>

                <div class="print-info">
                    <p>
                        <strong>Periode:</strong> {{ $periodeLaporan }}
                        &nbsp;&nbsp;
                        <strong>Kategori:</strong> {{ $daftarKategoriCetak }}
                        &nbsp;&nbsp;
                        <strong>Tanggal Cetak:</strong>
                        {{ $tanggalCetak->translatedFormat('d F Y') }}
                    </p>

                    @if($tanggalPeriode)
                        <p>
                            <strong>Rentang Tanggal:</strong>
                            {{ $tanggalPeriode }}
                        </p>
                    @endif

                    <p>
                        <strong>Nomor Arsip:</strong> {{ $arsip->id_laporan }}
                        &nbsp;&nbsp;
                        <strong>Dibuat Oleh:</strong> {{ $namaPembuat }}
                    </p>
                </div>
            </div>

            {{-- BARANG MASUK --}}

            @if($tampilkanMasuk)
                <div class="print-section">
                    <h2>RIWAYAT BARANG MASUK</h2>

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
                            @forelse($riwayatMasuk as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ data_get($detail, 'id_barang_masuk', '-') }}
                                    </td>

                                    <td>
                                        {{ $formatTanggal(data_get($detail, 'tanggal')) }}
                                    </td>

                                    <td>
                                        {{ data_get($detail, 'barang.nama_barang', '-') }}
                                    </td>

                                    <td>
                                        {{ data_get($detail, 'supplier.nama_supplier', '-') }}
                                    </td>

                                    <td>
                                        {{ $formatAngka(data_get($detail, 'jumlah', 0)) }}
                                        Unit
                                    </td>

                                    <td>
                                        {{ $formatRupiah(data_get($detail, 'harga_satuan', 0)) }}
                                    </td>

                                    <td>
                                        {{ $formatRupiah(
                                            data_get(
                                                $detail,
                                                'total_harga',
                                                (float) data_get($detail, 'jumlah', 0)
                                                * (float) data_get($detail, 'harga_satuan', 0)
                                            )
                                        ) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align:center">
                                        Tidak ada data barang masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- BARANG KELUAR --}}

            @if($tampilkanKeluar)
                <div class="print-section">
                    <h2>RIWAYAT BARANG KELUAR</h2>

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
                            @forelse($riwayatKeluar as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ data_get($detail, 'id_barang_keluar', '-') }}
                                    </td>

                                    <td>
                                        {{ $formatTanggal(data_get($detail, 'tanggal')) }}
                                    </td>

                                    <td>
                                        {{ data_get($detail, 'barang.nama_barang', '-') }}
                                    </td>

                                    <td>
                                        {{ $formatAngka(data_get($detail, 'jumlah', 0)) }}
                                        Unit
                                    </td>

                                    <td>
                                        {{ data_get($detail, 'keterangan', '-') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center">
                                        Tidak ada data barang keluar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- BARANG TERLARIS --}}

            @if($tampilkanTerlaris)
                <div class="print-section">
                    <h2>BARANG TERLARIS</h2>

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
                            @forelse($barangTerlaris as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ data_get($item, 'barang.nama_barang', '-') }}
                                    </td>

                                    <td>
                                        {{ $formatAngka(data_get($item, 'total_keluar', 0)) }}
                                        Unit
                                    </td>

                                    <td>
                                        {{ $formatAngka(data_get($item, 'jumlah_transaksi', 0)) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center">
                                        Tidak ada data barang terlaris.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- REKOMENDASI SUPPLIER --}}

            @if($tampilkanSupplier)
                <div class="print-section">
                    <h2>REKOMENDASI SUPPLIER</h2>

                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Barang</th>
                                <th>Supplier</th>
                                <th>Harga Terendah</th>
                                <th>Tanggal Harga Tercatat</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($rekomendasiSupplier as $item)
                                @php
                                    /*
                                     * Snapshot baru menggunakan atribut:
                                     * harga dan tanggal_update.
                                     *
                                     * harga_terendah tetap didukung
                                     * sebagai fallback untuk snapshot lama.
                                     */

                                    $hargaSupplier = data_get(
                                        $item,
                                        'harga',
                                        data_get($item, 'harga_terendah', 0)
                                    );

                                    $tanggalHarga = data_get(
                                        $item,
                                        'tanggal_update'
                                    );
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ data_get($item, 'barang.nama_barang', '-') }}
                                    </td>

                                    <td>
                                        {{ data_get($item, 'supplier.nama_supplier', '-') }}
                                    </td>

                                    <td>
                                        {{ $formatRupiah($hargaSupplier) }}
                                    </td>

                                    <td>
                                        {{ $formatTanggal($tanggalHarga) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center">
                                        Tidak ada data rekomendasi supplier.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <p style="font-size:9px; margin-top:6px;">
                        Keterangan: Rekomendasi supplier berdasarkan harga
                        terendah yang tercatat dalam sistem pada saat laporan
                        disimpan. Harga yang ditampilkan merupakan data harga
                        tercatat dan bukan konfirmasi penawaran harga terbaru
                        dari supplier. Apabila terdapat harga terendah yang
                        sama, seluruh supplier terkait ditampilkan.
                    </p>
                </div>
            @endif

            {{-- DATA STOK --}}

            @if($tampilkanStok)
                <div class="print-section">
                    <h2>DATA STOK AKHIR BARANG</h2>

                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok Akhir</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($stokAkhir as $barang)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ data_get($barang, 'id_barang', '-') }}
                                    </td>

                                    <td>
                                        {{ data_get($barang, 'nama_barang', '-') }}
                                    </td>

                                    <td>
                                        {{ data_get($barang, 'kategori', '-') }}
                                    </td>

                                    <td>
                                        {{ $formatAngka(data_get($barang, 'stok', 0)) }}
                                        Unit
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center">
                                        Tidak ada data stok akhir.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- RINGKASAN --}}

            @if($tampilkanRingkasan)
                <div class="print-section">
                    <h2>RINGKASAN INVENTORI</h2>

                    <table class="print-table">
                        <tbody>
                            <tr>
                                <th>Total Barang Masuk</th>
                                <td>
                                    {{ $formatAngka(data_get($ringkasan, 'total_masuk_unit', 0)) }}
                                    Unit
                                </td>
                            </tr>

                            <tr>
                                <th>Total Nilai Pembelian</th>
                                <td>
                                    {{ $formatRupiah(data_get($ringkasan, 'total_masuk_nilai', 0)) }}
                                </td>
                            </tr>

                            <tr>
                                <th>Total Barang Keluar</th>
                                <td>
                                    {{ $formatAngka(data_get($ringkasan, 'total_keluar_unit', 0)) }}
                                    Unit
                                </td>
                            </tr>

                            <tr>
                                <th>Total Stok Akhir</th>
                                <td>
                                    {{ $formatAngka(data_get($ringkasan, 'total_stok_akhir', 0)) }}
                                    Unit
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- TANDA TANGAN --}}

            <div class="print-signature">
                <p>
                    Palembang,
                    {{ $tanggalCetak->translatedFormat('d F Y') }}
                </p>

                <p class="signature-space">
                    ( ........................................ )
                </p>

                <p>Pemilik Usaha</p>
            </div>

        </div>

        {{-- PANEL CETAK --}}

        <section class="report-card no-print">
            <div class="report-ready">

                <div class="report-ready-icon">
                    {!! $iconSvg('print') !!}
                </div>

                <h2>Laporan Siap Dicetak</h2>

                <p>
                    Laporan ini berasal dari arsip yang telah disimpan.
                    Data yang dicetak menggunakan snapshot saat laporan dibuat.
                    Kategori yang ditampilkan tidak dapat diubah dari halaman cetak.
                </p>

                <button type="button"
                        onclick="window.print()"
                        class="report-btn report-btn-primary"
                        style="margin-top:20px;">
                    {!! $iconSvg('print') !!}
                    Cetak / Simpan sebagai PDF
                </button>

                <div style="margin-top:12px;">
                    <a href="{{ route('laporan.arsip.show', $arsip->id_laporan) }}"
                       class="report-btn">
                        {!! $iconSvg('back') !!}
                        Kembali ke Detail Arsip
                    </a>
                </div>

            </div>
        </section>

    </div>
</x-layout>