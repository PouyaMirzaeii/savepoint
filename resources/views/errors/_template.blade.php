<x-app-layout :title="$title">
    <section class="mx-auto flex max-w-2xl flex-col items-center px-4 py-24 text-center sm:px-6">
        <p class="font-display text-7xl font-bold text-accent">{{ $code }}</p>
        <h1 class="mt-4 font-display text-3xl font-bold">{{ $title }}</h1>
        <p class="mt-3 text-muted">{{ $text }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ url('/') }}" class="btn-primary">{{ __('Back to home') }}</a>
            <a href="{{ url('/articles') }}" class="rounded-xl border border-line px-5 py-2.5 text-sm text-muted hover:text-ink">{{ __('Browse articles') }}</a>
        </div>
    </section>
</x-app-layout>
