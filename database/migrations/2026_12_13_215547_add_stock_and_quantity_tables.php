<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->integer('stock')->default(1)->after('price_per_day');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->integer('quantity')->default(1)->after('item_id');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('stock');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('quantity');
        });
    }
};