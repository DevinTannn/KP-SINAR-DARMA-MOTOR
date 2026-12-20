<x-layout>
    <div class="min-h-screen bg-base-200/50">
        <div class="mx-auto w-full max-w-7xl space-y-5 p-3 sm:p-5 lg:p-8">

            {{-- HEADER --}}
            <section class="flex flex-col gap-4 rounded-2xl border border-base-300 bg-base-100 p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div class="min-w-0">
                    <h1 class="text-xl font-bold text-base-content sm:text-2xl">
                        Kelola Akun Pengguna
                    </h1>
                    <p class="mt-1 text-sm leading-relaxed text-base-content/60">
                        Manajemen akun akses peran Pemilik dan Gudang Sinar Darma Motor KM 5.
                    </p>
                </div>

                <a href="{{ route('pengguna.create') }}"
                   class="btn btn-primary w-full sm:w-auto">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 5v14m-7-7h14"/>
                    </svg>
                    Tambah Akun
                </a>
            </section>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div role="alert" class="alert alert-success text-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="alert alert-error text-sm">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- FILTER DAN PENCARIAN --}}
            <section class="rounded-2xl border border-base-300 bg-base-100 p-4 shadow-sm sm:p-5">
                <div class="mb-3">
                    <h2 class="font-semibold text-base-content">Pencarian dan Filter</h2>
                    <p class="mt-1 text-xs text-base-content/60">
                        Cari akun berdasarkan ID, username, nama, atau role.
                    </p>
                </div>

                <form action="{{ route('pengguna.index') }}" method="GET"
                      class="flex flex-col gap-3 lg:flex-row">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari ID, username, atau nama lengkap..."
                        class="input input-bordered w-full flex-1"
                    />

                    <select name="role" class="select select-bordered w-full lg:w-48">
                        <option value="">Semua Role</option>
                        <option value="Pemilik" @selected(request('role') === 'Pemilik')>
                            Pemilik
                        </option>
                        <option value="Gudang" @selected(request('role') === 'Gudang')>
                            Gudang
                        </option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1 lg:flex-none">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-4.3-4.3m1.8-5.2a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Filter
                        </button>

                        @if (request('search') || request('role'))
                            <a href="{{ route('pengguna.index') }}" class="btn btn-ghost">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            {{-- DAFTAR PENGGUNA --}}
            <section class="overflow-hidden rounded-2xl border border-base-300 bg-base-100 shadow-sm">

                <div class="flex flex-col gap-1 border-b border-base-300 px-4 py-4 sm:px-6">
                    <h2 class="font-bold text-base-content">
                        Daftar Akun Pengguna
                    </h2>
                    <p class="text-xs text-base-content/60">
                        Informasi akun dan hak akses pengguna sistem.
                    </p>
                </div>

                {{-- TABEL DESKTOP --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="table w-full">
                        <thead class="bg-base-200/70 text-xs uppercase text-base-content/60">
                            <tr>
                                <th class="px-6">ID</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($penggunas as $akun)
                                <tr class="hover:bg-base-200/50">
                                    <td class="px-6 font-mono text-sm font-semibold">
                                        {{ $akun->id_pengguna }}
                                    </td>

                                    <td class="font-mono text-sm">
                                        {{ $akun->username }}
                                    </td>

                                    <td class="font-medium">
                                        {{ $akun->nama_lengkap }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $akun->role === 'Pemilik' ? 'badge-primary' : 'badge-secondary' }} badge-sm">
                                            {{ $akun->role }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        @if ($akun->is_active)
                                            <span class="badge badge-success badge-sm">Aktif</span>
                                        @else
                                            <span class="badge badge-ghost badge-sm">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="flex flex-wrap items-center justify-center gap-2">
                                            <a href="{{ route('pengguna.edit', $akun->id_pengguna) }}"
                                               class="btn btn-xs btn-outline btn-info">
                                                Edit
                                            </a>

                                            <form action="{{ route('pengguna.toggle-status', $akun->id_pengguna) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-xs btn-outline btn-warning">
                                                    {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('pengguna.destroy', $akun->id_pengguna) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus akun {{ $akun->username }}?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-xs btn-outline btn-error">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-base-content/60">
                                        Belum ada data pengguna.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- KARTU MOBILE --}}
                <div class="space-y-3 p-3 md:hidden">
                    @forelse ($penggunas as $akun)
                        <div class="space-y-3 rounded-xl border border-base-300 bg-base-100 p-4">

                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-mono text-xs text-primary">
                                        {{ $akun->id_pengguna }}
                                    </p>
                                    <h3 class="mt-1 break-words font-semibold text-base-content">
                                        {{ $akun->nama_lengkap }}
                                    </h3>
                                    <p class="mt-0.5 text-xs text-base-content/60">
                                        @ {{ $akun->username }}
                                    </p>
                                </div>

                                @if ($akun->is_active)
                                    <span class="badge badge-success badge-sm shrink-0">Aktif</span>
                                @else
                                    <span class="badge badge-ghost badge-sm shrink-0">Nonaktif</span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between border-t border-base-300 pt-3">
                                <span class="text-xs text-base-content/60">Hak Akses</span>

                                <span class="badge {{ $akun->role === 'Pemilik' ? 'badge-primary' : 'badge-secondary' }} badge-sm">
                                    {{ $akun->role }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 border-t border-base-300 pt-3">
                                <a href="{{ route('pengguna.edit', $akun->id_pengguna) }}"
                                   class="btn btn-sm btn-outline btn-info">
                                    Edit
                                </a>

                                <form action="{{ route('pengguna.toggle-status', $akun->id_pengguna) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-sm btn-outline btn-warning w-full">
                                        {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('pengguna.destroy', $akun->id_pengguna) }}"
                                      method="POST"
                                      class="col-span-2"
                                      onsubmit="return confirm('Hapus akun {{ $akun->username }}?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline btn-error w-full">
                                        Hapus Akun
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <p class="font-medium text-base-content/70">
                                Belum ada data pengguna.
                            </p>
                            <p class="mt-1 text-xs text-base-content/50">
                                Tambahkan akun pengguna untuk mulai mengelola akses sistem.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- PAGINATION --}}
                @if ($penggunas->hasPages())
                    <div class="border-t border-base-300 px-4 py-4 sm:px-6">
                        {{ $penggunas->withQueryString()->links() }}
                    </div>
                @endif

            </section>
        </div>
    </div>
</x-layout>