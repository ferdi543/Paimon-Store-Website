<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Model game gacha yang dilayani di toko beserta daftar layanannya.
 */
class Game extends Model
{
    protected $fillable = [
        'nama_game',
        'slug',
        'developer',
        'deskripsi',
        'gambar',
        'icon',
        'theme',
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * URL gambar game (mendukung URL eksternal maupun file lokal di storage/public).
     */
    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        // File bawaan proyek di public/img (mis. img/games/xxx.webp); selain itu hasil upload di storage/public.
        return Str::startsWith($this->gambar, 'img/')
            ? asset($this->gambar)
            : asset('storage/'.$this->gambar);
    }
}
