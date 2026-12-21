<x-layout>
    @php
        /*
        |--------------------------------------------------------------------------
        | Persiapan Data
        |--------------------------------------------------------------------------
        */

        $laporans = $laporans ?? $daftarArsip ?? collect();

        $totalArsip = method_exists($laporans, 'total')
            ? $laporans->total()
            : $laporans->count();

        $arsipTerbaru = $laporans->first();

        $nomorAwal = method_exists($laporans, 'firstItem')
            ? ($laporans->firstItem() ?? 1)
            : 1;

        /*
        |--------------------------------------------------------------------------
        | Ikon SVG
        |--------------------------------------------------------------------------
        */

        $iconSvg = function ($nama) {
            $icons = [
                'chart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-5 5"/></svg>',

                'print' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6z"/><path d="M18 12h.01"/></svg>',

                'archive' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="4" rx="1"/><path d="M5 8v12h14V8"/><path d="M10 12h4"/></svg>',

                'calendar' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>',

                'warning' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v3m0 4h.01M10.3 3.9 2.2 17.9A2 2 0 0 0 3.9 21h16.2a2 2 0 0 0 1.7-3.1L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>',

                'eye' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>',

                'trash' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="m19 6-1 14H6L5 6"/><path d="M10 11v5M14 11v5"/></svg>',
            ];

            return $icons[$nama] ?? '';
        };

        /*
        |--------------------------------------------------------------------------
        | Helper Snapshot
        |--------------------------------------------------------------------------
        */

        $getSnapshot = function ($laporan) {
            $data = $laporan->data_laporan ?? [];

            if (is_string($data)) {
                $data = json_decode($data, true) ?? [];
            }

            if (is_object($data)) {
                $data = (array) $data;
            }

            return is_array($data) ? $data : [];
        };

        /*
        |--------------------------------------------------------------------------
        | Helper Nama Laporan
        |--------------------------------------------------------------------------
        */

        $getNamaLaporan = function ($laporan) use ($getSnapshot) {
            $snapshot = $getSnapshot($laporan);

            return $laporan->nama_laporan
                ?? $snapshot['nama_laporan']
                ?? $snapshot['judul']
                ?? 'Laporan Persediaan Barang';
        };

        /*
        |--------------------------------------------------------------------------
        | Helper Periode
        |--------------------------------------------------------------------------
        */

        $getPeriode = function ($laporan) use ($getSnapshot) {
            $snapshot = $getSnapshot($laporan);

            if (!empty($snapshot['periodeLabel'])) {
                return $snapshot['periodeLabel'];
            }

            $tahun = $snapshot['tahun'] ?? $laporan->tahun ?? null;
            $bulan = $snapshot['bulan'] ?? $laporan->bulan ?? null;

            if ($tahun && (int) $bulan === 1 && !empty($snapshot['periode'])) {
                return $snapshot['periode'];
            }

            if ($tahun && empty($bulan)) {
                return 'Tahun ' . $tahun;
            }

            if ($tahun && $bulan) {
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

                return ($namaBulan[(int) $bulan] ?? 'Bulan ' . $bulan)
                    . ' ' . $tahun;
            }

            return $snapshot['periode'] ?? '-';
        };

        /*
        |--------------------------------------------------------------------------
        | Helper Tanggal
        |--------------------------------------------------------------------------
        */

        $formatTanggal = function ($tanggal) {
            if (!$tanggal) {
                return '-';
            }

            try {
                return \Illuminate\Support\Carbon::parse($tanggal)
                    ->locale('id')
                    ->translatedFormat('d F Y');
            } catch (\Throwable $e) {
                return '-';
            }
        };

        $formatJam = function ($tanggal) {
            if (!$tanggal) {
                return '-';
            }

            try {
                return \Illuminate\Support\Carbon::parse($tanggal)
                    ->format('H:i');
            } catch (\Throwable $e) {
                return '-';
            }
        };
    @endphp

    <div class="archive-page">

        {{-- Header --}}
        <div class="archive-header">
            <div class="archive-heading">
                <div class="archive-heading-icon">
                    {!! $iconSvg('archive') !!}
                </div>

                <div class="archive-heading-text">
                    <h1>Arsip Laporan</h1>
                    <p>
                        Daftar laporan persediaan yang telah disimpan dalam sistem.
                    </p>
                </div>
            </div>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="archive-alert archive-alert-success" role="alert">
                <span class="alert-icon">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="archive-alert archive-alert-error" role="alert">
                <span class="alert-icon">!</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Ringkasan --}}
        <div class="archive-summary-grid">

            <div class="archive-summary-card">
                <div class="summary-icon summary-icon-primary">
                    {!! $iconSvg('archive') !!}
                </div>

                <div class="summary-content">
                    <p>Total Arsip Laporan</p>
                    <h2>{{ number_format($totalArsip, 0, ',', '.') }}</h2>
                    <span>Jumlah laporan tersimpan</span>
                </div>
            </div>

            <div class="archive-summary-card">
                <div class="summary-icon summary-icon-secondary">
                    {!! $iconSvg('calendar') !!}
                </div>

                <div class="summary-content">
                    <p>Arsip Terbaru</p>

                    <h2 class="summary-latest">
                        {{ $arsipTerbaru ? $formatTanggal($arsipTerbaru->created_at) : '-' }}
                    </h2>

                    <span>
                        {{ $arsipTerbaru ? $formatJam($arsipTerbaru->created_at) . ' WIB' : 'Belum ada arsip' }}
                    </span>
                </div>
            </div>

        </div>

        {{-- Panel Daftar Arsip --}}
        <section class="archive-panel">

            <div class="archive-panel-header">
                <div>
                    <h2>Daftar Arsip Laporan</h2>
                    <p>
                        Laporan yang telah disimpan dapat dilihat kembali, dicetak, atau dihapus.
                    </p>
                </div>

                <span class="archive-total-badge">
                    {{ number_format($totalArsip, 0, ',', '.') }} Data
                </span>
            </div>

            {{-- Tampilan Mobile --}}
            <div class="archive-mobile-list">

                @forelse ($laporans as $index => $laporan)

                    <article class="archive-mobile-card">

                        <div class="mobile-card-top">
                            <span class="mobile-card-number">
                                Arsip #{{ $nomorAwal + $index }}
                            </span>

                            <span class="mobile-card-status">
                                Tersimpan
                            </span>
                        </div>

                        <div class="mobile-card-title">
                            <h3>{{ $getNamaLaporan($laporan) }}</h3>

                            <p class="mobile-card-id">
                                ID Arsip: {{ $laporan->id_laporan }}
                            </p>
                        </div>

                        <div class="mobile-card-details">

                            <div class="mobile-detail-item">
                                <span>Periode Laporan</span>
                                <strong>{{ $getPeriode($laporan) }}</strong>
                            </div>

                            <div class="mobile-detail-item">
                                <span>Dibuat Oleh</span>
                                <strong>
                                    {{ $laporan->pengguna?->nama_lengkap ?? 'Pengguna tidak tersedia' }}
                                </strong>
                            </div>

                            <div class="mobile-detail-item">
                                <span>Tanggal Disimpan</span>
                                <strong>
                                    {{ $formatTanggal($laporan->created_at) }}
                                    <small>{{ $formatJam($laporan->created_at) }} WIB</small>
                                </strong>
                            </div>

                        </div>

                        <div class="archive-mobile-actions">

                            <a href="{{ route('laporan.arsip.show', $laporan->id_laporan) }}"
                                class="archive-action-btn action-detail">
                                {!! $iconSvg('eye') !!}
                                <span>Detail Laporan</span>
                            </a>

                            <a href="{{ route('laporan.arsip.cetak', $laporan->id_laporan) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="archive-action-btn action-print">
                                {!! $iconSvg('print') !!}
                                <span>Cetak Laporan</span>
                            </a>

                            <button type="button"
                                onclick="document.getElementById('modal-hapus-arsip-{{ $laporan->id_laporan }}').showModal()"
                                class="archive-action-btn action-delete">
                                {!! $iconSvg('trash') !!}
                                <span>Hapus Arsip</span>
                            </button>

                        </div>

                    </article>

                @empty

                    <div class="archive-empty">
                        <div class="empty-icon">
                            {!! $iconSvg('archive') !!}
                        </div>

                        <h3>Belum Ada Arsip Laporan</h3>

                        <p>
                            Laporan yang disimpan akan ditampilkan pada halaman ini.
                        </p>
                    </div>

                @endforelse

            </div>

            {{-- Tampilan Desktop --}}
            <div class="archive-table-wrapper">

                <table class="archive-table">

                    <colgroup>
                        <col class="col-number">
                        <col class="col-name">
                        <col class="col-period">
                        <col class="col-user">
                        <col class="col-date">
                        <col class="col-action">
                    </colgroup>

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Laporan</th>
                            <th>Periode</th>
                            <th>Dibuat Oleh</th>
                            <th>Tanggal Disimpan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($laporans as $index => $laporan)

                            <tr>

                                <td class="number-cell">
                                    {{ $nomorAwal + $index }}
                                </td>

                                <td>
                                    <div class="table-report-name">
                                        <strong>
                                            {{ $getNamaLaporan($laporan) }}
                                        </strong>

                                        <span>
                                            ID: {{ $laporan->id_laporan }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="period-text">
                                        {{ $getPeriode($laporan) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="user-text">
                                        {{ $laporan->pengguna?->nama_lengkap ?? 'Pengguna tidak tersedia' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="table-date">
                                        <strong>
                                            {{ $formatTanggal($laporan->created_at) }}
                                        </strong>

                                        <span>
                                            {{ $formatJam($laporan->created_at) }} WIB
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="archive-table-actions">

                                        <a href="{{ route('laporan.arsip.show', $laporan->id_laporan) }}"
                                            class="archive-action-btn action-detail">
                                            {!! $iconSvg('eye') !!}
                                            <span>Detail</span>
                                        </a>

                                        <a href="{{ route('laporan.arsip.cetak', $laporan->id_laporan) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="archive-action-btn action-print">
                                            {!! $iconSvg('print') !!}
                                            <span>Cetak</span>
                                        </a>

                                        <button type="button"
                                            onclick="document.getElementById('modal-hapus-arsip-{{ $laporan->id_laporan }}').showModal()"
                                            class="archive-action-btn action-delete">
                                            {!! $iconSvg('trash') !!}
                                            <span>Hapus</span>
                                        </button>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">
                                    <div class="archive-empty table-empty">
                                        <div class="empty-icon">
                                            {!! $iconSvg('archive') !!}
                                        </div>

                                        <h3>Belum Ada Arsip Laporan</h3>

                                        <p>
                                            Laporan yang disimpan akan ditampilkan pada halaman ini.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

        {{-- Pagination --}}
        @if (method_exists($laporans, 'links') && $laporans->hasPages())

            <div class="archive-pagination">

                <div class="pagination-info">
                    Menampilkan
                    <strong>{{ $laporans->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $laporans->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $laporans->total() }}</strong>
                    arsip laporan
                </div>

                <div class="pagination-links">
                    {{ $laporans->links() }}
                </div>

            </div>

        @endif

        {{-- Modal Konfirmasi Hapus --}}
        @foreach ($laporans as $laporan)

            <dialog id="modal-hapus-arsip-{{ $laporan->id_laporan }}"
                class="archive-delete-modal">

                <div class="archive-modal-box">

                    <div class="archive-modal-icon">
                        {!! $iconSvg('warning') !!}
                    </div>

                    <h3>Hapus Arsip Laporan?</h3>

                    <p>
                        Apakah Anda yakin ingin menghapus arsip laporan
                        <strong>{{ $getNamaLaporan($laporan) }}</strong>?
                    </p>

                    <span class="archive-modal-warning">
                        Data arsip yang telah dihapus tidak dapat dikembalikan.
                    </span>

                    <div class="archive-modal-actions">

                        <form method="dialog">
                            <button type="submit" class="modal-cancel-btn">
                                Kembali
                            </button>
                        </form>

                        <form action="{{ route('laporan.arsip.destroy', $laporan->id_laporan) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="modal-delete-btn">
                                {!! $iconSvg('trash') !!}
                                <span>Hapus</span>
                            </button>
                        </form>

                    </div>

                </div>

                <form method="dialog" class="archive-modal-backdrop">
                    <button type="submit" aria-label="Tutup modal">
                        Tutup
                    </button>
                </form>

            </dialog>

        @endforeach

    </div>

    <style>
        /* =========================================================
           DASAR HALAMAN
        ========================================================= */

        .archive-page {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            color: var(--color-base-content);
        }

        .archive-page *,
        .archive-page *::before,
        .archive-page *::after {
            box-sizing: border-box;
        }

        .archive-page svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        /* =========================================================
           HEADER
        ========================================================= */

        .archive-header {
            margin-bottom: 20px;
        }

        .archive-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .archive-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 10%, transparent);
            border-radius: 13px;
        }

        .archive-heading-icon svg {
            width: 24px;
            height: 24px;
        }

        .archive-heading-text {
            min-width: 0;
        }

        .archive-heading h1 {
            margin: 0;
            font-size: 1.55rem;
            line-height: 1.3;
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .archive-heading p {
            margin: 4px 0 0;
            color: color-mix(in srgb, var(--color-base-content) 62%, transparent);
            font-size: .85rem;
            line-height: 1.5;
        }

        /* =========================================================
           NAVIGASI UTAMA
        ========================================================= */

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

        .report-main-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-width: 0;
            min-height: 48px;
            padding: 11px 15px;
            border: 1px solid transparent;
            border-radius: 10px;
            color: var(--color-base-content);
            font-size: .87rem;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .report-main-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .report-main-link:hover {
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 7%, transparent);
        }

        .report-main-link.active {
            color: var(--color-primary-content);
            background: var(--color-primary);
            box-shadow: 0 3px 9px color-mix(in srgb, var(--color-primary) 18%, transparent);
        }

        /* =========================================================
           NOTIFIKASI
        ========================================================= */

        .archive-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 15px;
            margin-bottom: 16px;
            border-radius: 12px;
            font-size: .85rem;
            line-height: 1.5;
        }

        .archive-alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .archive-alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .alert-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 21px;
            height: 21px;
            flex-shrink: 0;
            border-radius: 50%;
            font-weight: 800;
        }

        /* =========================================================
           RINGKASAN
        ========================================================= */

        .archive-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 22px;
        }

        .archive-summary-card {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 18px;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 15px;
            box-shadow: 0 2px 7px rgba(0, 0, 0, .025);
        }

        .summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border-radius: 13px;
        }

        .summary-icon svg {
            width: 23px;
            height: 23px;
        }

        .summary-icon-primary {
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 11%, transparent);
        }

        .summary-icon-secondary {
            color: #0d9488;
            background: color-mix(in srgb, #0d9488 11%, transparent);
        }

        .summary-content {
            min-width: 0;
        }

        .summary-content p {
            margin: 0 0 4px;
            color: color-mix(in srgb, var(--color-base-content) 65%, transparent);
            font-size: .78rem;
        }

        .summary-content h2 {
            margin: 0;
            font-size: 1.55rem;
            line-height: 1.25;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .summary-content h2.summary-latest {
            font-size: 1.15rem;
        }

        .summary-content span {
            display: block;
            margin-top: 4px;
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .72rem;
        }

        /* =========================================================
           PANEL ARSIP
        ========================================================= */

        .archive-panel {
            min-width: 0;
            overflow: hidden;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 15px;
            box-shadow: 0 2px 7px rgba(0, 0, 0, .025);
        }

        .archive-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 19px 20px;
            border-bottom: 1px solid color-mix(in srgb, currentColor 10%, transparent);
        }

        .archive-panel-header > div {
            min-width: 0;
        }

        .archive-panel-header h2 {
            margin: 0;
            font-size: 1rem;
            font-weight: 800;
        }

        .archive-panel-header p {
            margin: 4px 0 0;
            color: color-mix(in srgb, var(--color-base-content) 60%, transparent);
            font-size: .78rem;
            line-height: 1.5;
        }

        .archive-total-badge {
            flex-shrink: 0;
            padding: 6px 11px;
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 9%, transparent);
            border-radius: 8px;
            font-size: .75rem;
            font-weight: 800;
        }

        /* =========================================================
           TABEL DESKTOP
        ========================================================= */

        .archive-table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }

        .archive-table {
            width: 100%;
            min-width: 0;
            table-layout: fixed;
            border-collapse: collapse;
            border-spacing: 0;
            font-size: .78rem;
        }

        .archive-table .col-number { width: 5%; }
        .archive-table .col-name { width: 22%; }
        .archive-table .col-period { width: 13%; }
        .archive-table .col-user { width: 16%; }
        .archive-table .col-date { width: 18%; }
        .archive-table .col-action { width: 26%; }

        .archive-table thead {
            background: color-mix(in srgb, var(--color-base-content) 5%, var(--color-base-100));
        }

        .archive-table th {
            padding: 12px 8px;
            color: color-mix(in srgb, var(--color-base-content) 72%, transparent);
            font-size: .7rem;
            font-weight: 800;
            line-height: 1.4;
            text-align: left;
            vertical-align: middle;
            overflow-wrap: anywhere;
            border-bottom: 1px solid color-mix(in srgb, currentColor 12%, transparent);
        }

        .archive-table td {
            padding: 12px 8px;
            line-height: 1.5;
            vertical-align: middle;
            overflow-wrap: anywhere;
            word-break: break-word;
            border-bottom: 1px solid color-mix(in srgb, currentColor 9%, transparent);
        }

        .archive-table tbody tr:last-child td {
            border-bottom: none;
        }

        .archive-table tbody tr:hover {
            background: color-mix(in srgb, var(--color-base-content) 3%, transparent);
        }

        .archive-table .number-cell {
            color: color-mix(in srgb, var(--color-base-content) 65%, transparent);
            font-weight: 700;
            text-align: center;
        }

        .table-report-name {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .table-report-name strong {
            font-size: .78rem;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .table-report-name span {
            color: color-mix(in srgb, var(--color-base-content) 52%, transparent);
            font-size: .67rem;
            overflow-wrap: anywhere;
        }

        .period-text,
        .user-text {
            display: block;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .table-date {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .table-date strong {
            font-size: .75rem;
            font-weight: 700;
        }

        .table-date span {
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .68rem;
        }

        /* =========================================================
           TOMBOL AKSI
        ========================================================= */

        .archive-table-actions {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 7px;
            width: 100%;
            min-width: 0;
        }

        .archive-action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-width: 0;
            min-height: 36px;
            padding: 8px 10px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-family: inherit;
            font-size: .74rem;
            font-weight: 750;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            overflow-wrap: anywhere;
            transition: .2s ease;
        }

        .archive-action-btn svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .archive-action-btn:hover {
            transform: translateY(-1px);
        }

        .archive-action-btn:active {
            transform: scale(.98);
        }

        .archive-action-btn:focus-visible {
            outline: 3px solid color-mix(in srgb, var(--color-primary) 35%, transparent);
            outline-offset: 2px;
        }

        .archive-action-btn.action-detail {
            color: #2563eb;
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .archive-action-btn.action-detail:hover {
            color: #fff;
            background: #2563eb;
            border-color: #2563eb;
            box-shadow: 0 3px 9px rgba(37, 99, 235, .2);
        }

        .archive-action-btn.action-print {
            color: #0f766e;
            background: #f0fdfa;
            border-color: #99f6e4;
        }

        .archive-action-btn.action-print:hover {
            color: #fff;
            background: #0f766e;
            border-color: #0f766e;
            box-shadow: 0 3px 9px rgba(15, 118, 110, .2);
        }

        .archive-action-btn.action-delete {
            color: #dc2626;
            background: #fef2f2;
            border-color: #fecaca;
        }

        .archive-action-btn.action-delete:hover {
            color: #fff;
            background: #dc2626;
            border-color: #dc2626;
            box-shadow: 0 3px 9px rgba(220, 38, 38, .2);
        }

        /* =========================================================
           TAMPILAN MOBILE
        ========================================================= */

        .archive-mobile-list {
            display: none;
        }

        .archive-mobile-card {
            min-width: 0;
            padding: 16px;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 13px;
        }

        .mobile-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .mobile-card-number {
            color: var(--color-primary);
            font-size: .72rem;
            font-weight: 800;
        }

        .mobile-card-status {
            flex-shrink: 0;
            padding: 4px 8px;
            color: #0d9488;
            background: color-mix(in srgb, #0d9488 9%, transparent);
            border-radius: 6px;
            font-size: .65rem;
            font-weight: 750;
        }

        .mobile-card-title {
            min-width: 0;
            margin-bottom: 14px;
        }

        .mobile-card-title h3 {
            margin: 0;
            font-size: .95rem;
            font-weight: 800;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .mobile-card-id {
            margin: 5px 0 0;
            color: color-mix(in srgb, var(--color-base-content) 53%, transparent);
            font-size: .7rem;
            overflow-wrap: anywhere;
        }

        .mobile-card-details {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 11px;
            padding: 13px;
            background: color-mix(in srgb, var(--color-base-content) 4%, transparent);
            border: 1px solid color-mix(in srgb, currentColor 8%, transparent);
            border-radius: 10px;
        }

        .mobile-detail-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .mobile-detail-item > span {
            color: color-mix(in srgb, var(--color-base-content) 57%, transparent);
            font-size: .68rem;
        }

        .mobile-detail-item strong {
            font-size: .78rem;
            font-weight: 700;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .mobile-detail-item strong small {
            display: block;
            margin-top: 2px;
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .68rem;
            font-weight: 500;
        }

        .archive-mobile-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 14px;
        }

        .archive-mobile-actions .archive-action-btn {
            min-height: 44px;
            justify-content: center;
            border-radius: 10px;
            font-size: .8rem;
        }

        .archive-mobile-actions .archive-action-btn svg {
            width: 18px;
            height: 18px;
        }

        /* =========================================================
           DATA KOSONG
        ========================================================= */

        .archive-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            text-align: center;
        }

        .empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            margin-bottom: 12px;
            color: color-mix(in srgb, var(--color-base-content) 45%, transparent);
            background: color-mix(in srgb, var(--color-base-content) 7%, transparent);
            border-radius: 50%;
        }

        .empty-icon svg {
            width: 25px;
            height: 25px;
        }

        .archive-empty h3 {
            margin: 0;
            font-size: .9rem;
            font-weight: 800;
        }

        .archive-empty p {
            max-width: 340px;
            margin: 5px 0 0;
            color: color-mix(in srgb, var(--color-base-content) 58%, transparent);
            font-size: .76rem;
            line-height: 1.5;
        }

        .table-empty {
            padding: 35px 15px;
        }

        /* =========================================================
           PAGINATION
        ========================================================= */

        .archive-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 16px;
            padding: 14px 16px;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 12px;
        }

        .pagination-info {
            color: color-mix(in srgb, var(--color-base-content) 65%, transparent);
            font-size: .75rem;
        }

        .pagination-info strong {
            color: var(--color-base-content);
        }

        .pagination-links {
            max-width: 100%;
            overflow-x: auto;
        }

        .pagination-links nav {
            display: flex;
            justify-content: flex-end;
        }

        .pagination-links svg {
            width: 17px;
            height: 17px;
        }

        /* =========================================================
           MODAL KONFIRMASI HAPUS
        ========================================================= */

        .archive-delete-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            max-width: none;
            max-height: none;
            padding: 16px;
            margin: 0;
            background: transparent;
            border: 0;
            overflow: auto;
        }

        .archive-delete-modal[open] {
            display: flex;
        }

        .archive-delete-modal::backdrop {
            background: transparent;
        }

        .archive-modal-box {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 370px;
            padding: 25px 22px;
            color: var(--color-base-content);
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 18px;
            box-shadow: 0 18px 60px rgba(0, 0, 0, .2);
            text-align: center;
            animation: archiveModalShow .2s ease-out;
        }

        @keyframes archiveModalShow {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .archive-modal-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            margin: 0 auto 13px;
            color: #dc2626;
            background: color-mix(in srgb, #dc2626 11%, transparent);
            border-radius: 50%;
        }

        .archive-modal-icon svg {
            width: 26px;
            height: 26px;
        }

        .archive-modal-box h3 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 850;
        }

        .archive-modal-box > p {
            margin: 10px 0 0;
            color: color-mix(in srgb, var(--color-base-content) 68%, transparent);
            font-size: .82rem;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .archive-modal-box > p strong {
            color: var(--color-base-content);
        }

        .archive-modal-warning {
            display: block;
            margin-top: 9px;
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .72rem;
            line-height: 1.5;
        }

        .archive-modal-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
            margin-top: 21px;
        }

        .archive-modal-actions form {
            min-width: 0;
            margin: 0;
        }

        .archive-modal-actions button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            min-height: 40px;
            padding: 8px 12px;
            border-radius: 9px;
            font-family: inherit;
            font-size: .78rem;
            font-weight: 750;
            cursor: pointer;
        }

        .archive-modal-actions svg {
            width: 16px;
            height: 16px;
        }

        .modal-cancel-btn {
            color: var(--color-primary);
            background: transparent;
            border: 1px solid var(--color-primary);
        }

        .modal-cancel-btn:hover {
            background: color-mix(in srgb, var(--color-primary) 8%, transparent);
        }

        .modal-delete-btn {
            color: #fff;
            background: #dc2626;
            border: 1px solid #dc2626;
        }

        .modal-delete-btn:hover {
            background: #b91c1c;
        }

        .archive-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1;
            display: block;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, .58);
            cursor: default;
        }

        .archive-modal-backdrop button {
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: default;
        }

        /* =========================================================
           TABLET
        ========================================================= */

        @media (max-width: 900px) {
            .archive-page {
                padding: 16px;
            }

            .archive-table {
                font-size: .72rem;
            }

            .archive-table th {
                padding: 10px 6px;
                font-size: .65rem;
            }

            .archive-table td {
                padding: 10px 6px;
            }

            .archive-table .col-number { width: 5%; }
            .archive-table .col-name { width: 21%; }
            .archive-table .col-period { width: 13%; }
            .archive-table .col-user { width: 16%; }
            .archive-table .col-date { width: 18%; }
            .archive-table .col-action { width: 27%; }

            .archive-action-btn {
                min-height: 33px;
                gap: 6px;
                padding: 7px 5px;
                font-size: .68rem;
            }

            .archive-action-btn svg {
                width: 14px;
                height: 14px;
            }
        }

        /* =========================================================
           MOBILE
        ========================================================= */

        @media (max-width: 640px) {
            .archive-page {
                padding: 13px;
            }

            .archive-header {
                margin-bottom: 16px;
            }

            .archive-heading {
                align-items: flex-start;
                gap: 10px;
            }

            .archive-heading-icon {
                width: 41px;
                height: 41px;
                border-radius: 11px;
            }

            .archive-heading-icon svg {
                width: 21px;
                height: 21px;
            }

            .archive-heading h1 {
                font-size: 1.25rem;
            }

            .archive-heading p {
                font-size: .73rem;
            }

            .report-main-nav {
                gap: 5px;
                padding: 6px;
                margin-bottom: 17px;
                border-radius: 12px;
            }

            .report-main-link {
                flex-direction: column;
                gap: 5px;
                min-height: 62px;
                padding: 8px 5px;
                font-size: .7rem;
                text-align: center;
            }

            .report-main-link svg {
                width: 19px;
                height: 19px;
            }

            .archive-summary-grid {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-bottom: 16px;
            }

            .archive-summary-card {
                gap: 12px;
                padding: 14px;
                border-radius: 12px;
            }

            .summary-icon {
                width: 42px;
                height: 42px;
                border-radius: 11px;
            }

            .summary-icon svg {
                width: 21px;
                height: 21px;
            }

            .summary-content h2 {
                font-size: 1.3rem;
            }

            .summary-content h2.summary-latest {
                font-size: 1rem;
            }

            .archive-panel {
                border-radius: 13px;
            }

            .archive-panel-header {
                align-items: flex-start;
                padding: 14px;
            }

            .archive-panel-header h2 {
                font-size: .9rem;
            }

            .archive-panel-header p {
                font-size: .7rem;
            }

            .archive-total-badge {
                padding: 5px 8px;
                font-size: .67rem;
            }

            .archive-table-wrapper {
                display: none;
            }

            .archive-mobile-list {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 11px;
                padding: 12px;
            }

            .archive-mobile-card {
                padding: 13px;
                border-radius: 12px;
            }

            .archive-mobile-actions {
                gap: 8px;
            }

            .archive-mobile-actions .archive-action-btn {
                min-height: 44px;
                font-size: .8rem;
            }

            .archive-pagination {
                align-items: flex-start;
                flex-direction: column;
                padding: 12px;
            }

            .pagination-info {
                font-size: .7rem;
            }

            .pagination-links {
                width: 100%;
            }

            .pagination-links nav {
                justify-content: flex-start;
            }

            .archive-modal-box {
                max-width: 340px;
                padding: 22px 17px;
                border-radius: 16px;
            }
        }

        /* =========================================================
           MOBILE KECIL
        ========================================================= */

        @media (max-width: 360px) {
            .archive-page {
                padding: 10px;
            }

            .archive-heading h1 {
                font-size: 1.12rem;
            }

            .report-main-link {
                font-size: .63rem;
            }

            .archive-panel-header {
                flex-direction: column;
                gap: 8px;
            }

            .archive-modal-actions {
                gap: 7px;
            }
        }
    </style>
</x-layout>