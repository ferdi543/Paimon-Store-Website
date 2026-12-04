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
    /**
     * Label status yang tampil ke admin & customer (satu sumber supaya semua halaman konsisten).
     * 'paid' ditampilkan sebagai "Dibayar"; 'expired' adalah status turunan dari unpaid yang lewat batas bayar.
     */
    public const STATUS_LABELS = [
        'unpaid' => 'Pending',
        'paid' => 'Dibayar',
        'antrian' => 'Antrian',
        'dikerjakan' => 'Dikerjakan',
        'selesai' => 'Selesai',
        'expired' => 'Kedaluwarsa',
    ];

    /** Kelas badge CSS (public/assets/style.css) untuk tiap status. */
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

    /**
     * Status efektif pesanan untuk tampilan customer/admin (unpaid | paid | antrian | dikerjakan | selesai | expired).
     */
    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === 'unpaid' && $this->expires_at?->isPast()) {
            return 'expired';
        }

        return $this->status;
    }

    /**
     * Label status efektif, mis. "Dibayar" atau "Dikerjakan".
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->effective_status] ?? ucfirst($this->effective_status);
    }

    /**
     * Kelas badge CSS untuk status efektif.
     */
    public function getStatusBadgeAttribute(): string
    {
        return self::STATUS_BADGES[$this->effective_status] ?? 'bg-secondary';
    }

    /**
     * Invoice yang disamarkan untuk tampilan publik, mis. "PS-****EF5".
     */
    public function getMaskedInvoiceAttribute(): string
    {
        $invoice = (string) $this->invoice;

        return mb_strlen($invoice) <= 6
            ? str_repeat('*', mb_strlen($invoice))
            : mb_substr($invoice, 0, 3).'****'.mb_substr($invoice, -3);
    }

    /**
     * Apakah pembayaran pesanan sudah berhasil (mulai dari status paid ke atas).
     */
    public function isPaid(): bool
    {
        return $this->paid_at !== null
            || in_array($this->status, ['paid', 'antrian', 'dikerjakan', 'selesai'], true);
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->isPaid();
    }

    /**
     * E-Receipt sudah bisa dibuat dan diunduh begitu pembayaran selesai.
     */
    public function getHasReceiptAttribute(): bool
    {
        return $this->isPaid();
    }

    /**
     * Sisa estimasi waktu pengerjaan dalam satuan jam saat pesanan sedang dikerjakan.
     */
    public function getRemainingHoursAttribute(): ?int
    {
        if ($this->status !== 'dikerjakan' || ! $this->estimated_finish_at) {
            return null;
        }

        $secondsLeft = $this->estimated_finish_at->timestamp - now()->timestamp;

        return max(0, (int) ceil($secondsLeft / 3600));
    }

    /**
     * Total detik yang sudah berjalan sejak pesanan mulai dikerjakan.
     */
    public function getElapsedSecondsAttribute(): ?int
    {
        if ($this->status !== 'dikerjakan' || ! $this->started_at) {
            return null;
        }

        return max(0, now()->timestamp - $this->started_at->timestamp);
    }

    /**
     * Total jam berjalan (desimal 2 angka) sejak pengerjaan dimulai.
     */
    public function getElapsedHoursAttribute(): ?float
    {
        $seconds = $this->elapsed_seconds;

        return $seconds === null ? null : round($seconds / 3600, 2);
    }

    /**
     * Label durasi berjalan yang ramah dibaca, mis. "2 jam 15 menit".
     */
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

    /**
     * Daftar kategori joki unik pada pesanan ini.
     *
     * @return list<string>
     */
    public function getCategoriesSummaryAttribute(): array
    {
        return $this->items
            ->map(fn (OrderItem $item) => $item->category_name)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Masking akun game agar identitas akun tampil aman di tab status pengerjaan publik.
     */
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
