<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('sort_order')->get();
        $active = $categories->firstWhere('slug', $request->query('category'));

        $articles = Article::published()
            ->when($active, fn ($q) => $q->where('category_id', $active->id))
            ->with(['category', 'game', 'author'])
            ->latestPublished()
            ->paginate(9)
            ->withQueryString();

        return view('articles.index', compact('articles', 'categories', 'active'));
    }

    public function show(string $slug)
    {
        $article = Article::published()
            ->where('slug', $slug)
            ->with(['category', 'game', 'author', 'tags'])
            ->firstOrFail();

        Article::whereKey($article->id)->increment('views_count');

        return view('articles.show', [
            'article' => $article,
            'related' => $article->related(3)->load(['category', 'game']),
            'previous' => $article->previousPublished(),
            'next' => $article->nextPublished(),
        ]);
    }
}
