<x-app-layout :title="__('Home')">
    @php $featuredImg = $featured?->cover_image ?: $featured?->game?->cover_image; @endphp

    {{-- Hero + featured article --}}
    <section class="hero-glow relative isolate overflow-hidden border-b border-line">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
            <div>
                <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-line bg-surface/70 px-3 py-1 text-xs font-medium text-muted">
                    <span class="h-1.5 w-1.5 rounded-full bg-hot"></span>
                    {{ __('Independent gaming magazine') }}
                </p>

                <h1 class="font-display text-4xl font-bold leading-[1.3] tracking-tight sm:text-5xl">
                    {{ __('Every game tells a story.') }}
                    <span class="text-accent">{{ __('We write it down.') }}</span>
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-8 text-muted">
                    {{ __('Reviews, deep dives and news from Elden Ring to Clair Obscur, with a community that actually plays.') }}
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('articles') }}" class="btn-primary px-5 py-2.5">{{ __('Read articles') }}</a>
                    <a href="{{ route('community') }}" class="btn-outline px-5 py-2.5">{{ __('Join the community') }}</a>
                </div>
            </div>

            @if ($featured)
                <a href="{{ route('articles.show', $featured->slug) }}"
                   class="group relative block overflow-hidden rounded-3xl border border-line bg-surface shadow-card">
                    <div class="aspect-[16/10] w-full bg-accent/10">
                        @if ($featuredImg)
                            <img src="{{ asset('storage/'.$featuredImg) }}" alt="{{ $featured->title }}"
                                 class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        @endif
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6">
                        <span class="rounded-full bg-accent px-2.5 py-0.5 text-xs font-semibold text-accent-ink">{{ __('Featured') }}</span>
                        <h2 class="mt-3 font-display text-2xl font-bold leading-9 text-white">{{ $featured->title }}</h2>
                        <p class="mt-2 line-clamp-2 text-sm leading-7 text-white/80">{{ $featured->excerpt }}</p>
                    </div>
                </a>
            @endif
        </div>
    </section>

    @include('home._hero-slider', ['slides' => $slides])

    {{-- Latest articles --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between">
            <h2 class="font-display text-2xl font-bold">{{ __('Latest articles') }}</h2>
            <a href="{{ route('articles') }}" class="view-all">{{ __('View all') }}</a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($latest as $article)
                <x-site.article-card :article="$article" />
            @empty
                <p class="text-muted">{{ __('No articles yet.') }}</p>
            @endforelse
        </div>
    </section>

    {{-- Editor picks + most read --}}
    @if ($picks->isNotEmpty() || $popular->isNotEmpty())
        <section class="mx-auto grid max-w-7xl gap-10 px-4 pb-16 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div>
                <h2 class="font-display text-2xl font-bold">{{ __('Editor picks') }}</h2>
                <div class="mt-6 space-y-3">
                    @foreach ($picks as $article)
                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="block rounded-xl border border-line bg-surface p-4 transition hover:border-accent/60">
                            <p class="text-xs font-semibold" style="color: {{ $article->category->color }}">{{ $article->category->name }}</p>
                            <p class="mt-1 text-sm font-semibold leading-7">{{ $article->title }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold">{{ __('Most read') }}</h2>
                <div class="mt-6 space-y-3">
                    @foreach ($popular as $i => $article)
                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="flex gap-4 rounded-xl border border-line bg-surface p-4 transition hover:border-accent/60">
                            <span class="font-display text-2xl font-bold text-accent">{{ $i + 1 }}</span>
                            <div>
                                <p class="text-sm font-semibold leading-7">{{ $article->title }}</p>
                                <p class="mt-1 text-xs text-muted">{{ $article->category->name }} · {{ number_format($article->views_count) }} {{ __('views') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Games --}}
    @if ($games->isNotEmpty())
        @if (false) {{-- بخش بازی‌ها؛ از صفحه‌ی خانه برداشته شد، کد سر جایش است --}}
<section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between">
                <h2 class="font-display text-2xl font-bold">{{ __('Games we cover') }}</h2>
                <a href="{{ route('games') }}" class="view-all">{{ __('View all') }}</a>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($games as $game)
                    <a href="{{ route('games') }}" class="game-card group relative block aspect-[460/215] overflow-hidden rounded-2xl border border-line bg-accent/10">
                        @if ($game->cover_image)
                            <img src="{{ asset('storage/'.$game->cover_image) }}" alt="{{ $game->title }}" loading="lazy"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                        <p dir="auto" class="absolute bottom-3 start-4 font-display text-sm font-semibold text-white">{{ $game->title }}</p>
                    </a>
                @endforeach
            </div>
        </section>
@endif
    @endif
</x-app-layout>
