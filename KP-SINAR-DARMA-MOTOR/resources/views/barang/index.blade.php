<x-layout>
    <div class="p-6 space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Data Barang</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Kelola data induk suku cadang, oli, dan posisi stok gudang
                </p>
            </div>
            <a href="{{ route('barang.create') }}" class="btn btn-primary">
                + Tambah Barang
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
            <form action="{{ route('barang.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode, nama barang, atau merek..."
                    class="input input-bordered flex-1"
                />
                <select name="kategori" class="select select-bordered md:w-52">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat }}" @selected(request('kategori') === $kat)>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-secondary">Filter</button>
                    @if (request('search') || request('kategori'))
                        <a href="{{ route('barang.index') }}" class="btn btn-ghost">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Data Barang -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Merek</th>
                            <th>Kategori</th>
                            <th class="text-right">Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangs as $item)
                            <tr>
                                <td class="font-mono font-semibold">{{ $item->id_barang }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->merek }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td class="text-right font-bold">{{ number_format($item->stok) }}</td>
                                <td class="text-center">
                                    @if ($item->stok <= 0)
                                        <span class="badge badge-error badge-sm">Habis</span>
                                    @elseif ($item->stok <= 5)
                                        <span class="badge badge-warning badge-sm">Menipis</span>
                                    @else
                                        <span class="badge badge-success badge-sm">Aman</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('barang.edit', $item->id_barang) }}" class="btn btn-xs btn-outline btn-info">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('barang.destroy', $item->id_barang) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus barang {{ $item->nama_barang }}?');"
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
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $barangs->links() }}
            </div>
        </div>
    </div>
</x-layout>