<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('delivery_method'); // ambil_sendiri, diantar, gosend
            $table->text('delivery_address')->nullable();
            $table->boolean('contract_agreed')->default(false);
            $table->integer('base_price'); // Harga total sebelum diskon
            $table->integer('discount_amount')->default(0); // Potongan diskon mahasiswa
            $table->integer('deposit_amount'); // Deposit yang ditahan
            $table->integer('shipping_cost')->default(0); // Ongkir
            $table->integer('total_price'); // Total akhir yang dibayar
            $table->integer('dp_amount')->default(0); // Nominal DP
            $table->integer('fine_amount')->default(0); // Denda keterlambatan/kerusakan
            $table->string('status')->default('menunggu_persetujuan'); 
            // Status: menunggu_persetujuan, disetujui, ditolak, sedang_disewa, selesai
            $table->text('rejection_reason')->nullable();
            $table->string('photo_before')->nullable(); // Foto kondisi sebelum sewa
            $table->string('photo_after')->nullable(); // Foto kondisi sesudah sewa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};