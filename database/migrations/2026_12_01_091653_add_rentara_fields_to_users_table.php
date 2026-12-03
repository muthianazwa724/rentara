<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user'); // user atau admin
            $table->string('phone')->nullable();
            $table->string('ktp_name')->nullable();
            $table->string('ktp_photo')->nullable();
            $table->string('ktp_selfie')->nullable();
            $table->string('ktp_status')->default('belum'); // belum, menunggu, terverifikasi, ditolak
            $table->string('krs_photo')->nullable(); // bukti KRS semester aktif
            $table->string('student_status')->default('belum'); // belum, menunggu, terverifikasi, ditolak
            $table->integer('trust_score')->default(100); // skor kepercayaan awal 100
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'phone', 'ktp_name', 'ktp_photo', 'ktp_selfie',
                'ktp_status', 'krs_photo', 'student_status', 'trust_score'
            ]);
        });
    }
};