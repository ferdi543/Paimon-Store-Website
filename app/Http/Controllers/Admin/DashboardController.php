<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Order;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Ringkasan statistik toko untuk panel admin.
     */
    public function index(): View
    {
        $totalGames = Game::count();
        $totalServices = Service::count();
        $activeOrders = Order::whereIn('status', ['paid', 'antrian', 'dikerjakan'])
            ->orWhere(fn ($query) => $query
                ->where('status', 'unpaid')
                ->where('expires_at', '>', now()))
            ->count();
        $finishedOrders = Order::where('status', 'selesai')->count();
        $latestOrders = Order::with(['user', 'game', 'items'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalGames',
            'totalServices',
            'activeOrders',
            'finishedOrders',
            'latestOrders'
        ));
    }
}
