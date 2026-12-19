@php
    $open = $poll->isOpen();
    $chosenId = $chosen !== null ? (int) $chosen : null;
    $showResults = $chosenId !== null || ! $open;
    $total = (int) $poll->votes_count;
@endphp

<article class="rounded-2xl border border-line bg-surface p-6 shadow-card">
    <div class="flex items-start justify-between gap-3">
        <h2 class="font-display text-lg font-semibold leading-8">{{ $poll->question }}</h2>
        <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-xs {{ $open ? 'border-emerald-500/40 text-emerald-400' : 'border-line text-muted' }}">
            {{ $open ? __('Open') : __('Closed') }}
        </span>
    </div>

    @if ($poll->description)
        <p class="mt-2 text-sm leading-7 text-muted">{{ $poll->description }}</p>
    @endif

    @if ($showResults)
        <div class="mt-5 space-y-3">
            @foreach ($poll->options as $o)
                @php $pct = $total > 0 ? (int) round($o->votes_count / $total * 100) : 0; @endphp
                <div>
                    <div class="flex justify-between gap-3 text-sm">
                        <span class="{{ $chosenId === $o->id ? 'font-semibold text-accent' : '' }}">
                            {{ $o->label }}@if ($chosenId === $o->id) ✓@endif
                        </span>
                        <span dir="ltr" class="text-muted">{{ $pct }}%</span>
                    </div>
                    <div class="mt-1 h-2 overflow-hidden rounded-full bg-surface-2">
                        <div class="h-2 rounded-full bg-accent" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    @if ($open && $chosenId !== null && auth()->check())
        <div x-data="{ change: false }" class="mt-5">
            <button type="button" x-show="!change" @click="change = true" class="text-sm text-accent hover:underline">{{ __('Change vote') }}</button>
            <form x-show="change" x-cloak method="POST" action="{{ route('polls.vote', $poll) }}" class="space-y-2">
                @csrf
                @foreach ($poll->options as $o)
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-line p-3 text-sm transition hover:border-accent/60">
                        <input type="radio" name="option_id" value="{{ $o->id }}" required @checked($chosenId === $o->id) class="text-accent focus:ring-accent">
                        <span>{{ $o->label }}</span>
                    </label>
                @endforeach
                <div class="flex items-center gap-4 pt-2">
                    <button type="submit" class="btn-primary">{{ __('Update vote') }}</button>
                    <button type="button" @click="change = false" class="text-sm text-muted hover:text-ink">{{ __('Cancel') }}</button>
                </div>
            </form>
        </div>
    @endif
    @elseif (auth()->check())
        <form method="POST" action="{{ route('polls.vote', $poll) }}" class="mt-5 space-y-2">
            @csrf
            @foreach ($poll->options as $o)
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-line p-3 text-sm transition hover:border-accent/60">
                    <input type="radio" name="option_id" value="{{ $o->id }}" required class="text-accent focus:ring-accent">
                    <span>{{ $o->label }}</span>
                </label>
            @endforeach
            <button type="submit" class="btn-primary mt-3">{{ __('Vote') }}</button>
        </form>
    @else
        <ul class="mt-5 space-y-2 text-sm text-muted">
            @foreach ($poll->options as $o)
                <li class="rounded-xl border border-line p-3">{{ $o->label }}</li>
            @endforeach
        </ul>
        <a href="{{ route('login') }}" class="btn-outline mt-4">{{ __('Log in to vote') }}</a>
    @endif

    <p class="mt-4 text-xs text-muted">
        {{ number_format($total) }} {{ __('votes') }}
        @if ($poll->ends_at) · {{ __('Ends') }} {{ $poll->ends_at->translatedFormat('j F Y') }} @endif
    </p>
</article>
