<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Game;
use App\Models\Tag;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $articles = Article::query()
            ->with(['category', 'author'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', '%'.addcslashes($term, '%_\\').'%'))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $article = new Article([
            'type' => Article::TYPE_ARTICLE,
            'status' => Article::STATUS_DRAFT,
            'published_at' => now(),
        ]);

        return view('admin.articles.create', $this->formData() + ['article' => $article]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $article = new Article();
        $article->user_id = $request->user()->id;

        $this->fillArticle($article, $data, $request);
        $article->save();
        $this->syncTags($article, $data['tags'] ?? null);

        return redirect()->route('admin.articles.edit', $article)
            ->with('toast', ['type' => 'success', 'message' => __('Article saved.')]);
    }

    public function edit(Request $request, Article $article)
    {
        $this->authorizeArticle($request, $article);
        $article->load('tags');

        return view('admin.articles.edit', $this->formData() + ['article' => $article]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $this->authorizeArticle($request, $article);

        $data = $this->validated($request);

        $this->fillArticle($article, $data, $request);
        $article->save();
        $this->syncTags($article, $data['tags'] ?? null);

        return redirect()->route('admin.articles.edit', $article)
            ->with('toast', ['type' => 'success', 'message' => __('Article saved.')]);
    }

    public function destroy(Request $request, Article $article): RedirectResponse
    {
        $this->authorizeArticle($request, $article);

        $article->delete(); // soft delete

        return redirect()->route('admin.articles.index')
            ->with('toast', ['type' => 'success', 'message' => __('Article deleted.')]);
    }

    // ---- helpers ---------------------------------------------------------

    private function authorizeArticle(Request $request, Article $article): void
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $article->user_id === $user->id, 403);
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('sort_order')->get(['id', 'name']),
            'games' => Game::orderBy('title')->get(['id', 'title']),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'game_id' => ['nullable', 'exists:games,id'],
            'type' => ['required', 'in:article,news'],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'content' => ['required', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cover_caption' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'tags' => ['nullable', 'string', 'max:300'],
        ]);
    }

    private function fillArticle(Article $article, array $data, Request $request): void
    {
        $content = HtmlSanitizer::clean($data['content']);

        $publishedAt = null;
        if ($data['status'] === Article::STATUS_PUBLISHED) {
            $publishedAt = ! empty($data['published_at'])
                ? Carbon::parse($data['published_at'])
                : ($article->published_at ?? now());
        }

        $excerpt = filled($data['excerpt'] ?? null)
            ? $data['excerpt']
            : Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($content))), 180);

        $article->fill([
            'category_id' => $data['category_id'],
            'game_id' => $data['game_id'] ?? null,
            'type' => $data['type'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'excerpt' => $excerpt,
            'content' => $content,
            'cover_caption' => $data['cover_caption'] ?? null,
            'status' => $data['status'],
            'published_at' => $publishedAt,
            'is_featured' => $request->boolean('is_featured'),
            'is_editors_pick' => $request->boolean('is_editors_pick'),
            'reading_time' => Article::estimateReadingTime($content),
        ]);

        if ($request->boolean('remove_cover') || $request->hasFile('cover')) {
            $this->deleteOwnCover($article);
            $article->cover_image = null;
        }

        if ($request->hasFile('cover')) {
            $article->cover_image = $request->file('cover')->store('articles', 'public');
        }
    }

    /** Only files uploaded through this form (articles/...) are ever deleted. */
    private function deleteOwnCover(Article $article): void
    {
        if ($article->cover_image && str_starts_with($article->cover_image, 'articles/')) {
            Storage::disk('public')->delete($article->cover_image);
        }
    }

    private function syncTags(Article $article, ?string $raw): void
    {
        $names = collect(preg_split('/[,،]/u', (string) $raw))
            ->map(fn ($n) => Str::limit(trim($n), 40, ''))
            ->filter()
            ->unique()
            ->take(8);

        $article->tags()->sync(
            $names->map(fn ($name) => Tag::firstOrCreate(['name' => $name])->id)->all()
        );
    }
}
