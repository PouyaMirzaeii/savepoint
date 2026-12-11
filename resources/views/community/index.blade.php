<x-app-layout :title="__('Community')">
    <section class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold">{{ __('Community') }}</h1>
                <p class="mt-2 text-muted">{{ __('Discuss games with other players') }}</p>
            </div>
            @auth
                <a href="{{ route('community.create') }}" class="btn-primary">{{ __('New topic') }}</a>
            @else
                <a href="{{ route('login') }}" class="btn-outline">{{ __('Log in to start a topic') }}</a>
            @endauth
        </div>

        <div class="mt-8 flex flex-wrap gap-2 text-sm">
            <a href="{{ route('community', ['sort' => $sort]) }}"
               class="rounded-full border px-4 py-1.5 transition {{ ! $active ? 'border-accent bg-accent text-accent-ink' : 'border-line text-muted hover:text-ink' }}">{{ __('All') }}</a>
            @foreach ($categories as $c)
                <a href="{{ route('community', ['category' => $c->slug, 'sort' => $sort]) }}"
                   class="rounded-full border px-4 py-1.5 transition {{ $active?->id === $c->id ? 'border-accent bg-accent text-accent-ink' : 'border-line text-muted hover:text-ink' }}">{{ $c->name }}</a>
            @endforeach
        </div>

        <div class="mt-4 flex gap-4 text-xs">
            @foreach (['latest' => __('Latest activity'), 'popular' => __('Most popular')] as $key => $label)
                <a href="{{ route('community', ['category' => $active?->slug, 'sort' => $key]) }}"
                   class="transition {{ $sort === $key ? 'font-semibold text-accent' : 'text-muted hover:text-ink' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="mt-6 divide-y divide-line overflow-hidden rounded-2xl border border-line bg-surface">
            @forelse ($discussions as $d)
                <a href="{{ route('community.show', $d->slug) }}" class="flex items-start gap-4 p-4 transition hover:bg-surface-2">
                    <div class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full bg-accent/15 text-sm font-semibold text-accent">
                        @if ($d->author->avatar_url)
                            <img src="{{ $d->author->avatar_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                        @else
                            {{ $d->author->initial }}
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <h2 class="font-semibold leading-7">
                            @if ($d->is_pinned)<span class="me-1 text-xs text-accent">📌 {{ __('Pinned') }}</span>@endif
                            @if ($d->is_locked)<span class="me-1 text-xs text-muted">🔒</span>@endif
                            {{ $d->title }}
                        </h2>
                        <p class="mt-1 text-xs text-muted">
                            {{ $d->author->name }} · {{ $d->category->name }} · {{ $d->last_activity_at?->diffForHumans() ?? $d->created_at->diffForHumans() }}
                        </p>
                    </div>

                    <div class="shrink-0 text-end text-xs text-muted">
                        <div>{{ number_format($d->replies_count) }} {{ __('replies') }}</div>
                        <div class="mt-1">{{ number_format($d->likes_count) }} ♥</div>
                    </div>
                </a>
            @empty
                <p class="p-6 text-muted">{{ __('No topics yet. Start the first one!') }}</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $discussions->links() }}</div>
    </section>
</x-app-layout>
