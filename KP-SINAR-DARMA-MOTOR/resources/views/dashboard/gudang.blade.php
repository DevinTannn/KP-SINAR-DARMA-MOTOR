<x-layout>
    <style>
        .gudang-dashboard-header {
            background: linear-gradient(110deg, #91AECF 0%, #829FBE 50%, #7693B2 100%);
            transition: background 250ms ease;
        }

        html[data-theme="dark"] .gudang-dashboard-header {
            background: linear-gradient(110deg, #26374D 0%, #293D55 50%, #30445B 100%);
        }
    </style>

    <div class="space-y-6">

        {{-- HEADER DASHBOARD --}}
        <section class="gudang-dashboard-header relative overflow-hidden rounded-2xl p-5 text-white shadow-sm sm:p-7">
            <div class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full border-[25px] border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-20 right-32 h-40 w-40 rounded-full bg-white/5"></div>

            <div class="relative z-10 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-white/80 sm:text-xs">
                        Sinar Darma Motor KM 5
                    </p>

                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Dashboard Gudang
                    </h1>

                    <p class="mt-2 text-xs text-white/90 sm:text-sm">
                        Selamat datang,
                        <span class="font-semibold text-white">
                            {{ Auth::user()->nama_lengkap ?? Auth::user()->username }}
                        </span>
                    </p>

                    <div class="mt-3 flex items-center gap-2 text-xs text-white/80 sm:text-sm">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14H3V6a2 2 0 012-2z"/>
                        </svg>

                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                    </div>
                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/10 sm:h-16 sm:w-16">
                    <svg class="h-7 w-7 text-white sm:h-9 sm:w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M3 7l9-4 9 4-9 4-9-4z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M3 7v10l9 4 9-4V7M12 11v10"/>
                    </svg>
                </div>
            </div>

            <div class="relative z-10 mt-4">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    {{ Auth::user()->role }}
                </span>
            </div>
        </section>

        {{-- RINGKASAN DATA --}}
        <section>
            <div class="mb-3">
                <h2 class="text-base font-bold text-base-content">Ringkasan Data</h2>
                <p class="text-xs text-base-content/60">
                    Informasi persediaan dan transaksi barang.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

                {{-- TOTAL BARANG --}}
                <div class="rounded-xl border border-base-300 bg-base-100 p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-base-content/60">Total Barang</p>
                        <span class="rounded-lg bg-base-200 p-2 text-base-content">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </span>
                    </div>

                    <p class="mt-3 text-2xl font-bold text-base-content">
                        {{ number_format($totalBarang ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-base-content/50">Jenis barang terdaftar</p>
                </div>

                {{-- TOTAL STOK --}}
                <div class="rounded-xl border border-base-300 bg-base-100 p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-base-content/60">Total Stok</p>
                        <span class="rounded-lg bg-base-200 p-2 text-base-content">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M5 7h14M5 12h14M5 17h14"/>
                            </svg>
                        </span>
                    </div>

                    <p class="mt-3 text-2xl font-bold text-base-content">
                        {{ number_format($totalStok ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-base-content/50">Jumlah seluruh persediaan</p>
                </div>

                {{-- BARANG MASUK --}}
                <div class="rounded-xl border border-base-300 bg-base-100 p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-base-content/60">Barang Masuk</p>
                        <span class="rounded-lg bg-base-200 p-2 text-base-content">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 19V5m-7 7l7-7 7 7"/>
                            </svg>
                        </span>
                    </div>

                    <p class="mt-3 text-2xl font-bold text-base-content">
                        {{ number_format($barangMasukHariIni ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-base-content/50">Unit masuk hari ini</p>
                </div>

                {{-- BARANG KELUAR --}}
                <div class="rounded-xl border border-base-300 bg-base-100 p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-base-content/60">Barang Keluar</p>
                        <span class="rounded-lg bg-base-200 p-2 text-base-content">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 5v14m7-7l-7 7-7-7"/>
                            </svg>
                        </span>
                    </div>

                    <p class="mt-3 text-2xl font-bold text-base-content">
                        {{ number_format($barangKeluarHariIni ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-base-content/50">Unit keluar hari ini</p>
                </div>

            </div>
        </section>

        {{-- PERINGATAN DEAD STOCK --}}
        <section class="overflow-hidden rounded-xl border border-base-300 bg-base-100 shadow-sm">

            <div class="flex items-center justify-between gap-3 border-b border-base-300 p-4">
                <div class="flex min-w-0 items-center gap-2">
                    <span class="shrink-0 rounded-lg bg-amber-500/10 p-2 text-amber-600 dark:text-amber-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>
                    </span>

                    <div class="min-w-0">
                        <h2 class="text-sm font-bold text-base-content">
                            Peringatan Dead Stock
                        </h2>
                        <p class="mt-1 text-xs text-base-content/50">
                            Barang yang tidak mengalami pengeluaran selama minimal 3 bulan.
                        </p>
                    </div>
                </div>

                <span class="shrink-0 rounded-full bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-600 dark:text-amber-400">
                    {{ number_format($totalDeadStock ?? 0) }} Barang
                </span>
            </div>

            @if(isset($deadStockItems) && $deadStockItems->count() > 0)

                {{-- TABEL DESKTOP --}}
                <div class="hidden overflow-x-auto sm:block">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-base-200 text-xs text-base-content/60">
                            <tr>
                                <th class="px-4 py-3 font-semibold">No.</th>
                                <th class="px-4 py-3 font-semibold">ID Barang</th>
                                <th class="px-4 py-3 font-semibold">Nama Barang</th>
                                <th class="px-4 py-3 text-center font-semibold">Stok</th>
                                <th class="px-4 py-3 text-center font-semibold">Terakhir Keluar</th>
                                <th class="px-4 py-3 text-center font-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-base-300">
                            @foreach($deadStockItems as $index => $barang)
                                @php
                                    $terakhirKeluar = $barang->terakhir_keluar
                                        ? \Carbon\Carbon::parse($barang->terakhir_keluar)
                                        : null;

                                    $lamaTidakKeluar = $terakhirKeluar
                                        ? (int) floor($terakhirKeluar->diffInDays(now()) / 30.4375)
                                        : null;

                                    if (!$terakhirKeluar) {
                                        $statusDeadStock = 'Belum Pernah Keluar';
                                        $warnaDeadStock = 'bg-base-200 text-base-content/70';
                                    } elseif ($lamaTidakKeluar >= 12) {
                                        $statusDeadStock = '12 Bulan atau Lebih';
                                        $warnaDeadStock = 'bg-red-500/10 text-red-600 dark:text-red-400';
                                    } elseif ($lamaTidakKeluar >= 6) {
                                        $statusDeadStock = '6 Bulan atau Lebih';
                                        $warnaDeadStock = 'bg-orange-500/10 text-orange-600 dark:text-orange-400';
                                    } else {
                                        $statusDeadStock = '3 Bulan atau Lebih';
                                        $warnaDeadStock = 'bg-amber-500/10 text-amber-600 dark:text-amber-400';
                                    }
                                @endphp

                                <tr class="transition hover:bg-base-200/50">
                                    <td class="px-4 py-3 text-base-content">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-4 py-3 font-medium text-base-content">
                                        {{ $barang->id_barang }}
                                    </td>

                                    <td class="px-4 py-3 text-base-content">
                                        <div class="font-medium">
                                            {{ $barang->nama_barang }}
                                        </div>

                                        @if($barang->merek)
                                            <div class="mt-1 text-xs text-base-content/50">
                                                {{ $barang->merek }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-center font-bold text-base-content">
                                        {{ number_format($barang->stok) }}
                                    </td>

                                    <td class="px-4 py-3 text-center text-xs text-base-content/70">
                                        @if($terakhirKeluar)
                                            {{ $terakhirKeluar->locale('id')->translatedFormat('d M Y') }}
                                        @else
                                            Belum pernah
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $warnaDeadStock }}">
                                            {{ $statusDeadStock }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- TAMPILAN MOBILE --}}
                <div class="divide-y divide-base-300 sm:hidden">
                    @foreach($deadStockItems as $barang)
                        @php
                            $terakhirKeluar = $barang->terakhir_keluar
                                ? \Carbon\Carbon::parse($barang->terakhir_keluar)
                                : null;

                            $lamaTidakKeluar = $terakhirKeluar
                                ? (int) floor($terakhirKeluar->diffInDays(now()) / 30.4375)
                                : null;

                            if (!$terakhirKeluar) {
                                $statusDeadStock = 'Belum Pernah Keluar';
                                $warnaDeadStock = 'bg-base-200 text-base-content/70';
                            } elseif ($lamaTidakKeluar >= 12) {
                                $statusDeadStock = '12 Bulan atau Lebih';
                                $warnaDeadStock = 'bg-red-500/10 text-red-600 dark:text-red-400';
                            } elseif ($lamaTidakKeluar >= 6) {
                                $statusDeadStock = '6 Bulan atau Lebih';
                                $warnaDeadStock = 'bg-orange-500/10 text-orange-600 dark:text-orange-400';
                            } else {
                                $statusDeadStock = '3 Bulan atau Lebih';
                                $warnaDeadStock = 'bg-amber-500/10 text-amber-600 dark:text-amber-400';
                            }
                        @endphp

                        <div class="space-y-2 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-base-content">
                                        {{ $barang->nama_barang }}
                                    </p>
                                    <p class="mt-1 text-xs text-base-content/50">
                                        {{ $barang->id_barang }}
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-lg bg-base-200 px-2.5 py-1.5 text-xs font-bold text-base-content">
                                    {{ number_format($barang->stok) }} Unit
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs text-base-content/60">
                                    Terakhir keluar:
                                    @if($terakhirKeluar)
                                        {{ $terakhirKeluar->locale('id')->translatedFormat('d M Y') }}
                                    @else
                                        Belum pernah
                                    @endif
                                </p>

                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $warnaDeadStock }}">
                                    {{ $statusDeadStock }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- INFORMASI DAN TOMBOL --}}
                <div class="flex flex-col gap-3 border-t border-base-300 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-base-content/50">
                        Menampilkan maksimal 5 barang dari
                        {{ number_format($totalDeadStock ?? 0) }} barang terindikasi.
                    </p>

                    <a href="{{ route('laporan.dead-stock') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-base-200 px-4 py-2 text-xs font-semibold text-base-content transition hover:bg-base-300">
                        Lihat Semua

                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 12h14m-6-6l6 6-6 6"/>
                        </svg>
                    </a>
                </div>

            @else

                {{-- TIDAK ADA PERINGATAN --}}
                <div class="p-8 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <p class="mt-3 text-sm font-semibold text-base-content">
                        Tidak Ada Peringatan Dead Stock
                    </p>

                    <p class="mt-1 text-xs text-base-content/50">
                        Belum ada barang yang memenuhi kriteria tidak mengalami pengeluaran selama minimal 3 bulan.
                    </p>
                </div>

            @endif
        </section>

        {{-- AKSES CEPAT --}}
        <section>
            <div class="mb-3">
                <h2 class="text-base font-bold text-base-content">Akses Cepat</h2>
                <p class="text-xs text-base-content/60">
                    Akses fitur yang sering digunakan.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 lg:grid-cols-3">

                {{-- TAMBAH BARANG --}}
                <a href="{{ route('barang.create') }}"
                    class="group flex min-w-0 items-center gap-3 rounded-xl border border-base-300 bg-base-100 p-3 shadow-sm transition hover:border-base-content/40 hover:shadow-md">
                    <span class="shrink-0 rounded-lg bg-base-200 p-2.5 text-base-content">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14"/>
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-xs font-bold text-base-content">Tambah Barang</span>
                        <span class="block text-[10px] text-base-content/50">Data barang baru</span>
                    </span>
                </a>

                {{-- TAMBAH SUPPLIER --}}
                <a href="{{ route('supplier.create') }}"
                    class="group flex min-w-0 items-center gap-3 rounded-xl border border-base-300 bg-base-100 p-3 shadow-sm transition hover:border-base-content/40 hover:shadow-md">
                    <span class="shrink-0 rounded-lg bg-base-200 p-2.5 text-base-content">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 7h13v11H3zM16 11h3l2 3v4h-5M7 18a2 2 0 104 0m6 0a2 2 0 104 0"/>
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-xs font-bold text-base-content">Tambah Supplier</span>
                        <span class="block text-[10px] text-base-content/50">Data pemasok</span>
                    </span>
                </a>

                {{-- BARANG MASUK --}}
                <a href="{{ route('barang-masuk.create') }}"
                    class="group flex min-w-0 items-center gap-3 rounded-xl border border-base-300 bg-base-100 p-3 shadow-sm transition hover:border-base-content/40 hover:shadow-md">
                    <span class="shrink-0 rounded-lg bg-base-200 p-2.5 text-base-content">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 19V5m-7 7l7-7 7 7"/>
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-xs font-bold text-base-content">Barang Masuk</span>
                        <span class="block text-[10px] text-base-content/50">Catat penerimaan</span>
                    </span>
                </a>

                {{-- BARANG KELUAR --}}
                <a href="{{ route('barang-keluar.create') }}"
                    class="group flex min-w-0 items-center gap-3 rounded-xl border border-base-300 bg-base-100 p-3 shadow-sm transition hover:border-base-content/40 hover:shadow-md">
                    <span class="shrink-0 rounded-lg bg-base-200 p-2.5 text-base-content">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m7-7l-7 7-7-7"/>
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-xs font-bold text-base-content">Barang Keluar</span>
                        <span class="block text-[10px] text-base-content/50">Catat pengeluaran</span>
                    </span>
                </a>

                {{-- LAPORAN --}}
                <a href="{{ route('laporan.index') }}"
                    class="group flex min-w-0 items-center gap-3 rounded-xl border border-base-300 bg-base-100 p-3 shadow-sm transition hover:border-base-content/40 hover:shadow-md">
                    <span class="shrink-0 rounded-lg bg-base-200 p-2.5 text-base-content">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 4h8l4 4v12H4V4h4zm0 0v5h8V4M8 14h8m-8 4h8"/>
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-xs font-bold text-base-content">Laporan</span>
                        <span class="block text-[10px] text-base-content/50">Buat dan kelola laporan</span>
                    </span>
                </a>

            </div>
        </section>

        {{-- STOK MENIPIS --}}
        <section class="overflow-hidden rounded-xl border border-base-300 bg-base-100 shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-base-300 p-4">
                <div>
                    <h2 class="text-sm font-bold text-base-content">Stok Menipis</h2>
                    <p class="mt-1 text-xs text-base-content/50">
                        Barang dengan jumlah stok yang perlu diperhatikan.
                    </p>
                </div>

                <span class="shrink-0 rounded-lg bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-600 dark:text-amber-400">
                    {{ isset($stokMenipis) ? $stokMenipis->count() : 0 }} Barang
                </span>
            </div>

            @if(isset($stokMenipis) && $stokMenipis->count() > 0)

                <div class="hidden overflow-x-auto sm:block">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-base-200 text-xs text-base-content/60">
                            <tr>
                                <th class="px-4 py-3 font-semibold">No.</th>
                                <th class="px-4 py-3 font-semibold">ID Barang</th>
                                <th class="px-4 py-3 font-semibold">Nama Barang</th>
                                <th class="px-4 py-3 text-center font-semibold">Stok</th>
                                <th class="px-4 py-3 text-center font-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-base-300">
                            @foreach($stokMenipis as $index => $barang)
                                <tr class="transition hover:bg-base-200/50">
                                    <td class="px-4 py-3 text-base-content">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-medium text-base-content">{{ $barang->id_barang }}</td>
                                    <td class="px-4 py-3 text-base-content">{{ $barang->nama_barang }}</td>
                                    <td class="px-4 py-3 text-center font-bold text-base-content">
                                        {{ number_format($barang->stok) }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($barang->stok <= 0)
                                            <span class="rounded-full bg-red-500/10 px-2.5 py-1 text-xs font-semibold text-red-600 dark:text-red-400">Habis</span>
                                        @else
                                            <span class="rounded-full bg-amber-500/10 px-2.5 py-1 text-xs font-semibold text-amber-600 dark:text-amber-400">Menipis</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="divide-y divide-base-300 sm:hidden">
                    @foreach($stokMenipis as $barang)
                        <div class="flex items-center justify-between gap-3 p-4">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-base-content">{{ $barang->nama_barang }}</p>
                                <p class="mt-1 text-xs text-base-content/60">{{ $barang->id_barang }}</p>
                            </div>

                            <div class="shrink-0 text-right">
                                <p class="text-sm font-bold text-base-content">{{ number_format($barang->stok) }} Unit</p>
                                @if($barang->stok <= 0)
                                    <span class="text-[10px] font-semibold text-red-600 dark:text-red-400">Habis</span>
                                @else
                                    <span class="text-[10px] font-semibold text-amber-600 dark:text-amber-400">Menipis</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

            @else
                <div class="p-8 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-base-200 text-base-content">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <p class="mt-3 text-sm font-semibold text-base-content">Tidak Ada Stok Menipis</p>
                    <p class="mt-1 text-xs text-base-content/50">Semua stok barang dalam kondisi aman.</p>
                </div>
            @endif
        </section>

        {{-- TRANSAKSI TERBARU --}}
        <section>
            <div class="mb-3">
                <h2 class="text-base font-bold text-base-content">Transaksi Terbaru</h2>
                <p class="text-xs text-base-content/60">
                    Informasi transaksi barang masuk dan keluar.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

                {{-- BARANG MASUK --}}
                <div class="overflow-hidden rounded-xl border border-base-300 bg-base-100 shadow-sm">
                    <div class="flex items-center justify-between gap-2 border-b border-base-300 p-4">
                        <div class="flex items-center gap-2">
                            <span class="rounded-lg bg-base-200 p-2 text-base-content">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V5m-7 7l7-7 7 7"/>
                                </svg>
                            </span>

                            <div>
                                <h3 class="text-sm font-bold text-base-content">Barang Masuk</h3>
                                <p class="text-xs text-base-content/50">Lima penerimaan terbaru</p>
                            </div>
                        </div>

                        <a href="{{ route('barang-masuk.index') }}"
                            class="shrink-0 text-xs font-semibold text-base-content/60 hover:text-base-content">
                            Lihat Semua
                        </a>
                    </div>

                    @if(isset($recentMasuk) && $recentMasuk->count() > 0)
                        <div class="divide-y divide-base-300">
                            @foreach($recentMasuk as $masuk)
                                @php
                                    $namaBarangMasuk =
                                        data_get($masuk, 'barang.nama_barang')
                                        ?? data_get($masuk, 'nama_barang')
                                        ?? data_get($masuk, 'id_barang')
                                        ?? 'Barang tidak diketahui';

                                    $namaSupplierMasuk =
                                        data_get($masuk, 'supplier.nama_supplier')
                                        ?? data_get($masuk, 'nama_supplier')
                                        ?? data_get($masuk, 'id_supplier')
                                        ?? 'Tidak diketahui';

                                    $tanggalMasuk = data_get($masuk, 'tanggal');
                                    $jumlahMasuk = data_get($masuk, 'jumlah', 0);
                                @endphp

                                <div class="flex items-center justify-between gap-3 p-4">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-base-content">{{ $namaBarangMasuk }}</p>

                                        <p class="mt-1 truncate text-xs text-base-content/60">
                                            {{ data_get($masuk, 'id_barang_masuk', '-') }}
                                            <span class="px-1">·</span>
                                            {{ $namaSupplierMasuk }}
                                        </p>

                                        <p class="mt-1 text-[10px] text-base-content/50">
                                            @if($tanggalMasuk)
                                                {{ \Carbon\Carbon::parse($tanggalMasuk)->locale('id')->translatedFormat('d M Y') }}
                                            @else
                                                Tanggal tidak tersedia
                                            @endif
                                        </p>
                                    </div>

                                    <span class="shrink-0 rounded-lg bg-base-200 px-2.5 py-1.5 text-xs font-bold text-base-content">
                                        {{ number_format((float) $jumlahMasuk) }} Unit
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 text-center text-xs text-base-content/50">
                            Belum ada transaksi barang masuk.
                        </div>
                    @endif
                </div>

                {{-- BARANG KELUAR --}}
                <div class="overflow-hidden rounded-xl border border-base-300 bg-base-100 shadow-sm">
                    <div class="flex items-center justify-between gap-2 border-b border-base-300 p-4">
                        <div class="flex items-center gap-2">
                            <span class="rounded-lg bg-base-200 p-2 text-base-content">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m7-7l-7 7-7-7"/>
                                </svg>
                            </span>

                            <div>
                                <h3 class="text-sm font-bold text-base-content">Barang Keluar</h3>
                                <p class="text-xs text-base-content/50">Lima pengeluaran terbaru</p>
                            </div>
                        </div>

                        <a href="{{ route('barang-keluar.index') }}"
                            class="shrink-0 text-xs font-semibold text-base-content/60 hover:text-base-content">
                            Lihat Semua
                        </a>
                    </div>

                    @if(isset($recentKeluar) && $recentKeluar->count() > 0)
                        <div class="divide-y divide-base-300">
                            @foreach($recentKeluar as $keluar)
                                @php
                                    $namaBarangKeluar =
                                        data_get($keluar, 'barang.nama_barang')
                                        ?? data_get($keluar, 'nama_barang')
                                        ?? data_get($keluar, 'id_barang')
                                        ?? 'Barang tidak diketahui';

                                    $tanggalKeluar = data_get($keluar, 'tanggal');
                                    $jumlahKeluar = data_get($keluar, 'jumlah', 0);
                                @endphp

                                <div class="flex items-center justify-between gap-3 p-4">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-base-content">{{ $namaBarangKeluar }}</p>

                                        <p class="mt-1 truncate text-xs text-base-content/60">
                                            {{ data_get($keluar, 'id_barang_keluar', '-') }}
                                        </p>

                                        <p class="mt-1 text-[10px] text-base-content/50">
                                            @if($tanggalKeluar)
                                                {{ \Carbon\Carbon::parse($tanggalKeluar)->locale('id')->translatedFormat('d M Y') }}
                                            @else
                                                Tanggal tidak tersedia
                                            @endif
                                        </p>
                                    </div>

                                    <span class="shrink-0 rounded-lg bg-base-200 px-2.5 py-1.5 text-xs font-bold text-base-content">
                                        {{ number_format((float) $jumlahKeluar) }} Unit
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 text-center text-xs text-base-content/50">
                            Belum ada transaksi barang keluar.
                        </div>
                    @endif
                </div>

            </div>
        </section>

    </div>
</x-layout>