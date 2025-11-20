<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    protected $fillable = [
        'no_rekam_medis',
        'nama',
        'alamat',
        'tanggal_lahir',
        'nik',
        'no_bpjs',
        'jenis_kelamin',
        'no_telepon'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relasi dengan antrian
    public function antrians(): HasMany
    {
        return $this->hasMany(Antrian::class);
    }

    // Accessor untuk umur
    public function getUmurAttribute()
    {
        return (int) $this->tanggal_lahir->age;
    }

    // Boot method untuk generate nomor rekam medis
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($pasien) {
            if (empty($pasien->no_rekam_medis)) {
                $pasien->no_rekam_medis = 'RM' . date('Y') . str_pad(Pasien::count() + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}
