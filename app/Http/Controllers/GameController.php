<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\View\View;

class GameController extends Controller
{
    /**
     * Tampilkan halaman layanan & pemesanan untuk game tertentu.
     */
    public function show(Game $game): View
    {
        $game->load([
            'services' => fn ($query) => $query
                ->where('is_active', true)
                ->orderBy('kategori')
                ->orderBy('harga'),
        ]);

        return view('games.show', compact('game'));
    }
}
