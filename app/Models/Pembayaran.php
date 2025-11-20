<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $fillable = [
        'resep_id',
        'no_transaksi',
        'jenis_pembayaran',
        'total_biaya',
        'status',
        'metode_pembayaran',
        'catatan',
        'waktu_bayar',
        'midtrans_transaction_id',
        'midtrans_order_id',
        'midtrans_response'
    ];

    protected $casts = [
        'total_biaya' => 'decimal:2',
        'waktu_bayar' => 'datetime',
    ];

    // Relasi dengan resep
    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class);
    }

    // Boot method untuk generate nomor transaksi
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($pembayaran) {
            if (empty($pembayaran->no_transaksi)) {
                $pembayaran->no_transaksi = 'TXN' . date('Ymd') . str_pad(Pembayaran::count() + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}
