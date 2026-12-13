<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Game;
use App\Models\GameReview;
use App\Models\UserReview;
use Illuminate\Http\RedirectResponse;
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
            ->paginate(12)
            ->withQueryString();

        $userReviews = UserReview::with(['user', 'game'])->latest()->limit(12)->get();
        $games = auth()->check() ? Game::orderBy('title')->get(['id', 'title']) : collect();

        return view('reviews.index', compact('articles', 'sort', 'userReviews', 'games'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'game_id' => ['required', 'exists:games,id'],
            'score' => ['required', 'integer', 'between:1,10'],
            'title' => ['required', 'string', 'min:4', 'max:120'],
            'body' => ['required', 'string', 'min:50', 'max:3000'],
        ]);

        UserReview::updateOrCreate(
            ['user_id' => $request->user()->id, 'game_id' => $data['game_id']],
            $data
        );

        return back()->withFragment('user-reviews')
            ->with('toast', ['type' => 'success', 'message' => 'نقدت ثبت شد. ممنون!']);
    }

    public function destroyUser(Request $request, UserReview $userReview): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->id === $userReview->user_id || $user->canAccessDashboard(), 403);

        $userReview->delete();

        return back()->withFragment('user-reviews')
            ->with('toast', ['type' => 'success', 'message' => 'نقد حذف شد.']);
    }
}
