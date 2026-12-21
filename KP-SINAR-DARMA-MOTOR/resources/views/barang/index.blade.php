<x-layout>
    <div class="max-w-7xl mx-auto p-4 sm:p-6 space-y-5">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-2 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>

                <div class="min-w-0">
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight">Data Barang</h1>
                    <p class="text-xs sm:text-sm text-base-content/60 mt-0.5">
                        Kelola data barang dan stok gudang.
                    </p>
                </div>
            </div>

            <a href="{{ route('barang.create') }}" class="btn btn-primary w-full sm:w-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Barang
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div role="alert" class="alert alert-success rounded-xl text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="alert alert-error rounded-xl text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46-1.73l-8.1 14.02z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Pencarian dan Filter --}}
        <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm p-3 sm:p-5">
            <form id="form-filter-barang" action="{{ route('barang.index') }}" method="GET">

                {{-- Desktop --}}
                <div class="hidden sm:flex items-center gap-2">

                    <div class="relative flex-1 min-w-0">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-base-content/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" />
                            </svg>
                        </div>

                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari barang..."
                            class="input input-bordered w-full pl-10 pr-10 rounded-xl text-sm focus:outline-none focus:border-primary"
                        />

                        @if (request('search'))
                            <button type="button"
                                data-clear-search
                                class="absolute inset-y-0 right-3 flex items-center text-base-content/50 hover:text-base-content"
                                aria-label="Hapus pencarian">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif
                    </div>

                    <button type="submit" data-submit-type="cari"
                        class="btn btn-primary btn-sm px-4 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" />
                        </svg>
                        Cari
                    </button>

                    <select name="kategori" class="select select-bordered w-44 text-sm shrink-0">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat }}" @selected(request('kategori') === $kat)>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>

                    @if (request('search') || request('kategori'))
                        <button type="button" data-reset-filter
                            class="btn btn-ghost btn-sm px-3 shrink-0">
                            Reset
                        </button>
                    @endif

                    <button type="submit" data-submit-type="filter"
                        class="btn btn-primary btn-sm px-4 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 12h12m-9 8h6" />
                        </svg>
                        Filter
                    </button>
                </div>

                {{-- Mobile --}}
                <div class="sm:hidden space-y-2">

                    <div class="flex items-center gap-2">
                        <div class="relative flex-1 min-w-0">
                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" />
                                </svg>
                            </div>

                            <input
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari barang..."
                                class="input input-bordered input-sm w-full pl-9 pr-9 rounded-xl text-xs focus:outline-none focus:border-primary"
                            />

                            @if (request('search'))
                                <button type="button"
                                    data-clear-search
                                    class="absolute inset-y-0 right-2 flex items-center text-base-content/50 hover:text-base-content"
                                    aria-label="Hapus pencarian">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif
                        </div>

                        <button type="submit" data-submit-type="cari"
                            class="btn btn-primary btn-sm px-3 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" />
                            </svg>
                            Cari
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <select name="kategori" class="select select-bordered select-sm flex-1 min-w-0 text-xs">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris as $kat)
                                <option value="{{ $kat }}" @selected(request('kategori') === $kat)>
                                    {{ $kat }}
                                </option>
                            @endforeach
                        </select>

                        @if (request('search') || request('kategori'))
                            <button type="button" data-reset-filter
                                class="btn btn-ghost btn-sm px-2 shrink-0"
                                aria-label="Reset filter">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5 9a7 7 0 0112-3l3 3M19 15a7 7 0 01-12 3l-3-3" />
                                </svg>
                            </button>
                        @endif

                        <button type="submit" data-submit-type="filter"
                            class="btn btn-primary btn-sm px-3 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 12h12m-9 8h6" />
                            </svg>
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Informasi Daftar Barang --}}
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h2 class="font-semibold text-base sm:text-lg">Daftar Barang</h2>
                <p id="barang-description" class="text-xs sm:text-sm text-base-content/60">
                    @if (request('search') || request('kategori'))
                        Menampilkan hasil pencarian barang.
                    @else
                        Data barang yang terdaftar dalam sistem.
                    @endif
                </p>
            </div>

            <span id="barang-count" class="badge badge-neutral badge-outline shrink-0">
                {{ $barangs->total() }} Data
            </span>
        </div>

        {{-- Tampilan Mobile --}}
        <div id="barang-mobile-list" class="grid grid-cols-1 gap-4 md:hidden">
            @forelse ($barangs as $item)
                <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm p-4 sm:p-5 space-y-4">

                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="font-mono text-xs text-primary font-bold mb-1">
                                {{ $item->id_barang }}
                            </div>

                            <h3 class="font-semibold text-base leading-snug break-words">
                                {{ $item->nama_barang }}
                            </h3>

                            <p class="text-sm text-base-content/60 mt-1">
                                {{ $item->merek }}
                            </p>
                        </div>

                        <div class="shrink-0">
                            @if ($item->stok <= 0)
                                <span class="badge badge-error badge-sm">Habis</span>
                            @elseif ($item->stok <= 5)
                                <span class="badge badge-warning badge-sm">Menipis</span>
                            @else
                                <span class="badge badge-success badge-sm">Aman</span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 p-4 bg-base-200/50 rounded-xl border border-base-300">
                        <div class="min-w-0">
                            <p class="text-xs text-base-content/60 mb-1">Kategori</p>
                            <p class="text-sm font-medium break-words">{{ $item->kategori }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-base-content/60 mb-1">Stok Tersedia</p>
                            <p class="text-lg font-bold tabular-nums">{{ number_format($item->stok) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('barang.edit', $item->id_barang) }}"
                            class="btn btn-outline btn-info btn-sm w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a2.12 2.12 0 013 3l-12.75 12.75a4.5 4.5 0 01-1.897 1.13L3 20.25l.571-3.902a4.5 4.5 0 011.13-1.897l12.161-9.964z" />
                            </svg>
                            Edit
                        </a>

                        <button type="button"
                            onclick="document.getElementById('modal-hapus-mobile-{{ $item->id_barang }}').showModal()"
                            class="btn btn-outline btn-error btn-sm w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-10 0V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0v12a2 2 0 01-2 2H8a2 2 0 01-2-2V7zM10 11v6m4-6v6" />
                            </svg>
                            Hapus
                        </button>
                    </div>
                </div>

                {{-- Modal Hapus Mobile --}}
                <dialog id="modal-hapus-mobile-{{ $item->id_barang }}" class="modal">
                    <div class="modal-box w-11/12 max-w-[320px] rounded-2xl p-5 text-center">

                        <div class="w-12 h-12 mx-auto rounded-full bg-error/10 text-error flex items-center justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46-1.73l-8.1 14.02z" />
                            </svg>
                        </div>

                        <h3 class="font-bold text-base">Hapus Barang?</h3>

                        <p class="text-sm text-base-content/60 mt-2">
                            Apakah Anda yakin ingin menghapus barang
                            <span class="font-semibold text-base-content">{{ $item->nama_barang }}</span>?
                        </p>

                        <p class="text-xs text-base-content/50 mt-2">
                            Data barang yang dihapus tidak dapat dikembalikan.
                        </p>

                        <div class="grid grid-cols-2 gap-2 mt-4">
                            <form method="dialog">
                                <button type="submit" class="btn btn-outline btn-primary btn-sm w-full">
                                    Kembali
                                </button>
                            </form>

                            <form action="{{ route('barang.destroy', $item->id_barang) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-error btn-sm w-full">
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
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-base-content/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>

                    <h3 class="font-semibold">Belum Ada Data Barang</h3>
                    <p class="text-sm text-base-content/60 mt-1">
                        Belum ada barang yang sesuai dengan pencarian.
                    </p>

                    @if (request('search') || request('kategori'))
                        <button type="button" data-reset-filter class="btn btn-primary btn-sm mt-4">
                            Tampilkan Semua Barang
                        </button>
                    @endif
                </div>
            @endforelse
        </div>

        {{-- Tampilan Desktop --}}
        <div id="barang-desktop-list" class="hidden md:block bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full border-collapse">
                    <thead>
                        <tr class="bg-base-200/60 text-base-content/70 border-b-2 border-base-300">
                            <th class="border-r border-base-300">ID Barang</th>
                            <th class="border-r border-base-300">Nama Barang</th>
                            <th class="border-r border-base-300">Merek</th>
                            <th class="border-r border-base-300">Kategori</th>
                            <th class="border-r border-base-300 text-right">Stok</th>
                            <th class="border-r border-base-300 text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($barangs as $item)
                            <tr class="border-b-2 border-base-300 hover:bg-base-200/50">
                                <td class="font-mono font-semibold text-primary border-r border-base-300">
                                    {{ $item->id_barang }}
                                </td>

                                <td class="font-medium border-r border-base-300">
                                    {{ $item->nama_barang }}
                                </td>

                                <td class="border-r border-base-300">
                                    {{ $item->merek }}
                                </td>

                                <td class="border-r border-base-300">
                                    <span class="badge badge-ghost badge-sm">{{ $item->kategori }}</span>
                                </td>

                                <td class="text-right font-bold tabular-nums border-r border-base-300">
                                    {{ number_format($item->stok) }}
                                </td>

                                <td class="text-center border-r border-base-300">
                                    @if ($item->stok <= 0)
                                        <span class="badge badge-error badge-sm">Habis</span>
                                    @elseif ($item->stok <= 5)
                                        <span class="badge badge-warning badge-sm">Menipis</span>
                                    @else
                                        <span class="badge badge-success badge-sm">Aman</span>
                                    @endif
                                </td>

                                <td class="p-2">
                                    <div class="flex items-center justify-center gap-2 min-w-32">
                                        <a href="{{ route('barang.edit', $item->id_barang) }}"
                                            class="btn btn-outline btn-info btn-xs gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a2.12 2.12 0 013 3l-12.75 12.75a4.5 4.5 0 01-1.897 1.13L3 20.25l.571-3.902a4.5 4.5 0 011.13-1.897l12.161-9.964z" />
                                            </svg>
                                            Edit
                                        </a>

                                        <button type="button"
                                            onclick="document.getElementById('modal-hapus-desktop-{{ $item->id_barang }}').showModal()"
                                            class="btn btn-outline btn-error btn-xs gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-10 0V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0v12a2 2 0 01-2 2H8a2 2 0 01-2-2V7zM10 11v6m4-6v6" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal Hapus Desktop --}}
                            <dialog id="modal-hapus-desktop-{{ $item->id_barang }}" class="modal">
                                <div class="modal-box w-11/12 max-w-[360px] rounded-2xl p-6 text-center">

                                    <div class="w-12 h-12 mx-auto rounded-full bg-error/10 text-error flex items-center justify-center mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46-1.73l-8.1 14.02z" />
                                        </svg>
                                    </div>

                                    <h3 class="font-bold text-lg">Hapus Barang?</h3>

                                    <p class="text-sm text-base-content/60 mt-2">
                                        Apakah Anda yakin ingin menghapus barang
                                        <span class="font-semibold text-base-content">{{ $item->nama_barang }}</span>?
                                    </p>

                                    <p class="text-xs text-base-content/50 mt-2">
                                        Data barang yang dihapus tidak dapat dikembalikan.
                                    </p>

                                    <div class="flex items-center justify-end gap-2 mt-5">
                                        <form method="dialog">
                                            <button type="submit" class="btn btn-outline btn-primary btn-sm px-4">
                                                Kembali
                                            </button>
                                        </form>

                                        <form action="{{ route('barang.destroy', $item->id_barang) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-error btn-sm px-4">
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
                                <td colspan="7" class="text-center py-12">
                                    <p class="font-semibold">Belum ada data barang.</p>
                                    <p class="text-sm text-base-content/60 mt-1">
                                        Tambahkan barang baru atau ubah filter pencarian.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div id="barang-pagination">
            @if ($barangs->hasPages())
                <div class="bg-base-100 border-2 border-base-300 rounded-xl p-3 sm:p-4">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">

                        <p class="text-xs sm:text-sm text-base-content/60 text-center sm:text-left">
                            Menampilkan
                            <span class="font-semibold text-base-content">
                                {{ $barangs->firstItem() ?? 0 }}
                            </span>
                            sampai
                            <span class="font-semibold text-base-content">
                                {{ $barangs->lastItem() ?? 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-base-content">
                                {{ $barangs->total() }}
                            </span>
                            barang
                        </p>

                        <div class="flex items-center justify-center gap-1">

                            @if ($barangs->onFirstPage())
                                <button type="button" class="btn btn-outline btn-sm btn-disabled" disabled>
                                    &laquo;
                                </button>
                            @else
                                <a href="{{ $barangs->previousPageUrl() }}" class="btn btn-outline btn-primary btn-sm">
                                    &laquo;
                                </a>
                            @endif

                            @foreach ($barangs->getUrlRange(1, $barangs->lastPage()) as $page => $url)
                                <a href="{{ $url }}"
                                    class="btn btn-sm {{ $barangs->currentPage() == $page ? 'btn-primary' : 'btn-outline btn-primary' }}">
                                    {{ $page }}
                                </a>
                            @endforeach

                            @if ($barangs->hasMorePages())
                                <a href="{{ $barangs->nextPageUrl() }}" class="btn btn-outline btn-primary btn-sm">
                                    &raquo;
                                </a>
                            @else
                                <button type="button" class="btn btn-outline btn-sm btn-disabled" disabled>
                                    &raquo;
                                </button>
                            @endif

                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>

    {{-- AJAX Pencarian Barang --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('form-filter-barang');

            if (!form) return;

            let activeController = null;

            // Mengambil input yang sedang terlihat.
            function getVisibleValue(name) {
                const inputs = Array.from(
                    form.querySelectorAll('[name="' + name + '"]')
                );

                const visibleInput = inputs.find(function (input) {
                    return input.getClientRects().length > 0;
                });

                return visibleInput ? visibleInput.value.trim() : '';
            }

            // Menyamakan nilai input desktop dan mobile.
            function syncInputs(search, kategori) {
                form.querySelectorAll('[name="search"]').forEach(function (input) {
                    input.value = search;
                });

                form.querySelectorAll('[name="kategori"]').forEach(function (input) {
                    input.value = kategori;
                });
            }

            // Membuat URL pencarian.
            function createUrl(search, kategori) {
                const url = new URL(form.action, window.location.origin);

                if (search) {
                    url.searchParams.set('search', search);
                }

                if (kategori) {
                    url.searchParams.set('kategori', kategori);
                }

                return url;
            }

            // Memperbarui halaman melalui AJAX.
            async function loadBarang(url, updateHistory = true) {
                if (activeController) {
                    activeController.abort();
                }

                const currentController = new AbortController();
                activeController = currentController;

                try {
                    const response = await fetch(url.toString(), {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html'
                        },
                        signal: currentController.signal
                    });

                    if (!response.ok) {
                        throw new Error('HTTP Error: ' + response.status);
                    }

                    const html = await response.text();

                    const parser = new DOMParser();
                    const newDocument = parser.parseFromString(html, 'text/html');

                    const elementIds = [
                        'barang-mobile-list',
                        'barang-desktop-list',
                        'barang-pagination',
                        'barang-count',
                        'barang-description'
                    ];

                    const elements = {};

                    for (const id of elementIds) {
                        const oldElement = document.getElementById(id);
                        const newElement = newDocument.getElementById(id);

                        if (!oldElement || !newElement) {
                            throw new Error('Elemen ' + id + ' tidak ditemukan.');
                        }

                        elements[id] = {
                            oldElement: oldElement,
                            newElement: newElement
                        };
                    }

                    // Perbarui isi setiap bagian.
                    elementIds.forEach(function (id) {
                        elements[id].oldElement.innerHTML =
                            elements[id].newElement.innerHTML;
                    });

                    // Ambil nilai pencarian dari URL.
                    const currentUrl = new URL(url, window.location.origin);

                    const search = currentUrl.searchParams.get('search') || '';
                    const kategori = currentUrl.searchParams.get('kategori') || '';

                    syncInputs(search, kategori);

                    // Perbarui URL tanpa reload.
                    if (updateHistory) {
                        window.history.pushState({}, '', currentUrl);
                    }

                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Kesalahan AJAX barang:', error);

                    // Fallback jika AJAX gagal.
                    window.location.assign(url.toString());

                } finally {
                    if (activeController === currentController) {
                        activeController = null;
                    }
                }
            }

            // Submit pencarian dan filter.
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const search = getVisibleValue('search');
                const kategori = getVisibleValue('kategori');

                const url = createUrl(search, kategori);

                loadBarang(url);
            });

            // Hapus pencarian.
            form.addEventListener('click', function (event) {
                const clearButton = event.target.closest('[data-clear-search]');

                if (!clearButton) return;

                event.preventDefault();

                const kategori = getVisibleValue('kategori');

                syncInputs('', kategori);

                const url = createUrl('', kategori);

                loadBarang(url);
            });

            // Reset semua filter.
            document.addEventListener('click', function (event) {
                const resetButton = event.target.closest('[data-reset-filter]');

                if (!resetButton) return;

                event.preventDefault();

                syncInputs('', '');

                loadBarang(form.action);
            });

            // Pagination AJAX.
            document.addEventListener('click', function (event) {
                const paginationLink = event.target.closest(
                    '#barang-pagination a'
                );

                if (!paginationLink) return;

                if (
                    event.ctrlKey ||
                    event.metaKey ||
                    event.shiftKey ||
                    event.altKey
                ) {
                    return;
                }

                event.preventDefault();

                loadBarang(paginationLink.href);
            });

            // Navigasi Back dan Forward.
            window.addEventListener('popstate', function () {
                loadBarang(window.location.href, false);
            });
        });
    </script>
</x-layout>