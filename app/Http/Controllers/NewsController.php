<?php

namespace App\Http\Controllers;

use App\Models\Article;

class NewsController extends Controller
{
    public function index()
    {
        $news = Article::published()
            ->ofType(Article::TYPE_NEWS)
            ->with('game')
            ->latestPublished()
            ->limit(30)
            ->get();

        return view('news.index', compact('news'));
    }
}
