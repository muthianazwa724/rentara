<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('price_per_day'); // Harga sewa per hari
            $table->integer('deposit'); // Nominal jaminan
            $table->string('status')->default('tersedia'); // tersedia, disewa, perawatan, rusak
            $table->integer('rent_count')->default(0); // Menghitung kapan waktunya perawatan
            $table->string('qr_code')->nullable();
            $table->boolean('is_student_special')->default(false); // Penanda barang khas mahasiswa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};