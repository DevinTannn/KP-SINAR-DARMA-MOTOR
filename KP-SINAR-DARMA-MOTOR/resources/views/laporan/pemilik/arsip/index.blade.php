<x-layout>
    @php
        /*
        |--------------------------------------------------------------------------
        | PERSIAPAN DATA
        |--------------------------------------------------------------------------
        */

        $laporans = $laporans ?? $daftarArsip ?? collect();
        $tahunTersedia = $tahunTersedia ?? $daftarTahun ?? collect();

        $totalArsip = $totalArsip ?? (
            method_exists($laporans, 'total')
                ? $laporans->total()
                : $laporans->count()
        );

        $totalTerverifikasi = $totalTerverifikasi
            ?? $laporans->where('status_verifikasi', true)->count();

        $totalMenunggu = $totalMenunggu
            ?? $totalBelumDiverifikasi
            ?? $laporans->where('status_verifikasi', false)
                ->where('ditolak', false)
                ->count();

        $nomorAwal = method_exists($laporans, 'firstItem')
            ? ($laporans->firstItem() ?? 1)
            : 1;

        $filterAktif = request('q')
            || request('tahun')
            || (
                request('status')
                && request('status') !== 'semua'
            );

        /*
        |--------------------------------------------------------------------------
        | ICON SVG
        |--------------------------------------------------------------------------
        */

        $iconSvg = function ($nama) {
            $icons = [
                'archive' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="4" rx="1"/><path d="M5 8v12h14V8"/><path d="M10 12h4"/></svg>',
                'search' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>',
                'eye' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>',
                'print' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6z"/><path d="M18 12h.01"/></svg>',
                'check' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="10"/></svg>',
                'clock' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
                'warning' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v3m0 4h.01M10.3 3.9 2.2 17.9A2 2 0 0 0 3.9 21h16.2a2 2 0 0 0 1.7-3.1L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>',
                'lock' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/><path d="M12 14v3"/></svg>',
                'filter' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16M7 12h10m-7 7h4"/></svg>',
                'refresh' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7v5h-5"/><path d="M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.8-2L20 12M4 12l2.6 5a7 7 0 0 0 11.8-2"/></svg>',
            ];

            return $icons[$nama] ?? '';
        };

        /*
        |--------------------------------------------------------------------------
        | DECODE SNAPSHOT LAPORAN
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
        | NAMA LAPORAN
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
        | PERIODE LAPORAN
        |--------------------------------------------------------------------------
        */

        $getPeriode = function ($laporan) use ($getSnapshot) {
            $snapshot = $getSnapshot($laporan);

            if (!empty($snapshot['periodeLabel'])) {
                return $snapshot['periodeLabel'];
            }

            $tahun = $snapshot['tahun'] ?? $laporan->tahun ?? null;
            $bulan = $snapshot['bulan'] ?? $laporan->bulan ?? null;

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
        | FORMAT TANGGAL DAN JAM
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

        /*
        |--------------------------------------------------------------------------
        | STATUS ARSIP
        |--------------------------------------------------------------------------
        */

        $getStatusArsip = function ($laporan) {
            if ($laporan->status_verifikasi) {
                return 'terverifikasi';
            }

            return 'menunggu';
        };
    @endphp

    <div class="archive-page">

        {{-- HEADER --}}
        <header class="archive-header">
            <div class="archive-heading">
                <div class="archive-logo">
                    {!! $iconSvg('archive') !!}
                </div>

                <div class="archive-heading-text">
                    <h1>Arsip Laporan</h1>
                    <p>Kelola, periksa, dan verifikasi laporan persediaan barang.</p>
                </div>
            </div>
        </header>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="archive-alert alert-success">
                <span>✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="archive-alert alert-error">
                <span>!</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="archive-alert alert-error">
                <span>!</span>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- RINGKASAN --}}
        <section class="archive-summary-grid">

            <article class="summary-card">
                <div class="summary-icon summary-blue">
                    {!! $iconSvg('archive') !!}
                </div>

                <div class="summary-content">
                    <span>Total Arsip Laporan</span>
                    <h2>{{ number_format($totalArsip, 0, ',', '.') }}</h2>
                    <small>Jumlah laporan tersimpan</small>
                </div>
            </article>

            <article class="summary-card">
                <div class="summary-icon summary-green">
                    {!! $iconSvg('check') !!}
                </div>

                <div class="summary-content">
                    <span>Laporan Terverifikasi</span>
                    <h2>{{ number_format($totalTerverifikasi, 0, ',', '.') }}</h2>
                    <small>Laporan telah diperiksa</small>
                </div>
            </article>

            <article class="summary-card">
                <div class="summary-icon summary-orange">
                    {!! $iconSvg('clock') !!}
                </div>

                <div class="summary-content">
                    <span>Menunggu Pemeriksaan</span>
                    <h2>{{ number_format($totalMenunggu, 0, ',', '.') }}</h2>
                    <small>Laporan belum diperiksa</small>
                </div>
            </article>

        </section>

        {{-- PANEL ARSIP --}}
        <section class="archive-panel">

            <div class="archive-panel-header">
                <div>
                    <h2>Daftar Arsip Laporan</h2>
                    <p>Temukan dan periksa laporan yang telah disimpan.</p>
                </div>

                <span class="archive-total-badge">
                    {{ number_format($totalArsip, 0, ',', '.') }} Data
                </span>
            </div>

            {{-- FILTER --}}
            <form action="{{ route('laporan.arsip.index') }}"
                  method="GET"
                  class="archive-filter">

                <div class="filter-heading">
                    <div class="filter-heading-icon">
                        {!! $iconSvg('filter') !!}
                    </div>

                    <div>
                        <strong>Filter Arsip</strong>
                        <span>Gunakan filter untuk menemukan laporan.</span>
                    </div>
                </div>

                <div class="filter-fields">

                    <div class="filter-group filter-search">
                        <label for="filter_q">Pencarian</label>

                        <div class="filter-input-wrap">
                            {!! $iconSvg('search') !!}

                            <input
                                type="text"
                                name="q"
                                id="filter_q"
                                value="{{ request('q') }}"
                                placeholder="Nama laporan atau pembuat..."
                                maxlength="100"
                            >
                        </div>
                    </div>

                    <div class="filter-group">
                        <label for="filter_tahun">Tahun</label>

                        <select name="tahun" id="filter_tahun">
                            <option value="">Semua Tahun</option>

                            @foreach ($tahunTersedia as $tahun)
                                <option
                                    value="{{ $tahun }}"
                                    @selected((string) request('tahun') === (string) $tahun)
                                >
                                    {{ $tahun }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="filter_status">Status Pemeriksaan</label>

                        <select name="status" id="filter_status">
                            <option value="semua"
                                @selected(request('status', 'semua') === 'semua')>
                                Semua Status
                            </option>

                            <option value="menunggu"
                                @selected(request('status') === 'menunggu')>
                                Menunggu Pemeriksaan
                            </option>

                            <option value="terverifikasi"
                                @selected(request('status') === 'terverifikasi')>
                                Terverifikasi
                            </option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="filter-search-btn">
                            {!! $iconSvg('search') !!}
                            <span>Cari</span>
                        </button>

                        <a href="{{ route('laporan.arsip.index') }}"
                           class="filter-reset-btn">
                            {!! $iconSvg('refresh') !!}
                            <span>Reset</span>
                        </a>
                    </div>

                </div>
            </form>

            {{-- FILTER AKTIF --}}
            @if ($filterAktif)
                <div class="active-filter">
                    <span>Filter aktif:</span>

                    @if (request('q'))
                        <span class="filter-chip">
                            Pencarian: {{ request('q') }}
                        </span>
                    @endif

                    @if (request('tahun'))
                        <span class="filter-chip">
                            Tahun: {{ request('tahun') }}
                        </span>
                    @endif

                    @if (request('status') && request('status') !== 'semua')
                        <span class="filter-chip">
                            Status:
                            {{ request('status') === 'menunggu' ? 'Menunggu Pemeriksaan' : 'Terverifikasi' }}
                        </span>
                    @endif
                </div>
            @endif

            {{-- DAFTAR MOBILE --}}
            <div class="archive-mobile-list">

                @forelse ($laporans as $index => $laporan)
                    @php
                        $statusArsip = $getStatusArsip($laporan);
                    @endphp

                    <article class="mobile-archive-card">

                        <div class="mobile-card-header">
                            <span class="mobile-number">
                                Arsip #{{ $nomorAwal + $index }}
                            </span>

                            @if ($statusArsip === 'terverifikasi')
                                <span class="status-badge status-verified">
                                    {!! $iconSvg('check') !!}
                                    Terverifikasi
                                </span>
                            @else
                                <span class="status-badge status-pending">
                                    {!! $iconSvg('clock') !!}
                                    Menunggu
                                </span>
                            @endif
                        </div>

                        <div class="mobile-card-title">
                            <h3>{{ $getNamaLaporan($laporan) }}</h3>
                            <span>ID Arsip: {{ $laporan->id_laporan }}</span>
                        </div>

                        <div class="mobile-card-info">

                            <div class="info-item">
                                <span>Periode</span>
                                <strong>{{ $getPeriode($laporan) }}</strong>
                            </div>

                            <div class="info-item">
                                <span>Dibuat Oleh</span>
                                <strong>
                                    {{ $laporan->pengguna?->nama_lengkap ?? 'Pengguna tidak tersedia' }}
                                </strong>
                            </div>

                            <div class="info-item">
                                <span>Tanggal Disimpan</span>
                                <strong>
                                    {{ $formatTanggal($laporan->created_at) }}
                                    <small>
                                        {{ $formatJam($laporan->created_at) }} WIB
                                    </small>
                                </strong>
                            </div>

                            <div class="info-item">
                                <span>Status Pemeriksaan</span>

                                @if ($statusArsip === 'terverifikasi')
                                    <strong class="text-green">
                                        Diperiksa oleh
                                        {{ $laporan->pemeriksa?->nama_lengkap ?? 'Pemilik' }}

                                        <small>
                                            {{ $formatTanggal($laporan->diperiksa_pada) }}
                                            {{ $formatJam($laporan->diperiksa_pada) }} WIB
                                        </small>
                                    </strong>
                                @else
                                    <strong class="text-orange">
                                        Belum diperiksa oleh Pemilik
                                    </strong>
                                @endif
                            </div>

                        </div>

                        <div class="mobile-card-actions">

                            <a href="{{ route('laporan.arsip.show', $laporan->id_laporan) }}"
                               class="action-btn action-detail">
                                {!! $iconSvg('eye') !!}
                                Detail
                            </a>

                            <a href="{{ route('laporan.arsip.cetak', $laporan->id_laporan) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="action-btn action-print">
                                {!! $iconSvg('print') !!}
                                Cetak
                            </a>

                            @if ($statusArsip === 'menunggu')
                                <form
                                    action="{{ route('laporan.arsip.verifikasi', $laporan->id_laporan) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin memverifikasi laporan ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="action-btn action-verify">
                                        {!! $iconSvg('check') !!}
                                        Verifikasi
                                    </button>
                                </form>

                                <button
                                    type="button"
                                    class="action-btn action-reject"
                                    onclick="bukaModalPenolakan(
                                        @js($laporan->id_laporan),
                                        @js($getNamaLaporan($laporan))
                                    )"
                                >
                                    {!! $iconSvg('warning') !!}
                                    Tolak
                                </button>
                            @else
                                <div class="action-locked">
                                    {!! $iconSvg('lock') !!}
                                    Sudah diverifikasi
                                </div>
                            @endif

                        </div>
                    </article>

                @empty
                    <div class="archive-empty">
                        <div class="empty-icon">
                            {!! $iconSvg('archive') !!}
                        </div>

                        <h3>
                            {{ $filterAktif ? 'Laporan Tidak Ditemukan' : 'Belum Ada Arsip Laporan' }}
                        </h3>

                        <p>
                            {{ $filterAktif
                                ? 'Tidak ada laporan yang sesuai dengan filter pencarian. Silakan ubah filter atau tekan tombol Reset.'
                                : 'Laporan yang disimpan oleh Gudang akan ditampilkan di halaman ini.' }}
                        </p>

                        @if ($filterAktif)
                            <a href="{{ route('laporan.arsip.index') }}"
                               class="empty-reset-btn">
                                Reset Filter
                            </a>
                        @endif
                    </div>
                @endforelse

            </div>

            {{-- TABEL DESKTOP --}}
            <div class="archive-table-wrapper">
                <table class="archive-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Laporan</th>
                            <th>Periode</th>
                            <th>Dibuat Oleh</th>
                            <th>Tanggal Disimpan</th>
                            <th>Status Pemeriksaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporans as $index => $laporan)
                            @php
                                $statusArsip = $getStatusArsip($laporan);
                            @endphp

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
                                    {{ $getPeriode($laporan) }}
                                </td>

                                <td>
                                    {{ $laporan->pengguna?->nama_lengkap ?? 'Pengguna tidak tersedia' }}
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
                                    <div class="table-status">
                                        @if ($statusArsip === 'terverifikasi')
                                            <span class="status-badge status-verified">
                                                {!! $iconSvg('check') !!}
                                                Terverifikasi
                                            </span>

                                            <small>
                                                {{ $laporan->pemeriksa?->nama_lengkap ?? 'Pemilik' }}
                                            </small>

                                            <small>
                                                {{ $formatTanggal($laporan->diperiksa_pada) }}
                                            </small>
                                        @else
                                            <span class="status-badge status-pending">
                                                {!! $iconSvg('clock') !!}
                                                Menunggu Pemeriksaan
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <div class="table-actions">

                                        <a
                                            href="{{ route('laporan.arsip.show', $laporan->id_laporan) }}"
                                            class="action-btn action-detail"
                                            title="Detail laporan"
                                        >
                                            {!! $iconSvg('eye') !!}
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('laporan.arsip.cetak', $laporan->id_laporan) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="action-btn action-print"
                                            title="Cetak laporan"
                                        >
                                            {!! $iconSvg('print') !!}
                                            Cetak
                                        </a>

                                        @if ($statusArsip === 'menunggu')
                                            <form
                                                action="{{ route('laporan.arsip.verifikasi', $laporan->id_laporan) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin memverifikasi laporan ini?')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="action-btn action-verify">
                                                    {!! $iconSvg('check') !!}
                                                    Verifikasi
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                class="action-btn action-reject"
                                                onclick="bukaModalPenolakan(
                                                    @js($laporan->id_laporan),
                                                    @js($getNamaLaporan($laporan))
                                                )"
                                            >
                                                {!! $iconSvg('warning') !!}
                                                Tolak
                                            </button>
                                        @else
                                            <div class="action-locked">
                                                {!! $iconSvg('lock') !!}
                                                Terverifikasi
                                            </div>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="archive-empty table-empty">
                                        <div class="empty-icon">
                                            {!! $iconSvg('archive') !!}
                                        </div>

                                        <h3>
                                            {{ $filterAktif ? 'Laporan Tidak Ditemukan' : 'Belum Ada Arsip Laporan' }}
                                        </h3>

                                        <p>
                                            {{ $filterAktif
                                                ? 'Tidak ada laporan yang sesuai dengan filter pencarian.'
                                                : 'Laporan yang disimpan oleh Gudang akan ditampilkan di halaman ini.' }}
                                        </p>

                                        @if ($filterAktif)
                                            <a
                                                href="{{ route('laporan.arsip.index') }}"
                                                class="empty-reset-btn"
                                            >
                                                Reset Filter
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        {{-- PAGINATION --}}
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
                    {{ $laporans->withQueryString()->links() }}
                </div>

            </div>
        @endif

        {{-- MODAL PENOLAKAN --}}
        <dialog id="modalPenolakan" class="archive-reject-modal">
            <div class="reject-modal-box">

                <div class="reject-modal-icon">
                    {!! $iconSvg('warning') !!}
                </div>

                <h3>Tolak Laporan</h3>

                <p class="reject-modal-description">
                    Berikan alasan penolakan agar Gudang mengetahui bagian laporan yang perlu diperbaiki.
                </p>

                <div class="reject-report-name" id="namaLaporanDitolak">
                    Nama laporan
                </div>

                <form
                    id="formPenolakan"
                    action="{{ route('laporan.arsip.tolak', ['id' => '__ID__']) }}"
                    method="POST"
                >
                    @csrf
                    @method('PATCH')

                    <label for="catatan_verifikasi">
                        Alasan Penolakan
                    </label>

                    <textarea
                        name="catatan_verifikasi"
                        id="catatan_verifikasi"
                        rows="5"
                        minlength="5"
                        maxlength="2000"
                        required
                        placeholder="Tuliskan alasan penolakan laporan secara jelas..."
                    >{{ old('catatan_verifikasi') }}</textarea>

                    <div class="reject-character-count">
                        <span id="jumlahKarakter">0</span>/2000 karakter
                    </div>

                    @error('catatan_verifikasi')
                        <p class="reject-error">{{ $message }}</p>
                    @enderror

                    <div class="reject-modal-actions">

                        <button
                            type="button"
                            class="modal-cancel-btn"
                            onclick="tutupModalPenolakan()"
                        >
                            Kembali
                        </button>

                        <button type="submit" class="modal-reject-btn">
                            {!! $iconSvg('warning') !!}
                            Tolak Laporan
                        </button>

                    </div>
                </form>

            </div>
        </dialog>

    </div>

    <style>
        /* =========================================================
           DASAR
        ========================================================= */

        .archive-page {
            --archive-primary: #2563eb;
            --archive-primary-dark: #1d4ed8;
            --archive-primary-light: #eff6ff;
            --archive-primary-border: #bfdbfe;

            --archive-green: #15803d;
            --archive-green-bg: #dcfce7;

            --archive-orange: #b45309;
            --archive-orange-bg: #fef3c7;

            --archive-red: #b91c1c;
            --archive-red-bg: #fee2e2;

            width: 100%;
            max-width: 1450px;
            min-width: 0;
            margin: 0 auto;
            padding: 22px;
            color: var(--color-base-content);
            overflow-x: clip;
        }

        .archive-page *,
        .archive-page *::before,
        .archive-page *::after {
            box-sizing: border-box;
        }

        .archive-page svg {
            display: block;
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* HEADER */

        .archive-header {
            margin-bottom: 22px;
        }

        .archive-heading {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .archive-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            color: var(--archive-primary);
            background: var(--archive-primary-light);
            border: 1px solid var(--archive-primary-border);
            border-radius: 15px;
        }

        .archive-logo svg {
            width: 26px;
            height: 26px;
        }

        .archive-heading-text h1 {
            margin: 0;
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: -.035em;
        }

        .archive-heading-text p {
            margin: 5px 0 0;
            color: color-mix(in srgb, var(--color-base-content) 60%, transparent);
            font-size: .84rem;
            line-height: 1.5;
        }

        /* NOTIFIKASI */

        .archive-alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 13px 16px;
            margin-bottom: 16px;
            border-radius: 11px;
            font-size: .84rem;
            line-height: 1.5;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        /* RINGKASAN */

        .archive-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .summary-card {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 19px;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 10%, transparent);
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(15, 23, 42, .07);
        }

        .summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 49px;
            height: 49px;
            flex-shrink: 0;
            border-radius: 13px;
        }

        .summary-icon svg {
            width: 23px;
            height: 23px;
        }

        .summary-blue {
            color: var(--archive-primary);
            background: var(--archive-primary-light);
        }

        .summary-green {
            color: var(--archive-green);
            background: var(--archive-green-bg);
        }

        .summary-orange {
            color: var(--archive-orange);
            background: var(--archive-orange-bg);
        }

        .summary-content {
            min-width: 0;
        }

        .summary-content span {
            display: block;
            margin-bottom: 5px;
            color: color-mix(in srgb, var(--color-base-content) 65%, transparent);
            font-size: .77rem;
            font-weight: 600;
        }

        .summary-content h2 {
            margin: 0;
            font-size: 1.55rem;
            line-height: 1.2;
            font-weight: 850;
        }

        .summary-content small {
            display: block;
            margin-top: 5px;
            color: color-mix(in srgb, var(--color-base-content) 50%, transparent);
            font-size: .7rem;
        }

        /* PANEL */

        .archive-panel {
            width: 100%;
            min-width: 0;
            overflow: hidden;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 11%, transparent);
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        }

        .archive-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 21px;
            border-bottom: 1px solid color-mix(in srgb, currentColor 9%, transparent);
        }

        .archive-panel-header h2 {
            margin: 0;
            font-size: 1rem;
            font-weight: 800;
        }

        .archive-panel-header p {
            margin: 5px 0 0;
            color: color-mix(in srgb, var(--color-base-content) 58%, transparent);
            font-size: .78rem;
        }

        .archive-total-badge {
            flex-shrink: 0;
            padding: 7px 12px;
            color: var(--archive-primary-dark);
            background: var(--archive-primary-light);
            border: 1px solid var(--archive-primary-border);
            border-radius: 8px;
            font-size: .73rem;
            font-weight: 800;
        }

        /* FILTER */

        .archive-filter {
            padding: 18px 21px;
            background: color-mix(in srgb, var(--archive-primary) 3%, var(--color-base-100));
            border-bottom: 1px solid color-mix(in srgb, currentColor 9%, transparent);
        }

        .filter-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .filter-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            color: var(--archive-primary);
            background: var(--archive-primary-light);
            border-radius: 9px;
        }

        .filter-heading-icon svg {
            width: 18px;
            height: 18px;
        }

        .filter-heading strong {
            display: block;
            font-size: .83rem;
            font-weight: 800;
        }

        .filter-heading span {
            display: block;
            margin-top: 2px;
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .7rem;
        }

        .filter-fields {
            display: grid;
            grid-template-columns:
                minmax(200px, 1.6fr)
                minmax(115px, .75fr)
                minmax(165px, 1fr)
                auto;
            align-items: end;
            gap: 11px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .filter-group label {
            font-size: .73rem;
            font-weight: 750;
        }

        .filter-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .filter-input-wrap svg {
            position: absolute;
            left: 12px;
            width: 17px;
            height: 17px;
            color: #64748b;
            pointer-events: none;
        }

        .archive-filter input,
        .archive-filter select {
            display: block;
            width: 100%;
            min-width: 0;
            height: 42px;
            padding: 0 11px;
            color: var(--color-base-content);
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 17%, transparent);
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: .75rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .archive-filter input {
            padding-left: 39px;
        }

        .archive-filter input::placeholder {
            color: #94a3b8;
        }

        .archive-filter input:focus,
        .archive-filter select:focus {
            border-color: var(--archive-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .filter-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        /* TOMBOL CARI */

        .filter-search-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 42px;
            padding: 0 12px;
            color: #fff;
            background: var(--archive-primary);
            border: 1px solid var(--archive-primary);
            border-radius: 9px;
            font-family: inherit;
            font-size: .73rem;
            font-weight: 750;
            white-space: nowrap;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .filter-search-btn:hover {
            background: var(--archive-primary-dark);
            border-color: var(--archive-primary-dark);
        }

        /* TOMBOL RESET - DISESUAIKAN DENGAN GUDANG */

        .filter-reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 41px;
            padding: 8px 13px;
            color: #dc2626;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            font-family: inherit;
            font-size: .75rem;
            font-weight: 800;
            white-space: nowrap;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .filter-reset-btn:hover {
            color: #fff;
            background: #dc2626;
            border-color: #dc2626;
        }

        .filter-search-btn svg,
        .filter-reset-btn svg {
            width: 16px;
            height: 16px;
        }

        .active-filter {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            padding: 11px 21px;
            border-bottom: 1px solid color-mix(in srgb, currentColor 8%, transparent);
            font-size: .7rem;
        }

        .active-filter > span:first-child {
            color: color-mix(in srgb, var(--color-base-content) 60%, transparent);
            font-weight: 700;
        }

        .filter-chip {
            padding: 5px 9px;
            color: var(--archive-primary-dark);
            background: var(--archive-primary-light);
            border: 1px solid var(--archive-primary-border);
            border-radius: 20px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        /* STATUS */

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            width: fit-content;
            max-width: 100%;
            padding: 6px 8px;
            border-radius: 7px;
            font-size: .65rem;
            font-weight: 800;
            line-height: 1.4;
        }

        .status-badge svg {
            width: 14px;
            height: 14px;
        }

        .status-verified {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .status-pending {
            color: #92400e;
            background: #fef3c7;
            border: 1px solid #fde68a;
        }

        /* TABEL DESKTOP */

        .archive-table-wrapper {
            width: 100%;
            overflow-x: hidden;
        }

        .archive-table {
            width: 100%;
            min-width: 0;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: .69rem;
        }

        .archive-table th:nth-child(1) { width: 4%; }
        .archive-table th:nth-child(2) { width: 17%; }
        .archive-table th:nth-child(3) { width: 9%; }
        .archive-table th:nth-child(4) { width: 12%; }
        .archive-table th:nth-child(5) { width: 12%; }
        .archive-table th:nth-child(6) { width: 17%; }
        .archive-table th:nth-child(7) { width: 29%; }

        .archive-table thead {
            background: color-mix(in srgb, var(--archive-primary) 5%, var(--color-base-100));
        }

        .archive-table th {
            padding: 12px 7px;
            color: color-mix(in srgb, var(--color-base-content) 72%, transparent);
            font-size: .66rem;
            font-weight: 800;
            text-align: left;
            border-bottom: 1px solid color-mix(in srgb, currentColor 11%, transparent);
        }

        .archive-table td {
            padding: 12px 7px;
            font-size: .68rem;
            line-height: 1.5;
            vertical-align: middle;
            overflow-wrap: anywhere;
            border-bottom: 1px solid color-mix(in srgb, currentColor 8%, transparent);
        }

        .archive-table tbody tr:last-child td {
            border-bottom: none;
        }

        .archive-table tbody tr {
            transition: background .15s ease;
        }

        .archive-table tbody tr:hover {
            background: color-mix(in srgb, var(--archive-primary) 3%, transparent);
        }

        .number-cell {
            text-align: center;
            font-weight: 750;
        }

        .table-report-name,
        .table-date,
        .table-status {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
            min-width: 0;
        }

        .table-report-name strong {
            font-size: .71rem;
            font-weight: 750;
        }

        .table-report-name span,
        .table-date span,
        .table-status small {
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .63rem;
        }

        /* AKSI */

        .table-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 5px;
            width: 100%;
        }

        .table-actions form,
        .mobile-card-actions form {
            width: 100%;
            margin: 0;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            width: 100%;
            min-width: 0;
            min-height: 34px;
            padding: 6px 5px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: .66rem;
            font-weight: 750;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .action-btn svg {
            width: 14px;
            height: 14px;
        }

        .action-btn:hover {
            transform: translateY(-1px);
        }

        .action-detail {
            color: #1d4ed8;
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .action-detail:hover {
            color: #fff;
            background: #2563eb;
        }

        .action-print {
            color: #0f766e;
            background: #f0fdfa;
            border-color: #99f6e4;
        }

        .action-print:hover {
            color: #fff;
            background: #0f766e;
        }

        .action-verify {
            color: #15803d;
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .action-verify:hover {
            color: #fff;
            background: #15803d;
        }

        .action-reject {
            color: #dc2626;
            background: #fef2f2;
            border-color: #fecaca;
        }

        .action-reject:hover {
            color: #fff;
            background: #dc2626;
        }

        .action-locked {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            grid-column: span 2;
            width: 100%;
            min-height: 34px;
            padding: 6px;
            color: #15803d;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            font-size: .66rem;
            font-weight: 750;
            text-align: center;
        }

        .text-green { color: #166534; }
        .text-orange { color: #92400e; }

        /* MOBILE CARD */

        .archive-mobile-list {
            display: none;
        }

        .mobile-archive-card {
            min-width: 0;
            padding: 16px;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 11%, transparent);
            border-radius: 13px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
        }

        .mobile-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 13px;
        }

        .mobile-number {
            color: var(--archive-primary);
            font-size: .72rem;
            font-weight: 800;
        }

        .mobile-card-title {
            margin-bottom: 14px;
        }

        .mobile-card-title h3 {
            margin: 0;
            font-size: .91rem;
            font-weight: 800;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .mobile-card-title > span {
            display: block;
            margin-top: 5px;
            color: color-mix(in srgb, var(--color-base-content) 53%, transparent);
            font-size: .68rem;
        }

        .mobile-card-info {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px 12px;
            padding: 14px;
            background: color-mix(in srgb, var(--archive-primary) 3%, var(--color-base-100));
            border: 1px solid color-mix(in srgb, var(--archive-primary) 10%, transparent);
            border-radius: 10px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 0;
        }

        .info-item > span {
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .66rem;
        }

        .info-item strong {
            font-size: .74rem;
            font-weight: 700;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .info-item strong small {
            display: block;
            margin-top: 3px;
            color: color-mix(in srgb, var(--color-base-content) 53%, transparent);
            font-size: .66rem;
            font-weight: 500;
        }

        .mobile-card-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-top: 13px;
        }

        .mobile-card-actions .action-btn {
            min-height: 41px;
            font-size: .75rem;
        }

        /* EMPTY STATE */

        .archive-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 42px 20px;
            text-align: center;
        }

        .empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            margin-bottom: 13px;
            color: var(--archive-primary);
            background: var(--archive-primary-light);
            border-radius: 50%;
        }

        .empty-icon svg {
            width: 25px;
            height: 25px;
        }

        .archive-empty h3 {
            margin: 0;
            font-size: .92rem;
            font-weight: 800;
        }

        .archive-empty p {
            max-width: 370px;
            margin: 7px 0 0;
            color: color-mix(in srgb, var(--color-base-content) 57%, transparent);
            font-size: .76rem;
            line-height: 1.6;
        }

        .empty-reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0 13px;
            margin-top: 14px;
            color: #fff;
            background: var(--archive-primary);
            border-radius: 8px;
            font-size: .73rem;
            font-weight: 750;
            text-decoration: none;
        }

        /* PAGINATION */

        .archive-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 16px;
            padding: 14px 17px;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 10%, transparent);
            border-radius: 12px;
        }

        .pagination-info {
            color: color-mix(in srgb, var(--color-base-content) 65%, transparent);
            font-size: .74rem;
        }

        .pagination-links {
            max-width: 100%;
            overflow-x: auto;
        }

        .pagination-links svg {
            width: 17px;
            height: 17px;
        }

        /* MODAL */

        .archive-reject-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: none;
            height: 100%;
            max-height: none;
            padding: 16px;
            margin: 0;
            background: transparent;
            border: 0;
        }

        .archive-reject-modal[open] {
            display: flex;
        }

        .archive-reject-modal::backdrop {
            background: rgba(15, 23, 42, .62);
            backdrop-filter: blur(3px);
        }

        .reject-modal-box {
            width: 100%;
            max-width: 450px;
            max-height: calc(100dvh - 32px);
            padding: 25px;
            overflow-y: auto;
            color: var(--color-base-content);
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 18px;
            box-shadow: 0 20px 65px rgba(0, 0, 0, .22);
        }

        .reject-modal-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            margin: 0 auto 13px;
            color: #dc2626;
            background: #fee2e2;
            border-radius: 50%;
        }

        .reject-modal-icon svg {
            width: 26px;
            height: 26px;
        }

        .reject-modal-box h3 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 850;
            text-align: center;
        }

        .reject-modal-description {
            margin: 8px 0 15px;
            color: color-mix(in srgb, var(--color-base-content) 65%, transparent);
            font-size: .79rem;
            line-height: 1.5;
            text-align: center;
        }

        .reject-report-name {
            padding: 11px;
            margin-bottom: 16px;
            color: var(--color-base-content);
            background: color-mix(in srgb, var(--color-base-content) 5%, transparent);
            border-radius: 9px;
            font-size: .78rem;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .reject-modal-box label {
            display: block;
            margin-bottom: 7px;
            font-size: .77rem;
            font-weight: 800;
        }

        .reject-modal-box textarea {
            display: block;
            width: 100%;
            min-height: 115px;
            padding: 11px 12px;
            color: var(--color-base-content);
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 20%, transparent);
            border-radius: 9px;
            font-family: inherit;
            font-size: .8rem;
            line-height: 1.5;
            resize: vertical;
        }

        .reject-modal-box textarea:focus {
            outline: none;
            border-color: var(--archive-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .reject-character-count {
            margin-top: 5px;
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .68rem;
            text-align: right;
        }

        .reject-error {
            color: #dc2626;
            font-size: .75rem;
        }

        .reject-modal-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
            margin-top: 18px;
        }

        .reject-modal-actions button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 42px;
            padding: 8px 12px;
            border-radius: 9px;
            font-family: inherit;
            font-size: .77rem;
            font-weight: 750;
            cursor: pointer;
        }

        .modal-cancel-btn {
            color: var(--color-base-content);
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 20%, transparent);
        }

        .modal-reject-btn {
            color: #fff;
            background: #dc2626;
            border: 1px solid #dc2626;
        }

        .modal-reject-btn:hover {
            background: #b91c1c;
        }

        /* TABLET */

        @media (max-width: 1100px) {
            .archive-page {
                padding: 17px;
            }

            .filter-fields {
                grid-template-columns:
                    minmax(180px, 1.4fr)
                    minmax(115px, .8fr)
                    minmax(150px, 1fr);
            }

            .filter-actions {
                grid-column: 1 / -1;
                justify-content: flex-end;
            }

            .archive-table th,
            .archive-table td {
                padding-left: 5px;
                padding-right: 5px;
            }
        }

        /* MOBILE DAN TABLET KECIL */

        @media (max-width: 900px) {
            .archive-table-wrapper {
                display: none;
            }

            .archive-mobile-list {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
                padding: 13px;
            }

            .archive-summary-grid {
                gap: 11px;
            }

            .summary-card {
                padding: 15px;
            }
        }

        @media (max-width: 650px) {
            .archive-page {
                padding: 12px;
            }

            .archive-header {
                margin-bottom: 17px;
            }

            .archive-heading {
                gap: 11px;
            }

            .archive-logo {
                width: 45px;
                height: 45px;
                border-radius: 12px;
            }

            .archive-logo svg {
                width: 22px;
                height: 22px;
            }

            .archive-heading-text h1 {
                font-size: 1.25rem;
            }

            .archive-heading-text p {
                font-size: .72rem;
            }

            .archive-summary-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 9px;
                margin-bottom: 15px;
            }

            .summary-card {
                padding: 13px;
                border-radius: 12px;
            }

            .summary-icon {
                width: 43px;
                height: 43px;
            }

            .summary-content h2 {
                font-size: 1.3rem;
            }

            .archive-panel-header {
                align-items: flex-start;
                padding: 15px;
            }

            .archive-panel-header h2 {
                font-size: .91rem;
            }

            .archive-panel-header p {
                font-size: .71rem;
                line-height: 1.5;
            }

            .archive-total-badge {
                padding: 6px 9px;
                font-size: .66rem;
            }

            .archive-filter {
                padding: 14px;
            }

            .filter-fields {
                grid-template-columns: minmax(0, 1fr);
                gap: 11px;
            }

            .filter-actions {
                grid-column: auto;
                display: grid;
                grid-template-columns: 1.3fr 1fr;
            }

            .filter-search-btn,
            .filter-reset-btn {
                width: 100%;
                min-height: 42px;
            }

            .active-filter {
                padding: 11px 14px;
            }

            .archive-mobile-list {
                padding: 10px;
                gap: 10px;
            }

            .mobile-archive-card {
                padding: 13px;
            }

            .mobile-card-info {
                grid-template-columns: minmax(0, 1fr);
                gap: 11px;
                padding: 12px;
            }

            .mobile-card-actions {
                gap: 7px;
            }

            .mobile-card-actions .action-btn {
                min-height: 40px;
                font-size: .72rem;
            }

            .archive-pagination {
                flex-direction: column;
                align-items: flex-start;
                padding: 12px;
            }

            .pagination-links {
                width: 100%;
            }

            .reject-modal-box {
                padding: 21px 16px;
            }
        }

        @media (max-width: 360px) {
            .archive-page {
                padding: 9px;
            }

            .archive-heading-text h1 {
                font-size: 1.12rem;
            }

            .archive-panel-header {
                flex-wrap: wrap;
            }

            .filter-actions {
                grid-template-columns: minmax(0, 1fr);
            }

            .mobile-card-actions {
                grid-template-columns: minmax(0, 1fr);
            }

            .archive-pagination {
                gap: 9px;
            }
        }
    </style>

    <script>
        /*
        |--------------------------------------------------------------------------
        | MODAL PENOLAKAN
        |--------------------------------------------------------------------------
        */

        function bukaModalPenolakan(id, nama) {
            const modal = document.getElementById('modalPenolakan');
            const form = document.getElementById('formPenolakan');
            const namaLaporan = document.getElementById('namaLaporanDitolak');
            const textarea = document.getElementById('catatan_verifikasi');

            if (!modal || !form || !namaLaporan || !textarea) {
                return;
            }

            const urlDasar = @json(
                route('laporan.arsip.tolak', ['id' => '__ID__'])
            );

            form.action = urlDasar.replace(
                '__ID__',
                encodeURIComponent(id)
            );

            namaLaporan.textContent = nama;
            textarea.value = '';

            hitungKarakter();

            if (typeof modal.showModal === 'function') {
                modal.showModal();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | TUTUP MODAL
        |--------------------------------------------------------------------------
        */

        function tutupModalPenolakan() {
            const modal = document.getElementById('modalPenolakan');

            if (modal && modal.open) {
                modal.close();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | HITUNG KARAKTER
        |--------------------------------------------------------------------------
        */

        function hitungKarakter() {
            const textarea = document.getElementById('catatan_verifikasi');
            const jumlah = document.getElementById('jumlahKarakter');

            if (textarea && jumlah) {
                jumlah.textContent = textarea.value.length;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | EVENT LISTENER
        |--------------------------------------------------------------------------
        */

        document.addEventListener('DOMContentLoaded', function () {
            const textarea = document.getElementById('catatan_verifikasi');
            const modal = document.getElementById('modalPenolakan');

            if (textarea) {
                textarea.addEventListener('input', hitungKarakter);
                hitungKarakter();
            }

            if (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        modal.close();
                    }
                });
            }
        });
    </script>
</x-layout>