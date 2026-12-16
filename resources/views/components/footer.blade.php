<footer class="bg-slate-900 text-slate-300 mt-16 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand Rentara -->
            <div class="md:col-span-2 space-y-3">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group w-fit">
                    <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center group-hover:scale-105 group-hover:rotate-3 transition-transform">
                        <img src="{{ asset('images/logo-rentara.png') }}" alt="Logo Rentara"
                             class="w-full h-full object-cover scale-150">
                    </div>
                    <span class="font-extrabold text-2xl text-white tracking-tight">Rentara<span class="text-indigo-400">.</span></span>
                </a>
                <p class="text-sm text-slate-400 max-w-md leading-relaxed">
                    Platform penyewaan barang peer-to-peer (C2C) yang aman, transparan, dan terverifikasi. Sewa kebutuhan harian hingga acara spesial tanpa perlu membeli mahal.
                </p>
                <p class="text-xs text-slate-500 pt-1">
                    📍 Padang, Sumatera Barat • Layanan Kurir & Ambil Sendiri
                </p>
            </div>

            <!-- Navigasi & Legalitas -->
            <div>
                <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Informasi & Kebijakan</h4>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition">Katalog Barang</a>
                    </li>
                    <li>
                        <a href="{{ route('team') }}" class="text-slate-400 hover:text-white transition">Tim Pengembang</a>
                    </li>
                    <li>
                        <a href="{{ route('terms') }}" class="text-slate-400 hover:text-white transition">Syarat & Ketentuan</a>
                    </li>
                    <li>
                        <a href="{{ route('privacy') }}" class="text-slate-400 hover:text-white transition">Kebijakan Privasi</a>
                    </li>
                </ul>
            </div>

            <!-- Bantuan Customer Service -->
            <div>
                <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Layanan Pelanggan</h4>
                <p class="text-xs text-slate-400 mb-3 leading-relaxed">
                    Butuh bantuan terkait verifikasi KTP, transaksi sewa, atau pencairan dana?
                </p>
                @auth
                    <a href="{{ route('chat.index', ['tab' => 'cs']) }}"
                       class="inline-flex items-center gap-2 bg-blue-600 text-white text-xs font-bold px-4 py-2.5 rounded-lg hover:bg-blue-500 transition">
                        🎧 Chat Customer Service
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 bg-slate-800 border border-slate-700 text-white text-xs font-bold px-4 py-2.5 rounded-lg hover:bg-slate-700 transition">
                        🎧 Masuk untuk Hubungi CS
                    </a>
                @endauth
            </div>
        </div>

        <div class="border-t border-slate-800 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
            <p>&copy; {{ date('Y') }} Rentara Indonesia. Seluruh hak cipta dilindungi.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('team') }}" class="hover:text-slate-300">Tim Pengembang</a>
                <span>•</span>
                <a href="{{ route('terms') }}" class="hover:text-slate-300">Syarat & Ketentuan</a>
                <span>•</span>
                <a href="{{ route('privacy') }}" class="hover:text-slate-300">Kebijakan Privasi</a>
            </div>
        </div>
    </div>
</footer>