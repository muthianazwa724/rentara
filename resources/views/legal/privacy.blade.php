<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kebijakan Privasi — Rentara</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rentara.png') }}">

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
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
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
        <header class="relative overflow-hidden bg-slate-950 text-white pt-12 pb-20">
            <div class="absolute -top-20 -left-16 w-72 h-72 bg-indigo-600/35 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-72 h-72 bg-fuchsia-600/25 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 text-indigo-200 text-xs font-bold px-3.5 py-1 rounded-full mb-3">
                    🛡️ Perlindungan Data Pengguna
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    Kebijakan Privasi Rentara
                </h1>
                <p class="text-slate-400 text-xs sm:text-sm mt-2">
                    Terakhir diperbarui: {{ now()->format('d M Y') }}
                </p>
            </div>
        </header>

        <!-- Konten Utama -->
        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 pb-16 relative z-10">
            <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl shadow-slate-900/10 border border-slate-200/80 p-6 sm:p-10 space-y-6">

                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/70 hover:border-indigo-200 transition">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-extrabold text-xs flex items-center justify-center">1</span>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Data Pribadi yang Kami Kumpulkan</h2>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed pl-11">
                        Rentara mengumpulkan informasi yang Anda berikan saat pendaftaran dan verifikasi akun, meliputi nama lengkap, alamat email, nomor telepon, foto KTP dan swafoto KTP, titik koordinat lokasi pengantaran, serta informasi nomor rekening bank khusus bagi penyedia barang.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/70 hover:border-indigo-200 transition">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-8 rounded-xl bg-violet-600 text-white font-extrabold text-xs flex items-center justify-center">2</span>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Tujuan Penggunaan Data</h2>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed pl-11">
                        Data identitas Anda digunakan secara terbatas untuk proses validasi keamanan pengguna (KYC), mencegah penipuan transaksi sewa, menghitung estimasi rute pengiriman kurir, serta memproses pencairan dana ke rekening penyedia barang.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/70 hover:border-indigo-200 transition">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-8 rounded-xl bg-fuchsia-600 text-white font-extrabold text-xs flex items-center justify-center">3</span>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Kerahasiaan Dokumen Identitas & Rekening</h2>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed pl-11">
                        Dokumen foto KTP dan nomor rekening Anda hanya dapat diakses oleh Admin Rentara yang berwenang untuk keperluan verifikasi dan penyelesaian transaksi. Rentara tidak pernah menjual atau membagikan data pribadi pengguna kepada pihak ketiga di luar kepentingan operasional platform.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/70 hover:border-indigo-200 transition">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white font-extrabold text-xs flex items-center justify-center">4</span>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Layanan Bantuan & Hak Pengguna</h2>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed pl-11">
                        Pengguna berhak memperbarui data profil dan informasi rekening melalui halaman profil atau menghubungi tim Customer Service (CS) Rentara apabila membutuhkan bantuan terkait pengelolaan data akun.
                    </p>
                </div>

            </div>
        </main>
    </div>

    <x-footer />

</body>
</html>