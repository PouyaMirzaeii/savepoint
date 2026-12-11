<x-app-layout :title="__('New article')">
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl font-bold">{{ __('New article') }}</h1>
        @include('admin.articles._form', ['action' => route('admin.articles.store'), 'method' => 'POST'])
    </section>
</x-app-layout>
