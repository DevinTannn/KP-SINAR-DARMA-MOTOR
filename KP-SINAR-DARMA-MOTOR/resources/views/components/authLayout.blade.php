<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Login — Sinar Darma Motor KM 5' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 min-h-screen text-base-content flex flex-col justify-between">

    <!-- Bar Atas Ringan (Theme Swap) -->
    <header class="w-full px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="font-bold tracking-tight text-primary">Sinar Darma Motor KM 5</span>
            <span class="badge badge-ghost badge-sm hidden sm:inline-flex">Inventori</span>
        </div>

        <x-themeswap />
    </header>

    <!-- Konten Utama (Slot Login) -->
    <main class="flex-1 flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer footer-center p-4 text-base-content/60 text-xs">
        <aside>
            <p>Sinar Darma Motor KM 5 Palembang — Sistem Pencatatan Barang Masuk & Keluar</p>
        </aside>
    </footer>

</body>
</html>