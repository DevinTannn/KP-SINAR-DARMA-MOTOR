<x-layout>
    <div class="space-y-5 sm:space-y-6">

        {{-- HEADER --}}
        <div class="space-y-3">
            <div class="flex items-center gap-2 text-xs sm:text-sm text-base-content/50">
                <a href="{{ route('laporan.arsip.index') }}" class="hover:text-primary">
                    Arsip Laporan
                </a>
                <span>/</span>
                <span>Detail</span>
            </div>

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-base-content">
                        Detail Arsip Laporan
                    </h1>

                    <p class="text-sm text-base-content/60 mt-1">
                        Informasi laporan persediaan barang Sinar Darma Motor KM 5.
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:flex gap-2">
                    <a href="{{ route('laporan.arsip.index') }}"
                        class="btn btn-outline btn-sm sm:btn-md gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m15 18-6-6 6-6"/>
                        </svg>
                        Kembali
                    </a>

                    <a href="{{ route('laporan.arsip.cetak', $laporan->id_laporan) }}"
                        target="_blank"
                        class="btn btn-primary btn-sm sm:btn-md gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 14h12v7H6z"/>
                        </svg>
                        Cetak Laporan
                    </a>
                </div>
            </div>
        </div>


        {{-- INFORMASI LAPORAN --}}
        <div class="card bg-base-100 border border-base-300 shadow-sm">
            <div class="card-body p-4 sm:p-5">

                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <p class="text-xs uppercase tracking-wider text-base-content/50">
                            Nama Laporan
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold mt-2 break-words">
                            {{ $laporan->nama_laporan }}
                        </h2>
                    </div>

                    <span class="badge badge-success badge-outline self-start shrink-0">
                        Arsip Tersimpan
                    </span>
                </div>

                <div class="divider my-1"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">

                    <div class="min-w-0">
                        <p class="text-xs text-base-content/50">ID Laporan</p>
                        <p class="font-semibold text-sm mt-1 break-all">
                            {{ $laporan->id_laporan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-base-content/50">Periode Laporan</p>
                        <p class="font-semibold text-sm mt-1">
                            {{ $periodeLabel }}
                        </p>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs text-base-content/50">Dibuat Oleh</p>
                        <p class="font-semibold text-sm mt-1 break-words">
                            {{ $laporan->pengguna?->nama_lengkap ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-base-content/50">Tanggal Disimpan</p>
                        <p class="font-semibold text-sm mt-1">
                            {{ $laporan->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>
        </div>


        {{-- KATEGORI LAPORAN --}}
        <div class="card bg-base-100 border border-base-300 shadow-sm">
            <div class="card-body p-4 sm:p-5">

                <div>
                    <h2 class="font-semibold text-base sm:text-lg">
                        Kategori Laporan
                    </h2>

                    <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                        Bagian laporan yang disertakan dalam arsip ini.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2 mt-1">
                    @forelse ($jenis_laporan as $jenis)
                        <span class="badge badge-primary badge-outline py-3">
                            {{ [
                                'semua' => 'Ringkasan',
                                'masuk' => 'Barang Masuk',
                                'keluar' => 'Barang Keluar',
                                'supplier' => 'Rekomendasi Supplier',
                                'terlaris' => 'Barang Terlaris',
                                'stok' => 'Data Barang',
                            ][$jenis] ?? $jenis }}
                        </span>
                    @empty
                        <span class="text-sm text-base-content/50">
                            Tidak ada kategori laporan.
                        </span>
                    @endforelse
                </div>

            </div>
        </div>


        {{-- RINGKASAN --}}
        @if (in_array('semua', $jenis_laporan, true))
            <div class="space-y-3">

                <h2 class="text-base sm:text-lg font-semibold">
                    Ringkasan Persediaan
                </h2>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">

                    <div class="card bg-base-100 border border-base-300 shadow-sm">
                        <div class="card-body p-3 sm:p-5">
                            <p class="text-xs sm:text-sm text-base-content/60">
                                Total Barang Masuk
                            </p>

                            <h3 class="text-xl sm:text-2xl font-bold mt-1 break-words">
                                {{ number_format($ringkasan['total_masuk_unit'] ?? 0, 0, ',', '.') }}
                            </h3>

                            <p class="text-xs text-base-content/50">Unit</p>
                        </div>
                    </div>

                    <div class="card bg-base-100 border border-base-300 shadow-sm">
                        <div class="card-body p-3 sm:p-5">
                            <p class="text-xs sm:text-sm text-base-content/60">
                                Nilai Barang Masuk
                            </p>

                            <h3 class="text-lg sm:text-2xl font-bold mt-1 break-words">
                                Rp {{ number_format($ringkasan['total_masuk_nilai'] ?? 0, 0, ',', '.') }}
                            </h3>
                        </div>
                    </div>

                    <div class="card bg-base-100 border border-base-300 shadow-sm">
                        <div class="card-body p-3 sm:p-5">
                            <p class="text-xs sm:text-sm text-base-content/60">
                                Total Barang Keluar
                            </p>

                            <h3 class="text-xl sm:text-2xl font-bold mt-1">
                                {{ number_format($ringkasan['total_keluar_unit'] ?? 0, 0, ',', '.') }}
                            </h3>

                            <p class="text-xs text-base-content/50">Unit</p>
                        </div>
                    </div>

                    <div class="card bg-base-100 border border-base-300 shadow-sm">
                        <div class="card-body p-3 sm:p-5">
                            <p class="text-xs sm:text-sm text-base-content/60">
                                Total Stok Akhir
                            </p>

                            <h3 class="text-xl sm:text-2xl font-bold mt-1">
                                {{ number_format($ringkasan['total_stok_akhir'] ?? 0, 0, ',', '.') }}
                            </h3>

                            <p class="text-xs text-base-content/50">Unit</p>
                        </div>
                    </div>

                </div>
            </div>
        @endif


        {{-- ================================================== --}}
        {{-- BARANG MASUK --}}
        {{-- ================================================== --}}

        @if (in_array('masuk', $jenis_laporan, true))
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body p-0">

                    <div class="p-4 sm:p-5 border-b border-base-300">
                        <h2 class="text-base sm:text-lg font-semibold">
                            Riwayat Barang Masuk
                        </h2>

                        <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                            Rincian barang yang diterima selama periode laporan.
                        </p>
                    </div>

                    {{-- DESKTOP --}}
                    <div class="hidden md:block p-3 lg:p-5">
                        <div class="rounded-lg border border-base-300 overflow-hidden">
                            <table class="table table-zebra w-full table-fixed">

                                <colgroup>
                                    <col style="width: 5%">
                                    <col style="width: 12%">
                                    <col style="width: 20%">
                                    <col style="width: 17%">
                                    <col style="width: 10%">
                                    <col style="width: 17%">
                                    <col style="width: 19%">
                                </colgroup>

                                <thead>
                                    <tr class="bg-base-200 text-xs lg:text-sm">
                                        <th>No.</th>
                                        <th>Tanggal</th>
                                        <th>Nama Barang</th>
                                        <th>Supplier</th>
                                        <th>Jumlah</th>
                                        <th>Harga Satuan</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($riwayatMasuk as $detail)
                                        <tr class="text-xs lg:text-sm">
                                            <td>{{ $loop->iteration }}</td>

                                            <td class="whitespace-nowrap">
                                                {{ $detail->tanggal ? \Carbon\Carbon::parse($detail->tanggal)->format('d/m/Y') : '-' }}
                                            </td>

                                            <td class="font-medium whitespace-normal break-words">
                                                {{ $detail->barang->nama_barang ?? '-' }}
                                            </td>

                                            <td class="whitespace-normal break-words">
                                                {{ $detail->supplier->nama_supplier ?? '-' }}
                                            </td>

                                            <td class="whitespace-nowrap">
                                                {{ number_format($detail->jumlah ?? 0, 0, ',', '.') }}
                                            </td>

                                            <td class="whitespace-normal break-words">
                                                Rp {{ number_format($detail->harga_satuan ?? 0, 0, ',', '.') }}
                                            </td>

                                            <td class="font-medium whitespace-normal break-words">
                                                Rp {{ number_format($detail->total_harga ?? (($detail->jumlah ?? 0) * ($detail->harga_satuan ?? 0)), 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-8 text-base-content/50">
                                                Tidak ada data barang masuk.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>

                    {{-- MOBILE --}}
                    <div class="md:hidden p-4 space-y-3">
                        @forelse ($riwayatMasuk as $detail)
                            <div class="border border-base-300 rounded-xl p-4 space-y-3">

                                <div class="flex justify-between items-start gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs text-base-content/50">
                                            Nama Barang
                                        </p>

                                        <h3 class="font-semibold text-sm mt-1 break-words">
                                            {{ $detail->barang->nama_barang ?? '-' }}
                                        </h3>
                                    </div>

                                    <span class="badge badge-primary badge-outline shrink-0">
                                        {{ $loop->iteration }}
                                    </span>
                                </div>

                                <div class="divider my-0"></div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <p class="text-xs text-base-content/50">Tanggal</p>
                                        <p class="text-sm font-medium mt-1">
                                            {{ $detail->tanggal ? \Carbon\Carbon::parse($detail->tanggal)->format('d/m/Y') : '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-base-content/50">Jumlah</p>
                                        <p class="text-sm font-medium mt-1">
                                            {{ number_format($detail->jumlah ?? 0, 0, ',', '.') }} unit
                                        </p>
                                    </div>

                                    <div class="col-span-2">
                                        <p class="text-xs text-base-content/50">Supplier</p>
                                        <p class="text-sm font-medium mt-1 break-words">
                                            {{ $detail->supplier->nama_supplier ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-base-content/50">Harga Satuan</p>
                                        <p class="text-sm font-medium mt-1 break-words">
                                            Rp {{ number_format($detail->harga_satuan ?? 0, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-base-content/50">Total</p>
                                        <p class="text-sm font-semibold text-primary mt-1 break-words">
                                            Rp {{ number_format($detail->total_harga ?? (($detail->jumlah ?? 0) * ($detail->harga_satuan ?? 0)), 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-sm text-base-content/50 py-8">
                                Tidak ada data barang masuk.
                            </p>
                        @endforelse
                    </div>

                </div>
            </div>
        @endif


        {{-- ================================================== --}}
        {{-- BARANG KELUAR --}}
        {{-- ================================================== --}}

        @if (in_array('keluar', $jenis_laporan, true))
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body p-0">

                    <div class="p-4 sm:p-5 border-b border-base-300">
                        <h2 class="text-base sm:text-lg font-semibold">
                            Riwayat Barang Keluar
                        </h2>

                        <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                            Rincian barang yang keluar selama periode laporan.
                        </p>
                    </div>

                    {{-- DESKTOP --}}
                    <div class="hidden md:block p-3 lg:p-5">
                        <div class="rounded-lg border border-base-300 overflow-hidden">
                            <table class="table table-zebra w-full table-fixed">

                                <colgroup>
                                    <col style="width: 7%">
                                    <col style="width: 15%">
                                    <col style="width: 26%">
                                    <col style="width: 14%">
                                    <col style="width: 33%">
                                </colgroup>

                                <thead>
                                    <tr class="bg-base-200 text-xs lg:text-sm">
                                        <th>No.</th>
                                        <th>Tanggal</th>
                                        <th>Nama Barang</th>
                                        <th>Jumlah</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($riwayatKeluar as $detail)
                                        <tr class="text-xs lg:text-sm">
                                            <td>{{ $loop->iteration }}</td>

                                            <td class="whitespace-nowrap">
                                                {{ $detail->tanggal ? \Carbon\Carbon::parse($detail->tanggal)->format('d/m/Y') : '-' }}
                                            </td>

                                            <td class="font-medium whitespace-normal break-words">
                                                {{ $detail->barang->nama_barang ?? '-' }}
                                            </td>

                                            <td class="whitespace-nowrap">
                                                {{ number_format($detail->jumlah ?? 0, 0, ',', '.') }}
                                            </td>

                                            <td class="whitespace-normal break-words">
                                                {{ $detail->keterangan ?? '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-8 text-base-content/50">
                                                Tidak ada data barang keluar.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>

                    {{-- MOBILE --}}
                    <div class="md:hidden p-4 space-y-3">
                        @forelse ($riwayatKeluar as $detail)
                            <div class="border border-base-300 rounded-xl p-4 space-y-3">

                                <div class="flex justify-between items-start gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs text-base-content/50">
                                            Nama Barang
                                        </p>

                                        <h3 class="font-semibold text-sm mt-1 break-words">
                                            {{ $detail->barang->nama_barang ?? '-' }}
                                        </h3>
                                    </div>

                                    <span class="badge badge-primary badge-outline shrink-0">
                                        {{ $loop->iteration }}
                                    </span>
                                </div>

                                <div class="divider my-0"></div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <p class="text-xs text-base-content/50">Tanggal</p>
                                        <p class="text-sm font-medium mt-1">
                                            {{ $detail->tanggal ? \Carbon\Carbon::parse($detail->tanggal)->format('d/m/Y') : '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-base-content/50">Jumlah Keluar</p>
                                        <p class="text-sm font-semibold mt-1">
                                            {{ number_format($detail->jumlah ?? 0, 0, ',', '.') }} unit
                                        </p>
                                    </div>

                                    <div class="col-span-2">
                                        <p class="text-xs text-base-content/50">Keterangan</p>
                                        <p class="text-sm mt-1 break-words">
                                            {{ $detail->keterangan ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-sm text-base-content/50 py-8">
                                Tidak ada data barang keluar.
                            </p>
                        @endforelse
                    </div>

                </div>
            </div>
        @endif


        {{-- ================================================== --}}
        {{-- REKOMENDASI SUPPLIER --}}
        {{-- ================================================== --}}

        @if (in_array('supplier', $jenis_laporan, true))
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body p-0">

                    <div class="p-4 sm:p-5 border-b border-base-300">
                        <h2 class="text-base sm:text-lg font-semibold">
                            Rekomendasi Supplier
                        </h2>

                        <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                            Supplier dengan harga terendah berdasarkan riwayat pembelian pada periode laporan.
                        </p>
                    </div>

                    {{-- DESKTOP --}}
                    <div class="hidden md:block p-3 lg:p-5">
                        <div class="rounded-lg border border-base-300 overflow-hidden">
                            <table class="table table-zebra w-full table-fixed">

                                <colgroup>
                                    <col style="width: 6%">
                                    <col style="width: 21%">
                                    <col style="width: 20%">
                                    <col style="width: 18%">
                                    <col style="width: 20%">
                                    <col style="width: 15%">
                                </colgroup>

                                <thead>
                                    <tr class="bg-base-200 text-xs lg:text-sm">
                                        <th>No.</th>
                                        <th>Nama Barang</th>
                                        <th>Supplier</th>
                                        <th>Harga Terendah</th>
                                        <th>Rata-rata Harga</th>
                                        <th>Terakhir Masuk</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($rekomendasiSupplier as $item)
                                        <tr class="text-xs lg:text-sm">
                                            <td>{{ $loop->iteration }}</td>

                                            <td class="font-medium whitespace-normal break-words">
                                                {{ $item->barang->nama_barang ?? '-' }}
                                            </td>

                                            <td class="whitespace-normal break-words">
                                                {{ $item->supplier->nama_supplier ?? '-' }}
                                            </td>

                                            <td class="whitespace-normal break-words">
                                                Rp {{ number_format($item->harga_terendah ?? 0, 0, ',', '.') }}
                                            </td>

                                            <td class="whitespace-normal break-words">
                                                Rp {{ number_format($item->rata_rata_harga ?? 0, 0, ',', '.') }}
                                            </td>

                                            <td class="whitespace-nowrap">
                                                {{ $item->terakhir_masuk ? \Carbon\Carbon::parse($item->terakhir_masuk)->format('d/m/Y') : '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-8 text-base-content/50">
                                                Tidak ada data rekomendasi supplier.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>

                    {{-- MOBILE --}}
                    <div class="md:hidden p-4 space-y-3">
                        @forelse ($rekomendasiSupplier as $item)
                            <div class="border border-base-300 rounded-xl p-4 space-y-3">

                                <div class="flex justify-between items-start gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs text-base-content/50">
                                            Nama Barang
                                        </p>

                                        <h3 class="font-semibold text-sm mt-1 break-words">
                                            {{ $item->barang->nama_barang ?? '-' }}
                                        </h3>
                                    </div>

                                    <span class="badge badge-primary badge-outline shrink-0">
                                        {{ $loop->iteration }}
                                    </span>
                                </div>

                                <div class="divider my-0"></div>

                                <div>
                                    <p class="text-xs text-base-content/50">
                                        Supplier
                                    </p>

                                    <p class="text-sm font-medium mt-1 break-words">
                                        {{ $item->supplier->nama_supplier ?? '-' }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <p class="text-xs text-base-content/50">
                                            Harga Terendah
                                        </p>

                                        <p class="text-sm font-semibold text-success mt-1 break-words">
                                            Rp {{ number_format($item->harga_terendah ?? 0, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-base-content/50">
                                            Rata-rata Harga
                                        </p>

                                        <p class="text-sm font-medium mt-1 break-words">
                                            Rp {{ number_format($item->rata_rata_harga ?? 0, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="col-span-2">
                                        <p class="text-xs text-base-content/50">
                                            Terakhir Masuk
                                        </p>

                                        <p class="text-sm font-medium mt-1">
                                            {{ $item->terakhir_masuk ? \Carbon\Carbon::parse($item->terakhir_masuk)->format('d/m/Y') : '-' }}
                                        </p>
                                    </div>
                                </div>

                            </div>
                        @empty
                            <p class="text-center text-sm text-base-content/50 py-8">
                                Tidak ada data rekomendasi supplier.
                            </p>
                        @endforelse
                    </div>

                </div>
            </div>
        @endif


        {{-- ================================================== --}}
        {{-- BARANG TERLARIS --}}
        {{-- ================================================== --}}

        @if (in_array('terlaris', $jenis_laporan, true))
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body p-0">

                    <div class="p-4 sm:p-5 border-b border-base-300">
                        <h2 class="text-base sm:text-lg font-semibold">
                            Barang Terlaris
                        </h2>

                        <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                            Daftar barang berdasarkan jumlah barang keluar.
                        </p>
                    </div>

                    {{-- DESKTOP --}}
                    <div class="hidden md:block p-3 lg:p-5">
                        <div class="rounded-lg border border-base-300 overflow-hidden">
                            <table class="table table-zebra w-full table-fixed">

                                <colgroup>
                                    <col style="width: 10%">
                                    <col style="width: 42%">
                                    <col style="width: 24%">
                                    <col style="width: 24%">
                                </colgroup>

                                <thead>
                                    <tr class="bg-base-200 text-xs lg:text-sm">
                                        <th>Rank</th>
                                        <th>Nama Barang</th>
                                        <th>Total Keluar</th>
                                        <th>Jumlah Transaksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($barangTerlaris as $item)
                                        <tr class="text-xs lg:text-sm">
                                            <td>
                                                <span class="badge badge-outline badge-sm">
                                                    {{ $loop->iteration }}
                                                </span>
                                            </td>

                                            <td class="font-medium whitespace-normal break-words">
                                                {{ $item->barang->nama_barang ?? '-' }}
                                            </td>

                                            <td>
                                                {{ number_format($item->total_keluar ?? 0, 0, ',', '.') }}
                                            </td>

                                            <td>
                                                {{ number_format($item->jumlah_transaksi ?? 0, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-8 text-base-content/50">
                                                Tidak ada data barang terlaris.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>

                    {{-- MOBILE --}}
                    <div class="md:hidden p-4 space-y-3">
                        @forelse ($barangTerlaris as $item)
                            <div class="border border-base-300 rounded-xl p-4 space-y-3">

                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs text-base-content/50">
                                            Nama Barang
                                        </p>

                                        <h3 class="font-semibold text-sm mt-1 break-words">
                                            {{ $item->barang->nama_barang ?? '-' }}
                                        </h3>
                                    </div>

                                    <span class="badge badge-primary badge-outline shrink-0">
                                        Rank {{ $loop->iteration }}
                                    </span>
                                </div>

                                <div class="divider my-0"></div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <p class="text-xs text-base-content/50">
                                            Total Keluar
                                        </p>

                                        <p class="text-lg font-bold mt-1">
                                            {{ number_format($item->total_keluar ?? 0, 0, ',', '.') }}
                                        </p>

                                        <p class="text-xs text-base-content/50">Unit</p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-base-content/50">
                                            Jumlah Transaksi
                                        </p>

                                        <p class="text-lg font-bold mt-1">
                                            {{ number_format($item->jumlah_transaksi ?? 0, 0, ',', '.') }}
                                        </p>

                                        <p class="text-xs text-base-content/50">Transaksi</p>
                                    </div>
                                </div>

                            </div>
                        @empty
                            <p class="text-center text-sm text-base-content/50 py-8">
                                Tidak ada data barang terlaris.
                            </p>
                        @endforelse
                    </div>

                </div>
            </div>
        @endif


        {{-- ================================================== --}}
        {{-- DATA STOK --}}
        {{-- ================================================== --}}

        @if (in_array('stok', $jenis_laporan, true))
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body p-0">

                    <div class="p-4 sm:p-5 border-b border-base-300">
                        <h2 class="text-base sm:text-lg font-semibold">
                            Data Stok Barang
                        </h2>

                        <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                            Kondisi stok barang berdasarkan snapshot saat laporan dibuat.
                        </p>
                    </div>

                    {{-- DESKTOP --}}
                    <div class="hidden md:block p-3 lg:p-5">
                        <div class="rounded-lg border border-base-300 overflow-hidden">
                            <table class="table table-zebra w-full table-fixed">

                                <colgroup>
                                    <col style="width: 8%">
                                    <col style="width: 22%">
                                    <col style="width: 45%">
                                    <col style="width: 25%">
                                </colgroup>

                                <thead>
                                    <tr class="bg-base-200 text-xs lg:text-sm">
                                        <th>No.</th>
                                        <th>ID Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Stok Akhir</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($stokAkhir as $barang)
                                        <tr class="text-xs lg:text-sm">
                                            <td>{{ $loop->iteration }}</td>

                                            <td class="whitespace-normal break-all">
                                                {{ $barang->id_barang ?? '-' }}
                                            </td>

                                            <td class="font-medium whitespace-normal break-words">
                                                {{ $barang->nama_barang ?? '-' }}
                                            </td>

                                            <td>
                                                {{ number_format($barang->stok ?? 0, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-8 text-base-content/50">
                                                Tidak ada data stok barang.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>

                    {{-- MOBILE --}}
                    <div class="md:hidden p-4 space-y-3">
                        @forelse ($stokAkhir as $barang)
                            <div class="border border-base-300 rounded-xl p-4">

                                <div class="flex justify-between items-start gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs text-base-content/50">
                                            Nama Barang
                                        </p>

                                        <h3 class="font-semibold text-sm mt-1 break-words">
                                            {{ $barang->nama_barang ?? '-' }}
                                        </h3>

                                        <p class="text-xs text-base-content/50 mt-1 break-all">
                                            ID: {{ $barang->id_barang ?? '-' }}
                                        </p>
                                    </div>

                                    <span class="badge badge-primary badge-outline shrink-0">
                                        {{ $loop->iteration }}
                                    </span>
                                </div>

                                <div class="divider my-2"></div>

                                <div>
                                    <p class="text-xs text-base-content/50">
                                        Stok Akhir
                                    </p>

                                    <p class="text-xl font-bold mt-1">
                                        {{ number_format($barang->stok ?? 0, 0, ',', '.') }}
                                    </p>

                                    <p class="text-xs text-base-content/50">
                                        Unit
                                    </p>
                                </div>

                            </div>
                        @empty
                            <p class="text-center text-sm text-base-content/50 py-8">
                                Tidak ada data stok barang.
                            </p>
                        @endforelse
                    </div>

                </div>
            </div>
        @endif


        {{-- FOOTER --}}
        <div class="border-t border-base-300 pt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <p class="text-xs text-base-content/50 leading-relaxed">
                Data yang ditampilkan merupakan salinan laporan ketika arsip disimpan.
            </p>

            <a href="{{ route('laporan.arsip.cetak', $laporan->id_laporan) }}"
                target="_blank"
                class="btn btn-primary btn-sm w-full sm:w-auto gap-2">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 14h12v7H6z"/>
                </svg>

                Cetak Laporan
            </a>
        </div>

    </div>
</x-layout>