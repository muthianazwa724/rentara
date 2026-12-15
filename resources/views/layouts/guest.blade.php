<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk & Daftar — Rentara | Sewa Apa Saja, Tanpa Ribet ✨</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo-rentara.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 bg-slate-950 selection:bg-indigo-500 selection:text-white">
        <div class="relative min-h-screen flex flex-col justify-center items-center px-4 py-10 overflow-hidden">

            <!-- Dekorasi Cahaya Latar Belakang -->
            <div class="absolute -top-32 -left-24 w-96 h-96 bg-indigo-600/35 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-1/3 -right-24 w-96 h-96 bg-fuchsia-600/25 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-violet-600/25 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Brand Logo Rentara (Sama Persis dengan Halaman Utama) -->
            <div class="relative z-10 mb-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-2xl overflow-hidden flex items-center justify-center shadow-lg shadow-indigo-500/40 group-hover:scale-105 group-hover:rotate-3 transition-transform">
                        <img src="{{ asset('images/logo-rentara.png') }}" alt="Logo Rentara"
                             class="w-full h-full object-cover scale-150">
                    </div>
                    <span class="text-3xl font-extrabold tracking-tight text-white">
                        Rentara<span class="text-fuchsia-400">.</span>
                    </span>
                </a>
                <p class="text-xs text-slate-400 mt-2 font-medium">
                    Platform Sewa Barang Terpercaya & Amanah ✨
                </p>
            </div>

            <!-- Kartu Form Utama -->
            <div class="relative z-10 w-full sm:max-w-md bg-white/95 backdrop-blur-xl px-7 py-8 sm:px-9 sm:py-9 shadow-2xl shadow-black/40 border border-white/20 rounded-3xl">
                {{ $slot }}
            </div>

            <!-- Link Kembali ke Beranda -->
            <div class="relative z-10 mt-6 text-center">
                <a href="{{ route('home') }}" class="text-xs font-bold text-slate-400 hover:text-white transition">
                    ← Kembali ke Katalog Rentara
                </a>
            </div>
        </div>
    </body>
</html>