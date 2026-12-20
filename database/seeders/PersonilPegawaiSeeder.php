<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonilPegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['07915', 'Ipmawan Hidayatullah', 'Kepala Cabang Cilacap', null, 'NON_LAB'],
            ['15447', 'Denny Dharminto', 'Kabid PDO', null, 'NON_LAB'],
            ['19080', 'Irfan Hadi Kurniawan', 'Kabid Dukungan Bisnis', null, 'NON_LAB'],
            ['14897', 'Kunta Yudhistira', 'PDO', null, 'NON_LAB'],
            ['05277', 'Djoko Utomo', 'DUKBIS', null, 'NON_LAB'],
            ['99.73.06525', 'Surajiman', 'KOORDINATOR INSPEKSI', null, 'NON_LAB'],
            ['07.71.07905', 'Bhumi Hardianto', 'Kabid Inspeksi & Pengujian', null, 'NON_LAB'],
            ['11.82.09440', 'Muh. Nurul Amin', 'DUKBIS', null, 'NON_LAB'],
            ['15326', 'Riski Dwi Irawan', 'AEBT', null, 'NON_LAB'],
            ['16746', 'Amin Sugeng P', 'AEBT', null, 'NON_LAB'],
            ['16747', 'Agus Hendriawan', 'DUKBIS', null, 'NON_LAB'],
            ['18079', 'Dhani Hapsari', 'QSHE', null, 'NON_LAB'],
            ['18080', 'Ari Setiawan', 'AEBT', null, 'NON_LAB'],
            ['18081', 'Puspo Satrio Nugroho', 'AEBT', null, 'NON_LAB'],
            ['18082', 'Alif Yusril Ihza', 'AEBT', null, 'NON_LAB'],
            ['18627', 'Vidhi R.A. Pangestu', 'BATUBARA', 'analist', 'LAB'],
            ['19045', 'Rumkit Tubarkah', 'HMPM', null, 'NON_LAB'],
            ['19044', 'Alan Priambodo', 'DUKBIS', null, 'NON_LAB'],
            ['20467', 'Syabani Rais', 'PIK', null, 'NON_LAB'],
            ['21790', 'Krisnanda Eka Trisnayudha', 'KOORDINATOR INSPEKSI', null, 'NON_LAB'],
            ['21927', 'Romi Irawan', 'HMPM', null, 'NON_LAB'],
            ['17994', 'Gati Prasetyo', 'KOORDINATOR INSPEKSI', null, 'NON_LAB'],
            ['22470', 'Aprilia Intan Saputri', 'BATUBARA', 'analist', 'LAB'],
            ['22662', 'Annisa Permata Dinda', 'BATUBARA', 'analist', 'LAB'],
            ['17298', 'April Yanto Wibowo', 'BATUBARA', null, 'NON_LAB'],
            ['20874', 'Lifia Dhiya Aini', 'ADMINISTRASI OFFICER', null, 'NON_LAB'],
        ];

        foreach ($data as [$noInduk, $nama, $divisi, $kategori, $workspace]) {
            $sudahAda = DB::table('personil')->where('no_induk', $noInduk)->exists();

            if ($sudahAda) {
                continue;
            }

            DB::table('personil')->insert([
                'no_induk' => $noInduk,
                'nama' => $nama,
                'jabatan' => $divisi,
                'kategori_personil' => $kategori,
                'unit_kerja' => 'CABANG CILACAP',
                'status_aktif' => 1,
                'workspace' => $workspace,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}