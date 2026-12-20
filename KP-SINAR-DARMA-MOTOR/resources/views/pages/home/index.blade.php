<x-layout>
    <div class="min-h-screen bg-base-200">
        <div class="mx-auto w-full max-w-7xl space-y-5 p-3 sm:space-y-6 sm:p-5 lg:p-8">

            {{-- HEADER --}}
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-blue-900 to-blue-700 p-5 text-white shadow-lg sm:p-7">
                <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-white/5"></div>
                <div class="absolute -bottom-20 right-24 h-52 w-52 rounded-full bg-white/5"></div>

                <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-medium text-blue-100">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Sistem Inventori
                        </div>

                        <h1 class="text-xl font-bold tracking-tight sm:text-2xl lg:text-3xl">
                            Selamat Datang,
                            <span class="block sm:inline">{{ Auth::user()->nama_lengkap }}</span>
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100">
                            Kelola dan pantau persediaan barang Sinar Darma Motor KM 5 dengan lebih mudah dan terstruktur.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <div class="rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 backdrop-blur-sm">
                            <p class="text-[10px] uppercase tracking-wider text-blue-200">Hak Akses</p>
                            <p class="mt-0.5 text-sm font-semibold">{{ Auth::user()->role }}</p>
                        </div>

                        <div class="rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 backdrop-blur-sm">
                            <p class="text-[10px] uppercase tracking-wider text-blue-200">Tanggal</p>
                            <p class="mt-0.5 text-sm font-semibold">
                                {{ now()->translatedFormat('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- RINGKASAN --}}
            <section class="space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-base-content sm:text-xl">
                        Ringkasan Persediaan
                    </h2>
                    <p class="mt-1 text-xs text-base-content/60 sm:text-sm">
                        Gambaran umum persediaan dan aktivitas transaksi.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">

                    {{-- TOTAL BARANG --}}
                    <div class="rounded-2xl border border-base-300 bg-base-100 p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:p-5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-base-content/60 sm:text-sm">
                                    Total Jenis Barang
                                </p>
                                <h3 class="mt-3 text-2xl font-bold tracking-tight text-base-content sm:text-3xl">
                                    {{ number_format($totalBarang) }}
                                </h3>
                            </div>

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary sm:h-11 sm:w-11">
                                <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-[11px] leading-relaxed text-base-content/50 sm:text-xs">
                            Jenis barang terdaftar
                        </p>
                    </div>

                    {{-- TOTAL STOK --}}
                    <div class="rounded-2xl border border-base-300 bg-base-100 p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:p-5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-base-content/60 sm:text-sm">
                                    Total Sisa Stok
                                </p>
                                <h3 class="mt-3 text-2xl font-bold tracking-tight text-base-content sm:text-3xl">
                                    {{ number_format($totalStok) }}
                                </h3>
                            </div>

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-secondary/10 text-secondary sm:h-11 sm:w-11">
                                <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-[11px] leading-relaxed text-base-content/50 sm:text-xs">
                            Total unit tersedia
                        </p>
                    </div>

                    {{-- BARANG MASUK --}}
                    <div class="rounded-2xl border border-base-300 bg-base-100 p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:p-5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-base-content/60 sm:text-sm">
                                    Transaksi Masuk
                                </p>
                                <h3 class="mt-3 text-2xl font-bold tracking-tight text-base-content sm:text-3xl">
                                    {{ number_format($masukBulanIni) }}
                                </h3>
                            </div>

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-success/10 text-success sm:h-11 sm:w-11">
                                <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-[11px] leading-relaxed text-base-content/50 sm:text-xs">
                            Jumlah transaksi bulan ini
                        </p>
                    </div>

                    {{-- BARANG KELUAR --}}
                    <div class="rounded-2xl border border-base-300 bg-base-100 p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:p-5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-base-content/60 sm:text-sm">
                                    Transaksi Keluar
                                </p>
                                <h3 class="mt-3 text-2xl font-bold tracking-tight text-base-content sm:text-3xl">
                                    {{ number_format($keluarBulanIni) }}
                                </h3>
                            </div>

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-warning/10 text-warning sm:h-11 sm:w-11">
                                <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-[11px] leading-relaxed text-base-content/50 sm:text-xs">
                            Jumlah transaksi bulan ini
                        </p>
                    </div>

                </div>
            </section>

            {{-- AKSES CEPAT --}}
            <section class="rounded-2xl border border-base-300 bg-base-100 p-4 shadow-sm sm:p-6">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-base-content">
                        Akses Cepat
                    </h2>
                    <p class="mt-1 text-xs text-base-content/60 sm:text-sm">
                        Pilih aktivitas yang ingin dilakukan.
                    </p>
                </div>

                @if (Auth::user()->role === 'Gudang')
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

                        {{-- BARANG MASUK --}}
                        <a href="{{ route('barang-masuk.create') }}"
                           class="group flex min-w-0 items-center gap-3 rounded-xl border border-primary/20 bg-primary/5 p-3 transition hover:border-primary/40 hover:bg-primary/10 sm:p-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary text-primary-content transition group-hover:opacity-90">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-base-content">Barang Masuk</p>
                                <p class="mt-1 text-xs text-base-content/60">Catat penerimaan barang</p>
                            </div>
                        </a>

                        {{-- BARANG KELUAR --}}
                        <a href="{{ route('barang-keluar.create') }}"
                           class="group flex min-w-0 items-center gap-3 rounded-xl border border-warning/20 bg-warning/5 p-3 transition hover:border-warning/40 hover:bg-warning/10 sm:p-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-warning text-warning-content transition group-hover:opacity-90">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-base-content">Barang Keluar</p>
                                <p class="mt-1 text-xs text-base-content/60">Catat pengeluaran barang</p>
                            </div>
                        </a>

                        {{-- DATA BARANG --}}
                        <a href="{{ route('barang.index') }}"
                           class="group flex min-w-0 items-center gap-3 rounded-xl border border-base-300 bg-base-100 p-3 transition hover:border-primary/40 hover:bg-base-200 sm:p-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-base-200 text-base-content/70 transition group-hover:bg-primary/10 group-hover:text-primary">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-base-content">Data Barang</p>
                                <p class="mt-1 text-xs text-base-content/60">Lihat dan kelola barang</p>
                            </div>
                        </a>

                        {{-- DATA SUPPLIER --}}
                        <a href="{{ route('supplier.index') }}"
                           class="group flex min-w-0 items-center gap-3 rounded-xl border border-base-300 bg-base-100 p-3 transition hover:border-primary/40 hover:bg-base-200 sm:p-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-base-200 text-base-content/70 transition group-hover:bg-primary/10 group-hover:text-primary">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.8-1M17 20H7m10 0v-2c0-.7-.2-1.4-.5-2M7 20H2v-2a3 3 0 015.8-1M7 20v-2c0-.7.2-1.4.5-2m0 0a5 5 0 019 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-base-content">Data Supplier</p>
                                <p class="mt-1 text-xs text-base-content/60">Informasi supplier</p>
                            </div>
                        </a>

                    </div>

                @elseif (Auth::user()->role === 'Pemilik')
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                        {{-- LAPORAN --}}
                        <a href="{{ route('laporan.index') }}"
                           class="group flex min-w-0 items-center gap-3 rounded-xl border border-primary/20 bg-primary/5 p-3 transition hover:border-primary/40 hover:bg-primary/10 sm:p-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary text-primary-content">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v10a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-base-content">Laporan & Rekomendasi</p>
                                <p class="mt-1 text-xs text-base-content/60">Pantau laporan persediaan</p>
                            </div>
                        </a>

                        {{-- KELOLA PENGGUNA --}}
                        <a href="{{ route('pengguna.index') }}"
                           class="group flex min-w-0 items-center gap-3 rounded-xl border border-base-300 bg-base-100 p-3 transition hover:border-primary/40 hover:bg-base-200 sm:p-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-base-200 text-base-content/70 group-hover:bg-primary/10 group-hover:text-primary">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-8 0v2m4-10a4 4 0 100-8 4 4 0 000 8zm7 10v-2a4 4 0 00-3-3.87M17 3.13a4 4 0 010 7.75"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-base-content">Kelola Akun Pengguna</p>
                                <p class="mt-1 text-xs text-base-content/60">Atur akun dan hak akses</p>
                            </div>
                        </a>

                    </div>
                @endif
            </section>

            {{-- INFORMASI STOK --}}
            <section class="overflow-hidden rounded-2xl border border-base-300 bg-base-100 shadow-sm">

                <div class="space-y-4 border-b border-base-300 p-4 sm:p-6">
                    <div>
                        <h2 class="text-lg font-bold text-base-content">
                            Informasi Stok Barang
                        </h2>
                        <p class="mt-1 text-xs text-base-content/60 sm:text-sm">
                            Cari dan periksa ketersediaan barang di gudang.
                        </p>
                    </div>

                    <form action="{{ route('dashboard') }}" method="GET"
                          class="flex flex-col gap-2 sm:flex-row">

                        <div class="relative min-w-0 flex-1">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-base-content/40"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.3-4.3m1.8-5.2a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari kode, nama, merek barang..."
                                class="input input-bordered h-11 w-full border-base-300 bg-base-100 pl-10 text-sm text-base-content placeholder:text-base-content/40 focus:border-primary focus:outline-none"
                            />
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                class="btn btn-primary h-11 min-h-11 flex-1 sm:flex-none">
                                Cari Barang
                            </button>

                            @if(request('search'))
                                <a href="{{ route('dashboard') }}"
                                   class="btn btn-outline btn-ghost h-11 min-h-11 border-base-300 text-base-content/70 hover:bg-base-200">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                {{-- TABEL DESKTOP --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="table w-full">

                        <thead class="bg-base-200 text-xs uppercase tracking-wider text-base-content/60">
                            <tr>
                                <th class="px-6 py-4">Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Merek</th>
                                <th>Kategori</th>
                                <th class="text-right">Sisa Stok</th>
                                <th class="text-center">Status Persediaan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarBarang as $item)
                                <tr class="transition hover:bg-base-200/70">

                                    <td class="px-6 font-mono text-sm font-semibold text-primary">
                                        {{ $item->id_barang }}
                                    </td>

                                    <td class="font-medium text-base-content">
                                        {{ $item->nama_barang }}
                                    </td>

                                    <td class="text-base-content/70">
                                        {{ $item->merek }}
                                    </td>

                                    <td class="text-base-content/70">
                                        {{ $item->kategori }}
                                    </td>

                                    <td class="text-right font-semibold text-base-content">
                                        {{ number_format($item->stok) }}
                                    </td>

                                    <td class="text-center">
                                        @if ($item->stok <= 0)
                                            <span class="badge badge-error badge-soft gap-1">
                                                Stok Habis
                                            </span>
                                        @elseif ($item->stok <= 5)
                                            <span class="badge badge-warning badge-soft gap-1">
                                                Stok Menipis
                                            </span>
                                        @else
                                            <span class="badge badge-success badge-soft gap-1">
                                                Tersedia
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <p class="font-medium text-base-content/80">
                                            Data barang tidak ditemukan.
                                        </p>
                                        <p class="mt-1 text-sm text-base-content/50">
                                            Coba gunakan kata kunci pencarian yang berbeda.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- KARTU MOBILE --}}
                <div class="space-y-3 p-3 md:hidden">
                    @forelse ($daftarBarang as $item)
                        <div class="rounded-xl border border-base-300 bg-base-100 p-4 transition hover:border-primary/30">

                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="font-mono text-xs font-semibold text-primary">
                                        {{ $item->id_barang }}
                                    </p>

                                    <h3 class="mt-1 break-words text-sm font-bold text-base-content">
                                        {{ $item->nama_barang }}
                                    </h3>
                                </div>

                                @if ($item->stok <= 0)
                                    <span class="badge badge-error badge-soft shrink-0 text-[10px]">
                                        Habis
                                    </span>
                                @elseif ($item->stok <= 5)
                                    <span class="badge badge-warning badge-soft shrink-0 text-[10px]">
                                        Menipis
                                    </span>
                                @else
                                    <span class="badge badge-success badge-soft shrink-0 text-[10px]">
                                        Tersedia
                                    </span>
                                @endif
                            </div>

                            <div class="mt-3 grid grid-cols-2 gap-3 border-t border-base-300 pt-3">
                                <div>
                                    <p class="text-[10px] uppercase tracking-wider text-base-content/50">
                                        Merek
                                    </p>
                                    <p class="mt-1 truncate text-xs font-medium text-base-content/80">
                                        {{ $item->merek ?: '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[10px] uppercase tracking-wider text-base-content/50">
                                        Kategori
                                    </p>
                                    <p class="mt-1 truncate text-xs font-medium text-base-content/80">
                                        {{ $item->kategori ?: '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center justify-between rounded-lg bg-base-200 px-3 py-2.5">
                                <span class="text-xs font-medium text-base-content/60">
                                    Sisa Stok
                                </span>
                                <span class="text-sm font-bold text-base-content">
                                    {{ number_format($item->stok) }} unit
                                </span>
                            </div>

                        </div>
                    @empty
                        <div class="px-3 py-10 text-center">

                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-base-200 text-base-content/40">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 9l6 6m0-6l-6 6m12-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>

                            <p class="mt-3 text-sm font-semibold text-base-content/80">
                                Data barang tidak ditemukan.
                            </p>

                            <p class="mt-1 text-xs text-base-content/50">
                                Coba gunakan kata kunci pencarian yang berbeda.
                            </p>

                        </div>
                    @endforelse
                </div>

                {{-- FOOTER INFORMASI --}}
                <div class="border-t border-base-300 bg-base-200 px-4 py-3 sm:px-6">
                    <p class="text-[11px] leading-relaxed text-base-content/60 sm:text-xs">
                        Menampilkan maksimal 15 barang berdasarkan stok terendah.
                    </p>
                </div>

            </section>

        </div>
    </div>
</x-layout>