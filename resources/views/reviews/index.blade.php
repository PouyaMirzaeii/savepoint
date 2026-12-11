<x-app-layout :title="__('Reviews')">
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl font-bold">{{ __('Reviews') }}</h1>
        <p class="mt-2 text-muted">{{ __('In-depth reviews with scores and verdicts') }}</p>

        <div class="mt-8 flex flex-wrap gap-2 text-sm">
            @foreach (['latest' => __('Newest'), 'score' => __('Highest score')] as $key => $label)
                <a href="{{ route('reviews', ['sort' => $key]) }}"
                   class="rounded-full border px-4 py-1.5 transition {{ $sort === $key ? 'border-accent bg-accent text-accent-ink' : 'border-line text-muted hover:text-ink' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($articles as $item)
                <div class="relative">
                    <x-site.article-card :article="$item" />
                    @if ($item->review)
                        @php $s = (float) $item->review->score; @endphp
                        <span dir="ltr"
                              class="absolute end-3 top-3 grid h-11 w-11 place-items-center rounded-xl font-display text-lg font-bold text-white shadow-card {{ $s >= 8 ? 'bg-emerald-500' : ($s >= 6 ? 'bg-amber-500' : 'bg-hot') }}">{{ number_format($s, 1) }}</span>
                    @endif
                </div>
            @empty
                <p class="text-muted sm:col-span-2 lg:col-span-3">{{ __('Nothing here yet.') }}</p>
            @endforelse
        </div>

        <div class="mt-10">{{ $articles->links() }}</div>
    </section>
</x-app-layout>
