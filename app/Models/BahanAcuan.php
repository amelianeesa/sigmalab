<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class BahanAcuan extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'bahan_acuan';
    protected $primaryKey = 'bahan_acuan_id';

    protected $fillable = [
        'barang_id',
        'nomor_lot',
        'kuantitas_awal',
        'tgl_pemakaian',
        'tgl_kedaluwarsa',
        'persyaratan_penyimpanan',
        'lokasi_penyimpanan',
        'dibuat_oleh',
    ];

    protected $casts = [
        'tgl_pemakaian' => 'date',
        'tgl_kedaluwarsa' => 'date',
        'kuantitas_awal' => 'float',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'barang_id')->withTrashed();
    }

    public function pemeriksaan()
    {
        return $this->hasMany(BahanAcuanPemeriksaan::class, 'bahan_acuan_id', 'bahan_acuan_id');
    }

    public function penggunaan()
    {
        return $this->hasMany(BahanAcuanPenggunaan::class, 'bahan_acuan_id', 'bahan_acuan_id');
    }

    public function getStokSekarangAttribute(): ?float
    {
        if (!$this->barang) {
            return null;
        }

        return round(
            (float) $this->barang->saldo_awal + (float) $this->barang->penerimaan - (float) $this->barang->pengeluaran,
            4
        );
    }

    public function getStokTampilAttribute(): string
    {
        $stok = $this->stok_sekarang;

        if ($stok === null) {
            return '-';
        }

        $teks = rtrim(rtrim(number_format($stok, 4, ',', '.'), '0'), ',');

        return $teks . ' ' . ($this->barang->satuan ?? '');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $eventName) => "Form bahan acuan telah di-{$eventName}");
    }
}