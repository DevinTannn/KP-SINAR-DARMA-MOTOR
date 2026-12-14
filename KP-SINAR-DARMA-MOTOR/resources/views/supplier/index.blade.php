<x-layout>
    <div class="p-6 space-y-6">

        <!-- Header -->
        <div class="flex items-center justify-between bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Data Supplier</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Kelola data pemasok barang Sinar Darma Motor
                </p>
            </div>

            <a href="{{ route('supplier.create') }}" class="btn btn-primary">
                + Tambah Supplier
            </a>
        </div>

        <!-- Pesan Notifikasi -->
        @if (session('success'))
            <div role="alert" class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- Pencarian -->
        <div class="bg-base-100 p-4 rounded-box shadow-sm">
            <form action="{{ route('supplier.index') }}" method="GET"
                  class="flex flex-col sm:flex-row gap-3">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode, nama, telepon, atau alamat supplier..."
                    class="input input-bordered w-full"
                />

                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                <a href="{{ route('supplier.index') }}" class="btn btn-ghost">
                    Reset
                </a>
            </form>
        </div>

        <!-- Tabel Supplier -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Supplier</th>
                            <th>Nama Supplier</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($suppliers as $index => $supplier)
                            <tr>
                                <td>
                                    {{ $suppliers->firstItem() + $index }}
                                </td>

                                <td class="font-mono font-semibold">
                                    {{ $supplier->id_supplier }}
                                </td>

                                <td>
                                    {{ $supplier->nama_supplier }}
                                </td>

                                <td>
                                    {{ $supplier->no_telp ?? '-' }}
                                </td>

                                <td>
                                    {{ $supplier->alamat ?? '-' }}
                                </td>

                                <td>
                                    <div class="flex justify-center gap-2">
                                        <a
                                            href="{{ route('supplier.edit', $supplier->id_supplier) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('supplier.destroy', $supplier->id_supplier) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-error btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-base-content/60">
                                    Belum ada data supplier.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $suppliers->links() }}
            </div>
        </div>

    </div>
</x-layout>