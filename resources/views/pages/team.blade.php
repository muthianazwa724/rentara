<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tim Pengembang — Rentara</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rentara.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.07) 0px, transparent 50%);
            background-attachment: fixed;
        }
    </style>
</head>
<body class="antialiased text-slate-800 selection:bg-indigo-600 selection:text-white flex flex-col min-h-screen justify-between">

    <div>
        <!-- Navbar Glassmorphism -->
        <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/70">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl overflow-hidden flex items-center justify-center group-hover:scale-105 group-hover:rotate-3 transition-transform">
                        <img src="{{ asset('images/logo-rentara.png') }}" alt="Logo Rentara" class="w-full h-full object-cover scale-150">
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight bg-gradient-to-r from-slate-900 via-indigo-900 to-violet-800 bg-clip-text text-transparent">
                        Rentara<span class="text-indigo-600">.</span>
                    </span>
                </a>

                <a href="{{ route('home') }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold bg-slate-100 text-slate-700 hover:bg-indigo-600 hover:text-white transition-all">
                    ← Kembali ke Beranda
                </a>
            </div>
        </nav>

        <!-- Hero Header -->
        <header class="relative overflow-hidden bg-slate-950 text-white pt-14 pb-24">
            <div class="absolute -top-24 -left-16 w-80 h-80 bg-indigo-600/35 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-80 h-80 bg-fuchsia-600/25 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 text-indigo-200 text-xs font-bold px-4 py-1.5 rounded-full mb-4">
                    🎓 Proyek Akhir Pengembangan Web • Universitas Negeri Padang
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">
                    Tim Pengembang <span class="bg-gradient-to-r from-indigo-400 via-fuchsia-400 to-emerald-300 bg-clip-text text-transparent">Rentara.</span>
                </h1>
                <p class="text-slate-300 text-xs sm:text-base max-w-2xl mx-auto mt-3 leading-relaxed">
                    Mahasiswa Program Studi Bisnis Digital, Fakultas Ekonomi dan Bisnis, Universitas Negeri Padang yang berkolaborasi membangun platform sewa barang antar pengguna terpercaya.
                </p>
            </div>
        </header>

        <!-- Grid Kartu Profil Tim -->
        <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 pb-20 relative z-10">
            @php
                $members = [
                    [
                        'name' => 'Bagas Putra Adyatma',
                        'nim' => '23367008',
                        'initials' => 'BP',
                        'role' => 'Pengelola Sistem Akun & Verifikasi',
                        'gradient' => 'from-indigo-600 to-violet-600',
                        'badge_bg' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                        'photo' => null, // Nanti isi misal: 'images/team/bagas.jpg'
                        'contribution' => 'Mengatur pembuatan database, fitur login dan register, pembagian hak akses pengguna dan admin, serta alur unggah dan pemeriksaan KTP.',
                    ],
                    [
                        'name' => 'Muhammad Daffa Jekwino',
                        'nim' => '23367032',
                        'initials' => 'MD',
                        'role' => 'Pengelola Katalog & Transaksi Sewa',
                        'gradient' => 'from-violet-600 to-fuchsia-600',
                        'badge_bg' => 'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-200',
                        'photo' => null, // Nanti isi misal: 'images/team/daffa.jpg'
                        'contribution' => 'Mengatur fitur tambah dan edit barang sewaan, perhitungan biaya sewa harian, estimasi ongkos kirim berdasarkan jarak peta, serta pencatatan status transaksi.',
                    ],
                    [
                        'name' => 'Muthia Nazwa Marlina',
                        'nim' => '23367036',
                        'initials' => 'MN',
                        'role' => 'Pengelola Layanan Bantuan & Informasi',
                        'gradient' => 'from-fuchsia-600 to-rose-500',
                        'badge_bg' => 'bg-rose-50 text-rose-700 border-rose-200',
                        'photo' => null, // Nanti isi misal: 'images/team/muthia.jpg'
                        'contribution' => 'Mengatur fitur pesan antar pengguna, layanan bantuan otomatis (FAQ dan CS), halaman informasi (Syarat & Ketentuan, Kebijakan Privasi), serta pengelolaan data kategori barang.',
                    ],
                    [
                        'name' => 'Zaharani Aulia Efendi',
                        'nim' => '23367078',
                        'initials' => 'ZA',
                        'role' => 'Desain Tampilan & Dokumentasi',
                        'gradient' => 'from-emerald-500 to-teal-600',
                        'badge_bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'photo' => null, // Nanti isi misal: 'images/team/zaharani.jpg'
                        'contribution' => 'Mengatur tampilan antarmuka halaman web agar rapi dan responsif, halaman profil tim, pengujian alur aplikasi, serta penyusunan laporan akhir.',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($members as $member)
                    <div class="group bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl shadow-slate-900/10 border border-slate-200/80 overflow-hidden flex flex-col justify-between hover:-translate-y-1.5 transition-all duration-300">
                        <div class="p-6 pt-7 text-center">
                            <!-- Kotak Foto / Avatar Besar (1:1 Persegi) -->
                            <div class="flex justify-center mb-5">
                                <div style="width: 150px; height: 150px;" class="rounded-3xl overflow-hidden shadow-lg border-2 border-slate-100 shrink-0">
                                    @if($member['photo'])
                                        <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}"
                                             class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-tr {{ $member['gradient'] }} flex items-center justify-center text-white font-black text-4xl tracking-wider group-hover:scale-105 transition-transform duration-500">
                                            {{ $member['initials'] }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- NIM, Nama & Peran -->
                            <span class="inline-block text-[11px] font-extrabold px-3 py-1 rounded-full border {{ $member['badge_bg'] }}">
                                NIM: {{ $member['nim'] }}
                            </span>

                            <h2 class="text-lg font-extrabold text-slate-900 mt-3 leading-snug">
                                {{ $member['name'] }}
                            </h2>

                            <p class="text-xs font-bold text-indigo-600 mt-1">
                                {{ $member['role'] }}
                            </p>

                            <!-- Kontribusi -->
                            <div class="mt-4 pt-4 border-t border-slate-100 text-left">
                                <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 mb-1">
                                    Kontribusi Utama:
                                </p>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    {{ $member['contribution'] }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 py-3 bg-slate-50/80 border-t border-slate-100 text-center">
                            <span class="text-[11px] font-semibold text-slate-500">
                                Bisnis Digital • FEB UNP
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </main>
    </div>

    <x-footer />

</body>
</html>