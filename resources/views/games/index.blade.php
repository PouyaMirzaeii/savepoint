<x-app-layout :title="__('Games')">
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl font-bold">{{ __('Games') }}</h1>
        <p class="mt-2 text-muted">{{ __('Games we cover') }}</p>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($games as $game)
                <article class="overflow-hidden rounded-2xl border border-line bg-surface shadow-card transition hover:-translate-y-0.5 hover:border-accent/50">
                    <div class="aspect-[460/215] w-full bg-accent/10">
                        @if ($game->cover_image)
                            <img src="{{ asset('storage/'.$game->cover_image) }}" alt="{{ $game->title }}"
                                 loading="lazy" class="h-full w-full object-cover">
                        @else
                            <div class="grid h-full place-items-center text-accent">
                                <i data-lucide="gamepad-2" class="h-8 w-8"></i>
                            </div>
                        @endif
                    </div>

                    <div class="p-6">
                        <h2 dir="auto" class="font-display text-lg font-semibold">{{ $game->title }}</h2>
                        <p dir="auto" class="mt-1 text-xs text-muted">
                            {{ $game->developer }} · {{ $game->release_date?->year ?? __('Release date TBA') }}
                        </p>

                        <p class="mt-3 text-sm leading-7 text-muted">{{ str($game->description)->limit(140) }}</p>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach ($game->genres ?? [] as $genre)
                                <span class="rounded-full border border-line px-2.5 py-0.5 text-xs text-muted">{{ $genre }}</span>
                            @endforeach
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">{{ $games->links() }}</div>
    </section>
</x-app-layout>
