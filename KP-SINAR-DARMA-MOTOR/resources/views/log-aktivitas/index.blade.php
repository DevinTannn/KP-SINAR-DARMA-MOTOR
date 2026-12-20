
<x-layout>
    <div class="space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold">Log Aktivitas</h1>
            <p class="mt-1 text-base-content/60">
                Riwayat aktivitas pengguna dalam sistem.
            </p>
        </div>

        {{-- FILTER --}}
        <div class="rounded-2xl border-2 border-base-300 bg-base-100 p-5 shadow-sm">
            <form
                action="{{ route('log-aktivitas.index') }}"
                method="GET"
                class="grid grid-cols-1 gap-4 md:grid-cols-4"
            >

                {{-- FILTER AKTIVITAS --}}
                <div>
                    <label for="aktivitas" class="label">
                        <span class="label-text font-medium">Aktivitas</span>
                    </label>

                    <select
                        id="aktivitas"
                        name="aktivitas"
                        class="select select-bordered w-full"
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

                {{-- FILTER MODUL --}}
                <div>
                    <label for="modul" class="label">
                        <span class="label-text font-medium">Modul</span>
                    </label>

                    <select
                        id="modul"
                        name="modul"
                        class="select select-bordered w-full"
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

                {{-- FILTER TANGGAL --}}
                <div>
                    <label for="tanggal" class="label">
                        <span class="label-text font-medium">Tanggal</span>
                    </label>

                    <input
                        id="tanggal"
                        type="date"
                        name="tanggal"
                        value="{{ request('tanggal') }}"
                        class="input input-bordered w-full"
                    >
                </div>

                {{-- TOMBOL FILTER DAN RESET --}}
                <div class="flex items-end gap-2">

                    {{-- TOMBOL FILTER --}}
                    <button
                        type="submit"
                        class="btn btn-primary h-12 min-h-12 flex-1 gap-2 rounded-xl shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md"
                    >
                        <i class="fa-solid fa-filter"></i>
                        Filter
                    </button>

                    {{-- TOMBOL RESET --}}
                    <a
                        href="{{ route('log-aktivitas.index') }}"
                        class="group inline-flex h-12 min-h-12 flex-1 items-center justify-center gap-2 rounded-xl border border-base-300 bg-transparent px-4 text-sm font-semibold text-base-content shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-base-content/30 hover:bg-base-200 hover:shadow-md active:scale-95"
                        title="Hapus semua filter"
                    >
                        <i class="fa-solid fa-rotate-left transition-transform duration-300 group-hover:-rotate-45"></i>
                        Reset
                    </a>

                </div>

            </form>
        </div>

        {{-- TABEL LOG AKTIVITAS --}}
        <div class="overflow-hidden rounded-2xl border-2 border-base-300 bg-base-100 shadow-sm">

            {{-- HEADER TABEL --}}
            <div class="border-b border-base-300 p-5">
                <h2 class="text-lg font-bold">
                    Riwayat Aktivitas
                </h2>

                <p class="mt-1 text-sm text-base-content/60">
                    Daftar aktivitas yang tercatat dalam sistem.
                </p>
            </div>

            {{-- ISI TABEL --}}
            <div class="overflow-x-auto">
                <table class="table w-full">

                    <thead>
                        <tr>
                            <th class="whitespace-nowrap">No</th>
                            <th class="whitespace-nowrap">Pengguna</th>
                            <th class="whitespace-nowrap">Aktivitas</th>
                            <th class="whitespace-nowrap">Modul</th>
                            <th>Deskripsi</th>
                            <th class="whitespace-nowrap">Waktu</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($logAktivitas as $log)
                            <tr>

                                {{-- NOMOR --}}
                                <td class="whitespace-nowrap">
                                    {{ $logAktivitas->firstItem() + $loop->index }}
                                </td>

                                {{-- PENGGUNA --}}
                                <td class="whitespace-nowrap">
                                    {{ $log->pengguna->nama_lengkap ?? 'Pengguna tidak ditemukan' }}
                                </td>

                                {{-- AKTIVITAS --}}
                                <td class="whitespace-nowrap">
                                    @php
                                        $warna = match($log->aktivitas) {
                                            'Create' => 'badge-success',
                                            'Update' => 'badge-warning',
                                            'Delete' => 'badge-error',
                                            'Login' => 'badge-info',
                                            'Logout' => 'badge-neutral',
                                            default => 'badge-ghost',
                                        };
                                    @endphp

                                    <span class="badge {{ $warna }}">
                                        {{ $log->aktivitas }}
                                    </span>
                                </td>

                                {{-- MODUL --}}
                                <td class="whitespace-nowrap">
                                    {{ $log->modul }}
                                </td>

                                {{-- DESKRIPSI --}}
                                <td class="max-w-xs whitespace-normal">
                                    {{ $log->deskripsi }}
                                </td>

                                {{-- WAKTU --}}
                                <td class="whitespace-nowrap">
                                    {{ $log->created_at?->format('d-m-Y H:i') ?? '-' }}
                                </td>

                                {{-- AKSI --}}
                                <td class="text-center">
                                    <a
                                        href="{{ route('log-aktivitas.show', $log->id) }}"
                                        class="btn btn-primary btn-sm"
                                    >
                                        Detail
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="7"
                                    class="py-8 text-center text-base-content/60"
                                >
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="border-t border-base-300 p-5">
                {{ $logAktivitas->links() }}
            </div>

        </div>

    </div>
</x-layout>
