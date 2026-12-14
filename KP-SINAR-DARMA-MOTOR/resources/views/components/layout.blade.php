<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sinar Darma Motor KM 5 - Sistem Pencatatan Barang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 min-h-screen text-base-content">

    <div class="drawer lg:drawer-open">
        <input id="sidebar-drawer" type="checkbox" class="drawer-toggle" />

        <!-- Konten Utama -->
        <div class="drawer-content flex flex-col min-h-screen">
            <!-- Navbar Atas (Mobile & Info User) -->
            <div class="navbar bg-base-100 shadow-sm px-4 lg:px-6 sticky top-0 z-20">
                <div class="flex-none lg:hidden">
                    <label for="sidebar-drawer" aria-label="Buka menu" class="btn btn-square btn-ghost">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-6 h-6 stroke-current">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </label>
                </div>

                <div class="flex-1">
                    <span class="font-semibold text-base lg:hidden">Sinar Darma Motor</span>
                </div>

                <div class="flex-none flex items-center gap-3">
                    @auth
                        <div class="text-right hidden sm:block">
                            <div class="text-sm font-semibold leading-tight">{{ Auth::user()->nama_lengkap }}</div>
                            <div class="text-xs text-base-content/60">{{ Auth::user()->role }}</div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline btn-error">
                                Keluar
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            <!-- Slot Halaman (Barang, Supplier, Transaksi, Laporan, dll.) -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="footer footer-center p-4 bg-base-100 text-base-content/60 text-xs border-t border-base-300">
                <aside>
                    <p>Sinar Darma Motor KM 5 Palembang — Sistem Pencatatan Barang Masuk & Keluar</p>
                </aside>
            </footer>
        </div>

        <!-- Sidebar Navigasi -->
        <div class="drawer-side z-30">
            <label for="sidebar-drawer" aria-label="Tutup menu" class="drawer-overlay"></label>

            <aside class="w-64 min-h-full bg-base-100 border-r border-base-300 flex flex-col">
                <!-- Brand Sidebar -->
                <div class="p-5 border-b border-base-300">
                    <a href="{{ route('dashboard') }}" class="block">
                        <div class="text-lg font-bold tracking-tight text-primary">Sinar Darma Motor</div>
                        <div class="text-xs text-base-content/60 mt-0.5">Inventori Gudang KM 5</div>
                    </a>
                </div>

                <!-- Menu Berdasarkan Role -->
                <ul class="menu p-4 gap-1 flex-1 w-full">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active font-semibold' : '' }}">
                            Dashboard
                        </a>
                    </li>

                    @auth
                        @if (Auth::user()->role === 'Gudang')
                            <li class="menu-title mt-3">Master Data</li>
                            <li>
                                <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active font-semibold' : '' }}">
                                    Data Barang
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('supplier.index') }}" class="{{ request()->routeIs('supplier.*') ? 'active font-semibold' : '' }}">
                                    Data Supplier
                                </a>
                            </li>

                            <li class="menu-title mt-3">Transaksi</li>
                            <li>
                                <a href="{{ route('barang-masuk.index') }}" class="{{ request()->routeIs('barang-masuk.*') ? 'active font-semibold' : '' }}">
                                    Barang Masuk
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('barang-keluar.index') }}" class="{{ request()->routeIs('barang-keluar.*') ? 'active font-semibold' : '' }}">
                                    Barang Keluar
                                </a>
                            </li>
                        @elseif (Auth::user()->role === 'Pemilik')
                            <li class="menu-title mt-3">Manajemen & Laporan</li>
                            <li>
                                <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active font-semibold' : '' }}">
                                    Laporan & Rekomendasi
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('pengguna.index') }}" class="{{ request()->routeIs('pengguna.*') ? 'active font-semibold' : '' }}">
                                    Kelola Akun Pengguna
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <!-- Info Role Bawah Sidebar -->
                @auth
                    <div class="p-4 border-t border-base-300 bg-base-200/50 text-xs">
                        <div class="text-base-content/60">Masuk sebagai:</div>
                        <div class="font-semibold truncate">{{ Auth::user()->nama_lengkap }}</div>
                        <span class="badge badge-primary badge-xs mt-1">{{ Auth::user()->role }}</span>
                    </div>
                @endauth
            </aside>
        </div>
    </div>

</body>
</html>