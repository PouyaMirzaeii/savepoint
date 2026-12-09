{{-- Sun is shown in dark mode (click → light), moon in light mode (click → dark) --}}
<button type="button"
        @click="$store.theme.toggle()"
        class="icon-btn"
        aria-label="{{ __('Toggle theme') }}"
        title="{{ __('Toggle theme') }}">
    <i data-lucide="sun" class="hidden h-[18px] w-[18px] dark:block"></i>
    <i data-lucide="moon" class="h-[18px] w-[18px] dark:hidden"></i>
</button>
