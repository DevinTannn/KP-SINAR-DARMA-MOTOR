<x-layout>
    <div class="max-w-3xl mx-auto p-4 sm:p-6 space-y-5">

        {{-- Header --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('barang.index') }}"
                class="btn btn-ghost btn-circle btn-sm sm:btn-md"
                aria-label="Kembali ke daftar barang">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            <div class="min-w-0">
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                    Tambah Barang
                </h1>
                <p class="text-sm text-base-content/60 mt-1">
                    Tambahkan data barang baru ke inventaris gudang.
                </p>
            </div>
        </div>

        {{-- Error umum --}}
        @if ($errors->any())
            <div role="alert" class="alert alert-error rounded-xl text-sm">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z" />
                </svg>

                <div>
                    <p class="font-semibold">Periksa kembali data Anda.</p>
                    <ul class="list-disc list-inside mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Form --}}
        <div class="bg-base-100 border border-base-300/70 rounded-2xl shadow-sm overflow-hidden">

            {{-- Form heading --}}
            <div class="p-5 sm:p-6 border-b border-base-300/70">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-semibold text-base sm:text-lg">
                            Informasi Barang
                        </h2>
                        <p class="text-xs sm:text-sm text-base-content/60 mt-0.5">
                            Lengkapi informasi barang yang akan disimpan.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('barang.store') }}" method="POST">
                @csrf

                <div class="p-5 sm:p-6 space-y-5">

                    {{-- ID Barang --}}
                    <div class="form-control">
                        <label for="id_barang" class="label pb-2">
                            <span class="label-text font-semibold">
                                ID Barang
                            </span>
                            <span class="badge badge-success badge-sm">
                                Otomatis
                            </span>
                        </label>

                        <div class="relative">
                            <input
                                type="text"
                                id="id_barang"
                                name="id_barang"
                                value="{{ $nextId }}"
                                maxlength="10"
                                readonly
                                class="input input-bordered w-full h-12 bg-base-200/70 font-mono font-bold tracking-wider text-primary cursor-not-allowed"
                            />

                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5 text-success"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </div>

                        <label class="label pt-1">
                            <span class="label-text-alt text-base-content/60">
                                ID dibuat otomatis oleh sistem dan tidak dapat diubah.
                            </span>
                        </label>
                    </div>

                    {{-- Nama Barang --}}
                    <div class="form-control">
                        <label for="nama_barang" class="label pb-2">
                            <span class="label-text font-semibold">
                                Nama Barang
                            </span>
                            <span class="text-error text-xs">Wajib diisi</span>
                        </label>

                        <input
                            type="text"
                            id="nama_barang"
                            name="nama_barang"
                            value="{{ old('nama_barang') }}"
                            maxlength="50"
                            placeholder="Contoh: Kampas Rem Depan Beat"
                            class="input input-bordered w-full h-12 @error('nama_barang') input-error @enderror"
                            required
                            autofocus
                        />

                        @error('nama_barang')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Merek dan Kategori --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div class="form-control">
                            <label for="merek" class="label pb-2">
                                <span class="label-text font-semibold">
                                    Merek
                                </span>
                                <span class="text-error text-xs">Wajib diisi</span>
                            </label>

                            <input
                                type="text"
                                id="merek"
                                name="merek"
                                value="{{ old('merek') }}"
                                maxlength="50"
                                placeholder="Contoh: Honda"
                                class="input input-bordered w-full h-12 @error('merek') input-error @enderror"
                                required
                            />

                            @error('merek')
                                <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-control">
                            <label for="kategori" class="label pb-2">
                                <span class="label-text font-semibold">
                                    Kategori
                                </span>
                                <span class="text-error text-xs">Wajib diisi</span>
                            </label>

                            <input
                                type="text"
                                id="kategori"
                                name="kategori"
                                value="{{ old('kategori') }}"
                                maxlength="50"
                                list="kategori-list"
                                placeholder="Pilih atau ketik kategori"
                                class="input input-bordered w-full h-12 @error('kategori') input-error @enderror"
                                required
                            />

                            <datalist id="kategori-list">
                                <option value="Sparepart">
                                <option value="Oli">
                                <option value="Ban">
                                <option value="Aki">
                            </datalist>

                            @error('kategori')
                                <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    {{-- Stok Awal --}}
                    <div class="form-control">
                        <label for="stok" class="label pb-2">
                            <span class="label-text font-semibold">
                                Stok Awal
                            </span>
                            <span class="text-error text-xs">Wajib diisi</span>
                        </label>

                        <input
                            type="number"
                            id="stok"
                            name="stok"
                            value="{{ old('stok', 0) }}"
                            min="0"
                            placeholder="Masukkan jumlah stok"
                            class="input input-bordered w-full h-12 @error('stok') input-error @enderror"
                            required
                        />

                        @error('stok')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror

                        <label class="label pt-1">
                            <span class="label-text-alt text-base-content/60">
                                Masukkan jumlah stok awal barang yang tersedia.
                            </span>
                        </label>
                    </div>

                </div>

                {{-- Footer Form --}}
                <div class="p-5 sm:px-6 border-t border-base-300/70 bg-base-200/30">
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
                        <a href="{{ route('barang.index') }}"
                            class="btn btn-ghost w-full sm:w-auto">
                            Batal
                        </a>

                        <button type="submit"
                            class="btn btn-primary w-full sm:w-auto">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Simpan Barang
                        </button>
                    </div>
                </div>

            </form>
        </div>

        {{-- Informasi tambahan --}}
        <div class="flex items-start gap-2 px-1 text-xs text-base-content/60">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4 shrink-0 mt-0.5"
                fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z" />
            </svg>
            <p>
                Pastikan informasi barang sudah benar sebelum disimpan.
                ID barang akan menjadi identitas tetap untuk setiap barang.
            </p>
        </div>

    </div>
</x-layout>