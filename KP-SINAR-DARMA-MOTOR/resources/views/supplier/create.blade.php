<x-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 space-y-5">

        {{-- Header --}}
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 21h18M5 21V7l8-4 6 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                        Tambah Supplier
                    </h1>
                    <p class="text-xs sm:text-sm text-base-content/60 mt-0.5">
                        Tambahkan data pemasok baru ke dalam sistem.
                    </p>
                </div>
            </div>

            <a href="{{ route('supplier.index') }}"
                class="btn btn-ghost btn-sm shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- Error Validasi --}}
        @if ($errors->any())
            <div role="alert" class="alert alert-error rounded-xl text-sm">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46-1.73l-8.1 14.02z" />
                </svg>

                <div>
                    <p class="font-semibold mb-1">
                        Terdapat kesalahan pada input:
                    </p>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Form Tambah Supplier --}}
        <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm overflow-hidden">

            {{-- Form Header --}}
            <div class="p-4 sm:p-5 border-b-2 border-base-300">
                <h2 class="font-semibold text-base sm:text-lg">
                    Informasi Supplier
                </h2>
                <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                    Lengkapi informasi pemasok yang akan ditambahkan.
                </p>
            </div>

            <form action="{{ route('supplier.store') }}" method="POST">
                @csrf

                <div class="p-4 sm:p-5 space-y-4">

                    {{-- Kode Supplier --}}
                    <div class="form-control">
                        <label class="label" for="id_supplier">
                            <span class="label-text font-medium">
                                Kode Supplier
                            </span>
                            <span class="label-text-alt text-error">*</span>
                        </label>

                        <input
                            type="text"
                            id="id_supplier"
                            name="id_supplier"
                            value="{{ old('id_supplier', $nextId) }}"
                            maxlength="6"
                            placeholder="Contoh: SP0001"
                            class="input input-bordered w-full rounded-xl font-mono uppercase focus:outline-none focus:border-primary @error('id_supplier') input-error @enderror"
                            required
                        />

                        @error('id_supplier')
                            <label class="label">
                                <span class="label-text-alt text-error">
                                    {{ $message }}
                                </span>
                            </label>
                        @enderror
                    </div>

                    {{-- Nama Supplier --}}
                    <div class="form-control">
                        <label class="label" for="nama_supplier">
                            <span class="label-text font-medium">
                                Nama Supplier
                            </span>
                            <span class="label-text-alt text-error">*</span>
                        </label>

                        <input
                            type="text"
                            id="nama_supplier"
                            name="nama_supplier"
                            value="{{ old('nama_supplier') }}"
                            maxlength="50"
                            placeholder="Contoh: PT Maju Jaya Motor"
                            class="input input-bordered w-full rounded-xl focus:outline-none focus:border-primary @error('nama_supplier') input-error @enderror"
                            required
                        />

                        @error('nama_supplier')
                            <label class="label">
                                <span class="label-text-alt text-error">
                                    {{ $message }}
                                </span>
                            </label>
                        @enderror
                    </div>

                    {{-- Nomor Telepon --}}
                    <div class="form-control">
                        <label class="label" for="no_telp">
                            <span class="label-text font-medium">
                                Nomor Telepon
                            </span>
                        </label>

                        <input
                            type="text"
                            id="no_telp"
                            name="no_telp"
                            value="{{ old('no_telp') }}"
                            maxlength="20"
                            placeholder="Contoh: 081234567890"
                            class="input input-bordered w-full rounded-xl font-mono focus:outline-none focus:border-primary @error('no_telp') input-error @enderror"
                        />

                        @error('no_telp')
                            <label class="label">
                                <span class="label-text-alt text-error">
                                    {{ $message }}
                                </span>
                            </label>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="form-control">
                        <label class="label" for="alamat">
                            <span class="label-text font-medium">
                                Alamat
                            </span>
                        </label>

                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            maxlength="255"
                            placeholder="Masukkan alamat lengkap supplier"
                            class="textarea textarea-bordered w-full rounded-xl focus:outline-none focus:border-primary @error('alamat') textarea-error @enderror"
                        >{{ old('alamat') }}</textarea>

                        @error('alamat')
                            <label class="label">
                                <span class="label-text-alt text-error">
                                    {{ $message }}
                                </span>
                            </label>
                        @enderror
                    </div>

                </div>

                {{-- Footer --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 p-4 sm:p-5 border-t-2 border-base-300 bg-base-200/30">

                    <a href="{{ route('supplier.index') }}"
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
                                d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Supplier
                    </button>

                </div>
            </form>
        </div>

    </div>
</x-layout>