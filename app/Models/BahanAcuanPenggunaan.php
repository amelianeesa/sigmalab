<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class BahanAcuanPenggunaan extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'bahan_acuan_penggunaan';
    protected $primaryKey = 'penggunaan_id';

    protected $fillable = [
        'bahan_acuan_id',
        'tanggal_pemakaian',
        'jumlah_digunakan',
        'sisa_bahan',
        'petugas_id',
    ];

    protected $casts = [
        'tanggal_pemakaian' => 'date',
        'jumlah_digunakan' => 'float',
        'sisa_bahan' => 'float',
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
            ->setDescriptionForEvent(fn (string $eventName) => "Historical penggunaan bahan acuan telah di-{$eventName}");
    }
}