<x-app-layout title="نظر مخاطبان">
<style>
    .op-title { font-size: clamp(1.6rem, 3.5vw, 2.4rem); line-height: 1.7; font-weight: 900;
        background: linear-gradient(90deg, #22d3ee, #8b5cf6, #f43f5e, #22d3ee); background-size: 300% 100%;
        -webkit-background-clip: text; background-clip: text; color: transparent; animation: op-flow 9s linear infinite; }
    @keyframes op-flow { to { background-position: -300% 0; } }
    .op-stat { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .9rem; border: 1px solid rgb(var(--c-line));
        border-radius: 999px; background: rgb(var(--c-surface) / .75); font-size: .8rem; color: rgb(var(--c-muted)); }
    .op-stat b { font-size: 1rem; font-weight: 900; color: rgb(var(--c-accent)); }
    .op-chip { padding: .4rem 1rem; border: 1px solid rgb(var(--c-line)); border-radius: 999px;
        background: rgb(var(--c-surface) / .8); font-size: .8rem; font-weight: 700; color: rgb(var(--c-muted)); transition: .25s; }
    .op-chip:hover { color: rgb(var(--c-ink)); transform: translateY(-2px); }
    .op-chip.is-on { color: #fff; border-color: transparent; background: linear-gradient(120deg, #8b5cf6, #6366f1);
        box-shadow: 0 10px 24px -10px #8b5cf6; }

    .op-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 1.25rem; }
    .op-card { position: relative; cursor: pointer; display: flex; flex-direction: column; width: min(100%, 22rem); overflow: hidden; border-radius: 1.1rem;
        border: 1px solid hsl(var(--h) 70% 60% / .35); transition: transform .3s, box-shadow .3s, border-color .3s;
        background: linear-gradient(165deg, hsl(var(--h) 75% 55% / .17), rgb(var(--c-surface) / .96) 45%); }
    .op-card:hover { transform: translateY(-6px); border-color: hsl(var(--h) 85% 65%);
        box-shadow: 0 24px 45px -22px hsl(var(--h) 85% 55% / .85); }
    .op-avatar { display: grid; place-items: center; flex-shrink: 0; width: 2.4rem; height: 2.4rem; overflow: hidden;
        border-radius: 999px; color: #fff; font-weight: 900; border: 2px solid hsl(var(--h) 80% 70% / .8);
        background: linear-gradient(135deg, hsl(var(--h) 75% 55%), hsl(calc(var(--h) + 50) 70% 40%)); }
    .op-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .op-body { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 4; overflow: hidden;
        overflow-wrap: anywhere; font-size: 1.05rem; font-weight: 600; line-height: 2; }

    .op-media { position: relative; display: block; aspect-ratio: 16 / 9; overflow: hidden; background: linear-gradient(120deg, #312e81, #0e7490); }
    .op-media img, .op-media video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .op-media img { opacity: 0; transition: opacity .7s, transform 5s ease-out; }
    .op-media img.is-live { opacity: 1; }
    .op-card.is-playing .op-media img { transform: scale(1.1); }
    .op-media video { opacity: 0; transition: opacity .35s; }
    .op-card.has-video .op-media video { opacity: 1; }
    .op-media::after { content: ""; position: absolute; inset: 0; background: linear-gradient(to top, rgb(7 8 14 / .95), transparent 70%); }
    .op-name { position: absolute; z-index: 1; inset-inline-start: .7rem; bottom: .9rem; max-width: calc(100% - 1.4rem);
        padding: .3rem .8rem; border-radius: .6rem; color: #fff; font-weight: 900; font-size: 1.15rem; line-height: 1.5;
        background: rgb(0 0 0 / .62); backdrop-filter: blur(6px); border: 1px solid rgb(255 255 255 / .22); }
    .op-stretch::after { content: ""; position: absolute; inset: 0; z-index: 5; }
    .op-card:focus-within { outline: 2px solid #8b5cf6; }
    .op-play { position: absolute; z-index: 1; top: 50%; left: 50%; display: grid; place-items: center; width: 2.8rem; height: 2.8rem;
        padding-left: 3px; transform: translate(-50%, -50%); border-radius: 999px; color: #fff; background: rgb(0 0 0 / .55);
        border: 1px solid rgb(255 255 255 / .5); transition: opacity .3s, transform .3s; }
    .op-card.has-video .op-play { opacity: 0; transform: translate(-50%, -50%) scale(1.5); }
    .op-line { position: absolute; z-index: 2; bottom: 0; left: 0; width: 100%; height: 3px; transform: scaleX(0); transform-origin: left;
        background: linear-gradient(90deg, #22d3ee, #8b5cf6, #f43f5e); }
    @media (prefers-reduced-motion: reduce) { .op-title { animation: none; } }
</style>

@php
    $cards = $groups->flatMap(fn ($group) => $group['comments']->map(fn ($comment) => ['comment' => $comment, 'group' => $group]))
        ->sortByDesc(fn ($card) => $card['comment']->created_at)->values();
@endphp

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6" x-data="{ game: 'all' }">

    <header class="text-center">
        <h1 class="op-title font-display">صدای بازیکن‌ها</h1>
        <div class="mt-3 flex flex-wrap justify-center gap-2">
            <span class="op-stat"><b>{{ $total }}</b>نظر</span>
            <span class="op-stat"><b>{{ $groups->count() }}</b>بازی و موضوع</span>
            <span class="op-stat"><b>{{ $people }}</b>نویسنده</span>
        </div>
    </header>

    @if ($groups->count() > 1)
        <div class="mt-5 flex flex-wrap justify-center gap-2">
            <button type="button" class="op-chip" :class="game === 'all' && 'is-on'" @click="game = 'all'">همه</button>
            @foreach ($groups as $group)
                <button type="button" class="op-chip" dir="auto" :class="game === '{{ $group['key'] }}' && 'is-on'"
                        @click="game = '{{ $group['key'] }}'">{{ \Illuminate\Support\Str::limit($group['title'], 28) }}</button>
            @endforeach
        </div>
    @endif

    @if ($cards->isNotEmpty())
        <div class="op-grid mt-8">
            @foreach ($cards as $card)
                @php
                    $comment = $card['comment'];
                    $group = $card['group'];
                    $url = route('articles.show', $comment->article->slug).'#comments';
                    $answers = $replies->get($comment->id, collect())->count();
                @endphp
                <article class="op-card" data-card style="--h: {{ ($comment->user_id * 67 + $comment->id * 29) % 360 }}"
                         x-show="game === 'all' || game === '{{ $group['key'] }}'" x-transition.opacity>
                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex items-center gap-3">
                            <span class="op-avatar">
                                @if ($comment->user->avatar_url)
                                    <img src="{{ $comment->user->avatar_url }}" alt="">
                                @else
                                    {{ $comment->user->initial }}
                                @endif
                            </span>
                            <div>
                                <p class="text-sm font-bold" dir="auto">{{ $comment->user->name }}</p>
                                <p class="text-xs text-muted">{{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <p class="op-body mt-3 flex-1" dir="{{ preg_match('/\p{Arabic}/u', $comment->body) ? 'rtl' : 'ltr' }}">{{ $comment->body }}</p>

                        <div class="mt-3 flex items-center justify-between text-xs text-muted">
                            <span>♥ {{ $comment->likes_count }}@if ($answers) &nbsp;·&nbsp; {{ $answers }} پاسخ @endif</span>
                            <a href="{{ $url }}" class="op-stretch font-bold text-accent hover:underline">ادامه و پاسخ ←</a>
                        </div>
                    </div>

                    <div class="op-media">
                        @foreach ($group['images'] as $i => $src)
                            <img class="{{ $i === 0 ? 'is-live' : '' }}" alt=""
                                 @if ($i === 0) src="{{ $src }}" loading="lazy" @else data-src="{{ $src }}" @endif>
                        @endforeach
                        @if ($group['clip'])
                            <video data-src="{{ $group['clip'] }}" muted loop playsinline preload="none"></video>
                            <span class="op-play">▶</span>
                        @endif
                        <span class="op-name" dir="auto">{{ $group['title'] }}</span>
                        <i class="op-line"></i>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="panel mx-auto mt-8 max-w-md p-8 text-center">
            <p class="text-4xl">🎮</p>
            <p class="mt-3 text-lg font-bold">هنوز کسی نظری ننوشته</p>
            <p class="mt-2 text-muted">یکی از مطلب‌های پایین رو باز کن و اولین نفر باش.</p>
        </div>
    @endif

    @if ($openPolls->isNotEmpty() || $archivedPolls->isNotEmpty())
        <section class="mt-12" x-show="game === 'all'">
            <h2 class="text-center font-display text-xl font-bold">نظرسنجی‌ها</h2>

            @if ($openPolls->isNotEmpty())
                <div class="mx-auto mt-6 max-w-2xl space-y-5">
                    @foreach ($openPolls as $poll)
                        @include('polls._card', ['poll' => $poll, 'chosen' => $pollVotes[$poll->id] ?? null])
                    @endforeach
                </div>
            @endif

            @if ($archivedPolls->isNotEmpty())
                <h3 class="mt-10 text-center text-sm font-semibold text-muted">نظرسنجی‌های پایان‌یافته</h3>
                <div class="mx-auto mt-4 max-w-2xl space-y-5">
                    @foreach ($archivedPolls as $poll)
                        @include('polls._card', ['poll' => $poll, 'chosen' => $pollVotes[$poll->id] ?? null])
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if ($waiting->isNotEmpty())
        <section class="mt-12" x-show="game === 'all'">
            <h2 class="font-display text-xl">منتظر نظر تو</h2>
            <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach ($waiting as $article)
                    @php $cover = $article->cover_image ?: $article->game?->cover_image; @endphp
                    <a href="{{ route('articles.show', $article->slug) }}#comments"
                       class="group overflow-hidden rounded-xl border border-line bg-surface transition hover:-translate-y-1 hover:border-accent">
                        <span class="block aspect-video overflow-hidden bg-surface-2">
                            @if ($cover)
                                <img src="{{ asset('storage/'.$cover) }}" alt="" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                            @endif
                        </span>
                        <span class="block p-3 text-xs font-bold leading-6" dir="{{ \App\Support\Bidi::dir($article->title) }}">{{ \App\Support\Bidi::isolate($article->title) }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>

<script>
(() => {
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const touch = matchMedia('(hover: none)').matches;

    document.querySelectorAll('[data-card]').forEach((card) => {
        const images = [...card.querySelectorAll('.op-media img')];
        const video = card.querySelector('video');
        const line = card.querySelector('.op-line');
        let current = 0, timer = null;

        const show = (n) => {
            if (!images.length) return;
            const next = n % images.length;
            if (!images[next].naturalWidth) return; // not downloaded yet
            images[current].classList.remove('is-live');
            current = next;
            images[current].classList.add('is-live');
        };
        // No clip (or it cannot play): run a picture slideshow instead.
        const slideshow = () => {
            if (timer || !card.classList.contains('is-playing')) return;
            images.forEach((img) => { if (img.dataset.src) { img.src = img.dataset.src; delete img.dataset.src; } });
            timer = setInterval(() => show(current + 1), 1600);
        };
        const play = () => {
            if (calm) return;
            card.classList.add('is-playing');
            if (!video) return slideshow();
            if (!video.src) video.src = video.dataset.src;
            video.muted = true;
            video.play().catch((error) => { if (error.name !== 'AbortError') slideshow(); });
        };
        const stop = () => {
            card.classList.remove('is-playing', 'has-video');
            clearInterval(timer); timer = null;
            if (video) video.pause();
            show(0);
        };

        if (video) {
            video.addEventListener('playing', () => card.classList.add('has-video'));
            video.addEventListener('error', slideshow);
            video.addEventListener('timeupdate', () => { line.style.transform = `scaleX(${video.currentTime / video.duration || 0})`; });
        }
        if (touch) {
            new IntersectionObserver(([entry]) => entry.isIntersecting ? play() : stop(), { threshold: .9 }).observe(card);
            return;
        }
        card.addEventListener('mouseenter', play);
        card.addEventListener('mouseleave', stop);
    });
})();
</script>
</x-app-layout>
