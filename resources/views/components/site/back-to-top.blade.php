{{-- Floating "Back to top": appears after scrolling, smooth-scrolls to the top --}}
<button type="button"
        x-data="{ show: false }"
        x-show="show"
        x-cloak
        @scroll.window.passive="show = window.scrollY > 500"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        x-transition:enter="transition duration-300"
        x-transition:enter-start="translate-y-3 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-6 end-6 z-40 grid h-11 w-11 place-items-center rounded-full border border-line bg-surface text-ink shadow-card transition hover:border-accent hover:text-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
        aria-label="{{ __('Back to top') }}"
        title="{{ __('Back to top') }}">
    <i data-lucide="arrow-up" class="h-5 w-5"></i>
</button>
