<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Game;
use App\Support\SlideImage;

class HomeController extends Controller
{
    public function __invoke()
    {
        $with = ['category', 'game', 'author'];

        $featured = Article::published()->ofType(Article::TYPE_ARTICLE)->featured()->with($with)->latestPublished()->first()
            ?? Article::published()->ofType(Article::TYPE_ARTICLE)->with($with)->latestPublished()->first();

        $latest = Article::published()->ofType(Article::TYPE_ARTICLE)
            ->when($featured, fn ($q) => $q->whereKeyNot($featured->id))
            ->with($with)->latestPublished()->limit(6)->get();

        $picks = Article::published()->ofType(Article::TYPE_ARTICLE)->editorsPick()->with($with)->latestPublished()->limit(3)->get();
        $popular = Article::published()->ofType(Article::TYPE_ARTICLE)->popular()->with($with)->limit(5)->get();
        $games = Game::popular()->orderByDesc('release_date')->limit(6)->get();

        // اسلایدر صفحه‌ی اصلی: مقاله‌ها و نقدهای برگزیده (فقط با عکس باکیفیت)
        $pri = Article::published()->ofType(Article::TYPE_ARTICLE)->featured()->pluck('id')
            ->merge(Article::published()->ofType(Article::TYPE_ARTICLE)->editorsPick()->pluck('id'))
            ->unique()->flip();

        $slides = Article::published()->ofType(Article::TYPE_ARTICLE)
            ->when($featured, fn ($q) => $q->whereKeyNot($featured->id))
            ->with($with)->latestPublished()->limit(60)->get()
            ->map(function ($a) {
                $img = SlideImage::pick($a);
                $a->setAttribute('slide_image', $img['path'] ?? null);
                return $a;
            })
            ->filter(fn ($a) => $a->slide_image)
            ->sortBy(fn ($a) => isset($pri[$a->id]) ? 0 : 1)
            ->take(6)->values();

        return view('home', compact('featured', 'latest', 'picks', 'popular', 'games', 'slides'));
    }
}
