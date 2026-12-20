<x-layout>
    <div class="max-w-7xl mx-auto p-4 sm:p-6 space-y-5">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="p-2.5 rounded-xl bg-primary/10 text-primary shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                        fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 100-8 4 4 0 000 8zM12 7a4 4 0 11-8 0 4 4 0 018 0zm8 7a4 4 0 014 4v3" />
                    </svg>
                </div>

                <div class="min-w-0">
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                        Kelola Akun Pengguna
                    </h1>
                    <p class="text-xs sm:text-sm text-base-content/60 mt-0.5">
                        Manajemen akun dan hak akses Pemilik serta Gudang Sinar Darma Motor KM 5.
                    </p>
                </div>
            </div>

            <a href="{{ route('pengguna.create') }}"
                class="btn btn-primary btn-sm gap-2 w-full sm:w-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                    fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 5v14m-7-7h14" />
                </svg>
                <span>Tambah Akun</span>
            </a>
        </div>

        {{-- NOTIFIKASI --}}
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

        {{-- PENCARIAN DAN FILTER --}}
        <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm p-3 sm:p-5">
            <form action="{{ route('pengguna.index') }}" method="GET"
                class="space-y-2 sm:space-y-0">

                {{-- TAMPILAN DESKTOP --}}
                <div class="hidden sm:flex items-center gap-2">
                    <div class="relative flex-1 min-w-0">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 text-base-content/50"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-4.35-4.35" />
                            </svg>
                        </div>

                        <input type="search" name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari ID, username, atau nama lengkap..."
                            class="input input-bordered w-full pl-10 pr-10 focus:outline-none focus:border-primary" />

                        @if (request('search'))
                            <a href="{{ route('pengguna.index', request('role') ? ['role' => request('role')] : []) }}"
                                class="absolute inset-y-0 right-3 flex items-center text-base-content/50 hover:text-base-content"
                                aria-label="Hapus pencarian">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </a>
                        @endif
                    </div>

                    <select name="role"
                        aria-label="Filter berdasarkan role"
                        class="select select-bordered w-44 focus:outline-none focus:border-primary">
                        <option value="">Semua Role</option>
                        <option value="Pemilik" @selected(request('role') === 'Pemilik')>
                            Pemilik
                        </option>
                        <option value="Gudang" @selected(request('role') === 'Gudang')>
                            Gudang
                        </option>
                    </select>

                    <button type="submit" class="btn btn-primary btn-sm px-4 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-4.35-4.35" />
                        </svg>
                        Cari
                    </button>

                    @if (request('search') || request('role'))
                        <a href="{{ route('pengguna.index') }}"
                            class="btn btn-ghost btn-sm px-3 shrink-0">
                            Reset
                        </a>
                    @endif
                </div>

                {{-- TAMPILAN MOBILE --}}
                <div class="sm:hidden space-y-2">
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1 min-w-0">
                            <div class="absolute inset-y-0 left-2 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4 text-base-content/50"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-4.35-4.35" />
                                </svg>
                            </div>

                            <input type="search" name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari ID, username, atau nama..."
                                class="input input-bordered input-sm w-full min-w-0 pl-8 pr-8 text-xs focus:outline-none focus:border-primary" />

                            @if (request('search'))
                                <a href="{{ route('pengguna.index', request('role') ? ['role' => request('role')] : []) }}"
                                    class="absolute inset-y-0 right-2 flex items-center text-base-content/50 hover:text-base-content"
                                    aria-label="Hapus pencarian">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm px-3 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-4.35-4.35" />
                            </svg>
                            Cari
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <select name="role"
                            aria-label="Filter berdasarkan role"
                            class="select select-bordered select-sm flex-1 min-w-0 text-xs focus:outline-none focus:border-primary">
                            <option value="">Semua Role</option>
                            <option value="Pemilik" @selected(request('role') === 'Pemilik')>
                                Pemilik
                            </option>
                            <option value="Gudang" @selected(request('role') === 'Gudang')>
                                Gudang
                            </option>
                        </select>

                        @if (request('search') || request('role'))
                            <a href="{{ route('pengguna.index') }}"
                                class="btn btn-ghost btn-sm px-2 shrink-0">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        {{-- INFORMASI PENGGUNA --}}
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h2 class="font-semibold text-base sm:text-lg">
                    Daftar Akun Pengguna
                </h2>
                <p class="text-xs sm:text-sm text-base-content/60">
                    @if (request('search') || request('role'))
                        Menampilkan hasil pencarian akun pengguna.
                    @else
                        Informasi akun dan hak akses pengguna sistem.
                    @endif
                </p>
            </div>

            <span class="badge badge-primary badge-outline badge-sm shrink-0">
                {{ $penggunas->total() }} Akun
            </span>
        </div>

        {{-- TAMPILAN MOBILE --}}
        <div class="md:hidden space-y-4">
            @forelse ($penggunas as $akun)
                <div class="bg-base-100 rounded-2xl border-2 border-base-300 p-4 sm:p-5 space-y-4">

                    {{-- ID DAN STATUS --}}
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs text-base-content/50">ID Pengguna</p>
                            <h3 class="font-bold font-mono text-sm break-all">
                                {{ $akun->id_pengguna }}
                            </h3>
                        </div>

                        @if ($akun->is_active)
                            <span class="badge badge-success text-white border-0 badge-sm shrink-0 gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                Aktif
                            </span>
                        @else
                            <span class="badge badge-error text-white border-0 badge-sm shrink-0 gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                Nonaktif
                            </span>
                        @endif
                    </div>

                    {{-- INFORMASI AKUN --}}
                    <div class="grid grid-cols-2 gap-3 text-sm p-3 bg-base-200/50 rounded-xl border border-base-300">
                        <div class="min-w-0">
                            <p class="text-xs text-base-content/50 mb-1">Username</p>
                            <p class="font-medium font-mono break-words">
                                {{ $akun->username }}
                            </p>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs text-base-content/50 mb-1">Hak Akses</p>
                            <span class="badge badge-sm {{ $akun->role === 'Pemilik' ? 'badge-primary' : 'badge-secondary' }}">
                                {{ $akun->role }}
                            </span>
                        </div>
                    </div>

                    {{-- NAMA LENGKAP --}}
                    <div class="space-y-1 text-sm">
                        <p class="text-xs text-base-content/50">Nama Lengkap</p>
                        <p class="font-medium break-words">
                            {{ $akun->nama_lengkap }}
                        </p>
                    </div>

                    <div class="divider my-0"></div>

                    {{-- AKSI MOBILE --}}
                    <div class="space-y-2">

                        {{-- EDIT --}}
                        <a href="{{ route('pengguna.edit', $akun->id_pengguna) }}"
                            class="btn btn-outline btn-primary btn-sm w-full">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            Edit
                        </a>

                        {{-- AKTIFKAN / NONAKTIFKAN --}}
                        <button type="button"
                            onclick="document.getElementById('modal-status-mobile-{{ $akun->id_pengguna }}').showModal()"
                            class="btn btn-outline btn-warning btn-sm w-full">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                @if ($akun->is_active)
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M18.36 6.64a9 9 0 11-12.72 0M12 2v10" />
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M5 12l4 4L19 6" />
                                @endif
                            </svg>
                            {{ $akun->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                        </button>

                        {{-- MODAL STATUS MOBILE --}}
                        <dialog id="modal-status-mobile-{{ $akun->id_pengguna }}"
                            class="modal modal-bottom sm:modal-middle">
                            <div class="modal-box max-w-xs rounded-2xl p-5">
                                <div class="flex flex-col items-center text-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-warning/10 text-warning flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-7 h-7" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3l-8.5-14.1a2 2 0 00-3.4 0z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h3 class="font-bold text-lg">
                                            {{ $akun->is_active ? 'Nonaktifkan Akun?' : 'Aktifkan Akun?' }}
                                        </h3>
                                        <p class="text-sm text-base-content/60 mt-1">
                                            Apakah Anda yakin ingin
                                            {{ $akun->is_active ? 'menonaktifkan' : 'mengaktifkan' }}
                                            akun berikut?
                                        </p>
                                    </div>

                                    <div class="bg-base-200 rounded-xl p-3 w-full text-sm">
                                        <p class="font-semibold break-words">
                                            {{ $akun->nama_lengkap }}
                                        </p>
                                        <p class="text-base-content/60 font-mono text-xs mt-1">
                                            {{ $akun->username }}
                                        </p>
                                    </div>

                                    <p class="text-xs text-base-content/50">
                                        {{ $akun->is_active
                                            ? 'Pengguna tidak dapat masuk ke sistem selama akun dinonaktifkan.'
                                            : 'Pengguna dapat kembali masuk ke sistem setelah akun diaktifkan.' }}
                                    </p>
                                </div>

                                <div class="modal-action flex gap-2 mt-5">
                                    <form method="dialog" class="flex-1">
                                        <button class="btn btn-ghost btn-sm w-full">
                                            Kembali
                                        </button>
                                    </form>

                                    <form action="{{ route('pengguna.toggle-status', $akun->id_pengguna) }}"
                                        method="POST" class="flex-1">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="btn btn-warning btn-sm w-full">
                                            {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <form method="dialog" class="modal-backdrop">
                                <button>Tutup</button>
                            </form>
                        </dialog>

                        {{-- HAPUS --}}
                        <button type="button"
                            onclick="document.getElementById('modal-hapus-mobile-{{ $akun->id_pengguna }}').showModal()"
                            class="btn btn-outline btn-error btn-sm w-full">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16" />
                            </svg>
                            Hapus Akun
                        </button>

                        {{-- MODAL HAPUS MOBILE --}}
                        <dialog id="modal-hapus-mobile-{{ $akun->id_pengguna }}"
                            class="modal modal-bottom sm:modal-middle">
                            <div class="modal-box max-w-xs rounded-2xl p-5">
                                <div class="flex flex-col items-center text-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-error/10 text-error flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-7 h-7" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3l-8.5-14.1a2 2 0 00-3.4 0z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h3 class="font-bold text-lg">Hapus Akun?</h3>
                                        <p class="text-sm text-base-content/60 mt-1">
                                            Apakah Anda yakin ingin menghapus akun berikut?
                                        </p>
                                    </div>

                                    <div class="bg-base-200 rounded-xl p-3 w-full text-sm">
                                        <p class="font-semibold break-words">
                                            {{ $akun->nama_lengkap }}
                                        </p>
                                        <p class="text-base-content/60 font-mono text-xs mt-1">
                                            {{ $akun->username }}
                                        </p>
                                    </div>

                                    <p class="text-xs text-error">
                                        Data akun yang dihapus tidak dapat dikembalikan.
                                    </p>
                                </div>

                                <div class="modal-action flex gap-2 mt-5">
                                    <form method="dialog" class="flex-1">
                                        <button class="btn btn-ghost btn-sm w-full">
                                            Kembali
                                        </button>
                                    </form>

                                    <form action="{{ route('pengguna.destroy', $akun->id_pengguna) }}"
                                        method="POST" class="flex-1">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-error btn-sm w-full">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <form method="dialog" class="modal-backdrop">
                                <button>Tutup</button>
                            </form>
                        </dialog>
                    </div>
                </div>

            @empty
                <div class="bg-base-100 rounded-2xl border-2 border-base-300 p-8 text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-base-200 flex items-center justify-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-7 h-7 text-base-content/40"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 100-8 4 4 0 000 8zM12 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>

                    <p class="font-semibold text-sm">Belum Ada Akun Pengguna</p>
                    <p class="text-xs text-base-content/50 mt-1">
                        Belum ada akun yang sesuai dengan pencarian.
                    </p>

                    @if (request('search') || request('role'))
                        <a href="{{ route('pengguna.index') }}"
                            class="btn btn-primary btn-sm mt-4">
                            Tampilkan Semua Akun
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        {{-- TAMPILAN DESKTOP --}}
        <div class="hidden md:block bg-base-100 rounded-2xl border-2 border-base-300 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full border-collapse">
                    <thead>
                        <tr class="bg-base-200/60 text-base-content/70 border-b-2 border-base-300">
                            <th class="whitespace-nowrap border-r border-base-300">ID</th>
                            <th class="whitespace-nowrap border-r border-base-300">Username</th>
                            <th class="border-r border-base-300">Nama Lengkap</th>
                            <th class="border-r border-base-300">Role</th>
                            <th class="text-center whitespace-nowrap border-r border-base-300">Status</th>
                            <th class="text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($penggunas as $akun)
                            <tr class="border-b-2 border-base-300 hover:bg-base-200/50">
                                <td class="font-mono font-semibold text-xs whitespace-nowrap align-top border-r border-base-300">
                                    {{ $akun->id_pengguna }}
                                </td>

                                <td class="font-mono text-xs align-top border-r border-base-300">
                                    {{ $akun->username }}
                                </td>

                                <td class="text-xs font-medium align-top border-r border-base-300">
                                    {{ $akun->nama_lengkap }}
                                </td>

                                <td class="align-top border-r border-base-300">
                                    <span class="badge badge-sm {{ $akun->role === 'Pemilik' ? 'badge-primary' : 'badge-secondary' }}">
                                        {{ $akun->role }}
                                    </span>
                                </td>

                                {{-- STATUS DESKTOP --}}
                                <td class="text-center align-top border-r border-base-300">
                                    @if ($akun->is_active)
                                        <span class="badge badge-success text-white border-0 badge-sm gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-error text-white border-0 badge-sm gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI DESKTOP --}}
                                <td class="align-top p-2">
                                    <div class="flex flex-col gap-1.5">

                                        {{-- EDIT --}}
                                        <a href="{{ route('pengguna.edit', $akun->id_pengguna) }}"
                                            class="btn btn-outline btn-primary btn-xs w-full">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-3.5 h-3.5 shrink-0"
                                                fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                            </svg>
                                            Edit
                                        </a>

                                        {{-- AKTIFKAN / NONAKTIFKAN --}}
                                        <button type="button"
                                            onclick="document.getElementById('modal-status-desktop-{{ $akun->id_pengguna }}').showModal()"
                                            class="btn btn-outline btn-warning btn-xs w-full">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-3.5 h-3.5 shrink-0"
                                                fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                @if ($akun->is_active)
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M18.36 6.64a9 9 0 11-12.72 0M12 2v10" />
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M5 12l4 4L19 6" />
                                                @endif
                                            </svg>
                                            {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>

                                        {{-- MODAL STATUS DESKTOP --}}
                                        <dialog id="modal-status-desktop-{{ $akun->id_pengguna }}"
                                            class="modal">
                                            <div class="modal-box max-w-sm rounded-2xl p-6">
                                                <div class="flex flex-col items-center text-center gap-3">
                                                    <div class="w-14 h-14 rounded-full bg-warning/10 text-warning flex items-center justify-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="w-7 h-7" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor"
                                                            stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3l-8.5-14.1a2 2 0 00-3.4 0z" />
                                                        </svg>
                                                    </div>

                                                    <div>
                                                        <h3 class="font-bold text-lg">
                                                            {{ $akun->is_active ? 'Nonaktifkan Akun?' : 'Aktifkan Akun?' }}
                                                        </h3>
                                                        <p class="text-sm text-base-content/60 mt-1">
                                                            Apakah Anda yakin ingin
                                                            {{ $akun->is_active ? 'menonaktifkan' : 'mengaktifkan' }}
                                                            akun berikut?
                                                        </p>
                                                    </div>

                                                    <div class="bg-base-200 rounded-xl p-3 w-full text-sm">
                                                        <p class="font-semibold break-words">
                                                            {{ $akun->nama_lengkap }}
                                                        </p>
                                                        <p class="text-base-content/60 font-mono text-xs mt-1">
                                                            {{ $akun->username }}
                                                        </p>
                                                    </div>

                                                    <p class="text-xs text-base-content/50">
                                                        {{ $akun->is_active
                                                            ? 'Pengguna tidak dapat masuk ke sistem selama akun dinonaktifkan.'
                                                            : 'Pengguna dapat kembali masuk ke sistem setelah akun diaktifkan.' }}
                                                    </p>
                                                </div>

                                                <div class="modal-action">
                                                    <form method="dialog">
                                                        <button class="btn btn-ghost btn-sm">
                                                            Kembali
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('pengguna.toggle-status', $akun->id_pengguna) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                            class="btn btn-warning btn-sm">
                                                            {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                            <form method="dialog" class="modal-backdrop">
                                                <button>Tutup</button>
                                            </form>
                                        </dialog>

                                        {{-- HAPUS --}}
                                        <button type="button"
                                            onclick="document.getElementById('modal-hapus-desktop-{{ $akun->id_pengguna }}').showModal()"
                                            class="btn btn-outline btn-error btn-xs w-full">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-3.5 h-3.5 shrink-0"
                                                fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>

                                        {{-- MODAL HAPUS DESKTOP --}}
                                        <dialog id="modal-hapus-desktop-{{ $akun->id_pengguna }}"
                                            class="modal">
                                            <div class="modal-box max-w-sm rounded-2xl p-6">
                                                <div class="flex flex-col items-center text-center gap-3">
                                                    <div class="w-14 h-14 rounded-full bg-error/10 text-error flex items-center justify-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="w-7 h-7" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor"
                                                            stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3l-8.5-14.1a2 2 0 00-3.4 0z" />
                                                        </svg>
                                                    </div>

                                                    <div>
                                                        <h3 class="font-bold text-lg">Hapus Akun?</h3>
                                                        <p class="text-sm text-base-content/60 mt-1">
                                                            Apakah Anda yakin ingin menghapus akun berikut?
                                                        </p>
                                                    </div>

                                                    <div class="bg-base-200 rounded-xl p-3 w-full text-sm">
                                                        <p class="font-semibold break-words">
                                                            {{ $akun->nama_lengkap }}
                                                        </p>
                                                        <p class="text-base-content/60 font-mono text-xs mt-1">
                                                            {{ $akun->username }}
                                                        </p>
                                                    </div>

                                                    <p class="text-xs text-error">
                                                        Data akun yang dihapus tidak dapat dikembalikan.
                                                    </p>
                                                </div>

                                                <div class="modal-action">
                                                    <form method="dialog">
                                                        <button class="btn btn-ghost btn-sm">
                                                            Kembali
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('pengguna.destroy', $akun->id_pengguna) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="btn btn-error btn-sm">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                            <form method="dialog" class="modal-backdrop">
                                                <button>Tutup</button>
                                            </form>
                                        </dialog>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12">
                                    <p class="font-semibold">Belum Ada Akun Pengguna</p>
                                    <p class="text-sm text-base-content/60 mt-1">
                                        Tambahkan akun baru atau ubah filter pencarian.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION MANUAL --}}
        @if ($penggunas->hasPages())
            <div class="bg-base-100 border-2 border-base-300 rounded-xl p-3 sm:p-4">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs sm:text-sm text-base-content/60 text-center sm:text-left">
                        Menampilkan
                        <span class="font-semibold text-base-content">
                            {{ $penggunas->firstItem() ?? 0 }}
                        </span>
                        sampai
                        <span class="font-semibold text-base-content">
                            {{ $penggunas->lastItem() ?? 0 }}
                        </span>
                        dari
                        <span class="font-semibold text-base-content">
                            {{ $penggunas->total() }}
                        </span>
                        akun
                    </p>

                    <div class="flex items-center justify-center gap-1">
                        @if ($penggunas->onFirstPage())
                            <button type="button"
                                class="btn btn-outline btn-sm btn-disabled"
                                disabled>
                                &laquo;
                            </button>
                        @else
                            <a href="{{ $penggunas->previousPageUrl() }}"
                                class="btn btn-outline btn-primary btn-sm">
                                &laquo;
                            </a>
                        @endif

                        @foreach ($penggunas->getUrlRange(1, $penggunas->lastPage()) as $page => $url)
                            <a href="{{ $url }}"
                                class="btn btn-sm {{ $penggunas->currentPage() == $page ? 'btn-primary' : 'btn-outline btn-primary' }}">
                                {{ $page }}
                            </a>
                        @endforeach

                        @if ($penggunas->hasMorePages())
                            <a href="{{ $penggunas->nextPageUrl() }}"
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
</x-layout>