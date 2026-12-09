<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasSlug, SoftDeletes;

    public const TYPE_ARTICLE = 'article';
    public const TYPE_NEWS = 'news';
    public const TYPE_REVIEW = 'review';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'user_id', 'category_id', 'game_id', 'type', 'title', 'slug', 'subtitle',
        'excerpt', 'content', 'cover_image', 'cover_caption', 'status',
        'published_at', 'is_featured', 'is_editors_pick', 'reading_time',
    ];

    // Counters are updated only through dedicated methods, never mass-assigned.

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_editors_pick' => 'boolean',
        ];
    }

    // ---- Relationships ---------------------------------------------------
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(GameReview::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(ArticleLike::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    // ---- Scopes ----------------------------------------------------------
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where('published_at', '<=', now());
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeEditorsPick(Builder $query): Builder
    {
        return $query->where('is_editors_pick', true);
    }

    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query->orderByDesc('published_at');
    }

    public function scopePopular(Builder $query): Builder
    {
        return $query->orderByDesc('views_count');
    }

    /**
     * Search across title/excerpt/content (FULLTEXT) plus game, category,
     * tag and author names (LIKE). Input is always bound, never concatenated.
     */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        $like = '%'.addcslashes($term, '%_\\').'%';

        return $query->where(function (Builder $q) use ($term, $like) {
            $q->whereFullText(['title', 'subtitle', 'excerpt', 'content'], $term)
                ->orWhere('title', 'like', $like)
                ->orWhereHas('game', fn ($g) => $g->where('title', 'like', $like))
                ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like))
                ->orWhereHas('tags', fn ($t) => $t->where('name', 'like', $like))
                ->orWhereHas('author', fn ($a) => $a->where('name', 'like', $like)
                    ->orWhere('username', 'like', $like));
        });
    }

    // ---- Helpers ---------------------------------------------------------
    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at !== null
            && $this->published_at->isPast();
    }

    public function previousPublished(): ?self
    {
        return static::published()->where('published_at', '<', $this->published_at)
            ->orderByDesc('published_at')->first();
    }

    public function nextPublished(): ?self
    {
        return static::published()->where('published_at', '>', $this->published_at)
            ->orderBy('published_at')->first();
    }

    public function related(int $limit = 3)
    {
        return static::published()
            ->whereKeyNot($this->getKey())
            ->where(fn (Builder $q) => $q->where('category_id', $this->category_id)
                ->orWhereHas('tags', fn ($t) => $t->whereIn('tags.id', $this->tags->modelKeys())))
            ->latestPublished()->limit($limit)->get();
    }

    public static function estimateReadingTime(string $html, int $wpm = 200): int
    {
        $words = str_word_count(strip_tags($html), 0, 'آابپتثجچحخدذرزژسشصضطظعغفقکگلمنوهیئءؤ');

        // str_word_count is unreliable for Persian; fall back to whitespace split.
        $words = max($words, count(preg_split('/\s+/u', trim(strip_tags($html)), -1, PREG_SPLIT_NO_EMPTY)));

        return max(1, (int) ceil($words / $wpm));
    }
}
