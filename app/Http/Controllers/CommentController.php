<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:2000'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        // Only one reply level: replying to a reply attaches to the root comment.
        $parentId = null;
        if (! empty($data['parent_id'])) {
            $parent = Comment::where('article_id', $article->id)->approved()->findOrFail($data['parent_id']);
            $parentId = $parent->parent_id ?? $parent->id;
        }

        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => $request->user()->id,
            'parent_id' => $parentId,
            'body' => $data['body'],
        ]);

        $this->refreshCount($article->id);

        return redirect(route('articles.show', $article->slug).'#comment-'.$comment->id)
            ->with('toast', ['type' => 'success', 'message' => __('Comment posted.')]);
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->id === $comment->user_id || $user->canAccessDashboard(), 403);

        $articleId = $comment->article_id;
        $comment->delete(); // replies are removed by the foreign key cascade

        $this->refreshCount($articleId);

        return back()->with('toast', ['type' => 'success', 'message' => __('Comment deleted.')]);
    }

    private function refreshCount(int $articleId): void
    {
        Article::whereKey($articleId)->toBase()->update([
            'comments_count' => Comment::where('article_id', $articleId)->approved()->count(),
        ]);
    }
}
