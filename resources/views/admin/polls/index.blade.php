<x-app-layout :title="__('Manage polls')">
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="font-display text-3xl font-bold">{{ __('Manage polls') }}</h1>
            <a href="{{ route('admin.polls.create') }}" class="btn-primary">{{ __('New poll') }}</a>
        </div>

        <div class="mt-6 overflow-x-auto rounded-2xl border border-line bg-surface">
            <table class="w-full text-sm">
                <thead class="border-b border-line text-start text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Question') }}</th>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Votes') }}</th>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Updated') }}</th>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($polls as $poll)
                        @php
                            $expired = $poll->ends_at && $poll->ends_at->isPast();
                            $open = $poll->isOpen();
                        @endphp
                        <tr>
                            <td class="max-w-sm px-4 py-3">
                                <div class="font-medium">{{ $poll->question }}</div>
                                @if ($poll->creator)
                                    <div class="mt-0.5 text-xs text-muted">{{ $poll->creator->name }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full border px-2.5 py-0.5 text-xs {{ $open ? 'border-emerald-500/40 text-emerald-400' : 'border-line text-muted' }}">
                                    {{ $open ? __('Open') : ($expired ? __('Expired') : __('Closed')) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-muted">{{ number_format($poll->votes_count) }}</td>
                            <td class="px-4 py-3 text-muted">{{ $poll->updated_at->diffForHumans() }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.polls.edit', $poll) }}" class="text-accent hover:underline">{{ __('Edit') }}</a>
                                    <form method="POST" action="{{ route('admin.polls.toggle', $poll) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-muted hover:text-ink">{{ $poll->is_active ? __('Close poll') : __('Reopen poll') }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.polls.destroy', $poll) }}"
                                          onsubmit='return confirm(@json(__("Delete this poll?")))'>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-hot hover:underline">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-muted">{{ __('No polls yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $polls->links() }}</div>
    </section>
</x-app-layout>
