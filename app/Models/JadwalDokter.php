<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalDokter extends Model
{
    protected $fillable = [
        'dokter_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kuota_pasien',
        'status_aktif'
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    // Relasi dengan dokter
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }
}
