<x-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 space-y-5">

        {{-- Header --}}
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 21h18M5 21V7l8-4 6 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                        Edit Supplier
                    </h1>
                    <p class="text-xs sm:text-sm text-base-content/60 mt-0.5">
                        Perbarui informasi supplier yang terdaftar.
                    </p>
                </div>
            </div>

            <a href="{{ route('supplier.index') }}"
                class="btn btn-ghost btn-sm shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- Informasi Kode Supplier --}}
        <div class="bg-base-200/50 border-2 border-base-300 rounded-xl p-4">
            <p class="text-xs text-base-content/60 mb-1">
                Kode Supplier
            </p>
            <p class="font-mono font-semibold text-primary">
                {{ $supplier->id_supplier }}
            </p>
        </div>

        {{-- Notifikasi Error Client-Side --}}
        <div id="clientFormAlert" role="alert" class="hidden alert alert-warning rounded-xl text-sm">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-5 h-5 shrink-0" fill="none"
                viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46-1.73l-8.1 14.02z" />
            </svg>
            <div>
                <p class="font-semibold mb-1">
                    Periksa kembali data supplier:
                </p>
                <ul id="clientFormAlertList" class="list-disc list-inside"></ul>
            </div>
        </div>

        {{-- Error Validasi --}}
        @if ($errors->any())
            <div role="alert" class="alert alert-error rounded-xl text-sm">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46-1.73l-8.1 14.02z" />
                </svg>

                <div>
                    <p class="font-semibold mb-1">
                        Terdapat kesalahan pada input:
                    </p>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Form Edit Supplier --}}
        <div class="bg-base-100 border-2 border-base-300 rounded-2xl shadow-sm overflow-hidden">

            {{-- Form Header --}}
            <div class="p-4 sm:p-5 border-b-2 border-base-300">
                <h2 class="font-semibold text-base sm:text-lg">
                    Informasi Supplier
                </h2>
                <p class="text-xs sm:text-sm text-base-content/60 mt-1">
                    Lengkapi informasi supplier dengan benar.
                </p>
            </div>

            <form id="formEditSupplier"
                action="{{ route('supplier.update', $supplier->id_supplier) }}"
                method="POST"
                novalidate>
                @csrf
                @method('PUT')

                <div class="p-4 sm:p-5 space-y-4">

                    {{-- Kode Supplier --}}
                    <div class="form-control">
                        <label class="label" for="id_supplier">
                            <span class="label-text font-medium">
                                Kode Supplier
                            </span>
                        </label>

                        <input
                            type="text"
                            id="id_supplier"
                            value="{{ $supplier->id_supplier }}"
                            class="input input-bordered w-full rounded-xl font-mono bg-base-200"
                            disabled
                        />
                    </div>

                    {{-- Nama Supplier --}}
                    <div class="form-control">
                        <label class="label" for="nama_supplier">
                            <span class="label-text font-medium">
                                Nama Supplier
                            </span>
                            <span class="label-text-alt text-error">*</span>
                        </label>

                        <input
                            type="text"
                            id="nama_supplier"
                            name="nama_supplier"
                            value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                            maxlength="50"
                            placeholder="Masukkan nama supplier"
                            class="input input-bordered w-full rounded-xl focus:outline-none focus:border-primary @error('nama_supplier') input-error @enderror"
                            required
                        />

                        <p id="notif_nama_supplier" class="hidden text-error text-xs mt-1 font-medium">
                            Nama supplier belum diisi.
                        </p>

                        @error('nama_supplier')
                            <label class="label">
                                <span class="label-text-alt text-error">
                                    {{ $message }}
                                </span>
                            </label>
                        @enderror
                    </div>

                    {{-- Nomor Telepon --}}
                    <div class="form-control">
                        <label class="label" for="no_telp">
                            <span class="label-text font-medium">
                                Nomor Telepon
                            </span>
                            <span class="label-text-alt text-error">*</span>
                        </label>

                        <input
                            type="tel"
                            id="no_telp"
                            name="no_telp"
                            value="{{ old('no_telp', $supplier->nomor_telepon) }}"
                            maxlength="15"
                            inputmode="numeric"
                            pattern="^08[0-9]{8,13}$"
                            placeholder="Contoh: 081234567890"
                            class="input input-bordered w-full rounded-xl font-mono focus:outline-none focus:border-primary @error('no_telp') input-error @enderror"
                            required
                        />

                        <label class="label pt-1">
                            <span class="label-text-alt text-base-content/60">
                                Hanya angka, format 08XXXXXXXXXX (10–15 digit).
                            </span>
                        </label>

                        <p id="notif_no_telp" class="hidden text-error text-xs mt-0.5 font-medium">
                            Nomor telepon belum diisi.
                        </p>

                        @error('no_telp')
                            <label class="label">
                                <span class="label-text-alt text-error">
                                    {{ $message }}
                                </span>
                            </label>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="form-control">
                        <label class="label" for="alamat">
                            <span class="label-text font-medium">
                                Alamat
                            </span>
                            <span class="label-text-alt text-error">*</span>
                        </label>

                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            maxlength="255"
                            placeholder="Masukkan alamat supplier"
                            class="textarea textarea-bordered w-full rounded-xl focus:outline-none focus:border-primary @error('alamat') textarea-error @enderror"
                            required
                        >{{ old('alamat', $supplier->alamat) }}</textarea>

                        <p id="notif_alamat" class="hidden text-error text-xs mt-1 font-medium">
                            Alamat supplier belum diisi.
                        </p>

                        @error('alamat')
                            <label class="label">
                                <span class="label-text-alt text-error">
                                    {{ $message }}
                                </span>
                            </label>
                        @enderror
                    </div>

                </div>

                {{-- Footer --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 p-4 sm:p-5 border-t-2 border-base-300 bg-base-200/30">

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
                        Simpan Perubahan
                    </button>

                </div>
            </form>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('formEditSupplier');
            const namaInput = document.getElementById('nama_supplier');
            const telpInput = document.getElementById('no_telp');
            const alamatInput = document.getElementById('alamat');

            const notifNama = document.getElementById('notif_nama_supplier');
            const notifTelp = document.getElementById('notif_no_telp');
            const notifAlamat = document.getElementById('notif_alamat');

            const clientAlert = document.getElementById('clientFormAlert');
            const clientAlertList = document.getElementById('clientFormAlertList');

            function setError(el, notifEl, errClass, msg) {
                if (!el || !notifEl) return;
                if (msg) {
                    el.classList.add(errClass);
                    notifEl.textContent = msg;
                    notifEl.classList.remove('hidden');
                } else {
                    el.classList.remove(errClass);
                    notifEl.classList.add('hidden');
                }
            }

            function sanitizeAngkaTelp() {
                if (!telpInput) return;
                const cleaned = telpInput.value.replace(/\D+/g, '').slice(0, 15);
                if (telpInput.value !== cleaned) {
                    telpInput.value = cleaned;
                }
            }

            function validasiNama(showEmpty = true) {
                const val = (namaInput?.value || '').trim();
                if (!val) {
                    if (showEmpty) {
                        const msg = 'Nama supplier belum diisi.';
                        setError(namaInput, notifNama, 'input-error', msg);
                        return msg;
                    }
                    setError(namaInput, notifNama, 'input-error', '');
                    return null;
                }
                setError(namaInput, notifNama, 'input-error', '');
                return null;
            }

            function validasiTelp(showEmpty = true) {
                sanitizeAngkaTelp();
                const val = (telpInput?.value || '').trim();
                if (!val) {
                    if (showEmpty) {
                        const msg = 'Nomor telepon belum diisi.';
                        setError(telpInput, notifTelp, 'input-error', msg);
                        return msg;
                    }
                    setError(telpInput, notifTelp, 'input-error', '');
                    return null;
                }
                if (!/^08[0-9]{8,13}$/.test(val)) {
                    const msg = 'Nomor telepon harus angka berformat 08XXXXXXXXXX (10-15 digit).';
                    setError(telpInput, notifTelp, 'input-error', msg);
                    return msg;
                }
                setError(telpInput, notifTelp, 'input-error', '');
                return null;
            }

            function validasiAlamat(showEmpty = true) {
                const val = (alamatInput?.value || '').trim();
                if (!val) {
                    if (showEmpty) {
                        const msg = 'Alamat supplier belum diisi.';
                        setError(alamatInput, notifAlamat, 'textarea-error', msg);
                        return msg;
                    }
                    setError(alamatInput, notifAlamat, 'textarea-error', '');
                    return null;
                }
                setError(alamatInput, notifAlamat, 'textarea-error', '');
                return null;
            }

            namaInput?.addEventListener('input', () => validasiNama(false));
            namaInput?.addEventListener('blur', () => validasiNama(true));

            telpInput?.addEventListener('input', () => validasiTelp(false));
            telpInput?.addEventListener('paste', () => setTimeout(() => validasiTelp(false), 0));
            telpInput?.addEventListener('blur', () => validasiTelp(true));

            alamatInput?.addEventListener('input', () => validasiAlamat(false));
            alamatInput?.addEventListener('blur', () => validasiAlamat(true));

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