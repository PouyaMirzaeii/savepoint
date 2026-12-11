<x-app-layout :title="__('Polls')">
    <section class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl font-bold">{{ __('Polls') }}</h1>
        <p class="mt-2 text-muted">{{ __('Have your say on the games you care about') }}</p>

        @if ($open->isEmpty())
            <p class="mt-10 text-muted">{{ __('No open polls right now.') }}</p>
        @else
            <div class="mt-8 grid gap-5 md:grid-cols-2">
                @foreach ($open as $poll)
                    @include('polls._card', ['poll' => $poll, 'chosen' => $votes[$poll->id] ?? null])
                @endforeach
            </div>
        @endif

        @if ($archived->isNotEmpty())
            <h2 class="mt-14 font-display text-xl font-bold">{{ __('Archive') }}</h2>
            <div class="mt-6 grid gap-5 md:grid-cols-2">
                @foreach ($archived as $poll)
                    @include('polls._card', ['poll' => $poll, 'chosen' => $votes[$poll->id] ?? null])
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
