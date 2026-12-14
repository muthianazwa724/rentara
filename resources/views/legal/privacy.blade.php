<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kebijakan Privasi - Rentara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <span class="bg-blue-600 text-white font-bold text-xl px-2.5 py-1 rounded-lg">R</span>
                <span class="font-bold text-xl text-blue-900">Rentara</span>
            </a>
            <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600">&larr; Kembali ke Beranda</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex-1">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
            <div>
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Perlindungan Data Pengguna</span>
                <h1 class="text-3xl font-extrabold text-gray-900 mt-1">Kebijakan Privasi Rentara</h1>
                <p class="text-xs text-gray-400 mt-1">Terakhir diperbarui: {{ date('d M Y') }}</p>
            </div>

            <div class="space-y-4 text-sm text-gray-600 leading-relaxed">
                <section>
                    <h2 class="text-base font-bold text-gray-900 mb-1">1. Data Pribadi yang Kami Kumpulkan</h2>
                    <p>Rentara mengumpulkan informasi yang Anda berikan saat pendaftaran dan verifikasi akun, meliputi nama lengkap, alamat email, nomor telepon, foto KTP dan swafoto KTP, titik koordinat lokasi pengantaran, serta informasi nomor rekening bank khusus bagi penyedia barang.</p>
                </section>

                <section>
                    <h2 class="text-base font-bold text-gray-900 mb-1">2. Tujuan Penggunaan Data</h2>
                    <p>Data identitas Anda digunakan secara terbatas untuk proses validasi keamanan pengguna (KYC), mencegah penipuan transaksi sewa, menghitung estimasi rute pengiriman kurir, serta memproses pencairan dana ke rekening penyedia barang.</p>
                </section>

                <section>
                    <h2 class="text-base font-bold text-gray-900 mb-1">3. Kerahasiaan Dokumen Identitas & Rekening</h2>
                    <p>Dokumen foto KTP dan nomor rekening Anda hanya dapat diakses oleh Admin Rentara yang berwenang untuk keperluan verifikasi dan penyelesaian transaksi. Rentara tidak pernah menjual atau membagikan data pribadi pengguna kepada pihak ketiga di luar kepentingan operasional platform.</p>
                </section>

                <section>
                    <h2 class="text-base font-bold text-gray-900 mb-1">4. Layanan Bantuan & Hak Pengguna</h2>
                    <p>Pengguna berhak memperbarui data profil dan informasi rekening melalui halaman profil atau menghubungi tim Customer Service (CS) Rentara apabila membutuhkan bantuan terkait pengelolaan data akun.</p>
                </section>
            </div>
        </div>
    </main>

    <x-footer />
</body>
</html>