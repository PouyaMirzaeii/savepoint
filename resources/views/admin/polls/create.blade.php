<x-app-layout :title="__('New poll')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <h1 class="font-display text-3xl font-bold">{{ __('New poll') }}</h1>

        <form method="POST" action="{{ route('admin.polls.store') }}" class="mt-8 space-y-6">
            @csrf
            @include('admin.polls._form')
        </form>
    </section>
</x-app-layout>
