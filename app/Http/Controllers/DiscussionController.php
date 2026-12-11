<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\DiscussionCategory;
use App\Models\DiscussionLike;
use App\Models\DiscussionReply;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DiscussionController extends Controller
{
    public function index(Request $request)
    {
        $categories = DiscussionCategory::orderBy('sort_order')->get();
        $active = $categories->firstWhere('slug', $request->query('category'));
        $sort = $request->query('sort') === 'popular' ? 'popular' : 'latest';

        $discussions = Discussion::published()
            ->when($active, fn ($q) => $q->where('discussion_category_id', $active->id))
            ->with(['author', 'category'])
            ->when($sort === 'popular', fn ($q) => $q->popular(), fn ($q) => $q->latestActivity())
            ->paginate(15)
            ->withQueryString();

        return view('community.index', compact('discussions', 'categories', 'active', 'sort'));
    }

    public function show(Request $request, string $slug)
    {
        $discussion = $this->published($slug, ['author', 'category']);

        Discussion::whereKey($discussion->id)->toBase()->increment('views_count');

        $replies = $discussion->replies()
            ->where('status', 'published')
            ->with('user')
            ->oldest()
            ->get();

        $user = $request->user();
        $liked = $user ? $discussion->likes()->where('user_id', $user->id)->exists() : false;

        return view('community.show', compact('discussion', 'replies', 'liked'));
    }

    public function create()
    {
        return view('community.create', [
            'categories' => DiscussionCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if($request->user()->is_banned, 403);

        $data = $request->validate([
            'discussion_category_id' => ['required', 'exists:discussion_categories,id'],
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'body' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $discussion = new Discussion($data);
        $discussion->user_id = $request->user()->id;
        $discussion->last_activity_at = now();
        $discussion->save();

        return redirect()->route('community.show', $discussion->slug)
            ->with('toast', ['type' => 'success', 'message' => __('Topic published.')]);
    }

    public function reply(Request $request, string $slug): RedirectResponse
    {
        abort_if($request->user()->is_banned, 403);

        $discussion = $this->published($slug);
        abort_if($discussion->is_locked, 403);

        $data = $request->validate(['body' => ['required', 'string', 'min:2', 'max:3000']]);

        $reply = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        $this->refresh($discussion->id, touch: true);

        return redirect(route('community.show', $discussion->slug).'#reply-'.$reply->id)
            ->with('toast', ['type' => 'success', 'message' => __('Reply posted.')]);
    }

    public function like(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $discussion = $this->published($slug);
        $keys = ['discussion_id' => $discussion->id, 'user_id' => $request->user()->id];

        $removed = DiscussionLike::where($keys)->delete();

        if (! $removed) {
            DiscussionLike::firstOrCreate($keys);
        }

        $count = DiscussionLike::where('discussion_id', $discussion->id)->count();
        Discussion::whereKey($discussion->id)->toBase()->update(['likes_count' => $count]);

        return $request->wantsJson()
            ? response()->json(['liked' => ! $removed, 'count' => $count])
            : back();
    }

    public function destroy(Request $request, Discussion $discussion): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->id === $discussion->user_id || $user->canAccessDashboard(), 403);

        $discussion->delete(); // پاسخ‌ها و لایک‌ها با cascade پاک می‌شوند

        return redirect()->route('community')
            ->with('toast', ['type' => 'success', 'message' => __('Topic deleted.')]);
    }

    public function destroyReply(Request $request, DiscussionReply $reply): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->id === $reply->user_id || $user->canAccessDashboard(), 403);

        $discussionId = $reply->discussion_id;
        $reply->delete();

        $this->refresh($discussionId);

        return back()->with('toast', ['type' => 'success', 'message' => __('Reply deleted.')]);
    }

    private function published(string $slug, array $with = []): Discussion
    {
        return Discussion::published()->where('slug', $slug)->with($with)->firstOrFail();
    }

    private function refresh(int $id, bool $touch = false): void
    {
        $data = [
            'replies_count' => DiscussionReply::where('discussion_id', $id)->where('status', 'published')->count(),
        ];

        if ($touch) {
            $data['last_activity_at'] = now();
        }

        Discussion::whereKey($id)->toBase()->update($data);
    }
}
