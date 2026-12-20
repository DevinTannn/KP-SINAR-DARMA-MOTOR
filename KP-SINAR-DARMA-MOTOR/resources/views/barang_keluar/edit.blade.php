<x-layout>
    @php
        $oldItems = old('items', $barangKeluar->details->map(function ($detail) {
            return [
                'id_barang' => $detail->id_barang,
                'jumlah' => $detail->jumlah,
            ];
        })->toArray());

        $tanggalTransaksi = $barangKeluar->tanggal instanceof \Carbon\Carbon
            ? $barangKeluar->tanggal->format('Y-m-d')
            : $barangKeluar->tanggal;
    @endphp

    <div class="max-w-5xl mx-auto p-4 sm:p-6 space-y-6">

        <!-- Header -->
        <div class="bg-base-100 rounded-2xl border border-base-300 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7h-9m0 0 3-3m-3 3 3 3M4 17h9m0 0-3-3m3 3-3 3" />
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold">
                            Edit Barang Keluar
                        </h1>
                        <p class="text-sm text-base-content/60 mt-1">
                            Perbarui daftar barang dalam transaksi.
                        </p>
                    </div>
                </div>

                <a href="{{ route('barang-keluar.index') }}"
                    class="btn btn-outline btn-sm sm:btn-md self-start sm:self-auto">
                    Kembali
                </a>
            </div>

            <div class="h-1 bg-primary"></div>
        </div>

        <!-- Error Validasi -->
        @if ($errors->any())
            <div role="alert" class="alert alert-error">
                <div>
                    <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="list-disc list-inside text-sm mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Form -->
        <form
            action="{{ route('barang-keluar.update', $barangKeluar->id_barang_keluar) }}"
            method="POST"
            id="formBarangKeluar"
            class="bg-base-100 border border-base-300 rounded-2xl shadow-sm overflow-hidden"
        >
            @csrf
            @method('PUT')

            <!-- Kode dan Tanggal -->
            <div class="p-5 sm:p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Kode Transaksi</span>
                        </label>

                        <input
                            type="text"
                            value="{{ $barangKeluar->id_barang_keluar }}"
                            class="input input-bordered w-full font-mono bg-base-200"
                            disabled
                        />
                    </div>

                    <div class="form-control">
                        <label for="tanggal" class="label">
                            <span class="label-text font-semibold">Tanggal Keluar</span>
                        </label>

                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            value="{{ old('tanggal', $tanggalTransaksi) }}"
                            class="input input-bordered w-full @error('tanggal') input-error @enderror"
                            required
                        />

                        @error('tanggal')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="border-t border-base-300"></div>

            <!-- Detail Barang -->
            <div class="p-5 sm:p-6 space-y-5">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-base">Daftar Barang Keluar</h2>
                        <p class="text-sm text-base-content/60 mt-1">
                            Ubah, tambahkan, atau hapus barang pada transaksi ini.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="tambahBarang"
                        class="btn btn-outline btn-primary btn-sm gap-2"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 5v14m-7-7h14" />
                        </svg>
                        Tambah Barang
                    </button>
                </div>

                <!-- Daftar Barang -->
                <div id="daftarBarang" class="space-y-4">

                    @foreach ($oldItems as $index => $item)
                        <div class="item-row border border-base-300 rounded-xl p-4 sm:p-5 space-y-4">

                            <div class="flex items-center justify-between gap-3">
                                <span class="badge badge-primary badge-outline nomor-barang">
                                    Barang {{ $loop->iteration }}
                                </span>

                                <button
                                    type="button"
                                    class="btn btn-ghost btn-xs text-error hapus-barang"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Hapus
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                <!-- Pilih Barang -->
                                <div class="form-control">
                                    <label class="label">
                                        <span class="label-text font-semibold">Pilih Barang</span>
                                    </label>

                                    <select
                                        name="items[{{ $index }}][id_barang]"
                                        class="select select-bordered w-full pilih-barang"
                                        required
                                    >
                                        <option value="">-- Pilih barang --</option>

                                        @foreach ($barangs as $barang)
                                            <option
                                                value="{{ $barang->id_barang }}"
                                                data-stok="{{ $barang->stok }}"
                                                @selected(($item['id_barang'] ?? '') == $barang->id_barang)
                                            >
                                                {{ $barang->id_barang }} — {{ $barang->nama_barang }}
                                                ({{ $barang->merek }}) | Stok: {{ $barang->stok }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <span class="text-xs text-base-content/50 mt-2 info-stok">
                                        Pilih barang untuk melihat stok tersedia.
                                    </span>
                                </div>

                                <!-- Jumlah -->
                                <div class="form-control">
                                    <label class="label">
                                        <span class="label-text font-semibold">Jumlah Keluar</span>
                                    </label>

                                    <div class="relative">
                                        <input
                                            type="number"
                                            name="items[{{ $index }}][jumlah]"
                                            value="{{ $item['jumlah'] ?? 1 }}"
                                            min="1"
                                            step="1"
                                            class="input input-bordered w-full pr-16 jumlah-barang"
                                            placeholder="Masukkan jumlah"
                                            required
                                        />

                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-base-content/50 pointer-events-none">
                                            Unit
                                        </span>
                                    </div>

                                    <span class="text-xs text-base-content/50 mt-2">
                                        Jumlah tidak boleh melebihi stok tersedia.
                                    </span>
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- Template Barang Baru -->
                <template id="templateBarang">
                    <div class="item-row border border-base-300 rounded-xl p-4 sm:p-5 space-y-4">

                        <div class="flex items-center justify-between gap-3">
                            <span class="badge badge-primary badge-outline nomor-barang">
                                Barang
                            </span>

                            <button type="button"
                                class="btn btn-ghost btn-xs text-error hapus-barang">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Hapus
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div class="form-control">
                                <label class="label">
                                    <span class="label-text font-semibold">Pilih Barang</span>
                                </label>

                                <select class="select select-bordered w-full pilih-barang" required>
                                    <option value="">-- Pilih barang --</option>

                                    @foreach ($barangs as $barang)
                                        <option
                                            value="{{ $barang->id_barang }}"
                                            data-stok="{{ $barang->stok }}"
                                        >
                                            {{ $barang->id_barang }} — {{ $barang->nama_barang }}
                                            ({{ $barang->merek }}) | Stok: {{ $barang->stok }}
                                        </option>
                                    @endforeach
                                </select>

                                <span class="text-xs text-base-content/50 mt-2 info-stok">
                                    Pilih barang untuk melihat stok tersedia.
                                </span>
                            </div>

                            <div class="form-control">
                                <label class="label">
                                    <span class="label-text font-semibold">Jumlah Keluar</span>
                                </label>

                                <div class="relative">
                                    <input
                                        type="number"
                                        min="1"
                                        step="1"
                                        value="1"
                                        class="input input-bordered w-full pr-16 jumlah-barang"
                                        placeholder="Masukkan jumlah"
                                        required
                                    />

                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-base-content/50 pointer-events-none">
                                        Unit
                                    </span>
                                </div>

                                <span class="text-xs text-base-content/50 mt-2">
                                    Jumlah tidak boleh melebihi stok tersedia.
                                </span>
                            </div>

                        </div>
                    </div>
                </template>

                <div class="rounded-xl bg-info/5 border border-info/20 p-4 flex gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-info shrink-0 mt-0.5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 100-20 10 10 0 000 20z" />
                    </svg>

                    <p class="text-sm text-base-content/70">
                        Stok akan disesuaikan setelah perubahan berhasil disimpan.
                        Sistem akan mengembalikan stok transaksi lama terlebih dahulu,
                        kemudian menghitung pengeluaran berdasarkan detail terbaru.
                    </p>
                </div>

            </div>

            <div class="border-t border-base-300"></div>

            <!-- Keterangan -->
            <div class="p-5 sm:p-6">
                <div class="form-control">
                    <label for="keterangan" class="label">
                        <span class="label-text font-semibold">Keterangan</span>
                        <span class="label-text-alt text-base-content/50">Opsional</span>
                    </label>

                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="3"
                        maxlength="255"
                        placeholder="Contoh: Penjualan bengkel, penggunaan servis, atau keperluan lainnya."
                        class="textarea textarea-bordered w-full @error('keterangan') textarea-error @enderror"
                    >{{ old('keterangan', $barangKeluar->keterangan) }}</textarea>

                    @error('keterangan')
                        <span class="text-error text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Footer -->
            <div class="border-t border-base-300 bg-base-200/40 p-5 sm:px-6 flex flex-col-reverse sm:flex-row sm:justify-between gap-3">
                <a href="{{ route('barang-keluar.index') }}" class="btn btn-ghost">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary gap-2">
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

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const daftarBarang = document.getElementById('daftarBarang');
            const templateBarang = document.getElementById('templateBarang');
            const tombolTambah = document.getElementById('tambahBarang');
            const form = document.getElementById('formBarangKeluar');

            let nextIndex = {{ count($oldItems) }};

            function perbaruiNomor() {
                const rows = daftarBarang.querySelectorAll('.item-row');

                rows.forEach((row, index) => {
                    row.querySelector('.nomor-barang').textContent =
                        'Barang ' + (index + 1);

                    row.querySelector('.hapus-barang').disabled =
                        rows.length === 1;
                });
            }

            function perbaruiPilihanBarang() {
                const rows = daftarBarang.querySelectorAll('.item-row');

                const selectedValues = Array.from(rows)
                    .map(row => row.querySelector('.pilih-barang').value)
                    .filter(value => value !== '');

                rows.forEach(row => {
                    const select = row.querySelector('.pilih-barang');

                    Array.from(select.options).forEach(option => {
                        if (!option.value) return;

                        option.disabled =
                            selectedValues.includes(option.value) &&
                            select.value !== option.value;
                    });
                });
            }

            function perbaruiStok(row) {
                const select = row.querySelector('.pilih-barang');
                const inputJumlah = row.querySelector('.jumlah-barang');
                const infoStok = row.querySelector('.info-stok');

                const option = select.options[select.selectedIndex];

                if (!select.value || !option) {
                    inputJumlah.removeAttribute('max');
                    infoStok.textContent =
                        'Pilih barang untuk melihat stok tersedia.';
                    return;
                }

                const stok = parseInt(option.dataset.stok || 0);

                inputJumlah.max = stok;

                if (parseInt(inputJumlah.value) > stok) {
                    inputJumlah.value = stok > 0 ? stok : 1;
                }

                infoStok.textContent = 'Stok tersedia: ' + stok + ' unit';

                if (stok <= 0) {
                    infoStok.classList.add('text-error');
                } else {
                    infoStok.classList.remove('text-error');
                }
            }

            function tambahEvent(row) {
                const select = row.querySelector('.pilih-barang');
                const jumlah = row.querySelector('.jumlah-barang');
                const tombolHapus = row.querySelector('.hapus-barang');

                select.addEventListener('change', function () {
                    perbaruiStok(row);
                    perbaruiPilihanBarang();
                });

                jumlah.addEventListener('input', function () {
                    const stok = parseInt(this.max || 0);

                    if (stok > 0 && parseInt(this.value) > stok) {
                        this.value = stok;
                    }

                    if (parseInt(this.value) < 1 && this.value !== '') {
                        this.value = 1;
                    }
                });

                tombolHapus.addEventListener('click', function () {
                    if (daftarBarang.querySelectorAll('.item-row').length <= 1) {
                        return;
                    }

                    row.remove();

                    perbaruiNomor();
                    perbaruiPilihanBarang();
                });

                perbaruiStok(row);
            }

            // Inisialisasi baris yang sudah ada.
            daftarBarang.querySelectorAll('.item-row').forEach(row => {
                tambahEvent(row);
            });

            perbaruiNomor();
            perbaruiPilihanBarang();

            // Tambahkan barang baru.
            tombolTambah.addEventListener('click', function () {
                const clone = templateBarang.content.cloneNode(true);
                const row = clone.querySelector('.item-row');

                const select = row.querySelector('.pilih-barang');
                const jumlah = row.querySelector('.jumlah-barang');

                select.name = `items[${nextIndex}][id_barang]`;
                jumlah.name = `items[${nextIndex}][jumlah]`;

                nextIndex++;

                daftarBarang.appendChild(row);

                tambahEvent(row);
                perbaruiNomor();
                perbaruiPilihanBarang();
            });

            // Validasi sebelum dikirim.
            form.addEventListener('submit', function (event) {
                const rows = daftarBarang.querySelectorAll('.item-row');
                const selected = [];

                for (const row of rows) {
                    const select = row.querySelector('.pilih-barang');
                    const jumlah = row.querySelector('.jumlah-barang');

                    if (!select.value) {
                        event.preventDefault();
                        select.focus();
                        alert('Silakan pilih barang pada setiap baris.');
                        return;
                    }

                    if (!jumlah.value || parseInt(jumlah.value) < 1) {
                        event.preventDefault();
                        jumlah.focus();
                        alert('Jumlah barang minimal 1 unit.');
                        return;
                    }

                    const stok = parseInt(
                        select.options[select.selectedIndex].dataset.stok || 0
                    );

                    if (parseInt(jumlah.value) > stok) {
                        event.preventDefault();
                        jumlah.focus();
                        alert('Jumlah barang melebihi stok yang tersedia.');
                        return;
                    }

                    if (selected.includes(select.value)) {
                        event.preventDefault();
                        select.focus();
                        alert('Barang yang sama tidak boleh dipilih lebih dari satu kali.');
                        return;
                    }

                    selected.push(select.value);
                }
            });
        });
    </script>
</x-layout>