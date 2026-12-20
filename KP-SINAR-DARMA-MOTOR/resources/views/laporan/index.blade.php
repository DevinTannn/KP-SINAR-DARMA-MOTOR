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

        $barangTerpilih = $semuaBarang->firstWhere('id_barang', $idBarang);
        $namaBarangTerpilih = $barangTerpilih?->nama_barang ?? 'Semua Barang';
        $periodeLaporan = ($namaBulan[$bulan] ?? '') . ' ' . $tahun;

        $parameterFilter = [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'id_barang' => $idBarang,
        ];

        $urlMode = function ($modeTujuan) use ($parameterFilter, $tampilan, $jenis) {
            return route('laporan.index', array_merge($parameterFilter, [
                'mode' => $modeTujuan,
                'tampilan' => $tampilan,
                'jenis' => $jenis,
            ]));
        };

        $urlTampilan = function ($jenisTampilan) use ($parameterFilter) {
            return route('laporan.index', array_merge($parameterFilter, [
                'mode' => 'laporan',
                'tampilan' => $jenisTampilan,
            ]));
        };

        $urlJenisCetak = function ($jenisCetak) use ($parameterFilter) {
            return route('laporan.index', array_merge($parameterFilter, [
                'mode' => 'cetak',
                'jenis' => $jenisCetak,
            ]));
        };
    @endphp

    <style>
        .report-card {
            background: var(--color-base-100, #ffffff);
            color: var(--color-base-content, #1f2937);
            border: 1px solid color-mix(in srgb, currentColor 18%, transparent);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.035);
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
            transition: all 0.2s ease;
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
        }

        .report-action-primary:hover {
            filter: brightness(0.9);
            transform: translateY(-2px);
        }

        .report-action-secondary {
            background: var(--color-base-100, #ffffff);
            color: var(--color-base-content, #1f2937);
            border: 1px solid color-mix(in srgb, currentColor 25%, transparent);
        }

        .report-action-secondary:hover {
            background: color-mix(in srgb, var(--color-primary) 10%, transparent);
            color: var(--color-primary);
            border-color: var(--color-primary);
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
            color: var(--color-base-content, #1f2937);
            background: var(--color-base-100, #ffffff);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .report-tab svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            stroke-width: 1.8;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .report-tab:hover {
            color: var(--color-primary);
            border-color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 8%, transparent);
        }

        .report-tab.active {
            color: var(--color-primary-content, #ffffff);
            background: var(--color-primary);
            border-color: var(--color-primary);
        }

        .report-print-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid var(--color-primary);
            border-radius: 10px;
            color: var(--color-primary);
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
            white-space: nowrap;
            text-decoration: none;
        }

        .report-print-button:hover {
            background: var(--color-primary);
            color: var(--color-primary-content, #ffffff);
        }

        .report-print-button svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            stroke-width: 1.8;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .report-table-wrapper {
            width: 100%;
            padding: 0 16px 16px;
            overflow-x: auto;
        }

        .report-table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse !important;
            border-spacing: 0;
            border: 2px solid color-mix(in srgb, currentColor 35%, transparent) !important;
            font-size: 13px;
            color: var(--color-base-content, #1f2937);
        }

        .report-table thead th {
            padding: 14px;
            background: var(--color-base-200, #f1f5f9);
            color: var(--color-base-content, #1f2937);
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
            border: 1px solid color-mix(in srgb, currentColor 38%, transparent) !important;
            border-bottom: 2px solid color-mix(in srgb, currentColor 45%, transparent) !important;
        }

        .report-table tbody td {
            padding: 14px;
            white-space: nowrap;
            vertical-align: middle;
            border-right: 2px solid color-mix(in srgb, currentColor 32%, transparent) !important;
            border-bottom: 1px solid color-mix(in srgb, currentColor 22%, transparent) !important;
        }

        .report-table thead th:not(:last-child) {
            border-right: 2px solid color-mix(in srgb, currentColor 32%, transparent) !important;
        }

        .report-table thead th:last-child,
        .report-table tbody td:last-child {
            border-right: 0 !important;
        }

        .report-table tbody tr:last-child td {
            border-bottom: 0 !important;
        }

        .report-table tbody tr:hover {
            background: color-mix(in srgb, var(--color-primary) 5%, transparent);
        }

        .report-table tbody td[colspan] {
            text-align: center;
            padding: 24px 14px;
        }

        .report-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            flex-shrink: 0;
        }

        /* MOBILE CARD */
        .report-mobile-list {
            display: none;
        }

        .report-mobile-card {
            padding: 15px;
            border-bottom: 1px solid color-mix(in srgb, currentColor 15%, transparent);
        }

        .report-mobile-card:last-child {
            border-bottom: none;
        }

        .report-mobile-label {
            font-size: 11px;
            color: color-mix(in srgb, currentColor 60%, transparent);
            margin-bottom: 4px;
        }

        .report-mobile-value {
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
            color: var(--color-base-content);
        }

        .report-mobile-highlight {
            background: var(--color-base-200);
            border-radius: 10px;
            padding: 11px;
        }

        @media (max-width: 640px) {
            .report-table-wrapper {
                display: none;
            }

            .report-mobile-list {
                display: block;
            }

            .report-card {
                border-radius: 14px;
            }

            .report-section-heading {
                padding: 15px !important;
            }

            .report-action {
                flex: 1;
                padding: 10px 12px;
                font-size: 12px;
            }

            .report-tab {
                flex: 1 1 calc(50% - 8px);
                min-width: 0;
                padding: 10px 8px;
                font-size: 11px;
                gap: 6px;
            }

            .report-icon {
                width: 40px;
                height: 40px;
                min-width: 40px;
                min-height: 40px;
            }

            .report-icon svg {
                width: 20px;
                height: 20px;
            }

            .report-logo {
                width: 42px;
                height: 42px;
            }

            .report-mobile-card {
                padding: 14px;
            }
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .report-card {
                box-shadow: none !important;
                break-inside: avoid;
            }

            .report-table-wrapper {
                display: block !important;
                padding: 0 !important;
                overflow: visible !important;
            }

            .report-mobile-list {
                display: none !important;
            }

            .report-table {
                width: 100% !important;
                min-width: 0 !important;
                border: 2px solid #555 !important;
                color: #000 !important;
            }

            .report-table thead th,
            .report-table tbody td {
                border: 1px solid #555 !important;
                color: #000 !important;
            }

            .report-table thead th {
                border-bottom: 2px solid #333 !important;
            }
        }
    </style>

    <div class="space-y-5 sm:space-y-6">

        {{-- HEADER --}}
        <div class="no-print flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <div class="mb-3 flex items-center gap-3">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="Logo Sinar Darma Motor"
                        class="report-logo"
                        onerror="this.style.display='none'"
                    >

                    <div>
                        <p class="text-sm font-bold text-primary">
                            SINAR DARMA MOTOR
                        </p>
                        <p class="text-xs text-base-content/60">
                            Sistem Pencatatan Barang Masuk & Keluar
                        </p>
                    </div>
                </div>

                <h1 class="text-xl font-bold text-base-content sm:text-2xl">
                    Laporan & Analisis Inventori
                </h1>

                <p class="mt-1 text-xs text-base-content/60 sm:text-sm">
                    Pantau aktivitas barang masuk, barang keluar, dan persediaan.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ $urlMode('laporan') }}" class="report-action report-action-primary">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                    </svg>
                    <span>Laporan</span>
                </a>

                <a href="{{ $urlMode('cetak') }}" class="report-action report-action-secondary">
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

        {{-- FILTER --}}
        <div class="report-card no-print">
            <div class="p-4 sm:p-5">
                <div class="mb-4 flex items-center gap-2">
                    <div class="report-icon" style="width:36px;height:36px;min-width:36px;min-height:36px;">
                        <svg viewBox="0 0 24 24" style="width:19px;height:19px;">
                            <path d="M4 5h16"></path>
                            <path d="M7 12h10"></path>
                            <path d="M10 19h4"></path>
                            <path d="m6 5 5 7v7"></path>
                            <path d="m18 5-5 7"></path>
                        </svg>
                    </div>
                    <h2 class="font-bold text-base-content">Filter Laporan</h2>
                </div>

                <form action="{{ route('laporan.index') }}" method="GET"
                    class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

                    <input type="hidden" name="mode" value="laporan">
                    <input type="hidden" name="tampilan" value="{{ $tampilan }}">

                    <div>
                        <label class="label">
                            <span class="label-text font-medium">Bulan</span>
                        </label>
                        <select name="bulan" class="select select-bordered w-full">
                            @foreach ($namaBulan as $angka => $nama)
                                <option value="{{ $angka }}" @selected($bulan == $angka)>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="label">
                            <span class="label-text font-medium">Tahun</span>
                        </label>
                        <select name="tahun" class="select select-bordered w-full">
                            @for ($i = 2026; $i <= now()->year; $i++)
                                <option value="{{ $i }}" @selected($tahun == $i)>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="label">
                            <span class="label-text font-medium">Barang</span>
                        </label>
                        <select name="id_barang" class="select select-bordered w-full">
                            <option value="">Semua Barang</option>
                            @foreach ($semuaBarang as $barang)
                                <option value="{{ $barang->id_barang }}"
                                    @selected($idBarang == $barang->id_barang)>
                                    {{ $barang->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-1">
                            <svg viewBox="0 0 24 24" width="18" height="18"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 5h16"></path>
                                <path d="M7 12h10"></path>
                                <path d="M10 19h4"></path>
                            </svg>
                            Terapkan
                        </button>

                        <a href="{{ route('laporan.index') }}" class="btn btn-outline">
                            Reset
                        </a>
                    </div>
                </form>

                <div class="mt-4 flex flex-wrap gap-2 text-xs text-base-content/60">
                    <span class="badge badge-outline">{{ $periodeLaporan }}</span>
                    <span class="badge badge-outline">{{ $namaBarangTerpilih }}</span>
                </div>
            </div>
        </div>

        {{-- NAVIGASI KATEGORI --}}
        <div class="no-print flex flex-wrap gap-2">
            <a href="{{ $urlTampilan('all') }}"
                class="report-tab {{ $tampilan === 'all' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                </svg>
                Semua Laporan
            </a>

            <a href="{{ $urlTampilan('masuk') }}"
                class="report-tab {{ $tampilan === 'masuk' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3v12"></path>
                    <path d="m7 10 5 5 5-5"></path>
                    <path d="M5 17v3h14v-3"></path>
                </svg>
                Barang Masuk
            </a>

            <a href="{{ $urlTampilan('keluar') }}"
                class="report-tab {{ $tampilan === 'keluar' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 15V3"></path>
                    <path d="m7 8 5-5 5 5"></path>
                    <path d="M5 17v3h14v-3"></path>
                </svg>
                Barang Keluar
            </a>

            <a href="{{ $urlTampilan('supplier') }}"
                class="report-tab {{ $tampilan === 'supplier' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <path d="M20 12V7H4v10h16v-5"></path>
                    <path d="M4 7l8-4 8 4"></path>
                    <path d="M12 13h.01"></path>
                </svg>
                Supplier Termurah
            </a>

            <a href="{{ $urlTampilan('terlaris') }}"
                class="report-tab {{ $tampilan === 'terlaris' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22c4.5 0 8-3.5 8-8-3-3-4-4-4-7-1 3-3 4-3 4 0-4-2-7-5-9 0 5-4 8-4 12 0 4.5 3.5 8 8 8Z"></path>
                </svg>
                Barang Terlaris
            </a>

            <a href="{{ $urlTampilan('stok') }}"
                class="report-tab {{ $tampilan === 'stok' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <path d="m3 8 9-5 9 5-9 5-9-5Z"></path>
                    <path d="M3 8v9l9 5 9-5V8"></path>
                    <path d="M12 13v9"></path>
                </svg>
                Stok Akhir
            </a>
        </div>

        {{-- RINGKASAN --}}
        @if ($tampilan === 'all')
            <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">

                <div class="report-card p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="report-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 3v12"></path>
                                <path d="m7 10 5 5 5-5"></path>
                                <path d="M5 17v3h14v-3"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-base-content/50">Barang Masuk</span>
                    </div>
                    <p class="mt-4 text-xs text-base-content/60 sm:text-sm">Total Barang Masuk</p>
                    <h2 class="mt-1 text-2xl font-bold sm:text-3xl">
                        {{ number_format($ringkasan['total_masuk_unit']) }}
                    </h2>
                    <p class="mt-1 text-xs text-base-content/50">Unit barang</p>
                </div>

                <div class="report-card p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="report-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M7 9h.01M17 15h.01"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-base-content/50">Pembelian</span>
                    </div>
                    <p class="mt-4 text-xs text-base-content/60 sm:text-sm">Total Pembelian</p>
                    <h2 class="mt-1 text-xl font-bold sm:text-3xl">
                        Rp {{ number_format($ringkasan['total_masuk_nilai'], 0, ',', '.') }}
                    </h2>
                    <p class="mt-1 text-xs text-base-content/50">Nilai pembelian</p>
                </div>

                <div class="report-card p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="report-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 15V3"></path>
                                <path d="m7 8 5-5 5 5"></path>
                                <path d="M5 17v3h14v-3"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-base-content/50">Barang Keluar</span>
                    </div>
                    <p class="mt-4 text-xs text-base-content/60 sm:text-sm">Total Barang Keluar</p>
                    <h2 class="mt-1 text-2xl font-bold sm:text-3xl">
                        {{ number_format($ringkasan['total_keluar_unit']) }}
                    </h2>
                    <p class="mt-1 text-xs text-base-content/50">Unit barang</p>
                </div>

                <div class="report-card p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="report-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="m3 8 9-5 9 5-9 5-9-5Z"></path>
                                <path d="M3 8v9l9 5 9-5V8"></path>
                                <path d="M12 13v9"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-base-content/50">Persediaan</span>
                    </div>
                    <p class="mt-4 text-xs text-base-content/60 sm:text-sm">Total Stok Akhir</p>
                    <h2 class="mt-1 text-2xl font-bold sm:text-3xl">
                        {{ number_format($ringkasan['total_stok_akhir']) }}
                    </h2>
                    <p class="mt-1 text-xs text-base-content/50">Unit barang</p>
                </div>

            </div>
        @endif

        {{-- BARANG TERLARIS --}}
        @if (in_array($tampilan, ['all', 'terlaris']))
            <div class="report-card">

                <div class="report-section-heading flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="report-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 22c4.5 0 8-3.5 8-8-3-3-4-4-4-7-1 3-3 4-3 4 0-4-2-7-5-9 0 5-4 8-4 12 0 4.5 3.5 8 8 8Z"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-bold">Barang Terlaris</h2>
                        </div>
                        <p class="mt-2 text-xs text-base-content/60 sm:text-sm">
                            10 barang dengan jumlah keluar terbanyak.
                        </p>
                    </div>

                    <a href="{{ $urlJenisCetak('terlaris') }}" class="report-print-button no-print">
                        <svg viewBox="0 0 24 24">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                        Cetak
                    </a>
                </div>

                {{-- DESKTOP --}}
                <div class="report-table-wrapper">
                    <table class="report-table">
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
                                    <td class="font-semibold">{{ $item->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ number_format($item->total_keluar) }} unit</td>
                                    <td>{{ number_format($item->jumlah_transaksi) }} transaksi</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-base-content/50">
                                        Belum ada data barang terlaris.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE --}}
                <div class="report-mobile-list">
                    @forelse ($barangTerlaris as $item)
                        <div class="report-mobile-card">
                            <div class="mb-3 flex items-start gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-sm font-bold text-primary">
                                    {{ $loop->iteration }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-base-content">
                                        {{ $item->barang->nama_barang ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-xs text-base-content/50">
                                        Barang terlaris
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="report-mobile-highlight">
                                    <p class="report-mobile-label">Total Keluar</p>
                                    <p class="report-mobile-value">
                                        {{ number_format($item->total_keluar) }} Unit
                                    </p>
                                </div>
                                <div class="report-mobile-highlight">
                                    <p class="report-mobile-label">Jumlah Transaksi</p>
                                    <p class="report-mobile-value">
                                        {{ number_format($item->jumlah_transaksi) }} Transaksi
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-base-content/50">
                            Belum ada data barang terlaris.
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        {{-- SUPPLIER TERMURAH --}}
        @if (in_array($tampilan, ['all', 'supplier']))
            <div class="report-card">

                <div class="report-section-heading flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="report-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M20 12V7H4v10h16v-5"></path>
                                    <path d="M4 7l8-4 8 4"></path>
                                    <path d="M12 13h.01"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-bold">Supplier Termurah</h2>
                        </div>
                        <p class="mt-2 text-xs text-base-content/60 sm:text-sm">
                            Supplier dengan harga pembelian terendah untuk setiap barang.
                        </p>
                    </div>

                    <a href="{{ $urlJenisCetak('supplier') }}" class="report-print-button no-print">
                        <svg viewBox="0 0 24 24">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                        Cetak
                    </a>
                </div>

                {{-- DESKTOP --}}
                <div class="report-table-wrapper">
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
                            @forelse ($rekomendasiSupplier as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="font-semibold">{{ $item->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                                    <td class="font-semibold text-primary">
                                        Rp {{ number_format($item->harga_terendah, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        Rp {{ number_format($item->rata_rata_harga, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-base-content/50">
                                        Belum ada data supplier termurah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE --}}
                <div class="report-mobile-list">
                    @forelse ($rekomendasiSupplier as $item)
                        <div class="report-mobile-card">
                            <div class="mb-3">
                                <p class="text-sm font-bold text-base-content">
                                    {{ $item->barang->nama_barang ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-base-content/50">
                                    {{ $item->supplier->nama_supplier ?? '-' }}
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="report-mobile-highlight">
                                    <p class="report-mobile-label">Harga Terendah</p>
                                    <p class="text-sm font-bold text-primary">
                                        Rp {{ number_format($item->harga_terendah, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="report-mobile-highlight">
                                    <p class="report-mobile-label">Rata-rata Harga</p>
                                    <p class="report-mobile-value">
                                        Rp {{ number_format($item->rata_rata_harga, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-base-content/50">
                            Belum ada data supplier termurah.
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        {{-- RIWAYAT BARANG MASUK --}}
        @if (in_array($tampilan, ['all', 'masuk']))
            <div class="report-card">

                <div class="report-section-heading flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="report-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 3v12"></path>
                                    <path d="m7 10 5 5 5-5"></path>
                                    <path d="M5 17v3h14v-3"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-bold">Riwayat Barang Masuk</h2>
                        </div>
                        <p class="mt-2 text-xs text-base-content/60 sm:text-sm">
                            Riwayat barang yang diterima berdasarkan periode terpilih.
                        </p>
                    </div>

                    <a href="{{ $urlJenisCetak('masuk') }}" class="report-print-button no-print">
                        <svg viewBox="0 0 24 24">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                        Cetak
                    </a>
                </div>

                {{-- DESKTOP --}}
                <div class="report-table-wrapper">
                    <table class="report-table">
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
                                    <td class="font-semibold">{{ $detail->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $detail->supplier->nama_supplier ?? '-' }}</td>
                                    <td>{{ number_format($detail->jumlah) }} unit</td>
                                    <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="font-semibold">
                                        Rp {{ number_format($detail->total_harga, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-base-content/50">
                                        Tidak ada data barang masuk pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE --}}
                <div class="report-mobile-list">
                    @forelse ($riwayatMasuk as $detail)
                        <div class="report-mobile-card">
                            <div class="mb-3 flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-base-content">
                                        {{ $detail->barang->nama_barang ?? '-' }}
                                    </p>
                                    <p class="mt-1 break-all text-xs text-base-content/50">
                                        {{ $detail->id_barang_masuk }}
                                    </p>
                                </div>
                                <span class="badge badge-success badge-outline shrink-0 text-xs">
                                    Masuk
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <p class="report-mobile-label">Tanggal</p>
                                    <p class="report-mobile-value">
                                        {{ \Carbon\Carbon::parse($detail->tanggal)->format('d/m/Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="report-mobile-label">Jumlah</p>
                                    <p class="report-mobile-value">
                                        {{ number_format($detail->jumlah) }} Unit
                                    </p>
                                </div>

                                <div class="col-span-2">
                                    <p class="report-mobile-label">Supplier</p>
                                    <p class="report-mobile-value">
                                        {{ $detail->supplier->nama_supplier ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="report-mobile-label">Harga Satuan</p>
                                    <p class="report-mobile-value">
                                        Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="report-mobile-highlight">
                                    <p class="report-mobile-label">Total Harga</p>
                                    <p class="text-sm font-bold text-primary">
                                        Rp {{ number_format($detail->total_harga, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-base-content/50">
                            Tidak ada data barang masuk pada periode ini.
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        {{-- RIWAYAT BARANG KELUAR --}}
        @if (in_array($tampilan, ['all', 'keluar']))
            <div class="report-card">

                <div class="report-section-heading flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="report-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 15V3"></path>
                                    <path d="m7 8 5-5 5 5"></path>
                                    <path d="M5 17v3h14v-3"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-bold">Riwayat Barang Keluar</h2>
                        </div>
                        <p class="mt-2 text-xs text-base-content/60 sm:text-sm">
                            Riwayat barang yang keluar berdasarkan periode terpilih.
                        </p>
                    </div>

                    <a href="{{ $urlJenisCetak('keluar') }}" class="report-print-button no-print">
                        <svg viewBox="0 0 24 24">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                        Cetak
                    </a>
                </div>

                {{-- DESKTOP --}}
                <div class="report-table-wrapper">
                    <table class="report-table">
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
                                    <td class="font-semibold">{{ $detail->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ number_format($detail->jumlah) }} unit</td>
                                    <td>{{ $detail->keterangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-base-content/50">
                                        Tidak ada data barang keluar pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE --}}
                <div class="report-mobile-list">
                    @forelse ($riwayatKeluar as $detail)
                        <div class="report-mobile-card">
                            <div class="mb-3 flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-base-content">
                                        {{ $detail->barang->nama_barang ?? '-' }}
                                    </p>
                                    <p class="mt-1 break-all text-xs text-base-content/50">
                                        {{ $detail->id_barang_keluar }}
                                    </p>
                                </div>
                                <span class="badge badge-warning badge-outline shrink-0 text-xs">
                                    Keluar
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <p class="report-mobile-label">Tanggal</p>
                                    <p class="report-mobile-value">
                                        {{ \Carbon\Carbon::parse($detail->tanggal)->format('d/m/Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="report-mobile-label">Jumlah</p>
                                    <p class="report-mobile-value">
                                        {{ number_format($detail->jumlah) }} Unit
                                    </p>
                                </div>

                                <div class="col-span-2 report-mobile-highlight">
                                    <p class="report-mobile-label">Keterangan</p>
                                    <p class="report-mobile-value">
                                        {{ $detail->keterangan ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-base-content/50">
                            Tidak ada data barang keluar pada periode ini.
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        {{-- STOK AKHIR --}}
        @if (in_array($tampilan, ['all', 'stok']))
            <div class="report-card">

                <div class="report-section-heading flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="report-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="m3 8 9-5 9 5-9 5-9-5Z"></path>
                                    <path d="M3 8v9l9 5 9-5V8"></path>
                                    <path d="M12 13v9"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-bold">Stok Akhir</h2>
                        </div>
                        <p class="mt-2 text-xs text-base-content/60 sm:text-sm">
                            Informasi persediaan barang saat ini.
                        </p>
                    </div>

                    <a href="{{ $urlJenisCetak('stok') }}" class="report-print-button no-print">
                        <svg viewBox="0 0 24 24">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                        Cetak
                    </a>
                </div>

                {{-- DESKTOP --}}
                <div class="report-table-wrapper">
                    <table class="report-table">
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
                                    <td class="font-semibold">{{ $barang->nama_barang }}</td>
                                    <td>{{ number_format($barang->stok) }} unit</td>
                                    <td>
                                        @if ($barang->stok <= 0)
                                            <span class="badge badge-error badge-sm">Habis</span>
                                        @elseif ($barang->stok <= 5)
                                            <span class="badge badge-warning badge-sm">Menipis</span>
                                        @else
                                            <span class="badge badge-success badge-sm">Tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-base-content/50">
                                        Belum ada data stok barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE --}}
                <div class="report-mobile-list">
                    @forelse ($stokAkhir as $barang)
                        <div class="report-mobile-card">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-base-content">
                                        {{ $barang->nama_barang }}
                                    </p>
                                    <p class="mt-1 text-xs text-base-content/50">
                                        {{ $barang->id_barang }}
                                    </p>
                                </div>

                                @if ($barang->stok <= 0)
                                    <span class="badge badge-error badge-sm shrink-0">Habis</span>
                                @elseif ($barang->stok <= 5)
                                    <span class="badge badge-warning badge-sm shrink-0">Menipis</span>
                                @else
                                    <span class="badge badge-success badge-sm shrink-0">Tersedia</span>
                                @endif
                            </div>

                            <div class="mt-3 rounded-lg bg-base-200 p-3">
                                <p class="report-mobile-label">Stok Akhir</p>
                                <p class="text-lg font-bold text-base-content">
                                    {{ number_format($barang->stok) }} Unit
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-base-content/50">
                            Belum ada data stok barang.
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

    </div>
</x-layout>