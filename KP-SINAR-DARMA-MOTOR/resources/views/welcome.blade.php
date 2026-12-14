<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang — Sinar Darma Motor KM 5</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 min-h-screen text-base-content flex flex-col justify-between">

    <!-- Navbar -->
    <div class="navbar bg-base-100 shadow-sm px-4 lg:px-8">
        <div class="flex-1">
            <span class="text-lg font-bold tracking-tight text-primary">Sinar Darma Motor KM 5</span>
        </div>
        <div class="flex-none flex items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk</a>
            @endauth
        </div>
    </div>

    <!-- Hero Section -->
    <main class="flex-1 flex items-center justify-center p-6">
        <div class="hero max-w-4xl bg-base-100 rounded-box shadow-sm p-6 sm:p-10">
            <div class="hero-content text-center">
                <div class="max-w-2xl space-y-5">
                    <div class="badge badge-primary badge-outline">Sistem Pencatatan Inventori</div>
                    <h1 class="text-3xl sm:text-4xl font-bold leading-tight">
                        Sistem Pencatatan Barang Masuk dan Keluar
                    </h1>
                    <p class="text-base-content/70 text-sm sm:text-base">
                        Pengelolaan data barang, supplier, transaksi masuk/keluar dengan penyesuaian stok otomatis,
                        serta laporan riwayat, barang terlaris, dan rekomendasi supplier untuk
                        <span class="font-semibold text-base-content">Sinar Darma Motor KM 5</span>.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left pt-2">
                        <div class="card bg-base-200/70 p-4 rounded-box">
                            <h2 class="font-bold text-sm">Peran Gudang</h2>
                            <p class="text-xs text-base-content/70 mt-1">
                                Kelola data barang &amp; supplier serta catat barang masuk dan keluar dengan update stok otomatis.
                            </p>
                        </div>
                        <div class="card bg-base-200/70 p-4 rounded-box">
                            <h2 class="font-bold text-sm">Peran Pemilik</h2>
                            <p class="text-xs text-base-content/70 mt-1">
                                Kelola akun pengguna, pantau stok akhir, barang terlaris, riwayat transaksi, dan rekomendasi supplier.
                            </p>
                        </div>
                    </div>

                    <div class="pt-3 flex justify-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">Masuk ke Sistem</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer footer-center p-4 bg-base-100 text-base-content/60 text-xs border-t border-base-300">
        <aside>
            <p>Sinar Darma Motor KM 5 Palembang — Kerja Praktik Sistem Informasi</p>
        </aside>
    </footer>

</body>
</html>