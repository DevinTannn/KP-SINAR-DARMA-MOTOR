<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f172a">

    <title>Masuk - Sinar Darma Motor</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            min-height: 100%;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        .login-background {
            background:
                radial-gradient(circle at 15% 20%, rgba(59, 130, 246, .18), transparent 30%),
                radial-gradient(circle at 85% 85%, rgba(14, 165, 233, .12), transparent 30%),
                #f1f5f9;
        }

        .brand-background {
            background:
                radial-gradient(circle at 85% 15%, rgba(59, 130, 246, .3), transparent 32%),
                radial-gradient(circle at 10% 90%, rgba(14, 165, 233, .18), transparent 35%),
                linear-gradient(145deg, #0f172a 0%, #172554 55%, #1d4ed8 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .12);
            backdrop-filter: blur(12px);
        }

        .input-login {
            transition: all .2s ease;
        }

        .input-login:focus {
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .10);
            outline: none;
        }

        .input-login.is-invalid {
            border-color: #dc2626;
            background: #fffafa;
        }

        .input-login.is-invalid:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, .10);
        }

        .login-button {
            transition: all .2s ease;
        }

        .login-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(29, 78, 216, .25);
        }

        .login-button:active {
            transform: scale(.99);
        }

        /* Notifikasi Validasi Login */
        .login-validation-alert {
            display: none;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 16px;
            border: 1px solid #fecaca;
            border-radius: 12px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 13px;
            line-height: 1.5;
        }

        .login-validation-alert.show {
            display: flex;
            animation: alertFadeIn .2s ease;
        }

        .login-validation-alert svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        @keyframes alertFadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tampilan Desktop */
        @media (min-width: 1024px) {
            html, body {
                width: 100%;
                height: 100%;
                overflow: hidden;
            }

            .desktop-page {
                height: 100vh;
                height: 100dvh;
                min-height: 0;
                padding: 16px 28px 8px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 10px;
                overflow: hidden;
            }

            .desktop-card {
                width: 100%;
                max-width: 1100px;
                height: min(690px, calc(100dvh - 76px));
                min-height: 0;
                display: grid;
                grid-template-columns: 1fr 1fr;
                overflow: hidden;
            }

            .desktop-brand,
            .desktop-login {
                min-width: 0;
                min-height: 0;
                height: 100%;
                box-sizing: border-box;
            }

            .desktop-brand {
                position: relative;
                padding: clamp(22px, 3.5vh, 42px);
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                overflow: hidden;
            }

            .desktop-brand-content {
                position: relative;
                z-index: 10;
                margin: 0;
            }

            .desktop-brand-title {
                font-size: clamp(30px, 3.2vw, 44px);
                line-height: 1.12;
            }

            .desktop-brand-description {
                font-size: clamp(12px, 1vw, 14px);
                line-height: 1.7;
            }

            .desktop-features {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
                margin-top: clamp(14px, 2.5vh, 24px);
            }

            .desktop-feature {
                min-width: 0;
                padding: clamp(9px, 1.4vh, 13px);
            }

            .desktop-feature p {
                overflow-wrap: break-word;
            }

            .desktop-feature-icon {
                width: 30px;
                height: 30px;
                margin-bottom: 7px;
            }

            .desktop-login {
                padding: clamp(24px, 4vh, 48px);
                display: flex;
                flex-direction: column;
                justify-content: center;
                overflow-y: auto;
            }

            .desktop-heading {
                margin-bottom: clamp(16px, 2.5vh, 25px);
            }

            .desktop-heading h2 {
                font-size: clamp(28px, 3vw, 38px);
            }

            .desktop-form {
                gap: clamp(13px, 2vh, 20px);
            }

            .desktop-security {
                margin-top: clamp(14px, 2vh, 20px);
            }

            .desktop-footer {
                flex-shrink: 0;
                margin: 0;
            }
        }

        /* Laptop dengan tinggi layar pendek */
        @media (min-width: 1024px) and (max-height: 760px) {
            .desktop-page {
                padding: 8px 20px 5px;
                gap: 6px;
            }

            .desktop-card {
                height: calc(100dvh - 54px);
            }

            .desktop-brand {
                padding: 18px 26px;
            }

            .desktop-login {
                padding: 18px 30px;
            }

            .desktop-brand-title {
                font-size: 30px;
            }

            .desktop-brand-content .brand-pill {
                margin-bottom: 12px;
            }

            .desktop-features {
                margin-top: 12px;
                gap: 8px;
            }

            .desktop-feature {
                padding: 8px;
            }

            .desktop-heading {
                margin-bottom: 12px;
            }

            .desktop-heading h2 {
                font-size: 29px;
            }

            .desktop-form {
                gap: 11px;
            }

            .desktop-security {
                margin-top: 10px;
            }
        }

        /* Tampilan Mobile dan Tablet */
        @media (max-width: 1023px) {
            html, body {
                width: 100%;
                height: 100%;
                overflow: hidden;
            }

            .desktop-page {
                width: 100%;
                height: 100vh;
                height: 100dvh;
                min-height: 0;
                padding: 12px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 8px;
                overflow: hidden;
            }

            .desktop-card {
                width: 100%;
                max-width: 480px;
                max-height: calc(100dvh - 65px);
                display: block;
                border-radius: 22px;
                overflow: hidden;
            }

            .desktop-login {
                width: 100%;
                height: auto;
                padding: 22px 20px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                overflow: hidden;
            }

            .mobile-logo {
                margin-bottom: 18px !important;
                gap: 10px;
            }

            .mobile-logo-icon {
                width: 40px !important;
                height: 40px !important;
            }

            .mobile-logo-icon img {
                width: 100%;
                height: 100%;
                object-fit: contain;
            }

            .mobile-logo h1 {
                font-size: 14px;
            }

            .mobile-logo p {
                font-size: 10px;
            }

            .desktop-heading {
                margin-bottom: 17px;
            }

            .desktop-heading > div {
                margin-bottom: 10px;
                padding: 5px 10px;
                font-size: 10px;
            }

            .desktop-heading h2 {
                font-size: 27px;
                line-height: 1.15;
            }

            .desktop-heading p {
                font-size: 12px;
                line-height: 1.5;
                margin-top: 7px;
            }

            .desktop-alert {
                padding: 9px 11px;
                margin-bottom: 12px;
            }

            .desktop-alert p {
                font-size: 11px;
            }

            .login-validation-alert {
                padding: 9px 11px;
                margin-bottom: 12px;
                font-size: 11px;
            }

            .login-validation-alert svg {
                width: 17px;
                height: 17px;
            }

            .desktop-form {
                gap: 12px;
            }

            .desktop-form label {
                font-size: 12px;
                margin-bottom: 6px;
            }

            .input-login {
                height: 43px;
                font-size: 14px;
                border-radius: 10px;
            }

            .desktop-form .login-button {
                height: 44px;
                margin-top: 2px;
                font-size: 12px;
                border-radius: 10px;
            }

            .desktop-security {
                margin-top: 13px;
                padding: 9px 10px;
                gap: 8px;
                border-radius: 10px;
            }

            .desktop-security svg {
                width: 17px;
                height: 17px;
            }

            .desktop-security p:first-child {
                font-size: 11px;
            }

            .desktop-security p:last-child {
                font-size: 10px;
                line-height: 1.4;
                margin-top: 3px;
            }

            .desktop-footer {
                flex-shrink: 0;
                margin: 0;
                padding: 0 5px;
            }

            .desktop-footer p:first-child {
                font-size: 10px;
            }

            .desktop-footer p:last-child {
                font-size: 9px;
                margin-top: 2px;
            }
        }

        /* HP dengan layar pendek */
        @media (max-width: 1023px) and (max-height: 700px) {
            .desktop-page {
                padding: 6px 12px;
                gap: 5px;
            }

            .desktop-card {
                max-height: calc(100dvh - 48px);
            }

            .desktop-login {
                padding: 13px 18px;
            }

            .mobile-logo {
                margin-bottom: 10px !important;
            }

            .mobile-logo-icon {
                width: 34px !important;
                height: 34px !important;
            }

            .desktop-heading {
                margin-bottom: 10px;
            }

            .desktop-heading h2 {
                font-size: 23px;
            }

            .desktop-heading p {
                margin-top: 5px;
                font-size: 11px;
            }

            .desktop-heading > div {
                margin-bottom: 7px;
            }

            .desktop-form {
                gap: 9px;
            }

            .desktop-form label {
                margin-bottom: 4px;
            }

            .input-login {
                height: 39px;
            }

            .desktop-form .login-button {
                height: 40px;
            }

            .desktop-security {
                margin-top: 9px;
                padding: 7px 9px;
            }

            .desktop-alert {
                margin-bottom: 8px;
                padding: 7px 9px;
            }

            .login-validation-alert {
                margin-bottom: 8px;
                padding: 7px 9px;
            }

            .desktop-footer p:last-child {
                display: none;
            }
        }

        /* HP sangat kecil */
        @media (max-width: 380px) {
            .desktop-page {
                padding: 7px;
            }

            .desktop-card {
                border-radius: 18px;
            }

            .desktop-login {
                padding: 16px 14px;
            }

            .mobile-logo {
                margin-bottom: 12px !important;
            }

            .desktop-heading h2 {
                font-size: 24px;
            }

            .desktop-heading p {
                font-size: 11px;
            }

            .desktop-security p:last-child {
                font-size: 9px;
            }
        }

        /* Pengaman untuk layar yang sangat pendek */
        @media (max-width: 1023px) and (max-height: 580px) {
            .desktop-login {
                padding-top: 9px;
                padding-bottom: 9px;
            }

            .mobile-logo {
                margin-bottom: 7px !important;
            }

            .mobile-logo-icon {
                width: 30px !important;
                height: 30px !important;
            }

            .desktop-heading {
                margin-bottom: 7px;
            }

            .desktop-heading h2 {
                font-size: 21px;
            }

            .desktop-heading p {
                font-size: 10px;
                margin-top: 3px;
            }

            .desktop-form {
                gap: 7px;
            }

            .input-login {
                height: 35px;
            }

            .desktop-form .login-button {
                height: 36px;
            }

            .desktop-security {
                margin-top: 7px;
                padding: 6px 8px;
            }

            .desktop-security p:last-child {
                display: none;
            }

            .desktop-footer p:last-child {
                display: none;
            }
        }
    </style>
</head>

<body class="login-background text-slate-800">

<main class="desktop-page flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8">

    <div class="desktop-card w-full max-w-6xl bg-white rounded-3xl overflow-hidden shadow-2xl shadow-slate-300/50 border border-white grid grid-cols-1 lg:grid-cols-2">

        <!-- PANEL IDENTITAS APLIKASI -->
        <section class="desktop-brand brand-background relative hidden lg:flex flex-col justify-between text-white">

            <!-- Dekorasi -->
            <div class="absolute -top-28 -right-24 w-80 h-80 rounded-full border border-white/10 pointer-events-none"></div>
            <div class="absolute -top-16 -right-12 w-60 h-60 rounded-full border border-white/10 pointer-events-none"></div>
            <div class="absolute -bottom-40 -left-32 w-96 h-96 rounded-full border-[50px] border-white/[0.04] pointer-events-none"></div>

            <div class="absolute right-6 top-1/3 opacity-[0.06] pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="250" height="250"
                    viewBox="0 0 24 24" fill="none" stroke="white" stroke-width=".5">
                    <path d="M5 17h14l-1.5-6h-11L5 17zM7 11l2-4h6l2 4M7 17a2 2 0 104 0m2 0a2 2 0 104 0" />
                </svg>
            </div>

            <!-- Logo Desktop -->
            <div class="relative z-10 flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center shrink-0 overflow-hidden">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="Logo Sinar Darma Motor"
                        class="w-full h-full object-contain"
                    >
                </div>

                <div>
                    <h1 class="font-bold tracking-wider text-lg">
                        SINAR DARMA MOTOR
                    </h1>
                    <p class="text-xs text-blue-200 tracking-widest">
                        KM 5 PALEMBANG
                    </p>
                </div>
            </div>

            <!-- Konten Identitas -->
            <div class="desktop-brand-content">

                <div class="brand-pill inline-flex items-center gap-2 px-3 py-2 rounded-full glass-card text-xs text-blue-100 mb-5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    SISTEM MANAJEMEN PERSEDIAAN
                </div>

                <h2 class="desktop-brand-title font-extrabold tracking-tight">
                    Kelola
                    <span class="text-blue-300">Persediaan Anda.</span>
                    <br>
                    Kembangkan
                    <span class="text-blue-300">Usaha Anda.</span>
                </h2>

                <p class="desktop-brand-description text-blue-100/80 mt-4 max-w-md">
                    Kelola persediaan suku cadang dan berbagai kebutuhan kendaraan dengan lebih terstruktur. Catat setiap transaksi dan pantau stok barang dalam satu sistem.
                </p>

                <!-- Fitur Sistem -->
                <div class="desktop-features">

                    <!-- Barang Masuk -->
                    <div class="desktop-feature glass-card rounded-xl">
                        <div class="desktop-feature-icon rounded-lg bg-blue-400/20 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <p class="font-semibold text-sm">Barang Masuk</p>
                        <p class="text-xs text-blue-200 mt-1">Pencatatan penerimaan barang.</p>
                    </div>

                    <!-- Barang Keluar -->
                    <div class="desktop-feature glass-card rounded-xl">
                        <div class="desktop-feature-icon rounded-lg bg-blue-400/20 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20V4m-8 8h16" />
                            </svg>
                        </div>
                        <p class="font-semibold text-sm">Barang Keluar</p>
                        <p class="text-xs text-blue-200 mt-1">Pencatatan pengeluaran barang.</p>
                    </div>

                    <!-- Monitoring Stok -->
                    <div class="desktop-feature glass-card rounded-xl">
                        <div class="desktop-feature-icon rounded-lg bg-blue-400/20 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-5" />
                            </svg>
                        </div>
                        <p class="font-semibold text-sm">Pemantauan Stok</p>
                        <p class="text-xs text-blue-200 mt-1">Pantau persediaan barang.</p>
                    </div>

                    <!-- Laporan -->
                    <div class="desktop-feature glass-card rounded-xl">
                        <div class="desktop-feature-icon rounded-lg bg-blue-400/20 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5-3v7a2 2 0 01-.59 1.41l-6 6a2 2 0 01-2.82 0l-6-6A2 2 0 014 14V7a2 2 0 012-2h7a2 2 0 011.41.59l6 6A2 2 0 0121 13z" />
                            </svg>
                        </div>
                        <p class="font-semibold text-sm">Laporan</p>
                        <p class="text-xs text-blue-200 mt-1">Informasi transaksi persediaan.</p>
                    </div>

                </div>
            </div>

            <!-- Keterangan bawah -->
            <div class="relative z-10 border-t border-white/15 pt-4">
                <p class="text-xs text-blue-200/70">
                    Sistem Pencatatan Barang Masuk & Keluar
                </p>
            </div>

        </section>

        <!-- PANEL MASUK -->
        <section class="desktop-login flex flex-col justify-center p-6 sm:p-10 lg:p-10 xl:p-14">

            <!-- Logo Mobile -->
            <div class="mobile-logo flex lg:hidden items-center gap-3 mb-9">
                <div class="mobile-logo-icon w-11 h-11 rounded-xl bg-blue-700 text-white flex items-center justify-center shadow-lg shadow-blue-200 overflow-hidden">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="Logo Sinar Darma Motor"
                        class="w-full h-full object-contain"
                    >
                </div>

                <div>
                    <h1 class="font-bold text-base tracking-wide">
                        SINAR DARMA MOTOR
                    </h1>
                    <p class="text-xs text-slate-500 tracking-wider">
                        KM 5 PALEMBANG
                    </p>
                </div>
            </div>

            <!-- Judul -->
            <div class="desktop-heading mb-7">
                <div class="inline-flex items-center gap-2 text-blue-700 bg-blue-50 rounded-full px-3 py-1.5 text-xs font-semibold mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                    AKSES PENGGUNA
                </div>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Selamat Datang 👋
                </h2>

                <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                    Silakan masuk ke akun Anda untuk mulai mengelola persediaan barang.
                </p>
            </div>

            <!-- Pesan Kesalahan Laravel -->
            @if ($errors->any())
                <div role="alert" class="desktop-alert flex gap-3 p-3 mb-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z" />
                    </svg>
                    <div class="text-sm">
                        <p class="font-bold">Gagal Masuk</p>
                        <p class="mt-1">{{ $errors->first() }}</p>
                    </div>
                </div>
            @endif

            <!-- Pesan Berhasil -->
            @if (session('status'))
                <div role="alert" class="desktop-alert flex gap-3 p-3 mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <p class="text-sm">{{ session('status') }}</p>
                </div>
            @endif

            <!-- Notifikasi Validasi Login -->
            <div id="loginValidationAlert"
                class="login-validation-alert"
                role="alert"
                aria-live="assertive">

                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z" />
                </svg>

                <div>
                    <p class="font-bold">Data Belum Lengkap</p>
                    <p id="loginValidationMessage">
                        Nama pengguna dan kata sandi wajib diisi.
                    </p>
                </div>
            </div>

            <!-- Form Masuk -->
            <form
                action="{{ route('login.submit') }}"
                method="POST"
                class="desktop-form flex flex-col space-y-5"
                id="loginForm"
                novalidate>

                @csrf

                <!-- Nama Pengguna -->
                <div>
                    <label for="username" class="block text-sm font-bold text-slate-700 mb-2">
                        Nama Pengguna
                    </label>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0" />
                            </svg>
                        </div>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan nama pengguna Anda"
                            autocomplete="username"
                            class="input-login w-full h-12 pl-12 pr-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 text-sm"
                            required
                            autofocus
                        />
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-2">
                        Kata Sandi
                    </label>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm2-11V7a4 4 0 118 0v4H8z" />
                            </svg>
                        </div>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi Anda"
                            autocomplete="current-password"
                            class="input-login w-full h-12 pl-12 pr-14 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 text-sm"
                            required
                        />

                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute inset-y-0 right-0 px-4 flex items-center text-slate-400 hover:text-blue-700"
                            aria-label="Tampilkan kata sandi">

                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Tombol Masuk -->
                <button
                    type="submit"
                    class="login-button w-full h-12 mt-2 rounded-xl bg-gradient-to-r from-blue-700 to-blue-600 hover:from-blue-800 hover:to-blue-700 text-white font-bold text-sm shadow-lg shadow-blue-200 flex items-center justify-center gap-2">

                    Masuk ke Sistem

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </button>
            </form>

            <!-- Informasi Keamanan -->
            <div class="desktop-security mt-6 flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600 shrink-0"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                </svg>

                <div>
                    <p class="text-xs font-bold text-slate-700">
                        Akses Sistem Terlindungi
                    </p>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Gunakan akun yang telah diberikan administrator.
                        Jangan bagikan informasi masuk kepada orang lain.
                    </p>
                </div>
            </div>

        </section>
    </div>

    <!-- Hak Cipta -->
    <footer class="desktop-footer w-full max-w-6xl text-center px-3">
        <p class="text-xs text-slate-500">
            © {{ date('Y') }} Sinar Darma Motor. Hak cipta dilindungi.
        </p>
        <p class="text-[11px] text-slate-400 mt-1">
            Sistem Pencatatan Barang Masuk & Keluar
        </p>
    </footer>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        const loginForm = document.getElementById('loginForm');
        const usernameInput = document.getElementById('username');

        const validationAlert = document.getElementById('loginValidationAlert');
        const validationMessage = document.getElementById('loginValidationMessage');

        // Tampilkan / sembunyikan password
        if (togglePassword && passwordInput && eyeIcon) {
            togglePassword.addEventListener('click', function () {

                const isHidden = passwordInput.type === 'password';

                passwordInput.type = isHidden ? 'text' : 'password';

                togglePassword.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
                );

                eyeIcon.innerHTML = isHidden
                    ? `
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A9.7 9.7 0 0112 5c6 0 9.5 7 9.5 7a16 16 0 01-3.1 3.9M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7c1.2 0 2.3-.3 3.3-.7" />
                    `
                    : `
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z" />
                        <circle cx="12" cy="12" r="3" />
                    `;
            });
        }

        // Validasi form login
        if (loginForm && usernameInput && passwordInput && validationAlert) {

            loginForm.addEventListener('submit', function (event) {

                const usernameEmpty = usernameInput.value.trim() === '';
                const passwordEmpty = passwordInput.value.trim() === '';

                // Periksa apakah ada kolom yang belum diisi
                if (usernameEmpty || passwordEmpty) {

                    event.preventDefault();

                    let message = '';

                    if (usernameEmpty && passwordEmpty) {
                        message = 'Nama pengguna dan kata sandi wajib diisi.';
                    } else if (usernameEmpty) {
                        message = 'Nama pengguna wajib diisi.';
                    } else {
                        message = 'Kata sandi wajib diisi.';
                    }

                    validationMessage.textContent = message;

                    validationAlert.classList.add('show');

                    // Tandai kolom yang kosong
                    usernameInput.classList.toggle('is-invalid', usernameEmpty);
                    passwordInput.classList.toggle('is-invalid', passwordEmpty);

                    // Arahkan fokus ke kolom pertama yang kosong
                    if (usernameEmpty) {
                        usernameInput.focus();
                    } else {
                        passwordInput.focus();
                    }

                    return;
                }

                // Jika kedua kolom sudah terisi
                validationAlert.classList.remove('show');

                usernameInput.classList.remove('is-invalid');
                passwordInput.classList.remove('is-invalid');
            });

            // Hilangkan notifikasi ketika pengguna mulai mengetik
            usernameInput.addEventListener('input', function () {
                usernameInput.classList.remove('is-invalid');

                if (usernameInput.value.trim() !== '' && passwordInput.value.trim() !== '') {
                    validationAlert.classList.remove('show');
                }
            });

            passwordInput.addEventListener('input', function () {
                passwordInput.classList.remove('is-invalid');

                if (usernameInput.value.trim() !== '' && passwordInput.value.trim() !== '') {
                    validationAlert.classList.remove('show');
                }
            });
        }
    });
</script>

</body>
</html>