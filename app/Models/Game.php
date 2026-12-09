<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasSlug;

    protected $fillable = [
        'title', 'slug', 'developer', 'publisher', 'release_date',
        'platforms', 'genres', 'description', 'cover_image', 'is_popular',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'platforms' => 'array',
            'genres' => 'array',
            'is_popular' => 'boolean',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(GameReview::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(GameRating::class);
    }

    public function scopePopular(Builder $query): Builder
    {
        return $query->where('is_popular', true);
    }

    public function getUserRatingAverageAttribute(): ?float
    {
        $avg = $this->ratings()->avg('rating');

        return $avg === null ? null : round($avg, 1);
    }
}
