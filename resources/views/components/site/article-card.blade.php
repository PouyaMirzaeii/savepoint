@props(['article'])
@php $img = $article->cover_image ?: $article->game?->cover_image; @endphp

<article class="group overflow-hidden rounded-2xl border border-line bg-surface shadow-card transition hover:-translate-y-0.5 hover:border-accent/50">
    <a href="{{ route('articles.show', $article->slug) }}" class="block aspect-[460/215] w-full overflow-hidden bg-accent/10">
        @if ($img)
            <img src="{{ asset('storage/'.$img) }}" alt="{{ $article->title }}" loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="grid h-full place-items-center text-accent"><i data-lucide="gamepad-2" class="h-8 w-8"></i></div>
        @endif
    </a>

    <div class="p-6">
        <div class="flex items-center gap-2 text-xs">
            <span class="font-semibold" style="color: {{ $article->category->color }}">{{ $article->category->name }}</span>
            <span class="text-muted">· {{ __(':n min read', ['n' => $article->reading_time]) }}</span>
        </div>

        <h2 class="mt-2 font-display text-lg font-semibold leading-8">
            <a href="{{ route('articles.show', $article->slug) }}" class="transition hover:text-accent">{{ $article->title }}</a>
        </h2>

        <p class="mt-2 text-sm leading-7 text-muted">{{ str($article->excerpt)->limit(120) }}</p>

        <p class="mt-4 text-xs text-muted">{{ $article->author->name }} · {{ $article->published_at->translatedFormat('j F Y') }}</p>
    </div>
</article>
