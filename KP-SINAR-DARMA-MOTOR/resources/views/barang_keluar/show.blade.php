<x-layout>
    <div class="p-4 sm:p-6 space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-base-100 p-5 sm:p-6 rounded-2xl border-2 border-base-300 shadow-sm">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <a href="{{ route('barang-keluar.index') }}"
                        class="text-sm text-base-content/60 hover:text-primary transition-colors">
                        Barang Keluar
                    </a>
                    <span class="text-base-content/40">/</span>
                    <span class="text-sm font-medium">Detail Transaksi</span>
                </div>

                <h1 class="text-2xl font-bold">Detail Barang Keluar</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Informasi lengkap pengeluaran barang.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('barang-keluar.edit', $barangKeluar->id_barang_keluar) }}"
                    class="btn btn-primary btn-sm">
                    Edit Transaksi
                </a>

                <a href="{{ route('barang-keluar.index') }}"
                    class="btn btn-outline btn-neutral btn-sm">
                    Kembali
                </a>
            </div>
        </div>

        <!-- Informasi Transaksi -->
        <div class="bg-base-100 p-5 sm:p-6 rounded-2xl border-2 border-base-300 shadow-sm space-y-5">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-lg">Informasi Transaksi</h2>
                    <p class="text-sm text-base-content/60 mt-1">
                        Ringkasan data pengeluaran barang.
                    </p>
                </div>

                <span class="badge badge-error badge-outline py-3 px-3">
                    Barang Keluar
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                <!-- Kode Transaksi -->
                <div class="bg-base-200/50 rounded-xl p-4">
                    <p class="text-sm text-base-content/60 mb-2">
                        Kode Transaksi
                    </p>
                    <p class="font-mono font-bold text-error text-lg break-all">
                        {{ $barangKeluar->id_barang_keluar }}
                    </p>
                </div>

                <!-- Tanggal -->
                <div class="bg-base-200/50 rounded-xl p-4">
                    <p class="text-sm text-base-content/60 mb-2">
                        Tanggal Transaksi
                    </p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($barangKeluar->tanggal)->format('d F Y') }}
                    </p>
                </div>

                <!-- Petugas -->
                <div class="bg-base-200/50 rounded-xl p-4">
                    <p class="text-sm text-base-content/60 mb-2">
                        Petugas
                    </p>
                    <p class="font-semibold">
                        {{ $barangKeluar->pengguna->nama_lengkap ?? $barangKeluar->id_pengguna ?? '-' }}
                    </p>
                </div>

            </div>

            <!-- Keterangan -->
            <div class="border-t border-base-300 pt-4">
                <p class="text-sm text-base-content/60 mb-2">
                    Keterangan
                </p>
                <p class="text-sm">
                    {{ $barangKeluar->keterangan ?: '-' }}
                </p>
            </div>

        </div>

        <!-- Daftar Barang -->
        <div class="bg-base-100 p-5 sm:p-6 rounded-2xl border-2 border-base-300 shadow-sm space-y-5">

            <div>
                <h2 class="font-bold text-lg">Daftar Barang Keluar</h2>
                <p class="text-sm text-base-content/60 mt-1">
                    Seluruh barang yang tercatat dalam transaksi ini.
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-base-300">
                <table class="table table-zebra w-full">

                    <thead class="bg-base-200 text-base-content">
                        <tr>
                            <th class="whitespace-nowrap">No.</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Merek</th>
                            <th class="text-right whitespace-nowrap">Jumlah Keluar</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($barangKeluar->details as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="font-mono text-sm whitespace-nowrap">
                                    {{ $detail->id_barang }}
                                </td>

                                <td>
                                    <p class="font-semibold">
                                        {{ $detail->barang->nama_barang ?? $detail->id_barang }}
                                    </p>
                                </td>

                                <td>
                                    {{ $detail->barang->merek ?? '-' }}
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="font-semibold text-error">
                                        -{{ number_format($detail->jumlah, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs text-base-content/50">
                                        unit
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-base-content/60">
                                    Belum ada detail barang pada transaksi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Ringkasan -->
            @php
                $totalJenisBarang = $barangKeluar->details->count();
                $totalJumlahBarang = $barangKeluar->details->sum('jumlah');
            @endphp

            <div class="flex justify-end pt-4 border-t border-base-300">
                <div class="w-full sm:w-96 bg-base-200/50 rounded-xl p-4 space-y-3">

                    <div class="flex justify-between items-center gap-3">
                        <span class="text-sm text-base-content/60">
                            Total Jenis Barang
                        </span>
                        <span class="font-semibold">
                            {{ number_format($totalJenisBarang, 0, ',', '.') }} jenis
                        </span>
                    </div>

                    <div class="flex justify-between items-center gap-3">
                        <span class="text-sm text-base-content/60">
                            Total Unit
                        </span>
                        <span class="font-semibold text-error">
                            -{{ number_format($totalJumlahBarang, 0, ',', '.') }} unit
                        </span>
                    </div>

                </div>
            </div>

        </div>

        <!-- Informasi Tambahan -->
        <div class="bg-error/5 p-5 rounded-2xl border border-error/20 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="text-error mt-0.5 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z" />
                    </svg>
                </div>

                <div>
                    <p class="font-semibold text-sm">Informasi</p>
                    <p class="text-sm text-base-content/70 mt-1 leading-relaxed">
                        Transaksi ini mencatat pengeluaran beberapa barang dalam satu transaksi.
                        Stok setiap barang akan berkurang sesuai jumlah yang tercatat pada detail transaksi.
                    </p>
                </div>
            </div>
        </div>

    </div>
</x-layout>