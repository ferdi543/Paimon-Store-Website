<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Daftar seluruh pesanan pelanggan di panel admin.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $orders = Order::with(['user', 'game', 'items'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('invoice', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('game', fn ($g) => $g->where('nama_game', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Ubah status pesanan dan sinkronkan timestamp pengerjaan dalam satuan jam.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['unpaid', 'proses', 'selesai'])],
        ]);

        $status = $validated['status'];
        $updates = ['status' => $status];

        if ($status === 'proses') {
            $startedAt = $order->started_at ?? now();
            $updates['started_at'] = $startedAt;
            $updates['estimated_finish_at'] = $order->total_estimasi_jam > 0
                ? $startedAt->copy()->addHours($order->total_estimasi_jam)
                : null;
            $updates['completed_at'] = null;
        } elseif ($status === 'selesai') {
            $updates['completed_at'] = now();
        } else {
            $updates['started_at'] = null;
            $updates['estimated_finish_at'] = null;
            $updates['completed_at'] = null;
        }

        $order->update($updates);

        return back()->with('success', "Status pesanan {$order->invoice} diperbarui.");
    }
}
