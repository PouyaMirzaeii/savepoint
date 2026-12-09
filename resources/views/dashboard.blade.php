<x-app-layout :title="__('Dashboard')">
    <x-slot name="header">
        <h1 class="font-display text-xl font-semibold">{{ __('Dashboard') }}</h1>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <p class="text-sm text-muted">{{ __("You're logged in!") }}</p>
            <p class="mt-1 font-display text-lg font-semibold" dir="ltr">{{ auth()->user()->username }}</p>
        </div>
    </div>
</x-app-layout>
