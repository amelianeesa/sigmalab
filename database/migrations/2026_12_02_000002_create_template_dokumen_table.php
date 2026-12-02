<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Template dokumen yang bisa diganti dari aplikasi (saat ini: template CV personil).
 * Versi lama tetap disimpan sebagai riwayat; yang dipakai adalah baris dengan aktif = true.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_dokumen', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 30)->default('cv');
            $table->string('nama_asli', 255);
            $table->string('path', 255);
            $table->unsignedInteger('ukuran')->default(0);
            $table->boolean('aktif')->default(true);
            $table->unsignedBigInteger('diunggah_oleh')->nullable();
            $table->timestamps();

            $table->index(['jenis', 'aktif']);
            $table->foreign('diunggah_oleh')->references('users_id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_dokumen');
    }
};