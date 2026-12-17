```markdown
# Rentara : Sistem Peminjaman & Penyewaan Barang Berbasis Web

Proyek Akhir Mata Kuliah **Pengembangan Web (DGT1.62.7009)**  
Program Studi Bisnis Digital, Fakultas Ekonomi dan Bisnis, Universitas Negeri Padang 2026

- **Dosen Pengampu:** Randi Proska Sandra, S.Pd, M.Sc
- **Tautan Aplikasi Live:** `https://rentara.onrender.com`
- **Status Versi / Commit Final:** `main` (Commit SHA: `6f4bd48`)

---

## 1. Latar Belakang, Masalah & Target Pengguna

### Deskripsi Masalah
Banyak organisasi, unit kegiatan, maupun penyedia jasa penyewaan barang skala kecil masih mengelola peminjaman barang secara manual melalui buku catatan atau pesan chat. Pengelolaan manual ini sering memicu ketidakjelasan stok barang, bentrok jadwal peminjaman, sulitnya melacak status pengembalian, serta minimnya transparansi riwayat transaksi.

### Solusi: Rentara
Rentara adalah aplikasi web manajemen peminjaman dan penyewaan barang yang mengintegrasikan katalog barang, pengajuan peminjaman, manajemen stok dinamis, estimasi ongkos kirim berdasarkan jarak peta, unggah dan verifikasi KTP, hingga layanan bantuan pengguna (FAQ, CS, dan pesan antar pengguna).

### Target Pengguna
- Mahasiswa, organisasi kampus, atau komunitas yang membutuhkan sistem peminjaman dan penyewaan barang secara terstruktur dan aman.
- Pengelola atau admin penyewaan barang yang membutuhkan pencatatan stok, verifikasi identitas penyewa, persetujuan transaksi, serta pemantauan status secara *real-time*.

---

## 2. Ringkasan Tiga Pilar Proyek

- **Teknologi:** Dibangun dengan arsitektur web terintegrasi (*end-to-end*) menggunakan Laravel, PostgreSQL (Neon), autentikasi terenkripsi (*bcrypt*), otorisasi berbasis peran (*role*), alur verifikasi KTP, serta operasi CRUD dinamis.
- **Bisnis:** Menyediakan proposisi nilai berupa efisiensi operasional penyewaan barang, perhitungan biaya sewa harian, estimasi ongkos kirim otomatis berbasis jarak peta, serta transparansi status transaksi dan model keberlanjutan layanan.
- **Sosial:** Mendorong pemanfaatan barang secara bersama (*sharing economy*) untuk mengurangi pemborosan konsumsi, memudahkan akses fasilitas bagi mahasiswa maupun komunitas, serta menjaga akuntabilitas pengelolaan inventaris bersama.

---

## 3. Fitur Utama per Peran

### A. Pengguna (User / Penyewa)
- Registrasi dan login akun yang aman beserta alur unggah dokumen KTP untuk verifikasi identitas.
- Menjelajahi katalog barang berdasarkan kategori dan melihat ketersediaan stok secara dinamis.
- Melakukan pengajuan sewa dengan perhitungan biaya sewa harian serta estimasi ongkos kirim otomatis berdasarkan jarak peta.
- Mengakses fitur pesan antar pengguna, layanan bantuan otomatis (FAQ & CS), serta halaman Syarat & Ketentuan dan Kebijakan Privasi.
- Memantau status dan riwayat transaksi sewa secara langsung.

### B. Admin / Pengelola
- Mengelola data master barang (tambah, edit, hapus/arsip) dan kategori barang secara dinamis.
- Melakukan pemeriksaan dan verifikasi dokumen KTP pengguna.
- Mengelola pembagian hak akses pengguna dan admin.
- Memverifikasi, memproses, dan mencatat perubahan status transaksi sewa hingga selesai.

---

## 4. Teknologi yang Digunakan (Tech Stack)

- **Backend & Frontend:** Laravel (PHP 8.2), Blade, Tailwind CSS, Vite
- **Database:** PostgreSQL 18 (di-hosting pada platform Neon)
- **Server & Deployment:** Docker & Render (Web Service)
- **Version Control:** Git & GitHub

**Alasan Teknis Penggunaan Stack:** Laravel dipilih karena menyediakan arsitektur MVC yang terstruktur, fitur keamanan bawaan (perlindungan CSRF, hashing kata sandi *bcrypt*, dan Eloquent ORM), serta dukungan penuh terhadap PostgreSQL sebagai basis data relasional utama.

---

## 5. Petunjuk Instalasi & Konfigurasi Lokal

### Prasyarat
- PHP >= 8.2 & Composer
- Node.js & NPM
- PostgreSQL (lokal atau layanan cloud seperti Neon)

### Langkah Menjalankan Secara Lokal

1. **Clone repositori**
   ```bash
   git clone [https://github.com/muthianazwa724/rentara.git](https://github.com/muthianazwa724/rentara.git)
   cd rentara

```

2. **Install dependensi PHP & JavaScript**
```bash
composer install
npm install

```


3. **Salin dan atur file `.env`**
```bash
cp .env.example .env
php artisan key:generate

```


```env
DB_CONNECTION=pgsql
DB_HOST=your_postgres_host
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
DB_SSLMODE=require

```


4. **Jalankan migrasi database**
```bash
php artisan migrate

```


5. **Build aset dan jalankan server lokal**
```bash
npm run build
php artisan serve

```


Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## 6. Struktur Database Utama

Database Rentara menggunakan PostgreSQL dengan tabel-tabel utama berikut:

* `users` — Data pengguna, peran akses (*role*), dan status verifikasi
* `categories` — Kategori barang sewaan
* `items` — Data inventaris barang beserta stok dan tarif sewa
* `loans` — Data transaksi penyewaan dan statusnya
* `events`, `messages`, `cs_faqs` — Data pendukung operasional, pesan, dan layanan bantuan pengguna
* `migrations`, `sessions`, `jobs`, `cache` — Tabel internal sistem Laravel

---

## 7. Anggota Tim & Pembagian Tugas

| No | Nama Lengkap | NIM | Username GitHub | Pembagian Tugas |
| --- | --- | --- | --- | --- |
| 1 | Bagas Putra Adyatma | 23367008 | @bagasputraadyatma-netizen | Mengatur pembuatan database, fitur login dan register, pembagian hak akses pengguna dan admin, serta alur unggah dan pemeriksaan KTP. |
| 2 | Muhammad Daffa Jekwino | 23367032 | @daffajekwino-dotcom | Mengatur fitur tambah dan edit barang sewaan, perhitungan biaya sewa harian, estimasi ongkos kirim berdasarkan jarak peta, serta pencatatan status transaksi. |
| 3 | Muthia Nazwa Marlina | 23367036 | @muthianazwa724 | Mengatur fitur pesan antar pengguna, layanan bantuan otomatis (FAQ dan CS), halaman informasi (Syarat & Ketentuan, Kebijakan Privasi), serta pengelolaan data kategori barang. |
| 4 | Zaharani Aulia Efendi | 23367078 | @zaharaniefendi | Mengatur tampilan antarmuka halaman web agar rapi dan responsif, halaman profil tim, pengujian alur aplikasi, serta penyusunan laporan akhir. |

---

## 8. Pernyataan Transparansi Penggunaan AI & Lisensi Aset

### Penggunaan Kecerdasan Buatan (AI)

Proyek ini menggunakan alat bantu berbasis kecerdasan buatan secara bertanggung jawab dan transparan sesuai panduan mata kuliah:

* **Alat yang Digunakan:** Gemini (Google AI)
* **Ruang Lingkup Bantuan:** Membantu *debugging* konfigurasi koneksi Laravel–PostgreSQL (Neon), penyusunan Dockerfile untuk *deployment* ke Render, panduan perintah ekspor database (`pg_dump`), serta perapian struktur dokumentasi `README.md`.
* **Metode Verifikasi:** Seluruh kode, konfigurasi, migrasi database, alur bisnis, dan hasil *deployment* telah diperiksa, diuji, dan diverifikasi secara mandiri oleh anggota tim di lingkungan lokal maupun server online.

### Lisensi Aset & Pustaka Pihak Ketiga

* **Laravel Framework:** Lisensi MIT
* **Tailwind CSS & Vite:** Lisensi MIT
* **PostgreSQL:** Lisensi PostgreSQL
* Ikon, aset visual, dan pustaka pendukung lainnya digunakan sesuai sumber dan lisensi *open-source* masing-masing penyedia.

```

```