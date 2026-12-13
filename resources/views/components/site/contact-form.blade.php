@php $u = auth()->user(); @endphp
<section class="panel mx-auto max-w-3xl p-7 sm:p-10" id="contact">
    <h2 class="text-center font-display text-2xl font-bold">ارتباط با من</h2>
    <p class="mt-2 text-center text-sm text-muted">پیشنهاد، همکاری یا مشکلی که پیدا کردی؟ برام بنویس.</p>

    @auth
        <p class="mt-5 rounded-xl border border-line px-4 py-3 text-center text-sm text-muted">
            با نام <span class="font-semibold text-ink">{{ $u->name ?? $u->username }}</span> ارسال می‌شه ·
            <a href="{{ route('contact.mine') }}" class="text-accent hover:underline">پیام‌های من</a>
        </p>
    @endauth

    <form method="POST" action="{{ route('contact.store') }}" class="mt-8 grid gap-5 sm:grid-cols-2">
        @csrf
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

        @guest
            @foreach ([['name', 'نام', 'text', 'user'], ['email', 'ایمیل', 'email', 'mail']] as [$field, $label, $type, $icon])
                <div>
                    <label for="{{ $field }}" class="field-label flex items-center gap-1.5">
                        <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5 text-accent"></i> {{ $label }}
                    </label>
                    <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" class="field" required>
                    @error($field)<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>
            @endforeach
        @endguest

        <div class="sm:col-span-2">
            <label for="subject" class="field-label flex items-center gap-1.5">
                <i data-lucide="message-square" class="h-3.5 w-3.5 text-accent"></i> موضوع
            </label>
            <input id="subject" type="text" name="subject" value="{{ old('subject') }}" class="field" required>
            @error('subject')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
        </div>

        <div class="sm:col-span-2" x-data="{ n: {{ mb_strlen(old('message', '')) }} }">
            <label for="message" class="field-label flex items-center justify-between">
                <span>متن پیام</span>
                <span class="text-xs text-muted" dir="ltr"><span x-text="n"></span> / 3000</span>
            </label>
            <textarea id="message" name="message" rows="5" class="field" required minlength="10" maxlength="3000"
                      @input="n = $event.target.value.length">{{ old('message') }}</textarea>
            @error('message')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="btn-primary w-full py-3 sm:col-span-2">
            <i data-lucide="send" class="h-4 w-4"></i> ارسال پیام
        </button>
    </form>
</section>
