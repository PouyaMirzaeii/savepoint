<x-app-layout :title="$active?->name ?? __('Articles')">
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl font-bold">{{ $active?->name ?? __('Articles') }}</h1>
        <p class="mt-2 text-muted">{{ __('Reviews, deep dives and guides from the games we love.') }}</p>

        <nav class="mt-8 flex flex-wrap gap-2" aria-label="{{ __('Categories') }}">
            <a href="{{ route('articles') }}"
               class="rounded-full border px-3.5 py-1.5 text-sm transition {{ $active ? 'border-line text-muted hover:text-ink' : 'border-accent bg-accent text-accent-ink' }}">
                {{ __('All') }}
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('articles', ['category' => $category->slug]) }}"
                   class="rounded-full border px-3.5 py-1.5 text-sm transition {{ $active?->id === $category->id ? 'border-accent bg-accent text-accent-ink' : 'border-line text-muted hover:text-ink' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </nav>

        @if ($articles->isEmpty())
            <p class="mt-16 text-center text-muted">{{ __('No articles yet.') }}</p>
        @else
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <x-site.article-card :article="$article" />
                @endforeach
            </div>

            <div class="mt-10">{{ $articles->links() }}</div>
        @endif
    </section>
</x-app-layout>
