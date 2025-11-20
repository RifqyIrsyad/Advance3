<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekamMedis extends Model
{
    protected $fillable = [
        'antrian_id',
        'dokter_id',
        'keluhan',
        'pemeriksaan_fisik',
        'diagnosa',
        'tindakan',
        'catatan_dokter',
        'berat_badan',
        'tinggi_badan',
        'tekanan_darah_sistol',
        'tekanan_darah_diastol',
        'suhu_tubuh',
        'denyut_nadi'
    ];

    protected $casts = [
        'berat_badan' => 'decimal:2',
        'tinggi_badan' => 'decimal:2',
    ];

    // Relasi dengan antrian
    public function antrian(): BelongsTo
    {
        return $this->belongsTo(Antrian::class);
    }

    // Relasi dengan dokter
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }
}
