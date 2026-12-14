<x-layout>
    <div class="p-6 space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Laporan & Analisis Inventori</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Ringkasan transaksi, barang terlaris, rekomendasi supplier termurah, dan stok akhir Sinar Darma Motor KM 5
                </p>
            </div>
            <a
                href="{{ route('laporan.cetak', ['dari' => $dari, 'sampai' => $sampai, 'jenis' => 'semua']) }}"
                target="_blank"
                class="btn btn-primary"
            >
                Cetak Laporan
            </a>
        </div>

        <!-- Filter Periode & Barang -->
        <div class="bg-base-100 p-4 rounded-box shadow-sm">
            <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div class="form-control">
                    <label class="label py-1"><span class="label-text text-xs font-medium">Dari Tanggal</span></label>
                    <input type="date" name="dari" value="{{ $dari }}" class="input input-bordered input-sm" />
                </div>

                <div class="form-control">
                    <label class="label py-1"><span class="label-text text-xs font-medium">Sampai Tanggal</span></label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="input input-bordered input-sm" />
                </div>

                <div class="form-control">
                    <label class="label py-1"><span class="label-text text-xs font-medium">Filter Barang</span></label>
                    <select name="id_barang" class="select select-bordered select-sm">
                        <option value="">Semua Barang</option>
                        @foreach ($semuaBarang as $barang)
                            <option value="{{ $barang->id_barang }}" @selected($idBarang === $barang->id_barang)>
                                {{ $barang->id_barang }} — {{ $barang->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-1">Terapkan</button>
                    <a href="{{ route('laporan.index') }}" class="btn btn-ghost btn-sm">Reset</a>
                </div>
            </form>
        </div>

        <!-- Kartu Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stats shadow-sm bg-base-100">
                <div class="stat">
                    <div class="stat-title text-xs">Total Barang Masuk</div>
                    <div class="stat-value text-2xl text-success">{{ number_format($ringkasan['total_masuk_unit']) }}</div>
                    <div class="stat-desc">Unit pada periode dipilih</div>
                </div>
            </div>

            <div class="stats shadow-sm bg-base-100">
                <div class="stat">
                    <div class="stat-title text-xs">Total Pembelian Masuk</div>
                    <div class="stat-value text-xl font-mono">Rp {{ number_format($ringkasan['total_masuk_nilai'], 0, ',', '.') }}</div>
                    <div class="stat-desc">Akumulasi nilai masuk</div>
                </div>
            </div>

            <div class="stats shadow-sm bg-base-100">
                <div class="stat">
                    <div class="stat-title text-xs">Total Barang Keluar</div>
                    <div class="stat-value text-2xl text-error">{{ number_format($ringkasan['total_keluar_unit']) }}</div>
                    <div class="stat-desc">Unit keluar pada periode</div>
                </div>
            </div>

            <div class="stats shadow-sm bg-base-100">
                <div class="stat">
                    <div class="stat-title text-xs">Total Stok Akhir</div>
                    <div class="stat-value text-2xl text-primary">{{ number_format($ringkasan['total_stok_akhir']) }}</div>
                    <div class="stat-desc">Posisi stok gudang terkini</div>
                </div>
            </div>
        </div>

        <!-- Barang Terlaris & Rekomendasi Supplier Termurah -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Barang Terlaris -->
            <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold">Barang Terlaris</h2>
                    <a
                        href="{{ route('laporan.cetak', ['dari' => $dari, 'sampai' => $sampai, 'jenis' => 'terlaris']) }}"
                        target="_blank"
                        class="btn btn-xs btn-outline"
                    >
                        Cetak
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table table-zebra table-sm w-full">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Barang</th>
                                <th class="text-right">Terjual/Keluar</th>
                                <th class="text-right">Frekuensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangTerlaris as $index => $item)
                                <tr>
                                    <td class="font-mono">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="font-medium">{{ $item->barang->nama_barang ?? $item->id_barang }}</div>
                                        <div class="text-xs text-base-content/60">{{ $item->barang->merek ?? '' }}</div>
                                    </td>
                                    <td class="text-right font-bold text-primary">{{ number_format($item->total_keluar) }}</td>
                                    <td class="text-right font-mono">{{ $item->jumlah_transaksi }}x</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-base-content/60 py-6">
                                        Belum ada data barang keluar pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Rekomendasi Supplier Termurah -->
            <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold">Rekomendasi Supplier Termurah</h2>
                    <a
                        href="{{ route('laporan.cetak', ['dari' => $dari, 'sampai' => $sampai, 'jenis' => 'supplier']) }}"
                        target="_blank"
                        class="btn btn-xs btn-outline"
                    >
                        Cetak
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table table-zebra table-sm w-full">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Supplier</th>
                                <th class="text-right">Harga Terendah</th>
                                <th class="text-right">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekomendasiSupplier as $rek)
                                <tr>
                                    <td>
                                        <div class="font-medium">{{ $rek->barang->nama_barang ?? $rek->id_barang }}</div>
                                        <div class="text-xs text-base-content/60 font-mono">{{ $rek->id_barang }}</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-success badge-sm font-medium">
                                            {{ $rek->supplier->nama_supplier ?? $rek->id_supplier }}
                                        </span>
                                    </td>
                                    <td class="text-right font-mono font-semibold">
                                        Rp {{ number_format($rek->harga_terendah, 0, ',', '.') }}
                                    </td>
                                    <td class="text-right font-mono text-xs text-base-content/70">
                                        Rp {{ number_format($rek->rata_rata_harga, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-base-content/60 py-6">
                                        Belum ada data harga beli pada transaksi barang masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Riwayat Barang Masuk -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold">Riwayat Barang Masuk</h2>
                <a
                    href="{{ route('laporan.cetak', ['dari' => $dari, 'sampai' => $sampai, 'jenis' => 'masuk']) }}"
                    target="_blank"
                    class="btn btn-xs btn-outline"
                >
                    Cetak Masuk
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Supplier</th>
                            <th class="text-right">Jumlah</th>
                            <th class="text-right">Harga Beli</th>
                            <th class="text-right">Total</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatMasuk as $item)
                            @php
                                $total = $item->total_harga ?? ($item->jumlah * $item->harga_beli);
                            @endphp
                            <tr>
                                <td class="font-mono">{{ $item->id_barang_masuk }}</td>
                                <td class="font-mono">{{ optional($item->tanggal)->format('d/m/Y') ?? $item->tanggal }}</td>
                                <td>{{ $item->barang->nama_barang ?? $item->id_barang }}</td>
                                <td>{{ $item->supplier->nama_supplier ?? $item->id_supplier }}</td>
                                <td class="text-right font-bold text-success">+{{ number_format($item->jumlah) }}</td>
                                <td class="text-right font-mono">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                <td class="text-right font-mono font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</td>
                                <td>{{ $item->pengguna->nama_lengkap ?? $item->id_pengguna }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-base-content/60 py-6">
                                    Tidak ada riwayat barang masuk pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Barang Keluar -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold">Riwayat Barang Keluar</h2>
                <a
                    href="{{ route('laporan.cetak', ['dari' => $dari, 'sampai' => $sampai, 'jenis' => 'keluar']) }}"
                    target="_blank"
                    class="btn btn-xs btn-outline"
                >
                    Cetak Keluar
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th class="text-right">Jumlah</th>
                            <th>Keterangan</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatKeluar as $item)
                            <tr>
                                <td class="font-mono">{{ $item->id_barang_keluar }}</td>
                                <td class="font-mono">{{ optional($item->tanggal)->format('d/m/Y') ?? $item->tanggal }}</td>
                                <td>{{ $item->barang->nama_barang ?? $item->id_barang }}</td>
                                <td class="text-right font-bold text-error">-{{ number_format($item->jumlah) }}</td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                                <td>{{ $item->pengguna->nama_lengkap ?? $item->id_pengguna }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-base-content/60 py-6">
                                    Tidak ada riwayat barang keluar pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Stok Akhir Barang -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold">Stok Akhir Barang</h2>
                <a
                    href="{{ route('laporan.cetak', ['dari' => $dari, 'sampai' => $sampai, 'jenis' => 'stok']) }}"
                    target="_blank"
                    class="btn btn-xs btn-outline"
                >
                    Cetak Stok
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Merek</th>
                            <th>Kategori</th>
                            <th class="text-right">Stok Akhir</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stokAkhir as $barang)
                            <tr>
                                <td class="font-mono">{{ $barang->id_barang }}</td>
                                <td class="font-medium">{{ $barang->nama_barang }}</td>
                                <td>{{ $barang->merek }}</td>
                                <td>{{ $barang->kategori }}</td>
                                <td class="text-right font-mono font-bold">{{ number_format($barang->stok) }}</td>
                                <td class="text-center">
                                    @if ($barang->stok <= 0)
                                        <span class="badge badge-error badge-xs">Habis</span>
                                    @elseif ($barang->stok <= 5)
                                        <span class="badge badge-warning badge-xs">Menipis</span>
                                    @else
                                        <span class="badge badge-success badge-xs">Aman</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-base-content/60 py-6">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>