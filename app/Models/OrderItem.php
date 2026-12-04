<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Snapshot item layanan yang dibeli pada sebuah pesanan.
 */
class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'service_id',
        'kategori',
        'nama_layanan',
        'harga',
        'estimasi_jam',
        'qty',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'estimasi_jam' => 'integer',
            'qty' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function getCategoryNameAttribute(): ?string
    {
        return $this->kategori ?: $this->service?->kategori;
    }
}
