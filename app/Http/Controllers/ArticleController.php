<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $ids = Article::published()->ofType(Article::TYPE_ARTICLE)->pluck('category_id')->unique();
        $categories = Category::whereIn('id', $ids)->orderBy('sort_order')->get();
        $active = $categories->firstWhere('slug', $request->query('category'));

        $articles = Article::published()
            ->ofType(Article::TYPE_ARTICLE)
            ->when($active, fn ($q) => $q->where('category_id', $active->id))
            ->with(['category', 'game', 'author'])
            ->latestPublished()
            ->paginate(9)
            ->withQueryString();

        return view('articles.index', compact('articles', 'categories', 'active'));
    }

    public function show(Request $request, string $slug)
    {
        $article = Article::published()
            ->where('slug', $slug)
            ->with(['category', 'game', 'author', 'tags'])
            ->firstOrFail();

        // toBase(): bump the counter without touching updated_at.
        Article::whereKey($article->id)->toBase()->increment('views_count');

        $user = $request->user();

        $comments = $article->comments()->approved()->roots()
            ->with(['user', 'replies' => fn ($q) => $q->approved()->with('user')])
            ->latest()
            ->get();

        return view('articles.show', [
            'article' => $article,
            'related' => $article->related(3)->load(['category', 'game']),
            'previous' => $article->previousPublished(),
            'next' => $article->nextPublished(),
            'liked' => $user ? $article->likes()->where('user_id', $user->id)->exists() : false,
            'bookmarked' => $user ? $article->bookmarks()->where('user_id', $user->id)->exists() : false,
            'comments' => $comments,
        ]);
    }
}
