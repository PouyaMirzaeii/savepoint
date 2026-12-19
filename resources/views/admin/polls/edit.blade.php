<x-app-layout :title="__('Edit poll')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="font-display text-3xl font-bold">{{ __('Edit poll') }}</h1>
            <span class="text-sm text-muted">{{ number_format($poll->votes_count) }} {{ __('Votes') }}</span>
        </div>

        <form method="POST" action="{{ route('admin.polls.update', $poll) }}" class="mt-8 space-y-6">
            @csrf
            @method('PUT')
            @include('admin.polls._form')
        </form>

        <form method="POST" action="{{ route('admin.polls.destroy', $poll) }}" class="mt-8 border-t border-line pt-6"
              onsubmit='return confirm(@json(__("Delete this poll?")))'>
            @csrf
            @method('DELETE')
            <button type="submit" class="text-hot hover:underline">{{ __('Delete') }}</button>
        </form>
    </section>
</x-app-layout>
