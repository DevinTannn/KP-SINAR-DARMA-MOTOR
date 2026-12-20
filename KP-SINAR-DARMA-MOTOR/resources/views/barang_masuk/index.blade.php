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
            <form action="{{ route('barang-masuk.index') }}" method="GET"
                class="space-y-2 sm:space-y-0">

                {{-- Tampilan Desktop --}}
                <div class="hidden sm:flex items-center gap-2">

                    {{-- Search --}}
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
                            class="input input-bordered w-full pl-10 pr-10 focus:outline-none focus:border-pink-500" />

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

                    <button type="submit"
                        class="btn bg-pink-500 hover:bg-pink-600 text-white border-pink-500 btn-sm px-4 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-4.35-4.35" />
                        </svg>
                        Cari
                    </button>

                    {{-- Filter Tanggal --}}
                    <input type="date" name="tanggal"
                        value="{{ request('tanggal') }}"
                        aria-label="Filter tanggal transaksi"
                        class="input input-bordered w-44 focus:outline-none focus:border-pink-500" />

                    @if (request('search') || request('tanggal'))
                        <a href="{{ route('barang-masuk.index') }}"
                            class="btn btn-ghost btn-sm px-3 shrink-0">
                            Reset
                        </a>
                    @endif

                    <button type="submit"
                        class="btn bg-pink-500 hover:bg-pink-600 text-white border-pink-500 btn-sm px-4 shrink-0">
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

                    {{-- Baris Pencarian --}}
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
                                class="input input-bordered input-sm w-full min-w-0 pl-8 pr-8 text-xs focus:outline-none focus:border-pink-500" />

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

                        <button type="submit"
                            class="btn bg-pink-500 hover:bg-pink-600 text-white border-pink-500 btn-sm px-3 shrink-0">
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

                    {{-- Baris Filter Tanggal --}}
                    <div class="flex items-center gap-2">
                        <input type="date" name="tanggal"
                            value="{{ request('tanggal') }}"
                            aria-label="Filter tanggal transaksi"
                            class="input input-bordered input-sm flex-1 min-w-0 text-xs focus:outline-none focus:border-pink-500" />

                        @if (request('search') || request('tanggal'))
                            <a href="{{ route('barang-masuk.index') }}"
                                class="btn btn-ghost btn-sm px-2 shrink-0">
                                <span>Reset</span>
                            </a>
                        @endif

                        <button type="submit"
                            class="btn bg-pink-500 hover:bg-pink-600 text-white border-pink-500 btn-sm px-3 shrink-0">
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
                <p class="text-xs sm:text-sm text-base-content/60">
                    @if (request('search') || request('tanggal'))
                        Menampilkan hasil pencarian barang masuk.
                    @else
                        Daftar barang yang diterima dari supplier.
                    @endif
                </p>
            </div>

            <span class="badge badge-primary badge-outline badge-sm shrink-0">
                {{ $barangMasuks->total() }} Transaksi
            </span>
        </div>

        {{-- Tampilan Mobile --}}
        <div class="md:hidden space-y-4">
            @forelse ($barangMasuks as $item)
                @php
                    $totalUnit = $item->details->sum('jumlah');

                    $totalPembelian = $item->details->sum(function ($detail) {
                        return $detail->jumlah * $detail->harga_satuan;
                    });
                @endphp

                <div class="bg-base-100 rounded-2xl border-2 border-base-300 p-4 sm:p-5 space-y-4 shadow-sm">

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
                            Detail
                        </a>

                        <a href="{{ route('barang-masuk.edit', $item->id_barang_masuk) }}"
                            class="btn btn-outline btn-info btn-sm w-full">
                            Edit
                        </a>

                        <form action="{{ route('barang-masuk.destroy', $item->id_barang_masuk) }}"
                            method="POST" class="col-span-2"
                            onsubmit="return confirm('Hapus transaksi {{ $item->id_barang_masuk }}? Stok seluruh barang dalam transaksi ini akan disesuaikan.');">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-outline btn-error btn-sm w-full">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

            @empty
                <div class="bg-base-100 rounded-2xl border-2 border-base-300 p-8 text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-base-200 flex items-center justify-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-7 h-7 text-base-content/40" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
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
        <div class="hidden md:block bg-base-100 rounded-2xl border-2 border-base-300 overflow-hidden shadow-sm">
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

                                {{-- Kode --}}
                                <td class="font-mono font-semibold text-xs whitespace-nowrap align-top border-r border-base-300">
                                    {{ $item->id_barang_masuk }}
                                </td>

                                {{-- Tanggal --}}
                                <td class="text-xs whitespace-nowrap align-top border-r border-base-300">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </td>

                                {{-- Detail Barang --}}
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

                                {{-- Jumlah --}}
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

                                {{-- Harga Satuan --}}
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

                                {{-- Supplier --}}
                                <td class="text-xs align-top border-r border-base-300">
                                    {{ $item->supplier->nama_supplier ?? $item->id_supplier ?? '-' }}
                                </td>

                                {{-- Total Pembelian --}}
                                <td class="text-right text-xs font-semibold whitespace-nowrap align-top border-r border-base-300">
                                    Rp {{ number_format($totalPembelian, 0, ',', '.') }}
                                </td>

                                {{-- Aksi Desktop --}}
                                <td class="w-28 align-top p-2">
                                    <div class="flex flex-col gap-1.5">
                                        <a href="{{ route('barang-masuk.show', $item->id_barang_masuk) }}"
                                            class="btn btn-outline btn-primary btn-xs w-full">
                                            Detail
                                        </a>

                                        <a href="{{ route('barang-masuk.edit', $item->id_barang_masuk) }}"
                                            class="btn btn-outline btn-info btn-xs w-full">
                                            Edit
                                        </a>

                                        <form action="{{ route('barang-masuk.destroy', $item->id_barang_masuk) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus transaksi {{ $item->id_barang_masuk }}? Stok seluruh barang dalam transaksi ini akan disesuaikan.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-outline btn-error btn-xs w-full">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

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
        @if ($barangMasuks->hasPages())
            <div class="bg-base-100 border-2 border-base-300 rounded-xl p-3 sm:p-4">
                {{ $barangMasuks->links() }}
            </div>
        @endif

    </div>
</x-layout>