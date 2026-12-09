<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Generates unique, Unicode-safe slugs (Persian titles keep their letters,
 * unlike Str::slug which strips them).
 */
trait HasSlug
{
    /** Source attribute for the slug. Override with $slugSource in the model. */
    protected function slugSourceColumn(): string
    {
        return $this->slugSource ?? 'title';
    }

    public static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = $model->makeUniqueSlug($model->{$model->slugSourceColumn()});
            }
        });
    }

    public function makeUniqueSlug(string $value): string
    {
        $base = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', Str::lower($value)), '-');
        $base = Str::limit($base ?: 'item', 100, '');
        $slug = $base;
        $i = 2;

        while (static::withoutGlobalScopes()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
