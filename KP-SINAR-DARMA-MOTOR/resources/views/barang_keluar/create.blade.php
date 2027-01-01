<x-layout>
    @php
        $oldItems = old('items', [
            ['id_barang' => '', 'jumlah' => 1]
        ]);

        $kategoriList = $barangs
            ->pluck('kategori')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $barangData = $barangs->map(function ($barang) {
            return [
                'id' => $barang->id_barang,
                'kategori' => $barang->kategori,
                'merek' => $barang->merek,
                'nama' => $barang->nama_barang,
                'stok' => $barang->stok,
            ];
        })->values();

        $barangById = $barangs->keyBy('id_barang');
    @endphp

    <div class="p-4 sm:p-6 space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-base-100 p-5 sm:p-6 rounded-2xl border-2 border-base-300 shadow-sm">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <a href="{{ route('barang-keluar.index') }}"
                        class="text-sm text-base-content/60 hover:text-primary transition-colors">
                        Barang Keluar
                    </a>
                    <span class="text-base-content/40">/</span>
                    <span class="text-sm font-medium">Tambah Transaksi</span>
                </div>

                <h1 class="text-2xl font-bold">
                    Tambah Barang Keluar
                </h1>

                <p class="text-sm text-base-content/70 mt-1">
                    Catat pengeluaran barang dalam satu transaksi.
                </p>
            </div>

            <a href="{{ route('barang-keluar.index') }}"
                class="btn btn-outline btn-neutral btn-sm sm:btn-md shrink-0 gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M10 19l-7-7m0 0 7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        <!-- Notifikasi Error Client-Side (saat submit belum lengkap) -->
        <div id="clientFormAlert" role="alert" class="hidden alert alert-warning rounded-xl shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z" />
            </svg>
            <div>
                <p class="font-semibold">Periksa kembali data barang keluar:</p>
                <ul id="clientFormAlertList" class="list-disc list-inside mt-1 text-sm"></ul>
            </div>
        </div>

        <!-- Error Validasi -->
        @if ($errors->any())
            <div role="alert" class="alert alert-error rounded-xl shadow-sm">
                <div>
                    <p class="font-semibold">Periksa kembali data berikut:</p>
                    <ul class="list-disc list-inside mt-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('barang-keluar.store') }}"
            method="POST"
            id="formBarangKeluar"
            novalidate
            class="space-y-6">

            @csrf

            <!-- Informasi Utama -->
            <div class="bg-base-100 border-2 border-base-300 rounded-2xl p-5 sm:p-6 shadow-sm space-y-5">

                <div>
                    <h2 class="font-bold text-lg">
                        Informasi Transaksi
                    </h2>
                    <p class="text-sm text-base-content/60 mt-1">
                        Lengkapi informasi pengeluaran barang.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">

                    <!-- Kode Transaksi -->
                    <div class="form-control">
                        <label for="id_barang_keluar" class="label py-1">
                            <span class="label-text font-semibold text-sm">
                                Kode Transaksi
                            </span>
                        </label>

                        <input
                            type="text"
                            id="id_barang_keluar"
                            value="{{ $nextId }}"
                            class="input input-bordered w-full bg-base-200 font-mono font-semibold"
                            readonly
                        />

                        <span class="text-xs text-base-content/50 mt-1">
                            Kode transaksi dibuat otomatis oleh sistem.
                        </span>
                    </div>

                    <!-- Tanggal -->
                    <div class="form-control">
                        <label for="tanggal" class="label py-1">
                            <span class="label-text font-semibold text-sm">
                                Tanggal Keluar
                            </span>
                        </label>

                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                            max="{{ date('Y-m-d') }}"
                            class="input input-bordered w-full @error('tanggal') input-error @enderror"
                            required
                        />

                        <p id="notif_tanggal" class="hidden text-error text-xs mt-1 font-medium">
                            Tanggal keluar belum diisi.
                        </p>

                        @error('tanggal')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Daftar Barang -->
            <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm overflow-hidden">

                <!-- Header Daftar Barang -->
                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-base-300">
                    <div>
                        <h2 class="font-bold text-lg">
                            Daftar Barang
                        </h2>
                        <p class="text-sm text-base-content/60 mt-1">
                            <span id="jumlahItem">{{ count($oldItems) }}</span> barang ditambahkan
                        </p>
                    </div>

                    <button type="button"
                        id="tambahBarang"
                        class="btn btn-primary btn-sm sm:btn-md gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Barang
                    </button>
                </div>

                <!-- Isi Daftar Barang -->
                <div class="p-4 sm:p-6 space-y-4" id="daftarBarang">

                    @foreach ($oldItems as $index => $item)
                        @php
                            $oldIdBarang = $item['id_barang'] ?? '';
                            $selectedBarang = $barangById->get($oldIdBarang);
                            $selectedKategori = $selectedBarang?->kategori ?? '';
                            $selectedMerek = $selectedBarang?->merek ?? '';
                        @endphp

                        <div class="item-row border-2 border-base-300 rounded-xl p-4 sm:p-5 space-y-4">

                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="badge badge-primary badge-outline nomor-badge">
                                        {{ $loop->iteration }}
                                    </span>
                                    <span class="font-semibold text-sm">
                                        Barang <span class="nomor-item">{{ $loop->iteration }}</span>
                                    </span>
                                </div>

                                <button type="button"
                                    class="btn btn-outline btn-error btn-xs hapus-barang {{ count($oldItems) <= 1 ? 'hidden' : '' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Hapus
                                </button>
                            </div>

                            <!-- Kategori -->
                            <div class="form-control">
                                <label class="label py-1">
                                    <span class="label-text font-semibold text-sm">
                                        Kategori Barang
                                    </span>
                                </label>

                                <select class="select select-bordered w-full pilih-kategori"
                                    required>
                                    <option value="">Pilih kategori</option>

                                    @foreach ($kategoriList as $kategori)
                                        <option
                                            value="{{ $kategori }}"
                                            @selected($selectedKategori == $kategori)
                                        >
                                            {{ $kategori }}
                                        </option>
                                    @endforeach
                                </select>

                                <p class="hidden text-error text-xs mt-1 font-medium notif-kategori">
                                    Kategori barang belum dipilih.
                                </p>
                            </div>

                            <!-- Merek -->
                            <div class="form-control">
                                <label class="label py-1">
                                    <span class="label-text font-semibold text-sm">
                                        Merek Barang
                                    </span>
                                </label>

                                <select
                                    class="select select-bordered w-full pilih-merek"
                                    required
                                    @disabled(!$selectedKategori)
                                >
                                    <option value="">Pilih merek</option>
                                </select>

                                <p class="hidden text-error text-xs mt-1 font-medium notif-merek">
                                    Merek barang belum dipilih.
                                </p>
                            </div>

                            <!-- Nama Barang -->
                            <div class="form-control">
                                <label class="label py-1">
                                    <span class="label-text font-semibold text-sm">
                                        Nama Barang
                                    </span>
                                </label>

                                <select
                                    name="items[{{ $index }}][id_barang]"
                                    data-old-barang="{{ $oldIdBarang }}"
                                    class="select select-bordered w-full pilih-barang"
                                    required
                                    @disabled(!$selectedMerek)
                                >
                                    <option value="">Pilih nama barang</option>
                                    @if ($selectedBarang)
                                        <option value="{{ $selectedBarang->id_barang }}" selected>
                                            {{ $selectedBarang->nama_barang }} ({{ $selectedBarang->id_barang }}) | Stok: {{ $selectedBarang->stok }}
                                        </option>
                                    @endif
                                </select>

                                <span class="text-xs text-base-content/50 mt-1 info-stok">
                                    Pilih barang untuk melihat stok tersedia.
                                </span>

                                <p class="hidden text-error text-xs mt-1 font-medium notif-barang">
                                    Nama barang belum dipilih.
                                </p>
                            </div>

                            <!-- Jumlah -->
                            <div class="form-control">
                                <label class="label py-1">
                                    <span class="label-text font-semibold text-sm">
                                        Jumlah Keluar
                                    </span>
                                </label>

                                <div class="relative">
                                    <input
                                        type="number"
                                        name="items[{{ $index }}][jumlah]"
                                        value="{{ $item['jumlah'] ?? 1 }}"
                                        min="1"
                                        step="1"
                                        class="input input-bordered w-full pr-14 jumlah-barang"
                                        placeholder="Jumlah"
                                        required
                                    />

                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-base-content/50 pointer-events-none">
                                        Unit
                                    </span>
                                </div>

                                <span class="text-xs text-base-content/50 mt-1 info-jumlah">
                                    Jumlah tidak boleh melebihi stok tersedia.
                                </span>

                                <p class="hidden text-error text-xs mt-1 font-medium notif-jumlah">
                                    Jumlah keluar belum diisi.
                                </p>
                            </div>

                        </div>
                    @endforeach

                </div>

                <!-- Total -->
                <div class="border-t border-primary/20 bg-primary/5 p-5 sm:p-6">
                    <div class="flex justify-between items-center gap-3">
                        <div>
                            <p class="font-semibold text-sm">
                                Total Barang Keluar
                            </p>
                            <p class="text-xs text-base-content/60 mt-1">
                                Total seluruh unit barang yang dikeluarkan
                            </p>
                        </div>

                        <span id="totalJumlah"
                            class="text-xl sm:text-2xl font-bold text-primary whitespace-nowrap">
                            0 Unit
                        </span>
                    </div>
                </div>

            </div>

            <!-- Keterangan -->
            <div class="bg-base-100 border-2 border-base-300 rounded-2xl p-5 sm:p-6 shadow-sm">
                <div class="form-control">
                    <label for="keterangan" class="label py-1">
                        <span class="label-text font-semibold text-sm">
                            Keterangan
                        </span>

                        <span class="label-text-alt text-base-content/50">
                            Opsional
                        </span>
                    </label>

                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="3"
                        maxlength="255"
                        placeholder="Contoh: Penjualan, penggunaan servis, atau keperluan lainnya."
                        class="textarea textarea-bordered w-full @error('keterangan') textarea-error @enderror"
                    >{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <span class="text-error text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Informasi -->
            <div class="rounded-2xl bg-info/5 border-2 border-info/20 p-4 sm:p-5 flex gap-3">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 text-info shrink-0 mt-0.5"
                    fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 100-20 10 10 0 000 20z" />
                </svg>

                <div>
                    <p class="font-semibold text-sm">Informasi Stok</p>
                    <p class="text-sm text-base-content/70 mt-1">
                        Stok barang akan otomatis berkurang setelah transaksi berhasil disimpan.
                        Pastikan jumlah barang yang dikeluarkan tidak melebihi stok tersedia.
                    </p>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 pb-2">

                <a href="{{ route('barang-keluar.index') }}"
                    class="btn btn-outline btn-neutral btn-sm sm:btn-md">
                    Batal
                </a>

                <button type="submit"
                    id="tombolSimpan"
                    class="btn btn-primary btn-sm sm:btn-md gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                        fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Transaksi
                </button>
            </div>

        </form>
    </div>

    <!-- Template Barang Baru -->
    <template id="templateBarang">
        <div class="item-row border-2 border-base-300 rounded-xl p-4 sm:p-5 space-y-4">

            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="badge badge-primary badge-outline nomor-badge">1</span>
                    <span class="font-semibold text-sm">
                        Barang <span class="nomor-item">1</span>
                    </span>
                </div>

                <button type="button"
                    class="btn btn-outline btn-error btn-xs hapus-barang">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Hapus
                </button>
            </div>

            <!-- Kategori -->
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-sm">Kategori Barang</span>
                </label>

                <select class="select select-bordered w-full pilih-kategori" required>
                    <option value="">Pilih kategori</option>

                    @foreach ($kategoriList as $kategori)
                        <option value="{{ $kategori }}">{{ $kategori }}</option>
                    @endforeach
                </select>

                <p class="hidden text-error text-xs mt-1 font-medium notif-kategori">
                    Kategori barang belum dipilih.
                </p>
            </div>

            <!-- Merek -->
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-sm">Merek Barang</span>
                </label>

                <select class="select select-bordered w-full pilih-merek"
                    required disabled>
                    <option value="">Pilih merek</option>
                </select>

                <p class="hidden text-error text-xs mt-1 font-medium notif-merek">
                    Merek barang belum dipilih.
                </p>
            </div>

            <!-- Nama Barang -->
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-sm">Nama Barang</span>
                </label>

                <select
                    name="items[INDEX][id_barang]"
                    class="select select-bordered w-full pilih-barang"
                    required
                    disabled>
                    <option value="">Pilih nama barang</option>
                </select>

                <span class="text-xs text-base-content/50 mt-1 info-stok">
                    Pilih barang untuk melihat stok tersedia.
                </span>

                <p class="hidden text-error text-xs mt-1 font-medium notif-barang">
                    Nama barang belum dipilih.
                </p>
            </div>

            <!-- Jumlah -->
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-sm">Jumlah Keluar</span>
                </label>

                <div class="relative">
                    <input
                        type="number"
                        name="items[INDEX][jumlah]"
                        value="1"
                        min="1"
                        step="1"
                        class="input input-bordered w-full pr-14 jumlah-barang"
                        placeholder="Jumlah"
                        required
                    />

                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-base-content/50 pointer-events-none">
                        Unit
                    </span>
                </div>

                <span class="text-xs text-base-content/50 mt-1 info-jumlah">
                    Jumlah tidak boleh melebihi stok tersedia.
                </span>

                <p class="hidden text-error text-xs mt-1 font-medium notif-jumlah">
                    Jumlah keluar belum diisi.
                </p>
            </div>

        </div>
    </template>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const daftarBarang = document.getElementById('daftarBarang');
            const templateBarang = document.getElementById('templateBarang');
            const tombolTambah = document.getElementById('tambahBarang');
            const totalJumlah = document.getElementById('totalJumlah');
            const jumlahItem = document.getElementById('jumlahItem');
            const form = document.getElementById('formBarangKeluar');
            const tombolSimpan = document.getElementById('tombolSimpan');
            const tanggalInput = document.getElementById('tanggal');
            const notifTanggal = document.getElementById('notif_tanggal');
            const clientAlert = document.getElementById('clientFormAlert');
            const clientAlertList = document.getElementById('clientFormAlertList');

            const daftarDataBarang = @json($barangData);

            let nextIndex = Math.max(
                ...Array.from(
                    daftarBarang.querySelectorAll('.pilih-barang')
                ).map(select => {
                    const match = select.name.match(/items\[(\d+)\]/);
                    return match ? Number(match[1]) + 1 : 0;
                }),
                0
            );

            function setControlError(control, notifEl, errorClass, message) {
                if (!control || !notifEl) return;
                if (message) {
                    control.classList.add(errorClass);
                    notifEl.textContent = message;
                    notifEl.classList.remove('hidden');
                } else {
                    control.classList.remove(errorClass);
                    notifEl.classList.add('hidden');
                }
            }

            function validasiTanggal(showEmpty = true) {
                const val = (tanggalInput?.value || '').trim();
                if (!val) {
                    if (showEmpty) {
                        setControlError(tanggalInput, notifTanggal, 'input-error', 'Tanggal keluar belum diisi.');
                        return 'Tanggal keluar belum diisi.';
                    }
                    setControlError(tanggalInput, notifTanggal, 'input-error', '');
                    return null;
                }

                const maxDate = tanggalInput?.getAttribute('max');
                if (maxDate && val > maxDate) {
                    const msg = 'Tanggal keluar tidak boleh melebihi hari ini.';
                    setControlError(tanggalInput, notifTanggal, 'input-error', msg);
                    return msg;
                }

                setControlError(tanggalInput, notifTanggal, 'input-error', '');
                return null;
            }

            function tambahOption(select, value, label) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = label;
                select.appendChild(option);
            }

            function isiMerek(row, kategori, merekTerpilih = '') {
                const selectMerek = row.querySelector('.pilih-merek');
                const selectBarang = row.querySelector('.pilih-barang');

                selectMerek.innerHTML = '<option value="">Pilih merek</option>';
                selectBarang.innerHTML = '<option value="">Pilih nama barang</option>';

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

            function isiNamaBarang(row, barangTerpilih = '') {
                const kategori = row.querySelector('.pilih-kategori').value;
                const merek = row.querySelector('.pilih-merek').value;
                const selectBarang = row.querySelector('.pilih-barang');

                selectBarang.innerHTML = '<option value="">Pilih nama barang</option>';
                selectBarang.disabled = !kategori || !merek;

                if (!kategori || !merek) return;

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

                if (barangTerpilih && barangList.some(barang => barang.id === barangTerpilih)) {
                    selectBarang.value = barangTerpilih;
                }

                perbaruiStok(row);
            }

            function perbaruiStok(row) {
                const selectBarang = row.querySelector('.pilih-barang');
                const infoStok = row.querySelector('.info-stok');
                const infoJumlah = row.querySelector('.info-jumlah');
                const inputJumlah = row.querySelector('.jumlah-barang');

                const barang = daftarDataBarang.find(item =>
                    item.id === selectBarang.value
                );

                if (!barang) {
                    inputJumlah.removeAttribute('max');

                    infoStok.textContent = 'Pilih barang untuk melihat stok tersedia.';
                    infoJumlah.textContent = 'Jumlah tidak boleh melebihi stok tersedia.';

                    infoStok.classList.remove('text-primary', 'text-error');
                    infoJumlah.classList.remove('text-error');

                    return;
                }

                const stok = Number(barang.stok);

                inputJumlah.max = stok;

                infoStok.textContent = `Stok tersedia: ${stok} unit`;
                infoStok.classList.remove('text-error');
                infoStok.classList.add('text-primary');

                infoJumlah.textContent = `Maksimal pengeluaran: ${stok} unit`;

                if (stok <= 0) {
                    infoStok.classList.remove('text-primary');
                    infoStok.classList.add('text-error');
                    infoJumlah.classList.add('text-error');
                } else {
                    infoJumlah.classList.remove('text-error');
                }

                if (
                    inputJumlah.value &&
                    Number(inputJumlah.value) > stok
                ) {
                    inputJumlah.value = stok;
                }
            }

            function hitungTotal() {
                let total = 0;

                daftarBarang.querySelectorAll('.item-row').forEach(row => {
                    const jumlah = Number(
                        row.querySelector('.jumlah-barang').value
                    ) || 0;

                    total += jumlah;
                });

                totalJumlah.textContent =
                    total.toLocaleString('id-ID') + ' Unit';
            }

            function perbaruiNomor() {
                const rows = daftarBarang.querySelectorAll('.item-row');

                rows.forEach((row, index) => {
                    row.querySelector('.nomor-item').textContent = index + 1;

                    const nomorBadge = row.querySelector('.nomor-badge');

                    if (nomorBadge) {
                        nomorBadge.textContent = index + 1;
                    }

                    const tombolHapus = row.querySelector('.hapus-barang');

                    tombolHapus.classList.toggle('hidden', rows.length <= 1);
                });

                jumlahItem.textContent = rows.length;
            }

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

            function validasiRow(row, barangDipilihSet = null, showEmpty = true) {
                const nomor = row.querySelector('.nomor-item')?.textContent || '1';
                const kategori = row.querySelector('.pilih-kategori');
                const merek = row.querySelector('.pilih-merek');
                const select = row.querySelector('.pilih-barang');
                const jumlah = row.querySelector('.jumlah-barang');

                const notifKategori = row.querySelector('.notif-kategori');
                const notifMerek = row.querySelector('.notif-merek');
                const notifBarang = row.querySelector('.notif-barang');
                const notifJumlah = row.querySelector('.notif-jumlah');

                const rowErrors = [];

                if (!kategori.value) {
                    if (showEmpty) {
                        const msg = 'Kategori barang belum dipilih.';
                        setControlError(kategori, notifKategori, 'select-error', msg);
                        rowErrors.push(`Barang #${nomor}: ${msg}`);
                    } else {
                        setControlError(kategori, notifKategori, 'select-error', '');
                    }
                } else {
                    setControlError(kategori, notifKategori, 'select-error', '');
                }

                if (!merek.value) {
                    if (showEmpty) {
                        const msg = 'Merek barang belum dipilih.';
                        setControlError(merek, notifMerek, 'select-error', msg);
                        rowErrors.push(`Barang #${nomor}: ${msg}`);
                    } else {
                        setControlError(merek, notifMerek, 'select-error', '');
                    }
                } else {
                    setControlError(merek, notifMerek, 'select-error', '');
                }

                if (!select.value) {
                    if (showEmpty) {
                        const msg = 'Nama barang belum dipilih.';
                        setControlError(select, notifBarang, 'select-error', msg);
                        rowErrors.push(`Barang #${nomor}: ${msg}`);
                    } else {
                        setControlError(select, notifBarang, 'select-error', '');
                    }
                } else if (barangDipilihSet && barangDipilihSet.has(select.value)) {
                    const msg = 'Barang yang sama tidak boleh dipilih lebih dari satu kali.';
                    setControlError(select, notifBarang, 'select-error', msg);
                    rowErrors.push(`Barang #${nomor}: ${msg}`);
                } else {
                    setControlError(select, notifBarang, 'select-error', '');
                    barangDipilihSet?.add(select.value);
                }

                const rawJumlah = (jumlah.value ?? '').toString().trim();
                const numJumlah = Number(rawJumlah);

                if (rawJumlah === '') {
                    if (showEmpty) {
                        const msg = 'Jumlah keluar belum diisi.';
                        setControlError(jumlah, notifJumlah, 'input-error', msg);
                        rowErrors.push(`Barang #${nomor}: ${msg}`);
                    } else {
                        setControlError(jumlah, notifJumlah, 'input-error', '');
                    }
                } else if (!Number.isInteger(numJumlah) || numJumlah < 1) {
                    const msg = 'Jumlah barang minimal 1.';
                    setControlError(jumlah, notifJumlah, 'input-error', msg);
                    rowErrors.push(`Barang #${nomor}: ${msg}`);
                } else if (select.value) {
                    const data = daftarDataBarang.find(item => item.id === select.value);
                    if (!data || numJumlah > Number(data.stok)) {
                        const stokTersedia = data ? data.stok : 0;
                        const msg = `Jumlah barang melebihi stok tersedia (stok: ${stokTersedia} unit).`;
                        setControlError(jumlah, notifJumlah, 'input-error', msg);
                        rowErrors.push(`Barang #${nomor}: ${msg}`);
                    } else {
                        setControlError(jumlah, notifJumlah, 'input-error', '');
                    }
                } else {
                    setControlError(jumlah, notifJumlah, 'input-error', '');
                }

                return rowErrors;
            }

            function pasangEvent(row) {
                const kategori = row.querySelector('.pilih-kategori');
                const merek = row.querySelector('.pilih-merek');
                const barang = row.querySelector('.pilih-barang');
                const jumlah = row.querySelector('.jumlah-barang');

                kategori.addEventListener('change', function () {
                    isiMerek(row, this.value);
                    perbaruiPilihanBarang();
                    hitungTotal();
                    validasiRow(row, null, false);
                });

                merek.addEventListener('change', function () {
                    isiNamaBarang(row);
                    perbaruiPilihanBarang();
                    validasiRow(row, null, false);
                });

                barang.addEventListener('change', function () {
                    perbaruiStok(row);
                    perbaruiPilihanBarang();
                    validasiRow(row, null, false);
                });

                jumlah.addEventListener('input', function () {
                    const stok = Number(this.max);

                    if (
                        this.value !== '' &&
                        Number(this.value) > stok &&
                        Number.isFinite(stok)
                    ) {
                        this.value = stok;
                    }

                    if (
                        this.value !== '' &&
                        Number(this.value) < 1
                    ) {
                        this.value = 1;
                    }

                    hitungTotal();
                    validasiRow(row, null, false);
                });

                jumlah.addEventListener('blur', function () {
                    validasiRow(row, null, true);
                });
            }

            function inisialisasiRow(row) {
                const selectBarang = row.querySelector('.pilih-barang');
                const barangLama = selectBarang.dataset.oldBarang || selectBarang.value;
                const kategori = row.querySelector('.pilih-kategori');

                if (barangLama) {
                    const data = daftarDataBarang.find(item => item.id === barangLama);
                    if (data) {
                        kategori.value = data.kategori;
                        isiMerek(row, data.kategori, data.merek);
                        isiNamaBarang(row, data.id);
                    }
                }

                pasangEvent(row);
                perbaruiStok(row);
            }

            function tambahBarang() {
                const html = templateBarang.innerHTML.replace(/INDEX/g, nextIndex);

                daftarBarang.insertAdjacentHTML('beforeend', html);
                nextIndex++;

                const rows = daftarBarang.querySelectorAll('.item-row');
                const rowBaru = rows[rows.length - 1];

                inisialisasiRow(rowBaru);
                perbaruiNomor();
                perbaruiPilihanBarang();
                hitungTotal();

                rowBaru.querySelector('.pilih-kategori').focus();
            }

            tombolTambah.addEventListener('click', tambahBarang);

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

            daftarBarang.addEventListener('input', function (event) {
                if (event.target.classList.contains('jumlah-barang')) {
                    hitungTotal();
                }
            });

            tanggalInput?.addEventListener('change', () => validasiTanggal(false));
            tanggalInput?.addEventListener('blur', () => validasiTanggal(true));

            form.addEventListener('submit', function (event) {
                const rows = Array.from(daftarBarang.querySelectorAll('.item-row'));
                const barangDipilihSet = new Set();
                const errors = [];

                const errTanggal = validasiTanggal(true);
                if (errTanggal) errors.push(errTanggal);

                rows.forEach(row => {
                    errors.push(...validasiRow(row, barangDipilihSet, true));
                });

                if (errors.length > 0) {
                    event.preventDefault();
                    if (clientAlert && clientAlertList) {
                        clientAlertList.innerHTML = errors.map(err => `<li>${err}</li>`).join('');
                        clientAlert.classList.remove('hidden');
                        clientAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                    return;
                }

                clientAlert?.classList.add('hidden');

                tombolSimpan.disabled = true;

                tombolSimpan.innerHTML = `
                    <span class="loading loading-spinner loading-sm"></span>
                    Menyimpan...
                `;
            });

            // Inisialisasi seluruh baris awal.
            daftarBarang.querySelectorAll('.item-row').forEach(row => {
                inisialisasiRow(row);
            });

            perbaruiNomor();
            perbaruiPilihanBarang();
            hitungTotal();
        });
    </script>
</x-layout>