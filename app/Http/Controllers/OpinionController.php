<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Support\Facades\Storage;

class OpinionController extends Controller
{
    public function index()
    {
        $all = Comment::approved()
            ->whereHas('article', fn ($q) => $q->published())
            ->with(['user', 'article.game'])
            ->latest()
            ->get();

        $replies = $all->whereNotNull('parent_id')->sortBy('created_at')->groupBy('parent_id');

        $groups = $all->whereNull('parent_id')
            ->groupBy(fn ($c) => $c->article->game_id ? 'g'.$c->article->game_id : 'a'.$c->article_id)
            ->map(function ($comments, $key) use ($replies) {
                $article = $comments->first()->article;

                $slug = $article->game?->slug ?? $article->slug;
                $cover = $article->game?->cover_image ?: $article->cover_image;

                // The cover first, then every picture dropped into storage/app/public/shots/{slug}/
                $images = collect([$cover])->filter()
                    ->merge(collect(Storage::disk('public')->files('shots/'.$slug))
                        ->filter(fn ($file) => preg_match('/\.(jpe?g|png|webp)$/i', $file)))
                    ->map(fn ($file) => asset('storage/'.$file))
                    ->values();

                return [
                    'key' => $key,
                    'title' => $article->game?->title ?? $article->title,
                    'images' => $images,
                    'clip' => collect(['mp4', 'webm'])->map(fn ($ext) => 'clips/'.$slug.'.'.$ext)
                        ->filter(fn ($file) => Storage::disk('public')->exists($file))
                        ->map(fn ($file) => asset('storage/'.$file))->first(),
                    'count' => $comments->sum(fn ($c) => 1 + $replies->get($c->id, collect())->count()),
                    'comments' => $comments,
                ];
            })
            ->values();

        $waiting = Article::published()
            ->with('game')
            ->whereNotIn('id', $all->pluck('article_id')->unique())
            ->latestPublished()
            ->limit(4)
            ->get();

        return view('opinions.index', [
            'groups' => $groups,
            'replies' => $replies,
            'waiting' => $waiting,
            'total' => $groups->sum('count'),
            'people' => $all->pluck('user_id')->unique()->count(),
        ]);
    }
}
