<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- TERAPKAN TEMA SEBELUM HALAMAN DITAMPILKAN --}}
    <script>
        (function () {
            let theme = 'light';

            try {
                theme = localStorage.getItem('sinar-darma-theme') === 'dark'
                    ? 'dark'
                    : 'light';
            } catch (error) {
                theme = 'light';
            }

            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.style.colorScheme = theme;
        })();
    </script>

    <title>{{ $title ?? 'Sinar Darma Motor' }}</title>

    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    <link
        rel="preload"
        as="image"
        href="{{ asset('logo.png') }}"
        fetchpriority="high"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            min-height: 100%;
            background-color: #ffffff;
        }

        html[data-theme="light"] {
            background-color: #ffffff;
            color-scheme: light;
        }

        html[data-theme="dark"] {
            background-color: #1d232a;
            color-scheme: dark;
        }

        body {
            min-height: 100vh;
            background-color: var(--color-base-100, #ffffff);
            color: var(--color-base-content, #1f2937);
        }

        html[data-theme="dark"] body {
            background-color: var(--color-base-100, #1d232a);
            color: var(--color-base-content, #ffffff);
        }

        /* NAVBAR */
        .app-navbar {
            display: flex;
            flex-wrap: nowrap;
            width: 100%;
            min-width: 0;
        }

        .navbar-brand {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
        }

        .navbar-brand span {
            display: block;
            width: 100%;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .navbar-actions {
            display: flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 6px;
            min-width: 0;
        }

        /* SIDEBAR MOBILE */
        @media (max-width: 1023px) {
            .drawer-side {
                visibility: visible !important;
                pointer-events: none;
                z-index: 50;
            }

            .drawer-toggle:checked ~ .drawer-side {
                visibility: visible !important;
                pointer-events: auto;
            }

            .drawer-side > .drawer-overlay {
                opacity: 0;
                pointer-events: none;
                transition: opacity 350ms ease;
            }

            .drawer-toggle:checked ~ .drawer-side > .drawer-overlay {
                opacity: 1;
                pointer-events: auto;
            }

            .drawer-side > aside {
                width: 80vw;
                max-width: 280px;
                min-width: 240px;
                height: 100vh;
                height: 100dvh;
                display: flex;
                flex-direction: column;
                overflow-x: hidden;
                overflow-y: auto;
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: touch;
                transform: translateX(-100%);
                transition: transform 350ms cubic-bezier(0.22, 1, 0.36, 1);
                will-change: transform;
                pointer-events: auto;
            }

            .drawer-toggle:checked ~ .drawer-side > aside {
                transform: translateX(0);
            }

            .drawer-content {
                min-height: 100vh;
                min-width: 0;
                overflow: visible;
                transition: filter 350ms ease;
            }

            .drawer-toggle:checked ~ .drawer-content {
                filter: blur(2px) brightness(0.75);
            }

            .app-navbar {
                padding-left: 6px;
                padding-right: 8px;
                gap: 0;
            }

            .navbar-brand {
                padding-left: 6px;
                padding-right: 4px;
            }

            .navbar-brand span {
                font-size: 14px;
            }

            .navbar-actions {
                gap: 4px;
            }
        }

        /* LAYAR MOBILE SANGAT KECIL */
        @media (max-width: 360px) {
            .navbar-brand span {
                font-size: 12px;
            }

            .navbar-actions {
                gap: 2px;
            }

            .navbar-profile-avatar {
                width: 32px !important;
                height: 32px !important;
            }
        }

        /* SIDEBAR DESKTOP */
        @media (min-width: 1024px) {
            .drawer-side {
                position: sticky;
                top: 0;
                height: 100vh;
                overflow: hidden;
                visibility: visible !important;
                pointer-events: auto;
            }

            .drawer-side > aside {
                width: 256px;
                height: 100vh;
                display: flex;
                flex-direction: column;
                overflow-x: hidden;
                overflow-y: auto;
                transform: none !important;
            }

            .drawer-content {
                min-width: 0;
                min-height: 100vh;
            }

            .navbar-brand span {
                font-size: 18px;
            }
        }

        /* LOGO SIDEBAR */
        .sidebar-logo {
            width: 48px;
            height: 48px;
            min-width: 48px;
            min-height: 48px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 12px;
            background-color: var(--color-base-100, #ffffff);
        }

        .sidebar-logo img {
            display: block;
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        /* HEADER SIDEBAR */
        .sidebar-header {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-width: 0;
            padding: 12px 48px 12px 16px;
            flex: none;
            border-bottom: 1px solid var(--color-base-300);
            background-color: var(--color-base-200);
        }

        .sidebar-header-text {
            flex: 1 1 auto;
            min-width: 0;
            overflow: visible;
        }

        .sidebar-header-title {
            display: block;
            width: 100%;
            white-space: nowrap;
            overflow: visible;
            text-overflow: clip;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.4;
        }

        .sidebar-header-subtitle {
            margin-top: 3px;
            font-size: 12px;
            white-space: nowrap;
            color: var(--color-base-content);
            opacity: 0.6;
        }

        .sidebar-close-button {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
        }

        /* MENU SIDEBAR */
        .sidebar-menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid transparent;
            border-radius: 10px;
            transition:
                background-color 200ms ease,
                border-color 200ms ease,
                color 200ms ease;
        }

        .sidebar-menu-link:hover {
            background-color: var(--color-base-100);
            border-color: var(--color-base-300);
        }

        .sidebar-menu-link.active {
            background-color: color-mix(
                in srgb,
                var(--color-primary) 10%,
                transparent
            );
            border-color: var(--color-primary);
            color: var(--color-primary);
            font-weight: 600;
        }

        .sidebar-menu-link.active svg {
            color: var(--color-primary);
        }

        .menu .menu-title {
            cursor: default;
            pointer-events: none;
            user-select: none;
        }

        /* MODAL LOGOUT RESPONSIVE */
        #logout-modal {
            z-index: 100;
            padding: 16px;
            place-items: center;
        }

        #logout-modal::backdrop {
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(3px);
        }

        #logout-modal .modal-box {
            width: 100%;
            max-width: 400px;
            max-height: calc(100dvh - 32px);
            overflow-y: auto;
            border-radius: 20px;
            padding: 24px;
            margin: auto;
            animation: logoutModalShow 200ms ease-out;
        }

        @keyframes logoutModalShow {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.96);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 480px) {
            #logout-modal {
                padding: 16px;
                place-items: center;
            }

            #logout-modal .modal-box {
                width: 100%;
                max-width: 360px;
                padding: 22px 20px;
                border-radius: 20px;
            }
        }

        /* REDUCED MOTION */
        @media (prefers-reduced-motion: reduce) {
            .drawer-side > aside,
            .drawer-side > .drawer-overlay,
            .drawer-content,
            .sidebar-menu-link,
            #logout-modal .modal-box {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-base-100 text-base-content">

@php
    $user = auth()->user();

    $namaPengguna = $user->nama_lengkap ?? 'Pengguna';

    $namaBagian = preg_split('/\s+/', trim($namaPengguna));

    $inisial = '';

    foreach (array_slice($namaBagian, 0, 2) as $bagian) {
        $inisial .= mb_substr($bagian, 0, 1);
    }

    $inisial = mb_strtoupper($inisial);

    $rolePengguna = $user->role ?? '-';

    // Pemeriksaan role pengguna.
    $isGudang = $user && $user->role === 'Gudang';
    $isPemilik = $user && $user->role === 'Pemilik';

    // Status menu berdasarkan halaman.
    $menuLaporanGudangAktif = $isGudang && request()->routeIs(
        'laporan.index',
        'laporan.store'
    );

    $menuArsipAktif = request()->routeIs('laporan.arsip.*');
@endphp

<div class="drawer lg:drawer-open">

    {{-- SIDEBAR CHECKBOX --}}
    <input
        id="sidebar-drawer"
        type="checkbox"
        class="drawer-toggle"
    >

    {{-- PULIHKAN STATUS SIDEBAR --}}
    <script>
        (function () {
            const drawer = document.getElementById('sidebar-drawer');

            if (!drawer) return;

            try {
                if (
                    window.innerWidth < 1024 &&
                    sessionStorage.getItem('sidebar-open') === 'true'
                ) {
                    drawer.checked = true;
                }
            } catch (error) {
                drawer.checked = false;
            }

            drawer.addEventListener('change', function () {
                try {
                    sessionStorage.setItem(
                        'sidebar-open',
                        this.checked ? 'true' : 'false'
                    );
                } catch (error) {
                    console.error('Gagal menyimpan sidebar:', error);
                }
            });
        })();
    </script>

    {{-- KONTEN UTAMA --}}
    <div class="drawer-content flex min-h-screen min-w-0 flex-col">

        {{-- NAVBAR --}}
        <header class="app-navbar navbar sticky top-0 z-30 min-h-16 border-b border-base-300 bg-base-200 shadow-sm">

            {{-- TOMBOL SIDEBAR MOBILE --}}
            <div class="flex-none lg:hidden">
                <label
                    for="sidebar-drawer"
                    aria-label="Buka menu"
                    class="btn btn-square btn-ghost btn-sm sm:btn-md"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </label>
            </div>

            {{-- NAMA APLIKASI --}}
            <div class="navbar-brand px-2">
                <span class="font-bold text-base-content">
                    Sinar Darma Motor
                </span>
            </div>

            {{-- PROFIL DAN TEMA NAVBAR --}}
            <div class="navbar-actions">

                <x-themeswap />

                {{-- PROFIL PENGGUNA --}}
                <div class="flex flex-none items-center gap-2">

                    <div class="avatar placeholder">
                        <div class="navbar-profile-avatar flex h-9 w-9 items-center justify-center rounded-full bg-primary text-primary-content">
                            <span class="text-sm font-bold">
                                {{ $inisial }}
                            </span>
                        </div>
                    </div>

                    <div class="hidden text-right sm:block">
                        <p class="max-w-36 truncate text-sm font-semibold">
                            {{ $namaPengguna }}
                        </p>

                        <p class="text-xs text-base-content/60">
                            {{ $rolePengguna }}
                        </p>
                    </div>

                </div>

            </div>
        </header>

        {{-- AREA HALAMAN --}}
        <main class="w-full min-w-0 flex-1 bg-base-100 p-3 sm:p-5 lg:p-6">
            {{ $slot }}
        </main>

        {{-- FOOTER --}}
        <footer class="border-t border-base-300 bg-base-100 px-4 py-4 text-center text-xs text-base-content/60">
            © {{ date('Y') }} Sinar Darma Motor KM 5. All rights reserved.
        </footer>

    </div>

    {{-- SIDEBAR --}}
    <div class="drawer-side">

        {{-- BACKDROP --}}
        <label
            for="sidebar-drawer"
            aria-label="Tutup menu"
            class="drawer-overlay bg-neutral/40 backdrop-blur-[2px]"
        ></label>

        {{-- SIDEBAR UTAMA --}}
        <aside class="border-r border-base-300 bg-base-200">

            {{-- HEADER LOGO --}}
            <div class="sidebar-header">

                <div class="sidebar-logo p-1 shadow-sm">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="Logo Sinar Darma Motor"
                        width="48"
                        height="48"
                        loading="eager"
                        fetchpriority="high"
                        decoding="sync"
                    >
                </div>

                <div class="sidebar-header-text">
                    <h1 class="sidebar-header-title text-base-content">
                        Sinar Darma Motor
                    </h1>

                    <p class="sidebar-header-subtitle">
                        Sistem Informasi
                    </p>
                </div>

                {{-- TOMBOL TUTUP MOBILE --}}
                <label
                    for="sidebar-drawer"
                    aria-label="Tutup sidebar"
                    class="sidebar-close-button btn btn-circle btn-ghost btn-sm flex-none lg:hidden"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </label>

            </div>

            {{-- MENU NAVIGASI --}}
            <ul class="menu w-full flex-1 gap-1 p-3">

                {{-- MENU UTAMA --}}
                <li class="menu-title">
                    <span>MENU UTAMA</span>
                </li>

                {{-- DASHBOARD --}}
                <li>
                    <a
                        href="{{ route('dashboard') }}"
                        @class([
                            'sidebar-menu-link',
                            'active' => request()->routeIs('dashboard'),
                        ])
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 10.5L12 3l9 7.5V21h-6v-6H9v6H3V10.5z"/>
                        </svg>
                        Dashboard
                    </a>
                </li>

                {{-- =====================================================
                     MENU GUDANG
                ====================================================== --}}

                @if($isGudang)

                    {{-- DATA MASTER --}}
                    <li class="menu-title mt-3">
                        <span>DATA MASTER</span>
                    </li>

                    {{-- BARANG --}}
                    <li>
                        <a
                            href="{{ route('barang.index') }}"
                            @class([
                                'sidebar-menu-link',
                                'active' => request()->routeIs('barang.*'),
                            ])
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            Barang
                        </a>
                    </li>

                    {{-- SUPPLIER --}}
                    <li>
                        <a
                            href="{{ route('supplier.index') }}"
                            @class([
                                'sidebar-menu-link',
                                'active' => request()->routeIs('supplier.*'),
                            ])
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16 11c1.657 0 3-1.567 3-3.5S17.657 4 16 4s-3 1.567-3 3.5 1.343 3.5 3 3.5zM8 11c1.657 0 3-1.567 3-3.5S9.657 4 8 4 5 5.567 5 7.5 6.343 11 8 11zm8 2c-2.21 0-4 1.79-4 4v3h8v-3c0-2.21-1.79-4-4-4zM8 13c-2.21 0-4 1.79-4 4v3h6"/>
                            </svg>
                            Supplier
                        </a>
                    </li>

                    {{-- TRANSAKSI --}}
                    <li class="menu-title mt-3">
                        <span>TRANSAKSI</span>
                    </li>

                    {{-- BARANG MASUK --}}
                    <li>
                        <a
                            href="{{ route('barang-masuk.index') }}"
                            @class([
                                'sidebar-menu-link',
                                'active' => request()->routeIs('barang-masuk.*'),
                            ])
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/>
                            </svg>
                            Barang Masuk
                        </a>
                    </li>

                    {{-- BARANG KELUAR --}}
                    <li>
                        <a
                            href="{{ route('barang-keluar.index') }}"
                            @class([
                                'sidebar-menu-link',
                                'active' => request()->routeIs('barang-keluar.*'),
                            ])
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 20V8m0 0l-4 4m4-4l4 4M4 4h16"/>
                            </svg>
                            Barang Keluar
                        </a>
                    </li>

                    {{-- LAPORAN GUDANG --}}
                    <li class="menu-title mt-3">
                        <span>LAPORAN</span>
                    </li>

                    {{-- MENU LAPORAN: KHUSUS GUDANG --}}
                    <li>
                        <a
                            href="{{ route('laporan.index') }}"
                            @class([
                                'sidebar-menu-link',
                                'active' => $menuLaporanGudangAktif,
                            ])
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 17v-6m3 6V7m3 10v-3m-9 6h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Laporan
                        </a>
                    </li>

                    {{-- ARSIP LAPORAN GUDANG --}}
                    <li>
                        <a
                            href="{{ route('laporan.arsip.index') }}"
                            @class([
                                'sidebar-menu-link',
                                'active' => $menuArsipAktif,
                            ])
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4 4h16v4H4zM5 8v12h14V8M9 12h6m-6 4h6"/>
                            </svg>
                            Arsip Laporan
                        </a>
                    </li>

                @endif

                {{-- =====================================================
                     MENU PEMILIK
                ====================================================== --}}

                @if($isPemilik)

                    {{-- ADMINISTRASI --}}
                    <li class="menu-title mt-3">
                        <span>ADMINISTRASI</span>
                    </li>

                    {{-- ARSIP LAPORAN PEMILIK --}}
                    <li>
                        <a
                            href="{{ route('laporan.arsip.index') }}"
                            @class([
                                'sidebar-menu-link',
                                'active' => $menuArsipAktif,
                            ])
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4 4h16v4H4zM5 8v12h14V8M9 12h6m-6 4h6"/>
                            </svg>
                            Arsip Laporan
                        </a>
                    </li>

                    {{-- PENGGUNA --}}
                    <li>
                        <a
                            href="{{ route('pengguna.index') }}"
                            @class([
                                'sidebar-menu-link',
                                'active' => request()->routeIs('pengguna.*'),
                            ])
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a3 3 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                            </svg>
                            Pengguna
                        </a>
                    </li>

                    {{-- LOG AKTIVITAS --}}
                    <li>
                        <a
                            href="{{ route('log-aktivitas.index') }}"
                            @class([
                                'sidebar-menu-link',
                                'active' => request()->routeIs('log-aktivitas.*'),
                            ])
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Log Aktivitas
                        </a>
                    </li>

                @endif

            </ul>

            {{-- PROFIL SIDEBAR --}}
            <div class="flex-none border-t border-base-300 bg-base-200 p-3">

                <div class="mb-3 flex items-center gap-3 rounded-xl bg-base-100 p-3">

                    <div class="avatar placeholder">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-primary-content">
                            <span class="font-bold">
                                {{ $inisial }}
                            </span>
                        </div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold">
                            {{ $namaPengguna }}
                        </p>

                        <p class="text-xs text-base-content/60">
                            {{ $rolePengguna }}
                        </p>
                    </div>

                </div>

                {{-- TOMBOL LOGOUT --}}
                <button
                    type="button"
                    onclick="document.getElementById('logout-modal').showModal()"
                    class="btn btn-outline btn-error btn-sm w-full"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>

                    Keluar
                </button>

            </div>

        </aside>
    </div>

</div>

{{-- MODAL KONFIRMASI LOGOUT --}}
<dialog id="logout-modal" class="modal modal-middle">

    <div class="modal-box max-w-sm rounded-2xl p-6">

        <div class="mb-4 flex justify-center">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-error/10 text-error">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-8 w-8"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>

            </div>
        </div>

        <div class="text-center">

            <h3 class="text-lg font-bold text-base-content">
                Konfirmasi Keluar
            </h3>

            <p class="mt-2 text-sm leading-relaxed text-base-content/60">
                Apakah Anda yakin ingin keluar dari sistem Sinar Darma Motor?
            </p>

        </div>

        <div class="mt-6 flex gap-3">

            <form method="dialog" class="flex-1">
                <button
                    type="submit"
                    class="btn btn-outline w-full rounded-xl"
                >
                    Batal
                </button>
            </form>

            <form
                action="{{ route('logout') }}"
                method="POST"
                class="flex-1"
            >
                @csrf

                <button
                    type="submit"
                    class="btn btn-error w-full rounded-xl text-white"
                >
                    Ya, Keluar
                </button>
            </form>

        </div>

    </div>

    <form method="dialog" class="modal-backdrop">
        <button type="submit" aria-label="Tutup modal">
            Tutup
        </button>
    </form>

</dialog>

{{-- GESTURE SWIPE UNTUK MENUTUP SIDEBAR --}}
<script>
    (function () {
        const drawer = document.getElementById('sidebar-drawer');
        const sidebar = document.querySelector('.drawer-side > aside');

        if (!drawer || !sidebar) return;

        let startX = 0;
        let startY = 0;

        sidebar.addEventListener('touchstart', function (event) {
            startX = event.touches[0].clientX;
            startY = event.touches[0].clientY;
        }, { passive: true });

        sidebar.addEventListener('touchend', function (event) {
            if (!drawer.checked) return;

            const endX = event.changedTouches[0].clientX;
            const endY = event.changedTouches[0].clientY;

            const diffX = endX - startX;
            const diffY = endY - startY;

            if (
                diffX < -80 &&
                Math.abs(diffX) > Math.abs(diffY)
            ) {
                drawer.checked = false;

                try {
                    sessionStorage.setItem('sidebar-open', 'false');
                } catch (error) {
                    console.error('Gagal menyimpan status sidebar:', error);
                }
            }
        }, { passive: true });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024 && drawer.checked) {
                drawer.checked = false;

                try {
                    sessionStorage.setItem('sidebar-open', 'false');
                } catch (error) {
                    console.error(error);
                }
            }
        });
    })();
</script>

</body>
</html>