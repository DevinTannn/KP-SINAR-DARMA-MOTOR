<x-layout>
    <div class="max-w-7xl mx-auto p-4 sm:p-6 space-y-5">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 21h18M5 21V7l8-4 6 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                        Data Supplier
                    </h1>
                    <p class="text-xs sm:text-sm text-base-content/60 mt-0.5">
                        Kelola data pemasok barang Sinar Darma Motor KM 5.
                    </p>
                </div>
            </div>

            <a href="{{ route('supplier.create') }}"
                class="btn btn-primary w-full sm:w-auto">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 4v16m8-8H4" />
                </svg>
                Tambah Supplier
            </a>
        </div>

        {{-- Notifikasi Berhasil --}}
        @if (session('success'))
            <div role="alert" class="alert alert-success rounded-xl text-sm">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if (session('error'))
            <div role="alert" class="alert alert-error rounded-xl text-sm">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46-1.73l-8.1 14.02z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Pencarian Supplier --}}
        <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm p-3 sm:p-5">

            <form action="{{ route('supplier.index') }}" method="GET"
                class="flex items-center gap-2">

                {{-- Input Search --}}
                <div class="relative flex-1 min-w-0">
                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 sm:w-5 sm:h-5 text-base-content/50"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-4.35-4.35" />
                        </svg>
                    </div>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari supplier..."
                        class="input input-bordered w-full pl-10 pr-10 rounded-xl text-sm focus:outline-none focus:border-primary"
                    />

                    @if (request('search'))
                        <a href="{{ route('supplier.index') }}"
                            class="absolute inset-y-0 right-3 flex items-center text-base-content/50 hover:text-base-content"
                            aria-label="Hapus pencarian">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </div>

                {{-- Tombol Cari --}}
                <button type="submit"
                    class="btn btn-primary btn-sm sm:btn-md px-3 sm:px-4 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-4.35-4.35" />
                    </svg>
                    Cari
                </button>

                {{-- Tombol Reset --}}
                @if (request('search'))
                    <a href="{{ route('supplier.index') }}"
                        class="btn btn-ghost btn-sm sm:btn-md px-3 shrink-0">
                        Reset
                    </a>
                @endif

            </form>
        </div>

        {{-- Informasi Hasil Pencarian --}}
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h2 class="font-semibold text-base sm:text-lg">
                    Daftar Supplier
                </h2>

                <p class="text-xs sm:text-sm text-base-content/60">
                    @if (request('search'))
                        Menampilkan hasil pencarian supplier.
                    @else
                        Data supplier yang terdaftar dalam sistem.
                    @endif
                </p>
            </div>

            <span class="badge badge-neutral badge-outline shrink-0">
                {{ $suppliers->total() }} Data
            </span>
        </div>

        {{-- Tampilan Mobile: Card --}}
        <div class="grid grid-cols-1 gap-4 md:hidden">

            @forelse ($suppliers as $supplier)
                <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm p-4 sm:p-5 space-y-4">

                    {{-- Informasi Utama --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="font-mono text-xs text-primary font-bold mb-1">
                                {{ $supplier->id_supplier }}
                            </div>

                            <h3 class="font-semibold text-base leading-snug break-words">
                                {{ $supplier->nama_supplier }}
                            </h3>
                        </div>
                    </div>

                    {{-- Detail Supplier --}}
                    <div class="grid grid-cols-1 gap-3 p-4 bg-base-200/50 rounded-xl border border-base-300">

                        <div>
                            <p class="text-xs text-base-content/60 mb-1">
                                Nomor Telepon
                            </p>

                            <p class="text-sm font-medium break-words">
                                {{ $supplier->nomor_telepon ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-base-content/60 mb-1">
                                Alamat
                            </p>

                            <p class="text-sm font-medium break-words">
                                {{ $supplier->alamat ?: '-' }}
                            </p>
                        </div>

                    </div>

                    {{-- Aksi Mobile --}}
                    <div class="grid grid-cols-2 gap-2 pt-1">

                        <a href="{{ route('supplier.edit', $supplier->id_supplier) }}"
                            class="btn btn-outline btn-info btn-sm w-full rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a2.12 2.12 0 013 3l-12.75 12.75a4.5 4.5 0 01-1.897 1.13L3 20.25l.571-3.902a4.5 4.5 0 011.13-1.897l12.161-9.964z" />
                            </svg>
                            Edit
                        </a>

                        <button type="button"
                            onclick="document.getElementById('modal-hapus-mobile-{{ $supplier->id_supplier }}').showModal()"
                            class="btn btn-outline btn-error btn-sm w-full rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6 7h12m-10 0V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0v12a2 2 0 01-2 2H8a2 2 0 01-2-2V7zM10 11v6m4-6v6" />
                            </svg>
                            Hapus
                        </button>

                    </div>
                </div>

                {{-- Modal Hapus Mobile --}}
                <dialog id="modal-hapus-mobile-{{ $supplier->id_supplier }}" class="modal">
                    <div class="modal-box w-11/12 max-w-[320px] rounded-2xl p-5 text-center">

                        <div class="w-12 h-12 mx-auto rounded-full bg-error/10 text-error flex items-center justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46-1.73l-8.1 14.02z" />
                            </svg>
                        </div>

                        <h3 class="font-bold text-base">
                            Hapus Supplier?
                        </h3>

                        <p class="text-sm text-base-content/60 mt-2">
                            Apakah Anda yakin ingin menghapus supplier
                            <span class="font-semibold text-base-content">
                                {{ $supplier->nama_supplier }}
                            </span>?
                        </p>

                        <p class="text-xs text-base-content/50 mt-2">
                            Data supplier yang dihapus tidak dapat dikembalikan.
                        </p>

                        <div class="grid grid-cols-2 gap-2 mt-4">
                            <form method="dialog">
                                <button type="submit"
                                    class="btn btn-outline btn-primary btn-sm w-full">
                                    Kembali
                                </button>
                            </form>

                            <form action="{{ route('supplier.destroy', $supplier->id_supplier) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-error btn-sm w-full">
                                    Hapus
                                </button>
                            </form>
                        </div>

                    </div>

                    <form method="dialog" class="modal-backdrop">
                        <button>close</button>
                    </form>
                </dialog>

            @empty
                <div class="bg-base-100 border-2 border-base-300 rounded-2xl p-8 text-center">

                    <div class="w-14 h-14 mx-auto rounded-full bg-base-200 flex items-center justify-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-7 h-7 text-base-content/40"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 21h18M5 21V7l8-4 6 4v14" />
                        </svg>
                    </div>

                    <h3 class="font-semibold">
                        Belum Ada Data Supplier
                    </h3>

                    <p class="text-sm text-base-content/60 mt-1">
                        Belum ada supplier yang sesuai dengan pencarian.
                    </p>

                    @if (request('search'))
                        <a href="{{ route('supplier.index') }}"
                            class="btn btn-primary btn-sm mt-4">
                            Tampilkan Semua Supplier
                        </a>
                    @endif

                </div>
            @endforelse

        </div>

        {{-- Tampilan Desktop: Table --}}
        <div class="hidden md:block bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full border-collapse">

                    <thead>
                        <tr class="bg-base-200/60 text-base-content/70 border-b-2 border-base-300">
                            <th class="border-r border-base-300">Kode Supplier</th>
                            <th class="border-r border-base-300">Nama Supplier</th>
                            <th class="border-r border-base-300">Nomor Telepon</th>
                            <th class="border-r border-base-300">Alamat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($suppliers as $supplier)
                            <tr class="border-b-2 border-base-300 hover:bg-base-200/50">

                                <td class="font-mono font-semibold text-primary border-r border-base-300">
                                    {{ $supplier->id_supplier }}
                                </td>

                                <td class="font-medium border-r border-base-300">
                                    {{ $supplier->nama_supplier }}
                                </td>

                                <td class="border-r border-base-300">
                                    {{ $supplier->nomor_telepon ?: '-' }}
                                </td>

                                <td class="max-w-xs border-r border-base-300">
                                    <p class="line-clamp-2 text-sm">
                                        {{ $supplier->alamat ?: '-' }}
                                    </p>
                                </td>

                                {{-- Aksi Desktop --}}
                                <td class="p-2">
                                    <div class="flex items-center justify-center gap-2 min-w-32">

                                        <a href="{{ route('supplier.edit', $supplier->id_supplier) }}"
                                            class="btn btn-outline btn-info btn-xs gap-1 rounded-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-3.5 h-3.5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m16.862 4.487 1.687-1.688a2.12 2.12 0 013 3l-12.75 12.75a4.5 4.5 0 01-1.897 1.13L3 20.25l.571-3.902a4.5 4.5 0 011.13-1.897l12.161-9.964z" />
                                            </svg>
                                            Edit
                                        </a>

                                        <button type="button"
                                            onclick="document.getElementById('modal-hapus-desktop-{{ $supplier->id_supplier }}').showModal()"
                                            class="btn btn-outline btn-error btn-xs gap-1 rounded-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-3.5 h-3.5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 7h12m-10 0V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0v12a2 2 0 01-2 2H8a2 2 0 01-2-2V7zM10 11v6m4-6v6" />
                                            </svg>
                                            Hapus
                                        </button>

                                    </div>
                                </td>

                            </tr>

                            {{-- Modal Hapus Desktop --}}
                            <dialog id="modal-hapus-desktop-{{ $supplier->id_supplier }}" class="modal">
                                <div class="modal-box w-11/12 max-w-[360px] rounded-2xl p-6 text-center">

                                    <div class="w-12 h-12 mx-auto rounded-full bg-error/10 text-error flex items-center justify-center mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-6 h-6" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46-1.73l-8.1 14.02z" />
                                        </svg>
                                    </div>

                                    <h3 class="font-bold text-lg">
                                        Hapus Supplier?
                                    </h3>

                                    <p class="text-sm text-base-content/60 mt-2">
                                        Apakah Anda yakin ingin menghapus supplier
                                        <span class="font-semibold text-base-content">
                                            {{ $supplier->nama_supplier }}
                                        </span>?
                                    </p>

                                    <p class="text-xs text-base-content/50 mt-2">
                                        Data supplier yang dihapus tidak dapat dikembalikan.
                                    </p>

                                    <div class="flex items-center justify-end gap-2 mt-5">
                                        <form method="dialog">
                                            <button type="submit"
                                                class="btn btn-outline btn-primary btn-sm px-4">
                                                Kembali
                                            </button>
                                        </form>

                                        <form action="{{ route('supplier.destroy', $supplier->id_supplier) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-error btn-sm px-4">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>

                                </div>

                                <form method="dialog" class="modal-backdrop">
                                    <button>close</button>
                                </form>
                            </dialog>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-12">
                                    <p class="font-semibold">
                                        Belum ada data supplier.
                                    </p>

                                    <p class="text-sm text-base-content/60 mt-1">
                                        Tambahkan supplier baru atau ubah pencarian.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        {{-- Pagination Manual --}}
        @if ($suppliers->hasPages())
            <div class="bg-base-100 border-2 border-base-300 rounded-xl p-3 sm:p-4">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">

                    <p class="text-xs sm:text-sm text-base-content/60 text-center sm:text-left">
                        Menampilkan
                        <span class="font-semibold text-base-content">
                            {{ $suppliers->firstItem() ?? 0 }}
                        </span>
                        sampai
                        <span class="font-semibold text-base-content">
                            {{ $suppliers->lastItem() ?? 0 }}
                        </span>
                        dari
                        <span class="font-semibold text-base-content">
                            {{ $suppliers->total() }}
                        </span>
                        supplier
                    </p>

                    <div class="flex items-center justify-center gap-1">

                        {{-- Tombol Sebelumnya --}}
                        @if ($suppliers->onFirstPage())
                            <button type="button"
                                class="btn btn-outline btn-sm btn-disabled"
                                disabled>
                                &laquo;
                            </button>
                        @else
                            <a href="{{ $suppliers->previousPageUrl() }}"
                                class="btn btn-outline btn-primary btn-sm">
                                &laquo;
                            </a>
                        @endif

                        {{-- Nomor Halaman --}}
                        @foreach ($suppliers->getUrlRange(1, $suppliers->lastPage()) as $page => $url)
                            <a href="{{ $url }}"
                                class="btn btn-sm {{ $suppliers->currentPage() == $page ? 'btn-primary' : 'btn-outline btn-primary' }}">
                                {{ $page }}
                            </a>
                        @endforeach

                        {{-- Tombol Selanjutnya --}}
                        @if ($suppliers->hasMorePages())
                            <a href="{{ $suppliers->nextPageUrl() }}"
                                class="btn btn-outline btn-primary btn-sm">
                                &raquo;
                            </a>
                        @else
                            <button type="button"
                                class="btn btn-outline btn-sm btn-disabled"
                                disabled>
                                &raquo;
                            </button>
                        @endif

                    </div>
                </div>
            </div>
        @endif

    </div>
</x-layout>