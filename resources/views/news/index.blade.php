<x-app-layout :title="__('Gaming News')">
@php
    $picture = function ($n) {
        $file = $n->cover_image ?: "news/{$n->slug}.jpg";
        return file_exists(storage_path("app/public/{$file}")) ? $file : $n->game?->cover_image;
    };
    // slides with a real picture come first
    $slides = $pool->sortByDesc(fn ($n) => $picture($n) ? 1 : 0)->take(7)->values();
    $hue = fn ($text) => crc32((string) $text) % 360;
@endphp

<style>
    .nw-hero { position: relative; overflow: hidden; border-radius: 1.25rem; direction: ltr; touch-action: pan-y; background: #0b0b10; }
    .nw-track { display: flex; transition: transform .7s cubic-bezier(.25,.8,.25,1); }
    .nw-slide { position: relative; flex: 0 0 100%; aspect-ratio: 16 / 7; min-height: 15rem; overflow: hidden; }
    .nw-slide img, .nw-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .nw-shade { position: absolute; inset: 0; background: linear-gradient(to top, rgba(8,8,12,.95), rgba(8,8,12,.25) 55%, transparent); }
    .nw-caption { position: absolute; left: 0; right: 0; bottom: 2.75rem; padding: 0 1.75rem; color: #fff; direction: rtl; }
    .nw-dots { position: absolute; left: 0; right: 0; bottom: .9rem; display: flex; justify-content: center; gap: .5rem; }
    .nw-dot { width: .6rem; height: .6rem; border-radius: 99px; background: rgba(255,255,255,.45); transition: all .3s; }
    .nw-dot.on { width: 1.8rem; background: #facc15; }
    .nw-grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fill, minmax(18rem, 1fr)); }
    .nw-thumb { position: relative; display: block; aspect-ratio: 16 / 9; overflow: hidden; }
    .nw-thumb img { transition: transform .6s; }
    .nw-card { transition: transform .3s; }
    .nw-card:hover { transform: translateY(-6px); }
    .nw-card:hover img { transform: scale(1.08); }
    @media (prefers-reduced-motion: reduce) { .nw-track, .nw-card, .nw-thumb img { transition: none; } }
</style>

<section class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <h1 class="font-display text-3xl font-bold">{{ __('Gaming News') }}</h1>
    <p class="mt-1 text-muted">{{ __('Latest news from the gaming world') }}</p>

    @if ($news->isEmpty() && ! $source)
        <p class="mt-10 text-muted">{{ __('Nothing here yet.') }}</p>
    @else
        <div class="nw-hero mt-6 shadow-card"
             x-data="{ i: 0, n: {{ $slides->count() }}, x: null, moved: false, timer: null,
                init() { this.play() },
                play() { clearInterval(this.timer); this.timer = setInterval(() => this.i = (this.i + 1) % this.n, 4000) },
                go(k) { this.i = (k + this.n) % this.n; this.play() },
                down(e) { this.x = e.clientX; this.moved = false },
                up(e) { if (this.x === null) return; const d = e.clientX - this.x; this.x = null;
                        if (Math.abs(d) > 40) { this.moved = true; this.go(this.i + (d < 0 ? 1 : -1)) } } }"
             @pointerdown="down($event)" @pointerup="up($event)" @pointercancel="x = null" @dragstart.prevent>
            <div class="nw-track" :style="`transform: translateX(-${i * 100}%)`">
                @foreach ($slides as $item)
                    <a class="nw-slide" href="{{ route('articles.show', $item->slug) }}" @click="if (moved) $event.preventDefault()"
                       style="background: linear-gradient(135deg, hsl({{ $hue($item->slug) }} 60% 30%), hsl({{ $hue($item->title) }} 60% 10%))">
                        @if ($picture($item)) <img src="{{ asset('storage/'.$picture($item)) }}" alt="{{ $item->title }}"> @endif
                        <span class="nw-shade"></span>
                        <span class="nw-caption">
                            <span class="rounded-full bg-accent px-3 py-1 text-xs">{{ $item->subtitle }}</span>
                            <span class="mt-3 block font-display text-2xl font-bold leading-10">{{ $item->title }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
            <div class="nw-dots" @pointerdown.stop @pointerup.stop>
                @foreach ($slides as $k => $item)
                    <button type="button" class="nw-dot" :class="{ on: i === {{ $k }} }" @click="go({{ $k }})" aria-label="{{ $item->title }}"></button>
                @endforeach
            </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-2">
            <a href="{{ route('news') }}" class="rounded-full border border-line px-4 py-1.5 text-sm {{ $source ? '' : 'bg-accent text-white' }}">همه</a>
            @foreach ($sources as $g)
                <a href="{{ route('news', ['source' => $g]) }}"
                   class="rounded-full border border-line px-4 py-1.5 text-sm {{ $source === $g ? 'bg-accent text-white' : '' }}">{{ $g }}</a>
            @endforeach
        </div>

        <div class="nw-grid mt-6" id="nwGrid">
            @include('news._cards')
        </div>

        @if ($news->hasMorePages())
            <div class="mt-10 flex flex-wrap items-center justify-center gap-3"
                 x-data="{ first: @js($news->nextPageUrl()), next: @js($news->nextPageUrl()), loading: false, base: 0, expanded: false,
                    init() { this.base = document.getElementById('nwGrid').children.length },
                    async more() {
                        this.loading = true;
                        try {
                            const u = new URL(this.next, location.href);
                            u.searchParams.set('partial', 1);
                            const r = await fetch(u);
                            document.getElementById('nwGrid').insertAdjacentHTML('beforeend', await r.text());
                            this.expanded = true;
                            if (r.headers.get('X-Has-More') === '1') {
                                const n = new URL(this.next, location.href);
                                n.searchParams.set('page', Number(n.searchParams.get('page')) + 1);
                                this.next = n.toString();
                            } else { this.next = null }
                        } finally { this.loading = false }
                    },
                    less() {
                        const g = document.getElementById('nwGrid');
                        while (g.children.length > this.base) g.lastElementChild.remove();
                        this.next = this.first;
                        this.expanded = false;
                        g.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } }">
                <button type="button" x-show="next" @click="more()" :disabled="loading"
                        class="rounded-full border border-line bg-surface px-8 py-2.5 text-sm shadow-card transition hover:border-accent hover:text-accent disabled:opacity-50">
                    <span x-show="!loading">نمایش خبرهای بیشتر</span>
                    <span x-show="loading" x-cloak>در حال بارگذاری…</span>
                </button>
                <button type="button" x-show="expanded" x-cloak @click="less()"
                        class="rounded-full border border-line bg-surface px-8 py-2.5 text-sm shadow-card transition hover:border-accent hover:text-accent">
                    نمایش خبرهای کمتر
                </button>
            </div>
        @endif
    @endif
</section>
</x-app-layout>
