<x-layout>
    <div class="p-6 max-w-2xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Edit Supplier</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Kode: <span class="font-mono font-semibold">{{ $supplier->id_supplier }}</span>
                </p>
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

        <!-- Form Edit Supplier -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm">
            <form action="{{ route('supplier.update', $supplier->id_supplier) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Kode Supplier -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Kode Supplier</span>
                        </label>
                        <input
                            type="text"
                            value="{{ $supplier->id_supplier }}"
                            class="input input-bordered font-mono bg-base-200"
                            disabled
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
                            value="{{ old('no_telp', $supplier->nomor_telepon) }}"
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
                        value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                        maxlength="50"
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
                        class="textarea textarea-bordered @error('alamat') textarea-error @enderror"
                    >{{ old('alamat', $supplier->alamat) }}</textarea>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('supplier.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>