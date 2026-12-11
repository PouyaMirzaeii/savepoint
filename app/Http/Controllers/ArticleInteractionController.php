<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleLike;
use App\Models\Bookmark;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArticleInteractionController extends Controller
{
    public function like(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $article = $this->published($slug);
        $keys = ['article_id' => $article->id, 'user_id' => $request->user()->id];

        $removed = ArticleLike::where($keys)->delete();

        if (! $removed) {
            ArticleLike::firstOrCreate($keys);
        }

        // Recount from the source of truth so the counter can never drift.
        $count = ArticleLike::where('article_id', $article->id)->count();
        Article::whereKey($article->id)->toBase()->update(['likes_count' => $count]);

        return $request->wantsJson()
            ? response()->json(['liked' => ! $removed, 'count' => $count])
            : back();
    }

    public function bookmark(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $article = $this->published($slug);
        $keys = ['article_id' => $article->id, 'user_id' => $request->user()->id];

        $removed = Bookmark::where($keys)->delete();

        if (! $removed) {
            Bookmark::firstOrCreate($keys);
        }

        return $request->wantsJson()
            ? response()->json(['bookmarked' => ! $removed])
            : back();
    }

    private function published(string $slug): Article
    {
        return Article::published()->where('slug', $slug)->firstOrFail();
    }
}
