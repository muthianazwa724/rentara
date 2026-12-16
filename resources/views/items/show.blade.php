<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $item->name }} — Rentara ✨</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rentara.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Leaflet Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.09) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.08) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(16, 185, 129, 0.07) 0px, transparent 50%);
            background-attachment: fixed;
        }
    </style>
</head>
<body class="antialiased text-slate-800 selection:bg-indigo-600 selection:text-white flex flex-col min-h-screen justify-between">

    <div>
        <!-- Floating Glassmorphism Navbar -->
        <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/70 transition-all">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl overflow-hidden flex items-center justify-center group-hover:scale-105 group-hover:rotate-3 transition-transform">
                        <img src="{{ asset('images/logo-rentara.png') }}" alt="Logo Rentara"
                             class="w-full h-full object-contain">
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight bg-gradient-to-r from-slate-900 via-indigo-900 to-violet-800 bg-clip-text text-transparent">
                        Rentara<span class="text-indigo-600">.</span>
                    </span>
                </a>

                <div class="flex items-center gap-2.5 sm:gap-3">
                    @auth
                        <a href="{{ route('chat.index', ['tab' => 'cs']) }}" class="px-3.5 py-2 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70 hover:bg-indigo-600 hover:text-white transition-all">
                            🎧 Bantuan CS
                        </a>
                    @endauth
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold bg-slate-900 text-white hover:bg-indigo-600 shadow-sm transition-all">
                        ← Katalog
                    </a>
                </div>
            </div>
        </nav>

        <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
            <!-- Breadcrumb Pill -->
            <div class="mb-6 flex items-center gap-2 text-xs font-semibold text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-indigo-600">{{ $item->category->name }}</span>
                <span>/</span>
                <span class="text-slate-800 truncate">{{ $item->name }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- KOLOM KIRI (5/12): Foto, Info Pemilik, Tarif & Kalender Ketersediaan -->
                <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">
                    <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 overflow-hidden group">
                        <!-- Foto Barang dengan Badge Melayang -->
                        <div class="h-72 bg-gradient-to-br from-slate-100 to-indigo-50 flex items-center justify-center relative overflow-hidden">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="text-center">
                                    <span class="text-4xl block mb-1">📦</span>
                                    <span class="text-slate-400 text-xs font-medium">Foto {{ $item->name }}</span>
                                </div>
                            @endif

                            <div class="absolute top-4 left-4 right-4 flex items-center justify-between">
                                <span class="bg-white/95 backdrop-blur-md text-indigo-700 text-[11px] font-extrabold px-3 py-1.5 rounded-full shadow-sm uppercase tracking-wider">
                                    {{ $item->category->name }}
                                </span>
                                <span class="bg-emerald-500/95 backdrop-blur-md text-white text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                                    Stok Total: {{ $item->stock }} Unit
                                </span>
                            </div>
                        </div>

                        <div class="p-6 sm:p-7">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug">
                                {{ $item->name }}
                            </h1>

                            <!-- Card Pemilik & Tombol Chat -->
                            <div class="mt-4 p-3.5 bg-gradient-to-r from-slate-50 to-indigo-50/60 rounded-2xl border border-slate-200/70 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-600 to-fuchsia-500 text-white font-extrabold text-sm flex items-center justify-center shadow-sm uppercase">
                                        {{ substr($item->owner->name ?? 'R', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Pemilik Barang</p>
                                        <p class="text-sm font-extrabold text-slate-900 flex items-center gap-1">
                                            {{ $item->owner->name ?? 'Rentara Official' }}
                                            <span class="text-emerald-500 text-xs" title="Terverifikasi KTP">✔</span>
                                        </p>
                                    </div>
                                </div>
                                @auth
                                    @if($item->owner && $item->owner->id !== auth()->id())
                                        <a href="{{ route('chat.index', ['tab' => 'user', 'user_id' => $item->owner->id, 'item_id' => $item->id]) }}"
                                           class="bg-white border border-indigo-200 text-indigo-700 text-xs font-extrabold px-3.5 py-2.5 rounded-xl shadow-sm hover:bg-indigo-600 hover:text-white hover:-translate-y-0.5 transition-all">
                                            💬 Chat Pemilik
                                        </a>
                                    @endif
                                @endauth
                            </div>

                            <p class="text-slate-600 text-sm mt-4 leading-relaxed">
                                {{ $item->description }}
                            </p>

                            <!-- Box Tarif Sewa -->
                            <div class="mt-6 pt-5 border-t border-slate-100">
                                @auth
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="bg-indigo-50/70 border border-indigo-100 p-3.5 rounded-2xl">
                                            <span class="text-[11px] font-bold text-indigo-500 uppercase">Tarif Sewa</span>
                                            <p class="font-extrabold text-lg text-indigo-950 mt-0.5">
                                                Rp {{ number_format($item->price_per_day, 0, ',', '.') }}
                                                <span class="text-xs font-medium text-slate-500">/hari</span>
                                            </p>
                                        </div>
                                        <div class="bg-slate-50 border border-slate-200/70 p-3.5 rounded-2xl">
                                            <span class="text-[11px] font-bold text-slate-500 uppercase">Biaya Layanan</span>
                                            <p class="font-extrabold text-lg text-slate-800 mt-0.5">
                                                7%
                                                <span class="text-xs font-medium text-slate-500">dari harga sewa</span>
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="w-full bg-amber-50 border border-amber-200 p-4 rounded-2xl text-amber-900 text-xs flex items-center justify-between gap-3">
                                        <span>🔒 <strong>Harga sewa terkunci.</strong> Daftar/masuk untuk melihat tarif.</span>
                                        <a href="{{ route('register') }}" class="shrink-0 bg-slate-900 text-white font-bold px-3.5 py-2 rounded-xl hover:bg-indigo-600 transition">Daftar Gratis</a>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>

                    <!-- Kalender Ketersediaan -->
                    <div class="bg-white/90 backdrop-blur-xl p-6 rounded-3xl shadow-lg shadow-slate-900/5 border border-slate-200/80">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-extrabold text-slate-900 flex items-center gap-2">
                                <span>📅</span> Kalender Ketersediaan
                            </h3>
                            <span class="text-[11px] font-bold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full">
                                Total: {{ $item->stock }} Unit
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mb-4">Cek jadwal unit yang sedang disewa agar tidak bentrok:</p>

                        @if($bookedLoans->isEmpty())
                            <div class="text-xs font-semibold text-emerald-800 bg-emerald-50/90 border border-emerald-200/80 p-3.5 rounded-2xl flex items-center gap-2.5">
                                <span class="text-base">🎉</span>
                                <span>Semua <strong>{{ $item->stock }} unit</strong> masih full tersedia untuk tanggal ke depan!</span>
                            </div>
                        @else
                            <ul class="space-y-2.5 text-sm">
                                @foreach($bookedLoans as $b)
                                    @php
                                        $sisaUnit = max(0, $item->stock - $b->quantity);
                                    @endphp
                                    <li class="bg-rose-50/70 text-slate-800 p-3.5 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border border-rose-200/70">
                                        <div>
                                            <span class="font-bold text-slate-900 text-xs">
                                                🗓️ {{ \Carbon\Carbon::parse($b->start_date)->format('d M Y') }} – {{ \Carbon\Carbon::parse($b->end_date)->format('d M Y') }}
                                            </span>
                                            <span class="block text-xs mt-1 text-slate-600">
                                                Dipinjam: <strong>{{ $b->quantity }} unit</strong> •
                                                <span class="font-extrabold {{ $sisaUnit > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                                    {{ $sisaUnit > 0 ? "Tersedia sisa {$sisaUnit} unit" : "Stok penuh pada tanggal ini" }}
                                                </span>
                                            </span>
                                        </div>
                                        <span class="text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 self-start sm:self-center">
                                            {{ str_replace('_', ' ', $b->status) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <!-- KOLOM KANAN (7/12): Formulir Penyewaan / Panel Pemilik -->
                <div class="lg:col-span-7 bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80">
                    @if(auth()->check() && $item->user_id === auth()->id())
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                            <div>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                    Kelola Barang Milikmu 🏷️
                                </h2>
                                <p class="text-xs text-slate-500 mt-0.5">Kamu terdaftar sebagai pemilik barang sewaan ini</p>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full">
                                ✔ Pemilik Sah
                            </span>
                        </div>

                        <div class="bg-gradient-to-br from-indigo-50 via-violet-50 to-fuchsia-50 border border-indigo-200/80 p-6 sm:p-8 rounded-2xl text-center space-y-3">
                            <div class="text-4xl">📦</div>
                            <h3 class="font-extrabold text-slate-900 text-lg">Ini Barang Sewaan Milikmu</h3>
                            <p class="text-xs text-slate-600 max-w-md mx-auto leading-relaxed">
                                Kamu tidak dapat menyewa barang milikmu sendiri. Kamu bisa mengubah tarif sewa, stok, foto, atau lokasi barang ini melalui halaman edit.
                            </p>
                            <div class="pt-2 flex flex-wrap justify-center gap-3">
                                <a href="{{ route('user.items.edit', $item) }}" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition">
                                    ✏️ Edit Detail Barang
                                </a>
                                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-white border border-slate-200 text-slate-800 hover:bg-slate-50 transition">
                                    ← Kembali ke Dashboard
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                            <div>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                    Formulir Penyewaan ✨
                                </h2>
                                <p class="text-xs text-slate-500 mt-0.5">Atur jadwal, jumlah unit, dan metode pengiriman sesuai kebutuhanmu</p>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-full">
                                ⚡ Instan & Aman
                            </span>
                        </div>

                        @if ($errors->any())
                            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3.5 rounded-2xl mb-5 text-xs font-medium">
                                <p class="font-extrabold mb-1">⚠️ Ups, ada yang perlu dicek dulu:</p>
                                <ul class="list-disc pl-5 space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @guest
                            <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200/80 p-6 rounded-2xl text-center space-y-3">
                                <div class="text-3xl">🔐</div>
                                <h3 class="font-extrabold text-slate-900 text-base">Login Dulu Yuk!</h3>
                                <p class="text-xs text-slate-600 max-w-md mx-auto">Kamu harus masuk atau daftar akun Rentara terlebih dahulu sebelum mengajukan penyewaan barang ini.</p>
                                <div class="pt-1 flex justify-center gap-2.5">
                                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-white border border-slate-200 text-slate-800 hover:bg-slate-50 transition">Masuk</a>
                                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition">Daftar Sekarang 🚀</a>
                                </div>
                            </div>
                        @else
                            @if(auth()->user()->ktp_status !== 'terverifikasi')
                                <div class="bg-amber-50 border border-amber-300/80 p-4 rounded-2xl text-xs text-amber-950 mb-5 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-extrabold">🪪 Verifikasi KTP Diperlukan</p>
                                        <p class="mt-0.5">Status KTP kamu: <strong>{{ ucfirst(auth()->user()->ktp_status) }}</strong>. Selesaikan verifikasi agar bisa menyewa.</p>
                                    </div>
                                    <a href="{{ route('verification.index') }}" class="shrink-0 bg-amber-600 text-white font-bold px-3.5 py-2 rounded-xl hover:bg-amber-700 transition">
                                        Verifikasi →
                                    </a>
                                </div>
                            @endif

                            <form action="{{ route('loans.store', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                                @csrf

                                <!-- Tanggal & Jumlah Unit -->
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                    <div class="bg-slate-50/80 p-3 rounded-2xl border border-slate-200/80 focus-within:border-indigo-500 focus-within:bg-white transition">
                                        <label class="block text-[11px] font-bold text-slate-500 uppercase">Tanggal Mulai</label>
                                        <input type="date" id="start_date" name="start_date" min="{{ date('Y-m-d') }}" value="{{ old('start_date', date('Y-m-d')) }}" required
                                               class="mt-1 block w-full bg-transparent border-0 p-0 text-sm font-bold text-slate-900 focus:ring-0">
                                    </div>
                                    <div class="bg-slate-50/80 p-3 rounded-2xl border border-slate-200/80 focus-within:border-indigo-500 focus-within:bg-white transition">
                                        <label class="block text-[11px] font-bold text-slate-500 uppercase">Selesai (Maks. 7h)</label>
                                        <input type="date" id="end_date" name="end_date" min="{{ date('Y-m-d') }}" value="{{ old('end_date', date('Y-m-d')) }}" required
                                               class="mt-1 block w-full bg-transparent border-0 p-0 text-sm font-bold text-slate-900 focus:ring-0">
                                    </div>
                                    <div class="bg-indigo-50/70 p-3 rounded-2xl border border-indigo-200/80 focus-within:border-indigo-500 focus-within:bg-white transition">
                                        <label class="block text-[11px] font-bold text-indigo-600 uppercase">Jumlah (Maks. {{ $item->stock }})</label>
                                        <input type="number" id="quantity" name="quantity" min="1" max="{{ $item->stock }}" value="{{ old('quantity', 1) }}" required
                                               class="mt-1 block w-full bg-transparent border-0 p-0 text-base font-extrabold text-indigo-700 focus:ring-0">
                                    </div>
                                </div>

                                <!-- Pilihan Diskon Event & Metode Pengambilan -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">🎟️ Promo / Diskon Event</label>
                                        <select id="event_id" name="event_id" class="block w-full bg-slate-50 border-slate-200 rounded-xl text-sm font-semibold text-slate-800 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                            <option value="" data-discount="0">-- Tanpa diskon event --</option>
                                            @foreach($activeEvents as $event)
                                                <option value="{{ $event->id }}" data-discount="{{ $event->discount_percent }}">
                                                    {{ $event->name }} (Diskon {{ $event->discount_percent }}%)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">🚚 Metode Pengambilan</label>
                                        <select id="delivery_method" name="delivery_method" class="block w-full bg-slate-50 border-slate-200 rounded-xl text-sm font-semibold text-slate-800 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                            <option value="ambil_sendiri">Ambil Sendiri (Gratis Ongkir)</option>
                                            <option value="diantar">Diantar Kurir Rentara</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Box Peta Otomatis Hitung Jarak & Alamat -->
                                <div id="delivery_box" class="hidden space-y-3 bg-indigo-50/50 p-4 rounded-2xl border border-indigo-200/70">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-extrabold text-slate-800">📍 Tentukan Titik Tujuan di Peta:</label>
                                        <button type="button" id="btn_gps_renter" class="text-xs bg-indigo-600 text-white font-bold px-3 py-1.5 rounded-full shadow-sm hover:bg-indigo-700 transition">
                                            🎯 Lokasi Saya (GPS)
                                        </button>
                                    </div>
                                    <p class="text-[11px] text-slate-600">
                                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-blue-600 mr-1"></span>Lokasi Barang &nbsp;|&nbsp;
                                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-red-600 mr-1"></span>Titik Tujuanmu (Klik/geser pin merah)
                                    </p>

                                    <div id="delivery_map" class="w-full h-60 rounded-2xl border border-slate-300 z-0 overflow-hidden shadow-inner"></div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 uppercase">Jarak Rute (km)</label>
                                            <input type="number" step="0.1" id="distance_km" name="distance_km" value="{{ old('distance_km', 0.5) }}" readonly
                                                   class="mt-1 block w-full bg-white border-slate-200 rounded-xl text-sm font-extrabold text-indigo-700 cursor-not-allowed">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <p class="text-[11px] text-slate-500 leading-relaxed" id="route_status">
                                                Tarif Ongkir: 0–1 km = Rp 6.000 | >1–5 km = Rp 10.000 | >5–10 km = Rp 16.000 | >10 km = +Rp 2.000/km
                                            </p>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-slate-700">Detail Patokan Alamat Pengantaran</label>
                                        <textarea name="delivery_address" rows="2" placeholder="Contoh: Kos Putri Melati No. 12, pagar hitam..." class="mt-1 block w-full bg-white border-slate-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('delivery_address') }}</textarea>
                                    </div>
                                </div>

                                <!-- Kotak Rincian Biaya Real-time (Dark Modern Receipt Card) -->
                                <div class="bg-slate-900 text-white p-5 rounded-2xl shadow-lg space-y-2.5 text-sm relative overflow-hidden">
                                    <div class="absolute -right-8 -top-8 w-28 h-28 bg-indigo-500/20 rounded-full blur-2xl"></div>
                                    <div class="flex justify-between text-slate-300">
                                        <span>Biaya Sewa (<span id="calc_days" class="font-bold text-white">1</span> hari × <span id="calc_qty" class="font-bold text-white">1</span> unit)</span>
                                        <span id="calc_base" class="font-semibold text-white">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between text-emerald-400">
                                        <span>Diskon Event</span>
                                        <span id="calc_discount" class="font-semibold">- Rp 0</span>
                                    </div>
                                    <div class="flex justify-between text-slate-300">
                                        <span>Biaya Layanan (7%)</span>
                                        <span id="calc_admin" class="font-semibold text-white">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between text-slate-300">
                                        <span>Ongkos Kirim</span>
                                        <span id="calc_shipping" class="font-semibold text-white">Rp 0</span>
                                    </div>
                                    <div class="border-t border-slate-700/80 pt-3 flex justify-between items-center">
                                        <span class="font-bold text-slate-200">Total Pembayaran (Lunas)</span>
                                        <span id="calc_total" class="text-xl font-extrabold bg-gradient-to-r from-indigo-300 via-fuchsia-300 to-emerald-300 bg-clip-text text-transparent">
                                            Rp 0
                                        </span>
                                    </div>
                                </div>

                                <!-- Metode Pembayaran -->
                                <div class="pt-2 space-y-3">
                                    <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider">💳 Metode Pembayaran (Admin Rentara)</label>
                                    <select id="payment_method" name="payment_method" class="block w-full bg-slate-50 border-slate-200 rounded-xl text-sm font-semibold text-slate-800 py-2.5 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="qris">QRIS Rentara (Scan Kode QR)</option>
                                        <option value="transfer">Transfer Bank ke Rekening Admin</option>
                                    </select>

                                    <div id="info_qris" class="bg-gradient-to-b from-indigo-50/80 to-white p-5 rounded-2xl border border-indigo-200/80 text-xs text-slate-700 text-center space-y-2.5">
                                        <p class="font-extrabold text-sm text-indigo-950">Scan QRIS Resmi RENTARA OFFICIAL</p>
                                        <p class="text-indigo-600 font-semibold">NMID: ID1020304050 • Tagihan: <strong id="qris_amount_label" class="text-slate-900">Rp 0</strong></p>
                                        <div class="bg-white p-3.5 rounded-2xl inline-block shadow-md border border-slate-100 mx-auto">
                                            <img id="qris_image" src="" alt="QR Code QRIS Rentara" class="w-44 h-44 mx-auto rounded-lg">
                                        </div>
                                        <p class="text-slate-500 max-w-sm mx-auto">Scan kode QR di atas lewat m-Banking, GoPay, OVO, DANA, atau ShopeePay lalu unggah buktinya di bawah.</p>
                                    </div>

                                    <div id="info_transfer" class="hidden bg-indigo-50/80 p-4 rounded-2xl border border-indigo-200 text-xs text-indigo-950 space-y-1.5">
                                        <p class="font-extrabold text-sm">🏦 Transfer ke Rekening Admin Rentara:</p>
                                        <p>Bank BSI / BCA: <strong class="text-sm bg-white px-2 py-0.5 rounded-md border border-indigo-100">7123-4567-8900</strong> a.n. <strong>Admin Rentara Indonesia</strong></p>
                                        <p>Nominal Transfer Lunas: <strong id="transfer_amount_label" class="text-indigo-700 text-sm">Rp 0</strong></p>
                                    </div>

                                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-dashed border-slate-300">
                                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">📸 Unggah Bukti Pembayaran Lunas (Wajib, Maks. 2MB)</label>
                                        <input type="file" name="payment_proof" accept="image/*" required class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
                                    </div>
                                </div>

                                <!-- Kontrak Digital -->
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 text-xs text-slate-600 space-y-1.5">
                                    <p class="font-extrabold text-slate-900">📜 Kontrak Sewa Digital Rentara:</p>
                                    <p>1. Penyewa wajib mengembalikan barang sesuai jadwal. Keterlambatan dikenakan denda harian.</p>
                                    <p>2. Kerusakan atau kehilangan barang menjadi tanggung jawab penyewa sesuai kesepakatan.</p>
                                    <label class="flex items-start gap-2.5 pt-2 cursor-pointer">
                                        <input type="checkbox" name="contract_agreed" required class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                        <span class="font-bold text-slate-900">Saya telah membaca dan menyetujui kontrak sewa digital ini.</span>
                                    </label>
                                </div>

                                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 text-white font-extrabold text-sm py-3.5 rounded-2xl shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                                    🚀 Kirim Pengajuan & Bukti Bayar
                                </button>
                            </form>
                        @endguest
                    @endif
                </div>

            </div>
        </main>
    </div>

    <script>
        const pricePerDay = {{ $item->price_per_day }};
        const maxStock = {{ max(1, (int) $item->stock) }};
        const itemLat = {{ $item->latitude ?? -0.9144720 }};
        const itemLng = {{ $item->longitude ?? 100.4582220 }};

        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const qtyInput = document.getElementById('quantity');
        const eventSelect = document.getElementById('event_id');
        const deliverySelect = document.getElementById('delivery_method');
        const distanceInput = document.getElementById('distance_km');
        const deliveryBox = document.getElementById('delivery_box');
        const paymentSelect = document.getElementById('payment_method');

        let mapInitialized = false;
        let deliveryMap, renterMarker, routeLine;

        const redIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        function initDeliveryMap() {
            if (mapInitialized) {
                setTimeout(() => deliveryMap.invalidateSize(), 200);
                return;
            }
            mapInitialized = true;

            deliveryMap = L.map('delivery_map').setView([itemLat, itemLng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(deliveryMap);

            L.marker([itemLat, itemLng]).addTo(deliveryMap)
                .bindPopup('<b>Lokasi Barang</b>').openPopup();

            const startRenterLat = itemLat + 0.003;
            const startRenterLng = itemLng + 0.003;
            renterMarker = L.marker([startRenterLat, startRenterLng], { icon: redIcon, draggable: true })
                .addTo(deliveryMap)
                .bindPopup('<b>Titik Tujuan Anda</b>');

            calculateRoadRoute(startRenterLat, startRenterLng);

            deliveryMap.on('click', function(e) {
                renterMarker.setLatLng(e.latlng);
                calculateRoadRoute(e.latlng.lat, e.latlng.lng);
            });

            renterMarker.on('dragend', function() {
                const pos = renterMarker.getLatLng();
                calculateRoadRoute(pos.lat, pos.lng);
            });
        }

        async function calculateRoadRoute(destLat, destLng) {
            const statusEl = document.getElementById('route_status');
            statusEl.innerText = 'Menghitung jarak rute jalan raya...';

            try {
                const url = `https://router.project-osrm.org/route/v1/driving/${itemLng},${itemLat};${destLng},${destLat}?overview=full&geometries=geojson`;
                const res = await fetch(url);
                const data = await res.json();

                if (data.routes && data.routes.length > 0) {
                    const route = data.routes[0];
                    const km = Math.max(0.1, parseFloat((route.distance / 1000).toFixed(1)));
                    distanceInput.value = km;

                    if (routeLine) deliveryMap.removeLayer(routeLine);
                    routeLine = L.geoJSON(route.geometry, {
                        style: { color: '#4f46e5', weight: 4 }
                    }).addTo(deliveryMap);

                    statusEl.innerText = `Jarak jalan raya ditemukan: ${km} km. (Tarif: 0-1km Rp 6rb | >1-5km Rp 10rb | >5-10km Rp 16rb | >10km +Rp 2rb/km)`;
                    calculateCost();
                }
            } catch (err) {
                const directKm = Math.max(0.1, parseFloat((deliveryMap.distance([itemLat, itemLng], [destLat, destLng]) / 1000).toFixed(1)));
                distanceInput.value = directKm;
                statusEl.innerText = `Estimasi jarak: ${directKm} km.`;
                calculateCost();
            }
        }

        const btnGpsRenter = document.getElementById('btn_gps_renter');
        if (btnGpsRenter) {
            btnGpsRenter.addEventListener('click', function() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(pos) {
                        const lat = pos.coords.latitude;
                        const lng = pos.coords.longitude;
                        deliveryMap.setView([lat, lng], 15);
                        renterMarker.setLatLng([lat, lng]);
                        calculateRoadRoute(lat, lng);
                    });
                }
            });
        }

        function formatRp(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function getShippingCost(method, km) {
            if (method === 'ambil_sendiri') return 0;
            if (km <= 1) return 6000;
            if (km <= 5) return 10000;
            if (km <= 10) return 16000;
            const extraKm = Math.ceil(km - 10);
            return 16000 + (extraKm * 2000);
        }

        function calculateCost() {
            if (!startInput || !endInput) return;

            const start = new Date(startInput.value);
            const end = new Date(endInput.value);
            let days = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
            if (isNaN(days) || days < 1) days = 1;

            let qty = parseInt(qtyInput.value) || 1;
            if (qty < 1) qty = 1;
            if (qty > maxStock) {
                qty = maxStock;
                qtyInput.value = maxStock;
            }

            const base = pricePerDay * days * qty;

            const selectedEvent = eventSelect.options[eventSelect.selectedIndex];
            const discountPercent = parseInt(selectedEvent.getAttribute('data-discount')) || 0;
            const discount = Math.round(base * (discountPercent / 100));

            const subtotalSewa = base - discount;
            const adminFee = Math.round(subtotalSewa * 0.07);

            const isDelivered = deliverySelect.value === 'diantar';
            deliveryBox.classList.toggle('hidden', !isDelivered);
            if (isDelivered) {
                initDeliveryMap();
            }

            const km = parseFloat(distanceInput.value) || 0;
            const shipping = getShippingCost(deliverySelect.value, km);

            const total = subtotalSewa + adminFee + shipping;
            const formattedTotal = formatRp(total);

            document.getElementById('calc_days').innerText = days;
            document.getElementById('calc_qty').innerText = qty;
            document.getElementById('calc_base').innerText = formatRp(base);
            document.getElementById('calc_discount').innerText = '- ' + formatRp(discount);
            document.getElementById('calc_admin').innerText = formatRp(adminFee);
            document.getElementById('calc_shipping').innerText = formatRp(shipping);
            document.getElementById('calc_total').innerText = formattedTotal;

            const qrisAmountEl = document.getElementById('qris_amount_label');
            const transferAmountEl = document.getElementById('transfer_amount_label');
            const qrisImg = document.getElementById('qris_image');

            if (qrisAmountEl) qrisAmountEl.innerText = formattedTotal;
            if (transferAmountEl) transferAmountEl.innerText = formattedTotal;
            if (qrisImg) {
                const qrData = encodeURIComponent(`RENTARA-OFFICIAL|NMID:ID1020304050|TAGIHAN:${total}`);
                qrisImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${qrData}`;
            }
        }

        if (paymentSelect) {
            paymentSelect.addEventListener('change', () => {
                document.getElementById('info_qris').classList.toggle('hidden', paymentSelect.value !== 'qris');
                document.getElementById('info_transfer').classList.toggle('hidden', paymentSelect.value !== 'transfer');
            });
        }

        if (startInput) {
            startInput.addEventListener('change', calculateCost);
            endInput.addEventListener('change', calculateCost);
            qtyInput.addEventListener('input', calculateCost);
            qtyInput.addEventListener('change', calculateCost);
            eventSelect.addEventListener('change', calculateCost);
            deliverySelect.addEventListener('change', calculateCost);
            calculateCost();
        }
    </script>

    <x-footer />

</body>
</html>