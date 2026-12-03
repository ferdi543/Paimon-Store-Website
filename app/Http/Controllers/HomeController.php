<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Halaman beranda toko beserta daftar game dan harga layanan termurah.
     */
    public function index(): View
    {
        $games = Game::withMin('services', 'harga')
            ->orderBy('id')
            ->get();

        return view('home', compact('games'));
    }
}
