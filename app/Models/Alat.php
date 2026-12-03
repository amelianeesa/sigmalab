<?php

namespace App\Models;

use App\Models\Concerns\LogsStandardActivity;
use App\Models\Concerns\BelongsToWorkspace;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\RiwayatKalibrasi;
use App\Models\KegiatanAlat;
use App\Models\ItemPemeliharaan;
use App\Models\RiwayatPerbaikanAlat;
use App\Models\EvaluasiKalibrasi;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Alat extends BaseModel
{
    use SoftDeletes;
    use HasFactory, LogsActivity, BelongsToWorkspace;

    protected $table = 'alat';

    protected $fillable = [
        'kode_alat',
        'no_inventaris',
        'nama_alat',
        'merk_tipe',
        'no_seri',
        'warna',
        'ukuran',
        'kondisi_barang',
        'status_barang',
        'unit_kerja_pemilik',
        'qr_dicetak_pada',
        'parent_id',
        'dapat_dipinjam',
    ];

    protected $casts = [
        'dapat_dipinjam' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(Alat::class, 'parent_id', 'alat_id');
    }

    public function subAlat()
    {
        return $this->hasMany(Alat::class, 'parent_id', 'alat_id');
    }

    public function riwayatKalibrasi()
    {
        return $this->hasMany(RiwayatKalibrasi::class, 'alat_id', 'alat_id');
    }

    public function kegiatanAlat()
    {
        return $this->hasMany(KegiatanAlat::class, 'alat_id', 'alat_id');
    }

    // public function kategoriAlat()
    // {
    //     return $this->belongsTo(KategoriAlat::class, 'kategori_alat_id', 'kategori_alat_id');
    // }

    public function itemPemeliharaan()
    {
        return $this->hasMany(ItemPemeliharaan::class, 'alat_id', 'alat_id');
    }

    public function riwayatPerbaikan()
    {
        return $this->hasMany(RiwayatPerbaikanAlat::class, 'alat_id', 'alat_id');
    }
    public function evaluasiKalibrasi()
    {
        return $this->hasMany(EvaluasiKalibrasi::class, 'alat_id', 'alat_id');
    }

    // ------------------------------------------------------------------
    // Kelayakan kalibrasi untuk peminjaman (sumber tunggal, dipakai
    // index/show/store/approve di LogbookController dan view peminjaman).
    // ------------------------------------------------------------------

    public const KELAYAKAN_LAYAK = 'layak';
    public const KELAYAKAN_LAYAK_KOREKSI = 'layak_koreksi';
    public const KELAYAKAN_TIDAK_LAYAK = 'tidak_layak';
    public const KELAYAKAN_BELUM = 'belum_dievaluasi';

    /**
     * Kebijakan alat yang belum pernah dievaluasi kalibrasinya.
     * false = tetap boleh dipinjam selama kondisinya baik (ditandai "Belum dievaluasi", bukan "Layak").
     * Ubah ke true bila kelak evaluasi wajib sebelum alat bisa dipinjam.
     */
    public const BLOKIR_JIKA_BELUM_DIEVALUASI = false;

    /**
     * Evaluasi kalibrasi terbaru per alat: tanggal_evaluasi terbesar, lalu evaluasi_id terbesar
     * bila tanggalnya sama. Evaluasi yang sudah dihapus (soft delete) tidak ikut dihitung;
     * evaluasi yang hanya diarsipkan tetap dihitung agar arsip tidak membuka alat "Tidak Layak".
     */
    public function evaluasiKalibrasiTerbaru()
    {
        // Sengaja tidak memakai ofMany(): BaseModel menimpa primaryKey menjadi "<tabel>_id"
        // (evaluasi_kalibrasi_id), padahal kolom aslinya evaluasi_id, sehingga ofMany() membentuk SQL yang salah.
        return $this->hasOne(EvaluasiKalibrasi::class, 'alat_id', 'alat_id')
            ->whereRaw('evaluasi_kalibrasi.evaluasi_id = (
                select e2.evaluasi_id from evaluasi_kalibrasi as e2
                where e2.alat_id = evaluasi_kalibrasi.alat_id and e2.deleted_at is null
                order by e2.tanggal_evaluasi desc, e2.evaluasi_id desc
                limit 1
            )');
    }

    /**
     * Status kelayakan kalibrasi berdasarkan evaluasi terbaru.
     * Nilai keputusan yang tidak dikenali (mis. data lama) diperlakukan sebagai belum dievaluasi,
     * tidak pernah dianggap Layak.
     *
     * @return array{status:string,boleh_dipinjam:bool,label:string,pesan:string,tanggal:?\Illuminate\Support\Carbon,keputusan:?string}
     */
    public function kelayakanKalibrasi(): array
    {
        $evaluasi = $this->evaluasiKalibrasiTerbaru;
        $keputusan = $evaluasi ? trim((string) $evaluasi->keputusan) : null;
        $kunci = $keputusan !== null ? mb_strtolower($keputusan) : null;

        $status = match (true) {
            $kunci === 'tidak layak' => self::KELAYAKAN_TIDAK_LAYAK,
            $kunci === 'layak' => self::KELAYAKAN_LAYAK,
            $kunci !== null && str_starts_with($kunci, 'layak dengan') => self::KELAYAKAN_LAYAK_KOREKSI,
            default => self::KELAYAKAN_BELUM,
        };

        $tanggal = $status === self::KELAYAKAN_BELUM ? null : $evaluasi?->tanggal_evaluasi;
        $tglTeks = $tanggal ? ' (' . $tanggal->format('d M Y') . ')' : '';

        [$label, $pesan, $boleh] = match ($status) {
            self::KELAYAKAN_LAYAK => [
                'Kalibrasi: Layak',
                "Hasil evaluasi kalibrasi terakhir{$tglTeks}: Layak. Alat dapat dipinjam.",
                true,
            ],
            self::KELAYAKAN_LAYAK_KOREKSI => [
                'Kalibrasi: Layak (faktor koreksi)',
                "Hasil evaluasi kalibrasi terakhir{$tglTeks}: Layak dengan penambahan faktor koreksi. Alat dapat dipinjam, gunakan faktor koreksi sesuai sertifikat kalibrasi.",
                true,
            ],
            self::KELAYAKAN_TIDAK_LAYAK => [
                'Kalibrasi: Tidak Layak',
                "Alat ini tidak dapat dipinjam karena hasil evaluasi kalibrasinya Tidak Layak{$tglTeks}.",
                false,
            ],
            default => [
                'Kalibrasi: Belum dievaluasi',
                self::BLOKIR_JIKA_BELUM_DIEVALUASI
                    ? 'Alat ini belum memiliki hasil evaluasi kalibrasi sehingga belum dapat dipinjam.'
                    : 'Alat ini belum memiliki hasil evaluasi kalibrasi. Alat tetap dapat dipinjam selama kondisinya baik.',
                ! self::BLOKIR_JIKA_BELUM_DIEVALUASI,
            ],
        };

        return [
            'status' => $status,
            'boleh_dipinjam' => $boleh,
            'label' => $label,
            'pesan' => $pesan,
            'tanggal' => $tanggal,
            'keputusan' => $keputusan,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "Data alat telah di-{$eventName}");
    }
}
