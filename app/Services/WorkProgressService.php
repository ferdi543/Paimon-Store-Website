<?php

namespace App\Services;

use App\Models\Booster;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class WorkProgressService
{

    public function transitionStatus(Order $order, string $newStatus, ?int $boosterId = null): array
    {
        return DB::transaction(function () use ($order, $newStatus, $boosterId) {
            $previousBoosterId = $order->booster_id;
            $now = now();

            if ($newStatus === 'dikerjakan') {
                if ($boosterId !== null) {
                    $booster = Booster::findOrFail($boosterId);

                    if ($booster->status === 'offline') {
                        return [
                            'order' => $order->fresh(['game', 'booster', 'items.service']),
                            'flash_type' => 'warning',
                            'message' => "Penjoki {$booster->nama} sedang offline dan tidak dapat ditugaskan.",
                        ];
                    }

                    $busyElsewhere = Order::where('booster_id', $booster->id)
                        ->where('id', '!=', $order->id)
                        ->where('status', 'dikerjakan')
                        ->exists();

                    if ($busyElsewhere) {
                        if ($order->status !== 'dikerjakan') {
                            $order->update([
                                'status' => 'antrian',
                                'booster_id' => null,
                                'paid_at' => $order->paid_at ?? $now,
                                'queued_at' => $order->queued_at ?? $now,
                                'started_at' => null,
                                'estimated_finish_at' => null,
                                'completed_at' => null,
                            ]);
                        }

                        return [
                            'order' => $order->fresh(['game', 'booster', 'items.service']),
                            'flash_type' => 'warning',
                            'message' => "Penjoki {$booster->nama} sedang sibuk mengerjakan pesanan lain. Pesanan {$order->invoice} masuk ke Antrian.",
                        ];
                    }
                } else {
                    $booster = ($order->status === 'dikerjakan' && $order->booster)
                        ? $order->booster
                        : Booster::where('status', 'kosong')->orderBy('id')->first();

                    if (! $booster) {
                        $order->update([
                            'status' => 'antrian',
                            'booster_id' => null,
                            'paid_at' => $order->paid_at ?? $now,
                            'queued_at' => $order->queued_at ?? $now,
                            'started_at' => null,
                            'estimated_finish_at' => null,
                            'completed_at' => null,
                        ]);

                        if ($previousBoosterId) {
                            $this->releaseBoosterIfIdle($previousBoosterId, $order->id);
                        }

                        return [
                            'order' => $order->fresh(['game', 'booster', 'items.service']),
                            'flash_type' => 'warning',
                            'message' => "Penjoki sedang penuh! Semua penjoki sedang sibuk. Pesanan {$order->invoice} masuk ke Antrian dan timer belum dijalankan.",
                        ];
                    }
                }

                $startedAt = ($order->status === 'dikerjakan' && $order->started_at) ? $order->started_at : $now;
                $estimatedFinishAt = $order->total_estimasi_jam > 0
                    ? $startedAt->copy()->addHours($order->total_estimasi_jam)
                    : null;

                $order->update([
                    'status' => 'dikerjakan',
                    'booster_id' => $booster->id,
                    'paid_at' => $order->paid_at ?? $now,
                    'queued_at' => $order->queued_at ?? $now,
                    'started_at' => $startedAt,
                    'estimated_finish_at' => $estimatedFinishAt,
                    'completed_at' => null,
                ]);

                if ($booster->status !== 'sibuk') {
                    $booster->update(['status' => 'sibuk']);
                }

                if ($previousBoosterId && $previousBoosterId !== $booster->id) {
                    $this->releaseBoosterIfIdle($previousBoosterId, $order->id);
                }

                return [
                    'order' => $order->fresh(['game', 'booster', 'items.service']),
                    'flash_type' => 'success',
                    'message' => "Pesanan {$order->invoice} mulai dikerjakan oleh {$booster->nama}.",
                ];
            }

            if ($newStatus === 'selesai') {
                $order->update([
                    'status' => 'selesai',
                    'paid_at' => $order->paid_at ?? $now,
                    'completed_at' => $now,
                ]);

                if ($previousBoosterId) {
                    $this->releaseBoosterIfIdle($previousBoosterId, $order->id);
                }
            } elseif ($newStatus === 'antrian') {
                $order->update([
                    'status' => 'antrian',
                    'booster_id' => null,
                    'paid_at' => $order->paid_at ?? $now,
                    'queued_at' => $order->queued_at ?? $now,
                    'started_at' => null,
                    'estimated_finish_at' => null,
                    'completed_at' => null,
                ]);

                if ($previousBoosterId) {
                    $this->releaseBoosterIfIdle($previousBoosterId, $order->id);
                }
            } elseif ($newStatus === 'paid') {
                $order->update([
                    'status' => 'paid',
                    'booster_id' => null,
                    'paid_at' => $order->paid_at ?? $now,
                    'queued_at' => null,
                    'started_at' => null,
                    'estimated_finish_at' => null,
                    'completed_at' => null,
                ]);

                if ($previousBoosterId) {
                    $this->releaseBoosterIfIdle($previousBoosterId, $order->id);
                }
            } else {
                $order->update([
                    'status' => 'unpaid',
                    'booster_id' => null,
                    'paid_at' => null,
                    'queued_at' => null,
                    'started_at' => null,
                    'estimated_finish_at' => null,
                    'completed_at' => null,
                ]);

                if ($previousBoosterId) {
                    $this->releaseBoosterIfIdle($previousBoosterId, $order->id);
                }
            }

            return [
                'order' => $order->fresh(['game', 'booster', 'items.service']),
                'flash_type' => 'success',
                'message' => "Status pesanan {$order->invoice} diperbarui.",
            ];
        });
    }

    public function buildPublicSnapshot(): array
    {
        $now = now();

        $activeOrders = Order::with(['game', 'booster', 'items.service'])
            ->where('status', 'dikerjakan')
            ->whereNotNull('booster_id')
            ->whereNotNull('started_at')
            ->orderBy('started_at')
            ->orderBy('id')
            ->get();

        $queuedOrders = Order::with(['game', 'items.service'])
            ->where('status', 'antrian')
            ->orderBy('queued_at')
            ->orderBy('id')
            ->get();

        $paidOrdersCount = Order::where('status', 'paid')->count();

        $boosters = Booster::with(['activeOrder.game', 'activeOrder.items.service'])
            ->orderBy('id')
            ->get();

        $availableCount = $boosters->where('status', 'kosong')->count();
        $busyCount = $boosters->where('status', 'sibuk')->count();
        $offlineCount = $boosters->where('status', 'offline')->count();

        $queueStatus = match (true) {
            $availableCount > 0 => 'kosong',
            $busyCount > 0 => 'sibuk',
            default => 'offline',
        };

        $activeJobs = $activeOrders->map(fn (Order $order) => $this->formatActiveJob($order))->values()->all();
        $queue = $queuedOrders->map(fn (Order $order, int $index) => [
            'position' => $index + 1,
            'invoice' => $order->invoice,
            'invoice_masked' => $order->masked_invoice,
            'masked_account' => $order->masked_account,
            'server' => $order->server,
            'game' => [
                'id' => $order->game->id,
                'nama_game' => $order->game->nama_game,
                'slug' => $order->game->slug,
                'theme' => $order->game->theme,
            ],
            'categories' => $order->categories_summary,
            'total_estimasi_jam' => $order->total_estimasi_jam,
            'queued_at' => $order->queued_at?->toIso8601String(),
            'queued_at_formatted' => $order->queued_at?->format('d M Y, H:i'),
        ])->values()->all();

        $workers = $boosters->map(function (Booster $booster) {
            $active = $booster->activeOrder;

            return [
                'id' => $booster->id,
                'nama' => $booster->nama,
                'status' => $booster->status,
                'catatan' => $booster->catatan,
                'active_order' => $active ? $this->formatActiveJob($active) : null,
            ];
        })->values()->all();

        return [
            'server_time' => $now->toIso8601String(),
            'server_timestamp' => $now->timestamp,
            'summary' => [
                'total_workers' => $boosters->count(),
                'available_count' => $availableCount,
                'busy_count' => $busyCount,
                'offline_count' => $offlineCount,
                'active_orders_count' => $activeOrders->count(),
                'queued_orders_count' => $queuedOrders->count(),
                'paid_orders_count' => $paidOrdersCount,
                'is_all_busy' => $availableCount === 0 && $busyCount > 0,
                'queue_status' => $queueStatus,
            ],
            'workers' => $workers,
            'active_jobs' => $activeJobs,
            'queue' => $queue,
        ];
    }

    public function formatActiveJob(Order $order): array
    {
        return [
            'invoice' => $order->invoice,
            'invoice_masked' => $order->masked_invoice,
            'worker' => [
                'id' => $order->booster?->id,
                'nama' => $order->booster?->nama ?? 'Menunggu Penjoki',
                'status' => $order->booster?->status ?? 'sibuk',
            ],
            'game' => [
                'id' => $order->game->id,
                'nama_game' => $order->game->nama_game,
                'slug' => $order->game->slug,
                'theme' => $order->game->theme,
                'icon' => $order->game->icon,
                'gambar_url' => $order->game->gambar_url,
            ],
            'masked_account' => $order->masked_account,
            'server' => $order->server,
            'categories' => $order->categories_summary,
            'services' => $order->items->map(fn ($item) => [
                'nama_layanan' => $item->nama_layanan,
                'kategori' => $item->category_name,
                'qty' => $item->qty,
                'estimasi_jam' => $item->estimasi_jam,
            ])->values()->all(),
            'started_at' => $order->started_at?->toIso8601String(),
            'started_at_timestamp' => $order->started_at?->timestamp,
            'started_at_formatted' => $order->started_at?->format('d M Y, H:i'),
            'elapsed_seconds' => $order->elapsed_seconds ?? 0,
            'elapsed_hours' => $order->elapsed_hours ?? 0.0,
            'elapsed_label' => $order->elapsed_label ?? '0 jam 0 menit',
            'total_estimasi_jam' => $order->total_estimasi_jam,
            'estimated_finish_at' => $order->estimated_finish_at?->toIso8601String(),
            'estimated_finish_timestamp' => $order->estimated_finish_at?->timestamp,
            'remaining_hours' => $order->remaining_hours,
        ];
    }

    public function lookupByInvoice(string $invoice): ?array
    {
        $order = Order::with(['game', 'items'])
            ->where('invoice', strtoupper(trim($invoice)))
            ->first();

        if (! $order) {
            return null;
        }

        $working = $order->status === 'dikerjakan' && $order->booster_id && $order->started_at;

        return [
            'invoice' => $order->invoice,
            'status' => $order->effective_status,
            'status_label' => $order->status_label,
            'status_badge' => $order->status_badge,
            'game' => $order->game->nama_game,
            'services' => $order->items->map(fn ($item) => [
                'nama_layanan' => $item->nama_layanan,
                'qty' => $item->qty,
            ])->values()->all(),
            'total_estimasi_jam' => $order->total_estimasi_jam,
            'started_at_formatted' => $working ? $order->started_at->format('d M Y, H:i') : null,
            'started_at_timestamp' => $working ? $order->started_at->timestamp : null,
            'elapsed_label' => $order->elapsed_label,
            'remaining_hours' => $order->remaining_hours,
        ];
    }

    private function releaseBoosterIfIdle(int $boosterId, int $excludeOrderId): void
    {
        $stillBusy = Order::where('booster_id', $boosterId)
            ->where('id', '!=', $excludeOrderId)
            ->where('status', 'dikerjakan')
            ->exists();

        if (! $stillBusy) {
            Booster::where('id', $boosterId)
                ->where('status', 'sibuk')
                ->update(['status' => 'kosong']);
        }
    }
}
