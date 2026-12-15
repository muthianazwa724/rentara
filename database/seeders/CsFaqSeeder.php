<?php

namespace Database\Seeders;

use App\Models\CsFaq;
use Illuminate\Database\Seeder;

class CsFaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'category' => 'Verifikasi KTP',
                'question' => 'Bagaimana cara verifikasi KTP agar bisa menyewa atau menyewakan barang?',
                'keywords' => 'ktp, verifikasi, identitas, selfie, syarat sewa, akun',
                'answer' => "Untuk melakukan verifikasi KTP di Rentara:\n1. Klik menu **Verifikasi** di navigasi atas.\n2. Masukkan nama lengkap sesuai KTP dan nomor WhatsApp aktif.\n3. Unggah foto e-KTP yang jelas (tidak buram/terpotong) serta foto selfie sambil memegang KTP.\n4. Klik kirim dan tunggu proses pengecekan oleh Admin Rentara. Setelah status berubah menjadi **Terverifikasi**, Kakak sudah bisa menyewa maupun menyewakan barang.",
            ],
            [
                'category' => 'Tarif Ongkir & Biaya Admin',
                'question' => 'Berapa tarif ongkos kirim dan biaya layanan admin di Rentara?',
                'keywords' => 'ongkir, ongkos kirim, biaya admin, kurir, diantar, ambil sendiri, tarif, harga',
                'answer' => "Rincian biaya di Rentara:\n- **Biaya Layanan Admin:** Rp 2.500 flat per transaksi sewa.\n- **Ambil Sendiri:** Gratis ongkir (Rp 0).\n- **Diantar Kurir Rentara** (dihitung otomatis dari rute peta):\n  • 0 – 1 km: Rp 6.000\n  • > 1 – 5 km: Rp 10.000\n  • > 5 – 10 km: Rp 16.000\n  • > 10 km: Rp 16.000 + Rp 2.000 per km berikutnya.",
            ],
            [
                'category' => 'Pencairan Dana Pemilik',
                'question' => 'Kapan dan bagaimana dana hasil sewa cair ke rekening pemilik barang?',
                'keywords' => 'cair, pencairan, dana, rekening, pemilik, penyedia, transfer, uang, bank',
                'answer' => "Proses pencairan dana untuk pemilik/penyedia barang:\n1. Pastikan Kakak sudah mengisi **Nama Bank**, **Nomor Rekening**, dan **Nama Pemilik Rekening** saat mengajukan barang atau melalui menu **Profil Akun**.\n2. Dana sewa dari penyewa ditampung sementara oleh Admin Rentara demi keamanan bersama.\n3. Setelah transaksi penyewaan berstatus **Selesai** (barang dikembalikan dengan aman), Admin akan mentransfer hasil sewa langsung ke rekening pemilik barang.",
            ],
            [
                'category' => 'Pembayaran Sewa',
                'question' => 'Apa saja metode pembayaran sewa yang tersedia di Rentara?',
                'keywords' => 'bayar, pembayaran, qris, transfer, rekening admin, bukti bayar',
                'answer' => "Pembayaran sewa dilakukan lunas di awal ke rekening resmi Admin Rentara melalui 2 pilihan:\n1. **QRIS Rentara** (bisa scan lewat m-Banking, GoPay, OVO, DANA, atau ShopeePay).\n2. **Transfer Bank** ke rekening BSI / BCA **7123-4567-8900** a.n. **Admin Rentara Indonesia**.\nSetelah membayar, wajib unggah foto/screenshot bukti pembayaran pada formulir penyewaan.",
            ],
            [
                'category' => 'Aturan & Kategori Sewa',
                'question' => 'Apa saja kategori barang dan maksimal durasi sewa di Rentara?',
                'keywords' => 'kategori, durasi, lama sewa, maksimal, elektronik, camping, fashion, olahraga, denda',
                'answer' => "Rentara menyediakan 4 kategori utama: **Elektronik**, **Camping**, **Fashion**, dan **Olahraga**.\n- Maksimal durasi penyewaan adalah **7 hari** per transaksi.\n- Penyewa wajib mengembalikan barang tepat waktu sesuai jadwal kontrak digital; keterlambatan akan dikenakan denda harian.",
            ],
            [
                'category' => 'Menyewakan Barang',
                'question' => 'Bagaimana cara menyewakan barang milik saya di Rentara?',
                'keywords' => 'sewakan barang, tambah barang, titip barang, jadi pemilik, kurasi',
                'answer' => "Untuk menyewakan barang di Rentara:\n1. Pastikan akun Kakak sudah **Terverifikasi KTP**.\n2. Klik tombol **+ Sewakan Barang** di bagian atas.\n3. Isi nama barang, pilih kategori, harga sewa per hari, jumlah stok, titik lokasi barang di peta, foto barang, serta nomor rekening pencairan.\n4. Tim Admin akan mengkurasi pengajuan barang tersebut sebelum tayang di katalog.",
            ],
        ];

        foreach ($faqs as $faq) {
            CsFaq::updateOrCreate(['question' => $faq['question']], $faq);
        }
    }
}