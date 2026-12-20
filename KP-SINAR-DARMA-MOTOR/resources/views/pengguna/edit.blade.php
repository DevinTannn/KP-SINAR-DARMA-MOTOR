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
                                Edit Akun Pengguna
                            </h1>
                            <p class="text-sm text-base-content/60 mt-1">
                                Perbarui informasi dan pengaturan akun pengguna.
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
                <div class="alert alert-error mb-6 shadow-sm">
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
            <form action="{{ route('pengguna.update', $pengguna->id_pengguna) }}"
                  method="POST"
                  class="bg-base-100 rounded-2xl border border-base-300 shadow-sm overflow-hidden">

                @csrf
                @method('PUT')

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
                                Informasi dasar pengguna sistem.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">

                        {{-- ID PENGGUNA --}}
                        <div>
                            <label class="label">
                                <span class="label-text font-medium">ID Pengguna</span>
                            </label>

                            <input type="text"
                                   value="{{ $pengguna->id_pengguna }}"
                                   class="input input-bordered input-sm w-full bg-base-200"
                                   disabled>

                            <p class="text-xs text-base-content/50 mt-1">
                                ID pengguna tidak dapat diubah.
                            </p>
                        </div>

                        {{-- NAMA LENGKAP --}}
                        <div>
                            <label for="nama_lengkap" class="label">
                                <span class="label-text font-medium">Nama Lengkap</span>
                            </label>

                            <input type="text"
                                   name="nama_lengkap"
                                   id="nama_lengkap"
                                   value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}"
                                   class="input input-bordered input-sm w-full focus:border-primary @error('nama_lengkap') input-error @enderror"
                                   placeholder="Masukkan nama lengkap"
                                   maxlength="50"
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
                                   name="username"
                                   id="username"
                                   value="{{ old('username', $pengguna->username) }}"
                                   class="input input-bordered input-sm w-full focus:border-primary @error('username') input-error @enderror"
                                   placeholder="Masukkan username"
                                   maxlength="30"
                                   required>

                            @error('username')
                                <p class="text-error text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ROLE --}}
                        <div>
                            <label for="role" class="label">
                                <span class="label-text font-medium">Role Pengguna</span>
                            </label>

                            <select name="role"
                                    id="role"
                                    class="select select-bordered select-sm w-full focus:border-primary @error('role') select-error @enderror"
                                    required>
                                <option value="Pemilik"
                                    {{ old('role', $pengguna->role) == 'Pemilik' ? 'selected' : '' }}>
                                    Pemilik
                                </option>

                                <option value="Gudang"
                                    {{ old('role', $pengguna->role) == 'Gudang' ? 'selected' : '' }}>
                                    Gudang
                                </option>
                            </select>

                            @error('role')
                                <p class="text-error text-xs mt-1">{{ $message }}</p>
                            @enderror

                            <p class="text-xs text-base-content/50 mt-1">
                                Role menentukan hak akses pengguna di dalam sistem.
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
                                Ubah password jika diperlukan.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">

                        {{-- PASSWORD --}}
                        <div>
                            <label for="password" class="label">
                                <span class="label-text font-medium">Password Baru</span>
                            </label>

                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="input input-bordered input-sm w-full focus:border-primary @error('password') input-error @enderror"
                                   placeholder="Masukkan password baru">

                            @error('password')
                                <p class="text-error text-xs mt-1">{{ $message }}</p>
                            @enderror

                            <p class="text-xs text-base-content/50 mt-1">
                                Kosongkan jika tidak ingin mengubah password.
                                Minimal 6 karakter.
                            </p>
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div>
                            <label for="password_confirmation" class="label">
                                <span class="label-text font-medium">Konfirmasi Password Baru</span>
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   class="input input-bordered input-sm w-full focus:border-primary"
                                   placeholder="Ulangi password baru">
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
                                Atur apakah akun dapat digunakan untuk login.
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
                            <input type="hidden" name="is_active" value="0">

                            <input type="checkbox"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   class="toggle toggle-primary"
                                   @checked(old('is_active', $pengguna->is_active))>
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
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>
</x-layout>