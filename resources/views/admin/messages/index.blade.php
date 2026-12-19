<x-app-layout title="صندوق پیام‌ها">
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl font-bold">صندوق پیام‌ها</h1>

        <div class="mt-6 flex flex-wrap gap-2 text-sm">
            @foreach (['pending' => 'منتظر پاسخ', 'answered' => 'پاسخ‌داده‌شده', 'all' => 'همه', 'archived' => 'آرشیو'] as $key => $label)
                <a href="{{ route('admin.messages.index', ['status' => $key]) }}"
                   class="rounded-full border px-4 py-1.5 {{ $status === $key ? 'border-accent bg-accent text-white' : 'border-line text-muted hover:text-ink' }}">
                    {{ $label }} <span class="opacity-70">{{ $counts[$key] }}</span>
                </a>
            @endforeach
        </div>

        <div class="mt-6 overflow-x-auto rounded-2xl border border-line bg-surface">
            <table class="w-full text-sm">
                <thead class="border-b border-line text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 text-start font-medium">فرستنده</th>
                        <th class="px-4 py-3 text-start font-medium">موضوع</th>
                        <th class="px-4 py-3 text-start font-medium">تاریخ</th>
                        <th class="px-4 py-3 text-start font-medium">وضعیت</th>
                        <th class="px-4 py-3 text-start font-medium">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($messages as $m)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $m->name }}</div>
                                <div class="mt-0.5 text-xs text-muted">
                                    {{ $m->user_id ? 'عضو' : 'مهمان' }} · <span dir="ltr">{{ $m->email }}</span>
                                </div>
                            </td>
                            <td class="max-w-sm px-4 py-3 {{ $m->read_at ? '' : 'font-bold' }}">
                                @unless ($m->read_at)<span class="me-1 inline-block size-2 rounded-full bg-accent align-middle"></span>@endunless
                                {{ $m->subject }}
                            </td>
                            <td class="px-4 py-3 text-muted">{{ $m->created_at->translatedFormat('j F Y · H:i') }}</td>
                            <td class="px-4 py-3">
                                @if ($m->replied_at)
                                    <span class="rounded-full border border-emerald-500/40 px-2.5 py-0.5 text-xs text-emerald-400">پاسخ داده شد</span>
                                @else
                                    <span class="rounded-full border border-amber-500/40 px-2.5 py-0.5 text-xs text-amber-400">منتظر پاسخ</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.messages.show', $m) }}" class="text-accent hover:underline">مشاهده و پاسخ</a>
                                <form method="POST" action="{{ route('admin.messages.archive', $m) }}" class="ms-3 inline">
                                    @csrf
                                    <button type="submit" class="text-muted hover:text-ink hover:underline">{{ $m->archived_at ? 'بازگردانی' : 'آرشیو' }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-muted">پیامی در این بخش نیست.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $messages->links() }}</div>
    </section>
</x-app-layout>
