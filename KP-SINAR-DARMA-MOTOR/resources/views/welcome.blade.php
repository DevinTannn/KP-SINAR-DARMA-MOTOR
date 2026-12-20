<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title>Selamat Datang — Sinar Darma Motor KM 5</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-base-200 text-base-content">

    {{-- NAVBAR --}}
    <header class="navbar sticky top-0 z-30 border-b border-base-300 bg-base-100 px-4 shadow-sm sm:px-6 lg:px-10">
        <div class="flex-1">
            <a href="{{ url('/') }}"
               class="text-base font-bold tracking-tight text-primary sm:text-lg">
                Sinar Darma Motor KM 5
            </a>
        </div>

        <div class="flex items-center gap-2">
            {{-- TEMA --}}
            <x-themeswap />

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                    Masuk
                </a>
            @endauth
        </div>
    </header>

    {{-- HERO SECTION --}}
    <main class="flex flex-1 items-center justify-center px-4 py-10 sm:px-6 lg:py-16">
        <div class="w-full max-w-5xl overflow-hidden rounded-2xl border border-base-300 bg-base-100 shadow-sm">

            <div class="px-5 py-10 text-center sm:px-10 sm:py-14 lg:px-16">

                {{-- LABEL --}}
                <div class="mb-5">
                    <span class="badge badge-primary badge-outline px-3 py-3 text-xs font-semibold">
                        Sistem Pencatatan Inventori
                    </span>
                </div>

                {{-- JUDUL --}}
                <h1 class="mx-auto max-w-3xl text-3xl font-bold leading-tight tracking-tight text-base-content sm:text-4xl lg:text-5xl">
                    Sistem Pencatatan Barang Masuk dan Keluar
                </h1>

                {{-- DESKRIPSI --}}
                <p class="mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-base-content/70 sm:text-base">
                    Pengelolaan data barang, supplier, transaksi masuk dan keluar dengan penyesuaian stok otomatis,
                    serta laporan riwayat, barang terlaris, dan rekomendasi supplier untuk
                    <span class="font-semibold text-base-content">
                        Sinar Darma Motor KM 5
                    </span>.
                </p>

                {{-- INFORMASI HAK AKSES --}}
                <div class="mt-10 grid grid-cols-1 gap-4 text-left sm:grid-cols-2">

                    {{-- GUDANG --}}
                    <div class="rounded-2xl border border-base-300 bg-base-200/60 p-5 transition-colors">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 10l9-7 9 7v10a1 1 0 01-1 1H4a1 1 0 01-1-1V10z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M9 21v-8h6v8"/>
                            </svg>
                        </div>

                        <h2 class="mt-4 font-bold text-base-content">
                            Peran Gudang
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-base-content/70">
                            Kelola data barang dan supplier serta catat barang masuk dan keluar dengan pembaruan stok otomatis.
                        </p>
                    </div>

                    {{-- PEMILIK --}}
                    <div class="rounded-2xl border border-base-300 bg-base-200/60 p-5 transition-colors">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary/10 text-secondary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 12a4 4 0 100-8 4 4 0 000 8z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M4 20a8 8 0 0116 0"/>
                            </svg>
                        </div>

                        <h2 class="mt-4 font-bold text-base-content">
                            Peran Pemilik
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-base-content/70">
                            Kelola akun pengguna, pantau stok akhir, barang terlaris, riwayat transaksi, dan rekomendasi supplier.
                        </p>
                    </div>
                </div>

                {{-- TOMBOL MASUK --}}
                <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary px-8">
                            Buka Dashboard
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary px-8">
                            Masuk ke Sistem
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-base-300 bg-base-100 px-4 py-5 text-center">
        <p class="text-xs text-base-content/60">
            Sinar Darma Motor KM 5 Palembang
            <span class="mx-1">—</span>
            Kerja Praktik Sistem Informasi
        </p>
    </footer>

</body>
</html>