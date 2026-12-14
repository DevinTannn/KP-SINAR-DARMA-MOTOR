<x-layout>
    <div class="p-6 space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Kelola Akun Pengguna</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Manajemen akun akses peran Pemilik dan Gudang Sinar Darma Motor KM 5
                </p>
            </div>
            <a href="{{ route('pengguna.create') }}" class="btn btn-primary">
                + Tambah Akun
            </a>
        </div>

        <!-- Notifikasi -->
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

        <!-- Filter & Pencarian -->
        <div class="bg-base-100 p-4 rounded-box shadow-sm">
            <form action="{{ route('pengguna.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari ID, username, atau nama lengkap..."
                    class="input input-bordered flex-1"
                />
                <select name="role" class="select select-bordered md:w-48">
                    <option value="">Semua Role</option>
                    <option value="Pemilik" @selected(request('role') === 'Pemilik')>Pemilik</option>
                    <option value="Gudang" @selected(request('role') === 'Gudang')>Gudang</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-secondary">Filter</button>
                    @if (request('search') || request('role'))
                        <a href="{{ route('pengguna.index') }}" class="btn btn-ghost">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Pengguna -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm space-y-4">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penggunas as $akun)
                            <tr>
                                <td class="font-mono font-semibold">{{ $akun->id_pengguna }}</td>
                                <td class="font-mono">{{ $akun->username }}</td>
                                <td>{{ $akun->nama_lengkap }}</td>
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
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('pengguna.edit', $akun->id_pengguna) }}" class="btn btn-xs btn-outline btn-info">
                                            Edit
                                        </a>

                                        <form action="{{ route('pengguna.toggle-status', $akun->id_pengguna) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-xs btn-outline btn-warning">
                                                {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('pengguna.destroy', $akun->id_pengguna) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus akun {{ $akun->username }}?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline btn-error">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-base-content/60 py-8">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $penggunas->links() }}
            </div>
        </div>
    </div>
</x-layout>