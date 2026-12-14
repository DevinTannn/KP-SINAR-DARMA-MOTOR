<x-layout>
    <div class="p-6 max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Tambah Barang</h1>
                <p class="text-sm text-base-content/70 mt-1">Input data suku cadang atau barang baru ke gudang</p>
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
            <form action="{{ route('barang.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="form-control">
                    <label class="label" for="id_barang">
                        <span class="label-text font-medium">Kode Barang (Maks. 5 Karakter)</span>
                    </label>
                    <input
                        type="text"
                        id="id_barang"
                        name="id_barang"
                        value="{{ old('id_barang', $nextId) }}"
                        maxlength="5"
                        class="input input-bordered font-mono uppercase @error('id_barang') input-error @enderror"
                        required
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
                        value="{{ old('nama_barang') }}"
                        maxlength="50"
                        placeholder="Contoh: Kampas Rem Depan Beat"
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
                            value="{{ old('merek') }}"
                            maxlength="50"
                            placeholder="Contoh: Federal / Honda"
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
                            value="{{ old('kategori') }}"
                            maxlength="50"
                            list="kategori-list"
                            placeholder="Contoh: Sparepart / Oli"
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
                        <span class="label-text font-medium">Stok Awal</span>
                    </label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok', 0) }}"
                        min="0"
                        class="input input-bordered @error('stok') input-error @enderror"
                        required
                    />
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('barang.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>