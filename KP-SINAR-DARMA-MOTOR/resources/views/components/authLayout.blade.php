<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title>{{ $title ?? 'Sinar Darma Motor KM 5' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-base-100 text-base-content antialiased">

    <div class="flex min-h-screen">

        {{-- BAGIAN KIRI --}}
        <section class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-primary p-12 text-primary-content lg:flex xl:p-16">

            {{-- DEKORASI --}}
            <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full border border-primary-content/10"></div>
            <div class="absolute -bottom-40 -left-32 h-96 w-96 rounded-full border border-primary-content/10"></div>

            {{-- IDENTITAS APLIKASI --}}
            <div class="relative z-10 flex items-center gap-3">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-content/15">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 13h2l2-5h10l2 5h2v5h-2a2 2 0 01-4 0H9a2 2 0 01-4 0H3v-5zM7 8l1-3h8l1 3"
                        />
                    </svg>
                </div>

                <div>
                    <p class="text-base font-bold tracking-tight">
                        Sinar Darma Motor KM 5
                    </p>

                    <p class="text-xs text-primary-content/70">
                        Sistem Manajemen Persediaan
                    </p>
                </div>

            </div>

            {{-- KONTEN UTAMA --}}
            <div class="relative z-10 max-w-xl py-12">

                <div class="mb-6 h-1 w-16 rounded-full bg-primary-content/70"></div>

                <h1 class="text-4xl font-bold leading-tight tracking-tight xl:text-5xl">
                    Kelola Persediaan Anda.
                    <span class="mt-2 block text-primary-content/70">
                        Kembangkan Usaha Anda.
                    </span>
                </h1>

                <p class="mt-6 max-w-md text-sm leading-7 text-primary-content/75 xl:text-base">
                    Pantau persediaan barang, kelola data produk, dan catat setiap
                    transaksi barang masuk maupun keluar dengan lebih mudah.
                </p>

                {{-- KEUNGGULAN SISTEM --}}
                <div class="mt-10 space-y-6">

                    {{-- PENGELOLAAN BARANG --}}
                    <div class="flex items-center gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-content/15">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                />
                            </svg>

                        </div>

                        <div>
                            <p class="text-sm font-semibold">
                                Pengelolaan Data Barang
                            </p>

                            <p class="mt-1 text-xs leading-relaxed text-primary-content/70">
                                Kelola informasi barang dan pantau jumlah persediaan.
                            </p>
                        </div>

                    </div>

                    {{-- PENCATATAN TRANSAKSI --}}
                    <div class="flex items-center gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-content/15">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 4v16m8-8H4"
                                />
                            </svg>

                        </div>

                        <div>
                            <p class="text-sm font-semibold">
                                Pencatatan Transaksi
                            </p>

                            <p class="mt-1 text-xs leading-relaxed text-primary-content/70">
                                Catat barang masuk dan barang keluar secara terstruktur.
                            </p>
                        </div>

                    </div>

                    {{-- LAPORAN PERSEDIAAN --}}
                    <div class="flex items-center gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-content/15">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-4"
                                />
                            </svg>

                        </div>

                        <div>
                            <p class="text-sm font-semibold">
                                Laporan Persediaan
                            </p>

                            <p class="mt-1 text-xs leading-relaxed text-primary-content/70">
                                Lihat riwayat transaksi dan informasi persediaan barang.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- FOOTER BAGIAN KIRI --}}
            <div class="relative z-10">

                <div class="mb-4 h-px w-full bg-primary-content/20"></div>

                <p class="text-xs text-primary-content/70">
                    Sistem Pencatatan Barang Masuk dan Keluar
                </p>

                <p class="mt-1 text-xs text-primary-content/50">
                    Sinar Darma Motor KM 5 Palembang
                </p>

            </div>

        </section>

        {{-- BAGIAN KANAN --}}
        <section class="flex min-h-screen w-full flex-col lg:w-1/2">

            {{-- HEADER --}}
            <header class="flex items-center justify-between border-b border-base-300 bg-base-100 px-5 py-4 lg:justify-end lg:border-0 lg:px-10 lg:py-6">

                {{-- IDENTITAS APLIKASI PADA MOBILE --}}
                <div class="flex min-w-0 items-center gap-2 lg:hidden">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary text-primary-content">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M3 13h2l2-5h10l2 5h2v5h-2a2 2 0 01-4 0H9a2 2 0 01-4 0H3v-5zM7 8l1-3h8l1 3"
                            />
                        </svg>

                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-primary">
                            Sinar Darma Motor KM 5
                        </p>

                        <p class="text-[10px] text-base-content/60">
                            Sistem Manajemen Persediaan
                        </p>
                    </div>

                </div>

                {{-- PILIHAN TEMA --}}
                <div class="shrink-0">
                    <x-themeswap />
                </div>

            </header>

            {{-- FORM AUTENTIKASI --}}
            <main class="flex flex-1 items-center justify-center px-5 py-10 sm:px-10">

                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>

            </main>

            {{-- FOOTER BAGIAN KANAN --}}
            <footer class="border-t border-base-300 px-5 py-5 text-center">

                <p class="text-xs leading-relaxed text-base-content/60">
                    Sinar Darma Motor KM 5 Palembang
                </p>

                <p class="mt-1 text-[10px] text-base-content/50">
                    Sistem Pencatatan Barang Masuk dan Keluar
                    &copy; {{ date('Y') }}
                </p>

            </footer>

        </section>

    </div>

</body>
</html>