<x-layout>
    <div class="max-w-3xl mx-auto p-4 sm:p-6 space-y-5">

        {{-- Header --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('supplier.index') }}"
                class="btn btn-ghost btn-circle btn-sm sm:btn-md"
                aria-label="Kembali ke daftar supplier">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            <div class="min-w-0">
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                    Tambah Supplier
                </h1>
                <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                    Tambahkan data pemasok baru ke dalam sistem.
                </p>
            </div>
        </div>

        {{-- Notifikasi Error Client-Side (saat submit belum lengkap) --}}
        <div id="clientFormAlert" role="alert" class="hidden alert alert-warning rounded-xl text-sm">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-5 h-5 shrink-0" fill="none"
                viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z" />
            </svg>
            <div>
                <p class="font-semibold">Data supplier belum lengkap:</p>
                <ul id="clientFormAlertList" class="list-disc list-inside mt-1"></ul>
            </div>
        </div>

        {{-- Error Umum (Server-Side) --}}
        @if ($errors->any())
            <div role="alert" class="alert alert-error rounded-xl text-sm">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z" />
                </svg>

                <div>
                    <p class="font-semibold">
                        Periksa kembali data Anda.
                    </p>
                    <ul class="list-disc list-inside mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Form --}}
        <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm overflow-hidden">

            {{-- Form Heading --}}
            <div class="p-5 sm:p-6 border-b-2 border-base-300">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 21h18M5 21V7l8-4 6 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-semibold text-base sm:text-lg">
                            Informasi Supplier
                        </h2>
                        <p class="text-xs sm:text-sm text-base-content/60 mt-0.5">
                            Lengkapi informasi supplier yang akan disimpan.
                        </p>
                    </div>
                </div>
            </div>

            <form id="formTambahSupplier" action="{{ route('supplier.store') }}" method="POST" novalidate>
                @csrf

                <div class="p-5 sm:p-6 space-y-5">

                    {{-- ID Supplier --}}
                    <div class="form-control">
                        <label for="id_supplier" class="label pb-2">
                            <span class="label-text font-semibold">
                                ID Supplier
                            </span>
                            <span class="badge badge-success badge-sm">
                                Otomatis
                            </span>
                        </label>

                        <div class="relative">
                            <input
                                type="text"
                                id="id_supplier"
                                name="id_supplier"
                                value="{{ $nextId }}"
                                maxlength="6"
                                readonly
                                class="input input-bordered w-full h-12 bg-base-200/70 font-mono font-bold tracking-wider text-primary cursor-not-allowed"
                            />

                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5 text-success"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </div>

                        <label class="label pt-1">
                            <span class="label-text-alt text-base-content/60">
                                ID supplier dibuat otomatis oleh sistem dan tidak dapat diubah.
                            </span>
                        </label>
                    </div>

                    {{-- Nama Supplier --}}
                    <div class="form-control">
                        <label for="nama_supplier" class="label pb-2">
                            <span class="label-text font-semibold">
                                Nama Supplier
                            </span>
                            <span class="text-error text-xs">
                                Wajib diisi
                            </span>
                        </label>

                        <input
                            type="text"
                            id="nama_supplier"
                            name="nama_supplier"
                            value="{{ old('nama_supplier') }}"
                            maxlength="50"
                            placeholder="Contoh: PT Maju Jaya Motor"
                            class="input input-bordered w-full h-12 focus:outline-none focus:border-primary @error('nama_supplier') input-error @enderror"
                            required
                            autofocus
                        />

                        <p id="notif_nama_supplier" class="hidden text-error text-xs mt-1.5 font-medium">
                            Nama supplier belum diisi.
                        </p>

                        @error('nama_supplier')
                            <span class="text-error text-xs mt-1">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Nomor Telepon --}}
                    <div class="form-control">
                        <label for="no_telp" class="label pb-2">
                            <span class="label-text font-semibold">
                                Nomor Telepon
                            </span>
                            <span class="text-error text-xs">
                                Wajib diisi (Format: 08XXXXXXXXXX)
                            </span>
                        </label>

                        <input
                            type="tel"
                            id="no_telp"
                            name="no_telp"
                            value="{{ old('no_telp') }}"
                            inputmode="numeric"
                            pattern="08[0-9]{8,13}"
                            maxlength="15"
                            placeholder="08XXXXXXXXXX"
                            class="input input-bordered w-full h-12 font-mono focus:outline-none focus:border-primary @error('no_telp') input-error @enderror"
                            required
                        />

                        <label class="label pt-1">
                            <span class="label-text-alt text-base-content/60">
                                Hanya angka, diawali 08 (10–15 digit).
                            </span>
                        </label>

                        <p id="notif_no_telp" class="hidden text-error text-xs mt-1 font-medium">
                            Nomor telepon belum diisi.
                        </p>

                        @error('no_telp')
                            <span class="text-error text-xs mt-1">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="form-control">
                        <label for="alamat" class="label pb-2">
                            <span class="label-text font-semibold">
                                Alamat
                            </span>
                            <span class="text-error text-xs">
                                Wajib diisi
                            </span>
                        </label>

                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            maxlength="255"
                            placeholder="Masukkan alamat lengkap supplier"
                            class="textarea textarea-bordered w-full focus:outline-none focus:border-primary @error('alamat') textarea-error @enderror"
                            required
                        >{{ old('alamat') }}</textarea>

                        <p id="notif_alamat" class="hidden text-error text-xs mt-1.5 font-medium">
                            Alamat supplier belum diisi.
                        </p>

                        @error('alamat')
                            <span class="text-error text-xs mt-1">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                </div>

                {{-- Footer Form --}}
                <div class="p-5 sm:px-6 border-t-2 border-base-300 bg-base-200/30">
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2">

                        <a href="{{ route('supplier.index') }}"
                            class="btn btn-ghost w-full sm:w-auto">
                            Batal
                        </a>

                        <button type="submit"
                            class="btn btn-primary w-full sm:w-auto">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Supplier
                        </button>

                    </div>
                </div>

            </form>
        </div>

        {{-- Informasi Tambahan --}}
        <div class="flex items-start gap-2 px-1 text-xs text-base-content/60">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4 shrink-0 mt-0.5" fill="none"
                viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z" />
            </svg>

            <p>
                Pastikan informasi supplier sudah benar sebelum disimpan.
                ID supplier akan menjadi identitas tetap untuk setiap supplier.
            </p>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('formTambahSupplier');
            const namaInput = document.getElementById('nama_supplier');
            const telpInput = document.getElementById('no_telp');
            const alamatInput = document.getElementById('alamat');

            const notifNama = document.getElementById('notif_nama_supplier');
            const notifTelp = document.getElementById('notif_no_telp');
            const notifAlamat = document.getElementById('notif_alamat');

            const clientAlert = document.getElementById('clientFormAlert');
            const clientAlertList = document.getElementById('clientFormAlertList');

            function setFieldError(input, notifEl, errorClass, message) {
                if (!input || !notifEl) return;
                if (message) {
                    input.classList.add(errorClass);
                    notifEl.textContent = message;
                    notifEl.classList.remove('hidden');
                } else {
                    input.classList.remove(errorClass);
                    notifEl.classList.add('hidden');
                }
            }

            function formatNomor08(rawValue) {
                let digits = rawValue.replace(/\D+/g, '');
                if (digits === '') return '';

                if (digits.startsWith('628')) {
                    digits = '0' + digits.slice(2);
                } else if (digits.startsWith('62')) {
                    digits = '08' + digits.slice(2);
                }

                if (digits === '0') return '0';
                if (!digits.startsWith('08')) {
                    digits = digits.startsWith('8')
                        ? '0' + digits
                        : '08' + digits.replace(/^0+/, '');
                }

                return digits.slice(0, 15);
            }

            function validasiNama(showEmpty = true) {
                const val = (namaInput?.value || '').trim();
                if (val === '') {
                    if (showEmpty) {
                        setFieldError(namaInput, notifNama, 'input-error', 'Nama supplier belum diisi.');
                        return 'Nama supplier belum diisi.';
                    }
                    setFieldError(namaInput, notifNama, 'input-error', '');
                    return null;
                }
                setFieldError(namaInput, notifNama, 'input-error', '');
                return null;
            }

            function validasiTelp(showEmpty = true) {
                if (!telpInput) return null;
                const formatted = formatNomor08(telpInput.value);
                if (telpInput.value !== formatted) {
                    telpInput.value = formatted;
                }

                if (formatted === '') {
                    if (showEmpty) {
                        setFieldError(telpInput, notifTelp, 'input-error', 'Nomor telepon belum diisi.');
                        return 'Nomor telepon belum diisi.';
                    }
                    setFieldError(telpInput, notifTelp, 'input-error', '');
                    return null;
                }

                if (!/^08[0-9]{8,13}$/.test(formatted)) {
                    const msg = 'Nomor telepon harus berformat 08XXXXXXXXXX (10–15 digit).';
                    setFieldError(telpInput, notifTelp, 'input-error', msg);
                    return msg;
                }

                setFieldError(telpInput, notifTelp, 'input-error', '');
                return null;
            }

            function validasiAlamat(showEmpty = true) {
                const val = (alamatInput?.value || '').trim();
                if (val === '') {
                    if (showEmpty) {
                        setFieldError(alamatInput, notifAlamat, 'textarea-error', 'Alamat supplier belum diisi.');
                        return 'Alamat supplier belum diisi.';
                    }
                    setFieldError(alamatInput, notifAlamat, 'textarea-error', '');
                    return null;
                }
                setFieldError(alamatInput, notifAlamat, 'textarea-error', '');
                return null;
            }

            namaInput?.addEventListener('input', () => validasiNama(false));
            namaInput?.addEventListener('blur', () => validasiNama(true));

            telpInput?.addEventListener('input', () => validasiTelp(false));
            telpInput?.addEventListener('blur', () => validasiTelp(true));

            alamatInput?.addEventListener('input', () => validasiAlamat(false));
            alamatInput?.addEventListener('blur', () => validasiAlamat(true));

            if (telpInput?.value) {
                telpInput.value = formatNomor08(telpInput.value);
            }

            form?.addEventListener('submit', function (e) {
                const errors = [
                    validasiNama(true),
                    validasiTelp(true),
                    validasiAlamat(true),
                ].filter(Boolean);

                if (errors.length > 0) {
                    e.preventDefault();
                    if (clientAlert && clientAlertList) {
                        clientAlertList.innerHTML = errors.map(err => `<li>${err}</li>`).join('');
                        clientAlert.classList.remove('hidden');
                        clientAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                    return;
                }

                clientAlert?.classList.add('hidden');
            });
        });
    </script>
</x-layout>