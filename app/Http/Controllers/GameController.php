<?php

namespace App\Http\Controllers;

use App\Models\Game;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::orderByDesc('is_popular')->orderBy('title')->paginate(12);

        return view('games.index', compact('games'));
    }
}
