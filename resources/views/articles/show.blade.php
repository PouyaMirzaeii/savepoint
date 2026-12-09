<x-app-layout :title="$article->title">
    @php $img = $article->cover_image ?: $article->game?->cover_image; @endphp

    <article class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <header>
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <a href="{{ route('category', $article->category->slug) }}" class="font-semibold"
                   style="color: {{ $article->category->color }}">{{ $article->category->name }}</a>
                <span class="text-muted">{{ $article->published_at->translatedFormat('j F Y') }}</span>
                <span class="text-muted">· {{ __(':n min read', ['n' => $article->reading_time]) }}</span>
            </div>

            <h1 class="mt-4 font-display text-3xl font-bold leading-[1.5] sm:text-4xl">{{ $article->title }}</h1>

            @if ($article->subtitle)
                <p class="mt-3 text-lg text-muted">{{ $article->subtitle }}</p>
            @endif

            <p class="mt-5 text-sm text-muted">
                {{ __('By') }} <span class="font-medium text-ink">{{ $article->author->name }}</span>
                @if ($article->game) · <span dir="auto">{{ $article->game->title }}</span> @endif
            </p>
        </header>

        @if ($img)
            <img src="{{ asset('storage/'.$img) }}" alt="{{ $article->title }}"
                 class="mt-8 w-full rounded-2xl border border-line object-cover">
        @endif

        <div class="article-body mt-10">{!! $article->content !!}</div>

        @if ($article->tags->isNotEmpty())
            <div class="mt-10 flex flex-wrap gap-2">
                @foreach ($article->tags as $tag)
                    <span class="rounded-full border border-line px-3 py-1 text-xs text-muted">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif

        @if ($previous || $next)
            <nav class="mt-12 grid gap-4 border-t border-line pt-8 sm:grid-cols-2">
                @if ($previous)
                    <a href="{{ route('articles.show', $previous->slug) }}" class="rounded-xl border border-line p-4 transition hover:border-accent/60">
                        <span class="text-xs text-muted">{{ __('Previous article') }}</span>
                        <span class="mt-1 block text-sm font-semibold">{{ $previous->title }}</span>
                    </a>
                @endif
                @if ($next)
                    <a href="{{ route('articles.show', $next->slug) }}" class="rounded-xl border border-line p-4 transition hover:border-accent/60 sm:col-start-2">
                        <span class="text-xs text-muted">{{ __('Next article') }}</span>
                        <span class="mt-1 block text-sm font-semibold">{{ $next->title }}</span>
                    </a>
                @endif
            </nav>
        @endif
    </article>

    @if ($related->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-bold">{{ __('Related articles') }}</h2>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $item)
                    <x-site.article-card :article="$item" />
                @endforeach
            </div>
        </section>
    @endif
</x-app-layout>
