@props(['size' => 'md'])

@php
    $mark = $size === 'lg' ? 'h-11 w-11' : 'h-8 w-8';
    $text = $size === 'lg' ? 'text-3xl' : 'text-xl';
@endphp

{{-- Brand lockup: a diamond "checkpoint beacon" + wordmark. Kept LTR so the name never reverses. --}}
<span dir="ltr" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg class="{{ $mark }} shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
        <rect width="32" height="32" rx="9" fill="rgb(var(--c-accent))" />
        <path d="M16 6.5 25.5 16 16 25.5 6.5 16 16 6.5Z" stroke="rgb(var(--c-accent-ink))" stroke-width="2.2" stroke-linejoin="round" />
        <circle cx="16" cy="16" r="3" fill="rgb(var(--c-accent-ink))" />
    </svg>
    <span class="font-display {{ $text }} font-bold uppercase leading-none tracking-tight">
        Save<span class="text-accent">point</span>
    </span>
</span>
