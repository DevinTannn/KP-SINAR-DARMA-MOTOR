<x-layout>
    <div class="p-4 sm:p-6 space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-base-100 p-5 sm:p-6 rounded-2xl border-2 border-base-300 shadow-sm">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <a href="{{ route('barang-masuk.index') }}"
                        class="text-sm text-base-content/60 hover:text-primary transition-colors">
                        Barang Masuk
                    </a>
                    <span class="text-base-content/40">/</span>
                    <span class="text-sm font-medium">Detail Transaksi</span>
                </div>

                <h1 class="text-2xl font-bold">Detail Barang Masuk</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Informasi lengkap penerimaan barang dari supplier.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('barang-masuk.edit', $barangMasuk->id_barang_masuk) }}"
                    class="btn btn-primary btn-sm">
                    Edit Transaksi
                </a>

                <a href="{{ route('barang-masuk.index') }}"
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
                        Ringkasan data penerimaan barang.
                    </p>
                </div>

                <span class="badge badge-primary badge-outline py-3 px-3">
                    Barang Masuk
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <!-- Kode Transaksi -->
                <div class="bg-base-200/50 rounded-xl p-4">
                    <p class="text-sm text-base-content/60 mb-2">
                        Kode Transaksi
                    </p>
                    <p class="font-mono font-bold text-primary text-lg break-all">
                        {{ $barangMasuk->id_barang_masuk }}
                    </p>
                </div>

                <!-- Tanggal -->
                <div class="bg-base-200/50 rounded-xl p-4">
                    <p class="text-sm text-base-content/60 mb-2">
                        Tanggal Transaksi
                    </p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($barangMasuk->tanggal)->format('d F Y') }}
                    </p>
                </div>

                <!-- Supplier -->
                <div class="bg-base-200/50 rounded-xl p-4">
                    <p class="text-sm text-base-content/60 mb-2">
                        Supplier
                    </p>
                    <p class="font-semibold">
                        {{ $barangMasuk->supplier->nama_supplier ?? $barangMasuk->id_supplier }}
                    </p>
                </div>

                <!-- Petugas -->
                <div class="bg-base-200/50 rounded-xl p-4">
                    <p class="text-sm text-base-content/60 mb-2">
                        Petugas
                    </p>
                    <p class="font-semibold">
                        {{ $barangMasuk->pengguna->nama_lengkap ?? $barangMasuk->id_pengguna ?? '-' }}
                    </p>
                </div>

            </div>
        </div>

        <!-- Daftar Barang -->
        <div class="bg-base-100 p-5 sm:p-6 rounded-2xl border-2 border-base-300 shadow-sm space-y-5">

            <div>
                <h2 class="font-bold text-lg">Daftar Barang Masuk</h2>
                <p class="text-sm text-base-content/60 mt-1">
                    Seluruh barang yang tercatat dalam transaksi ini.
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-base-300">
                <table class="table table-zebra w-full">
                    <thead class="bg-base-200 text-base-content">
                        <tr>
                            <th class="whitespace-nowrap">No.</th>
                            <th>Nama Barang</th>
                            <th>Merek</th>
                            <th class="text-right whitespace-nowrap">Jumlah</th>
                            <th class="text-right whitespace-nowrap">Harga Satuan</th>
                            <th class="text-right whitespace-nowrap">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($barangMasuk->details as $index => $detail)

                            @php
                                $subtotal = $detail->jumlah * $detail->harga_satuan;
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <p class="font-semibold">
                                        {{ $detail->barang->nama_barang ?? $detail->id_barang }}
                                    </p>
                                    <p class="text-xs text-base-content/50 mt-1">
                                        {{ $detail->id_barang }}
                                    </p>
                                </td>

                                <td>
                                    {{ $detail->barang->merek ?? '-' }}
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="font-semibold text-primary">
                                        +{{ number_format($detail->jumlah, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs text-base-content/50">
                                        unit
                                    </span>
                                </td>

                                <td class="text-right font-mono whitespace-nowrap">
                                    Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td class="text-right font-mono font-semibold whitespace-nowrap">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-base-content/60">
                                    Belum ada detail barang pada transaksi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Ringkasan -->
            @php
                $totalUnit = $barangMasuk->details->sum('jumlah');

                $totalPembelian = $barangMasuk->details->sum(function ($detail) {
                    return $detail->jumlah * $detail->harga_satuan;
                });
            @endphp

            <div class="flex justify-end pt-4 border-t border-base-300">
                <div class="w-full sm:w-96 bg-base-200/50 rounded-xl p-4 space-y-3">

                    <div class="flex justify-between items-center gap-3">
                        <span class="text-sm text-base-content/60">
                            Total Jenis Barang
                        </span>
                        <span class="font-semibold">
                            {{ $barangMasuk->details->count() }} jenis
                        </span>
                    </div>

                    <div class="flex justify-between items-center gap-3">
                        <span class="text-sm text-base-content/60">
                            Total Unit
                        </span>
                        <span class="font-semibold text-primary">
                            +{{ number_format($totalUnit, 0, ',', '.') }} unit
                        </span>
                    </div>

                    <div class="divider my-1"></div>

                    <div class="flex justify-between items-center gap-3">
                        <span class="font-semibold">
                            Total Pembelian
                        </span>
                        <span class="text-xl font-bold text-primary whitespace-nowrap">
                            Rp {{ number_format($totalPembelian, 0, ',', '.') }}
                        </span>
                    </div>

                </div>
            </div>

        </div>

        <!-- Informasi Tambahan -->
        <div class="bg-primary/5 p-5 rounded-2xl border border-primary/20 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="text-primary mt-0.5 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z" />
                    </svg>
                </div>

                <div>
                    <p class="font-semibold text-sm">Informasi</p>
                    <p class="text-sm text-base-content/70 mt-1 leading-relaxed">
                        Transaksi ini mencatat penerimaan beberapa barang dari satu supplier.
                        Stok setiap barang akan bertambah sesuai jumlah yang tercatat pada detail transaksi.
                    </p>
                </div>
            </div>
        </div>

    </div>
</x-layout>