<x-layout>
    <div class="space-y-5 sm:space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-base-content">
                    Arsip Laporan
                </h1>
                <p class="text-sm text-base-content/60 mt-1">
                    Daftar laporan persediaan barang yang telah disimpan oleh bagian Gudang.
                </p>
            </div>

            <div class="flex items-center gap-2 text-sm text-base-content/60">
                <span class="badge badge-info badge-outline">Pemilik</span>
                <span>{{ now()->translatedFormat('d F Y') }}</span>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">

            {{-- TOTAL ARSIP --}}
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body flex-row items-center justify-between p-4 sm:p-5">
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm text-base-content/60">
                            Total Arsip Laporan
                        </p>

                        <h2 class="text-2xl sm:text-3xl font-bold mt-2">
                            {{ $daftarArsip->count() }}
                        </h2>

                        <p class="text-xs text-base-content/50 mt-1">
                            Laporan tersimpan
                        </p>
                    </div>

                    <div class="rounded-xl bg-primary/10 p-3 sm:p-4 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6 sm:w-7 sm:h-7 text-primary"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 3.75h7.5L19 8.25v12A1.75 1.75 0 0 1 17.25 22h-10.5A1.75 1.75 0 0 1 5 20.25V5.5A1.75 1.75 0 0 1 6.75 3.75Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14 3.75v4.5h5M8 13h8M8 17h8"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- ARSIP TERBARU --}}
            <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body flex-row items-center justify-between p-4 sm:p-5">
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm text-base-content/60">
                            Arsip Terbaru
                        </p>

                        <h2 class="text-base sm:text-lg font-bold mt-2">
                            @if ($daftarArsip->isNotEmpty())
                                {{ $daftarArsip->first()->created_at?->translatedFormat('d F Y') ?? '-' }}
                            @else
                                Belum tersedia
                            @endif
                        </h2>

                        <p class="text-xs text-base-content/50 mt-1">
                            Tanggal penyimpanan terakhir
                        </p>
                    </div>

                    <div class="rounded-xl bg-success/10 p-3 sm:p-4 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6 sm:w-7 sm:h-7 text-success"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4l2.5 2.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- DAFTAR LAPORAN --}}
        <div class="card bg-base-100 border border-base-300 shadow-sm">
            <div class="card-body p-0">

                {{-- JUDUL --}}
                <div class="p-4 sm:p-5 border-b border-base-300">
                    <h2 class="font-semibold text-base sm:text-lg">
                        Daftar Laporan Tersimpan
                    </h2>

                    <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                        Pilih laporan untuk melihat informasi lebih lengkap.
                    </p>
                </div>

                {{-- PENCARIAN --}}
                <div class="px-4 sm:px-5 pt-4 sm:pt-5">
                    <label class="input input-bordered flex items-center gap-2 w-full sm:max-w-md">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 opacity-60 shrink-0"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="m16 16 4 4"/>
                        </svg>

                        <input
                            type="search"
                            id="searchArsip"
                            class="grow min-w-0"
                            placeholder="Cari nama laporan atau pembuat..."
                        />
                    </label>
                </div>

                {{-- TAMPILAN DESKTOP DAN TABLET --}}
                <div class="hidden md:block p-4 sm:p-5">

                    <div class="rounded-lg border border-base-300 overflow-hidden">
                        <table class="table table-zebra w-full table-fixed">

                            <colgroup>
                                <col style="width: 6%">
                                <col style="width: 25%">
                                <col style="width: 16%">
                                <col style="width: 18%">
                                <col style="width: 21%">
                                <col style="width: 14%">
                            </colgroup>

                            <thead>
                                <tr class="text-xs lg:text-sm bg-base-200">
                                    <th class="text-center">No.</th>
                                    <th>Nama Laporan</th>
                                    <th>Periode</th>
                                    <th>Dibuat Oleh</th>
                                    <th>Tanggal Disimpan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="tabelArsip">

                                @forelse ($daftarArsip as $arsip)
                                    <tr class="baris-arsip text-xs lg:text-sm">

                                        <td class="text-center">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="align-middle">
                                            <div class="font-medium text-base-content whitespace-normal break-words">
                                                {{ $arsip->nama_laporan }}
                                            </div>

                                            <div class="text-[10px] lg:text-xs text-base-content/50 mt-1 break-all">
                                                ID: {{ $arsip->id_laporan }}
                                            </div>
                                        </td>

                                        <td class="align-middle">
                                            <span class="badge badge-ghost badge-sm whitespace-nowrap text-[10px] lg:text-xs">
                                                {{ \Carbon\Carbon::createFromDate(
                                                    $arsip->tahun,
                                                    $arsip->bulan,
                                                    1
                                                )->translatedFormat('F Y') }}
                                            </span>
                                        </td>

                                        <td class="align-middle">
                                            <span class="whitespace-normal break-words">
                                                {{ $arsip->pengguna?->nama_lengkap ?? '-' }}
                                            </span>
                                        </td>

                                        <td class="align-middle">
                                            <div class="whitespace-nowrap">
                                                {{ $arsip->created_at?->translatedFormat('d F Y') ?? '-' }}
                                            </div>

                                            <div class="text-[10px] lg:text-xs text-base-content/50 mt-1">
                                                {{ $arsip->created_at?->format('H:i') ?? '-' }}
                                            </div>
                                        </td>

                                        <td class="align-middle">
                                            <div class="flex justify-center">
                                                <a
                                                    href="{{ route('laporan.arsip.show', $arsip->id_laporan) }}"
                                                    class="btn btn-primary btn-xs lg:btn-sm gap-1 whitespace-nowrap"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="w-3.5 h-3.5"
                                                        fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                                                        <circle cx="12" cy="12" r="3"/>
                                                    </svg>
                                                    Detail
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-12">
                                            <div class="flex flex-col items-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="w-12 h-12 text-base-content/30"
                                                    fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M7 3.75h7.5L19 8.25v12A1.75 1.75 0 0 1 17.25 22h-10.5A1.75 1.75 0 0 1 5 20.25V5.5A1.75 1.75 0 0 1 6.75 3.75Z"/>
                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M8 13h8M8 17h8"/>
                                                </svg>

                                                <p class="font-medium">
                                                    Belum Ada Arsip Laporan
                                                </p>

                                                <p class="text-sm text-base-content/50">
                                                    Laporan yang disimpan oleh Gudang akan muncul di halaman ini.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse

                                <tr id="hasilPencarianKosongDesktop" class="hidden">
                                    <td colspan="6" class="text-center py-8 text-base-content/50">
                                        Laporan yang dicari tidak ditemukan.
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAMPILAN MOBILE --}}
                <div class="md:hidden p-4 space-y-3" id="daftarArsipMobile">

                    @forelse ($daftarArsip as $arsip)
                        <div class="baris-arsip-mobile border border-base-300 rounded-xl p-4 space-y-3">

                            {{-- NAMA DAN ID --}}
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-sm text-base-content break-words">
                                        {{ $arsip->nama_laporan }}
                                    </h3>

                                    <p class="text-xs text-base-content/50 mt-1 break-all">
                                        ID: {{ $arsip->id_laporan }}
                                    </p>
                                </div>

                                <span class="badge badge-primary badge-outline shrink-0">
                                    {{ $loop->iteration }}
                                </span>
                            </div>

                            <div class="divider my-0"></div>

                            {{-- INFORMASI LAPORAN --}}
                            <div class="grid grid-cols-2 gap-4">

                                <div class="min-w-0">
                                    <p class="text-xs text-base-content/50 mb-1">
                                        Periode
                                    </p>

                                    <p class="text-sm font-medium">
                                        {{ \Carbon\Carbon::createFromDate(
                                            $arsip->tahun,
                                            $arsip->bulan,
                                            1
                                        )->translatedFormat('F Y') }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-xs text-base-content/50 mb-1">
                                        Dibuat Oleh
                                    </p>

                                    <p class="text-sm font-medium break-words">
                                        {{ $arsip->pengguna?->nama_lengkap ?? '-' }}
                                    </p>
                                </div>

                                <div class="col-span-2">
                                    <p class="text-xs text-base-content/50 mb-1">
                                        Tanggal Disimpan
                                    </p>

                                    <p class="text-sm font-medium">
                                        {{ $arsip->created_at?->translatedFormat('d F Y') ?? '-' }}

                                        <span class="text-base-content/50 font-normal">
                                            · {{ $arsip->created_at?->format('H:i') ?? '-' }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            {{-- TOMBOL DETAIL --}}
                            <a
                                href="{{ route('laporan.arsip.show', $arsip->id_laporan) }}"
                                class="btn btn-primary btn-sm w-full gap-2"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                                Lihat Detail Laporan
                            </a>
                        </div>

                    @empty
                        <div class="flex flex-col items-center text-center py-10 gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-12 h-12 text-base-content/30"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M7 3.75h7.5L19 8.25v12A1.75 1.75 0 0 1 17.25 22h-10.5A1.75 1.75 0 0 1 5 20.25V5.5A1.75 1.75 0 0 1 6.75 3.75Z"/>
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8 13h8M8 17h8"/>
                            </svg>

                            <p class="font-medium">
                                Belum Ada Arsip Laporan
                            </p>

                            <p class="text-xs text-base-content/50">
                                Laporan yang disimpan oleh Gudang akan muncul di halaman ini.
                            </p>
                        </div>
                    @endforelse

                    <div id="hasilPencarianKosongMobile"
                        class="hidden text-center py-8 text-sm text-base-content/50">
                        Laporan yang dicari tidak ditemukan.
                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="px-4 sm:px-5 pb-4 sm:pb-5 text-xs text-base-content/50">
                    Menampilkan {{ $daftarArsip->count() }} arsip laporan.
                </div>

            </div>
        </div>
    </div>

    {{-- PENCARIAN RESPONSIF --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('searchArsip');

            const barisDesktop = document.querySelectorAll('.baris-arsip');
            const barisMobile = document.querySelectorAll('.baris-arsip-mobile');

            const kosongDesktop = document.getElementById('hasilPencarianKosongDesktop');
            const kosongMobile = document.getElementById('hasilPencarianKosongMobile');

            if (!input) return;

            input.addEventListener('input', function () {
                const kataKunci = this.value.toLowerCase().trim();

                let jumlahDesktop = 0;
                let jumlahMobile = 0;

                barisDesktop.forEach(function (row) {
                    const cocok = row.textContent
                        .toLowerCase()
                        .includes(kataKunci);

                    row.style.display = cocok ? '' : 'none';

                    if (cocok) jumlahDesktop++;
                });

                barisMobile.forEach(function (card) {
                    const cocok = card.textContent
                        .toLowerCase()
                        .includes(kataKunci);

                    card.style.display = cocok ? '' : 'none';

                    if (cocok) jumlahMobile++;
                });

                if (kosongDesktop) {
                    kosongDesktop.classList.toggle(
                        'hidden',
                        jumlahDesktop > 0 || barisDesktop.length === 0
                    );
                }

                if (kosongMobile) {
                    kosongMobile.classList.toggle(
                        'hidden',
                        jumlahMobile > 0 || barisMobile.length === 0
                    );
                }
            });
        });
    </script>
</x-layout>