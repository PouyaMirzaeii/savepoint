<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $base = Article::published()->ofType(Article::TYPE_NEWS);
        $source = $request->query('source');

        $news = (clone $base)->with('game')
            ->when($source, fn ($q) => $q->where('subtitle', $source))
            ->latestPublished()
            ->paginate(12)
            ->withQueryString();

        if ($request->boolean('partial')) {
            return response(view('news._cards', compact('news'))->render())
                ->header('X-Has-More', $news->hasMorePages() ? '1' : '0');
        }

        $sources = (clone $base)->whereNotNull('subtitle')->distinct()->orderBy('subtitle')->pluck('subtitle');
        $pool = (clone $base)->with('game')->latestPublished()->limit(30)->get();

        return view('news.index', compact('news', 'sources', 'pool', 'source'));
    }
}
