<x-app-layout :title="__('Search')">
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl font-bold">{{ __('Search') }}</h1>

        <form method="GET" action="{{ route('search') }}" class="mt-6 flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ $q }}" maxlength="100"
                   placeholder="{{ __('Search articles, games, tags, authors…') }}"
                   class="field min-w-[12rem] flex-1">
            <select name="type" class="field !w-auto">
                <option value="">{{ __('All types') }}</option>
                @foreach (['article' => __('Articles'), 'news' => __('Gaming News'), 'review' => __('Reviews')] as $key => $label)
                    <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary">{{ __('Search') }}</button>
        </form>

        @if ($results === null)
            <p class="mt-10 text-muted">{{ __('Type at least 2 characters to search.') }}</p>
        @elseif ($results->isEmpty())
            <p class="mt-10 text-muted">{{ __('No results for') }} «{{ $q }}»</p>
        @else
            <p class="mt-8 text-sm text-muted">{{ number_format($results->total()) }} {{ __('results') }}</p>

            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($results as $item)
                    <x-site.article-card :article="$item" />
                @endforeach
            </div>

            <div class="mt-10">{{ $results->links() }}</div>
        @endif
    </section>
</x-app-layout>
