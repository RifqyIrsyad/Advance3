<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'spesialisasi',
        'no_sip',
        'no_telepon',
        'alamat',
        'status_aktif'
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    // Relasi dengan user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan jadwal
    public function jadwals(): HasMany
    {
        return $this->hasMany(JadwalDokter::class);
    }

    // Relasi dengan antrian
    public function antrians(): HasMany
    {
        return $this->hasMany(Antrian::class);
    }

    // Relasi dengan rekam medis
    public function rekamMedis(): HasMany
    {
        return $this->hasMany(RekamMedis::class);
    }

    // Relasi dengan resep
    public function reseps(): HasMany
    {
        return $this->hasMany(Resep::class);
    }
}
