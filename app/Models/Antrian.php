<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Antrian extends Model
{
    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'no_antrian',
        'tanggal',
        'status',
        'loket',
        'waktu_dipanggil',
        'waktu_selesai',
        'keluhan'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_dipanggil' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    // Relasi dengan pasien
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    // Relasi dengan dokter
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    // Relasi dengan rekam medis
    public function rekamMedis(): HasOne
    {
        return $this->hasOne(RekamMedis::class);
    }

    // Relasi dengan resep
    public function resep(): HasOne
    {
        return $this->hasOne(Resep::class);
    }

    // Scope untuk antrian hari ini
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', today());
    }

    // Scope untuk status tertentu
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
