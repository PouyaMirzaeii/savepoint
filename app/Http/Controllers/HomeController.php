<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Game;

class HomeController extends Controller
{
    public function __invoke()
    {
        $with = ['category', 'game', 'author'];

        $featured = Article::published()->featured()->with($with)->latestPublished()->first()
            ?? Article::published()->with($with)->latestPublished()->first();

        $latest = Article::published()
            ->when($featured, fn ($q) => $q->whereKeyNot($featured->id))
            ->with($with)->latestPublished()->limit(6)->get();

        $picks = Article::published()->editorsPick()->with($with)->latestPublished()->limit(3)->get();
        $popular = Article::published()->popular()->with($with)->limit(5)->get();
        $games = Game::popular()->orderByDesc('release_date')->limit(6)->get();

        return view('home', compact('featured', 'latest', 'picks', 'popular', 'games'));
    }
}
