<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_acuan', function (Blueprint $table) {
            $table->id('bahan_acuan_id');
            $table->unsignedBigInteger('barang_id');
            $table->string('nomor_lot', 50);
            $table->decimal('kuantitas_awal', 12, 4)->default(0);
            $table->date('tgl_pemakaian')->nullable();
            $table->date('tgl_kedaluwarsa')->nullable();
            $table->text('persyaratan_penyimpanan')->nullable();
            $table->string('lokasi_penyimpanan', 150)->nullable();
            $table->unsignedBigInteger('dibuat_oleh')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('barang_id')->references('barang_id')->on('barang');
        });

        Schema::create('bahan_acuan_pemeriksaan', function (Blueprint $table) {
            $table->id('pemeriksaan_id');
            $table->unsignedBigInteger('bahan_acuan_id');
            $table->date('tanggal_pemeriksaan');
            $table->text('kondisi_aktual');
            $table->enum('status_kesesuaian', ['sesuai', 'tidak_sesuai']);
            $table->text('tindak_lanjut')->nullable();
            $table->unsignedBigInteger('petugas_id')->nullable();
            $table->string('petugas_nama', 100);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('bahan_acuan_id')->references('bahan_acuan_id')->on('bahan_acuan')->cascadeOnDelete();
        });

        Schema::create('bahan_acuan_penggunaan', function (Blueprint $table) {
            $table->id('penggunaan_id');
            $table->unsignedBigInteger('bahan_acuan_id');
            $table->date('tanggal_pemakaian');
            $table->decimal('jumlah_digunakan', 12, 4);
            $table->decimal('sisa_bahan', 12, 4);
            $table->unsignedBigInteger('petugas_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('bahan_acuan_id')->references('bahan_acuan_id')->on('bahan_acuan')->cascadeOnDelete();
        });

        Schema::table('transaksi_barang', function (Blueprint $table) {
            $table->unsignedBigInteger('penggunaan_acuan_id')->nullable()->after('kegiatan_id');
            $table->index('penggunaan_acuan_id');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_barang', function (Blueprint $table) {
            $table->dropIndex(['penggunaan_acuan_id']);
            $table->dropColumn('penggunaan_acuan_id');
        });

        Schema::dropIfExists('bahan_acuan_penggunaan');
        Schema::dropIfExists('bahan_acuan_pemeriksaan');
        Schema::dropIfExists('bahan_acuan');
    }
};