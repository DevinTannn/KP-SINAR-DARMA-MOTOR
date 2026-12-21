<x-layout>
    <div class="max-w-7xl mx-auto p-4 sm:p-6 space-y-5">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="p-2.5 rounded-xl bg-primary/10 text-primary shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>

                <div class="min-w-0">
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                        Barang Masuk
                    </h1>
                    <p class="text-xs sm:text-sm text-base-content/60 mt-0.5">
                        Pencatatan penerimaan barang dari supplier.
                    </p>
                </div>
            </div>

            <a href="{{ route('barang-masuk.create') }}"
                class="btn btn-primary btn-sm gap-2 w-full sm:w-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                <span>Catat Barang Masuk</span>
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div role="alert" class="alert alert-success rounded-xl text-sm py-3">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="alert alert-error rounded-xl text-sm py-3">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="alert alert-error rounded-xl text-sm py-3">
                <div>
                    <p class="font-semibold">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Pencarian dan Filter --}}
        <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm p-3 sm:p-5">
            <form id="form-filter-barang-masuk"
                action="{{ route('barang-masuk.index') }}"
                method="GET"
                class="space-y-2 sm:space-y-0">

                {{-- Tampilan Desktop --}}
                <div class="hidden sm:flex items-center gap-2">
                    <div class="relative flex-1 min-w-0">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 text-base-content/50" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-4.35-4.35" />
                            </svg>
                        </div>

                        <input type="search" name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari transaksi, barang, supplier..."
                            class="input input-bordered w-full pl-10 pr-10 focus:outline-none focus:border-primary" />

                        @if (request('search'))
                            <a href="{{ route('barang-masuk.index', request('tanggal') ? ['tanggal' => request('tanggal')] : []) }}"
                                class="absolute inset-y-0 right-3 flex items-center text-base-content/50 hover:text-base-content"
                                aria-label="Hapus pencarian">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm px-4 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-4.35-4.35" />
                        </svg>
                        Cari
                    </button>

                    <input type="date" name="tanggal"
                        value="{{ request('tanggal') }}"
                        aria-label="Filter tanggal transaksi"
                        class="input input-bordered w-44 focus:outline-none focus:border-primary" />

                    @if (request('search') || request('tanggal'))
                        <a href="{{ route('barang-masuk.index') }}"
                            class="btn btn-ghost btn-sm px-3 shrink-0">
                            Reset
                        </a>
                    @endif

                    <button type="submit" class="btn btn-primary btn-sm px-4 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 4h18M6 12h12m-9 8h6" />
                        </svg>
                        Filter
                    </button>
                </div>

                {{-- Tampilan Mobile --}}
                <div class="sm:hidden space-y-2">
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1 min-w-0">
                            <div class="absolute inset-y-0 left-2 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4 text-base-content/50" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-4.35-4.35" />
                                </svg>
                            </div>

                            <input type="search" name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari transaksi, barang, supplier..."
                                class="input input-bordered input-sm w-full min-w-0 pl-8 pr-8 text-xs focus:outline-none focus:border-primary" />

                            @if (request('search'))
                                <a href="{{ route('barang-masuk.index', request('tanggal') ? ['tanggal' => request('tanggal')] : []) }}"
                                    class="absolute inset-y-0 right-2 flex items-center text-base-content/50 hover:text-base-content"
                                    aria-label="Hapus pencarian">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm px-3 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="11" cy="11" r="8" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-4.35-4.35" />
                            </svg>
                            Cari
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="date" name="tanggal"
                            value="{{ request('tanggal') }}"
                            aria-label="Filter tanggal transaksi"
                            class="input input-bordered input-sm flex-1 min-w-0 text-xs focus:outline-none focus:border-primary" />

                        @if (request('search') || request('tanggal'))
                            <a href="{{ route('barang-masuk.index') }}"
                                class="btn btn-ghost btn-sm px-2 shrink-0">
                                Reset
                            </a>
                        @endif

                        <button type="submit" class="btn btn-primary btn-sm px-3 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 4h18M6 12h12m-9 8h6" />
                            </svg>
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Informasi Transaksi --}}
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h2 class="font-semibold text-base sm:text-lg">
                    Riwayat Barang Masuk
                </h2>

                <p id="barang-masuk-description"
                    class="text-xs sm:text-sm text-base-content/60">
                    @if (request('search') || request('tanggal'))
                        Menampilkan hasil pencarian barang masuk.
                    @else
                        Daftar barang yang diterima dari supplier.
                    @endif
                </p>
            </div>

            <span id="barang-masuk-count"
                class="badge badge-primary badge-outline badge-sm shrink-0">
                {{ $barangMasuks->total() }} Transaksi
            </span>
        </div>

        {{-- Tampilan Mobile --}}
        <div id="barang-masuk-mobile-list" class="md:hidden space-y-4">
            @forelse ($barangMasuks as $item)
                @php
                    $totalUnit = $item->details->sum('jumlah');

                    $totalPembelian = $item->details->sum(function ($detail) {
                        return $detail->jumlah * $detail->harga_satuan;
                    });
                @endphp

                <div class="bg-base-100 rounded-2xl border-2 border-base-300 p-4 sm:p-5 space-y-4">

                    {{-- Kode dan Status --}}
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs text-base-content/50">Kode Transaksi</p>
                            <h3 class="font-bold font-mono text-sm break-all">
                                {{ $item->id_barang_masuk }}
                            </h3>
                        </div>

                        <span class="badge badge-success badge-outline badge-sm shrink-0">
                            Barang Masuk
                        </span>
                    </div>

                    {{-- Tanggal dan Total Unit --}}
                    <div class="grid grid-cols-2 gap-3 text-sm p-3 bg-base-200/50 rounded-xl border border-base-300">
                        <div>
                            <p class="text-xs text-base-content/50 mb-1">Tanggal</p>
                            <p class="font-medium">
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-base-content/50 mb-1">Total Unit</p>
                            <p class="font-bold text-base-content">
                                {{ number_format($totalUnit, 0, ',', '.') }} unit
                            </p>
                        </div>
                    </div>

                    {{-- Detail Barang --}}
                    <div>
                        <p class="text-xs font-semibold text-base-content/60 mb-3">
                            Detail Barang
                        </p>

                        <div class="space-y-3">
                            @forelse ($item->details as $detail)
                                <div class="flex items-start justify-between gap-3 text-sm">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-medium break-words">
                                            {{ $detail->barang->nama_barang ?? $detail->id_barang }}
                                        </p>
                                        <p class="text-xs text-base-content/50">
                                            {{ $detail->barang->merek ?? '-' }}
                                        </p>
                                    </div>

                                    <div class="text-right whitespace-nowrap shrink-0">
                                        <p class="font-semibold text-base-content">
                                            {{ number_format($detail->jumlah, 0, ',', '.') }} unit
                                        </p>
                                        <p class="text-xs text-base-content/50">
                                            Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }} / unit
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-base-content/50">
                                    Tidak ada detail barang.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    <div class="divider my-0"></div>

                    {{-- Supplier --}}
                    <div class="space-y-1 text-sm">
                        <p class="text-xs text-base-content/50">Supplier</p>
                        <p class="font-medium break-words">
                            {{ $item->supplier->nama_supplier ?? $item->id_supplier ?? '-' }}
                        </p>
                    </div>

                    {{-- Total Pembelian --}}
                    <div class="flex items-center justify-between gap-2 text-sm">
                        <span class="text-xs text-base-content/50">Total Pembelian</span>
                        <span class="font-bold text-base-content text-right">
                            Rp {{ number_format($totalPembelian, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="divider my-0"></div>

                    {{-- Petugas --}}
                    <div class="space-y-1 text-sm">
                        <p class="text-xs text-base-content/50">Petugas</p>
                        <p class="font-medium break-words">
                            {{ $item->pengguna->nama_lengkap ?? $item->id_pengguna ?? '-' }}
                        </p>
                    </div>

                    {{-- Aksi Mobile --}}
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('barang-masuk.show', $item->id_barang_masuk) }}"
                            class="btn btn-outline btn-primary btn-sm w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            Detail
                        </a>

                        <a href="{{ route('barang-masuk.edit', $item->id_barang_masuk) }}"
                            class="btn btn-outline btn-info btn-sm w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 2.651 2.651M8 16l8.5-8.5a2.121 2.121 0 0 1 3 3L11 19H8v-3Z" />
                            </svg>
                            Edit
                        </a>

                        <div class="col-span-2">
                            <button type="button"
                                class="btn btn-outline btn-error btn-sm w-full"
                                onclick="document.getElementById('modal-hapus-mobile-{{ $item->id_barang_masuk }}').showModal()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6 7h12m-10 0V5h8v2m-9 0 1 13h8l1-13M10 11v5m4-5v5" />
                                </svg>
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Modal Hapus Mobile --}}
                <dialog id="modal-hapus-mobile-{{ $item->id_barang_masuk }}" class="modal">
                    <div class="modal-box max-w-[320px] w-[calc(100%-32px)] rounded-2xl p-4 shadow-2xl">

                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-error/10 text-error flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v4m0 4h.01M10.3 3.9 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h3 class="font-bold text-base">Hapus Transaksi?</h3>
                                <p class="text-xs text-base-content/60">
                                    Konfirmasi penghapusan data.
                                </p>
                            </div>
                        </div>

                        <div class="mt-3 p-2.5 rounded-lg bg-base-200 border border-base-300">
                            <p class="text-[10px] text-base-content/50">Kode Transaksi</p>
                            <p class="text-xs font-semibold font-mono break-all">
                                {{ $item->id_barang_masuk }}
                            </p>
                        </div>

                        <p class="text-[11px] text-base-content/60 mt-3">
                            Stok barang akan disesuaikan setelah transaksi dihapus.
                        </p>

                        <div class="grid grid-cols-2 gap-2 mt-4">
                            <form method="dialog">
                                <button type="submit" class="btn btn-outline btn-primary btn-sm w-full">
                                    Kembali
                                </button>
                            </form>

                            <form action="{{ route('barang-masuk.destroy', $item->id_barang_masuk) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-error btn-sm w-full">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <form method="dialog" class="modal-backdrop">
                        <button aria-label="Tutup modal">close</button>
                    </form>
                </dialog>

            @empty
                <div class="bg-base-100 rounded-2xl border-2 border-base-300 p-8 text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-base-200 flex items-center justify-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-base-content/40"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>

                    <p class="font-semibold text-sm">
                        Belum Ada Transaksi Barang Masuk
                    </p>
                    <p class="text-xs text-base-content/50 mt-1">
                        Belum ada transaksi yang sesuai dengan pencarian.
                    </p>

                    @if (request('search') || request('tanggal'))
                        <a href="{{ route('barang-masuk.index') }}"
                            class="btn btn-primary btn-sm mt-4">
                            Tampilkan Semua Transaksi
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        {{-- Tampilan Desktop --}}
        <div id="barang-masuk-desktop-list"
            class="hidden md:block bg-base-100 rounded-2xl border-2 border-base-300 overflow-hidden shadow-sm">

            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full border-collapse">
                    <thead>
                        <tr class="bg-base-200/60 text-base-content/70 border-b-2 border-base-300">
                            <th class="whitespace-nowrap border-r border-base-300">Kode</th>
                            <th class="whitespace-nowrap border-r border-base-300">Tanggal</th>
                            <th class="border-r border-base-300">Detail Barang</th>
                            <th class="text-center whitespace-nowrap border-r border-base-300">Jumlah</th>
                            <th class="text-right whitespace-nowrap border-r border-base-300">Harga Satuan</th>
                            <th class="border-r border-base-300">Supplier</th>
                            <th class="text-right whitespace-nowrap border-r border-base-300">Total Pembelian</th>
                            <th class="text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($barangMasuks as $item)
                            @php
                                $totalPembelian = $item->details->sum(function ($detail) {
                                    return $detail->jumlah * $detail->harga_satuan;
                                });
                            @endphp

                            <tr class="border-b-2 border-base-300 hover:bg-base-200/50">

                                <td class="font-mono font-semibold text-xs whitespace-nowrap align-top border-r border-base-300">
                                    {{ $item->id_barang_masuk }}
                                </td>

                                <td class="text-xs whitespace-nowrap align-top border-r border-base-300">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </td>

                                <td class="min-w-52 max-w-64 border-r border-base-300">
                                    <div class="space-y-2">
                                        @forelse ($item->details as $detail)
                                            <div class="text-xs min-h-9 flex flex-col justify-center">
                                                <p class="font-medium">
                                                    {{ $detail->barang->nama_barang ?? $detail->id_barang }}
                                                </p>
                                                <p class="text-base-content/60">
                                                    {{ $detail->barang->merek ?? '-' }}
                                                </p>
                                            </div>
                                        @empty
                                            <span class="text-xs text-base-content/50">
                                                Tidak ada detail barang.
                                            </span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="text-center whitespace-nowrap align-top border-r border-base-300">
                                    <div class="space-y-2">
                                        @forelse ($item->details as $detail)
                                            <div class="min-h-9 flex items-center justify-center">
                                                <p class="text-xs font-medium text-base-content">
                                                    {{ number_format($detail->jumlah, 0, ',', '.') }} unit
                                                </p>
                                            </div>
                                        @empty
                                            <span class="text-xs text-base-content/50">-</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="text-right whitespace-nowrap align-top border-r border-base-300">
                                    <div class="space-y-2">
                                        @forelse ($item->details as $detail)
                                            <div class="min-h-9 flex items-center justify-end">
                                                <p class="text-xs">
                                                    Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                                </p>
                                            </div>
                                        @empty
                                            <span class="text-xs text-base-content/50">-</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="text-xs align-top border-r border-base-300">
                                    {{ $item->supplier->nama_supplier ?? $item->id_supplier ?? '-' }}
                                </td>

                                <td class="text-right text-xs font-semibold whitespace-nowrap align-top border-r border-base-300">
                                    Rp {{ number_format($totalPembelian, 0, ',', '.') }}
                                </td>

                                <td class="align-top p-2">
                                    <div class="flex flex-col gap-1.5">

                                        <a href="{{ route('barang-masuk.show', $item->id_barang_masuk) }}"
                                            class="btn btn-outline btn-primary btn-xs w-full">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-3.5 h-3.5 shrink-0" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            Detail
                                        </a>

                                        <a href="{{ route('barang-masuk.edit', $item->id_barang_masuk) }}"
                                            class="btn btn-outline btn-info btn-xs w-full">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-3.5 h-3.5 shrink-0" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m16.862 4.487 2.651 2.651M8 16l8.5-8.5a2.121 2.121 0 0 1 3 3L11 19H8v-3Z" />
                                            </svg>
                                            Edit
                                        </a>

                                        <button type="button"
                                            class="btn btn-outline btn-error btn-xs w-full"
                                            onclick="document.getElementById('modal-hapus-desktop-{{ $item->id_barang_masuk }}').showModal()">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-3.5 h-3.5 shrink-0" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 7h12m-10 0V5h8v2m-9 0 1 13h8l1-13M10 11v5m4-5v5" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal Hapus Desktop --}}
                            <dialog id="modal-hapus-desktop-{{ $item->id_barang_masuk }}" class="modal">
                                <div class="modal-box max-w-[360px] rounded-2xl p-5 shadow-2xl">

                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-xl bg-error/10 text-error flex items-center justify-center shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 9v4m0 4h.01M10.3 3.9 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0">
                                            <h3 class="font-bold text-base">Hapus Transaksi?</h3>
                                            <p class="text-xs text-base-content/60">
                                                Konfirmasi penghapusan data.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-4 p-3 rounded-lg bg-base-200 border border-base-300">
                                        <p class="text-xs text-base-content/50">Kode Transaksi</p>
                                        <p class="text-sm font-semibold font-mono break-all">
                                            {{ $item->id_barang_masuk }}
                                        </p>
                                    </div>

                                    <p class="text-xs text-base-content/60 mt-3">
                                        Stok barang akan disesuaikan setelah transaksi dihapus.
                                    </p>

                                    <div class="flex items-center justify-end gap-2 mt-5">
                                        <form method="dialog">
                                            <button type="submit" class="btn btn-outline btn-primary btn-sm px-4">
                                                Kembali
                                            </button>
                                        </form>

                                        <form action="{{ route('barang-masuk.destroy', $item->id_barang_masuk) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-error btn-sm px-4">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <form method="dialog" class="modal-backdrop">
                                    <button aria-label="Tutup modal">close</button>
                                </form>
                            </dialog>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-12">
                                    <p class="font-semibold">
                                        Belum ada transaksi barang masuk.
                                    </p>
                                    <p class="text-sm text-base-content/60 mt-1">
                                        Tambahkan transaksi baru atau ubah filter pencarian.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div id="barang-masuk-pagination">
            @if ($barangMasuks->hasPages())
                <div class="bg-base-100 border-2 border-base-300 rounded-xl p-3 sm:p-4">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">

                        <p class="text-xs sm:text-sm text-base-content/60 text-center sm:text-left">
                            Menampilkan
                            <span class="font-semibold text-base-content">
                                {{ $barangMasuks->firstItem() ?? 0 }}
                            </span>
                            sampai
                            <span class="font-semibold text-base-content">
                                {{ $barangMasuks->lastItem() ?? 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-base-content">
                                {{ $barangMasuks->total() }}
                            </span>
                            transaksi
                        </p>

                        <div class="flex items-center justify-center gap-1">

                            @if ($barangMasuks->onFirstPage())
                                <button type="button"
                                    class="btn btn-outline btn-sm btn-disabled"
                                    disabled>
                                    &laquo;
                                </button>
                            @else
                                <a href="{{ $barangMasuks->previousPageUrl() }}"
                                    class="btn btn-outline btn-primary btn-sm">
                                    &laquo;
                                </a>
                            @endif

                            @foreach ($barangMasuks->getUrlRange(1, $barangMasuks->lastPage()) as $page => $url)
                                <a href="{{ $url }}"
                                    class="btn btn-sm {{ $barangMasuks->currentPage() == $page ? 'btn-primary' : 'btn-outline btn-primary' }}">
                                    {{ $page }}
                                </a>
                            @endforeach

                            @if ($barangMasuks->hasMorePages())
                                <a href="{{ $barangMasuks->nextPageUrl() }}"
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

    </div>

    {{-- AJAX Pencarian Barang Masuk --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('form-filter-barang-masuk');

            if (!form) return;

            let activeController = null;

            const elementIds = [
                'barang-masuk-mobile-list',
                'barang-masuk-desktop-list',
                'barang-masuk-pagination',
                'barang-masuk-count',
                'barang-masuk-description'
            ];

            // Mengambil input yang sedang terlihat.
            function getVisibleInput(name) {
                const inputs = form.querySelectorAll(`[name="${name}"]`);

                return Array.from(inputs).find(input => {
                    return input.getClientRects().length > 0;
                });
            }

            // Mengambil nilai pencarian dan tanggal.
            function getFormValues() {
                const searchInput = getVisibleInput('search');
                const tanggalInput = getVisibleInput('tanggal');

                return {
                    search: searchInput ? searchInput.value.trim() : '',
                    tanggal: tanggalInput ? tanggalInput.value : ''
                };
            }

            // Menyamakan nilai input desktop dan mobile.
            function syncForm(values) {
                form.querySelectorAll('[name="search"]').forEach(input => {
                    input.value = values.search || '';
                });

                form.querySelectorAll('[name="tanggal"]').forEach(input => {
                    input.value = values.tanggal || '';
                });
            }

            // Membuat URL berdasarkan filter.
            function createUrl(values) {
                const url = new URL(form.action, window.location.origin);

                if (values.search) {
                    url.searchParams.set('search', values.search);
                }

                if (values.tanggal) {
                    url.searchParams.set('tanggal', values.tanggal);
                }

                return url.toString();
            }

            // Memuat data menggunakan AJAX.
            async function loadBarangMasuk(url, updateHistory = true) {
                if (activeController) {
                    activeController.abort();
                }

                const requestController = new AbortController();
                activeController = requestController;

                try {
                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html'
                        },
                        signal: requestController.signal
                    });

                    if (!response.ok) {
                        throw new Error('Gagal mengambil data barang masuk.');
                    }

                    const html = await response.text();

                    const parser = new DOMParser();
                    const newDocument = parser.parseFromString(html, 'text/html');

                    const replacements = [];

                    // Memastikan seluruh elemen tersedia.
                    for (const id of elementIds) {
                        const oldElement = document.getElementById(id);
                        const newElement = newDocument.getElementById(id);

                        if (!oldElement || !newElement) {
                            throw new Error(`Elemen ${id} tidak ditemukan.`);
                        }

                        replacements.push({
                            oldElement,
                            newElement
                        });
                    }

                    // Mengganti isi elemen tanpa reload halaman.
                    replacements.forEach(({ oldElement, newElement }) => {
                        oldElement.innerHTML = newElement.innerHTML;
                    });

                    // Memperbarui URL browser.
                    if (updateHistory) {
                        window.history.pushState({}, '', url);
                    }

                    // Menyamakan kembali nilai input.
                    const currentUrl = new URL(url, window.location.origin);

                    syncForm({
                        search: currentUrl.searchParams.get('search') || '',
                        tanggal: currentUrl.searchParams.get('tanggal') || ''
                    });

                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Kesalahan AJAX Barang Masuk:', error);

                    // Fallback jika AJAX gagal.
                    window.location.href = url;

                } finally {
                    if (activeController === requestController) {
                        activeController = null;
                    }
                }
            }

            // Pencarian dan filter tanggal.
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const values = getFormValues();
                const url = createUrl(values);

                loadBarangMasuk(url);
            });

            // Pagination tanpa reload halaman.
            document.addEventListener('click', function (event) {
                const link = event.target.closest('#barang-masuk-pagination a');

                if (!link) return;

                event.preventDefault();

                loadBarangMasuk(link.href);
            });

            // Menghapus pencarian dan mempertahankan filter tanggal.
            document.addEventListener('click', function (event) {
                const clearSearch = event.target.closest(
                    '#form-filter-barang-masuk a[aria-label="Hapus pencarian"]'
                );

                if (!clearSearch) return;

                event.preventDefault();

                const values = getFormValues();
                values.search = '';

                syncForm(values);

                loadBarangMasuk(createUrl(values));
            });

            // Reset seluruh filter, termasuk link pada kondisi data kosong.
            document.addEventListener('click', function (event) {
                const link = event.target.closest('a[href]');

                if (!link) return;

                // Link hapus pencarian dan pagination ditangani terpisah.
                if (link.hasAttribute('aria-label')) return;

                if (link.closest('#barang-masuk-pagination')) return;

                // Link reset harus menuju halaman index barang masuk.
                const targetUrl = new URL(link.href, window.location.origin);
                const formUrl = new URL(form.action, window.location.origin);

                if (
                    targetUrl.pathname !== formUrl.pathname ||
                    targetUrl.search !== ''
                ) {
                    return;
                }

                // Pastikan link memang berada di area halaman barang masuk.
                if (!link.closest('#form-filter-barang-masuk') &&
                    !link.closest('#barang-masuk-mobile-list')) {
                    return;
                }

                event.preventDefault();

                const values = {
                    search: '',
                    tanggal: ''
                };

                syncForm(values);

                loadBarangMasuk(form.action);
            });

            // Mendukung tombol Back dan Forward browser.
            window.addEventListener('popstate', function () {
                const url = new URL(window.location.href);

                syncForm({
                    search: url.searchParams.get('search') || '',
                    tanggal: url.searchParams.get('tanggal') || ''
                });

                loadBarangMasuk(window.location.href, false);
            });
        });
    </script>
</x-layout>