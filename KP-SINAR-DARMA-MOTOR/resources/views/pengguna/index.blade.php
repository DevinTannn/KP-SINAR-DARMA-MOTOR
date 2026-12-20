<x-layout>
    <div class="min-h-screen bg-base-200/50">
        <div class="mx-auto w-full max-w-7xl space-y-4 p-4 sm:p-6">

            {{-- HEADER --}}
            <section class="flex flex-col gap-3 rounded-2xl border-2 border-base-300 bg-base-100 p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <div class="min-w-0">
                    <h1 class="text-xl font-bold text-base-content sm:text-2xl">
                        Kelola Akun Pengguna
                    </h1>
                    <p class="mt-1 text-sm text-base-content/60">
                        Manajemen akun dan hak akses Pemilik serta Gudang Sinar Darma Motor KM 5.
                    </p>
                </div>

                <a href="{{ route('pengguna.create') }}"
                   class="btn btn-primary btn-sm w-full sm:w-auto">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 5v14m-7-7h14"/>
                    </svg>
                    Tambah Akun
                </a>
            </section>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div role="alert" class="alert alert-success rounded-xl py-3 text-sm">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="alert alert-error rounded-xl py-3 text-sm">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v4m0 4h.01M10.3 3.9l-8 14A2 2 0 004 21h16a2 2 0 001.7-3.1l-8-14a2 2 0 00-3.4 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- PENCARIAN DAN FILTER --}}
            <section class="rounded-2xl border-2 border-base-300 bg-base-100 p-4 shadow-sm">
                <div class="mb-3">
                    <h2 class="text-sm font-bold text-base-content">
                        Pencarian dan Filter
                    </h2>
                    <p class="mt-1 text-xs text-base-content/60">
                        Cari akun berdasarkan ID, username, nama lengkap, atau filter berdasarkan role.
                    </p>
                </div>

                <form action="{{ route('pengguna.index') }}"
                      method="GET"
                      class="space-y-2">

                    {{-- PENCARIAN --}}
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-base-content/40"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M21 21l-4.3-4.3m1.8-5.2a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari ID, username, atau nama lengkap..."
                            class="input input-bordered input-sm w-full pl-9 focus:border-primary focus:outline-none"
                        />
                    </div>

                    {{-- FILTER ROLE DAN TOMBOL --}}
                    <div class="grid grid-cols-[minmax(0,1fr)_auto] gap-2">
                        <select name="role"
                                class="select select-bordered select-sm w-full focus:border-primary focus:outline-none">
                            <option value="">Semua Role</option>
                            <option value="Pemilik" @selected(request('role') === 'Pemilik')>
                                Pemilik
                            </option>
                            <option value="Gudang" @selected(request('role') === 'Gudang')>
                                Gudang
                            </option>
                        </select>

                        <div class="flex gap-2">
                            {{-- CARI --}}
                            <button type="submit"
                                    class="btn btn-primary btn-sm shrink-0 px-4">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <circle cx="11" cy="11" r="8"/>
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="m21 21-4.35-4.35"/>
                                </svg>
                                Cari
                            </button>

                            {{-- RESET --}}
                            @if (request('search') || request('role'))
                                <a href="{{ route('pengguna.index') }}"
                                   class="btn btn-ghost btn-sm">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </section>

            {{-- DAFTAR PENGGUNA --}}
            <section class="overflow-hidden rounded-2xl border-2 border-base-300 bg-base-100 shadow-sm">

                {{-- JUDUL DAFTAR --}}
                <div class="flex flex-col gap-1 border-b border-base-300 px-4 py-3 sm:px-5">
                    <h2 class="text-sm font-bold text-base-content">
                        Daftar Akun Pengguna
                    </h2>
                    <p class="text-xs text-base-content/60">
                        Informasi akun dan hak akses pengguna sistem.
                    </p>
                </div>

                {{-- TABEL DESKTOP --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="table table-sm w-full">
                        <thead class="bg-base-200/70 text-xs uppercase text-base-content/60">
                            <tr>
                                <th class="px-5">ID</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                                <th class="text-center">Status</th>
                                <th class="w-36 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($penggunas as $akun)
                                <tr class="hover:bg-base-200/50">

                                    {{-- ID --}}
                                    <td class="px-5 font-mono text-xs font-semibold">
                                        {{ $akun->id_pengguna }}
                                    </td>

                                    {{-- USERNAME --}}
                                    <td class="font-mono text-xs">
                                        {{ $akun->username }}
                                    </td>

                                    {{-- NAMA LENGKAP --}}
                                    <td class="font-medium">
                                        {{ $akun->nama_lengkap }}
                                    </td>

                                    {{-- ROLE --}}
                                    <td>
                                        <span class="badge badge-sm {{ $akun->role === 'Pemilik' ? 'badge-primary' : 'badge-secondary' }}">
                                            {{ $akun->role }}
                                        </span>
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="text-center">
                                        @if ($akun->is_active)
                                            <span class="badge badge-success badge-sm">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge badge-ghost badge-sm">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- AKSI DESKTOP --}}
                                    <td class="px-3 py-2">
                                        <div class="mx-auto flex w-28 flex-col items-center gap-1.5">

                                            {{-- EDIT --}}
                                            <a href="{{ route('pengguna.edit', $akun->id_pengguna) }}"
                                               class="btn btn-outline btn-primary btn-xs w-full">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                </svg>
                                                Edit
                                            </a>

                                            {{-- AKTIFKAN / NONAKTIFKAN --}}
                                            <form action="{{ route('pengguna.toggle-status', $akun->id_pengguna) }}"
                                                  method="POST"
                                                  class="w-full"
                                                  onsubmit="return confirm('Yakin ingin {{ $akun->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $akun->username }}?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-outline btn-warning btn-xs w-full">
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        @if ($akun->is_active)
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M18.36 6.64a9 9 0 11-12.72 0M12 2v10"/>
                                                        @else
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M5 12l4 4L19 6"/>
                                                        @endif
                                                    </svg>
                                                    {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            {{-- HAPUS --}}
                                            <form action="{{ route('pengguna.destroy', $akun->id_pengguna) }}"
                                                  method="POST"
                                                  class="w-full"
                                                  onsubmit="return confirm('Yakin ingin menghapus akun {{ $akun->username }}?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-outline btn-error btn-xs w-full">
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-sm text-base-content/50">
                                        @if (request('search') || request('role'))
                                            Tidak ditemukan akun yang sesuai dengan pencarian.
                                        @else
                                            Belum ada data pengguna.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- KARTU MOBILE --}}
                <div class="space-y-2 p-3 md:hidden">
                    @forelse ($penggunas as $akun)
                        <div class="space-y-2.5 rounded-xl border border-base-300 bg-base-100 p-3">

                            {{-- INFORMASI AKUN --}}
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-mono text-xs text-primary">
                                        {{ $akun->id_pengguna }}
                                    </p>

                                    <h3 class="mt-1 break-words text-sm font-semibold text-base-content">
                                        {{ $akun->nama_lengkap }}
                                    </h3>

                                    <p class="mt-0.5 text-xs text-base-content/60">
                                        @ {{ $akun->username }}
                                    </p>
                                </div>

                                @if ($akun->is_active)
                                    <span class="badge badge-success badge-sm shrink-0">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge badge-ghost badge-sm shrink-0">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>

                            {{-- ROLE --}}
                            <div class="flex items-center justify-between border-t border-base-300 pt-2">
                                <span class="text-xs text-base-content/60">
                                    Hak Akses
                                </span>

                                <span class="badge badge-sm {{ $akun->role === 'Pemilik' ? 'badge-primary' : 'badge-secondary' }}">
                                    {{ $akun->role }}
                                </span>
                            </div>

                            {{-- AKSI MOBILE --}}
                            <div class="space-y-1.5 border-t border-base-300 pt-2.5">

                                {{-- EDIT --}}
                                <a href="{{ route('pengguna.edit', $akun->id_pengguna) }}"
                                   class="btn btn-outline btn-primary btn-sm w-full">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    Edit
                                </a>

                                {{-- AKTIFKAN / NONAKTIFKAN --}}
                                <form action="{{ route('pengguna.toggle-status', $akun->id_pengguna) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin {{ $akun->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $akun->username }}?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-outline btn-warning btn-sm w-full">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            @if ($akun->is_active)
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M18.36 6.64a9 9 0 11-12.72 0M12 2v10"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M5 12l4 4L19 6"/>
                                            @endif
                                        </svg>
                                        {{ $akun->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                                    </button>
                                </form>

                                {{-- HAPUS --}}
                                <form action="{{ route('pengguna.destroy', $akun->id_pengguna) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus akun {{ $akun->username }}?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline btn-error btn-sm w-full">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                                        </svg>
                                        Hapus Akun
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <p class="text-sm font-medium text-base-content/70">
                                @if (request('search') || request('role'))
                                    Tidak ditemukan akun yang sesuai.
                                @else
                                    Belum ada data pengguna.
                                @endif
                            </p>

                            <p class="mt-1 text-xs text-base-content/50">
                                Periksa kembali pencarian atau tambahkan akun pengguna.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- PAGINATION --}}
                @if ($penggunas->hasPages())
                    <div class="border-t border-base-300 px-4 py-3 sm:px-5">
                        {{ $penggunas->withQueryString()->links() }}
                    </div>
                @endif

            </section>
        </div>
    </div>
</x-layout>