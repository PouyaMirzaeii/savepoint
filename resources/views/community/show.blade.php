@php
    $me = auth()->user();
    $isStaff = $me?->canAccessDashboard() ?? false;
@endphp

<x-app-layout :title="$discussion->title">
    <article class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <a href="{{ route('community') }}" class="text-sm text-muted transition hover:text-ink">{{ __('Back to community') }}</a>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('community', ['category' => $discussion->category->slug]) }}" class="font-semibold text-accent">{{ $discussion->category->name }}</a>
            @if ($discussion->is_pinned)<span class="text-muted">📌 {{ __('Pinned') }}</span>@endif
            @if ($discussion->is_locked)<span class="text-muted">🔒 {{ __('Locked') }}</span>@endif
        </div>

        <h1 class="mt-3 font-display text-2xl font-bold leading-[1.6] sm:text-3xl">{{ $discussion->title }}</h1>

        <div class="mt-4 flex items-center gap-3 text-xs text-muted">
            <div class="grid h-8 w-8 place-items-center overflow-hidden rounded-full bg-accent/15 text-sm font-semibold text-accent">
                @if ($discussion->author->avatar_url)
                    <img src="{{ $discussion->author->avatar_url }}" alt="" class="h-full w-full object-cover">
                @else
                    {{ $discussion->author->initial }}
                @endif
            </div>
            <span class="font-medium text-ink">{{ $discussion->author->name }}</span>
            <span>{{ $discussion->created_at->diffForHumans() }}</span>
            <span>· {{ number_format($discussion->views_count) }} {{ __('views') }}</span>
        </div>

        <div class="mt-6 whitespace-pre-line break-words leading-8 text-ink/90">{!! \App\Support\Spoiler::render($discussion->body) !!}</div>

        <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-line pt-5"
             x-data="{
                liked: @js($liked),
                count: @js((int) $discussion->likes_count),
                busy: false,
                async toggle() {
                    if (this.busy) return;
                    this.busy = true;
                    try {
                        const res = await fetch(@js(route('community.like', $discussion->slug)), {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
                        });
                        if (!res.ok) throw new Error('failed');
                        const data = await res.json();
                        this.liked = data.liked;
                        this.count = data.count;
                    } catch (e) {
                        window.toast(@js(__('Something went wrong')), 'error');
                    }
                    this.busy = false;
                }
             }">
            @auth
                <button type="button" @click="toggle()" :aria-pressed="liked"
                        class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm transition"
                        :class="liked ? 'border-hot/60 bg-hot/10 text-hot' : 'border-line text-muted hover:text-ink'">
                    <span>{{ __('Like') }}</span>
                    <span x-text="count" class="text-xs"></span>
                </button>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full border border-line px-4 py-2 text-sm text-muted transition hover:text-ink">
                    {{ __('Like') }} · {{ number_format($discussion->likes_count) }}
                </a>
            @endauth

            @if ($me && ($me->id === $discussion->user_id || $isStaff))
                <form method="POST" action="{{ route('community.destroy', $discussion->slug) }}"
                      onsubmit='return confirm(@json(__("Delete this topic?")))'>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-muted transition hover:text-hot">{{ __('Delete') }}</button>
                </form>
            @endif
        </div>

        <section id="replies" class="mt-10 scroll-mt-24">
            <h2 class="font-display text-xl font-bold">
                {{ __('Replies') }} <span class="text-muted">({{ number_format($replies->count()) }})</span>
            </h2>

            <div class="mt-6 space-y-6">
                @forelse ($replies as $reply)
                    <div id="reply-{{ $reply->id }}" class="flex scroll-mt-24 gap-3">
                        <div class="grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-full bg-accent/15 text-sm font-semibold text-accent">
                            @if ($reply->user->avatar_url)
                                <img src="{{ $reply->user->avatar_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                            @else
                                {{ $reply->user->initial }}
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-semibold text-ink">{{ $reply->user->name }}</span>
                                <span class="text-muted">{{ $reply->created_at->diffForHumans() }}</span>
                                @if ($reply->user_id === $discussion->user_id)
                                    <span class="rounded-full border border-accent/40 px-2 py-0.5 text-accent">{{ __('Author') }}</span>
                                @endif
                            </div>

                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-7 text-ink/90">{!! \App\Support\Spoiler::render($reply->body) !!}</p>

                            @if ($me && ($me->id === $reply->user_id || $isStaff))
                                <form method="POST" action="{{ route('community.replies.destroy', $reply) }}" class="mt-2"
                                      onsubmit='return confirm(@json(__("Delete this reply?")))'>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-muted transition hover:text-hot">{{ __('Delete') }}</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted">{{ __('No replies yet.') }}</p>
                @endforelse
            </div>

            <div class="mt-8">
                @if ($discussion->is_locked)
                    <p class="rounded-xl border border-line bg-surface p-4 text-sm text-muted">{{ __('This topic is locked.') }}</p>
                @else
                    @auth
                        <form method="POST" action="{{ route('community.reply', $discussion->slug) }}">
                            @csrf
                            <x-site.spoiler-toolbar target="reply-body" />
                            <textarea id="reply-body" name="body" rows="3" class="field" required minlength="2" maxlength="3000"
                                      placeholder="{{ __('Write a reply…') }}">{{ old('body') }}</textarea>
                            @error('body')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                            <button type="submit" class="btn-primary mt-3 px-5">{{ __('Post reply') }}</button>
                        </form>
                    @else
                        <p class="rounded-xl border border-line bg-surface p-4 text-sm text-muted">
                            <a href="{{ route('login') }}" class="text-accent hover:underline">{{ __('Log in to reply') }}</a>
                        </p>
                    @endauth
                @endif
            </div>
        </section>
    </article>

    <style>
        .sp { display: inline; padding: 0 .35rem; border-radius: .4rem; background: rgba(148,163,184,.22); color: transparent;
              text-shadow: 0 0 9px rgba(226,232,240,.9); cursor: pointer; user-select: none; transition: all .25s; }
        .sp:hover { background: rgba(148,163,184,.34); }
        .sp.on { color: inherit; text-shadow: none; background: rgba(139,92,246,.18); user-select: text; }
    </style>
    <script>
        document.addEventListener('click', e => { const s = e.target.closest('.sp'); if (s) s.classList.toggle('on'); });
        document.addEventListener('keydown', e => {
            if ((e.key === 'Enter' || e.key === ' ') && e.target.classList && e.target.classList.contains('sp')) {
                e.preventDefault(); e.target.classList.toggle('on');
            }
        });
    </script>
</x-app-layout>
