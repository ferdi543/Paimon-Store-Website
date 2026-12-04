<?php

namespace App\Services;

use App\Models\Booster;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

/**
 * Mengelola transisi status pengerjaan order, ketersediaan worker (booster),
 * serta penyusunan snapshot status real-time dalam satuan jam.
 */
class WorkProgressService
{
    /**
     * Ubah status pesanan sekaligus menyinkronkan penugasan & status ketersediaan worker.
     */
    public function transitionStatus(Order $order, string $newStatus, ?int $boosterId = null): Order
    {
        return DB::transaction(function () use ($order, $newStatus, $boosterId) {
            $previousBoosterId = $order->booster_id;

            if ($newStatus === 'proses') {
                $booster = $this->resolveBoosterForOrder($order, $boosterId);
                $startedAt = $order->started_at ?? now();
                $estimatedFinishAt = $order->total_estimasi_jam > 0
                    ? $startedAt->copy()->addHours($order->total_estimasi_jam)
                    : null;

                $order->update([
                    'status' => 'proses',
                    'booster_id' => $booster?->id,
                    'started_at' => $startedAt,
                    'estimated_finish_at' => $estimatedFinishAt,
                    'completed_at' => null,
                ]);

                if ($booster && $booster->status !== 'sibuk') {
                    $booster->update(['status' => 'sibuk']);
                }

                if ($previousBoosterId && $previousBoosterId !== $booster?->id) {
                    $this->releaseBoosterIfIdle($previousBoosterId, $order->id);
                }
            } elseif ($newStatus === 'selesai') {
                $order->update([
                    'status' => 'selesai',
                    'completed_at' => now(),
                ]);

                if ($previousBoosterId) {
                    $this->releaseBoosterIfIdle($previousBoosterId, $order->id);
                }
            } else {
                $order->update([
                    'status' => 'unpaid',
                    'booster_id' => null,
                    'started_at' => null,
                    'estimated_finish_at' => null,
                    'completed_at' => null,
                ]);

                if ($previousBoosterId) {
                    $this->releaseBoosterIfIdle($previousBoosterId, $order->id);
                }
            }

            return $order->fresh(['game', 'booster', 'items.service']);
        });
    }

    /**
     * Susun snapshot lengkap status pengerjaan aktif & ketersediaan worker untuk tab Status Pengerjaan.
     *
     * @return array<string, mixed>
     */
    public function buildPublicSnapshot(): array
    {
        $now = now();

        $activeOrders = Order::with(['game', 'booster', 'items.service'])
            ->where('status', 'proses')
            ->orderBy('started_at')
            ->orderBy('id')
            ->get();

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
                'is_all_busy' => $availableCount === 0 && $busyCount > 0,
                'queue_status' => $queueStatus,
            ],
            'workers' => $workers,
            'active_jobs' => $activeJobs,
        ];
    }

    /**
     * Format satu order aktif menjadi struktur ringkas aman untuk ditampilkan ke customer/publik.
     *
     * @return array<string, mixed>
     */
    public function formatActiveJob(Order $order): array
    {
        return [
            'invoice' => $order->invoice,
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

    private function resolveBoosterForOrder(Order $order, ?int $boosterId): ?Booster
    {
        if ($boosterId !== null) {
            return Booster::findOrFail($boosterId);
        }

        if ($order->booster_id) {
            return $order->booster;
        }

        return Booster::where('status', 'kosong')->orderBy('id')->first();
    }

    private function releaseBoosterIfIdle(int $boosterId, int $excludeOrderId): void
    {
        $stillBusy = Order::where('booster_id', $boosterId)
            ->where('id', '!=', $excludeOrderId)
            ->where('status', 'proses')
            ->exists();

        if (! $stillBusy) {
            Booster::where('id', $boosterId)
                ->where('status', 'sibuk')
                ->update(['status' => 'kosong']);
        }
    }
}
