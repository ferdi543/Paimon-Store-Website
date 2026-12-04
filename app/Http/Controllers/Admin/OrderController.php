<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booster;
use App\Models\Order;
use App\Services\WorkProgressService;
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

        $orders = Order::with(['user', 'game', 'booster', 'items'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('invoice', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('game', fn ($g) => $g->where('nama_game', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->get();

        $boosters = Booster::orderBy('id')->get();

        return view('admin.orders.index', compact('orders', 'boosters'));
    }

    /**
     * Ubah status pesanan, penugasan worker, dan timestamp pengerjaan dalam satuan jam.
     */
    public function update(Request $request, Order $order, WorkProgressService $progress): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['unpaid', 'paid', 'antrian', 'dikerjakan', 'selesai'])],
            'booster_id' => ['nullable', 'integer', 'exists:boosters,id'],
        ]);

        $boosterId = isset($validated['booster_id']) ? (int) $validated['booster_id'] : null;
        $progress->transitionStatus($order, $validated['status'], $boosterId);

        return back()->with('success', "Status pesanan {$order->invoice} diperbarui.");
    }
}
