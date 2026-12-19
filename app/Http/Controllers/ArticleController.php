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

        // اخبار و مقالات از هم جدا بمانند: قبلی / بعدی / مرتبط فقط هم‌نوع
        $same = fn () => Article::published()->ofType($article->type)->whereKeyNot($article->id);
        $previous = $article->previousPublished();
        if ($previous && $previous->type !== $article->type) {
            $previous = $same()->where('published_at', '<', $article->published_at)->orderByDesc('published_at')->first();
        }
        $next = $article->nextPublished();
        if ($next && $next->type !== $article->type) {
            $next = $same()->where('published_at', '>', $article->published_at)->orderBy('published_at')->first();
        }
        $related = $article->related(3)->load(['category', 'game'])->filter(fn ($a) => $a->type === $article->type)->values();
        if ($related->count() < 3) {
            $related = $related->concat(
                $same()->whereNotIn('id', $related->pluck('id'))->with(['category', 'game'])->latestPublished()->limit(3 - $related->count())->get()
            );
        }

        view()->share('navType', $article->type);

        $cover = $article->cover_image ?: $article->game?->cover_image;
        $coverUrl = null;
        if ($cover) {
            $coverUrl = preg_match('~^https?://~i', $cover)
                ? $cover
                : (is_file(public_path(ltrim($cover, '/'))) ? asset(ltrim($cover, '/')) : asset('storage/'.ltrim($cover, '/')));
        }
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags((string) ($article->excerpt ?: $article->content))));
        view()->share('seo', [
            'description' => \Illuminate\Support\Str::limit($plain, 180),
            'image' => $coverUrl,
            'type' => 'article',
            'published' => optional($article->published_at)->toIso8601String(),
            'modified' => optional($article->updated_at)->toIso8601String(),
            'jsonld' => array_filter([
                '@context' => 'https://schema.org',
                '@type' => $article->type === \App\Models\Article::TYPE_NEWS ? 'NewsArticle' : 'Article',
                'headline' => $article->title,
                'image' => $coverUrl ? [$coverUrl] : null,
                'datePublished' => optional($article->published_at)->toIso8601String(),
                'dateModified' => optional($article->updated_at)->toIso8601String(),
                'author' => $article->author ? ['@type' => 'Person', 'name' => $article->author->name] : null,
                'publisher' => ['@type' => 'Organization', 'name' => config('app.name')],
                'mainEntityOfPage' => url()->current(),
                'inLanguage' => app()->getLocale(),
            ]),
        ]);

        return view('articles.show', [
            'article' => $article,
            'related' => $related,
            'previous' => $previous,
            'next' => $next,
            'liked' => $user ? $article->likes()->where('user_id', $user->id)->exists() : false,
            'bookmarked' => $user ? $article->bookmarks()->where('user_id', $user->id)->exists() : false,
            'comments' => $comments,
        ]);
    }
}
