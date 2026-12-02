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

        if (!Schema::hasColumn('logbook_peminjaman', 'tanggal_kembali')) {
            Schema::table('logbook_peminjaman', function (Blueprint $table) {
                $col = $table->date('tanggal_kembali')->nullable();
                if (Schema::hasColumn('logbook_peminjaman', 'tanggal')) {
                    $col->after('tanggal');
                }
            });
        }

        if (!Schema::hasColumn('logbook_peminjaman', 'rencana_kembali')) {
            Schema::table('logbook_peminjaman', function (Blueprint $table) {
                $col = $table->date('rencana_kembali')->nullable();
                if (Schema::hasColumn('logbook_peminjaman', 'tanggal')) {
                    $col->after('tanggal');
                }
            });

            if (Schema::hasColumn('logbook_peminjaman', 'status')) {
                DB::table('logbook_peminjaman')
                    ->where('status', '!=', 'dikembalikan')
                    ->whereNotNull('tanggal_kembali')
                    ->update([
                        'rencana_kembali' => DB::raw('tanggal_kembali'),
                        'tanggal_kembali' => null,
                    ]);
            }
        }
    }

    public function down(): void
    {
    }
};