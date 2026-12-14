<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Syarat & Ketentuan - Rentara</title>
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
                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Dokumen Legalitas</span>
                <h1 class="text-3xl font-extrabold text-gray-900 mt-1">Syarat & Ketentuan Penggunaan Rentara</h1>
                <p class="text-xs text-gray-400 mt-1">Terakhir diperbarui: {{ date('d M Y') }}</p>
            </div>

            <div class="space-y-4 text-sm text-gray-600 leading-relaxed">
                <section>
                    <h2 class="text-base font-bold text-gray-900 mb-1">1. Ketentuan Umum & Verifikasi Identitas</h2>
                    <p>Setiap pengguna yang ingin melakukan penyewaan barang maupun menyewakan barang di platform Rentara wajib mendaftarkan akun menggunakan identitas asli dan menyelesaikan proses verifikasi Kartu Tanda Penduduk (KTP) guna menjamin keamanan transaksi antar pengguna.</p>
                </section>

                <section>
                    <h2 class="text-base font-bold text-gray-900 mb-1">2. Aturan Penyewaan & Durasi</h2>
                    <p>Durasi penyewaan maksimal dalam satu kali transaksi adalah 7 (tujuh) hari kalender. Penyewa wajib memilih jumlah kuantitas unit sesuai ketersediaan stok dan mengembalikan barang tepat waktu sesuai tanggal selesai yang tercantum pada kontrak sewa digital.</p>
                </section>

                <section>
                    <h2 class="text-base font-bold text-gray-900 mb-1">3. Pembayaran & Pencairan Dana Pemilik</h2>
                    <p>Pembayaran dilakukan secara penuh (100%) melalui kanal resmi Rentara (QRIS atau Transfer Rekening Admin) sebagai rekening bersama (escrow). Dana hasil sewa akan diteruskan oleh Admin ke rekening bank penyedia barang setelah barang diterima dan transaksi dinyatakan selesai.</p>
                </section>

                <section>
                    <h2 class="text-base font-bold text-gray-900 mb-1">4. Pengiriman & Ongkos Kirim</h2>
                    <p>Pengambilan barang dapat dilakukan secara mandiri tanpa biaya tambahan atau menggunakan layanan kurir Rentara dengan tarif otomatis berdasarkan jarak rute jalan raya antara titik lokasi barang dan titik pengantaran penyewa.</p>
                </section>

                <section>
                    <h2 class="text-base font-bold text-gray-900 mb-1">5. Keterlambatan, Kerusakan & Kehilangan</h2>
                    <p>Keterlambatan pengembalian barang akan dikenakan denda sesuai tarif sewa harian yang berlaku. Segala bentuk kerusakan berat atau kehilangan barang selama masa sewa menjadi tanggung jawab penuh penyewa.</p>
                </section>
            </div>
        </div>
    </main>

    <x-footer />
</body>
</html>