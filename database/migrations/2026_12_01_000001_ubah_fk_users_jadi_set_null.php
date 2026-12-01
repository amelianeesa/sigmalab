<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $relasi = [
        ['audit_log', 'user_id', 'audit_log_user_id_foreign'],
        ['data_penetapan_target', 'analis_id', 'data_penetapan_target_analis_id_foreign'],
        ['hasil_uji', 'diinput_oleh', 'hasil_uji_diinput_oleh_foreign'],
        ['kegiatan', 'dibuat_oleh', 'kegiatan_dibuat_oleh_foreign'],
        ['laporan_stok_bulanan', 'disiapkan_oleh', 'laporan_stok_bulanan_disiapkan_oleh_foreign'],
        ['logbook_peminjaman', 'dibuat_oleh', 'logbook_peminjaman_dibuat_oleh_foreign'],
        ['logbook_peminjaman', 'disetujui_oleh', 'logbook_peminjaman_disetujui_oleh_foreign'],
        ['peminjaman', 'disetujui_oleh', 'peminjaman_disetujui_oleh_foreign'],
        ['peminjaman', 'peminjam_id', 'peminjaman_peminjam_id_foreign'],
        ['permintaan_pengadaan', 'diajukan_oleh', 'permintaan_pengadaan_diajukan_oleh_foreign'],
        ['riwayat_perbaikan_alat', 'dilaporkan_oleh', 'riwayat_perbaikan_alat_dilaporkan_oleh_foreign'],
        ['riwayat_perbaikan_alat', 'diverifikasi_oleh', 'riwayat_perbaikan_alat_diverifikasi_oleh_foreign'],
        ['riwayat_tindak_lanjut', 'ditindaklanjuti_oleh', 'riwayat_tindak_lanjut_ditindaklanjuti_oleh_foreign'],
        ['sampel_inhouse', 'dibuat_oleh', 'sampel_inhouse_dibuat_oleh_foreign'],
        ['sampel_inhouse', 'dipreparasi_oleh', 'sampel_inhouse_dipreparasi_oleh_foreign'],
    ];

    private function lepasForeignKey(string $tabel, string $kolom): void
    {
        $daftar = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->selectRaw('CONSTRAINT_NAME as nama')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $tabel)
            ->where('COLUMN_NAME', $kolom)
            ->where('REFERENCED_TABLE_NAME', 'users')
            ->pluck('nama');

        foreach ($daftar as $nama) {
            DB::statement("ALTER TABLE `{$tabel}` DROP FOREIGN KEY `{$nama}`");
        }
    }

    public function up(): void
    {
        foreach ($this->relasi as [$tabel, $kolom, $nama]) {
            if (!Schema::hasTable($tabel) || !Schema::hasColumn($tabel, $kolom)) {
                continue;
            }

            $this->lepasForeignKey($tabel, $kolom);

            DB::statement("ALTER TABLE `{$tabel}` MODIFY `{$kolom}` BIGINT UNSIGNED NULL");
            DB::statement("ALTER TABLE `{$tabel}` ADD CONSTRAINT `{$nama}` FOREIGN KEY (`{$kolom}`) REFERENCES `users` (`users_id`) ON DELETE SET NULL");
        }
    }

    public function down(): void
    {
        foreach ($this->relasi as [$tabel, $kolom, $nama]) {
            if (!Schema::hasTable($tabel) || !Schema::hasColumn($tabel, $kolom)) {
                continue;
            }

            $this->lepasForeignKey($tabel, $kolom);

            DB::statement("ALTER TABLE `{$tabel}` ADD CONSTRAINT `{$nama}` FOREIGN KEY (`{$kolom}`) REFERENCES `users` (`users_id`)");
        }
    }
};