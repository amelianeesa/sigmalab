<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class BahanAcuanPemeriksaan extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'bahan_acuan_pemeriksaan';
    protected $primaryKey = 'pemeriksaan_id';

    protected $fillable = [
        'bahan_acuan_id',
        'tanggal_pemeriksaan',
        'kondisi_aktual',
        'status_kesesuaian',
        'tindak_lanjut',
        'petugas_id',
        'petugas_nama',
    ];

    protected $casts = [
        'tanggal_pemeriksaan' => 'date',
    ];

    public function bahanAcuan()
    {
        return $this->belongsTo(BahanAcuan::class, 'bahan_acuan_id', 'bahan_acuan_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $eventName) => "Pemeriksaan kondisi penyimpanan bahan acuan telah di-{$eventName}");
    }
}