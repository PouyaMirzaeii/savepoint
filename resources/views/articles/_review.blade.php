@php $r = $article->review; @endphp

@if ($r)
    <aside class="mt-10 rounded-2xl border border-line bg-surface p-6 shadow-card">
        <div class="flex items-center gap-5">
            <div dir="ltr" class="grid h-20 w-20 shrink-0 place-items-center rounded-2xl bg-accent font-display text-3xl font-bold text-accent-ink">
                {{ number_format($r->score, 1) }}
            </div>
            <div>
                <p class="text-xs text-muted">
                    {{ __('Final score') }}@if ($r->platform_played) · {{ $r->platform_played }}@endif
                </p>
                @if ($r->verdict)
                    <p class="mt-1 font-semibold leading-7">{{ $r->verdict }}</p>
                @endif
            </div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            @foreach (\App\Models\GameReview::RATING_FIELDS as $f)
                <div>
                    <div class="flex justify-between text-sm">
                        <span>{{ __(ucfirst($f)) }}</span>
                        <span dir="ltr" class="text-muted">{{ number_format($r->$f, 1) }}</span>
                    </div>
                    <div class="mt-1 h-2 overflow-hidden rounded-full bg-surface-2">
                        <div class="h-2 rounded-full bg-accent" style="width: {{ $r->$f * 10 }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        @if (! empty($r->pros) || ! empty($r->cons))
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @if (! empty($r->pros))
                    <div>
                        <h3 class="text-sm font-semibold text-emerald-400">{{ __('Pros') }}</h3>
                        <ul class="mt-2 space-y-1 text-sm text-muted">
                            @foreach ($r->pros as $p)<li>+ {{ $p }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @if (! empty($r->cons))
                    <div>
                        <h3 class="text-sm font-semibold text-hot">{{ __('Cons') }}</h3>
                        <ul class="mt-2 space-y-1 text-sm text-muted">
                            @foreach ($r->cons as $c)<li>− {{ $c }}</li>@endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
    </aside>
@endif
