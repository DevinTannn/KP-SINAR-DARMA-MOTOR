<x-layout>
    <div class="p-6 space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Barang Keluar</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Pencatatan pengeluaran barang dan pengurangan stok otomatis
                </p>
            </div>
            <a href="{{ route('barang-keluar.create') }}" class="btn btn-primary">
                + Catat Barang Keluar
            </a>
        </div>

        <!-- Notifikasi -->
        @if (session('success'))
            <div role="alert" class="alert alert-success text-sm">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="alert alert-error text-sm">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Filter & Pencarian -->
        <div class="bg-base-100 p-4 rounded-box shadow-sm">
            <form action="{{ route('barang-keluar.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode transaksi, barang, merek, atau keterangan..."
                    class="input input-bordered flex-1"
                />
                <input
                    type="date"
                    name="tanggal"
                    value="{{ request('tanggal') }}"
                    class="input input-bordered md:w-48"
                />
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-secondary">Filter</button>
                    @if (request('search') || request('tanggal'))
                        <a href="{{ route('barang-keluar.index') }}" class="btn btn-ghost">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Barang Keluar -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th class="text-right">Jumlah</th>
                            <th>Keterangan</th>
                            <th>Petugas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangKeluars as $item)
                            <tr>
                                <td class="font-mono font-semibold">{{ $item->id_barang_keluar }}</td>
                                <td class="font-mono text-sm">{{ optional($item->tanggal)->format('d/m/Y') ?? $item->tanggal }}</td>
                                <td>
                                    <div class="font-medium">{{ $item->barang->nama_barang ?? $item->id_barang }}</div>
                                    <div class="text-xs text-base-content/60">{{ $item->barang->merek ?? '' }}</div>
                                </td>
                                <td class="text-right font-bold text-error">-{{ number_format($item->jumlah) }}</td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                                <td class="text-sm">{{ $item->pengguna->nama_lengkap ?? $item->id_pengguna }}</td>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('barang-keluar.edit', $item->id_barang_keluar) }}" class="btn btn-xs btn-outline btn-info">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('barang-keluar.destroy', $item->id_barang_keluar) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus transaksi {{ $item->id_barang_keluar }}? Stok barang akan dikembalikan.');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline btn-error">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-base-content/60 py-8">
                                    Belum ada data barang keluar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $barangKeluars->links() }}
            </div>
        </div>
    </div>
</x-layout>