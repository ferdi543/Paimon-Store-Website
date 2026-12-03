<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model pesanan joki lengkap dengan durasi pengerjaan dalam satuan jam.
 */
class Order extends Model
{
    protected $fillable = [
        'invoice',
        'user_id',
        'game_id',
        'booster_id',
        'login_via',
        'account_email',
        'account_password',
        'server',
        'catatan',
        'whatsapp',
        'metode_bayar',
        'subtotal',
        'biaya',
        'total',
        'total_estimasi_jam',
        'status',
        'expires_at',
        'started_at',
        'estimated_finish_at',
        'completed_at',
    ];

    protected $hidden = [
        'account_password',
    ];

    protected function casts(): array
    {
        return [
            'account_password' => 'encrypted',
            'subtotal' => 'integer',
            'biaya' => 'integer',
            'total' => 'integer',
            'total_estimasi_jam' => 'integer',
            'expires_at' => 'datetime',
            'started_at' => 'datetime',
            'estimated_finish_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function booster(): BelongsTo
    {
        return $this->belongsTo(Booster::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Status efektif pesanan untuk tampilan customer/admin (unpaid | proses | selesai | expired).
     */
    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === 'unpaid' && $this->expires_at?->isPast()) {
            return 'expired';
        }

        return $this->status;
    }

    /**
     * Sisa estimasi waktu pengerjaan dalam satuan jam saat pesanan sedang diproses.
     */
    public function getRemainingHoursAttribute(): ?int
    {
        if ($this->status !== 'proses' || ! $this->estimated_finish_at) {
            return null;
        }

        $minutesLeft = now()->diffInMinutes($this->estimated_finish_at, false);

        return max(0, (int) ceil($minutesLeft / 60));
    }
}
