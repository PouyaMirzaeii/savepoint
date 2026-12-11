<x-app-layout :title="__('Contact Us')">
    <section class="mx-auto max-w-2xl px-4 py-16 sm:px-6">
        <h1 class="font-display text-3xl font-bold">{{ __('Contact Us') }}</h1>
        <p class="mt-2 text-muted">{{ __('Questions, feedback or collaboration? Write to us.') }}</p>

        <form method="POST" action="{{ route('contact.store') }}" class="mt-8 space-y-5">
            @csrf

            {{-- honeypot --}}
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

            @foreach ([['name', 'Name', 'text'], ['email', 'Email', 'email'], ['subject', 'Subject', 'text']] as [$field, $label, $type])
                <div>
                    <label for="{{ $field }}" class="mb-1 block text-sm font-medium">{{ __($label) }}</label>
                    <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" class="field" required>
                    @error($field)<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>
            @endforeach

            <div>
                <label for="message" class="mb-1 block text-sm font-medium">{{ __('Message') }}</label>
                <textarea id="message" name="message" rows="6" class="field" required minlength="10" maxlength="3000">{{ old('message') }}</textarea>
                @error('message')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn-primary">{{ __('Send message') }}</button>
        </form>
    </section>
</x-app-layout>
