@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-lg border-line bg-surface-2 text-ink shadow-sm placeholder:text-muted/70 focus:border-accent focus:ring-accent disabled:opacity-60']) }}>
