<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

// role_id و is_banned عمداً در fillable نیستند (امنیت: کاربر نباید نقش خودش را عوض کند)
#[Fillable(['name', 'username', 'email', 'password', 'avatar', 'bio'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_banned' => 'boolean',
        ];
    }

    /**
     * هر کاربر تازه به‌طور پیش‌فرض نقش «user» می‌گیرد.
     */
    protected static function booted(): void
    {
        static::creating(function (User $user) {
            $user->role_id ??= Role::where('slug', Role::USER)->value('id');
        });
    }

    // ------------------------------------------------------------------
    // نقش‌ها و دسترسی‌ها
    // ------------------------------------------------------------------

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(string ...$slugs): bool
    {
        return in_array($this->role?->slug, $slugs, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::ADMIN);
    }

    public function isEditor(): bool
    {
        return $this->hasRole(Role::EDITOR);
    }

    /** ادمین و سردبیر وارد پنل مدیریت می‌شوند. */
    public function canAccessDashboard(): bool
    {
        return $this->hasRole(Role::ADMIN, Role::EDITOR);
    }

    // ------------------------------------------------------------------
    // روابط
    // ------------------------------------------------------------------

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class);
    }

    public function discussionReplies(): HasMany
    {
        return $this->hasMany(DiscussionReply::class);
    }

    public function likedArticles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_likes')->withTimestamps();
    }

    public function bookmarkedArticles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'bookmarks')->withTimestamps();
    }

    public function gameRatings(): HasMany
    {
        return $this->hasMany(GameRating::class);
    }

    public function pollVotes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    // ------------------------------------------------------------------
    // Scopeها
    // ------------------------------------------------------------------

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_banned', false);
    }

    public function scopeWithRole(Builder $query, string $slug): Builder
    {
        return $query->whereHas('role', fn (Builder $q) => $q->where('slug', $slug));
    }

    // ------------------------------------------------------------------
    // Accessorها
    // ------------------------------------------------------------------

    /** آدرس آواتار؛ اگر آواتار نداشت null برمی‌گردد (در view حرف اول نام نمایش داده می‌شود). */
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? asset('storage/'.$this->avatar) : null;
    }

    /** حرف اول نام برای آواتار پیش‌فرض. */
    public function getInitialAttribute(): string
    {
        return Str::upper(Str::substr($this->name ?: $this->username, 0, 1));
    }
}