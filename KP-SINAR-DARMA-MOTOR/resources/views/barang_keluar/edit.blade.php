<x-layout>
    @php
        $oldItems = old('items');

        if ($oldItems === null) {
            $oldItems = $barangKeluar->details->map(function ($detail) {
                return [
                    'id_barang' => $detail->id_barang,
                    'jumlah' => $detail->jumlah,
                ];
            })->toArray();
        }

        $jumlahLamaPerBarang = $barangKeluar->details
            ->groupBy('id_barang')
            ->map(fn ($details) => $details->sum('jumlah'));

        $tanggalTransaksi = $barangKeluar->tanggal instanceof \Carbon\Carbon
            ? $barangKeluar->tanggal->format('Y-m-d')
            : $barangKeluar->tanggal;

        $barangData = $barangs->map(function ($barang) use ($jumlahLamaPerBarang) {
            return [
                'id' => $barang->id_barang,
                'nama' => $barang->nama_barang,
                'stok' => $barang->stok + ($jumlahLamaPerBarang[$barang->id_barang] ?? 0),
            ];
        })->values();
    @endphp

    <div class="max-w-5xl mx-auto p-4 sm:p-6 space-y-4">

        {{-- Header --}}
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                    Edit Barang Keluar
                </h1>
                <p class="text-sm text-base-content/60 mt-1">
                    {{ $barangKeluar->id_barang_keluar }}
                </p>
            </div>

            <a href="{{ route('barang-keluar.index') }}"
                class="btn btn-outline btn-primary btn-sm gap-2 shrink-0">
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
            <div role="alert" class="alert alert-error rounded-xl text-sm">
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
            action="{{ route('barang-keluar.update', $barangKeluar->id_barang_keluar) }}"
            method="POST"
            id="formBarangKeluar"
            class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm overflow-hidden"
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
                            value="{{ $barangKeluar->id_barang_keluar }}"
                            class="input input-bordered input-sm sm:input-md w-full font-mono bg-base-200"
                            disabled
                        />
                    </div>

                    <div class="form-control">
                        <label for="tanggal" class="label py-1">
                            <span class="label-text font-semibold text-sm">Tanggal Keluar</span>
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

            </div>

            <div class="border-t-2 border-base-300"></div>

            {{-- Detail Barang --}}
            <div class="p-4 sm:p-5 space-y-4">

                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="font-bold">Daftar Barang</h2>
                        <p class="text-xs text-base-content/60 mt-1">
                            Ubah barang atau tambahkan barang yang akan dikeluarkan.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="tambahBarang"
                        class="btn btn-primary btn-sm gap-1 shrink-0"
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
                        <div class="item-row border-2 border-base-300 rounded-xl p-3 space-y-3">

                            <div class="flex items-center justify-between">
                                <span class="badge badge-primary badge-outline nomor-item">
                                    Barang {{ $loop->iteration }}
                                </span>

                                <button
                                    type="button"
                                    class="btn btn-outline btn-error btn-xs hapus-barang"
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
                                >
                                    <option value="">-- Pilih nama barang --</option>

                                    @foreach ($barangs as $barang)
                                        <option
                                            value="{{ $barang->id_barang }}"
                                            data-stok="{{ $barang->stok + ($jumlahLamaPerBarang[$barang->id_barang] ?? 0) }}"
                                            @selected(($item['id_barang'] ?? '') == $barang->id_barang)
                                        >
                                            {{ $barang->nama_barang }} ({{ $barang->id_barang }})
                                            | Stok: {{ $barang->stok + ($jumlahLamaPerBarang[$barang->id_barang] ?? 0) }}
                                        </option>
                                    @endforeach
                                </select>

                                <span class="text-xs text-base-content/50 mt-1 info-stok">
                                    Pilih barang untuk melihat stok tersedia.
                                </span>
                            </div>

                            {{-- Jumlah --}}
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
                                        class="input input-bordered input-sm sm:input-md w-full pr-12 jumlah-barang"
                                        placeholder="Jumlah"
                                        required
                                    />

                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-base-content/50 pointer-events-none">
                                        Unit
                                    </span>
                                </div>
                            </div>

                        </div>
                    @endforeach

                </div>

                {{-- Informasi Stok --}}
                <div class="bg-primary/5 border border-primary/20 rounded-xl p-3">
                    <div class="flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 text-primary shrink-0 mt-0.5"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 16h-1v-4h-1m1-4h.01M12 18a6 6 0 100-12 6 6 0 000 12z" />
                        </svg>

                        <div>
                            <p class="text-sm font-semibold">Informasi Perubahan Stok</p>
                            <p class="text-xs text-base-content/70 mt-1">
                                Saat transaksi diperbarui, jumlah barang dari transaksi lama akan dikembalikan ke stok terlebih dahulu. Setelah itu, stok akan dikurangi sesuai jumlah barang keluar yang baru.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="border-t-2 border-base-300"></div>

            {{-- Keterangan --}}
            <div class="p-4 sm:p-5">
                <div class="form-control">
                    <label for="keterangan" class="label py-1">
                        <span class="label-text font-semibold text-sm">Keterangan</span>
                    </label>

                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="3"
                        class="textarea textarea-bordered w-full @error('keterangan') textarea-error @enderror"
                        placeholder="Masukkan keterangan barang keluar..."
                    >{{ old('keterangan', $barangKeluar->keterangan) }}</textarea>

                    @error('keterangan')
                        <span class="text-error text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Footer --}}
            <div class="border-t-2 border-base-300 bg-base-200/40 p-4 sm:px-5 flex flex-col-reverse sm:flex-row sm:justify-between gap-2">

                <a href="{{ route('barang-keluar.index') }}"
                    class="btn btn-outline btn-neutral btn-sm sm:btn-md">
                    Batal
                </a>

                <button type="submit" id="tombolSimpan"
                    class="btn btn-primary btn-sm sm:btn-md gap-2">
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
        <div class="item-row border-2 border-base-300 rounded-xl p-3 space-y-3">

            <div class="flex items-center justify-between">
                <span class="badge badge-primary badge-outline nomor-item">
                    Barang
                </span>

                <button type="button"
                    class="btn btn-outline btn-error btn-xs hapus-barang">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Hapus
                </button>
            </div>

            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-sm">Nama Barang</span>
                </label>

                <select
                    class="select select-bordered select-sm sm:select-md w-full pilih-barang"
                    required
                >
                    <option value="">-- Pilih nama barang --</option>

                    @foreach ($barangs as $barang)
                        <option
                            value="{{ $barang->id_barang }}"
                            data-stok="{{ $barang->stok }}"
                        >
                            {{ $barang->nama_barang }} ({{ $barang->id_barang }})
                            | Stok: {{ $barang->stok }}
                        </option>
                    @endforeach
                </select>

                <span class="text-xs text-base-content/50 mt-1 info-stok">
                    Pilih barang untuk melihat stok tersedia.
                </span>
            </div>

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
                        class="input input-bordered input-sm sm:input-md w-full pr-12 jumlah-barang"
                        placeholder="Jumlah"
                        required
                    />

                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-base-content/50 pointer-events-none">
                        Unit
                    </span>
                </div>
            </div>

        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const daftarBarang = document.getElementById('daftarBarang');
            const templateBarang = document.getElementById('templateBarang');
            const tombolTambah = document.getElementById('tambahBarang');
            const form = document.getElementById('formBarangKeluar');
            const tombolSimpan = document.getElementById('tombolSimpan');

            let nextIndex = Math.max(
                -1,
                ...Array.from(
                    daftarBarang.querySelectorAll('.pilih-barang')
                ).map(select => {
                    const match = select.name.match(/items\[(\d+)\]/);
                    return match ? Number(match[1]) : -1;
                })
            ) + 1;

            function perbaruiStok(row) {
                const selectBarang = row.querySelector('.pilih-barang');
                const jumlah = row.querySelector('.jumlah-barang');
                const infoStok = row.querySelector('.info-stok');

                const option = selectBarang.selectedOptions[0];

                if (!option || !option.value) {
                    infoStok.textContent = 'Pilih barang untuk melihat stok tersedia.';
                    infoStok.classList.remove('text-primary', 'text-error');
                    jumlah.removeAttribute('max');
                    return;
                }

                const stok = Number(option.dataset.stok) || 0;

                infoStok.textContent = `Stok tersedia: ${stok} unit`;
                infoStok.classList.add('text-primary');
                infoStok.classList.remove('text-error');

                jumlah.max = stok;

                if (Number(jumlah.value) > stok) {
                    infoStok.textContent =
                        `Stok tersedia hanya ${stok} unit. Jumlah melebihi stok.`;
                    infoStok.classList.remove('text-primary');
                    infoStok.classList.add('text-error');
                }
            }

            function perbaruiNomor() {
                const rows = daftarBarang.querySelectorAll('.item-row');

                rows.forEach((row, index) => {
                    row.querySelector('.nomor-item').textContent =
                        'Barang ' + (index + 1);

                    row.querySelector('.hapus-barang').disabled =
                        rows.length <= 1;
                });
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

            function pasangEvent(row) {
                const barang = row.querySelector('.pilih-barang');
                const jumlah = row.querySelector('.jumlah-barang');

                barang.addEventListener('change', function () {
                    perbaruiStok(row);
                    perbaruiPilihanBarang();
                });

                jumlah.addEventListener('input', function () {
                    perbaruiStok(row);
                });
            }

            function inisialisasiRow(row) {
                pasangEvent(row);
                perbaruiStok(row);
            }

            function tambahBarang() {
                const html = templateBarang.innerHTML.replace(
                    /INDEX/g,
                    nextIndex
                );

                daftarBarang.insertAdjacentHTML('beforeend', html);
                nextIndex++;

                const rows = daftarBarang.querySelectorAll('.item-row');
                const rowBaru = rows[rows.length - 1];

                inisialisasiRow(rowBaru);
                perbaruiNomor();
                perbaruiPilihanBarang();

                rowBaru.querySelector('.pilih-barang').focus();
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
            });

            form.addEventListener('submit', function (event) {
                const rows = daftarBarang.querySelectorAll('.item-row');
                const barangDipilih = [];

                for (const row of rows) {
                    const select = row.querySelector('.pilih-barang');
                    const jumlah = row.querySelector('.jumlah-barang');

                    if (!select.value) {
                        event.preventDefault();
                        select.focus();
                        alert('Silakan pilih barang.');
                        return;
                    }

                    if (barangDipilih.includes(select.value)) {
                        event.preventDefault();
                        select.focus();
                        alert('Barang yang sama tidak boleh dipilih lebih dari satu kali.');
                        return;
                    }

                    barangDipilih.push(select.value);

                    const stok = Number(
                        select.selectedOptions[0].dataset.stok
                    ) || 0;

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

                    if (Number(jumlah.value) > stok) {
                        event.preventDefault();
                        jumlah.focus();
                        alert(`Jumlah barang melebihi stok tersedia (${stok} unit).`);
                        return;
                    }
                }

                const tanggal = document.getElementById('tanggal');

                if (!tanggal.value) {
                    event.preventDefault();
                    tanggal.focus();
                    alert('Silakan isi tanggal keluar.');
                    return;
                }

                tombolSimpan.disabled = true;
                tombolSimpan.innerHTML = `
                    <span class="loading loading-spinner loading-sm"></span>
                    Menyimpan...
                `;
            });

            daftarBarang.querySelectorAll('.item-row').forEach(row => {
                inisialisasiRow(row);
            });

            perbaruiNomor();
            perbaruiPilihanBarang();
        });
    </script>
</x-layout>