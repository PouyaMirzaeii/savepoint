<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiscussionCategory extends Model
{
    use HasSlug;

    protected string $slugSource = 'name';

    protected $fillable = ['name', 'slug', 'description', 'icon', 'sort_order'];

    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class);
    }
}
