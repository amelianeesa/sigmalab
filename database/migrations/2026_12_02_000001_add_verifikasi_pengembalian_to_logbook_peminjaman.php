<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('logbook_peminjaman')) {
            return;
        }

        Schema::table('logbook_peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('logbook_peminjaman', 'kondisi_kembali')) {
                $col = $table->string('kondisi_kembali', 15)->nullable();
                if (Schema::hasColumn('logbook_peminjaman', 'tanggal_kembali')) {
                    $col->after('tanggal_kembali');
                }
            }

            if (!Schema::hasColumn('logbook_peminjaman', 'catatan_kembali')) {
                $col = $table->string('catatan_kembali', 500)->nullable();
                if (Schema::hasColumn('logbook_peminjaman', 'kondisi_kembali')) {
                    $col->after('kondisi_kembali');
                }
            }

            if (!Schema::hasColumn('logbook_peminjaman', 'diverifikasi_oleh')) {
                $col = $table->unsignedBigInteger('diverifikasi_oleh')->nullable();
                if (Schema::hasColumn('logbook_peminjaman', 'dikoreksi_pada')) {
                    $col->after('dikoreksi_pada');
                }
            }

            if (!Schema::hasColumn('logbook_peminjaman', 'diverifikasi_pada')) {
                $col = $table->timestamp('diverifikasi_pada')->nullable();
                if (Schema::hasColumn('logbook_peminjaman', 'diverifikasi_oleh')) {
                    $col->after('diverifikasi_oleh');
                }
            }
        });

        if (
            Schema::hasTable('users') &&
            Schema::hasColumn('logbook_peminjaman', 'diverifikasi_oleh')
        ) {
            try {
                Schema::table('logbook_peminjaman', function (Blueprint $table) {
                    $table->foreign('diverifikasi_oleh')
                        ->references('users_id')
                        ->on('users')
                        ->nullOnDelete();
                });
            } catch (\Throwable $e) {
                // Abaikan jika foreign key sudah ada
            }
        }

        if (
            Schema::hasColumn('logbook_peminjaman', 'status') &&
            Schema::hasColumn('logbook_peminjaman', 'dikoreksi_pada') &&
            Schema::hasColumn('logbook_peminjaman', 'diverifikasi_pada')
        ) {
            DB::table('logbook_peminjaman')
                ->where('status', 'dikembalikan')
                ->whereNotNull('dikoreksi_pada')
                ->update(['diverifikasi_pada' => DB::raw('dikoreksi_pada')]);
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('logbook_peminjaman')) {
            return;
        }

        try {
            Schema::table('logbook_peminjaman', function (Blueprint $table) {
                $table->dropForeign(['diverifikasi_oleh']);
            });
        } catch (\Throwable $e) {
            // Abaikan jika foreign key tidak ada
        }

        $columns = array_filter(
            ['kondisi_kembali', 'catatan_kembali', 'diverifikasi_oleh', 'diverifikasi_pada'],
            fn ($col) => Schema::hasColumn('logbook_peminjaman', $col)
        );

        if (!empty($columns)) {
            Schema::table('logbook_peminjaman', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};