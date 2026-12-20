<x-layout>
    @php
        /*
        |--------------------------------------------------------------------------
        | Informasi Aktivitas
        |--------------------------------------------------------------------------
        */

        $aktivitas = strtolower($log->aktivitas ?? '');

        $warnaAktivitas = match ($aktivitas) {
            'create' => 'bg-success/10 text-success',
            'update' => 'bg-info/10 text-info',
            'delete' => 'bg-error/10 text-error',
            'login' => 'bg-primary/10 text-primary',
            'logout' => 'bg-warning/10 text-warning',
            default => 'bg-base-200 text-base-content',
        };

        $labelAktivitas = match ($aktivitas) {
            'create' => 'Menambahkan',
            'update' => 'Mengubah',
            'delete' => 'Menghapus',
            'login' => 'Login',
            'logout' => 'Logout',
            default => ucfirst($log->aktivitas ?? 'Aktivitas'),
        };

        /*
        |--------------------------------------------------------------------------
        | Data Log
        |--------------------------------------------------------------------------
        */

        $dataLama = $log->data_lama;
        $dataBaru = $log->data_baru;

        /*
        |--------------------------------------------------------------------------
        | Label Field Database
        |--------------------------------------------------------------------------
        */

        $labelField = [
            'id_barang_masuk' => 'Kode Transaksi',
            'id_barang_keluar' => 'Kode Transaksi',
            'id_barang' => 'Kode Barang',
            'id_supplier' => 'Kode Supplier',
            'id_pengguna' => 'Kode Pengguna',

            'nama_barang' => 'Nama Barang',
            'nama_supplier' => 'Nama Supplier',
            'nama_lengkap' => 'Nama Pengguna',
            'username' => 'Username',

            'tanggal' => 'Tanggal Transaksi',
            'keterangan' => 'Keterangan',
            'jumlah' => 'Jumlah',
            'stok' => 'Stok',

            'merek' => 'Merek',
            'kategori' => 'Kategori',
            'harga' => 'Harga',
            'harga_beli' => 'Harga Beli',
            'harga_jual' => 'Harga Jual',

            'nomor_telp' => 'Nomor Telepon',
            'alamat' => 'Alamat',
            'role' => 'Hak Akses',
            'is_active' => 'Status Akun',
        ];

        /*
        |--------------------------------------------------------------------------
        | Field yang Tidak Ditampilkan
        |--------------------------------------------------------------------------
        */

        $fieldDiabaikan = [
            'created_at',
            'updated_at',
            'deleted_at',
            'details',
            'barang',
            'pengguna',
        ];

        /*
        |--------------------------------------------------------------------------
        | Fungsi Mengubah Data Menjadi Informasi
        |--------------------------------------------------------------------------
        */

        $ambilInformasi = function ($data) use (
            $labelField,
            $fieldDiabaikan
        ) {
            if ($data instanceof \Illuminate\Support\Collection) {
                $data = $data->toArray();
            }

            if (is_object($data)) {
                $data = (array) $data;
            }

            if (!is_array($data)) {
                return [];
            }

            $hasil = [];

            foreach ($data as $key => $value) {

                // Abaikan field teknis.
                if (in_array($key, $fieldDiabaikan)) {
                    continue;
                }

                // Abaikan ID internal.
                if (str_starts_with($key, 'id_')) {
                    continue;
                }

                // Abaikan data relasi dan struktur bertingkat.
                if (is_array($value) || is_object($value)) {
                    continue;
                }

                // Hanya tampilkan field yang memiliki label.
                if (!isset($labelField[$key])) {
                    continue;
                }

                // Format tanggal.
                if ($key === 'tanggal' && !empty($value)) {
                    try {
                        $value = \Carbon\Carbon::parse($value)
                            ->translatedFormat('d F Y');
                    } catch (\Exception $e) {
                        $value = '-';
                    }
                }

                // Format status akun.
                if ($key === 'is_active') {
                    $value = $value ? 'Aktif' : 'Tidak Aktif';
                }

                // Format nilai kosong.
                if ($value === null || $value === '') {
                    $value = '-';
                }

                // Format harga.
                if (
                    in_array($key, ['harga', 'harga_beli', 'harga_jual'])
                    && is_numeric($value)
                ) {
                    $value = 'Rp ' . number_format(
                        (float) $value,
                        0,
                        ',',
                        '.'
                    );
                }

                $hasil[] = [
                    'label' => $labelField[$key],
                    'value' => $value,
                ];
            }

            return $hasil;
        };

        /*
        |--------------------------------------------------------------------------
        | Fungsi Mengambil Daftar Barang Transaksi
        |--------------------------------------------------------------------------
        */

        $ambilDetailBarang = function ($data) {

            if ($data instanceof \Illuminate\Support\Collection) {
                $data = $data->toArray();
            }

            if (is_object($data)) {
                $data = (array) $data;
            }

            if (!is_array($data)) {
                return [];
            }

            $details = $data['details'] ?? [];

            if ($details instanceof \Illuminate\Support\Collection) {
                $details = $details->toArray();
            }

            if (!is_array($details)) {
                return [];
            }

            $hasil = [];

            foreach ($details as $detail) {

                if (is_object($detail)) {
                    $detail = (array) $detail;
                }

                if (!is_array($detail)) {
                    continue;
                }

                $barang = $detail['barang'] ?? [];

                if (is_object($barang)) {
                    $barang = (array) $barang;
                }

                if (!is_array($barang)) {
                    $barang = [];
                }

                $hasil[] = [
                    'nama' => $barang['nama_barang'] ?? 'Barang tidak diketahui',
                    'merek' => $barang['merek'] ?? null,
                    'kategori' => $barang['kategori'] ?? null,
                    'jumlah' => $detail['jumlah'] ?? 0,
                ];
            }

            return $hasil;
        };

        /*
        |--------------------------------------------------------------------------
        | Menyiapkan Data Sebelum dan Sesudah
        |--------------------------------------------------------------------------
        */

        $informasiLama = $ambilInformasi($dataLama);
        $informasiBaru = $ambilInformasi($dataBaru);

        $barangLama = $ambilDetailBarang($dataLama);
        $barangBaru = $ambilDetailBarang($dataBaru);
    @endphp

    <div class="space-y-4 sm:space-y-5">

        {{-- HEADER --}}
        <div class="flex items-center justify-between gap-3">

            <div class="min-w-0">

                <div class="flex items-center gap-2">

                    <a href="{{ route('log-aktivitas.index') }}"
                       class="btn btn-ghost btn-sm btn-square shrink-0"
                       aria-label="Kembali">

                        <svg class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="m15 18-6-6 6-6"/>

                        </svg>

                    </a>

                    <h1 class="truncate text-xl font-bold sm:text-2xl">
                        Detail Log Aktivitas
                    </h1>

                </div>

                <p class="ml-11 mt-1 text-xs text-base-content/60 sm:text-sm">
                    Informasi lengkap aktivitas pengguna.
                </p>

            </div>

            <a href="{{ route('log-aktivitas.index') }}"
               class="btn btn-outline btn-sm hidden shrink-0 sm:inline-flex">
                Kembali
            </a>

        </div>


        {{-- RINGKASAN AKTIVITAS --}}
        <div class="rounded-2xl border border-base-300 bg-base-100 p-4 shadow-sm sm:p-5">

            <div class="flex items-start gap-3">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">

                    <svg class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>

                    </svg>

                </div>

                <div class="min-w-0 flex-1">

                    <div class="flex flex-wrap items-center gap-2">

                        <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $warnaAktivitas }}">
                            {{ $labelAktivitas }}
                        </span>

                        <span class="text-[11px] text-base-content/50">
                            Log #{{ $log->id }}
                        </span>

                    </div>

                    <h2 class="mt-2 break-words text-base font-bold text-base-content">
                        {{ $log->deskripsi ?: 'Tidak ada deskripsi aktivitas.' }}
                    </h2>

                    <p class="mt-1 text-xs text-base-content/50">
                        {{ $log->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                    </p>

                </div>

            </div>

            <div class="mt-4 grid grid-cols-2 gap-3 border-t border-base-300 pt-4">

                <div class="min-w-0">

                    <p class="text-[11px] font-medium text-base-content/50">
                        Nama Pengguna
                    </p>

                    <p class="mt-1 truncate text-sm font-semibold text-base-content">
                        {{ $log->pengguna->nama_lengkap ?? 'Pengguna tidak ditemukan' }}
                    </p>

                </div>

                <div class="min-w-0">

                    <p class="text-[11px] font-medium text-base-content/50">
                        Modul
                    </p>

                    <p class="mt-1 truncate text-sm font-semibold text-base-content">
                        {{ $log->modul ?: '-' }}
                    </p>

                </div>

            </div>

        </div>


        {{-- PERBANDINGAN DATA --}}
        <div class="rounded-2xl border border-base-300 bg-base-100 p-4 shadow-sm sm:p-5">

            <div class="mb-4">

                <h2 class="text-base font-bold text-base-content sm:text-lg">
                    Detail Perubahan Data
                </h2>

                <p class="mt-1 text-xs text-base-content/60">
                    Informasi data sebelum dan sesudah aktivitas.
                </p>

            </div>


            {{-- NAVIGASI TAB --}}
            <div class="grid grid-cols-2 gap-2 rounded-xl bg-base-200 p-1">

                <button
                    type="button"
                    id="tab-lama"
                    onclick="tampilkanData('lama')"
                    class="rounded-lg bg-base-100 px-3 py-2 text-xs font-semibold text-base-content shadow-sm transition"
                >
                    Data Sebelum
                </button>

                <button
                    type="button"
                    id="tab-baru"
                    onclick="tampilkanData('baru')"
                    class="rounded-lg px-3 py-2 text-xs font-semibold text-base-content/60 transition"
                >
                    Data Sesudah
                </button>

            </div>


            {{-- PANEL DATA SEBELUM --}}
            <div id="panel-lama" class="mt-4 space-y-4">

                <div class="flex items-center justify-between gap-2">

                    <div>
                        <p class="text-sm font-semibold">
                            Data Sebelum Perubahan
                        </p>

                        <p class="text-[11px] text-base-content/50">
                            Kondisi data sebelum aktivitas dilakukan.
                        </p>
                    </div>

                    <span class="badge badge-ghost badge-sm shrink-0">
                        Sebelum
                    </span>

                </div>


                {{-- INFORMASI UTAMA --}}
                @if(count($informasiLama))

                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

                        @foreach($informasiLama as $item)

                            <div class="min-w-0 rounded-xl border border-base-300 p-3">

                                <p class="text-xs text-base-content/50">
                                    {{ $item['label'] }}
                                </p>

                                <p class="mt-1 break-words text-sm font-semibold text-base-content">
                                    {{ $item['value'] }}
                                </p>

                            </div>

                        @endforeach

                    </div>

                @endif


                {{-- DAFTAR BARANG --}}
                @if(count($barangLama))

                    <div class="space-y-2">

                        <p class="text-sm font-semibold">
                            Daftar Barang
                        </p>

                        @foreach($barangLama as $barang)

                            <div class="rounded-xl border border-base-300 p-3">

                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <p class="break-words text-sm font-semibold">
                                            {{ $barang['nama'] }}
                                        </p>

                                        <p class="mt-1 text-xs text-base-content/50">

                                            {{ $barang['merek'] ?? '-' }}

                                            @if($barang['kategori'])
                                                · {{ $barang['kategori'] }}
                                            @endif

                                        </p>

                                    </div>

                                    <span class="badge badge-ghost shrink-0">
                                        {{ $barang['jumlah'] }} Unit
                                    </span>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @endif


                {{-- KOSONG --}}
                @if(!count($informasiLama) && !count($barangLama))

                    <div class="rounded-xl border border-dashed border-base-300 px-4 py-8 text-center">

                        <svg class="mx-auto h-8 w-8 text-base-content/30"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.5">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8 7h8m-8 4h8m-8 4h4m-7 5h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>

                        </svg>

                        <p class="mt-2 text-sm font-medium text-base-content/60">
                            Tidak ada data sebelumnya.
                        </p>

                    </div>

                @endif

            </div>


            {{-- PANEL DATA SESUDAH --}}
            <div id="panel-baru" class="mt-4 hidden space-y-4">

                <div class="flex items-center justify-between gap-2">

                    <div>
                        <p class="text-sm font-semibold">
                            Data Setelah Perubahan
                        </p>

                        <p class="text-[11px] text-base-content/50">
                            Kondisi data setelah aktivitas dilakukan.
                        </p>
                    </div>

                    <span class="badge badge-ghost badge-sm shrink-0">
                        Sesudah
                    </span>

                </div>


                {{-- INFORMASI UTAMA --}}
                @if(count($informasiBaru))

                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

                        @foreach($informasiBaru as $item)

                            <div class="min-w-0 rounded-xl border border-base-300 p-3">

                                <p class="text-xs text-base-content/50">
                                    {{ $item['label'] }}
                                </p>

                                <p class="mt-1 break-words text-sm font-semibold text-base-content">
                                    {{ $item['value'] }}
                                </p>

                            </div>

                        @endforeach

                    </div>

                @endif


                {{-- DAFTAR BARANG --}}
                @if(count($barangBaru))

                    <div class="space-y-2">

                        <p class="text-sm font-semibold">
                            Daftar Barang
                        </p>

                        @foreach($barangBaru as $barang)

                            <div class="rounded-xl border border-base-300 p-3">

                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <p class="break-words text-sm font-semibold">
                                            {{ $barang['nama'] }}
                                        </p>

                                        <p class="mt-1 text-xs text-base-content/50">

                                            {{ $barang['merek'] ?? '-' }}

                                            @if($barang['kategori'])
                                                · {{ $barang['kategori'] }}
                                            @endif

                                        </p>

                                    </div>

                                    <span class="badge badge-ghost shrink-0">
                                        {{ $barang['jumlah'] }} Unit
                                    </span>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @endif


                {{-- KOSONG --}}
                @if(!count($informasiBaru) && !count($barangBaru))

                    <div class="rounded-xl border border-dashed border-base-300 px-4 py-8 text-center">

                        <svg class="mx-auto h-8 w-8 text-base-content/30"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.5">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8 7h8m-8 4h8m-8 4h4m-7 5h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>

                        </svg>

                        <p class="mt-2 text-sm font-medium text-base-content/60">
                            Tidak ada data setelahnya.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- SCRIPT TAB --}}
    <script>
        function tampilkanData(tipe) {
            const panelLama = document.getElementById('panel-lama');
            const panelBaru = document.getElementById('panel-baru');

            const tabLama = document.getElementById('tab-lama');
            const tabBaru = document.getElementById('tab-baru');

            if (!panelLama || !panelBaru || !tabLama || !tabBaru) {
                return;
            }

            if (tipe === 'lama') {

                panelLama.classList.remove('hidden');
                panelBaru.classList.add('hidden');

                tabLama.classList.add(
                    'bg-base-100',
                    'text-base-content',
                    'shadow-sm'
                );

                tabLama.classList.remove('text-base-content/60');

                tabBaru.classList.remove(
                    'bg-base-100',
                    'text-base-content',
                    'shadow-sm'
                );

                tabBaru.classList.add('text-base-content/60');

            } else {

                panelBaru.classList.remove('hidden');
                panelLama.classList.add('hidden');

                tabBaru.classList.add(
                    'bg-base-100',
                    'text-base-content',
                    'shadow-sm'
                );

                tabBaru.classList.remove('text-base-content/60');

                tabLama.classList.remove(
                    'bg-base-100',
                    'text-base-content',
                    'shadow-sm'
                );

                tabLama.classList.add('text-base-content/60');

            }
        }
    </script>

</x-layout>