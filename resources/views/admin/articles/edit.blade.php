<x-app-layout :title="__('Edit article')">
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="font-display text-3xl font-bold">{{ __('Edit article') }}</h1>
            <a href="{{ route('admin.articles.index') }}" class="btn-outline">{{ __('Manage articles') }}</a>
        </div>
        @include('admin.articles._form', ['action' => route('admin.articles.update', $article), 'method' => 'PUT'])
    </section>
</x-app-layout>
