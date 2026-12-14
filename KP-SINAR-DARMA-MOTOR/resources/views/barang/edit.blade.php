<x-layout>
    <div class="p-6 max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Edit Barang</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Kode: <span class="font-mono font-semibold">{{ $barang->id_barang }}</span>
                </p>
            </div>
            <a href="{{ route('barang.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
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
            <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Kode Barang</span>
                    </label>
                    <input
                        type="text"
                        value="{{ $barang->id_barang }}"
                        class="input input-bordered font-mono bg-base-200"
                        disabled
                    />
                </div>

                <div class="form-control">
                    <label class="label" for="nama_barang">
                        <span class="label-text font-medium">Nama Barang</span>
                    </label>
                    <input
                        type="text"
                        id="nama_barang"
                        name="nama_barang"
                        value="{{ old('nama_barang', $barang->nama_barang) }}"
                        maxlength="50"
                        class="input input-bordered @error('nama_barang') input-error @enderror"
                        required
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label" for="merek">
                            <span class="label-text font-medium">Merek</span>
                        </label>
                        <input
                            type="text"
                            id="merek"
                            name="merek"
                            value="{{ old('merek', $barang->merek) }}"
                            maxlength="50"
                            class="input input-bordered @error('merek') input-error @enderror"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="label" for="kategori">
                            <span class="label-text font-medium">Kategori</span>
                        </label>
                        <input
                            type="text"
                            id="kategori"
                            name="kategori"
                            value="{{ old('kategori', $barang->kategori) }}"
                            maxlength="50"
                            list="kategori-list"
                            class="input input-bordered @error('kategori') input-error @enderror"
                            required
                        />
                        <datalist id="kategori-list">
                            <option value="Sparepart">
                            <option value="Oli">
                            <option value="Ban">
                            <option value="Aki">
                        </datalist>
                    </div>
                </div>

                <div class="form-control">
                    <label class="label" for="stok">
                        <span class="label-text font-medium">Stok</span>
                    </label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok', $barang->stok) }}"
                        min="0"
                        class="input input-bordered @error('stok') input-error @enderror"
                        required
                    />
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('barang.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>