@php
    $picture = function ($n) {
        $file = $n->cover_image ?: "news/{$n->slug}.jpg";
        return file_exists(storage_path("app/public/{$file}")) ? $file : $n->game?->cover_image;
    };
    $hue = fn ($text) => crc32((string) $text) % 360;
@endphp
<article class="nw-card overflow-hidden rounded-2xl border border-line bg-surface shadow-card">
    <a href="{{ route('articles.show', $item->slug) }}" class="nw-thumb"
       style="background: linear-gradient(135deg, hsl({{ $hue($item->slug) }} 60% 30%), hsl({{ $hue($item->title) }} 60% 10%))">
        @if ($picture($item)) <img src="{{ asset('storage/'.$picture($item)) }}" alt="{{ $item->title }}" loading="lazy"> @endif
    </a>
    <div class="p-5">
        <p class="text-xs text-muted"><span class="text-accent">{{ $item->subtitle }}</span> · {{ $item->published_at->translatedFormat('j F Y') }}</p>
        <h2 class="mt-2 font-display text-lg font-semibold leading-8">
            <a href="{{ route('articles.show', $item->slug) }}" class="hover:text-accent">{{ $item->title }}</a>
        </h2>
        <p class="mt-2 text-sm leading-7 text-muted">{{ $item->excerpt }}</p>
    </div>
</article>
