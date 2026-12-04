<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{

    public const STATUS_LABELS = [
        'unpaid' => 'Pending',
        'paid' => 'Dibayar',
        'antrian' => 'Antrian',
        'dikerjakan' => 'Dikerjakan',
        'selesai' => 'Selesai',
        'expired' => 'Kedaluwarsa',
    ];

    public const STATUS_BADGES = [
        'unpaid' => 'b-pending',
        'paid' => 'b-dibayar',
        'antrian' => 'b-dibayar',
        'dikerjakan' => 'b-proses',
        'selesai' => 'b-selesai',
        'expired' => 'bg-secondary',
    ];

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
        'paid_at',
        'queued_at',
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
            'paid_at' => 'datetime',
            'queued_at' => 'datetime',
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

    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === 'unpaid' && $this->expires_at?->isPast()) {
            return 'expired';
        }

        return $this->status;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->effective_status] ?? ucfirst($this->effective_status);
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::STATUS_BADGES[$this->effective_status] ?? 'bg-secondary';
    }

    public function getMaskedInvoiceAttribute(): string
    {
        $invoice = (string) $this->invoice;

        return mb_strlen($invoice) <= 6
            ? str_repeat('*', mb_strlen($invoice))
            : mb_substr($invoice, 0, 3).'****'.mb_substr($invoice, -3);
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null
            || in_array($this->status, ['paid', 'antrian', 'dikerjakan', 'selesai'], true);
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->isPaid();
    }

    public function getHasReceiptAttribute(): bool
    {
        return $this->isPaid();
    }

    public function getRemainingHoursAttribute(): ?int
    {
        if ($this->status !== 'dikerjakan' || ! $this->booster_id || ! $this->started_at || ! $this->estimated_finish_at) {
            return null;
        }

        $secondsLeft = $this->estimated_finish_at->timestamp - now()->timestamp;

        return max(0, (int) ceil($secondsLeft / 3600));
    }

    public function getElapsedSecondsAttribute(): ?int
    {
        if ($this->status !== 'dikerjakan' || ! $this->booster_id || ! $this->started_at) {
            return null;
        }

        return max(0, now()->timestamp - $this->started_at->timestamp);
    }

    public function getElapsedHoursAttribute(): ?float
    {
        $seconds = $this->elapsed_seconds;

        return $seconds === null ? null : round($seconds / 3600, 2);
    }

    public function getElapsedLabelAttribute(): ?string
    {
        $seconds = $this->elapsed_seconds;
        if ($seconds === null) {
            return null;
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        return "{$hours} jam {$minutes} menit";
    }

    public function getCategoriesSummaryAttribute(): array
    {
        return $this->items
            ->map(fn (OrderItem $item) => $item->category_name)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function getMaskedAccountAttribute(): string
    {
        $raw = trim((string) $this->account_email);
        if ($raw === '') {
            return 'Akun ***';
        }

        if (str_contains($raw, '@')) {
            [$local, $domain] = explode('@', $raw, 2);
            $prefix = mb_substr($local, 0, min(2, mb_strlen($local)));

            return "{$prefix}***@{$domain}";
        }

        if (mb_strlen($raw) <= 3) {
            return str_repeat('*', mb_strlen($raw));
        }

        return mb_substr($raw, 0, 2).'***'.mb_substr($raw, -1);
    }
}
