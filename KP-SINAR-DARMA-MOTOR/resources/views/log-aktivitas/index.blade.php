<x-layout>
    <style>
        .log-card {
            background: hsl(var(--b1));
            border: 1px solid hsl(var(--b3));
            border-radius: 14px;
            overflow: hidden;
        }

        .log-mobile-list {
            display: none;
        }

        .log-mobile-item {
            background: hsl(var(--b1));
            border: 1px solid hsl(var(--b3));
            border-radius: 12px;
            padding: 14px;
        }

        .log-label {
            color: hsl(var(--bc) / 0.55);
            font-size: 11px;
            font-weight: 600;
        }

        .log-value {
            color: hsl(var(--bc));
            font-size: 13px;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .log-icon-box {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .log-detail-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 8px;
            background: hsl(var(--p) / 0.1);
            color: hsl(var(--p));
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .log-detail-button:hover {
            background: hsl(var(--p) / 0.18);
        }

        .log-filter-summary {
            list-style: none;
        }

        .log-filter-summary::-webkit-details-marker {
            display: none;
        }

        .log-filter-summary {
            cursor: pointer;
        }

        @media (max-width: 640px) {
            .log-desktop-table {
                display: none;
            }

            .log-mobile-list {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }

            .log-mobile-item {
                padding: 12px;
            }
        }
    </style>

    @php
        $filterAktif = request()->filled('pengguna')
            || request()->filled('aktivitas')
            || request()->filled('modul')
            || request()->filled('tanggal');

        $formatAktivitas = function ($aktivitas) {
            return match (strtolower($aktivitas ?? '')) {
                'create' => 'Menambahkan',
                'update' => 'Mengubah',
                'delete' => 'Menghapus',
                'login' => 'Login',
                'logout' => 'Logout',
                default => $aktivitas ?? 'Tidak diketahui',
            };
        };

        $warnaAktivitas = function ($aktivitas) {
            return match (strtolower($aktivitas ?? '')) {
                'create' => 'bg-success/10 text-success',
                'update' => 'bg-info/10 text-info',
                'delete' => 'bg-error/10 text-error',
                'login' => 'bg-primary/10 text-primary',
                'logout' => 'bg-warning/10 text-warning',
                default => 'bg-base-200 text-base-content',
            };
        };

        $ikonAktivitas = function ($aktivitas) {
            return match (strtolower($aktivitas ?? '')) {
                'create' => 'plus',
                'update' => 'edit',
                'delete' => 'trash',
                'login' => 'log-in',
                'logout' => 'log-out',
                default => 'activity',
            };
        };
    @endphp

    <div class="space-y-5">

        {{-- HEADER --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-xl font-bold text-base-content sm:text-2xl">
                    Log Aktivitas
                </h1>

                <p class="mt-1 text-sm text-base-content/60">
                    Riwayat aktivitas pengguna dalam sistem.
                </p>
            </div>

            <div class="flex items-center gap-2 text-xs text-base-content/60">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>

                <span>
                    {{ now()->translatedFormat('d F Y') }}
                </span>
            </div>

        </div>

        {{-- FILTER --}}
        <div class="log-card">

            <details class="group" {{ $filterAktif ? 'open' : '' }}>

                <summary class="log-filter-summary flex items-center justify-between gap-3 p-4 sm:p-5">

                    <div class="flex min-w-0 items-center gap-3">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 5h16M7 12h10m-7 7h4"/>
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <h2 class="text-sm font-bold text-base-content">
                                Filter Log Aktivitas
                            </h2>

                            <p class="text-xs text-base-content/60">
                                Cari berdasarkan pengguna, aktivitas, atau tanggal.
                            </p>
                        </div>

                    </div>

                    <div class="flex shrink-0 items-center gap-2">

                        @if($filterAktif)
                            <span class="rounded-full bg-primary/10 px-2 py-1 text-[10px] font-semibold text-primary">
                                Filter Aktif
                            </span>
                        @endif

                        <svg class="h-5 w-5 text-base-content/60 transition-transform group-open:rotate-180"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m6 9 6 6 6-6"/>
                        </svg>

                    </div>

                </summary>

                <div class="border-t border-base-300 p-4 sm:p-5">

                    <form
                        action="{{ route('log-aktivitas.index') }}"
                        method="GET"
                        class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4"
                    >

                        {{-- NAMA PENGGUNA --}}
                        <div>
                            <label for="pengguna" class="mb-1.5 block text-xs font-semibold text-base-content">
                                Nama Pengguna
                            </label>

                            <select
                                id="pengguna"
                                name="pengguna"
                                class="select select-bordered select-sm w-full"
                            >
                                <option value="">Semua Pengguna</option>

                                @foreach($penggunaList as $pengguna)
                                    <option
                                        value="{{ $pengguna->id_pengguna }}"
                                        @selected(request('pengguna') == $pengguna->id_pengguna)
                                    >
                                        {{ $pengguna->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- AKTIVITAS --}}
                        <div>
                            <label for="aktivitas" class="mb-1.5 block text-xs font-semibold text-base-content">
                                Aktivitas
                            </label>

                            <select
                                id="aktivitas"
                                name="aktivitas"
                                class="select select-bordered select-sm w-full"
                            >
                                <option value="">Semua Aktivitas</option>

                                @foreach(['Create', 'Update', 'Delete', 'Login', 'Logout'] as $aktivitas)
                                    <option
                                        value="{{ $aktivitas }}"
                                        @selected(request('aktivitas') == $aktivitas)
                                    >
                                        {{ $aktivitas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- MODUL --}}
                        <div>
                            <label for="modul" class="mb-1.5 block text-xs font-semibold text-base-content">
                                Modul
                            </label>

                            <select
                                id="modul"
                                name="modul"
                                class="select select-bordered select-sm w-full"
                            >
                                <option value="">Semua Modul</option>

                                @foreach(['Barang', 'Supplier', 'Barang Masuk', 'Barang Keluar'] as $modul)
                                    <option
                                        value="{{ $modul }}"
                                        @selected(request('modul') == $modul)
                                    >
                                        {{ $modul }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- TANGGAL --}}
                        <div>
                            <label for="tanggal" class="mb-1.5 block text-xs font-semibold text-base-content">
                                Tanggal
                            </label>

                            <input
                                type="date"
                                id="tanggal"
                                name="tanggal"
                                value="{{ request('tanggal') }}"
                                class="input input-bordered input-sm w-full"
                            >
                        </div>

                        {{-- TOMBOL --}}
                        <div class="flex gap-2 sm:col-span-2 lg:col-span-4">

                            <button
                                type="submit"
                                class="btn btn-primary btn-sm flex-1 gap-2 rounded-lg"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 5h16M7 12h10m-7 7h4"/>
                                </svg>
                                Terapkan Filter
                            </button>

                            <a
                                href="{{ route('log-aktivitas.index') }}"
                                class="btn btn-outline btn-sm flex-1 gap-2 rounded-lg"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 12a9 9 0 1 0 3-6.7L3 8m0-5v5h5"/>
                                </svg>
                                Reset
                            </a>

                        </div>

                    </form>

                </div>

            </details>

        </div>

        {{-- INFORMASI JUMLAH DATA --}}
        <div class="flex flex-wrap items-center justify-between gap-2">

            <div>
                <h2 class="text-base font-bold text-base-content">
                    Riwayat Aktivitas
                </h2>

                <p class="text-xs text-base-content/60">
                    Menampilkan {{ $logAktivitas->firstItem() ?? 0 }}
                    sampai {{ $logAktivitas->lastItem() ?? 0 }}
                    dari {{ $logAktivitas->total() }} aktivitas
                </p>
            </div>

        </div>

        {{-- TABEL DESKTOP --}}
        <div class="log-card log-desktop-table">

            <div class="overflow-x-auto">

                <table class="table w-full">

                    <thead>
                        <tr class="bg-base-200/60 text-xs uppercase text-base-content/60">
                            <th class="whitespace-nowrap">No.</th>
                            <th class="whitespace-nowrap">Pengguna</th>
                            <th class="whitespace-nowrap">Aktivitas</th>
                            <th class="whitespace-nowrap">Modul</th>
                            <th class="min-w-[220px]">Deskripsi</th>
                            <th class="whitespace-nowrap">Waktu</th>
                            <th class="text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($logAktivitas as $index => $log)

                            <tr class="hover:bg-base-200/30">

                                <td class="text-xs text-base-content/60">
                                    {{ $logAktivitas->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372A9.375 9.375 0 0 0 21 18.9a8.966 8.966 0 0 0-5.25-8.188M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.33 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
                                            </svg>
                                        </div>

                                        <span class="text-sm font-medium">
                                            {{ $log->pengguna->nama_lengkap ?? 'Pengguna tidak ditemukan' }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $warnaAktivitas($log->aktivitas) }}">
                                        {{ $formatAktivitas($log->aktivitas) }}
                                    </span>
                                </td>

                                <td class="text-sm">
                                    {{ $log->modul }}
                                </td>

                                <td class="max-w-[300px] text-sm text-base-content/70">
                                    {{ $log->deskripsi }}
                                </td>

                                <td class="whitespace-nowrap text-xs text-base-content/60">
                                    {{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td class="text-center">
                                    <a
                                        href="{{ route('log-aktivitas.show', $log->id) }}"
                                        class="log-detail-button"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12Z"/>
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="py-12 text-center">

                                    <div class="flex flex-col items-center gap-2 text-base-content/50">

                                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 7h8m-8 4h8m-8 4h4m-7 5h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>
                                        </svg>

                                        <p class="text-sm font-semibold">
                                            Tidak ada log aktivitas
                                        </p>

                                        <p class="text-xs">
                                            Belum ada aktivitas yang sesuai dengan pencarian.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- KARTU MOBILE --}}
        <div class="log-mobile-list">

            @forelse($logAktivitas as $index => $log)

                <div class="log-mobile-item">

                    <div class="flex items-start gap-3">

                        <div class="log-icon-box {{ $warnaAktivitas($log->aktivitas) }}">

                            @if(strtolower($log->aktivitas) === 'create')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 5v14m-7-7h14"/>
                                </svg>

                            @elseif(strtolower($log->aktivitas) === 'update')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 2.651 2.651M7.5 16.5l9.362-9.362a1.875 1.875 0 0 1 2.652 2.652L10.15 19.155a4.5 4.5 0 0 1-1.897 1.146L5.25 21l.699-3.003A4.5 4.5 0 0 1 7.5 16.5Z"/>
                                </svg>

                            @elseif(strtolower($log->aktivitas) === 'delete')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6 7h12m-10 0V5h8v2m-9 0 1 14h8l1-14M10 11v6m4-6v6"/>
                                </svg>

                            @elseif(strtolower($log->aktivitas) === 'login')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m-4.5-3h9m0 0-3-3m3 3-3 3"/>
                                </svg>

                            @else
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-4.5-3h9m0 0-3-3m3 3-3 3"/>
                                </svg>
                            @endif

                        </div>

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center justify-between gap-2">

                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $warnaAktivitas($log->aktivitas) }}">
                                    {{ $formatAktivitas($log->aktivitas) }}
                                </span>

                                <span class="text-[10px] text-base-content/50">
                                    #{{ $logAktivitas->firstItem() + $index }}
                                </span>

                            </div>

                            <h3 class="mt-2 text-sm font-bold text-base-content">
                                {{ $log->pengguna->nama_lengkap ?? 'Pengguna tidak ditemukan' }}
                            </h3>

                            <p class="mt-1 text-xs leading-relaxed text-base-content/70">
                                {{ $log->deskripsi }}
                            </p>

                        </div>

                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-3 border-t border-base-300 pt-3">

                        <div>
                            <p class="log-label">Modul</p>
                            <p class="log-value mt-1">
                                {{ $log->modul }}
                            </p>
                        </div>

                        <div>
                            <p class="log-label">Waktu</p>
                            <p class="log-value mt-1">
                                {{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-3 flex justify-end">

                        <a
                            href="{{ route('log-aktivitas.show', $log->id) }}"
                            class="log-detail-button"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            Lihat Detail
                        </a>

                    </div>

                </div>

            @empty

                <div class="log-card flex flex-col items-center px-4 py-10 text-center">

                    <svg class="h-10 w-10 text-base-content/30" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7h8m-8 4h8m-8 4h4m-7 5h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>
                    </svg>

                    <p class="mt-2 text-sm font-semibold text-base-content">
                        Tidak ada log aktivitas
                    </p>

                    <p class="mt-1 text-xs text-base-content/60">
                        Belum ada aktivitas yang sesuai dengan pencarian.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($logAktivitas->hasPages())
            <div class="log-card flex flex-col gap-3 p-3 sm:flex-row sm:items-center sm:justify-between sm:px-5">

                <p class="text-xs text-base-content/60">
                    Halaman {{ $logAktivitas->currentPage() }}
                    dari {{ $logAktivitas->lastPage() }}
                </p>

                <div class="overflow-x-auto">
                    {{ $logAktivitas->links() }}
                </div>

            </div>
        @endif

    </div>

</x-layout>