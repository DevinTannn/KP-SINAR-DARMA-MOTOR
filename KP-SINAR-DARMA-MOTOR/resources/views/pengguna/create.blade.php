<x-layout>
    <div class="min-h-screen bg-base-200/50 py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary/10 text-primary">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 110-8 4 4 0 010 8zM9 11a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-2xl font-bold text-base-content">
                                Tambah Akun Pengguna
                            </h1>
                            <p class="text-sm text-base-content/60 mt-1">
                                Buat akun login baru untuk Pemilik atau Gudang.
                            </p>
                        </div>
                    </div>

                    <div>
                        <a href="{{ route('pengguna.index') }}"
                           class="btn btn-outline btn-primary btn-sm px-4">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 19l-7-7 7-7"/>
                            </svg>
                            Kembali ke Daftar
                        </a>
                    </div>

                </div>
            </div>

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div role="alert" class="alert alert-error mb-6 shadow-sm">
                    <svg class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>

                    <div>
                        <h3 class="font-semibold">Terdapat kesalahan pada input.</h3>
                        <ul class="list-disc list-inside text-sm mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- FORM CARD --}}
            <form action="{{ route('pengguna.store') }}"
                  method="POST"
                  class="bg-base-100 rounded-2xl border border-base-300 shadow-sm overflow-hidden">

                @csrf

                {{-- INFORMASI AKUN --}}
                <div class="p-5 sm:p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-primary/10 text-primary">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 110-8 4 4 0 010 8zM9 11a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-semibold text-base-content">
                                Informasi Akun
                            </h2>
                            <p class="text-xs text-base-content/60">
                                Masukkan identitas dan informasi pengguna.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">

                        {{-- ID PENGGUNA DAN ROLE --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div>
                                <label for="id_pengguna" class="label">
                                    <span class="label-text font-medium">ID Pengguna</span>
                                </label>

                                <input type="text"
                                       id="id_pengguna"
                                       name="id_pengguna"
                                       value="{{ old('id_pengguna', $nextId) }}"
                                       maxlength="5"
                                       class="input input-bordered input-sm w-full font-mono uppercase focus:border-primary @error('id_pengguna') input-error @enderror"
                                       placeholder="Contoh: PG001"
                                       required>

                                @error('id_pengguna')
                                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-base-content/50 mt-1">
                                    Maksimal 5 karakter.
                                </p>
                            </div>

                            <div>
                                <label for="role" class="label">
                                    <span class="label-text font-medium">Role Pengguna</span>
                                </label>

                                <select id="role"
                                        name="role"
                                        class="select select-bordered select-sm w-full focus:border-primary @error('role') select-error @enderror"
                                        required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="Pemilik" @selected(old('role') === 'Pemilik')>
                                        Pemilik
                                    </option>
                                    <option value="Gudang" @selected(old('role') === 'Gudang')>
                                        Gudang
                                    </option>
                                </select>

                                @error('role')
                                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-base-content/50 mt-1">
                                    Menentukan hak akses pengguna.
                                </p>
                            </div>

                        </div>

                        {{-- NAMA LENGKAP --}}
                        <div>
                            <label for="nama_lengkap" class="label">
                                <span class="label-text font-medium">Nama Lengkap</span>
                            </label>

                            <input type="text"
                                   id="nama_lengkap"
                                   name="nama_lengkap"
                                   value="{{ old('nama_lengkap') }}"
                                   maxlength="50"
                                   placeholder="Masukkan nama lengkap"
                                   class="input input-bordered input-sm w-full focus:border-primary @error('nama_lengkap') input-error @enderror"
                                   required>

                            @error('nama_lengkap')
                                <p class="text-error text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- USERNAME --}}
                        <div>
                            <label for="username" class="label">
                                <span class="label-text font-medium">Username</span>
                            </label>

                            <input type="text"
                                   id="username"
                                   name="username"
                                   value="{{ old('username') }}"
                                   maxlength="30"
                                   placeholder="Masukkan username unik"
                                   class="input input-bordered input-sm w-full font-mono focus:border-primary @error('username') input-error @enderror"
                                   required>

                            @error('username')
                                <p class="text-error text-xs mt-1">{{ $message }}</p>
                            @enderror

                            <p class="text-xs text-base-content/50 mt-1">
                                Username digunakan untuk login ke dalam sistem.
                            </p>
                        </div>

                    </div>
                </div>

                <div class="border-t border-base-300"></div>

                {{-- KEAMANAN AKUN --}}
                <div class="p-5 sm:p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-primary/10 text-primary">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-semibold text-base-content">
                                Keamanan Akun
                            </h2>
                            <p class="text-xs text-base-content/60">
                                Buat password untuk akun pengguna.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- PASSWORD --}}
                        <div>
                            <label for="password" class="label">
                                <span class="label-text font-medium">Password</span>
                            </label>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Minimal 6 karakter"
                                   class="input input-bordered input-sm w-full focus:border-primary @error('password') input-error @enderror"
                                   required>

                            @error('password')
                                <p class="text-error text-xs mt-1">{{ $message }}</p>
                            @enderror

                            <p class="text-xs text-base-content/50 mt-1">
                                Minimal 6 karakter.
                            </p>
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div>
                            <label for="password_confirmation" class="label">
                                <span class="label-text font-medium">Konfirmasi Password</span>
                            </label>

                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Ulangi password"
                                   class="input input-bordered input-sm w-full focus:border-primary"
                                   required>
                        </div>

                    </div>
                </div>

                <div class="border-t border-base-300"></div>

                {{-- STATUS AKUN --}}
                <div class="p-5 sm:p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-primary/10 text-primary">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-semibold text-base-content">
                                Status Akun
                            </h2>
                            <p class="text-xs text-base-content/60">
                                Atur status akun setelah dibuat.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 rounded-xl border border-base-300 p-4">
                        <div>
                            <p class="font-medium text-sm">Aktifkan Akun</p>
                            <p class="text-xs text-base-content/60 mt-1">
                                Pengguna dapat login jika status akun aktif.
                            </p>
                        </div>

                        <div class="shrink-0">
                            <input type="checkbox"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   class="toggle toggle-primary"
                                   @checked(old('is_active', true))>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL FORM --}}
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-base-300 bg-base-200/40 p-4 sm:px-6">

                    <a href="{{ route('pengguna.index') }}"
                       class="btn btn-outline btn-neutral btn-sm w-full sm:w-auto px-5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-primary btn-sm w-full sm:w-auto px-5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Akun
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-layout>