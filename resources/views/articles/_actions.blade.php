<div class="mt-10 flex flex-wrap items-center gap-3 border-t border-line pt-6"
     x-data="{
        liked: @js($liked),
        likes: @js((int) $article->likes_count),
        bookmarked: @js($bookmarked),
        busy: false,
        urls: { like: @js(route('articles.like', $article->slug)), bookmark: @js(route('articles.bookmark', $article->slug)) },
        async send(kind) {
            if (this.busy) return;
            this.busy = true;
            try {
                const res = await fetch(this.urls[kind], {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('failed');
                const data = await res.json();
                if (kind === 'like') { this.liked = data.liked; this.likes = data.count; }
                else {
                    this.bookmarked = data.bookmarked;
                    window.toast(this.bookmarked ? @js(__('Saved to bookmarks')) : @js(__('Removed from bookmarks')), 'info');
                }
            } catch (e) {
                window.toast(@js(__('Something went wrong')), 'error');
            }
            this.busy = false;
        }
     }">

    @auth
        <button type="button" @click="send('like')" :aria-pressed="liked"
                class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm transition"
                :class="liked ? 'border-hot/60 bg-hot/10 text-hot' : 'border-line text-muted hover:text-ink'">
            <svg class="h-4 w-4" viewBox="0 0 24 24" :fill="liked ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            <span>{{ __('Like') }}</span>
            <span x-text="likes" class="text-xs"></span>
        </button>

        <button type="button" @click="send('bookmark')" :aria-pressed="bookmarked"
                class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm transition"
                :class="bookmarked ? 'border-accent/60 bg-accent/10 text-accent' : 'border-line text-muted hover:text-ink'">
            <svg class="h-4 w-4" viewBox="0 0 24 24" :fill="bookmarked ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
            <span>{{ __('Bookmark') }}</span>
        </button>
    @else
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full border border-line px-4 py-2 text-sm text-muted transition hover:text-ink">
            {{ __('Like') }} · {{ number_format($article->likes_count) }}
        </a>
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full border border-line px-4 py-2 text-sm text-muted transition hover:text-ink">
            {{ __('Bookmark') }}
        </a>
    @endauth

    <a href="#comments" class="text-sm text-muted transition hover:text-ink">{{ __('Comments') }} ({{ number_format($article->comments_count) }})</a>
</div>
