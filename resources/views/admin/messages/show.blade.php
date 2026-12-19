<x-app-layout :title="'پیام شماره‌ی '.$item->id">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <a href="{{ route('admin.messages.index') }}" class="text-sm text-muted hover:text-ink">← صندوق پیام‌ها</a>

        <article class="panel mt-4 p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h1 class="font-display text-2xl font-bold">{{ $item->subject }}</h1>
                @if ($item->replied_at)
                    <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs text-emerald-400">پاسخ داده شد</span>
                @else
                    <span class="rounded-full bg-amber-500/15 px-3 py-1 text-xs text-amber-400">منتظر پاسخ</span>
                @endif
            </div>
            <p class="mt-2 text-xs text-muted">
                {{ $item->name }} · {{ $item->user_id ? 'عضو سایت' : 'مهمان' }} ·
                <span dir="ltr">{{ $item->email }}</span> · {{ $item->created_at->translatedFormat('j F Y · H:i') }}
            </p>
            <p class="mt-5 whitespace-pre-line leading-8">{{ $item->message }}</p>
            <form method="POST" action="{{ route('admin.messages.archive', $item) }}" class="mt-5">
                @csrf
                <button type="submit" class="text-sm text-muted hover:text-ink hover:underline">{{ $item->archived_at ? 'بازگردانی از آرشیو' : 'انتقال به آرشیو' }}</button>
            </form>
        </article>

        <section class="panel mt-6 p-7">
            <h2 class="font-display text-lg font-bold">{{ $item->reply ? 'ویرایش پاسخ' : 'پاسخ' }}</h2>
            <p class="mt-1 text-xs text-muted">
                @if ($item->user_id)
                    پاسخ در بخش «پیام‌ها»ی پروفایل خود فرستنده نمایش داده می‌شود.
                @else
                    فرستنده مهمان است؛ پاسخ فقط ثبت می‌شود و جایی به او نشان داده نمی‌شود.
                @endif
            </p>
            <form method="POST" action="{{ route('admin.messages.reply', $item) }}" class="mt-4 grid gap-4">
                @csrf
                <div>
                    <label for="reply" class="field-label">متن پاسخ</label>
                    <textarea id="reply" name="reply" rows="6" class="field" required minlength="2" maxlength="3000">{{ old('reply', $item->reply) }}</textarea>
                    @error('reply')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-primary px-8 py-2.5 sm:justify-self-start">{{ $item->reply ? 'ذخیره‌ی پاسخ' : 'ارسال پاسخ' }}</button>
            </form>
        </section>
    </section>
</x-app-layout>
