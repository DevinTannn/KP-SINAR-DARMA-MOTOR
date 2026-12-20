<x-layout>
    @php
        $oldItems = old('items');

        if ($oldItems === null) {
            $oldItems = $barangMasuk->details->map(function ($detail) {
                return [
                    'id_barang' => $detail->id_barang,
                    'jumlah' => $detail->jumlah,
                    'harga_satuan' => $detail->harga_satuan,
                ];
            })->toArray();
        }

        $jumlahLamaPerBarang = $barangMasuk->details
            ->groupBy('id_barang')
            ->map(fn ($details) => $details->sum('jumlah'));

        $tanggalTransaksi = $barangMasuk->tanggal instanceof \Carbon\Carbon
            ? $barangMasuk->tanggal->format('Y-m-d')
            : $barangMasuk->tanggal;

        $kategoriList = $barangs
            ->pluck('kategori')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $barangData = $barangs->map(function ($barang) use ($jumlahLamaPerBarang) {
            return [
                'id' => $barang->id_barang,
                'kategori' => $barang->kategori,
                'merek' => $barang->merek,
                'nama' => $barang->nama_barang,
                'stok' => $barang->stok + ($jumlahLamaPerBarang[$barang->id_barang] ?? 0),
            ];
        })->values();

        $barangById = $barangs->keyBy('id_barang');
    @endphp

    <div class="max-w-5xl mx-auto p-4 sm:p-6 space-y-4">

        {{-- Header --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold">Edit Barang Masuk</h1>
                <p class="text-sm text-base-content/60 mt-1">
                    {{ $barangMasuk->id_barang_masuk }}
                </p>
            </div>

            <a href="{{ route('barang-masuk.index') }}"
                class="btn btn-ghost btn-sm gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M10 19l-7-7m0 0 7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- Error Validasi --}}
        @if ($errors->any())
            <div role="alert" class="alert alert-error text-sm">
                <div>
                    <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="list-disc list-inside mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Form --}}
        <form
            action="{{ route('barang-masuk.update', $barangMasuk->id_barang_masuk) }}"
            method="POST"
            id="formBarangMasuk"
            class="bg-base-100 border border-base-300 rounded-2xl shadow-sm overflow-hidden"
        >
            @csrf
            @method('PUT')

            {{-- Informasi Transaksi --}}
            <div class="p-4 sm:p-5 space-y-3">

                <div class="grid grid-cols-2 gap-3">
                    <div class="form-control">
                        <label class="label py-1">
                            <span class="label-text font-semibold text-sm">Kode Transaksi</span>
                        </label>

                        <input
                            type="text"
                            value="{{ $barangMasuk->id_barang_masuk }}"
                            class="input input-bordered input-sm sm:input-md w-full font-mono bg-base-200"
                            disabled
                        />
                    </div>

                    <div class="form-control">
                        <label for="tanggal" class="label py-1">
                            <span class="label-text font-semibold text-sm">Tanggal Masuk</span>
                        </label>

                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            value="{{ old('tanggal', $tanggalTransaksi) }}"
                            max="{{ date('Y-m-d') }}"
                            class="input input-bordered input-sm sm:input-md w-full @error('tanggal') input-error @enderror"
                            required
                        />

                        @error('tanggal')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-control">
                    <label for="id_supplier" class="label py-1">
                        <span class="label-text font-semibold text-sm">Supplier</span>
                    </label>

                    <select
                        id="id_supplier"
                        name="id_supplier"
                        class="select select-bordered select-sm sm:select-md w-full @error('id_supplier') select-error @enderror"
                        required
                    >
                        <option value="">-- Pilih supplier --</option>

                        @foreach ($suppliers as $supplier)
                            <option
                                value="{{ $supplier->id_supplier }}"
                                @selected(old('id_supplier', $barangMasuk->id_supplier) == $supplier->id_supplier)
                            >
                                {{ $supplier->id_supplier }} — {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_supplier')
                        <span class="text-error text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="border-t border-base-300"></div>

            {{-- Detail Barang --}}
            <div class="p-4 sm:p-5 space-y-4">

                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="font-bold">Daftar Barang</h2>
                        <p class="text-xs text-base-content/60 mt-1">
                            Ubah data barang atau tambahkan barang baru.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="tambahBarang"
                        class="btn btn-primary btn-sm gap-1"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah
                    </button>
                </div>

                <div id="daftarBarang" class="space-y-3">

                    @foreach ($oldItems as $index => $item)
                        @php
                            $selectedBarang = $barangById->get($item['id_barang'] ?? '');
                            $selectedKategori = $selectedBarang?->kategori ?? '';
                            $selectedMerek = $selectedBarang?->merek ?? '';
                        @endphp

                        <div class="item-row border border-base-300 rounded-xl p-3 space-y-3">

                            <div class="flex items-center justify-between">
                                <span class="badge badge-primary badge-outline nomor-item">
                                    Barang {{ $loop->iteration }}
                                </span>

                                <button
                                    type="button"
                                    class="btn btn-ghost btn-xs text-error hapus-barang"
                                    {{ count($oldItems) <= 1 ? 'disabled' : '' }}
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Hapus
                                </button>
                            </div>

                            {{-- Kategori --}}
                            <div class="form-control">
                                <label class="label py-1">
                                    <span class="label-text font-semibold text-sm">
                                        Kategori Barang
                                    </span>
                                </label>

                                <select
                                    class="select select-bordered select-sm sm:select-md w-full pilih-kategori"
                                    required
                                >
                                    <option value="">-- Pilih kategori --</option>

                                    @foreach ($kategoriList as $kategori)
                                        <option
                                            value="{{ $kategori }}"
                                            @selected($selectedKategori == $kategori)
                                        >
                                            {{ $kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Merek --}}
                            <div class="form-control">
                                <label class="label py-1">
                                    <span class="label-text font-semibold text-sm">
                                        Merek Barang
                                    </span>
                                </label>

                                <select
                                    class="select select-bordered select-sm sm:select-md w-full pilih-merek"
                                    required
                                    @disabled(!$selectedKategori)
                                >
                                    <option value="">-- Pilih merek --</option>
                                </select>
                            </div>

                            {{-- Nama Barang --}}
                            <div class="form-control">
                                <label class="label py-1">
                                    <span class="label-text font-semibold text-sm">
                                        Nama Barang
                                    </span>
                                </label>

                                <select
                                    name="items[{{ $index }}][id_barang]"
                                    data-selected="{{ $item['id_barang'] ?? '' }}"
                                    class="select select-bordered select-sm sm:select-md w-full pilih-barang"
                                    required
                                    @disabled(!$selectedMerek)
                                >
                                    <option value="">-- Pilih nama barang --</option>
                                </select>

                                <span class="text-xs text-base-content/50 mt-1 info-stok">
                                    Pilih barang untuk melihat stok tersedia.
                                </span>
                            </div>

                            {{-- Jumlah dan Harga --}}
                            <div class="grid grid-cols-2 gap-3">

                                <div class="form-control">
                                    <label class="label py-1">
                                        <span class="label-text font-semibold text-sm">Jumlah Masuk</span>
                                    </label>

                                    <div class="relative">
                                        <input
                                            type="number"
                                            name="items[{{ $index }}][jumlah]"
                                            value="{{ $item['jumlah'] ?? 1 }}"
                                            min="1"
                                            step="1"
                                            class="input input-bordered input-sm sm:input-md w-full pr-12 jumlah-barang"
                                            placeholder="Jumlah"
                                            required
                                        />

                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-base-content/50 pointer-events-none">
                                            Unit
                                        </span>
                                    </div>
                                </div>

                                <div class="form-control">
                                    <label class="label py-1">
                                        <span class="label-text font-semibold text-sm">Harga Satuan</span>
                                    </label>

                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-base-content/50 pointer-events-none">
                                            Rp
                                        </span>

                                        <input
                                            type="number"
                                            name="items[{{ $index }}][harga_satuan]"
                                            value="{{ $item['harga_satuan'] ?? '' }}"
                                            min="0.01"
                                            step="any"
                                            class="input input-bordered input-sm sm:input-md w-full pl-9 harga-barang"
                                            placeholder="Harga"
                                            required
                                        />
                                    </div>
                                </div>
                            </div>

                            {{-- Subtotal --}}
                            <div class="flex justify-between items-center border-t border-base-300 pt-2">
                                <span class="text-xs text-base-content/60">Subtotal</span>
                                <span class="font-bold text-sm subtotal-barang">Rp0</span>
                            </div>

                        </div>
                    @endforeach

                </div>

                {{-- Total --}}
                <div class="bg-primary/5 border border-primary/20 rounded-xl p-3">
                    <div class="flex justify-between items-center gap-3">
                        <span class="text-sm font-medium">Total Transaksi</span>

                        <span id="totalTransaksi" class="text-lg font-bold text-primary">
                            Rp0
                        </span>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="border-t border-base-300 bg-base-200/40 p-4 sm:px-5 flex flex-col-reverse sm:flex-row sm:justify-between gap-2">

                <a href="{{ route('barang-masuk.index') }}" class="btn btn-ghost btn-sm sm:btn-md">
                    Batal
                </a>

                <button type="submit" id="tombolSimpan" class="btn btn-primary btn-sm sm:btn-md gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Perubahan
                </button>

            </div>
        </form>
    </div>

    {{-- Template Barang Baru --}}
    <template id="templateBarang">
        <div class="item-row border border-base-300 rounded-xl p-3 space-y-3">

            <div class="flex items-center justify-between">
                <span class="badge badge-primary badge-outline nomor-item">
                    Barang
                </span>

                <button type="button" class="btn btn-ghost btn-xs text-error hapus-barang">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Hapus
                </button>
            </div>

            {{-- Kategori --}}
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-sm">Kategori Barang</span>
                </label>

                <select class="select select-bordered select-sm sm:select-md w-full pilih-kategori" required>
                    <option value="">-- Pilih kategori --</option>

                    @foreach ($kategoriList as $kategori)
                        <option value="{{ $kategori }}">{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Merek --}}
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-sm">Merek Barang</span>
                </label>

                <select class="select select-bordered select-sm sm:select-md w-full pilih-merek"
                    required disabled>
                    <option value="">-- Pilih merek --</option>
                </select>
            </div>

            {{-- Nama Barang --}}
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-sm">Nama Barang</span>
                </label>

                <select
                    class="select select-bordered select-sm sm:select-md w-full pilih-barang"
                    required disabled>
                    <option value="">-- Pilih nama barang --</option>
                </select>

                <span class="text-xs text-base-content/50 mt-1 info-stok">
                    Pilih barang untuk melihat stok tersedia.
                </span>
            </div>

            {{-- Jumlah dan Harga --}}
            <div class="grid grid-cols-2 gap-3">

                <div class="form-control">
                    <label class="label py-1">
                        <span class="label-text font-semibold text-sm">Jumlah Masuk</span>
                    </label>

                    <div class="relative">
                        <input
                            type="number"
                            name="items[INDEX][jumlah]"
                            value="1"
                            min="1"
                            step="1"
                            class="input input-bordered input-sm sm:input-md w-full pr-12 jumlah-barang"
                            placeholder="Jumlah"
                            required
                        />

                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-base-content/50 pointer-events-none">
                            Unit
                        </span>
                    </div>
                </div>

                <div class="form-control">
                    <label class="label py-1">
                        <span class="label-text font-semibold text-sm">Harga Satuan</span>
                    </label>

                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-base-content/50 pointer-events-none">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="items[INDEX][harga_satuan]"
                            min="0.01"
                            step="any"
                            class="input input-bordered input-sm sm:input-md w-full pl-9 harga-barang"
                            placeholder="Harga"
                            required
                        />
                    </div>
                </div>
            </div>

            {{-- Subtotal --}}
            <div class="flex justify-between items-center border-t border-base-300 pt-2">
                <span class="text-xs text-base-content/60">Subtotal</span>
                <span class="font-bold text-sm subtotal-barang">Rp0</span>
            </div>

        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const daftarBarang = document.getElementById('daftarBarang');
            const templateBarang = document.getElementById('templateBarang');
            const tombolTambah = document.getElementById('tambahBarang');
            const totalTransaksi = document.getElementById('totalTransaksi');
            const form = document.getElementById('formBarangMasuk');
            const tombolSimpan = document.getElementById('tombolSimpan');

            const daftarDataBarang = @json($barangData);

            // Menghindari penggunaan index yang sama ketika menambah barang.
            let nextIndex = Math.max(
                -1,
                ...Array.from(
                    daftarBarang.querySelectorAll('.pilih-barang')
                ).map(select => {
                    const match = select.name.match(/items\[(\d+)\]/);
                    return match ? Number(match[1]) : -1;
                })
            ) + 1;

            function formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0
                }).format(angka || 0);
            }

            function tambahOption(select, value, label) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = label;
                select.appendChild(option);
            }

            // Mengisi pilihan merek berdasarkan kategori.
            function isiMerek(row, kategori, merekTerpilih = '') {
                const selectMerek = row.querySelector('.pilih-merek');
                const selectBarang = row.querySelector('.pilih-barang');

                selectMerek.innerHTML = '<option value="">-- Pilih merek --</option>';
                selectBarang.innerHTML = '<option value="">-- Pilih nama barang --</option>';

                selectMerek.disabled = !kategori;
                selectBarang.disabled = true;

                if (!kategori) return;

                const merekList = [...new Set(
                    daftarDataBarang
                        .filter(barang => barang.kategori === kategori)
                        .map(barang => barang.merek)
                        .filter(merek => merek)
                )].sort((a, b) => a.localeCompare(b, 'id'));

                merekList.forEach(merek => {
                    tambahOption(selectMerek, merek, merek);
                });

                if (merekTerpilih && merekList.includes(merekTerpilih)) {
                    selectMerek.value = merekTerpilih;
                }

                if (selectMerek.value) {
                    isiNamaBarang(row);
                }
            }

            // Mengisi pilihan nama barang berdasarkan kategori dan merek.
            function isiNamaBarang(row, barangTerpilih = '') {
                const kategori = row.querySelector('.pilih-kategori').value;
                const merek = row.querySelector('.pilih-merek').value;
                const selectBarang = row.querySelector('.pilih-barang');

                selectBarang.innerHTML = '<option value="">-- Pilih nama barang --</option>';
                selectBarang.disabled = !kategori || !merek;

                if (!kategori || !merek) {
                    perbaruiStok(row);
                    return;
                }

                const barangList = daftarDataBarang.filter(barang =>
                    barang.kategori === kategori &&
                    barang.merek === merek
                );

                barangList.forEach(barang => {
                    tambahOption(
                        selectBarang,
                        barang.id,
                        `${barang.nama} (${barang.id}) | Stok: ${barang.stok}`
                    );
                });

                if (
                    barangTerpilih &&
                    barangList.some(barang =>
                        String(barang.id) === String(barangTerpilih)
                    )
                ) {
                    selectBarang.value = barangTerpilih;
                }

                perbaruiStok(row);
            }

            // Menampilkan stok barang.
            function perbaruiStok(row) {
                const selectBarang = row.querySelector('.pilih-barang');
                const infoStok = row.querySelector('.info-stok');

                const barang = daftarDataBarang.find(item =>
                    String(item.id) === String(selectBarang.value)
                );

                if (!barang) {
                    infoStok.textContent = 'Pilih barang untuk melihat stok tersedia.';
                    infoStok.classList.remove('text-primary');
                    return;
                }

                infoStok.textContent =
                    `Stok saat ini (termasuk transaksi ini): ${barang.stok} unit`;

                infoStok.classList.add('text-primary');
            }

            // Menghitung subtotal dan total transaksi.
            function hitungTotal() {
                let total = 0;

                daftarBarang.querySelectorAll('.item-row').forEach(row => {
                    const jumlah = Number(
                        row.querySelector('.jumlah-barang').value
                    ) || 0;

                    const harga = Number(
                        row.querySelector('.harga-barang').value
                    ) || 0;

                    const subtotal = jumlah * harga;

                    row.querySelector('.subtotal-barang').textContent =
                        formatRupiah(subtotal);

                    total += subtotal;
                });

                totalTransaksi.textContent = formatRupiah(total);
            }

            // Memperbarui nomor barang.
            function perbaruiNomor() {
                const rows = daftarBarang.querySelectorAll('.item-row');

                rows.forEach((row, index) => {
                    row.querySelector('.nomor-item').textContent =
                        'Barang ' + (index + 1);

                    row.querySelector('.hapus-barang').disabled =
                        rows.length <= 1;
                });
            }

            // Mencegah barang yang sama dipilih dua kali.
            function perbaruiPilihanBarang() {
                const rows = Array.from(
                    daftarBarang.querySelectorAll('.item-row')
                );

                const pilihanTerpakai = rows
                    .map(row => row.querySelector('.pilih-barang').value)
                    .filter(value => value !== '');

                rows.forEach(row => {
                    const select = row.querySelector('.pilih-barang');

                    Array.from(select.options).forEach(option => {
                        if (!option.value) return;

                        option.disabled =
                            pilihanTerpakai.includes(option.value) &&
                            option.value !== select.value;
                    });
                });
            }

            // Memasang event pada setiap baris.
            function pasangEvent(row) {
                const kategori = row.querySelector('.pilih-kategori');
                const merek = row.querySelector('.pilih-merek');
                const barang = row.querySelector('.pilih-barang');

                kategori.addEventListener('change', function () {
                    isiMerek(row, this.value);
                    perbaruiPilihanBarang();
                });

                merek.addEventListener('change', function () {
                    isiNamaBarang(row);
                    perbaruiPilihanBarang();
                });

                barang.addEventListener('change', function () {
                    perbaruiStok(row);
                    perbaruiPilihanBarang();
                });
            }

            // Memuat kembali data lama saat halaman edit dibuka.
            function inisialisasiRow(row) {
                const selectBarang = row.querySelector('.pilih-barang');

                // Ambil ID barang dari data yang sebelumnya tersimpan.
                const barangLama = selectBarang.dataset.selected || '';

                if (barangLama) {
                    const data = daftarDataBarang.find(item =>
                        String(item.id) === String(barangLama)
                    );

                    if (data) {
                        // Pilih kategori lama.
                        row.querySelector('.pilih-kategori').value =
                            data.kategori;

                        // Isi dan pilih merek lama.
                        isiMerek(row, data.kategori, data.merek);

                        // Isi dan pilih nama barang lama.
                        isiNamaBarang(row, data.id);

                        selectBarang.value = data.id;
                    }
                }

                pasangEvent(row);
                perbaruiStok(row);
            }

            // Menambahkan baris barang baru.
            function tambahBarang() {
                const html = templateBarang.innerHTML.replace(
                    /INDEX/g,
                    nextIndex
                );

                daftarBarang.insertAdjacentHTML('beforeend', html);
                nextIndex++;

                const rows = daftarBarang.querySelectorAll('.item-row');
                const rowBaru = rows[rows.length - 1];

                pasangEvent(rowBaru);

                perbaruiNomor();
                perbaruiPilihanBarang();
                hitungTotal();

                rowBaru.querySelector('.pilih-kategori').focus();
            }

            tombolTambah.addEventListener('click', tambahBarang);

            // Menghapus baris barang.
            daftarBarang.addEventListener('click', function (event) {
                const tombolHapus = event.target.closest('.hapus-barang');

                if (!tombolHapus) return;

                const rows = daftarBarang.querySelectorAll('.item-row');

                if (rows.length <= 1) return;

                tombolHapus.closest('.item-row').remove();

                perbaruiNomor();
                perbaruiPilihanBarang();
                hitungTotal();
            });

            // Menghitung ulang ketika jumlah atau harga berubah.
            daftarBarang.addEventListener('input', function (event) {
                if (
                    event.target.classList.contains('jumlah-barang') ||
                    event.target.classList.contains('harga-barang')
                ) {
                    hitungTotal();
                }
            });

            // Validasi sebelum menyimpan.
            form.addEventListener('submit', function (event) {
                const rows = daftarBarang.querySelectorAll('.item-row');
                const barangDipilih = [];

                for (const row of rows) {
                    const kategori = row.querySelector('.pilih-kategori');
                    const merek = row.querySelector('.pilih-merek');
                    const select = row.querySelector('.pilih-barang');
                    const jumlah = row.querySelector('.jumlah-barang');
                    const harga = row.querySelector('.harga-barang');

                    if (!kategori.value) {
                        event.preventDefault();
                        kategori.focus();
                        alert('Silakan pilih kategori barang.');
                        return;
                    }

                    if (!merek.value) {
                        event.preventDefault();
                        merek.focus();
                        alert('Silakan pilih merek barang.');
                        return;
                    }

                    if (!select.value) {
                        event.preventDefault();
                        select.focus();
                        alert('Silakan pilih nama barang.');
                        return;
                    }

                    if (barangDipilih.includes(select.value)) {
                        event.preventDefault();
                        select.focus();
                        alert('Barang yang sama tidak boleh dipilih lebih dari satu kali.');
                        return;
                    }

                    barangDipilih.push(select.value);

                    if (
                        !jumlah.value ||
                        !Number.isInteger(Number(jumlah.value)) ||
                        Number(jumlah.value) < 1
                    ) {
                        event.preventDefault();
                        jumlah.focus();
                        alert('Jumlah barang minimal 1.');
                        return;
                    }

                    if (
                        !harga.value ||
                        !Number.isFinite(Number(harga.value)) ||
                        Number(harga.value) <= 0
                    ) {
                        event.preventDefault();
                        harga.focus();
                        alert('Harga satuan harus lebih besar dari 0.');
                        return;
                    }
                }

                const tanggal = document.getElementById('tanggal');
                const supplier = document.getElementById('id_supplier');

                if (!tanggal.value) {
                    event.preventDefault();
                    tanggal.focus();
                    alert('Silakan isi tanggal masuk.');
                    return;
                }

                if (!supplier.value) {
                    event.preventDefault();
                    supplier.focus();
                    alert('Silakan pilih supplier.');
                    return;
                }

                tombolSimpan.disabled = true;
                tombolSimpan.innerHTML = `
                    <span class="loading loading-spinner loading-sm"></span>
                    Menyimpan...
                `;
            });

            // Inisialisasi semua barang lama.
            daftarBarang.querySelectorAll('.item-row').forEach(row => {
                inisialisasiRow(row);
            });

            perbaruiNomor();
            perbaruiPilihanBarang();
            hitungTotal();
        });
    </script>
</x-layout>