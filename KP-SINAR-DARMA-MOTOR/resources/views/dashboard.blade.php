<x-layout>
    <div class="p-6 space-y-6">
        <!-- Header Sambutan -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Dashboard</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Selamat datang, <span class="font-semibold text-base-content">{{ Auth::user()->nama_lengkap ?? Auth::user()->username }}</span>
                    — Sinar Darma Motor KM 5
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-primary badge-lg">{{ Auth::user()->role }}</span>
            </div>
        </div>

        <!-- Kartu Statistik Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stats shadow-sm bg-base-100">
                <div class="stat">
                    <div class="stat-title text-xs">Total Jenis Barang</div>
                    <div class="stat-value text-2xl text-primary">{{ number_format($totalBarang ?? 0) }}</div>
                    <div class="stat-desc">Master barang terdaftar</div>
                </div>
            </div>

            <div class="stats shadow-sm bg-base-100">
                <div class="stat">
                    <div class="stat-title text-xs">Total Stok Tersedia</div>
                    <div class="stat-value text-2xl">{{ number_format($totalStok ?? 0) }}</div>
                    <div class="stat-desc">Akumulasi unit di gudang</div>
                </div>
            </div>

            <div class="stats shadow-sm bg-base-100">
                <div class="stat">
                    <div class="stat-title text-xs">Barang Masuk Hari Ini</div>
                    <div class="stat-value text-2xl text-success">+{{ number_format($barangMasukHariIni ?? 0) }}</div>
                    <div class="stat-desc">Penerimaan unit hari ini</div>
                </div>
            </div>

            <div class="stats shadow-sm bg-base-100">
                <div class="stat">
                    <div class="stat-title text-xs">Barang Keluar Hari Ini</div>
                    <div class="stat-value text-2xl text-error">-{{ number_format($barangKeluarHariIni ?? 0) }}</div>
                    <div class="stat-desc">Pengeluaran unit hari ini</div>
                </div>
            </div>
        </div>

        <!-- Akses Cepat Berdasarkan Role -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
            <h2 class="text-lg font-bold">Akses Cepat</h2>

            @if ((Auth::user()->role ?? '') === 'Gudang')
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">+ Tambah Barang</a>
                    <a href="{{ route('supplier.create') }}" class="btn btn-secondary btn-sm">+ Tambah Supplier</a>
                    <a href="{{ route('barang-masuk.create') }}" class="btn btn-success btn-sm">+ Catat Barang Masuk</a>
                    <a href="{{ route('barang-keluar.create') }}" class="btn btn-warning btn-sm">+ Catat Barang Keluar</a>
                </div>
            @elseif ((Auth::user()->role ?? '') === 'Pemilik')
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('laporan.index') }}" class="btn btn-primary btn-sm">Lihat Laporan &amp; Rekomendasi</a>
                    <a href="{{ route('laporan.cetak') }}" target="_blank" class="btn btn-outline btn-sm">Cetak Laporan</a>
                    <a href="{{ route('pengguna.index') }}" class="btn btn-secondary btn-sm">Kelola Akun Pengguna</a>
                </div>
            @endif
        </div>

        <!-- Stok Menipis & Aktivitas Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Stok Menipis / Habis -->
            <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold">Peringatan Stok Barang</h2>
                    @if ((Auth::user()->role ?? '') === 'Gudang')
                        <a href="{{ route('barang.index') }}" class="btn btn-xs btn-ghost">Semua Barang</a>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="table table-zebra table-sm w-full">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th class="text-right">Stok</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse (($stokMenipis ?? collect()) as $item)
                                <tr>
                                    <td class="font-mono">{{ $item->id_barang }}</td>
                                    <td class="font-medium">{{ $item->nama_barang }}</td>
                                    <td class="text-right font-mono font-bold">{{ number_format($item->stok) }}</td>
                                    <td class="text-center">
                                        @if ($item->stok <= 0)
                                            <span class="badge badge-error badge-xs">Habis</span>
                                        @else
                                            <span class="badge badge-warning badge-xs">Menipis</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-base-content/60 py-6">
                                        Tidak ada barang dengan stok menipis atau habis.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Transaksi Terakhir -->
            <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
                <h2 class="text-lg font-bold">Transaksi Masuk Terakhir</h2>

                <div class="overflow-x-auto">
                    <table class="table table-zebra table-sm w-full">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Barang</th>
                                <th>Supplier</th>
                                <th class="text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse (($recentMasuk ?? collect()) as $masuk)
                                <tr>
                                    <td class="font-mono">{{ $masuk->id_barang_masuk }}</td>
                                    <td>{{ $masuk->barang->nama_barang ?? $masuk->id_barang }}</td>
                                    <td>{{ $masuk->supplier->nama_supplier ?? $masuk->id_supplier }}</td>
                                    <td class="text-right font-bold text-success">+{{ number_format($masuk->jumlah) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-base-content/60 py-6">
                                        Belum ada transaksi barang masuk terbaru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layout>