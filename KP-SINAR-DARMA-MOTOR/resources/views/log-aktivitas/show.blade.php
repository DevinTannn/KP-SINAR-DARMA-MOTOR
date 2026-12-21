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
            'generate', 'cetak' => 'bg-secondary/10 text-secondary',
            default => 'bg-base-200 text-base-content',
        };

        $labelAktivitas = match ($aktivitas) {
            'create' => 'Menambahkan',
            'update' => 'Mengubah',
            'delete' => 'Menghapus',
            'login' => 'Login',
            'logout' => 'Logout',
            'generate' => 'Membuat Laporan',
            'cetak' => 'Mencetak',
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
            'tanggal_masuk' => 'Tanggal Barang Masuk',
            'tanggal_keluar' => 'Tanggal Barang Keluar',

            'keterangan' => 'Keterangan',
            'jumlah' => 'Jumlah',
            'stok' => 'Stok',

            'merek' => 'Merek',
            'kategori' => 'Kategori',
            'harga' => 'Harga',
            'harga_beli' => 'Harga Beli',
            'harga_jual' => 'Harga Jual',

            'nomor_telp' => 'Nomor Telepon',
            'no_telp' => 'Nomor Telepon',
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
            'remember_token',
            'password',
            'password_confirmation',
            'details',
            'barang',
            'pengguna',
        ];

        /*
        |--------------------------------------------------------------------------
        | Fungsi Normalisasi Data
        |--------------------------------------------------------------------------
        */

        $normalisasiData = function ($data) {
            if ($data instanceof \Illuminate\Support\Collection) {
                return $data->toArray();
            }

            if (is_object($data)) {
                return (array) $data;
            }

            if (is_string($data)) {
                $decoded = json_decode($data, true);

                if (json_last_error() === JSON_ERROR_NONE) {
                    return $decoded;
                }
            }

            return $data;
        };

        /*
        |--------------------------------------------------------------------------
        | Fungsi Mengubah Data Menjadi Informasi
        |--------------------------------------------------------------------------
        */

        $ambilInformasi = function ($data) use (
            $labelField,
            $fieldDiabaikan,
            $normalisasiData
        ) {
            $data = $normalisasiData($data);

            if (!is_array($data)) {
                return [];
            }

            $hasil = [];

            foreach ($data as $key => $value) {

                if (!is_string($key)) {
                    continue;
                }

                if (in_array($key, $fieldDiabaikan, true)) {
                    continue;
                }

                if (str_starts_with($key, 'id_')) {
                    continue;
                }

                if (!isset($labelField[$key])) {
                    continue;
                }

                if (is_array($value) || is_object($value)) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Format Tanggal
                |--------------------------------------------------------------------------
                */

                if (
                    str_contains($key, 'tanggal')
                    && !empty($value)
                ) {
                    try {
                        $value = \Carbon\Carbon::parse($value)
                            ->translatedFormat('d F Y');
                    } catch (\Exception $e) {
                        $value = '-';
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Format Status Akun
                |--------------------------------------------------------------------------
                */

                if ($key === 'is_active') {
                    $value = $value ? 'Aktif' : 'Tidak Aktif';
                }

                /*
                |--------------------------------------------------------------------------
                | Format Harga
                |--------------------------------------------------------------------------
                */

                if (
                    in_array($key, ['harga', 'harga_beli', 'harga_jual'], true)
                    && is_numeric($value)
                ) {
                    $value = 'Rp ' . number_format(
                        (float) $value,
                        0,
                        ',',
                        '.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Format Nilai Kosong
                |--------------------------------------------------------------------------
                */

                if ($value === null || $value === '') {
                    $value = '-';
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

        $ambilDetailBarang = function ($data) use ($normalisasiData) {

            $data = $normalisasiData($data);

            if (!is_array($data)) {
                return [];
            }

            $details = $normalisasiData($data['details'] ?? []);

            if (!is_array($details)) {
                return [];
            }

            $hasil = [];

            foreach ($details as $detail) {

                $detail = $normalisasiData($detail);

                if (!is_array($detail)) {
                    continue;
                }

                $barang = $normalisasiData($detail['barang'] ?? []);

                if (!is_array($barang)) {
                    $barang = [];
                }

                $hasil[] = [
                    'nama' => $barang['nama_barang']
                        ?? $detail['nama_barang']
                        ?? 'Barang tidak diketahui',

                    'merek' => $barang['merek']
                        ?? $detail['merek']
                        ?? null,

                    'kategori' => $barang['kategori']
                        ?? $detail['kategori']
                        ?? null,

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

        /*
        |--------------------------------------------------------------------------
        | Format Waktu WIB
        |--------------------------------------------------------------------------
        */

        $waktuAktivitas = $log->created_at
            ? $log->created_at->copy()
                ->timezone('Asia/Jakarta')
                ->translatedFormat('d F Y, H:i')
            : '-';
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
                            Log #{{ $log->id_log }}
                        </span>

                    </div>

                    <h2 class="mt-2 break-words text-base font-bold text-base-content">
                        {{ $log->deskripsi ?: 'Tidak ada deskripsi aktivitas.' }}
                    </h2>

                    <p class="mt-1 text-xs text-base-content/50">
                        {{ $waktuAktivitas }} WIB
                    </p>

                </div>

            </div>

            <div class="mt-4 grid grid-cols-2 gap-3 border-t border-base-300 pt-4">

                <div class="min-w-0">

                    <p class="text-[11px] font-medium text-base-content/50">
                        Nama Pengguna
                    </p>

                    <p class="mt-1 break-words text-sm font-semibold text-base-content">
                        {{ $log->pengguna?->nama_lengkap ?? 'Pengguna tidak ditemukan' }}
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

            const pilihLama = tipe === 'lama';

            panelLama.classList.toggle('hidden', !pilihLama);
            panelBaru.classList.toggle('hidden', pilihLama);

            tabLama.classList.toggle('bg-base-100', pilihLama);
            tabLama.classList.toggle('text-base-content', pilihLama);
            tabLama.classList.toggle('shadow-sm', pilihLama);
            tabLama.classList.toggle('text-base-content/60', !pilihLama);

            tabBaru.classList.toggle('bg-base-100', !pilihLama);
            tabBaru.classList.toggle('text-base-content', !pilihLama);
            tabBaru.classList.toggle('shadow-sm', !pilihLama);
            tabBaru.classList.toggle('text-base-content/60', pilihLama);
        }
    </script>

</x-layout>