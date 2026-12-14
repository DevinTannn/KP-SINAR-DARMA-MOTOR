<x-layout>
    <div class="p-6 space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Barang Masuk</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Pencatatan penerimaan barang dari supplier dan penambahan stok otomatis
                </p>
            </div>

            <a href="{{ route('barang-masuk.create') }}" class="btn btn-primary">
                + Catat Barang Masuk
            </a>
        </div>

        <!-- Notifikasi -->
        @if (session('success'))
            <div role="alert" class="alert alert-success text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="alert alert-error text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- Filter dan Pencarian -->
        <div class="bg-base-100 p-4 rounded-box shadow-sm">
            <form action="{{ route('barang-masuk.index') }}" method="GET"
                  class="flex flex-col md:flex-row gap-3">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode transaksi, barang, merek, atau supplier..."
                    class="input input-bordered flex-1"
                />

                <input
                    type="date"
                    name="tanggal"
                    value="{{ request('tanggal') }}"
                    class="input input-bordered md:w-48"
                />

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-secondary">
                        Filter
                    </button>

                    @if (request('search') || request('tanggal'))
                        <a href="{{ route('barang-masuk.index') }}" class="btn btn-ghost">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Barang Masuk -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Supplier</th>
                            <th class="text-right">Jumlah</th>
                            <th class="text-right">Harga Satuan</th>
                            <th class="text-right">Total</th>
                            <th>Petugas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($barangMasuks as $item)

                            @php
                                $total = $item->jumlah * $item->harga_satuan;
                            @endphp

                            <tr>
                                <td class="font-mono font-semibold">
                                    {{ $item->id_barang_masuk }}
                                </td>

                                <td class="text-sm">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </td>

                                <td>
                                    <div class="font-medium">
                                        {{ $item->barang->nama_barang ?? $item->id_barang }}
                                    </div>

                                    <div class="text-xs text-base-content/60">
                                        {{ $item->barang->merek ?? '' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $item->supplier->nama_supplier ?? $item->id_supplier }}
                                </td>

                                <td class="text-right font-bold text-success">
                                    +{{ number_format($item->jumlah, 0, ',', '.') }}
                                </td>

                                <td class="text-right font-mono">
                                    Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td class="text-right font-mono font-semibold">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </td>

                                <td class="text-sm">
                                    {{ $item->pengguna->nama_lengkap ?? $item->id_pengguna }}
                                </td>

                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-2">

                                        <a
                                            href="{{ route('barang-masuk.edit', $item->id_barang_masuk) }}"
                                            class="btn btn-xs btn-outline btn-info">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('barang-masuk.destroy', $item->id_barang_masuk) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus transaksi {{ $item->id_barang_masuk }}? Stok barang akan disesuaikan.');">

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
                                <td colspan="9" class="text-center text-base-content/60 py-8">
                                    Belum ada data barang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div>
                {{ $barangMasuks->links() }}
            </div>

        </div>
    </div>
</x-layout>