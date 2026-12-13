<x-app-layout title="پیام‌های من">
    <div class="mx-auto max-w-3xl space-y-5 px-4 py-12 sm:px-6" dir="rtl">
        <header class="flex items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold">پیام‌های من</h1>
                <p class="mt-1 text-sm text-muted">سؤال‌ها و مشکل‌هایی که فرستادی و پاسخ‌هاشون.</p>
            </div>
            <a href="{{ route('about') }}#contact" class="btn-primary px-5 py-2 text-sm">پیام جدید</a>
        </header>

        @forelse ($messages as $m)
            <article class="panel p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-display text-lg font-bold">{{ $m->subject }}</h2>
                    @if ($m->replied_at)
                        <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs text-emerald-400">پاسخ داده شد</span>
                    @else
                        <span class="rounded-full bg-amber-500/15 px-3 py-1 text-xs text-amber-400">در انتظار پاسخ</span>
                    @endif
                </div>
                <p class="mt-1 text-xs text-muted">{{ $m->created_at->translatedFormat('j F Y · H:i') }}</p>
                <p class="mt-4 whitespace-pre-line leading-8">{{ $m->message }}</p>

                @if ($m->reply)
                    <div class="mt-5 rounded-xl border border-accent/40 bg-accent/10 p-4">
                        <p class="text-xs font-semibold text-accent">پاسخ SavePoint · {{ $m->replied_at?->translatedFormat('j F Y') }}</p>
                        <p class="mt-2 whitespace-pre-line leading-8">{{ $m->reply }}</p>
                    </div>
                @endif
            </article>
        @empty
            <div class="panel p-10 text-center text-muted">هنوز پیامی نفرستادی.</div>
        @endforelse
    </div>
</x-app-layout>
