<x-app-layout :title="__('Home')">
    {{-- TEMPORARY landing: the real homepage (hero article, feeds, popular games…) is built in Phase 3 --}}
    <section class="hero-glow relative isolate overflow-hidden border-b border-line">
        <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 sm:py-32 lg:px-8">
            <p class="mb-5 inline-flex animate-fade-up items-center gap-2 rounded-full border border-line bg-surface/70 px-3 py-1 text-xs font-medium text-muted">
                <span class="h-1.5 w-1.5 rounded-full bg-hot"></span>
                {{ __('Independent gaming magazine') }}
            </p>

            <h1 class="max-w-3xl animate-fade-up font-display text-4xl font-bold leading-[1.2] tracking-tight [animation-delay:80ms] sm:text-6xl">
                {{ __('Every game tells a story.') }}
                <span class="text-accent">{{ __('We write it down.') }}</span>
            </h1>

            <p class="mt-6 max-w-xl animate-fade-up text-lg leading-8 text-muted [animation-delay:160ms]">
                {{ __('Reviews, deep dives and news from Elden Ring to Clair Obscur, with a community that actually plays.') }}
            </p>

            <div class="mt-10 flex animate-fade-up flex-wrap gap-3 [animation-delay:240ms]">
                <a href="{{ route('articles') }}" class="btn-primary px-5 py-2.5">{{ __('Read articles') }}</a>
                <a href="{{ route('community') }}" class="btn-outline px-5 py-2.5">{{ __('Join the community') }}</a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['gamepad-2', __('Reviews'), __('Scored, honest and detailed.'), route('reviews')],
                ['newspaper', __('Gaming News'), __('What happened this week.'), route('news')],
                ['message-circle', __('Community'), __('Talk games with other players.'), route('community')],
            ] as [$icon, $title, $text, $url])
                <a href="{{ $url }}" class="group rounded-2xl border border-line bg-surface p-6 shadow-card transition hover:-translate-y-0.5 hover:border-accent/50">
                    <span class="grid h-10 w-10 place-items-center rounded-lg bg-accent/10 text-accent transition group-hover:bg-accent group-hover:text-accent-ink">
                        <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-semibold">{{ $title }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ $text }}</p>
                </a>
            @endforeach
        </div>
    </section>
</x-app-layout>
