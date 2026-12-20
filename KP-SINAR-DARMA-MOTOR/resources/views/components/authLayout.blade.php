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

<body class="flex min-h-screen flex-col bg-base-200 text-base-content antialiased">

    {{-- HEADER --}}
    <header class="flex w-full items-center justify-between border-b border-base-300 bg-base-100 px-4 py-4 sm:px-8">

        {{-- IDENTITAS APLIKASI --}}
        <div class="flex min-w-0 items-center gap-2">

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
                <p class="truncate text-sm font-bold tracking-tight text-primary sm:text-base">
                    Sinar Darma Motor KM 5
                </p>

                <p class="text-[10px] text-base-content/60 sm:text-xs">
                    Sistem Inventori
                </p>
            </div>

        </div>

        {{-- TOMBOL TEMA --}}
        <div class="flex shrink-0 items-center gap-2">

            <x-themeswap />

        </div>

    </header>

    {{-- KONTEN UTAMA --}}
    <main class="flex flex-1 items-center justify-center px-4 py-8 sm:py-12">

        <div class="w-full max-w-md">
            {{ $slot }}
        </div>

    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-base-300 bg-base-100 px-4 py-5 text-center">

        <p class="text-xs leading-relaxed text-base-content/70">
            Sinar Darma Motor KM 5 Palembang
        </p>

        <p class="mt-1 text-[10px] text-base-content/50">
            Sistem Pencatatan Barang Masuk & Keluar
            &copy; {{ date('Y') }}
        </p>

    </footer>

</body>
</html>