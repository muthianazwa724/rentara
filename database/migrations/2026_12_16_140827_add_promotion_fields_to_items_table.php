<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('promotion_status')->default('none')->after('status'); // none, menunggu, aktif, ditolak
            $table->string('promotion_proof')->nullable()->after('promotion_status');
            $table->timestamp('promoted_until')->nullable()->after('promotion_proof');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['promotion_status', 'promotion_proof', 'promoted_until']);
        });
    }
};