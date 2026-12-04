<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Service extends Model
{

    private const PERCENT_UNIT = '/\s*\(\s*1\s*%\s*\)\s*$/u';

    protected $fillable = [
        'game_id',
        'kategori',
        'nama_layanan',
        'gambar',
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

    public function isPercentUnit(): bool
    {
        return (bool) preg_match(self::PERCENT_UNIT, (string) $this->nama_layanan);
    }

    public function baseName(): string
    {
        return trim((string) preg_replace(self::PERCENT_UNIT, '', (string) $this->nama_layanan));
    }

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return Str::startsWith($this->gambar, 'img/')
            ? asset($this->gambar)
            : asset('storage/'.$this->gambar);
    }
}
