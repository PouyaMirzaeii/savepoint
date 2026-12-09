<x-app-layout :title="__($title)">
    {{-- TEMPORARY placeholder; each page is replaced by its real implementation in Phase 3/4 --}}
    <section class="mx-auto flex max-w-2xl flex-col items-center px-4 py-28 text-center">
        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-accent/10 text-accent">
            <i data-lucide="gamepad-2" class="h-7 w-7"></i>
        </span>
        <h1 class="mt-6 font-display text-3xl font-bold tracking-tight">{{ __($title) }}</h1>
        <p class="mt-3 text-muted">{{ __('This section is being built. Check back soon.') }}</p>
        <a href="{{ route('home') }}" class="btn-outline mt-8">{{ __('Back to home') }}</a>
    </section>
</x-app-layout>
