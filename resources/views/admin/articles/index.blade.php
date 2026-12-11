<x-app-layout :title="__('Manage articles')">
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="font-display text-3xl font-bold">{{ __('Manage articles') }}</h1>
            <a href="{{ route('admin.articles.create') }}" class="btn-primary">{{ __('New article') }}</a>
        </div>

        <form method="GET" class="mt-6 max-w-sm">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search') }}…" class="field">
        </form>

        <div class="mt-6 overflow-x-auto rounded-2xl border border-line bg-surface">
            <table class="w-full text-sm">
                <thead class="border-b border-line text-start text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Title') }}</th>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Category') }}</th>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Views') }}</th>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Updated') }}</th>
                        <th class="px-4 py-3 text-start font-medium">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($articles as $article)
                        <tr>
                            <td class="max-w-xs px-4 py-3 font-medium">{{ $article->title }}</td>
                            <td class="px-4 py-3 text-muted">{{ $article->category->name }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full border px-2.5 py-0.5 text-xs {{ $article->status === 'published' ? 'border-emerald-500/40 text-emerald-400' : 'border-line text-muted' }}">
                                    {{ $article->status === 'published' ? __('Published') : __('Draft') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-muted">{{ number_format($article->views_count) }}</td>
                            <td class="px-4 py-3 text-muted">{{ $article->updated_at->diffForHumans() }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="text-accent hover:underline">{{ __('Edit') }}</a>
                                    @if ($article->isPublished())
                                        <a href="{{ route('articles.show', $article->slug) }}" class="text-muted hover:text-ink">{{ __('View') }}</a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                                          onsubmit='return confirm(@json(__("Delete this article?")))'>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-hot hover:underline">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-muted">{{ __('No articles yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $articles->links() }}</div>
    </section>
</x-app-layout>
