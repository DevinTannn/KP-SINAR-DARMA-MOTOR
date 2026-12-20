<x-layout>
    <div class="max-w-5xl mx-auto p-4 sm:p-6 space-y-6">

        <!-- Header -->
        <div class="bg-base-100 rounded-2xl border border-base-300 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7h-9m0 0 3-3m-3 3 3 3M4 17h9m0 0-3-3m3 3-3 3" />
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold">
                            Detail Barang Keluar
                        </h1>

                        <p class="text-sm text-base-content/60 mt-1">
                            Informasi lengkap transaksi pengeluaran barang.
                        </p>
                    </div>
                </div>

                <a href="{{ route('barang-keluar.index') }}"
                    class="btn btn-outline btn-sm sm:btn-md self-start sm:self-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 19l-7-7m0 0 7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>

            </div>

            <div class="h-1 bg-primary"></div>
        </div>

        <!-- Informasi Transaksi -->
        <div class="bg-base-100 rounded-2xl border border-base-300 shadow-sm p-5 sm:p-6 space-y-5">

            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-base">Informasi Transaksi</h2>
                    <p class="text-sm text-base-content/60 mt-1">
                        Data umum pengeluaran barang.
                    </p>
                </div>

                <span class="badge badge-error badge-outline">
                    Barang Keluar
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <!-- Kode Transaksi -->
                <div>
                    <p class="text-xs text-base-content/50 mb-1">
                        Kode Transaksi
                    </p>
                    <p class="font-mono font-bold text-lg">
                        {{ $barangKeluar->id_barang_keluar }}
                    </p>
                </div>

                <!-- Tanggal -->
                <div>
                    <p class="text-xs text-base-content/50 mb-1">
                        Tanggal Keluar
                    </p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($barangKeluar->tanggal)->format('d F Y') }}
                    </p>
                </div>

                <!-- Petugas -->
                <div>
                    <p class="text-xs text-base-content/50 mb-1">
                        Petugas
                    </p>
                    <p class="font-semibold">
                        {{ $barangKeluar->pengguna->nama_lengkap ?? $barangKeluar->id_pengguna ?? '-' }}
                    </p>
                </div>

            </div>

            <div class="border-t border-base-300"></div>

            <!-- Keterangan -->
            <div>
                <p class="text-xs text-base-content/50 mb-1">
                    Keterangan
                </p>
                <p class="text-sm">
                    {{ $barangKeluar->keterangan ?: '-' }}
                </p>
            </div>

        </div>

        <!-- Ringkasan -->
        @php
            $totalJenisBarang = $barangKeluar->details->count();
            $totalJumlahBarang = $barangKeluar->details->sum('jumlah');
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div class="bg-base-100 border border-base-300 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7H4m16 0-3-3m3 3-3 3M4 17h16m-16 0 3-3m-3 3 3 3" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm text-base-content/60">
                            Jenis Barang
                        </p>
                        <p class="text-2xl font-bold">
                            {{ number_format($totalJenisBarang) }}
                            <span class="text-sm font-normal text-base-content/50">jenis</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-base-100 border border-base-300 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-error/10 text-error flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 5v14m-7-7h14" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm text-base-content/60">
                            Total Barang Keluar
                        </p>
                        <p class="text-2xl font-bold text-error">
                            {{ number_format($totalJumlahBarang) }}
                            <span class="text-sm font-normal text-base-content/50">unit</span>
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Daftar Detail Barang -->
        <div class="bg-base-100 rounded-2xl border border-base-300 shadow-sm p-5 sm:p-6 space-y-4">

            <div>
                <h2 class="font-bold text-base">Daftar Barang Keluar</h2>
                <p class="text-sm text-base-content/60 mt-1">
                    Rincian seluruh barang yang tercatat dalam transaksi ini.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Merek</th>
                            <th class="text-right">Jumlah Keluar</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($barangKeluar->details as $detail)
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="font-mono text-sm">
                                    {{ $detail->id_barang }}
                                </td>

                                <td class="font-medium">
                                    {{ $detail->barang->nama_barang ?? '-' }}
                                </td>

                                <td>
                                    {{ $detail->barang->merek ?? '-' }}
                                </td>

                                <td class="text-right">
                                    <span class="font-bold text-error">
                                        -{{ number_format($detail->jumlah) }}
                                    </span>
                                    <span class="text-xs text-base-content/50">
                                        unit
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-base-content/50">
                                    Belum ada detail barang pada transaksi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if ($barangKeluar->details->isNotEmpty())
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-right">
                                    Total Barang Keluar
                                </th>
                                <th class="text-right text-error font-bold">
                                    -{{ number_format($totalJumlahBarang) }} unit
                                </th>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3">

            <a href="{{ route('barang-keluar.index') }}" class="btn btn-ghost">
                Kembali ke Daftar
            </a>

            <a href="{{ route('barang-keluar.edit', $barangKeluar->id_barang_keluar) }}"
                class="btn btn-primary gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.862 4.487l1.687-1.688a2.121 2.121 0 113 3l-1.688 1.687M16.862 4.487L7.5 13.85V17h3.15l9.212-9.212M16.862 4.487L19.5 7.15" />
                </svg>
                Edit Transaksi
            </a>

        </div>

    </div>
</x-layout>