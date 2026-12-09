<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Discussion extends Model
{
    use HasSlug;

    protected $fillable = ['user_id', 'discussion_category_id', 'title', 'slug', 'body'];

    // is_pinned, is_locked, status and counters are moderator-controlled.

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_locked' => 'boolean',
            'last_activity_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DiscussionCategory::class, 'discussion_category_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(DiscussionReply::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(DiscussionLike::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeLatestActivity(Builder $query): Builder
    {
        return $query->orderByDesc('is_pinned')->orderByDesc('last_activity_at');
    }

    public function scopePopular(Builder $query): Builder
    {
        return $query->orderByDesc('likes_count')->orderByDesc('replies_count');
    }
}
