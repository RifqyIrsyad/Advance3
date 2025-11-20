<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Resep extends Model
{
    protected $fillable = [
        'antrian_id',
        'dokter_id',
        'no_resep',
        'instruksi_penggunaan',
        'status'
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

    // Relasi dengan detail resep
    public function detailReseps(): HasMany
    {
        return $this->hasMany(DetailResep::class);
    }

    // Relasi dengan pembayaran
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }

    // Boot method untuk generate nomor resep
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($resep) {
            if (empty($resep->no_resep)) {
                $resep->no_resep = 'RSP' . date('Ymd') . str_pad(Resep::count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
