<x-layout>
    <div class="p-6 max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Tambah Akun Pengguna</h1>
                <p class="text-sm text-base-content/70 mt-1">Buat akun login baru untuk Pemilik atau Gudang</p>
            </div>
            <a href="{{ route('pengguna.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
        </div>

        @if ($errors->any())
            <div role="alert" class="alert alert-error text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-base-100 p-6 rounded-box shadow-sm">
            <form action="{{ route('pengguna.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label" for="id_pengguna">
                            <span class="label-text font-medium">ID Pengguna (Maks. 5 Karakter)</span>
                        </label>
                        <input
                            type="text"
                            id="id_pengguna"
                            name="id_pengguna"
                            value="{{ old('id_pengguna', $nextId) }}"
                            maxlength="5"
                            class="input input-bordered font-mono uppercase @error('id_pengguna') input-error @enderror"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="label" for="role">
                            <span class="label-text font-medium">Role</span>
                        </label>
                        <select
                            id="role"
                            name="role"
                            class="select select-bordered @error('role') select-error @enderror"
                            required
                        >
                            <option value="">-- Pilih Role --</option>
                            <option value="Pemilik" @selected(old('role') === 'Pemilik')>Pemilik</option>
                            <option value="Gudang" @selected(old('role') === 'Gudang')>Gudang</option>
                        </select>
                    </div>
                </div>

                <div class="form-control">
                    <label class="label" for="nama_lengkap">
                        <span class="label-text font-medium">Nama Lengkap</span>
                    </label>
                    <input
                        type="text"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        value="{{ old('nama_lengkap') }}"
                        maxlength="50"
                        placeholder="Masukkan nama lengkap"
                        class="input input-bordered @error('nama_lengkap') input-error @enderror"
                        required
                    />
                </div>

                <div class="form-control">
                    <label class="label" for="username">
                        <span class="label-text font-medium">Username</span>
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        maxlength="30"
                        placeholder="Masukkan username unik"
                        class="input input-bordered font-mono @error('username') input-error @enderror"
                        required
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label" for="password">
                            <span class="label-text font-medium">Password</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 6 karakter"
                            class="input input-bordered @error('password') input-error @enderror"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="label" for="password_confirmation">
                            <span class="label-text font-medium">Konfirmasi Password</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            class="input input-bordered"
                            required
                        />
                    </div>
                </div>

                <div class="form-control pt-1">
                    <label class="label cursor-pointer justify-start gap-3">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            class="checkbox checkbox-primary"
                            @checked(old('is_active', true))
                        />
                        <span class="label-text font-medium">Akun aktif dan dapat login</span>
                    </label>
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('pengguna.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>