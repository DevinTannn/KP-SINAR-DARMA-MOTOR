<x-layout>
    <div class="p-6 space-y-6">
        <!-- Header Sapaan & Role -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">
                    Selamat Datang, {{ Auth::user()->nama_lengkap }}
                </h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Sistem Pencatatan Barang Masuk & Keluar — Sinar Darma Motor KM 5
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-primary badge-lg font-medium">
                    Role: {{ Auth::user()->role }}
                </span>
                <span class="badge badge-ghost badge-lg">
                    {{ now()->translatedFormat('d F Y') }}
                </span>
            </div>
        </div>

        <!-- Kartu Ringkasan Statistik (Stats DaisyUI) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat bg-base-100 rounded-box shadow-sm">
                <div class="stat-title">Total Jenis Barang</div>
                <div class="stat-value text-primary">{{ $totalBarang }}</div>
                <div class="stat-desc">Suku cadang & oli terdaftar</div>
            </div>

            <div class="stat bg-base-100 rounded-box shadow-sm">
                <div class="stat-title">Total Sisa Stok</div>
                <div class="stat-value text-secondary">{{ number_format($totalStok) }}</div>
                <div class="stat-desc">Unit tersedia di gudang</div>
            </div>

            <div class="stat bg-base-100 rounded-box shadow-sm">
                <div class="stat-title">Barang Masuk Bulan Ini</div>
                <div class="stat-value text-success">+{{ number_format($masukBulanIni) }}</div>
                <div class="stat-desc">Penerimaan dari supplier</div>
            </div>

            <div class="stat bg-base-100 rounded-box shadow-sm">
                <div class="stat-title">Barang Keluar Bulan Ini</div>
                <div class="stat-value text-warning">-{{ number_format($keluarBulanIni) }}</div>
                <div class="stat-desc">Penjualan & kebutuhan servis</div>
            </div>
        </div>

        <!-- Akses Cepat Berdasarkan Role (Sesuai Use Case Diagram) -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm">
            <h2 class="text-lg font-semibold mb-4">Akses Cepat</h2>

            @if (Auth::user()->role === 'Gudang')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <a href="{{ route('barang-masuk.create') }}" class="btn btn-success text-white justify-start">
                        + Catat Barang Masuk
                    </a>
                    <a href="{{ route('barang-keluar.create') }}" class="btn btn-warning justify-start">
                        - Catat Barang Keluar
                    </a>
                    <a href="{{ route('barang.index') }}" class="btn btn-outline justify-start">
                        Kelola Data Barang
                    </a>
                    <a href="{{ route('supplier.index') }}" class="btn btn-outline justify-start">
                        Kelola Data Supplier
                    </a>
                </div>
            @elseif (Auth::user()->role === 'Pemilik')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <a href="{{ route('laporan.index') }}" class="btn btn-primary justify-start">
                        Laporan & Rekomendasi Supplier
                    </a>
                    <a href="{{ route('pengguna.index') }}" class="btn btn-outline justify-start">
                        Kelola Akun Pengguna
                    </a>
                </div>
            @endif
        </div>

        <!-- Pencarian Cepat Posisi Stok Aktual di Gudang (Ruang Lingkup Fitur No. 5) -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold">Cek Cepat Stok Suku Cadang</h2>
                    <p class="text-xs text-base-content/60">Cari berdasarkan kode barang, nama suku cadang, merek, atau kategori</p>
                </div>

                <form action="{{ route('dashboard') }}" method="GET" class="join">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode / nama barang..."
                        class="input input-bordered input-sm join-item w-64"
                    />
                    <button type="submit" class="btn btn-primary btn-sm join-item">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm join-item">Reset</a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Merek</th>
                            <th>Kategori</th>
                            <th class="text-right">Sisa Stok</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarBarang as $item)
                            <tr>
                                <td class="font-mono font-semibold">{{ $item->id_barang }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->merek }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td class="text-right font-bold">{{ $item->stok }}</td>
                                <td class="text-center">
                                    @if ($item->stok <= 0)
                                        <span class="badge badge-error badge-sm">Habis</span>
                                    @elseif ($item->stok <= 5)
                                        <span class="badge badge-warning badge-sm">Menipis</span>
                                    @else
                                        <span class="badge badge-success badge-sm">Tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-base-content/60 py-6">
                                    Data barang tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>