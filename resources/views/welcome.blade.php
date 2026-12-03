<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rentara - Sewa Barang Mudah & Hemat untuk Mahasiswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <span class="bg-blue-600 text-white font-bold text-xl px-2.5 py-1 rounded-lg">R</span>
                <span class="font-bold text-xl text-blue-900">Rentara</span>
            </a>

            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600">Dashboard Saya</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <header class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block bg-blue-500/30 text-blue-100 text-xs font-semibold px-3 py-1 rounded-full mb-3">
                🎓 Diskon & Paket Khusus Mahasiswa Aktif (Verifikasi KRS)
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-3">
                Hubungkan Kebutuhan, Mudahkan Penyewaan
            </h1>
            <p class="text-blue-100 max-w-2xl mx-auto text-sm sm:text-base">
                Sewa perlengkapan camping, kamera, olahraga, hingga kebutuhan sidang & wisuda tanpa harus membeli mahal.
            </p>
        </div>
    </header>

    <!-- Filter & Pencarian Katalog -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <form method="GET" action="{{ route('home') }}" class="bg-white p-4 rounded-xl shadow-sm mb-8 flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tenda, kamera, jas wisuda..."
                   class="flex-1 border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">

            <select name="category" class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">
                Cari Barang
            </button>
        </form>

        <!-- Daftar Barang -->
        <h2 class="text-xl font-bold text-gray-900 mb-5">Katalog Barang Tersedia</h2>

        @if($items->isEmpty())
            <div class="bg-white rounded-xl p-10 text-center text-gray-500 shadow-sm">
                Belum ada barang yang sesuai dengan pencarian Anda.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($items as $item)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <!-- Gambar / Placeholder -->
                            <div class="h-48 bg-gray-200 flex items-center justify-center relative">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-gray-400 text-sm">Foto {{ $item->name }}</span>
                                @endif

                                @if($item->is_student_special)
                                    <span class="absolute top-3 left-3 bg-amber-400 text-amber-950 text-xs font-bold px-2.5 py-1 rounded-md shadow-sm">
                                        🎓 Favorit Mahasiswa
                                    </span>
                                @endif

                                <span class="absolute top-3 right-3 text-xs font-semibold px-2.5 py-1 rounded-full
                                    {{ $item->status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </div>

                            <!-- Detail -->
                            <div class="p-5">
                                <span class="text-xs font-medium text-blue-600 uppercase tracking-wider">
                                    {{ $item->category->name }}
                                </span>
                                <h3 class="text-lg font-bold text-gray-900 mt-1">{{ $item->name }}</h3>
                                <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ $item->description }}</p>
                            </div>
                        </div>

                        <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Harga Sewa</p>
                                <p class="text-base font-bold text-blue-700">
                                    Rp {{ number_format($item->price_per_day, 0, ',', '.') }} <span class="text-xs font-normal text-gray-500">/ hari</span>
                                </p>
                                <p class="text-xs text-gray-400">Deposit: Rp {{ number_format($item->deposit, 0, ',', '.') }}</p>
                            </div>

                            <a href="{{ route('items.show', $item) }}" class="bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-700">
                                Detail & Sewa
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

</body>
</html>