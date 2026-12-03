<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->foreignId('event_id')->nullable()->after('item_id')->constrained()->nullOnDelete();
            $table->integer('distance_km')->default(0)->after('delivery_method');
            $table->string('payment_method')->default('qris')->after('dp_amount'); // qris atau transfer
            $table->string('payment_proof')->nullable()->after('payment_method'); // bukti bayar
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropColumn(['event_id', 'distance_km', 'payment_method', 'payment_proof']);
        });
    }
};