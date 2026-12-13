<x-app-layout :title="__('New topic')">
    <section class="mx-auto max-w-2xl px-4 py-16 sm:px-6">
        <h1 class="font-display text-3xl font-bold">{{ __('New topic') }}</h1>

        <form method="POST" action="{{ route('community.store') }}" class="mt-8 space-y-5">
            @csrf

            <div>
                <label for="discussion_category_id" class="mb-1 block text-sm font-medium">{{ __('Category') }}</label>
                <select id="discussion_category_id" name="discussion_category_id" class="field" required>
                    <option value="">{{ __('Choose a category') }}</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('discussion_category_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('discussion_category_id')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="title" class="mb-1 block text-sm font-medium">{{ __('Title') }}</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" class="field" required minlength="5" maxlength="150">
                @error('title')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="body" class="mb-1 block text-sm font-medium">{{ __('Message') }}</label>
                <x-site.spoiler-toolbar target="body" />
                <textarea id="body" name="body" rows="8" class="field" required minlength="10" maxlength="5000">{{ old('body') }}</textarea>
                @error('body')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn-primary">{{ __('Publish topic') }}</button>
        </form>
    </section>
</x-app-layout>
