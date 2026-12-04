<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model penjoki (booster) untuk melacak status ketersediaan: kosong, sibuk, atau offline.
 */
class Booster extends Model
{
    protected $fillable = [
        'nama',
        'status',
        'catatan',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function activeOrder(): HasOne
    {
        return $this->hasOne(Order::class)
            ->where('status', 'dikerjakan')
            ->latestOfMany();
    }

    public function isAvailable(): bool
    {
        return $this->status === 'kosong';
    }

    public function isBusy(): bool
    {
        return $this->status === 'sibuk';
    }
}
