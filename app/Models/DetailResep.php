<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailResep extends Model
{
    protected $fillable = [
        'resep_id',
        'nama_obat',
        'dosis',
        'satuan',
        'jumlah',
        'aturan_pakai',
        'harga'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    // Relasi dengan resep
    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class);
    }
}
