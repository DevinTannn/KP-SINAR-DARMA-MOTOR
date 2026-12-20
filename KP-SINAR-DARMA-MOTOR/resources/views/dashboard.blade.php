<x-layout>
    <div class="min-h-screen bg-base-200/50">
        <div class="mx-auto w-full max-w-7xl space-y-6 p-3 sm:p-5 lg:p-8">

            {{-- HEADER SAMBUTAN --}}
            <section class="flex flex-col gap-4 rounded-2xl border border-base-300 bg-base-100 p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-primary">
                        Sinar Darma Motor KM 5
                    </p>

                    <h1 class="mt-1 text-2xl font-bold text-base-content">
                        Dashboard
                    </h1>

                    <p class="mt-1 text-sm text-base-content/60">
                        Selamat datang,
                        <span class="font-semibold text-base-content">
                            {{ Auth::user()->nama_lengkap ?? Auth::user()->username }}
                        </span>
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <span class="badge badge-primary badge-lg">
                        {{ Auth::user()->role }}
                    </span>
                </div>
            </section>

            {{-- KARTU STATISTIK --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- TOTAL BARANG --}}
                <div class="rounded-2xl border border-base-300 bg-base-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-base-content/50">
                            Data Barang
                        </span>
                    </div>

                    <p class="mt-4 text-sm text-base-content/60">
                        Total Jenis Barang
                    </p>
                    <h2 class="mt-1 text-3xl font-bold text-primary">
                        {{ number_format($totalBarang ?? 0) }}
                    </h2>
                    <p class="mt-1 text-xs text-base-content/50">
                        Master barang terdaftar
                    </p>
                </div>

                {{-- TOTAL STOK --}}
                <div class="rounded-2xl border border-base-300 bg-base-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-info/10 text-info">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M4 7h16M4 12h16M4 17h16"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-base-content/50">
                            Persediaan
                        </span>
                    </div>

                    <p class="mt-4 text-sm text-base-content/60">
                        Total Stok Tersedia
                    </p>
                    <h2 class="mt-1 text-3xl font-bold text-info">
                        {{ number_format($totalStok ?? 0) }}
                    </h2>
                    <p class="mt-1 text-xs text-base-content/50">
                        Akumulasi unit di gudang
                    </p>
                </div>

                {{-- BARANG MASUK --}}
                <div class="rounded-2xl border border-base-300 bg-base-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-success/10 text-success">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 19V5m-7 7l7-7 7 7"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-base-content/50">
                            Hari Ini
                        </span>
                    </div>

                    <p class="mt-4 text-sm text-base-content/60">
                        Barang Masuk Hari Ini
                    </p>
                    <h2 class="mt-1 text-3xl font-bold text-success">
                        +{{ number_format($barangMasukHariIni ?? 0) }}
                    </h2>
                    <p class="mt-1 text-xs text-base-content/50">
                        Penerimaan unit hari ini
                    </p>
                </div>

                {{-- BARANG KELUAR --}}
                <div class="rounded-2xl border border-base-300 bg-base-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-error/10 text-error">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 5v14m-7-7l7 7 7-7"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-base-content/50">
                            Hari Ini
                        </span>
                    </div>

                    <p class="mt-4 text-sm text-base-content/60">
                        Barang Keluar Hari Ini
                    </p>
                    <h2 class="mt-1 text-3xl font-bold text-error">
                        -{{ number_format($barangKeluarHariIni ?? 0) }}
                    </h2>
                    <p class="mt-1 text-xs text-base-content/50">
                        Pengeluaran unit hari ini
                    </p>
                </div>
            </section>

            {{-- AKSES CEPAT --}}
            <section class="rounded-2xl border border-base-300 bg-base-100 p-5 shadow-sm sm:p-6">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-base-content">
                        Akses Cepat
                    </h2>
                    <p class="mt-1 text-xs text-base-content/60">
                        Akses fitur berdasarkan hak pengguna.
                    </p>
                </div>

                @if ((Auth::user()->role ?? '') === 'Gudang')
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        <a href="{{ route('barang.create') }}"
                           class="btn btn-primary justify-start">
                            + Tambah Barang
                        </a>

                        <a href="{{ route('supplier.create') }}"
                           class="btn btn-secondary justify-start">
                            + Tambah Supplier
                        </a>

                        <a href="{{ route('barang-masuk.create') }}"
                           class="btn btn-success justify-start">
                            + Catat Barang Masuk
                        </a>

                        <a href="{{ route('barang-keluar.create') }}"
                           class="btn btn-warning justify-start">
                            + Catat Barang Keluar
                        </a>
                    </div>

                @elseif ((Auth::user()->role ?? '') === 'Pemilik')
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        <a href="{{ route('laporan.index') }}"
                           class="btn btn-primary justify-start">
                            Lihat Laporan &amp; Rekomendasi
                        </a>

                        <a href="{{ route('laporan.cetak') }}"
                           target="_blank"
                           class="btn btn-outline justify-start">
                            Cetak Laporan
                        </a>

                        <a href="{{ route('pengguna.index') }}"
                           class="btn btn-secondary justify-start">
                            Kelola Akun Pengguna
                        </a>
                    </div>
                @endif
            </section>

            {{-- STOK MENIPIS DAN TRANSAKSI TERAKHIR --}}
            <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">

                {{-- PERINGATAN STOK --}}
                <div class="overflow-hidden rounded-2xl border border-base-300 bg-base-100 shadow-sm">

                    <div class="flex items-center justify-between gap-3 border-b border-base-300 p-5">
                        <div>
                            <h2 class="font-bold text-base-content">
                                Peringatan Stok Barang
                            </h2>
                            <p class="mt-1 text-xs text-base-content/60">
                                Daftar barang dengan stok menipis atau habis.
                            </p>
                        </div>

                        @if ((Auth::user()->role ?? '') === 'Gudang')
                            <a href="{{ route('barang.index') }}"
                               class="btn btn-xs btn-ghost shrink-0">
                                Semua Barang
                            </a>
                        @endif
                    </div>

                    {{-- TABEL DESKTOP --}}
                    <div class="hidden overflow-x-auto sm:block">
                        <table class="table table-sm w-full">
                            <thead class="bg-base-200/70 text-xs uppercase text-base-content/60">
                                <tr>
                                    <th class="px-5">Kode</th>
                                    <th>Nama Barang</th>
                                    <th class="text-right">Stok</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse (($stokMenipis ?? collect()) as $item)
                                    <tr class="hover:bg-base-200/50">
                                        <td class="px-5 font-mono text-xs">
                                            {{ $item->id_barang }}
                                        </td>

                                        <td class="font-medium">
                                            {{ $item->nama_barang }}
                                        </td>

                                        <td class="text-right font-mono font-bold">
                                            {{ number_format($item->stok) }}
                                        </td>

                                        <td class="text-center">
                                            @if ($item->stok <= 0)
                                                <span class="badge badge-error badge-sm">
                                                    Habis
                                                </span>
                                            @else
                                                <span class="badge badge-warning badge-sm">
                                                    Menipis
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-base-content/60">
                                            Tidak ada barang dengan stok menipis atau habis.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- KARTU MOBILE --}}
                    <div class="space-y-3 p-3 sm:hidden">
                        @forelse (($stokMenipis ?? collect()) as $item)
                            <div class="rounded-xl border border-base-300 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-mono text-xs text-primary">
                                            {{ $item->id_barang }}
                                        </p>
                                        <h3 class="mt-1 break-words font-semibold">
                                            {{ $item->nama_barang }}
                                        </h3>
                                    </div>

                                    @if ($item->stok <= 0)
                                        <span class="badge badge-error badge-sm shrink-0">
                                            Habis
                                        </span>
                                    @else
                                        <span class="badge badge-warning badge-sm shrink-0">
                                            Menipis
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-3 flex items-center justify-between border-t border-base-300 pt-3">
                                    <span class="text-xs text-base-content/60">
                                        Sisa Stok
                                    </span>
                                    <span class="font-mono font-bold">
                                        {{ number_format($item->stok) }} unit
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-sm text-base-content/60">
                                Tidak ada barang dengan stok menipis atau habis.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- TRANSAKSI MASUK TERAKHIR --}}
                <div class="overflow-hidden rounded-2xl border border-base-300 bg-base-100 shadow-sm">

                    <div class="border-b border-base-300 p-5">
                        <h2 class="font-bold text-base-content">
                            Transaksi Masuk Terakhir
                        </h2>
                        <p class="mt-1 text-xs text-base-content/60">
                            Riwayat penerimaan barang terbaru.
                        </p>
                    </div>

                    {{-- TABEL DESKTOP --}}
                    <div class="hidden overflow-x-auto sm:block">
                        <table class="table table-sm w-full">
                            <thead class="bg-base-200/70 text-xs uppercase text-base-content/60">
                                <tr>
                                    <th class="px-5">Kode</th>
                                    <th>Barang</th>
                                    <th>Supplier</th>
                                    <th class="text-right">Jumlah</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse (($recentMasuk ?? collect()) as $masuk)
                                    <tr class="hover:bg-base-200/50">
                                        <td class="px-5 font-mono text-xs">
                                            {{ $masuk->id_barang_masuk }}
                                        </td>

                                        <td class="font-medium">
                                            {{ $masuk->barang->nama_barang ?? $masuk->id_barang }}
                                        </td>

                                        <td>
                                            {{ $masuk->supplier->nama_supplier ?? $masuk->id_supplier }}
                                        </td>

                                        <td class="text-right font-mono font-bold text-success">
                                            +{{ number_format($masuk->jumlah) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-base-content/60">
                                            Belum ada transaksi barang masuk terbaru.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- KARTU MOBILE --}}
                    <div class="space-y-3 p-3 sm:hidden">
                        @forelse (($recentMasuk ?? collect()) as $masuk)
                            <div class="rounded-xl border border-base-300 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-mono text-xs text-primary">
                                            {{ $masuk->id_barang_masuk }}
                                        </p>
                                        <h3 class="mt-1 break-words font-semibold">
                                            {{ $masuk->barang->nama_barang ?? $masuk->id_barang }}
                                        </h3>
                                    </div>

                                    <span class="shrink-0 font-mono font-bold text-success">
                                        +{{ number_format($masuk->jumlah) }}
                                    </span>
                                </div>

                                <div class="mt-3 border-t border-base-300 pt-3">
                                    <p class="text-xs text-base-content/60">
                                        Supplier
                                    </p>
                                    <p class="mt-1 text-sm font-medium">
                                        {{ $masuk->supplier->nama_supplier ?? $masuk->id_supplier }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-sm text-base-content/60">
                                Belum ada transaksi barang masuk terbaru.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-layout>