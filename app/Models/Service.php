<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model layanan joki unik milik masing-masing game.
 */
class Service extends Model
{
    protected $fillable = [
        'game_id',
        'kategori',
        'nama_layanan',
        'harga',
        'estimasi_hari',
        'estimasi_jam',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'estimasi_hari' => 'integer',
            'estimasi_jam' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
