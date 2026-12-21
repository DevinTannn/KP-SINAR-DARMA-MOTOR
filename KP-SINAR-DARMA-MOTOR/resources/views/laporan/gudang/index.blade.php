<x-layout>
    @php
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $periodeAktif = $periode ?? request('periode', 'bulanan');

        if (!in_array($periodeAktif, ['bulanan', 'tahunan'], true)) {
            $periodeAktif = 'bulanan';
        }

        $bulanAktif = (int) ($bulan ?? request('bulan', now()->month));
        $tahunAktif = (int) ($tahun ?? request('tahun', now()->year));

        if (!array_key_exists($bulanAktif, $namaBulan)) {
            $bulanAktif = now()->month;
        }

        $jenisAktif = request('jenis', $jenis ?? 'semua');

        if ($jenisAktif === 'all') {
            $jenisAktif = 'semua';
        }

        $tabLaporan = [
            'semua' => ['label' => 'Ringkasan', 'icon' => 'chart'],
            'masuk' => ['label' => 'Barang Masuk', 'icon' => 'package-down'],
            'keluar' => ['label' => 'Barang Keluar', 'icon' => 'package-up'],
            'supplier' => ['label' => 'Supplier', 'icon' => 'truck'],
            'terlaris' => ['label' => 'Barang Terlaris', 'icon' => 'trend'],
            'stok' => ['label' => 'Stok Akhir', 'icon' => 'boxes'],
        ];

        if (!array_key_exists($jenisAktif, $tabLaporan)) {
            $jenisAktif = 'semua';
        }

        $urlFilter = [
            'periode' => $periodeAktif,
            'tahun' => $tahunAktif,
        ];

        if ($periodeAktif === 'bulanan') {
            $urlFilter['bulan'] = $bulanAktif;
        }

        $periodeLaporan = $periodeLabel
            ?? (
                $periodeAktif === 'tahunan'
                    ? 'Tahun ' . $tahunAktif
                    : ($namaBulan[$bulanAktif] ?? 'Bulan') . ' ' . $tahunAktif
            );

        $totalMasuk = $ringkasan['total_masuk_unit'] ?? 0;
        $totalKeluar = $ringkasan['total_keluar_unit'] ?? 0;
        $totalStok = $ringkasan['total_stok_akhir'] ?? 0;
        $nilaiMasuk = $ringkasan['total_masuk_nilai'] ?? 0;

        $daftarTahun = $daftarTahun ?? range(2026, now()->year);

        $iconSvg = function ($nama) {
            $icons = [
                'chart' => '<svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-5 5"/></svg>',
                'package-down' => '<svg viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="M12 12v9"/><path d="m8 10 4 2 4-2"/><path d="M12 3v9"/></svg>',
                'package-up' => '<svg viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="M12 12V3"/><path d="m8 7 4-4 4 4"/></svg>',
                'truck' => '<svg viewBox="0 0 24 24"><path d="M3 6h11v11H3z"/><path d="M14 10h4l3 3v4h-7z"/><circle cx="7.5" cy="18" r="1.5"/><circle cx="17.5" cy="18" r="1.5"/></svg>',
                'trend' => '<svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 6-7"/><path d="M15 6h5v5"/></svg>',
                'boxes' => '<svg viewBox="0 0 24 24"><path d="m12 3 8 4.5-8 4.5-8-4.5L12 3Z"/><path d="M4 12v5l8 4 8-4v-5"/><path d="M12 12v9"/><path d="m16 5 4 2.5v5L16 15"/></svg>',
                'print' => '<svg viewBox="0 0 24 24"><path d="M6 9V3h12v6"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6z"/><path d="M18 12h.01"/></svg>',
                'folder' => '<svg viewBox="0 0 24 24"><path d="M3 6a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6Z"/></svg>',
                'filter' => '<svg viewBox="0 0 24 24"><path d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z"/></svg>',
                'search' => '<svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>',
                'reset' => '<svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>',
                'calendar' => '<svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>',
                'money' => '<svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M6 9h.01M18 15h.01"/></svg>',
                'empty' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12h8"/></svg>',
                'save' => '<svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>',
                'close' => '<svg viewBox="0 0 24 24"><path d="m18 6-12 12M6 6l12 12"/></svg>',
                'check' => '<svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg>',
            ];

            return $icons[$nama] ?? $icons['empty'];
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

        .report-page svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        /* NAVIGASI UTAMA */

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
            border-color: var(--color-primary);
            box-shadow: 0 3px 10px color-mix(in srgb, var(--color-primary) 20%, transparent);
        }

        .report-main-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .report-main-link:focus-visible {
            outline: 3px solid color-mix(in srgb, var(--color-primary) 35%, transparent);
            outline-offset: 2px;
        }

        /* HEADER LAPORAN */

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

        .report-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 10px 15px;
            border: 1px solid color-mix(in srgb, currentColor 14%, transparent);
            border-radius: 9px;
            background: var(--color-base-100);
            color: var(--color-base-content);
            font-size: .83rem;
            font-weight: 700;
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

        .report-btn:focus-visible,
        .report-tab:focus-visible,
        .report-control:focus-visible {
            outline: 3px solid color-mix(in srgb, var(--color-primary) 30%, transparent);
            outline-offset: 2px;
        }

        .report-btn:disabled {
            opacity: .5;
            cursor: not-allowed;
            transform: none;
        }

        .report-surface,
        .report-card {
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 10%, transparent);
            border-radius: 14px;
        }

        .report-card {
            min-width: 0;
            overflow: hidden;
            margin-bottom: 19px;
        }

        .report-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 17px 19px;
            border-bottom: 1px solid color-mix(in srgb, currentColor 9%, transparent);
        }

        .report-card-title {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .report-card-title h3 {
            margin: 0;
            font-size: .95rem;
            font-weight: 750;
        }

        .report-card-title p {
            margin-top: 4px;
            font-size: .77rem;
            opacity: .6;
        }

        .report-section-icon,
        .report-summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 10px;
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 10%, transparent);
        }

        /* FILTER */

        .report-filter {
            padding: 19px;
            margin-bottom: 23px;
        }

        .report-filter-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 19px;
        }

        .report-filter-heading h2 {
            margin: 0;
            font-size: .97rem;
            font-weight: 750;
        }

        .report-filter-heading p {
            margin-top: 3px;
            font-size: .77rem;
            opacity: .6;
        }

        .report-filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .report-field {
            min-width: 0;
        }

        .report-field label {
            display: block;
            margin-bottom: 7px;
            font-size: .8rem;
            font-weight: 700;
        }

        .report-control {
            width: 100%;
            min-height: 44px;
            padding: 9px 12px;
            border: 1px solid color-mix(in srgb, currentColor 15%, transparent);
            border-radius: 9px;
            outline: none;
            background: var(--color-base-100);
            color: var(--color-base-content);
            font-size: .84rem;
            transition: .2s ease;
        }

        .report-control:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-primary) 11%, transparent);
        }

        .report-filter-actions {
            display: flex;
            align-items: flex-end;
            gap: 9px;
            grid-column: 1 / -1;
        }

        .report-filter-actions .report-btn {
            flex: 1;
        }

        /* PERIODE */

        .report-period {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 17px;
        }

        .report-period h2 {
            margin: 0;
            font-size: 1.02rem;
            font-weight: 750;
        }

        .report-period p {
            margin-top: 4px;
            font-size: .79rem;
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
            font-weight: 750;
        }

        /* TAB LAPORAN */

        .report-tabs-wrapper {
            width: 100%;
            min-width: 0;
            margin-bottom: 20px;
        }

        .report-tabs {
            display: flex;
            flex-wrap: nowrap;
            gap: 5px;
            padding: 4px;
            overflow-x: auto;
            border-bottom: 1px solid color-mix(in srgb, currentColor 11%, transparent);
            scrollbar-width: thin;
            -webkit-overflow-scrolling: touch;
        }

        .report-tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 41px;
            padding: 10px 13px;
            border-bottom: 2px solid transparent;
            border-radius: 8px 8px 0 0;
            color: var(--color-base-content);
            opacity: .68;
            text-decoration: none;
            white-space: nowrap;
            font-size: .8rem;
            font-weight: 700;
            transition: .2s ease;
        }

        .report-tab:hover,
        .report-tab.active {
            color: var(--color-primary);
            opacity: 1;
            background: color-mix(in srgb, var(--color-primary) 7%, transparent);
        }

        .report-tab.active {
            border-bottom-color: var(--color-primary);
        }

        /* KARTU RINGKASAN */

        .report-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 22px;
        }

        .report-summary-card {
            min-width: 0;
            padding: 16px;
            border: 1px solid color-mix(in srgb, currentColor 10%, transparent);
            border-radius: 13px;
            background: var(--color-base-100);
            transition: .2s ease;
        }

        .report-summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 18px color-mix(in srgb, currentColor 6%, transparent);
        }

        .report-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 9px;
            margin-bottom: 14px;
        }

        .report-summary-label {
            font-size: .77rem;
            font-weight: 700;
            opacity: .65;
        }

        .report-summary-value {
            font-size: clamp(1.25rem, 2vw, 1.65rem);
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -.04em;
            overflow-wrap: anywhere;
        }

        .report-summary-description {
            margin-top: 6px;
            font-size: .71rem;
            opacity: .55;
        }

        /* TABEL */

        .report-table-wrapper {
            width: 100%;
            min-width: 0;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .report-table {
            width: 100%;
            min-width: 620px;
            border-collapse: collapse;
            font-size: .81rem;
            white-space: nowrap;
        }

        .report-table th {
            padding: 13px 14px;
            text-align: left;
            font-size: .74rem;
            font-weight: 750;
            background: color-mix(in srgb, currentColor 4%, transparent);
            border-bottom: 1px solid color-mix(in srgb, currentColor 10%, transparent);
        }

        .report-table td {
            padding: 13px 14px;
            vertical-align: middle;
            border-bottom: 1px solid color-mix(in srgb, currentColor 8%, transparent);
        }

        .report-table tbody tr:last-child td {
            border-bottom: none;
        }

        .report-table tbody tr:hover {
            background: color-mix(in srgb, var(--color-primary) 4%, transparent);
        }

        .report-table .text-center {
            text-align: center;
        }

        .report-table .text-right {
            text-align: right;
        }

        .report-table .font-semibold {
            font-weight: 700;
        }

        .report-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 9px;
            border-radius: 7px;
            background: color-mix(in srgb, var(--color-primary) 10%, transparent);
            color: var(--color-primary);
            font-size: .75rem;
            font-weight: 750;
        }

        /* DATA KOSONG */

        .report-empty {
            padding: 38px 20px;
            text-align: center;
        }

        .report-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            margin: 0 auto 13px;
            border-radius: 14px;
            background: color-mix(in srgb, var(--color-primary) 9%, transparent);
            color: var(--color-primary);
        }

        .report-empty h4 {
            margin-bottom: 5px;
            font-size: .9rem;
            font-weight: 750;
        }

        .report-empty p {
            font-size: .78rem;
            opacity: .6;
        }

        .report-archive-action {
            display: flex;
            justify-content: flex-end;
            margin: 22px 0;
        }

        /* MODAL SIMPAN ARSIP */

        .archive-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, .58);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
        }

        .archive-modal.show {
            display: flex;
            animation: modalFadeIn .2s ease;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .archive-modal-dialog {
            width: 100%;
            max-width: 510px;
            max-height: 90vh;
            overflow-y: auto;
            border: 1px solid color-mix(in srgb, currentColor 10%, transparent);
            border-radius: 18px;
            background: var(--color-base-100);
            color: var(--color-base-content);
            box-shadow: 0 24px 70px rgba(0, 0, 0, .25);
            animation: modalSlideIn .25s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(15px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .archive-modal-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 21px 22px 17px;
            border-bottom: 1px solid color-mix(in srgb, currentColor 9%, transparent);
        }

        .archive-modal-heading {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .archive-modal-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 12px;
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 11%, transparent);
        }

        .archive-modal-heading h2 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .archive-modal-heading p {
            margin-top: 4px;
            font-size: .77rem;
            opacity: .6;
        }

        .archive-modal-close {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border: none;
            border-radius: 9px;
            background: color-mix(in srgb, currentColor 6%, transparent);
            color: var(--color-base-content);
            cursor: pointer;
        }

        .archive-modal-close:hover {
            color: var(--color-error);
            background: color-mix(in srgb, var(--color-error) 10%, transparent);
        }

        .archive-modal-body {
            padding: 20px 22px;
        }

        .archive-period-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1px solid color-mix(in srgb, var(--color-primary) 18%, transparent);
            border-radius: 11px;
            background: color-mix(in srgb, var(--color-primary) 6%, transparent);
        }

        .archive-period-info span {
            font-size: .78rem;
            opacity: .7;
        }

        .archive-period-info strong {
            font-size: .84rem;
            color: var(--color-primary);
        }

        .archive-category-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .archive-category-heading h3 {
            margin: 0;
            font-size: .87rem;
            font-weight: 750;
        }

        .archive-category-actions {
            display: flex;
            gap: 10px;
        }

        .archive-category-actions button {
            padding: 3px 0;
            border: none;
            background: transparent;
            color: var(--color-primary);
            font-size: .73rem;
            font-weight: 700;
            cursor: pointer;
        }

        .archive-category-actions button:hover {
            text-decoration: underline;
        }

        .archive-category-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .archive-category-option {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            min-height: 58px;
            padding: 11px 12px;
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 11px;
            background: var(--color-base-100);
            cursor: pointer;
            transition: .18s ease;
        }

        .archive-category-option:hover {
            border-color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 5%, transparent);
        }

        .archive-category-option:has(input:checked) {
            border-color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 8%, transparent);
        }

        .archive-category-option input {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            accent-color: var(--color-primary);
            cursor: pointer;
        }

        .archive-category-text {
            min-width: 0;
        }

        .archive-category-text strong {
            display: block;
            font-size: .79rem;
            font-weight: 700;
        }

        .archive-category-text small {
            display: block;
            margin-top: 3px;
            font-size: .68rem;
            opacity: .55;
            line-height: 1.35;
        }

        .archive-modal-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 11px 12px;
            margin-top: 16px;
            border-radius: 10px;
            background: color-mix(in srgb, currentColor 5%, transparent);
            font-size: .73rem;
            line-height: 1.5;
            opacity: .75;
        }

        .archive-modal-note svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .archive-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            padding: 16px 22px 20px;
            border-top: 1px solid color-mix(in srgb, currentColor 9%, transparent);
        }

        .archive-modal-footer button {
            min-width: 115px;
        }

        .archive-selected-count {
            margin-top: 11px;
            font-size: .73rem;
            opacity: .6;
        }

        /* TABLET */

        @media (max-width: 1024px) {
            .report-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .report-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* MOBILE */

        @media (max-width: 640px) {
            .report-page {
                width: 100%;
                max-width: 100%;
                min-width: 0;
                padding: 0;
                overflow: visible;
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
                padding: 8px 3px;
                font-size: .7rem;
                text-align: center;
            }

            /* Header tetap sejajar pada mobile */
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

            .report-filter {
                width: 100%;
                padding: 13px;
                margin-bottom: 18px;
            }

            .report-filter-heading {
                gap: 9px;
                margin-bottom: 15px;
            }

            .report-filter-heading h2 {
                font-size: .9rem;
            }

            .report-filter-heading p {
                font-size: .7rem;
            }

            .report-filter-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
            }

            .report-field {
                width: 100%;
                min-width: 0;
            }

            .report-field label {
                font-size: .75rem;
            }

            .report-control {
                width: 100%;
                min-width: 0;
                min-height: 43px;
                font-size: .8rem;
            }

            .report-filter-actions {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, .75fr);
                gap: 7px;
                width: 100%;
            }

            .report-filter-actions .report-btn {
                width: 100%;
                min-width: 0;
                min-height: 43px;
                padding: 8px 5px;
                gap: 5px;
                font-size: .7rem;
                white-space: normal;
            }

            .report-period {
                align-items: flex-start;
                flex-direction: column;
                gap: 9px;
                margin-bottom: 14px;
            }

            .report-period h2 {
                font-size: .95rem;
            }

            .report-period p {
                font-size: .72rem;
            }

            .report-period-label {
                max-width: 100%;
                padding: 7px 10px;
                font-size: .73rem;
            }

            .report-tabs-wrapper {
                width: 100%;
                max-width: 100%;
                overflow: visible;
                margin-bottom: 17px;
            }

            .report-tabs {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                width: 100%;
                padding: 0;
                overflow: visible;
                border-bottom: none;
            }

            .report-tab {
                display: flex;
                align-items: center;
                justify-content: flex-start;
                gap: 9px;
                width: 100%;
                min-width: 0;
                min-height: 48px;
                padding: 10px 11px;
                border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
                border-radius: 10px;
                background: var(--color-base-100);
                font-size: .72rem;
                white-space: normal;
                line-height: 1.3;
                opacity: 1;
            }

            .report-tab svg {
                width: 18px;
                height: 18px;
                flex-shrink: 0;
            }

            .report-tab.active {
                color: var(--color-primary);
                background: color-mix(in srgb, var(--color-primary) 9%, var(--color-base-100));
                border-color: var(--color-primary);
            }

            .report-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
                margin-bottom: 17px;
            }

            .report-summary-card {
                min-width: 0;
                padding: 11px;
                border-radius: 11px;
            }

            .report-summary-top {
                align-items: flex-start;
                gap: 5px;
                margin-bottom: 10px;
            }

            .report-summary-label {
                min-width: 0;
                font-size: .67rem;
                line-height: 1.4;
            }

            .report-summary-icon {
                width: 29px;
                height: 29px;
            }

            .report-summary-icon svg {
                width: 16px;
                height: 16px;
            }

            .report-summary-value {
                font-size: 1.12rem;
                line-height: 1.3;
                overflow-wrap: anywhere;
            }

            .report-summary-description {
                font-size: .62rem;
                line-height: 1.4;
            }

            .report-card {
                width: 100%;
                min-width: 0;
                margin-bottom: 14px;
                border-radius: 12px;
            }

            .report-card-header {
                padding: 12px;
            }

            .report-card-title {
                gap: 9px;
            }

            .report-card-title h3 {
                font-size: .83rem;
            }

            .report-card-title p {
                font-size: .68rem;
                line-height: 1.4;
            }

            .report-section-icon {
                width: 33px;
                height: 33px;
            }

            .report-section-icon svg {
                width: 17px;
                height: 17px;
            }

            .report-table-wrapper {
                width: 100%;
                min-width: 0;
                padding: 10px;
                overflow: visible;
            }

            .report-table {
                display: block;
                width: 100%;
                min-width: 0;
                border-collapse: separate;
                border-spacing: 0;
                white-space: normal;
                font-size: .76rem;
            }

            .report-table thead {
                display: none;
            }

            .report-table tbody {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 11px;
                width: 100%;
            }

            .report-table tbody tr {
                display: block;
                width: 100%;
                min-width: 0;
                padding: 10px 12px;
                background: var(--color-base-100);
                border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
                border-radius: 11px;
            }

            .report-table tbody tr:hover {
                background: var(--color-base-100);
            }

            .report-table tbody td {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 12px;
                width: 100%;
                min-width: 0;
                padding: 9px 0;
                border-bottom: 1px solid color-mix(in srgb, currentColor 8%, transparent);
                text-align: right;
                white-space: normal;
                overflow-wrap: anywhere;
                word-break: break-word;
                line-height: 1.45;
            }

            .report-table tbody td:last-child {
                border-bottom: none;
            }

            .report-table tbody td::before {
                content: attr(data-label);
                flex: 0 0 42%;
                max-width: 42%;
                color: color-mix(in srgb, var(--color-base-content) 62%, transparent);
                font-size: .7rem;
                font-weight: 650;
                text-align: left;
                overflow-wrap: anywhere;
            }

            .report-table tbody td > * {
                max-width: 58%;
                overflow-wrap: anywhere;
            }

            .report-table tbody td.text-center,
            .report-table tbody td.text-right {
                text-align: right;
            }

            .report-table tbody td .report-badge {
                display: inline-flex;
                max-width: 58%;
                white-space: normal;
                text-align: right;
                justify-content: flex-end;
            }

            .report-table tbody td[data-label="No."] {
                justify-content: flex-start;
                padding-bottom: 9px;
                margin-bottom: 2px;
                color: var(--color-primary);
                font-size: .72rem;
                font-weight: 750;
            }

            .report-table tbody td[data-label="No."]::before {
                flex: 0 0 auto;
                max-width: none;
                color: var(--color-primary);
                content: "Data ke-";
            }

            .report-empty {
                padding: 25px 12px;
            }

            .report-empty h4 {
                font-size: .82rem;
            }

            .report-empty p {
                font-size: .7rem;
                line-height: 1.5;
            }

            .report-archive-action {
                width: 100%;
                margin: 17px 0;
            }

            .report-archive-action .report-btn {
                display: flex;
                width: 100%;
                min-height: 45px;
                justify-content: center;
                font-size: .78rem;
            }

            .archive-modal {
                align-items: flex-end;
                padding: 10px;
            }

            .archive-modal-dialog {
                max-width: 100%;
                max-height: 88vh;
                border-radius: 18px 18px 14px 14px;
            }

            .archive-modal-header {
                padding: 17px 16px 14px;
            }

            .archive-modal-body {
                padding: 16px;
            }

            .archive-modal-heading h2 {
                font-size: .95rem;
            }

            .archive-modal-heading p {
                font-size: .7rem;
            }

            .archive-period-info {
                align-items: flex-start;
                flex-direction: column;
                gap: 5px;
                padding: 11px;
            }

            .archive-category-list {
                grid-template-columns: minmax(0, 1fr);
                gap: 8px;
            }

            .archive-category-option {
                min-height: 53px;
                padding: 9px 11px;
            }

            .archive-modal-footer {
                padding: 13px 16px 16px;
            }

            .archive-modal-footer button {
                flex: 1;
                min-width: 0;
            }
        }

        @media (max-width: 380px) {
            .report-filter-actions {
                grid-template-columns: minmax(0, 1fr);
            }

            .report-filter-actions .report-btn {
                min-height: 42px;
            }

            .report-summary-grid {
                gap: 7px;
            }

            .report-summary-card {
                padding: 9px;
            }

            .report-summary-label {
                font-size: .63rem;
            }

            .report-summary-value {
                font-size: 1rem;
            }

            .report-tabs {
                gap: 6px;
            }

            .report-tab {
                min-height: 45px;
                padding: 8px;
                gap: 6px;
                font-size: .67rem;
            }

            .report-table-wrapper {
                padding: 7px;
            }

            .report-table tbody tr {
                padding: 9px;
            }

            .report-table tbody td {
                gap: 7px;
                font-size: .71rem;
            }

            .report-table tbody td::before {
                flex-basis: 40%;
                max-width: 40%;
                font-size: .65rem;
            }

            .report-table tbody td > * {
                max-width: 60%;
            }

            .report-main-link {
                font-size: .64rem;
            }
        }

        /* CETAK LAPORAN */

        @media print {
            .no-print,
            .report-filter,
            .report-tabs-wrapper,
            .report-archive-action,
            .archive-modal {
                display: none !important;
            }

            .report-page {
                color: #000 !important;
                overflow: visible;
            }

            .report-card,
            .report-summary-card {
                border: 1px solid #ddd !important;
                box-shadow: none !important;
                break-inside: avoid;
            }

            .report-table {
                display: table !important;
                width: 100% !important;
                min-width: 0 !important;
                white-space: normal !important;
                font-size: 10px !important;
            }

            .report-table thead {
                display: table-header-group !important;
            }

            .report-table tbody {
                display: table-row-group !important;
            }

            .report-table tbody tr {
                display: table-row !important;
                padding: 0 !important;
                border: none !important;
            }

            .report-table tbody td {
                display: table-cell !important;
                padding: 7px !important;
                border-bottom: 1px solid #ddd !important;
                text-align: left !important;
            }

            .report-table tbody td::before {
                display: none !important;
                content: none !important;
            }
        }
    </style>

    <div class="report-page">

        {{-- HEADER --}}
        <div class="report-header">
            <div class="report-heading">
                <div class="report-heading-icon">
                    {!! $iconSvg('chart') !!}
                </div>

                <div class="report-heading-text">
                    <h1>Laporan Persediaan</h1>
                    <p>Informasi dan rekapitulasi aktivitas persediaan barang.</p>
                </div>
            </div>
        </div>

        {{-- FILTER LAPORAN --}}
        <section class="report-surface report-filter no-print">
            <div class="report-filter-heading">
                <div class="report-section-icon">
                    {!! $iconSvg('filter') !!}
                </div>
                <div>
                    <h2>Filter Laporan</h2>
                    <p>Pilih jenis periode dan rentang waktu laporan.</p>
                </div>
            </div>

            <form action="{{ route('laporan.index') }}" method="GET" id="formFilterLaporan">
                <input type="hidden" name="mode" value="laporan">
                <input type="hidden" name="jenis" value="{{ $jenisAktif }}">

                <div class="report-filter-grid">
                    <div class="report-field">
                        <label for="periode">Jenis Periode</label>
                        <select name="periode" id="periode" class="report-control">
                            <option value="bulanan" {{ $periodeAktif === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                            <option value="tahunan" {{ $periodeAktif === 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                        </select>
                    </div>

                    <div class="report-field" id="fieldBulan"
                         style="{{ $periodeAktif === 'tahunan' ? 'display:none;' : '' }}">
                        <label for="bulan">Bulan</label>
                        <select name="bulan" id="bulan" class="report-control"
                                {{ $periodeAktif === 'tahunan' ? 'disabled' : '' }}>
                            @foreach($namaBulan as $angka => $nama)
                                <option value="{{ $angka }}" {{ $bulanAktif === $angka ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="report-field">
                        <label for="tahun">Tahun</label>
                        <select name="tahun" id="tahun" class="report-control">
                            @foreach($daftarTahun as $thn)
                                <option value="{{ $thn }}" {{ $tahunAktif === (int) $thn ? 'selected' : '' }}>
                                    {{ $thn }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="report-filter-actions">
                        <button type="submit" class="report-btn report-btn-primary">
                            {!! $iconSvg('search') !!}
                            Tampilkan Laporan
                        </button>

                        <a href="{{ route('laporan.index', ['mode' => 'laporan']) }}" class="report-btn">
                            {!! $iconSvg('reset') !!}
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </section>

        {{-- INFORMASI PERIODE --}}
        <div class="report-period">
            <div>
                <h2>{{ $tabLaporan[$jenisAktif]['label'] ?? 'Ringkasan Laporan' }}</h2>
                <p>Data persediaan berdasarkan periode yang dipilih.</p>
            </div>

            <div class="report-period-label">
                {!! $iconSvg('calendar') !!}
                {{ $periodeLaporan }}
            </div>
        </div>

        {{-- TAB KATEGORI --}}
        <div class="report-tabs-wrapper no-print">
            <div class="report-tabs">
                @foreach($tabLaporan as $key => $tab)
                    <a href="{{ route('laporan.index', array_merge($urlFilter, ['mode' => 'laporan', 'jenis' => $key])) }}"
                       class="report-tab {{ $jenisAktif === $key ? 'active' : '' }}">
                        {!! $iconSvg($tab['icon']) !!}
                        <span>{{ $tab['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- RINGKASAN --}}
        @if($jenisAktif === 'semua')
            <div class="report-summary-grid">
                <div class="report-summary-card">
                    <div class="report-summary-top">
                        <span class="report-summary-label">Total Barang Masuk</span>
                        <div class="report-summary-icon">{!! $iconSvg('package-down') !!}</div>
                    </div>
                    <div class="report-summary-value">{{ number_format($totalMasuk, 0, ',', '.') }}</div>
                    <div class="report-summary-description">Total unit barang masuk</div>
                </div>

                <div class="report-summary-card">
                    <div class="report-summary-top">
                        <span class="report-summary-label">Total Barang Keluar</span>
                        <div class="report-summary-icon">{!! $iconSvg('package-up') !!}</div>
                    </div>
                    <div class="report-summary-value">{{ number_format($totalKeluar, 0, ',', '.') }}</div>
                    <div class="report-summary-description">Total unit barang keluar</div>
                </div>

                <div class="report-summary-card">
                    <div class="report-summary-top">
                        <span class="report-summary-label">Total Stok Akhir</span>
                        <div class="report-summary-icon">{!! $iconSvg('boxes') !!}</div>
                    </div>
                    <div class="report-summary-value">{{ number_format($totalStok, 0, ',', '.') }}</div>
                    <div class="report-summary-description">Total seluruh stok barang</div>
                </div>

                <div class="report-summary-card">
                    <div class="report-summary-top">
                        <span class="report-summary-label">Nilai Barang Masuk</span>
                        <div class="report-summary-icon">{!! $iconSvg('money') !!}</div>
                    </div>
                    <div class="report-summary-value" style="font-size:1.2rem;">
                        Rp{{ number_format($nilaiMasuk, 0, ',', '.') }}
                    </div>
                    <div class="report-summary-description">Total nilai pembelian barang</div>
                </div>
            </div>
        @endif

        {{-- BARANG TERLARIS --}}
        @if(in_array($jenisAktif, ['semua', 'terlaris']))
            <section class="report-card">
                <div class="report-card-header">
                    <div class="report-card-title">
                        <div class="report-section-icon">{!! $iconSvg('trend') !!}</div>
                        <div>
                            <h3>Barang Terlaris</h3>
                            <p>Daftar barang dengan jumlah keluar terbanyak.</p>
                        </div>
                    </div>
                </div>

                <div class="report-table-wrapper">
                    @if(isset($barangTerlaris) && $barangTerlaris->count())
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th class="text-center">No.</th>
                                    <th>Nama Barang</th>
                                    <th>Kode Barang</th>
                                    <th class="text-right">Jumlah Keluar</th>
                                    <th class="text-center">Transaksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barangTerlaris as $index => $item)
                                    <tr>
                                        <td data-label="No." class="text-center">{{ $index + 1 }}</td>
                                        <td data-label="Nama Barang" class="font-semibold">{{ $item->barang->nama_barang ?? '-' }}</td>
                                        <td data-label="Kode Barang">{{ $item->id_barang }}</td>
                                        <td data-label="Jumlah Keluar" class="text-right">
                                            <span class="report-badge">{{ number_format($item->total_keluar ?? 0, 0, ',', '.') }}</span>
                                        </td>
                                        <td data-label="Transaksi" class="text-center">{{ number_format($item->jumlah_transaksi ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="report-empty">
                            <div class="report-empty-icon">{!! $iconSvg('empty') !!}</div>
                            <h4>Belum Ada Data Barang Terlaris</h4>
                            <p>Data barang keluar belum tersedia pada periode ini.</p>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- REKOMENDASI SUPPLIER --}}
        @if(in_array($jenisAktif, ['semua', 'supplier']))
            <section class="report-card">
                <div class="report-card-header">
                    <div class="report-card-title">
                        <div class="report-section-icon">{!! $iconSvg('truck') !!}</div>
                        <div>
                            <h3>Rekomendasi Supplier</h3>
                            <p>Supplier dengan harga pembelian terendah berdasarkan periode laporan.</p>
                        </div>
                    </div>
                </div>

                <div class="report-table-wrapper">
                    @if(isset($rekomendasiSupplier) && $rekomendasiSupplier->count())
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th class="text-center">No.</th>
                                    <th>Nama Barang</th>
                                    <th>Supplier</th>
                                    <th class="text-right">Harga Terendah</th>
                                    <th class="text-right">Rata-rata Harga</th>
                                    <th class="text-center">Terakhir Masuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rekomendasiSupplier as $index => $item)
                                    <tr>
                                        <td data-label="No." class="text-center">{{ $index + 1 }}</td>
                                        <td data-label="Nama Barang" class="font-semibold">{{ $item->barang->nama_barang ?? '-' }}</td>
                                        <td data-label="Supplier">{{ $item->supplier->nama_supplier ?? '-' }}</td>
                                        <td data-label="Harga Terendah" class="text-right">Rp{{ number_format($item->harga_terendah ?? 0, 0, ',', '.') }}</td>
                                        <td data-label="Rata-rata Harga" class="text-right">Rp{{ number_format($item->rata_rata_harga ?? 0, 0, ',', '.') }}</td>
                                        <td data-label="Terakhir Masuk" class="text-center">
                                            {{ $item->terakhir_masuk ? \Carbon\Carbon::parse($item->terakhir_masuk)->format('d/m/Y') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="report-empty">
                            <div class="report-empty-icon">{!! $iconSvg('empty') !!}</div>
                            <h4>Belum Ada Data Supplier</h4>
                            <p>Data harga supplier belum tersedia pada periode ini.</p>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- RIWAYAT BARANG MASUK --}}
        @if(in_array($jenisAktif, ['semua', 'masuk']))
            <section class="report-card">
                <div class="report-card-header">
                    <div class="report-card-title">
                        <div class="report-section-icon">{!! $iconSvg('package-down') !!}</div>
                        <div>
                            <h3>Riwayat Barang Masuk</h3>
                            <p>Daftar transaksi barang masuk pada periode laporan.</p>
                        </div>
                    </div>
                </div>

                <div class="report-table-wrapper">
                    @if(isset($riwayatMasuk) && $riwayatMasuk->count())
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th class="text-center">No.</th>
                                    <th>Tanggal</th>
                                    <th>Nama Barang</th>
                                    <th>Supplier</th>
                                    <th class="text-right">Jumlah</th>
                                    <th class="text-right">Harga Satuan</th>
                                    <th class="text-right">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayatMasuk as $index => $item)
                                    <tr>
                                        <td data-label="No." class="text-center">{{ $index + 1 }}</td>
                                        <td data-label="Tanggal">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                        <td data-label="Nama Barang" class="font-semibold">{{ $item->barang->nama_barang ?? '-' }}</td>
                                        <td data-label="Supplier">{{ $item->supplier->nama_supplier ?? '-' }}</td>
                                        <td data-label="Jumlah" class="text-right">{{ number_format($item->jumlah ?? 0, 0, ',', '.') }}</td>
                                        <td data-label="Harga Satuan" class="text-right">Rp{{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}</td>
                                        <td data-label="Total Harga" class="text-right">Rp{{ number_format($item->total_harga ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="report-empty">
                            <div class="report-empty-icon">{!! $iconSvg('empty') !!}</div>
                            <h4>Belum Ada Barang Masuk</h4>
                            <p>Tidak ada transaksi barang masuk pada periode ini.</p>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- RIWAYAT BARANG KELUAR --}}
        @if(in_array($jenisAktif, ['semua', 'keluar']))
            <section class="report-card">
                <div class="report-card-header">
                    <div class="report-card-title">
                        <div class="report-section-icon">{!! $iconSvg('package-up') !!}</div>
                        <div>
                            <h3>Riwayat Barang Keluar</h3>
                            <p>Daftar transaksi barang keluar pada periode laporan.</p>
                        </div>
                    </div>
                </div>

                <div class="report-table-wrapper">
                    @if(isset($riwayatKeluar) && $riwayatKeluar->count())
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th class="text-center">No.</th>
                                    <th>Tanggal</th>
                                    <th>Nama Barang</th>
                                    <th class="text-right">Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayatKeluar as $index => $item)
                                    <tr>
                                        <td data-label="No." class="text-center">{{ $index + 1 }}</td>
                                        <td data-label="Tanggal">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                        <td data-label="Nama Barang" class="font-semibold">{{ $item->barang->nama_barang ?? '-' }}</td>
                                        <td data-label="Jumlah" class="text-right">{{ number_format($item->jumlah ?? 0, 0, ',', '.') }}</td>
                                        <td data-label="Keterangan">{{ $item->keterangan ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="report-empty">
                            <div class="report-empty-icon">{!! $iconSvg('empty') !!}</div>
                            <h4>Belum Ada Barang Keluar</h4>
                            <p>Tidak ada transaksi barang keluar pada periode ini.</p>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- STOK AKHIR --}}
        @if(in_array($jenisAktif, ['semua', 'stok']))
            <section class="report-card">
                <div class="report-card-header">
                    <div class="report-card-title">
                        <div class="report-section-icon">{!! $iconSvg('boxes') !!}</div>
                        <div>
                            <h3>Stok Akhir Barang</h3>
                            <p>Informasi jumlah stok barang saat ini.</p>
                        </div>
                    </div>
                </div>

                <div class="report-table-wrapper">
                    @if(isset($stokAkhir) && $stokAkhir->count())
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th class="text-center">No.</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th class="text-right">Stok Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stokAkhir as $index => $item)
                                    <tr>
                                        <td data-label="No." class="text-center">{{ $index + 1 }}</td>
                                        <td data-label="Kode Barang">{{ $item->id_barang }}</td>
                                        <td data-label="Nama Barang" class="font-semibold">{{ $item->nama_barang }}</td>
                                        <td data-label="Kategori">{{ $item->kategori ?? '-' }}</td>
                                        <td data-label="Stok Akhir" class="text-right">
                                            <span class="report-badge">{{ number_format($item->stok ?? 0, 0, ',', '.') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="report-empty">
                            <div class="report-empty-icon">{!! $iconSvg('empty') !!}</div>
                            <h4>Belum Ada Data Stok</h4>
                            <p>Data stok barang belum tersedia.</p>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- TOMBOL BUKA MODAL --}}
        <div class="report-archive-action no-print">
            <button type="button"
                    class="report-btn report-btn-primary"
                    id="btnBukaModalArsip">
                {!! $iconSvg('save') !!}
                Simpan ke Arsip
            </button>
        </div>

    </div>

    {{-- MODAL SIMPAN LAPORAN --}}
    <div class="archive-modal no-print"
         id="modalArsip"
         aria-hidden="true">

        <div class="archive-modal-dialog"
             role="dialog"
             aria-modal="true"
             aria-labelledby="judulModalArsip">

            <div class="archive-modal-header">
                <div class="archive-modal-heading">
                    <div class="archive-modal-icon">
                        {!! $iconSvg('save') !!}
                    </div>

                    <div>
                        <h2 id="judulModalArsip">Simpan Laporan</h2>
                        <p>Pilih kategori laporan yang ingin diarsipkan.</p>
                    </div>
                </div>

                <button type="button"
                        class="archive-modal-close"
                        id="btnTutupModalArsip"
                        aria-label="Tutup modal">
                    {!! $iconSvg('close') !!}
                </button>
            </div>

            <form action="{{ route('laporan.store') }}"
                  method="POST"
                  id="formSimpanArsip">

                @csrf

                <div class="archive-modal-body">

                    <div class="archive-period-info">
                        <span>Periode laporan</span>
                        <strong>{{ $periodeLaporan }}</strong>
                    </div>

                    <div class="archive-category-heading">
                        <h3>Kategori Laporan</h3>

                        <div class="archive-category-actions">
                            <button type="button" id="btnPilihSemua">
                                Pilih Semua
                            </button>

                            <button type="button" id="btnBatalkanSemua">
                                Batalkan
                            </button>
                        </div>
                    </div>

                    <div class="archive-category-list">

                        <label class="archive-category-option">
                            <input type="checkbox"
                                   name="jenis_laporan[]"
                                   value="semua"
                                   class="kategori-arsip"
                                   checked>

                            <span class="archive-category-text">
                                <strong>Ringkasan</strong>
                                <small>Rekapitulasi informasi persediaan.</small>
                            </span>
                        </label>

                        <label class="archive-category-option">
                            <input type="checkbox"
                                   name="jenis_laporan[]"
                                   value="masuk"
                                   class="kategori-arsip"
                                   checked>

                            <span class="archive-category-text">
                                <strong>Barang Masuk</strong>
                                <small>Riwayat transaksi barang masuk.</small>
                            </span>
                        </label>

                        <label class="archive-category-option">
                            <input type="checkbox"
                                   name="jenis_laporan[]"
                                   value="keluar"
                                   class="kategori-arsip"
                                   checked>

                            <span class="archive-category-text">
                                <strong>Barang Keluar</strong>
                                <small>Riwayat transaksi barang keluar.</small>
                            </span>
                        </label>

                        <label class="archive-category-option">
                            <input type="checkbox"
                                   name="jenis_laporan[]"
                                   value="supplier"
                                   class="kategori-arsip"
                                   checked>

                            <span class="archive-category-text">
                                <strong>Rekomendasi Supplier</strong>
                                <small>Perbandingan harga supplier.</small>
                            </span>
                        </label>

                        <label class="archive-category-option">
                            <input type="checkbox"
                                   name="jenis_laporan[]"
                                   value="terlaris"
                                   class="kategori-arsip"
                                   checked>

                            <span class="archive-category-text">
                                <strong>Barang Terlaris</strong>
                                <small>Peringkat barang berdasarkan jumlah keluar.</small>
                            </span>
                        </label>

                        <label class="archive-category-option">
                            <input type="checkbox"
                                   name="jenis_laporan[]"
                                   value="stok"
                                   class="kategori-arsip"
                                   checked>

                            <span class="archive-category-text">
                                <strong>Stok Akhir</strong>
                                <small>Informasi stok akhir seluruh barang.</small>
                            </span>
                        </label>

                    </div>

                    <div class="archive-selected-count" id="jumlahKategoriTerpilih">
                        6 dari 6 kategori dipilih
                    </div>

                    <div class="archive-modal-note">
                        {!! $iconSvg('empty') !!}

                        <span>
                            Data yang disimpan akan menjadi snapshot laporan pada periode ini.
                            Kategori yang tidak dipilih tidak akan ditampilkan pada detail maupun hasil cetak arsip.
                        </span>
                    </div>
                </div>

                <input type="hidden" name="periode" value="{{ $periodeAktif }}">
                <input type="hidden" name="tahun" value="{{ $tahunAktif }}">

                @if($periodeAktif === 'bulanan')
                    <input type="hidden" name="bulan" value="{{ $bulanAktif }}">
                @endif

                <div class="archive-modal-footer">
                    <button type="button"
                            class="report-btn"
                            id="btnBatalSimpanArsip">
                        Batal
                    </button>

                    <button type="submit"
                            class="report-btn report-btn-primary"
                            id="btnKonfirmasiSimpan">
                        {!! $iconSvg('save') !!}
                        Simpan Laporan
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
            |--------------------------------------------------------------------------
            | FILTER PERIODE
            |--------------------------------------------------------------------------
            */

            const periodeSelect = document.getElementById('periode');
            const fieldBulan = document.getElementById('fieldBulan');
            const bulanSelect = document.getElementById('bulan');

            if (periodeSelect && fieldBulan && bulanSelect) {

                function aturFilterPeriode() {
                    const periode = periodeSelect.value;

                    if (periode === 'tahunan') {
                        fieldBulan.style.display = 'none';
                        bulanSelect.disabled = true;
                    } else {
                        fieldBulan.style.display = '';
                        bulanSelect.disabled = false;
                    }
                }

                periodeSelect.addEventListener('change', aturFilterPeriode);

                aturFilterPeriode();
            }

            /*
            |--------------------------------------------------------------------------
            | MODAL SIMPAN ARSIP
            |--------------------------------------------------------------------------
            */

            const modal = document.getElementById('modalArsip');
            const btnBuka = document.getElementById('btnBukaModalArsip');
            const btnTutup = document.getElementById('btnTutupModalArsip');
            const btnBatal = document.getElementById('btnBatalSimpanArsip');

            const btnPilihSemua = document.getElementById('btnPilihSemua');
            const btnBatalkanSemua = document.getElementById('btnBatalkanSemua');

            const form = document.getElementById('formSimpanArsip');
            const jumlahKategori = document.getElementById('jumlahKategoriTerpilih');
            const tombolSimpan = document.getElementById('btnKonfirmasiSimpan');

            // Pastikan seluruh elemen modal tersedia.
            if (
                !modal ||
                !btnBuka ||
                !btnTutup ||
                !btnBatal ||
                !btnPilihSemua ||
                !btnBatalkanSemua ||
                !form ||
                !jumlahKategori ||
                !tombolSimpan
            ) {
                return;
            }

            const kategori = Array.from(
                modal.querySelectorAll('.kategori-arsip')
            );

            let elemenSebelumnyaFokus = null;

            /*
            |--------------------------------------------------------------------------
            | PERBARUI JUMLAH KATEGORI
            |--------------------------------------------------------------------------
            */

            function perbaruiJumlahKategori() {
                const jumlah = kategori.filter(function (item) {
                    return item.checked;
                }).length;

                jumlahKategori.textContent =
                    jumlah + ' dari ' + kategori.length + ' kategori dipilih';

                tombolSimpan.disabled = jumlah === 0;

                tombolSimpan.style.opacity = jumlah === 0 ? '.5' : '1';

                tombolSimpan.style.cursor =
                    jumlah === 0 ? 'not-allowed' : 'pointer';
            }

            /*
            |--------------------------------------------------------------------------
            | BUKA MODAL
            |--------------------------------------------------------------------------
            */

            function bukaModal() {
                elemenSebelumnyaFokus = document.activeElement;

                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');

                document.body.style.overflow = 'hidden';

                perbaruiJumlahKategori();

                btnTutup.focus();
            }

            /*
            |--------------------------------------------------------------------------
            | TUTUP MODAL
            |--------------------------------------------------------------------------
            */

            function tutupModal() {
                modal.classList.remove('show');
                modal.setAttribute('aria-hidden', 'true');

                document.body.style.overflow = '';

                if (
                    elemenSebelumnyaFokus &&
                    typeof elemenSebelumnyaFokus.focus === 'function'
                ) {
                    elemenSebelumnyaFokus.focus();
                }
            }

            /*
            |--------------------------------------------------------------------------
            | EVENT TOMBOL MODAL
            |--------------------------------------------------------------------------
            */

            btnBuka.addEventListener('click', bukaModal);

            btnTutup.addEventListener('click', tutupModal);

            btnBatal.addEventListener('click', tutupModal);

            /*
            |--------------------------------------------------------------------------
            | KLIK AREA LUAR MODAL
            |--------------------------------------------------------------------------
            */

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    tutupModal();
                }
            });

            /*
            |--------------------------------------------------------------------------
            | TOMBOL ESCAPE
            |--------------------------------------------------------------------------
            */

            document.addEventListener('keydown', function (event) {
                if (
                    event.key === 'Escape' &&
                    modal.classList.contains('show')
                ) {
                    tutupModal();
                }
            });

            /*
            |--------------------------------------------------------------------------
            | PILIH SEMUA KATEGORI
            |--------------------------------------------------------------------------
            */

            btnPilihSemua.addEventListener('click', function () {
                kategori.forEach(function (item) {
                    item.checked = true;
                });

                perbaruiJumlahKategori();
            });

            /*
            |--------------------------------------------------------------------------
            | BATALKAN SEMUA PILIHAN
            |--------------------------------------------------------------------------
            */

            btnBatalkanSemua.addEventListener('click', function () {
                kategori.forEach(function (item) {
                    item.checked = false;
                });

                perbaruiJumlahKategori();
            });

            /*
            |--------------------------------------------------------------------------
            | PERUBAHAN CHECKBOX
            |--------------------------------------------------------------------------
            */

            kategori.forEach(function (item) {
                item.addEventListener('change', perbaruiJumlahKategori);
            });

            /*
            |--------------------------------------------------------------------------
            | VALIDASI FORM SIMPAN ARSIP
            |--------------------------------------------------------------------------
            */

            form.addEventListener('submit', function (event) {
                const terpilih = kategori.filter(function (item) {
                    return item.checked;
                });

                if (terpilih.length === 0) {
                    event.preventDefault();

                    alert(
                        'Pilih minimal satu kategori laporan sebelum menyimpan.'
                    );

                    return;
                }

                tombolSimpan.disabled = true;
                tombolSimpan.textContent = 'Menyimpan...';
            });

            // Atur kondisi awal jumlah kategori.
            perbaruiJumlahKategori();

        });
    </script>
</x-layout>