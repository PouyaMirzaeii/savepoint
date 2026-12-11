<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\GameReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->query('sort') === 'score' ? 'score' : 'latest';

        $articles = Article::published()
            ->ofType(Article::TYPE_REVIEW)
            ->with(['category', 'game', 'author', 'review'])
            ->when(
                $sort === 'score',
                fn ($q) => $q->orderByDesc(
                    GameReview::select('score')->whereColumn('article_id', 'articles.id')->limit(1)
                ),
                fn ($q) => $q->latestPublished()
            )
            ->paginate(9)
            ->withQueryString();

        return view('reviews.index', compact('articles', 'sort'));
    }
}
