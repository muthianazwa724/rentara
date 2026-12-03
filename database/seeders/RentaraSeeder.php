<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RentaraSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Admin
        User::firstOrCreate(
            ['email' => 'admin@rentara.com'],
            [
                'name' => 'Admin Rentara',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'ktp_status' => 'terverifikasi',
                'student_status' => 'terverifikasi',
            ]
        );

        // 2. Membuat 4 Kategori Awal Sesuai Rancangan
        $camping = Category::firstOrCreate(
            ['slug' => 'alat-camping'],
            ['name' => 'Alat Camping', 'description' => 'Tenda, carrier, kompor, sleeping bag']
        );

        $olahraga = Category::firstOrCreate(
            ['slug' => 'alat-olahraga'],
            ['name' => 'Alat Olahraga', 'description' => 'Raket, bola, net, dan perlengkapan olahraga']
        );

        $elektronik = Category::firstOrCreate(
            ['slug' => 'elektronik'],
            ['name' => 'Elektronik', 'description' => 'Kamera, tripod, lighting, proyektor mini']
        );

        $wisuda = Category::firstOrCreate(
            ['slug' => 'keperluan-wisuda'],
            ['name' => 'Keperluan Wisuda', 'description' => 'Jas, blazer, kebaya, sepatu formal, jas almamater']
        );

        // 3. Contoh Barang Awal
        Item::firstOrCreate(
            ['name' => 'Tenda Dome Kapasitas 4 Orang'],
            [
                'category_id' => $camping->id,
                'description' => 'Tenda double layer tahan hujan, cocok untuk naik gunung atau kemah organisasi.',
                'price_per_day' => 45000,
                'deposit' => 100000,
                'status' => 'tersedia',
                'is_student_special' => true,
            ]
        );

        Item::firstOrCreate(
            ['name' => 'Kamera Mirrorless + Lensa Kit'],
            [
                'category_id' => $elektronik->id,
                'description' => 'Kamera siap pakai untuk dokumentasi acara kampus, wisuda, atau konten.',
                'price_per_day' => 120000,
                'deposit' => 300000,
                'status' => 'tersedia',
                'is_student_special' => false,
            ]
        );

        Item::firstOrCreate(
            ['name' => 'Set Jas Formal & Dasi'],
            [
                'category_id' => $wisuda->id,
                'description' => 'Jas bahan premium warna hitam, cocok untuk sidang skripsi dan wisuda.',
                'price_per_day' => 60000,
                'deposit' => 100000,
                'status' => 'tersedia',
                'is_student_special' => true,
            ]
        );
    }
}