<x-layout>
    <div class="space-y-6">

        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">Detail Log Aktivitas</h1>
                <p class="text-base-content/60 mt-1">
                    Informasi lengkap aktivitas pengguna.
                </p>
            </div>

            <a href="{{ route('log-aktivitas.index') }}"
               class="btn btn-ghost">
                Kembali
            </a>
        </div>

        <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm p-6 space-y-4">

            <div>
                <p class="text-sm text-base-content/60">Pengguna</p>
                <p class="font-semibold">
                    {{ $log->pengguna->nama_lengkap ?? 'Pengguna tidak ditemukan' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-base-content/60">Aktivitas</p>
                <p class="font-semibold">{{ $log->aktivitas }}</p>
            </div>

            <div>
                <p class="text-sm text-base-content/60">Modul</p>
                <p class="font-semibold">{{ $log->modul }}</p>
            </div>

            <div>
                <p class="text-sm text-base-content/60">Deskripsi</p>
                <p>{{ $log->deskripsi }}</p>
            </div>

            <div>
                <p class="text-sm text-base-content/60">Waktu</p>
                <p class="font-semibold">
                    {{ $log->created_at?->format('d-m-Y H:i:s') }}
                </p>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-base-100 border-2 border-base-300 rounded-2xl p-5">
                <h2 class="font-bold text-lg mb-4">Data Sebelum Perubahan</h2>

                @if($log->data_lama)
                    <pre class="text-sm whitespace-pre-wrap break-words">{{ json_encode($log->data_lama, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @else
                    <p class="text-base-content/60">Tidak ada data sebelumnya.</p>
                @endif
            </div>

            <div class="bg-base-100 border-2 border-base-300 rounded-2xl p-5">
                <h2 class="font-bold text-lg mb-4">Data Setelah Perubahan</h2>

                @if($log->data_baru)
                    <pre class="text-sm whitespace-pre-wrap break-words">{{ json_encode($log->data_baru, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @else
                    <p class="text-base-content/60">Tidak ada data setelahnya.</p>
                @endif
            </div>

        </div>
    </div>
</x-layout>