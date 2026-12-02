<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Verifikasi pengembalian alat oleh Koordinator (workspace Non-Lab).
 * - kondisi_kembali  : baik | rusak | perbaikan (diisi Koordinator saat verifikasi)
 * - catatan_kembali  : wajib bila kondisi bukan baik
 * - diverifikasi_*   : penanda baris sudah diverifikasi; setelah terisi, baris terkunci
 *
 * Status tetap memakai 'dikembalikan'. Dikembalikan + diverifikasi_pada NULL = menunggu verifikasi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logbook_peminjaman', function (Blueprint $table) {
            $table->string('kondisi_kembali', 15)->nullable()->after('tanggal_kembali');
            $table->string('catatan_kembali', 500)->nullable()->after('kondisi_kembali');
            $table->unsignedBigInteger('diverifikasi_oleh')->nullable()->after('dikoreksi_pada');
            $table->timestamp('diverifikasi_pada')->nullable()->after('diverifikasi_oleh');

            $table->foreign('diverifikasi_oleh')->references('users_id')->on('users')->nullOnDelete();
        });

        // Baris lama yang sudah pernah dikoreksi Koordinator dianggap sudah diverifikasi (kondisi tidak diketahui).
        // Baris dikembalikan lain dibiarkan "menunggu verifikasi" supaya Koordinator bisa melengkapinya.
        DB::table('logbook_peminjaman')
            ->where('status', 'dikembalikan')
            ->whereNotNull('dikoreksi_pada')
            ->update(['diverifikasi_pada' => DB::raw('dikoreksi_pada')]);
    }

    public function down(): void
    {
        Schema::table('logbook_peminjaman', function (Blueprint $table) {
            $table->dropForeign(['diverifikasi_oleh']);
            $table->dropColumn(['kondisi_kembali', 'catatan_kembali', 'diverifikasi_oleh', 'diverifikasi_pada']);
        });
    }
};