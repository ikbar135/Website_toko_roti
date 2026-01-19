<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penjualan extends Model
{
    protected $fillable = [
        'user_id',
        'produk_id',
        'jumlah',
        'total_harga',
        'tanggal_penjualan',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'tanggal_penjualan' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }
}
