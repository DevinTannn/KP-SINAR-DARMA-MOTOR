<x-layout>
    <div class="p-6 max-w-2xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Tambah Supplier</h1>
                <p class="text-sm text-base-content/70 mt-1">Input data pemasok baru</p>
            </div>
            <a href="{{ route('supplier.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
        </div>

        <!-- Error Validasi -->
        @if ($errors->any())
            <div role="alert" class="alert alert-error text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah Supplier -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm">
            <form action="{{ route('supplier.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Kode Supplier -->
                    <div class="form-control">
                        <label class="label" for="id_supplier">
                            <span class="label-text font-medium">Kode Supplier</span>
                        </label>
                        <input
                            type="text"
                            id="id_supplier"
                            name="id_supplier"
                            value="{{ old('id_supplier', $nextId) }}"
                            maxlength="6"
                            class="input input-bordered font-mono uppercase @error('id_supplier') input-error @enderror"
                            required
                        />
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="form-control">
                        <label class="label" for="no_telp">
                            <span class="label-text font-medium">No. Telepon</span>
                        </label>
                        <input
                            type="text"
                            id="no_telp"
                            name="no_telp"
                            value="{{ old('no_telp') }}"
                            maxlength="20"
                            placeholder="Contoh: 081234567890"
                            class="input input-bordered font-mono @error('no_telp') input-error @enderror"
                        />
                    </div>
                </div>

                <!-- Nama Supplier -->
                <div class="form-control">
                    <label class="label" for="nama_supplier">
                        <span class="label-text font-medium">Nama Supplier</span>
                    </label>
                    <input
                        type="text"
                        id="nama_supplier"
                        name="nama_supplier"
                        value="{{ old('nama_supplier') }}"
                        maxlength="50"
                        placeholder="Contoh: PT Maju Jaya Motor"
                        class="input input-bordered @error('nama_supplier') input-error @enderror"
                        required
                    />
                </div>

                <!-- Alamat -->
                <div class="form-control">
                    <label class="label" for="alamat">
                        <span class="label-text font-medium">Alamat</span>
                    </label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="3"
                        maxlength="255"
                        placeholder="Alamat lengkap supplier"
                        class="textarea textarea-bordered @error('alamat') textarea-error @enderror"
                    >{{ old('alamat') }}</textarea>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('supplier.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>