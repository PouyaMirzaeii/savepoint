<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameReview extends Model
{
    public const RATING_FIELDS = ['graphics', 'gameplay', 'story', 'sound', 'performance'];

    protected $fillable = [
        'article_id', 'game_id', 'score', 'graphics', 'gameplay', 'story',
        'sound', 'performance', 'pros', 'cons', 'platform_played', 'verdict',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'float',
            'graphics' => 'float',
            'gameplay' => 'float',
            'story' => 'float',
            'sound' => 'float',
            'performance' => 'float',
            'pros' => 'array',
            'cons' => 'array',
        ];
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /** Average of the five sub-ratings, used as a suggested final score. */
    public function getSuggestedScoreAttribute(): float
    {
        $sum = array_sum(array_map(fn ($f) => $this->{$f}, self::RATING_FIELDS));

        return round($sum / count(self::RATING_FIELDS), 1);
    }
}
