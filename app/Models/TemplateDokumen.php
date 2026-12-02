<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateDokumen extends Model
{
    protected $table = 'template_dokumen';

    protected $fillable = ['jenis', 'nama_asli', 'path', 'ukuran', 'aktif', 'diunggah_oleh'];

    protected $casts = ['aktif' => 'boolean'];

    public function pengunggah()
    {
        return $this->belongsTo(User::class, 'diunggah_oleh', 'users_id');
    }

    /** Template yang sedang dipakai untuk jenis tertentu (null = belum pernah diganti, pakai bawaan). */
    public static function aktif(string $jenis = 'cv'): ?self
    {
        return static::where('jenis', $jenis)->where('aktif', true)->latest('id')->first();
    }
}