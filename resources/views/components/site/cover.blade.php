@props(['title', 'subtitle' => null, 'seed' => null])

@php
    // A stable colour pair per game, derived from its name
    $hue = crc32((string) ($seed ?? $title)) % 360;
    $hue2 = ($hue + 45) % 360;
@endphp

<div {{ $attributes->merge(['class' => 'relative isolate overflow-hidden']) }}
     style="background: linear-gradient(135deg, hsl({{ $hue }} 55% 17%), hsl({{ $hue2 }} 60% 7%));">
    <div class="absolute inset-0"
         style="background: radial-gradient(70% 90% at 85% 0%, hsl({{ $hue }} 85% 48% / .40), transparent 70%),
                             radial-gradient(60% 70% at 0% 100%, hsl({{ $hue2 }} 80% 40% / .25), transparent 70%);"></div>

    {{-- subtle grid texture --}}
    <svg class="absolute inset-0 h-full w-full opacity-[0.07]" aria-hidden="true">
        <defs>
            <pattern id="grid-{{ $hue }}" width="28" height="28" patternUnits="userSpaceOnUse">
                <path d="M28 0H0V28" fill="none" stroke="white" stroke-width="1" />
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#grid-{{ $hue }})" />
    </svg>

    <div class="relative flex h-full min-h-[8rem] flex-col items-center justify-center gap-2 p-6 text-center">
        <span dir="auto" class="line-clamp-3 font-display text-xl font-bold uppercase leading-tight tracking-[0.1em] text-white/95 sm:text-2xl">{{ $title }}</span>
        @if ($subtitle)
            <span dir="auto" class="text-[10px] font-medium uppercase tracking-[0.35em] text-white/60">{{ $subtitle }}</span>
        @endif
    </div>
</div>
