<x-layout>
    <div class="p-6 max-w-2xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between bg-base-100 p-6 rounded-box shadow-sm">
            <div>
                <h1 class="text-2xl font-bold">Catat Barang Keluar</h1>
                <p class="text-sm text-base-content/70 mt-1">Stok barang akan otomatis berkurang sesuai jumlah keluar</p>
            </div>
            <a href="{{ route('barang-keluar.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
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

        <!-- Form Barang Keluar -->
        <div class="bg-base-100 p-6 rounded-box shadow-sm">
            <form action="{{ route('barang-keluar.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label" for="id_barang_keluar">
                            <span class="label-text font-medium">Kode Transaksi (Maks. 5 Karakter)</span>
                        </label>
                        <input
                            type="text"
                            id="id_barang_keluar"
                            name="id_barang_keluar"
                            value="{{ old('id_barang_keluar', $nextId) }}"
                            maxlength="5"
                            class="input input-bordered font-mono uppercase @error('id_barang_keluar') input-error @enderror"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="label" for="tanggal">
                            <span class="label-text font-medium">Tanggal Keluar</span>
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
                        <span class="label-text font-medium">Barang (Stok Tersedia)</span>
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
                    <label class="label" for="jumlah">
                        <span class="label-text font-medium">Jumlah Keluar</span>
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
                    <label class="label" for="keterangan">
                        <span class="label-text font-medium">Keterangan (Opsional)</span>
                    </label>
                    <input
                        type="text"
                        id="keterangan"
                        name="keterangan"
                        value="{{ old('keterangan') }}"
                        maxlength="255"
                        placeholder="Contoh: Penjualan bengkel / servis"
                        class="input input-bordered @error('keterangan') input-error @enderror"
                    />
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('barang-keluar.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Barang Keluar</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>