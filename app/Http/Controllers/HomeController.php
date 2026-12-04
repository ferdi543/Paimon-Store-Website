<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Services\WorkProgressService;
use Illuminate\View\View;

class HomeController extends Controller
{

    public function index(WorkProgressService $progress): View
    {
        $games = Game::withMin('services', 'harga')
            ->orderBy('id')
            ->get();

        $workSummary = $progress->buildPublicSnapshot()['summary'];

        return view('home', compact('games', 'workSummary'));
    }
}
