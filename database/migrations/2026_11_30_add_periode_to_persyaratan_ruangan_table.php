<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('persyaratan_ruangan', function (Blueprint $table) {
            $table->dropUnique(['nama_ruangan']);
            $table->unsignedBigInteger('alat_id')->nullable()->after('nama_ruangan');
            $table->date('tanggal_kalibrasi')->nullable()->after('alat_id');
            $table->date('tanggal_expired')->nullable()->after('tanggal_kalibrasi');
            $table->unique(['nama_ruangan', 'alat_id', 'tanggal_kalibrasi'], 'persyaratan_periode_unique');
        });
    }

    public function down(): void
    {
        Schema::table('persyaratan_ruangan', function (Blueprint $table) {
            $table->dropUnique('persyaratan_periode_unique');
            $table->dropColumn(['alat_id', 'tanggal_kalibrasi', 'tanggal_expired']);
        });
    }
};