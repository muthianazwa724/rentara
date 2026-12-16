<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rentara — Sewa Apa Aja, Tanpa Ribet ✨</title>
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
                radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.07) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.06) 0px, transparent 50%);
            background-attachment: fixed;
        }
        @keyframes blobFloat {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(20px, -20px) scale(1.05); }
            66% { transform: translate(-15px, 15px) scale(0.95); }
        }
        .animate-blob {
            animation: blobFloat 8s infinite ease-in-out;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
    </style>
</head>
<body class="antialiased text-slate-800 selection:bg-indigo-600 selection:text-white flex flex-col min-h-screen justify-between">

    <div>
        <!-- Floating Glassmorphism Navbar -->
        <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/70 transition-all">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center group-hover:scale-105 group-hover:rotate-3 transition-transform">
                        <img src="{{ asset('images/logo-rentara.png') }}" alt="Logo Rentara"
                            class="w-full h-full object-contain">
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight bg-gradient-to-r from-slate-900 via-indigo-900 to-violet-800 bg-clip-text text-transparent">
                        Rentara<span class="text-indigo-600">.</span>
                    </span>
                </a>

                <div class="flex items-center gap-2.5 sm:gap-4">
                    @auth
                        @if(Auth::user()->role !== 'admin')
                            <a href="{{ route('user.items.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs sm:text-sm font-bold bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-sm shadow-emerald-500/25 hover:shadow-md hover:-translate-y-0.5 transition-all">
                                + Sewakan Barang
                            </a>
                        @endif
                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/80 hover:bg-indigo-600 hover:text-white transition-all">
                            {{ Auth::user()->role === 'admin' ? '🛡️ Panel Admin' : '📊 Dashboard Saya' }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-sm font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100/80 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full text-sm font-bold bg-slate-900 text-white hover:bg-indigo-600 shadow-sm hover:shadow-indigo-500/30 hover:-translate-y-0.5 transition-all">
                            Daftar Gratis 🚀
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Gen Z Interactive Mesh Hero Section -->
        <header class="relative overflow-hidden bg-slate-950 text-white pt-16 pb-24 sm:pt-20 sm:pb-28">
            <!-- Animated Ambient Blobs -->
            <div class="absolute -top-24 -left-20 w-80 h-80 bg-indigo-600/40 rounded-full blur-3xl animate-blob"></div>
            <div class="absolute top-10 -right-20 w-80 h-80 bg-fuchsia-600/30 rounded-full blur-3xl animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-24 left-1/3 w-80 h-80 bg-emerald-500/20 rounded-full blur-3xl animate-blob"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 text-indigo-200 text-xs font-semibold px-4 py-1.5 rounded-full mb-5 shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>Platform Rental C2C • Terverifikasi KTP & Aman</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-4">
                    Butuh Barang Sesekali? <br class="hidden sm:block" />
                    <span class="bg-gradient-to-r from-indigo-400 via-fuchsia-400 to-emerald-300 bg-clip-text text-transparent">
                        Sewa Aja di Rentara!
                    </span>
                </h1>

                <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed mb-8">
                    Tidak perlu membeli mahal untuk dipakai sekali. Mulai dari kamera, perlengkapan camping, sampai kebaya wisuda semua tersedia! ✨
                </p>

                <!-- Quick Trust Badges -->
                <div class="flex flex-wrap justify-center gap-3 text-xs font-medium text-slate-300">
                    <span class="bg-white/5 border border-white/10 px-3.5 py-1.5 rounded-full">🛡️ Pemilik Terverifikasi</span>
                    <span class="bg-white/5 border border-white/10 px-3.5 py-1.5 rounded-full">📍 Cek Jarak Real-Time</span>
                    <span class="bg-white/5 border border-white/10 px-3.5 py-1.5 rounded-full">💬 Chat Langsung Pemilik</span>
                </div>
            </div>
        </header>

        <!-- Floating Search & Filter Bar -->
        <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20">
            <form action="{{ route('home') }}" method="GET" class="bg-white/95 backdrop-blur-xl p-3 sm:p-4 rounded-2xl shadow-xl shadow-slate-900/10 border border-slate-200/80 flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400">🔍</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kamera, tenda camping, kebaya wisuda..."
                           class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                </div>

                <select name="category" onchange="this.form.submit()" class="bg-slate-50 border-slate-200 rounded-xl text-sm font-semibold text-slate-700 py-2.5 px-4 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <option value="">🏷️ Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-bold px-6 py-2.5 rounded-xl text-sm shadow-md shadow-indigo-500/25 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                    Cari Sekarang
                </button>

                @if(request('search') || request('category'))
                    <a href="{{ route('home') }}" class="bg-rose-50 text-rose-600 font-bold px-4 py-2.5 rounded-xl text-sm hover:bg-rose-100 transition text-center flex items-center justify-center">
                        ✕ Reset
                    </a>
                @endif
            </form>

            <!-- Interactive Category Pills -->
            <div class="flex items-center gap-2 overflow-x-auto py-4 no-scrollbar">
                <a href="{{ route('home') }}" class="shrink-0 px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ !request('category') ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
                    ✨ Semua
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('home', ['category' => $category->id, 'search' => request('search')]) }}"
                       class="shrink-0 px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ request('category') == $category->id ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30' : 'bg-white text-slate-600 border border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Katalog Barang -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-16">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-7">
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        Eksplor Barang Bagus 🔥
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500">Menampilkan {{ $items->count() }} barang siap sewa di sekitarmu</p>
                </div>
            </div>

            @if($items->isEmpty())
                <div class="bg-white/80 backdrop-blur-md p-12 rounded-3xl shadow-sm border border-slate-200/70 text-center max-w-lg mx-auto">
                    <div class="text-5xl mb-3">🥺</div>
                    <h3 class="text-lg font-extrabold text-slate-900">Mohon maaf, barang tidak tersedia!</h3>
                    <p class="text-sm text-slate-500 mt-1 mb-5">Coba cari pakai kata kunci atau lihat semua kategori yang tersedia.</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center px-5 py-2.5 rounded-full text-xs font-bold bg-indigo-600 text-white hover:bg-indigo-700 transition">
                        Lihat Semua Barang
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($items as $item)
                        <div class="group bg-white rounded-3xl shadow-sm {{ $item->isPromoted() ? 'border-2 border-amber-400 ring-4 ring-amber-400/15' : 'border border-slate-200/70' }} overflow-hidden flex flex-col justify-between hover:shadow-xl hover:shadow-indigo-500/10 hover:-translate-y-1.5 transition-all duration-300">
                            <div>
                                <!-- Foto Barang dengan Hover Zoom -->
                                <div class="h-52 bg-gradient-to-br from-slate-100 to-indigo-50 flex items-center justify-center relative overflow-hidden">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="text-center p-4">
                                            <span class="text-3xl block mb-1">📦</span>
                                            <span class="text-slate-400 text-xs font-medium">{{ $item->name }}</span>
                                        </div>
                                    @endif

                                    <!-- Badge Status, Promosi & Stok -->
                                    <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-1.5">
                                        <div class="flex items-center gap-1.5">
                                            <span class="bg-white/90 backdrop-blur-md text-slate-800 text-[11px] font-bold px-3 py-1 rounded-full shadow-sm">
                                                📦 Stok: {{ $item->stock }}
                                            </span>
                                            @if($item->isPromoted())
                                                <span class="bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[11px] font-extrabold px-3 py-1 rounded-full shadow-sm">
                                                    ⭐ Dipromosikan
                                                </span>
                                            @endif
                                        </div>
                                        <span class="bg-emerald-500/95 backdrop-blur-md text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-sm flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                            Ready
                                        </span>
                                    </div>
                                </div>

                                <!-- Detail Barang -->
                                <div class="p-6">
                                    <span class="inline-block text-[11px] font-extrabold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-lg uppercase tracking-wider">
                                        {{ $item->category->name }}
                                    </span>

                                    <h3 class="text-lg font-extrabold text-slate-900 mt-2.5 group-hover:text-indigo-600 transition-colors">
                                        {{ $item->name }}
                                    </h3>

                                    <div class="flex items-center gap-2 mt-1.5">
                                        <span class="w-5 h-5 rounded-full bg-gradient-to-tr from-indigo-500 to-pink-500 text-white text-[10px] font-bold flex items-center justify-center uppercase">
                                            {{ substr($item->owner->name ?? 'R', 0, 1) }}
                                        </span>
                                        <p class="text-xs text-slate-500">
                                            Oleh <strong class="text-slate-700 font-semibold">{{ $item->owner->name ?? 'Rentara Official' }}</strong>
                                        </p>
                                    </div>

                                    <p class="text-slate-500 text-sm mt-3 line-clamp-2 leading-relaxed">
                                        {{ $item->description }}
                                    </p>
                                </div>
                            </div>

                            <!-- Harga (Hanya Tampil Jika Sudah Login) & Tombol Aksi -->
                            <div class="px-6 pb-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-3 bg-slate-50/50">
                                @auth
                                    <div>
                                        <p class="text-[11px] font-semibold text-black uppercase">Tarif Sewa</p>
                                        <p class="text-lg font-extrabold text-slate-900">
                                            Rp {{ number_format($item->price_per_day, 0, ',', '.') }}
                                            <span class="text-xs font-medium text-slate-500">/hari</span>
                                        </p>
                                    </div>
                                    <a href="{{ route('items.show', $item) }}" class="bg-slate-900 text-white text-xs font-bold px-4 py-3 rounded-xl hover:bg-indigo-600 shadow-sm hover:shadow-indigo-500/30 transition-all">
                                        Detail & Sewa →
                                    </a>
                                @else
                                    <div>
                                        <p class="text-[11px] font-semibold text-black uppercase">Tarif Sewa</p>
                                        <a href="{{ route('register') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700 flex items-center gap-1 mt-0.5">
                                            🔒 Daftar untuk cek harga
                                        </a>
                                    </div>
                                    <a href="{{ route('login') }}" class="bg-slate-900 text-white text-xs font-bold px-4 py-2.5 rounded-xl hover:bg-indigo-600 transition-all">
                                        Masuk
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>
    </div>

    <x-footer />

</body>
</html>