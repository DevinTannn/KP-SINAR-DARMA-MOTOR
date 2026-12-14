<x-layout>
    <div class="p-6 max-w-2xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Catat Barang Masuk</h1>
                <p class="text-sm text-base-content/70 mt-1">Stok barang akan otomatis bertambah setelah disimpan</p>
            </div>
            <a href="{{ route('barang-masuk.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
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

        <!-- Form Barang Masuk -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm">
            <form action="{{ route('barang-masuk.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label" for="id_barang_masuk">
                            <span class="label-text font-medium">Kode Transaksi (Maks. 5 Karakter)</span>
                        </label>
                        <input
                            type="text"
                            id="id_barang_masuk"
                            name="id_barang_masuk"
                            value="{{ old('id_barang_masuk', $nextId) }}"
                            maxlength="5"
                            class="input input-bordered font-mono uppercase @error('id_barang_masuk') input-error @enderror"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="label" for="tanggal">
                            <span class="label-text font-medium">Tanggal Masuk</span>
                        </label>
                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                            class="input input-bordered @error('tanggal') input-error @enderror"
                            required
                        />
                    </div>
                </div>

                <div class="form-control">
                    <label class="label" for="id_barang">
                        <span class="label-text font-medium">Barang</span>
                    </label>
                    <select
                        id="id_barang"
                        name="id_barang"
                        class="select select-bordered @error('id_barang') select-error @enderror"
                        required
                    >
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $barang)
                            <option value="{{ $barang->id_barang }}" @selected(old('id_barang') === $barang->id_barang)>
                                {{ $barang->id_barang }} — {{ $barang->nama_barang }} ({{ $barang->merek }}) | Stok: {{ $barang->stok }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-control">
                    <label class="label" for="id_supplier">
                        <span class="label-text font-medium">Supplier</span>
                    </label>
                    <select
                        id="id_supplier"
                        name="id_supplier"
                        class="select select-bordered @error('id_supplier') select-error @enderror"
                        required
                    >
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id_supplier }}" @selected(old('id_supplier') === $supplier->id_supplier)>
                                {{ $supplier->id_supplier }} — {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label" for="jumlah">
                            <span class="label-text font-medium">Jumlah Masuk</span>
                        </label>
                        <input
                            type="number"
                            id="jumlah"
                            name="jumlah"
                            value="{{ old('jumlah', 1) }}"
                            min="1"
                            class="input input-bordered @error('jumlah') input-error @enderror"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="label" for="harga_satuan">
                            <span class="label-text font-medium">Harga Beli Satuan (Rp)</span>
                        </label>
                        <input
                            type="number"
                            id="harga_satuan"
                            name="harga_satuan"
                            value="{{ old('harga_satuan', 0) }}"
                            min="0"
                            step="any"
                            class="input input-bordered @error('harga_satuan') input-error @enderror"
                            required
                        />
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('barang-masuk.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Barang Masuk</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>