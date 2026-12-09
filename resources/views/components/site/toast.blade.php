{{-- Toast host. Server: ->with('toast', ['type' => 'success', 'message' => '...']). Client: window.toast('msg', 'error') --}}
<div x-data="toastHost(@js(session('toast')))"
     @toast.window="add($event.detail)"
     class="pointer-events-none fixed bottom-4 start-4 z-[60] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2"
     role="status" aria-live="polite">
    <template x-for="item in items" :key="item.id">
        <div x-transition:enter="transition duration-300 ease-out"
             x-transition:enter-start="translate-y-2 opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition duration-200 ease-in"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="pointer-events-auto flex items-start gap-3 overflow-hidden rounded-xl border border-line bg-surface p-3 shadow-card">
            <span class="mt-1 h-2 w-2 shrink-0 rounded-full"
                  :class="{
                      'bg-emerald-400': item.type === 'success',
                      'bg-hot': item.type === 'error',
                      'bg-accent': item.type === 'info'
                  }"></span>
            <p class="flex-1 text-sm text-ink" x-text="item.message"></p>
            <button type="button" @click="remove(item.id)" class="text-muted transition hover:text-ink" aria-label="{{ __('Close') }}">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12" /></svg>
            </button>
        </div>
    </template>
</div>
