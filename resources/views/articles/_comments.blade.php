<style>
    .cm-band { position: relative; margin-top: 4rem; padding: 3.5rem 0 4.5rem; overflow: hidden; isolation: isolate;
        border-block: 1px solid rgb(var(--c-line));
        background: linear-gradient(180deg, rgb(var(--c-surface) / .55), rgb(var(--c-surface-2) / .85)); }
    .cm-band::before { content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background: radial-gradient(34rem circle at 12% 0%, rgb(139 92 246 / .22), transparent 60%),
                    radial-gradient(30rem circle at 90% 100%, rgb(34 211 238 / .16), transparent 60%),
                    radial-gradient(rgb(255 255 255 / .06) 1px, transparent 1px);
        background-size: auto, auto, 22px 22px; }
    .cm-head { display: flex; align-items: center; gap: .9rem; }
    .cm-head h2 { font-size: 1.9rem; font-weight: 900; }
    .cm-count { padding: .2rem .9rem; border-radius: 999px; font-size: 1rem; font-weight: 800; color: #fff;
        background: linear-gradient(120deg, #8b5cf6, #22d3ee); }
    .cm-form { margin-top: 1.5rem; padding: 1.1rem; border-radius: 1.25rem; border: 1px solid rgb(var(--c-line));
        background: rgb(var(--c-surface) / .8); backdrop-filter: blur(10px); transition: border-color .3s, box-shadow .3s; }
    .cm-form:focus-within { border-color: #8b5cf6; box-shadow: 0 0 0 4px rgb(139 92 246 / .15), 0 20px 40px -25px #8b5cf6; }
    .cm-list { display: grid; gap: 1.1rem; margin-top: 2.5rem; padding-top: 2rem; border-top: 1px dashed rgb(var(--c-line)); }
    .cm-card { position: relative; padding: 1.25rem 1.4rem; border-radius: 1.2rem; overflow: hidden;
        border: 1px solid hsl(var(--h) 70% 60% / .3); border-inline-start: 5px solid hsl(var(--h) 80% 62%);
        background: linear-gradient(150deg, hsl(var(--h) 75% 55% / .14), rgb(var(--c-surface) / .95) 55%);
        transition: transform .25s, box-shadow .25s, border-color .25s; }
    .cm-card:hover { transform: translateY(-3px); border-color: hsl(var(--h) 80% 65% / .8);
        box-shadow: 0 18px 36px -24px hsl(var(--h) 85% 55%); }
    .cm-card.is-reply { padding: 1rem 1.1rem; background: rgb(var(--c-surface-2) / .7); }
    .cm-avatar { display: grid; place-items: center; flex-shrink: 0; width: 2.9rem; height: 2.9rem; overflow: hidden;
        border-radius: 999px; color: #fff; font-weight: 900; border: 2px solid hsl(var(--h) 80% 70% / .8);
        background: linear-gradient(135deg, hsl(var(--h) 75% 55%), hsl(calc(var(--h) + 50) 70% 40%)); }
    .cm-card.is-reply .cm-avatar { width: 2.3rem; height: 2.3rem; font-size: .85rem; }
    .cm-name { font-weight: 800; }
    .cm-text { margin-top: 1rem; padding-inline-start: .15rem; font-size: 1.05rem; line-height: 2.1; white-space: pre-line; overflow-wrap: anywhere; }
    .cm-actions { display: flex; gap: .6rem; margin-top: 1rem; font-size: .8rem; }
    .cm-actions button { padding: .25rem .8rem; border-radius: 999px; border: 1px solid rgb(var(--c-line)); color: rgb(var(--c-muted)); transition: .2s; }
    .cm-actions button:hover { color: #fff; border-color: transparent; background: hsl(var(--h) 75% 52%); }
    .cm-replies { display: grid; gap: .8rem; margin-top: 1.1rem; padding-inline-start: 1rem; border-inline-start: 2px solid hsl(var(--h) 70% 60% / .4); }
</style>

<section id="comments" class="cm-band scroll-mt-24">
    <div class="mx-auto max-w-3xl px-4 sm:px-6">
        <div class="cm-head">
            <h2 class="font-display">{{ __('Comments') }}</h2>
            <span class="cm-count">{{ number_format($article->comments_count) }}</span>
        </div>

        @auth
            <form method="POST" action="{{ route('articles.comments.store', $article->slug) }}" class="cm-form">
                @csrf
                <textarea name="body" rows="3" class="field" required minlength="2" maxlength="2000"
                          placeholder="{{ __('Write a comment…') }}">{{ old('parent_id') ? '' : old('body') }}</textarea>
                @if (! old('parent_id'))
                    <x-admin.error name="body" />
                @endif
                <button type="submit" class="btn-primary mt-3 px-6">{{ __('Post comment') }}</button>
            </form>
        @else
            <p class="cm-form text-sm text-muted">
                <a href="{{ route('login') }}" class="font-bold text-accent hover:underline">{{ __('Log in to comment') }}</a>
            </p>
        @endauth

        <div class="cm-list">
            @forelse ($comments as $comment)
                <x-site.comment :comment="$comment" :article="$article">
                    @if ($comment->replies->isNotEmpty())
                        <div class="cm-replies">
                            @foreach ($comment->replies as $item)
                                <x-site.comment :comment="$item" :article="$article" :reply="true" />
                            @endforeach
                        </div>
                    @endif
                </x-site.comment>
            @empty
                <p class="text-center text-muted">{{ __('Be the first to comment.') }}</p>
            @endforelse
        </div>
    </div>
</section>
