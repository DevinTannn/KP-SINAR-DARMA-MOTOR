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
        | Filter Arsip
        |--------------------------------------------------------------------------
        */

        $filterCari = request('q', request('cari', ''));
        $filterTahun = request('tahun', '');
        $filterStatus = request('status', 'semua');

        $tahunTersedia = $tahunTersedia ?? $daftarTahun ?? collect();

        $filterAktif = $filterCari !== ''
            || $filterTahun !== ''
            || ($filterStatus !== '' && $filterStatus !== 'semua');

        /*
        |--------------------------------------------------------------------------
        | Ikon SVG
        |--------------------------------------------------------------------------
        */

        $iconSvg = function ($nama) {
            $icons = [
                'archive' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="4" rx="1"/><path d="M5 8v12h14V8"/><path d="M10 12h4"/></svg>',

                'print' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6z"/><path d="M18 12h.01"/></svg>',

                'calendar' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>',

                'eye' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>',

                'trash' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="m19 6-1 14H6L5 6"/><path d="M10 11v5M14 11v5"/></svg>',

                'check' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="10"/></svg>',

                'clock' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',

                'lock' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/><path d="M12 14v3"/></svg>',

                'warning' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v3m0 4h.01M10.3 3.9 2.2 17.9A2 2 0 0 0 3.9 21h16.2a2 2 0 0 0 1.7-3.1L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>',

                'search' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>',

                'filter' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M7 12h10m-7 6h4"/></svg>',

                'refresh' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7v5h-5"/><path d="M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.8-2L20 12M4 12l2.6 5a7 7 0 0 0 11.8-2"/></svg>',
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
                $daftarBulan = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                    4 => 'April', 5 => 'Mei', 6 => 'Juni',
                    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                    10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                ];

                return ($daftarBulan[(int) $bulan] ?? 'Bulan ' . $bulan)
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
                return \Illuminate\Support\Carbon::parse($tanggal)->format('H:i');
            } catch (\Throwable $e) {
                return '-';
            }
        };

        /*
        |--------------------------------------------------------------------------
        | Helper Status Arsip
        |--------------------------------------------------------------------------
        */

        $getStatusArsip = function ($laporan) {
            if ((bool) $laporan->status_verifikasi) {
                return 'terverifikasi';
            }

            if ((bool) $laporan->ditolak) {
                return 'ditolak';
            }

            return 'menunggu';
        };

        $namaStatus = [
            'semua' => 'Semua Status',
            'menunggu' => 'Menunggu Pemeriksaan',
            'terverifikasi' => 'Terverifikasi',
            'ditolak' => 'Ditolak',
        ];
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
                    <p>Daftar laporan persediaan yang telah disimpan dalam sistem.</p>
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

        @if ($errors->any())
            <div class="archive-alert archive-alert-error" role="alert">
                <span class="alert-icon">!</span>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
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
                    <span>Jumlah laporan sesuai hasil filter</span>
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

            {{-- Filter Arsip --}}
            <div class="archive-filter-panel">

                <form action="{{ route('laporan.arsip.index') }}" method="GET">

                    <div class="archive-filter-header">
                        <div class="archive-filter-title">
                            <div class="filter-heading-icon">
                                {!! $iconSvg('filter') !!}
                            </div>

                            <div>
                                <h3>Filter Arsip Laporan</h3>
                                <p>Cari dan tampilkan arsip berdasarkan kriteria tertentu.</p>
                            </div>
                        </div>
                    </div>

                    <div class="archive-filter-grid">

                        {{-- Pencarian --}}
                        <div class="archive-filter-group archive-search-group">
                            <label for="filter-q">Pencarian</label>

                            <div class="archive-search-input">
                                {!! $iconSvg('search') !!}

                                <input
                                    type="text"
                                    id="filter-q"
                                    name="q"
                                    value="{{ $filterCari }}"
                                    placeholder="Nama laporan atau ID arsip..."
                                >
                            </div>
                        </div>

                        {{-- Tahun --}}
                        <div class="archive-filter-group">
                            <label for="filter-tahun">Tahun</label>

                            <select id="filter-tahun" name="tahun">
                                <option value="">Semua Tahun</option>

                                @foreach ($tahunTersedia as $tahun)
                                    <option
                                        value="{{ $tahun }}"
                                        @selected((string) $filterTahun === (string) $tahun)
                                    >
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="archive-filter-group">
                            <label for="filter-status">Status Pemeriksaan</label>

                            <select id="filter-status" name="status">
                                <option value="semua"
                                    @selected($filterStatus === 'semua' || $filterStatus === '')>
                                    Semua Status
                                </option>

                                <option value="menunggu"
                                    @selected($filterStatus === 'menunggu')>
                                    Menunggu Pemeriksaan
                                </option>

                                <option value="terverifikasi"
                                    @selected($filterStatus === 'terverifikasi')>
                                    Terverifikasi
                                </option>

                                <option value="ditolak"
                                    @selected($filterStatus === 'ditolak')>
                                    Ditolak
                                </option>
                            </select>
                        </div>

                        {{-- Tombol Filter --}}
                        <div class="archive-filter-actions">
                            <button type="submit" class="archive-filter-submit">
                                {!! $iconSvg('search') !!}
                                <span>Cari</span>
                            </button>

                            <a href="{{ route('laporan.arsip.index') }}"
                                class="archive-filter-reset">
                                {!! $iconSvg('refresh') !!}
                                <span>Reset</span>
                            </a>
                        </div>

                    </div>

                </form>

                {{-- Filter Aktif --}}
                @if ($filterAktif)
                    <div class="archive-active-filters">

                        <span class="active-filter-label">Filter aktif:</span>

                        @if ($filterCari !== '')
                            <span class="active-filter-chip">
                                Pencarian: {{ $filterCari }}
                            </span>
                        @endif

                        @if ($filterTahun !== '')
                            <span class="active-filter-chip">
                                Tahun: {{ $filterTahun }}
                            </span>
                        @endif

                        @if ($filterStatus !== 'semua' && $filterStatus !== '')
                            <span class="active-filter-chip">
                                Status: {{ $namaStatus[$filterStatus] ?? $filterStatus }}
                            </span>
                        @endif

                    </div>
                @endif

            </div>

            {{-- Header Daftar --}}
            <div class="archive-panel-header">
                <div>
                    <h2>Daftar Arsip Laporan</h2>
                    <p>
                        Arsip yang ditolak dapat dihapus setelah alasan penolakan diperiksa.
                        Arsip yang telah diverifikasi tidak dapat dihapus.
                    </p>
                </div>

                <span class="archive-total-badge">
                    {{ number_format($totalArsip, 0, ',', '.') }} Data
                </span>
            </div>

            {{-- Tampilan Mobile dan Tablet --}}
            <div class="archive-mobile-list">

                @forelse ($laporans as $index => $laporan)

                    @php
                        $statusArsip = $getStatusArsip($laporan);
                    @endphp

                    <article class="archive-mobile-card">

                        <div class="mobile-card-top">
                            <span class="mobile-card-number">
                                Arsip #{{ $nomorAwal + $index }}
                            </span>

                            @if ($statusArsip === 'terverifikasi')
                                <span class="archive-status status-verified">
                                    {!! $iconSvg('check') !!}
                                    Terverifikasi
                                </span>
                            @elseif ($statusArsip === 'ditolak')
                                <span class="archive-status status-rejected">
                                    {!! $iconSvg('warning') !!}
                                    Ditolak
                                </span>
                            @else
                                <span class="archive-status status-pending">
                                    {!! $iconSvg('clock') !!}
                                    Menunggu Pemeriksaan
                                </span>
                            @endif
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

                            <div class="mobile-detail-item">
                                <span>Status Pemeriksaan</span>

                                @if ($statusArsip === 'terverifikasi')
                                    <strong class="verification-info">
                                        Terverifikasi oleh
                                        {{ $laporan->pemeriksa?->nama_lengkap ?? 'Pemilik' }}
                                        <small>
                                            {{ $formatTanggal($laporan->diperiksa_pada) }}
                                            {{ $formatJam($laporan->diperiksa_pada) }} WIB
                                        </small>
                                    </strong>

                                @elseif ($statusArsip === 'ditolak')
                                    <strong class="verification-rejected">
                                        Ditolak oleh
                                        {{ $laporan->pemeriksa?->nama_lengkap ?? 'Pemilik' }}
                                        <small>
                                            {{ $formatTanggal($laporan->diperiksa_pada) }}
                                            {{ $formatJam($laporan->diperiksa_pada) }} WIB
                                        </small>
                                    </strong>

                                @else
                                    <strong class="verification-pending">
                                        Belum diperiksa oleh Pemilik
                                    </strong>
                                @endif
                            </div>

                            {{-- Alasan Penolakan --}}
                            @if ($statusArsip === 'ditolak')
                                <div class="mobile-rejection-reason">
                                    <div class="rejection-reason-title">
                                        {!! $iconSvg('warning') !!}
                                        <span>Alasan Penolakan</span>
                                    </div>

                                    <p>
                                        {{ $laporan->catatan_verifikasi ?: 'Tidak ada keterangan penolakan.' }}
                                    </p>
                                </div>
                            @endif

                        </div>

                        {{-- Aksi Mobile --}}
                        <div class="archive-mobile-actions">

                            @if ($statusArsip === 'ditolak')

                                <button type="button"
                                    onclick="document.getElementById('modal-hapus-arsip-{{ $laporan->id_laporan }}').showModal()"
                                    class="archive-action-btn action-delete">
                                    {!! $iconSvg('trash') !!}
                                    <span>Hapus Arsip Ditolak</span>
                                </button>

                            @else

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

                                @if ($statusArsip === 'menunggu')
                                    <button type="button"
                                        onclick="document.getElementById('modal-hapus-arsip-{{ $laporan->id_laporan }}').showModal()"
                                        class="archive-action-btn action-delete">
                                        {!! $iconSvg('trash') !!}
                                        <span>Hapus Arsip</span>
                                    </button>
                                @else
                                    <div class="archive-locked-info">
                                        {!! $iconSvg('lock') !!}
                                        <span>Arsip telah diverifikasi dan tidak dapat dihapus</span>
                                    </div>
                                @endif

                            @endif

                        </div>

                    </article>

                @empty

                    <div class="archive-empty">
                        <div class="empty-icon">
                            {!! $iconSvg('archive') !!}
                        </div>

                        <h3>Arsip Tidak Ditemukan</h3>
                        <p>
                            @if ($filterAktif)
                                Tidak ada arsip yang sesuai dengan filter yang dipilih.
                                Silakan ubah kriteria pencarian atau reset filter.
                            @else
                                Laporan yang disimpan akan ditampilkan pada halaman ini.
                            @endif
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
                        <col class="col-status">
                        <col class="col-action">
                    </colgroup>

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Laporan</th>
                            <th>Periode</th>
                            <th>Dibuat Oleh</th>
                            <th>Tanggal Disimpan</th>
                            <th>Status Pemeriksaan</th>
                            <th class="text-center">Aksi</th>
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
                                        <strong>{{ $getNamaLaporan($laporan) }}</strong>
                                        <span>ID: {{ $laporan->id_laporan }}</span>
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
                                        <strong>{{ $formatTanggal($laporan->created_at) }}</strong>
                                        <span>{{ $formatJam($laporan->created_at) }} WIB</span>
                                    </div>
                                </td>

                                <td>

                                    @if ($statusArsip === 'terverifikasi')

                                        <div class="table-verification">
                                            <span class="archive-status status-verified">
                                                {!! $iconSvg('check') !!}
                                                Terverifikasi
                                            </span>

                                            <strong>
                                                {{ $laporan->pemeriksa?->nama_lengkap ?? 'Pemilik' }}
                                            </strong>

                                            <span>
                                                {{ $formatTanggal($laporan->diperiksa_pada) }}
                                            </span>
                                        </div>

                                    @elseif ($statusArsip === 'ditolak')

                                        <div class="table-verification">
                                            <span class="archive-status status-rejected">
                                                {!! $iconSvg('warning') !!}
                                                Ditolak
                                            </span>

                                            <strong class="rejected-by">
                                                {{ $laporan->pemeriksa?->nama_lengkap ?? 'Pemilik' }}
                                            </strong>

                                            <span>
                                                {{ $formatTanggal($laporan->diperiksa_pada) }}
                                            </span>

                                            <div class="table-rejection-reason">
                                                <strong>Alasan:</strong>
                                                <p>
                                                    {{ $laporan->catatan_verifikasi ?: 'Tidak ada keterangan penolakan.' }}
                                                </p>
                                            </div>
                                        </div>

                                    @else

                                        <span class="archive-status status-pending">
                                            {!! $iconSvg('clock') !!}
                                            Menunggu Pemeriksaan
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    <div class="archive-table-actions">

                                        @if ($statusArsip === 'ditolak')

                                            <button type="button"
                                                onclick="document.getElementById('modal-hapus-arsip-{{ $laporan->id_laporan }}').showModal()"
                                                class="archive-action-btn action-delete">
                                                {!! $iconSvg('trash') !!}
                                                <span>Hapus</span>
                                            </button>

                                        @else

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

                                            @if ($statusArsip === 'menunggu')
                                                <button type="button"
                                                    onclick="document.getElementById('modal-hapus-arsip-{{ $laporan->id_laporan }}').showModal()"
                                                    class="archive-action-btn action-delete">
                                                    {!! $iconSvg('trash') !!}
                                                    <span>Hapus</span>
                                                </button>
                                            @else
                                                <div class="archive-locked-info">
                                                    {!! $iconSvg('lock') !!}
                                                    <span>Tidak dapat dihapus</span>
                                                </div>
                                            @endif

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

                                        <h3>Arsip Tidak Ditemukan</h3>

                                        <p>
                                            @if ($filterAktif)
                                                Tidak ada arsip yang sesuai dengan filter yang dipilih.
                                            @else
                                                Laporan yang disimpan akan ditampilkan pada halaman ini.
                                            @endif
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
                    {{ $laporans->withQueryString()->links() }}
                </div>

            </div>

        @endif

        {{-- Modal Hapus Arsip --}}
        @foreach ($laporans as $laporan)

            @if (!$laporan->status_verifikasi)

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

                        @if ($laporan->ditolak)
                            <span class="archive-modal-rejected">
                                Arsip ini telah ditolak oleh Pemilik.
                                Pastikan alasan penolakan sudah diperiksa sebelum menghapusnya.
                            </span>
                        @endif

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

            @endif

        @endforeach

    </div>

    <style>
        .archive-page {
            width: 100%;
            max-width: 1400px;
            min-width: 0;
            margin: 0 auto;
            padding: 20px;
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
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .archive-header {
            margin-bottom: 20px;
        }

        .archive-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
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

        .archive-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 15px;
            margin-bottom: 16px;
            border-radius: 12px;
            font-size: .85rem;
            line-height: 1.5;
            overflow-wrap: anywhere;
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

        .archive-panel {
            width: 100%;
            min-width: 0;
            max-width: 100%;
            overflow: hidden;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 15px;
            box-shadow: 0 2px 7px rgba(0, 0, 0, .025);
        }

        /* Filter */

        .archive-filter-panel {
            width: 100%;
            min-width: 0;
            padding: 19px 20px;
            border-bottom: 1px solid color-mix(in srgb, currentColor 10%, transparent);
        }

        .archive-filter-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 17px;
        }

        .archive-filter-title {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .filter-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 10%, transparent);
            border-radius: 10px;
        }

        .filter-heading-icon svg {
            width: 20px;
            height: 20px;
        }

        .archive-filter-title h3 {
            margin: 0;
            font-size: .92rem;
            font-weight: 800;
        }

        .archive-filter-title p {
            margin: 3px 0 0;
            color: color-mix(in srgb, var(--color-base-content) 58%, transparent);
            font-size: .74rem;
            line-height: 1.5;
        }

        .archive-filter-grid {
            display: grid;
            grid-template-columns:
                minmax(200px, 1.6fr)
                minmax(115px, .75fr)
                minmax(165px, 1fr)
                auto;
            align-items: end;
            gap: 11px;
            width: 100%;
            min-width: 0;
        }

        .archive-filter-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .archive-filter-group label {
            color: color-mix(in srgb, var(--color-base-content) 78%, transparent);
            font-size: .72rem;
            font-weight: 750;
        }

        .archive-filter-group input,
        .archive-filter-group select {
            width: 100%;
            min-width: 0;
            height: 41px;
            padding: 0 11px;
            color: var(--color-base-content);
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 17%, transparent);
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: .75rem;
            transition: .2s ease;
        }

        .archive-filter-group input:focus,
        .archive-filter-group select:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-primary) 12%, transparent);
        }

        .archive-search-input {
            position: relative;
            width: 100%;
            min-width: 0;
        }

        .archive-search-input svg {
            position: absolute;
            top: 50%;
            left: 11px;
            width: 17px;
            height: 17px;
            color: color-mix(in srgb, var(--color-base-content) 48%, transparent);
            transform: translateY(-50%);
            pointer-events: none;
        }

        .archive-search-input input {
            padding-left: 36px;
        }

        .archive-filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: max-content;
        }

        .archive-filter-submit,
        .archive-filter-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 41px;
            padding: 8px 13px;
            border-radius: 8px;
            font-family: inherit;
            font-size: .75rem;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .archive-filter-submit svg,
        .archive-filter-reset svg {
            width: 16px;
            height: 16px;
        }

        .archive-filter-submit {
            color: #fff;
            background: var(--color-primary);
            border: 1px solid var(--color-primary);
        }

        .archive-filter-submit:hover {
            filter: brightness(.92);
            transform: translateY(-1px);
        }

        .archive-filter-reset {
            color: #dc2626;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .archive-filter-reset:hover {
            color: #fff;
            background: #dc2626;
            border-color: #dc2626;
        }

        .archive-active-filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid color-mix(in srgb, currentColor 9%, transparent);
        }

        .active-filter-label {
            color: color-mix(in srgb, var(--color-base-content) 65%, transparent);
            font-size: .7rem;
            font-weight: 750;
        }

        .active-filter-chip {
            display: inline-flex;
            align-items: center;
            max-width: 100%;
            padding: 5px 9px;
            color: var(--color-primary);
            background: color-mix(in srgb, var(--color-primary) 9%, transparent);
            border: 1px solid color-mix(in srgb, var(--color-primary) 18%, transparent);
            border-radius: 7px;
            font-size: .68rem;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        /* Header Daftar */

        .archive-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-width: 0;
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

        /* Status */

        .archive-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            width: fit-content;
            max-width: 100%;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: .68rem;
            font-weight: 800;
            line-height: 1.4;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .archive-status svg {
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

        .status-rejected {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .verification-info,
        .verification-rejected {
            display: block;
            font-size: .76rem;
            line-height: 1.5;
        }

        .verification-info {
            color: #166534;
        }

        .verification-rejected,
        .rejected-by {
            color: #b91c1c;
        }

        .verification-pending {
            color: #92400e;
            font-size: .76rem;
        }

        .verification-info small,
        .verification-rejected small {
            display: block;
            margin-top: 3px;
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .68rem;
            font-weight: 500;
        }

        .table-rejection-reason {
            width: 100%;
            min-width: 0;
            margin-top: 5px;
            padding: 8px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 7px;
        }

        .table-rejection-reason strong {
            color: #9f1239;
            font-size: .68rem;
        }

        .table-rejection-reason p {
            margin: 3px 0 0;
            color: #881337;
            font-size: .68rem;
            line-height: 1.5;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .mobile-rejection-reason {
            width: 100%;
            min-width: 0;
            padding: 11px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 9px;
        }

        .rejection-reason-title {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #9f1239;
            font-size: .75rem;
            font-weight: 800;
        }

        .rejection-reason-title svg {
            width: 16px;
            height: 16px;
        }

        .mobile-rejection-reason p {
            margin: 7px 0 0;
            color: #881337;
            font-size: .75rem;
            line-height: 1.6;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* Tabel Desktop */

        .archive-table-wrapper {
            display: block;
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }

        .archive-table {
            width: 100%;
            min-width: 0;
            max-width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            border-spacing: 0;
            font-size: .73rem;
        }

        .archive-table .col-number { width: 4%; }
        .archive-table .col-name { width: 18%; }
        .archive-table .col-period { width: 10%; }
        .archive-table .col-user { width: 12%; }
        .archive-table .col-date { width: 13%; }
        .archive-table .col-status { width: 22%; }
        .archive-table .col-action { width: 21%; }

        .archive-table thead {
            background: color-mix(in srgb, var(--color-base-content) 5%, var(--color-base-100));
        }

        .archive-table th {
            padding: 11px 7px;
            color: color-mix(in srgb, var(--color-base-content) 72%, transparent);
            font-size: .68rem;
            font-weight: 800;
            line-height: 1.4;
            text-align: left;
            vertical-align: middle;
            overflow-wrap: anywhere;
            word-break: break-word;
            border-bottom: 1px solid color-mix(in srgb, currentColor 12%, transparent);
        }

        .archive-table td {
            padding: 11px 7px;
            font-size: .72rem;
            line-height: 1.5;
            text-align: left;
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
            max-width: 100%;
        }

        .table-report-name strong {
            font-size: .74rem;
            font-weight: 750;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .table-report-name span {
            color: color-mix(in srgb, var(--color-base-content) 52%, transparent);
            font-size: .65rem;
            overflow-wrap: anywhere;
        }

        .period-text,
        .user-text {
            display: block;
            min-width: 0;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .table-date {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .table-date strong {
            font-size: .72rem;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .table-date span {
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .66rem;
        }

        .table-verification {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
            min-width: 0;
        }

        .table-verification strong {
            font-size: .7rem;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .table-verification > span:last-child {
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
            font-size: .65rem;
        }

        /* Tombol Aksi */

        .archive-table-actions {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 6px;
            width: 100%;
            min-width: 0;
        }

        .archive-action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            min-width: 0;
            min-height: 33px;
            padding: 6px 5px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: .68rem;
            font-weight: 750;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            overflow-wrap: anywhere;
            white-space: normal;
            transition: .2s ease;
        }

        .archive-action-btn svg {
            width: 14px;
            height: 14px;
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
        }

        .archive-locked-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            width: 100%;
            min-width: 0;
            min-height: 33px;
            padding: 6px 5px;
            color: #15803d;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            font-size: .65rem;
            font-weight: 750;
            line-height: 1.4;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .archive-locked-info svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        /* Tampilan Mobile */

        .archive-mobile-list {
            display: none;
        }

        .archive-mobile-card {
            width: 100%;
            min-width: 0;
            max-width: 100%;
            padding: 16px;
            background: var(--color-base-100);
            border: 1px solid color-mix(in srgb, currentColor 12%, transparent);
            border-radius: 13px;
            overflow: hidden;
        }

        .mobile-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .mobile-card-number {
            color: var(--color-primary);
            font-size: .72rem;
            font-weight: 800;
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
            word-break: break-word;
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
            width: 100%;
            min-width: 0;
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
            max-width: 100%;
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
            word-break: break-word;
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
            width: 100%;
            min-width: 0;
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

        /* Data Kosong */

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

        /* Pagination */

        .archive-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            min-width: 0;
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
            min-width: 0;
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

        /* Modal Hapus */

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

        .archive-modal-warning,
        .archive-modal-rejected {
            display: block;
            margin-top: 9px;
            font-size: .72rem;
            line-height: 1.5;
        }

        .archive-modal-warning {
            color: color-mix(in srgb, var(--color-base-content) 55%, transparent);
        }

        .archive-modal-rejected {
            padding: 9px;
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 8px;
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

        /* Responsive */

        @media (max-width: 1100px) {
            .archive-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .archive-filter-actions {
                grid-column: 1 / -1;
                justify-content: flex-end;
            }
        }

        @media (max-width: 900px) {
            .archive-page {
                padding: 16px;
            }

            .archive-table-wrapper {
                display: none !important;
            }

            .archive-mobile-list {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr);
                gap: 11px;
                width: 100%;
                min-width: 0;
                padding: 12px;
            }

            .archive-mobile-card {
                width: 100%;
                min-width: 0;
                max-width: 100%;
                padding: 14px;
            }

            .archive-mobile-actions {
                display: flex;
                flex-direction: column;
                gap: 8px;
                width: 100%;
            }

            .archive-mobile-actions .archive-action-btn {
                width: 100%;
                min-height: 43px;
                font-size: .78rem;
            }

            .archive-mobile-actions .archive-locked-info {
                min-height: 40px;
                font-size: .7rem;
            }

            .archive-pagination {
                flex-direction: column;
                align-items: flex-start;
            }

            .pagination-links {
                width: 100%;
            }

            .pagination-links nav {
                justify-content: flex-start;
            }
        }

        @media (max-width: 640px) {
            .archive-page {
                padding: 12px;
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

            .archive-summary-grid {
                grid-template-columns: minmax(0, 1fr);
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

            .archive-filter-panel {
                padding: 14px;
            }

            .archive-filter-header {
                align-items: flex-start;
            }

            .archive-filter-title {
                align-items: flex-start;
            }

            .archive-filter-title h3 {
                font-size: .85rem;
            }

            .archive-filter-title p {
                font-size: .68rem;
            }

            .archive-filter-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 11px;
            }

            .archive-filter-group input,
            .archive-filter-group select {
                height: 42px;
            }

            .archive-filter-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                grid-column: auto;
                width: 100%;
            }

            .archive-filter-submit,
            .archive-filter-reset {
                width: 100%;
                min-height: 42px;
            }

            .archive-panel-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
                padding: 14px;
            }

            .archive-panel-header h2 {
                font-size: .9rem;
            }

            .archive-panel-header p {
                font-size: .7rem;
            }

            .archive-total-badge {
                align-self: flex-start;
                padding: 5px 8px;
                font-size: .67rem;
            }

            .archive-mobile-list {
                padding: 10px;
                gap: 10px;
            }

            .archive-mobile-card {
                padding: 12px;
                border-radius: 12px;
            }

            .mobile-card-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .archive-status {
                justify-content: flex-start;
            }

            .archive-mobile-actions .archive-action-btn {
                min-height: 44px;
                font-size: .78rem;
            }

            .archive-pagination {
                padding: 12px;
            }

            .pagination-info {
                font-size: .7rem;
                line-height: 1.6;
            }

            .archive-modal-box {
                max-width: 340px;
                padding: 22px 17px;
                border-radius: 16px;
            }
        }

        @media (max-width: 360px) {
            .archive-page {
                padding: 9px;
            }

            .archive-heading h1 {
                font-size: 1.12rem;
            }

            .archive-heading p {
                font-size: .69rem;
            }

            .archive-summary-card {
                gap: 10px;
                padding: 12px;
            }

            .archive-filter-panel {
                padding: 11px;
            }

            .archive-panel-header {
                padding: 12px;
            }

            .archive-mobile-list {
                padding: 8px;
            }

            .archive-mobile-card {
                padding: 11px;
            }

            .archive-modal-actions {
                gap: 7px;
            }
        }
    </style>
</x-layout>