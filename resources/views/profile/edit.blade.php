<x-app-layout title="پروفایل">
@php
    $tabs = [
        'activity' => ['فعالیت من', '⚡'],
        'bookmarks' => ['نشان‌شده‌ها', '🔖'],
        'likes' => ['پسندیده‌ها', '❤️'],
        'messages' => ['پیام‌های من', '✉️'],
        'settings' => ['تنظیمات حساب', '⚙️'],
    ];
    $startTab = $errors->hasAny(['subject', 'message']) ? 'messages' : (count($errors->getBags()) > 0 ? 'settings' : null);
    $statCards = [
        ['نشان‌شده', $stats['bookmarks'], 'bookmark'],
        ['پسندیده', $stats['likes'], 'heart'],
        ['نظر', $stats['comments'], 'message-square'],
        ['فعالیت در انجمن', $stats['discussions'], 'message-circle'],
    ];
@endphp

<div class="mx-auto max-w-5xl space-y-6 px-4 py-10 sm:px-6" dir="rtl"
     x-data="{ tab: @js($startTab) || (['activity','bookmarks','likes','messages','settings'].includes(location.hash.slice(1)) ? location.hash.slice(1) : 'activity') }">

    {{-- هدر --}}
    @php
        $points = $stats['bookmarks'] + $stats['likes'] + $stats['comments'] * 2 + $stats['discussions'] * 3;
        $levels = [[0, 'تازه‌وارد'], [10, 'کاشف'], [30, 'گیمر فعال'], [70, 'کهنه‌کار'], [150, 'افسانه']];
        $lv = 0;
        foreach ($levels as $i => [$min]) { if ($points >= $min) $lv = $i; }
        $current = $levels[$lv];
        $next = $levels[$lv + 1] ?? null;
        $percent = $next ? round(($points - $current[0]) / ($next[0] - $current[0]) * 100) : 100;

        $statCards = [
            ['نشان‌شده', $stats['bookmarks'], '🔖'],
            ['پسندیده', $stats['likes'], '❤️'],
            ['نظر', $stats['comments'], '💬'],
            ['فعالیت در انجمن', $stats['discussions'], '🗨️'],
        ];

        $badges = [
            ['اولین نظر', '💬', $stats['comments'] >= 1],
            ['اولین موضوع', '🗨️', $stats['discussions'] >= 1],
            ['نشان‌کننده', '🔖', $stats['bookmarks'] >= 3],
            ['دل‌داده', '❤️', $stats['likes'] >= 5],
            ['عضو باوفا', '🛡️', now()->diffInDays($user->created_at, true) >= 30],
        ];
    @endphp

    <header class="panel hero-glow p-7 sm:p-9">
        <div class="flex flex-col items-center gap-5 sm:flex-row">
            @if ($user->avatar_url)
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-full border-4 border-accent/60 object-cover" style="width:6rem;height:6rem">
            @endif
            <div class="text-center sm:text-right">
                <h1 class="font-display text-3xl font-bold">{{ $user->name }}</h1>
                <p class="mt-3 inline-flex items-center gap-2 rounded-full border border-accent/40 bg-accent/10 px-5 py-2 text-base font-semibold text-accent">
                    📅 عضو از {{ $user->created_at->translatedFormat('j F Y') }}
                </p>
            </div>
        </div>

        {{-- سطح --}}
        <div class="mt-7 rounded-xl border border-line bg-surface/60 p-5">
            <div class="flex items-center justify-between gap-4">
                <p class="font-display text-lg font-bold">🏆 سطح: <span class="text-accent">{{ $current[1] }}</span></p>
                <p class="text-sm text-muted">{{ $points }} امتیاز</p>
            </div>
            <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-line">
                <div class="h-full rounded-full bg-accent transition-all" style="width: {{ $percent }}%"></div>
            </div>
            <p class="mt-3 text-xs leading-6 text-muted">
                @if ($next)
                    {{ $next[0] - $points }} امتیاز مونده تا «{{ $next[1] }}» · نظر ۲ امتیاز، موضوع در انجمن ۳ امتیاز، نشان‌کردن و پسندیدن هر کدوم ۱ امتیاز.
                @else
                    به بالاترین سطح رسیدی. افسانه‌ای! 🎉
                @endif
            </p>
        </div>

        {{-- آمار --}}
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach ($statCards as [$label, $count, $emoji])
                <div class="rounded-xl border border-line bg-surface/60 p-4 text-center">
                    <p class="text-lg">{{ $emoji }}</p>
                    <p class="mt-1 font-display text-2xl font-bold">{{ $count }}</p>
                    <p class="text-xs text-muted">{{ $label }}</p>
                </div>
            @endforeach
        </div>

        {{-- نشان‌ها --}}
        <div class="mt-5">
            <p class="mb-3 text-sm font-semibold">نشان‌های من</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($badges as [$label, $emoji, $earned])
                    <span class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-sm {{ $earned ? 'border-accent/50 bg-accent/15 text-accent' : 'border-line opacity-40 grayscale' }}"
                          title="{{ $earned ? 'به‌دست آوردی' : 'هنوز قفله' }}">
                        {{ $emoji }} {{ $label }}
                    </span>
                @endforeach
            </div>
        </div>
    </header>

    @unless ($user->hasVerifiedEmail())
        <div class="rounded-xl border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-sm text-amber-300">
            ایمیلت هنوز تأیید نشده.
            @if (Route::has('verification.send'))
                <form method="POST" action="{{ route('verification.send') }}" class="inline">@csrf
                    <button class="underline">ارسال دوباره‌ی لینک تأیید</button>
                </form>
            @endif
        </div>
    @endunless

    {{-- تب‌ها --}}
    <nav class="flex flex-wrap gap-2">
        @foreach ($tabs as $key => [$label, $icon])
            <a href="#{{ $key }}" @click="tab = '{{ $key }}'"
               class="inline-flex items-center gap-2 rounded-full border border-line px-5 py-2 text-sm transition"
               :class="tab === '{{ $key }}' && 'bg-accent text-white border-accent'">
                <span>{{ $icon }}</span> {{ $label }}
            </a>
        @endforeach
    </nav>

    {{-- فعالیت --}}
    <section x-show="tab === 'activity'" x-cloak class="panel p-7">
        <h2 class="font-display text-xl font-bold">موضوع‌های من در انجمن</h2>
        <div class="mt-4 divide-y divide-line">
            @forelse ($discussions as $d)
                <a href="{{ route('community.show', $d->slug) }}" class="flex items-center justify-between gap-4 py-3 hover:text-accent">
                    <span>{{ $d->title }}</span>
                    <span class="shrink-0 text-xs text-muted">{{ $d->created_at->translatedFormat('j F Y') }}</span>
                </a>
            @empty
                <p class="py-6 text-center text-sm text-muted">هنوز موضوعی نساختی. <a href="{{ route('community') }}" class="text-accent hover:underline">برو به انجمن</a></p>
            @endforelse
        </div>
    </section>

    {{-- نشان‌شده‌ها / پسندیده‌ها --}}
    @foreach (['bookmarks' => [$bookmarks, 'هنوز چیزی نشان نکردی.'], 'likes' => [$likes, 'هنوز چیزی نپسندیدی.']] as $key => [$list, $empty])
        <section x-show="tab === '{{ $key }}'" x-cloak class="panel p-7">
            <div class="divide-y divide-line">
                @forelse ($list as $a)
                    <a href="{{ route('articles.show', $a->slug) }}" class="flex items-center justify-between gap-4 py-3 hover:text-accent">
                        <span>{{ $a->title }}</span>
                        <span class="shrink-0 text-xs text-muted">{{ $a->published_at?->translatedFormat('j F Y') }}</span>
                    </a>
                @empty
                    <p class="py-6 text-center text-sm text-muted">{{ $empty }}</p>
                @endforelse
            </div>
        </section>
    @endforeach

        {{-- پیام‌ها --}}
    <div x-show="tab === 'messages'" x-cloak class="space-y-6">
        <section class="panel p-7 sm:p-9">
            <h2 class="font-display text-xl font-bold">پیام جدید</h2>
            <p class="mt-1 text-sm text-muted">سؤال، پیشنهاد یا مشکلی که دیدی رو بنویس؛ جوابش همین‌جا نشون داده می‌شه.</p>
            <form method="POST" action="{{ route('contact.store') }}" class="mt-5 grid gap-4">
                @csrf
                <input type="hidden" name="tab" value="messages">
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div>
                    <label for="m_subject" class="field-label">موضوع</label>
                    <input id="m_subject" name="subject" value="{{ old('subject') }}" class="field" required maxlength="150">
                    @error('subject')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="m_message" class="field-label">متن پیام</label>
                    <textarea id="m_message" name="message" rows="4" class="field" required minlength="10" maxlength="3000">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-primary px-8 py-2.5 sm:justify-self-start">ارسال پیام</button>
            </form>
        </section>

        @forelse ($messages as $m)
            <article class="panel p-6" x-data="{ editing: {{ old('_edit') == $m->id ? 'true' : 'false' }} }">
                @php $locked = $m->replied_at || $m->reply; @endphp

                <div x-show="!editing">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3 class="font-display text-lg font-bold">{{ $m->subject }}</h3>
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

                    <div class="mt-5 flex items-center gap-5 border-t border-line pt-4 text-sm">
                        @unless ($locked)
                            <button type="button" @click="editing = true" class="text-accent hover:underline">ویرایش</button>
                        @endunless
                        <form method="POST" action="{{ route('contact.destroy', $m) }}"
                              onsubmit='return confirm(@json("این پیام حذف شود؟"))'>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-hot hover:underline">حذف</button>
                        </form>
                    </div>
                </div>

                @unless ($locked)
                    @php $isEdit = old('_edit') == $m->id; @endphp
                    <form x-show="editing" x-cloak method="POST" action="{{ route('contact.update', $m) }}" class="grid gap-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_edit" value="{{ $m->id }}">
                        <div>
                            <label for="e_subject_{{ $m->id }}" class="field-label">موضوع</label>
                            <input id="e_subject_{{ $m->id }}" name="edit_subject" class="field" required maxlength="150"
                                   value="{{ $isEdit ? old('edit_subject') : $m->subject }}">
                            @if ($isEdit) @error('edit_subject')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror @endif
                        </div>
                        <div>
                            <label for="e_message_{{ $m->id }}" class="field-label">متن پیام</label>
                            <textarea id="e_message_{{ $m->id }}" name="edit_message" rows="4" class="field" required minlength="10" maxlength="3000">{{ $isEdit ? old('edit_message') : $m->message }}</textarea>
                            @if ($isEdit) @error('edit_message')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror @endif
                        </div>
                        <div class="flex items-center gap-4">
                            <button type="submit" class="btn-primary px-6 py-2">ذخیره</button>
                            <button type="button" @click="editing = false" class="text-sm text-muted hover:text-ink">انصراف</button>
                        </div>
                    </form>
                @endunless
            </article>
        @empty
            <div class="panel p-8 text-center text-sm text-muted">هنوز پیامی نفرستادی.</div>
        @endforelse
    </div>

    {{-- تنظیمات --}}
    <div x-show="tab === 'settings'" x-cloak class="space-y-6">

        <section class="panel p-7 sm:p-9">
            <h2 class="font-display text-xl font-bold">اطلاعات پروفایل</h2>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 sm:grid-cols-2">
                @csrf @method('patch')

                <div>
                    <label for="name" class="field-label">نام</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="field" required>
                    @error('name')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="field-label">ایمیل</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="field" required>
                    @error('email')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2" x-data="{ n: {{ mb_strlen(old('bio', $user->bio ?? '')) }} }">
                    <label for="bio" class="field-label flex items-center justify-between">
                        <span>درباره‌ی من</span><span class="text-xs text-muted" dir="ltr"><span x-text="n"></span> / 300</span>
                    </label>
                    <textarea id="bio" name="bio" rows="3" maxlength="300" class="field" @input="n = $event.target.value.length">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="avatar" class="field-label">عکس پروفایل (حداکثر ۲ مگابایت)</label>
                    <input id="avatar" type="file" name="avatar" accept="image/*" class="field">
                    @error('avatar')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-primary px-8 py-2.5 sm:col-span-2 sm:justify-self-start">ذخیره</button>
            </form>
        </section>

        <section class="panel p-7 sm:p-9">
            <h2 class="font-display text-xl font-bold">تغییر رمز عبور</h2>
            <form method="POST" action="{{ route('password.update') }}" class="mt-6 grid gap-5 sm:grid-cols-3">
                @csrf @method('put')
                @foreach ([['current_password', 'رمز فعلی'], ['password', 'رمز جدید'], ['password_confirmation', 'تکرار رمز جدید']] as [$f, $l])
                    <div>
                        <label for="pw_{{ $f }}" class="field-label">{{ $l }}</label>
                        <input id="pw_{{ $f }}" type="password" name="{{ $f }}" class="field" autocomplete="{{ $f === 'current_password' ? 'current-password' : 'new-password' }}">
                        @if ($f !== 'password_confirmation') @error($f, 'updatePassword')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror @endif
                    </div>
                @endforeach
                <button type="submit" class="btn-primary px-8 py-2.5 sm:col-span-3 sm:justify-self-start">تغییر رمز</button>
            </form>
        </section>

        <section class="panel border-hot/40 p-7 sm:p-9" x-data="{ open: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
            <h2 class="font-display text-xl font-bold text-hot">حذف حساب</h2>
            <p class="mt-2 text-sm leading-7 text-muted">با حذف حساب، همه‌ی اطلاعاتت برای همیشه پاک می‌شه و برگشتی نداره.</p>
            <button type="button" @click="open = !open" class="mt-5 rounded-lg bg-hot px-5 py-2 text-sm text-white">حذف حساب من</button>
            <form x-show="open" x-cloak method="POST" action="{{ route('profile.destroy') }}" class="mt-5 max-w-sm">
                @csrf @method('delete')
                <label for="del_pw" class="field-label">برای تأیید، رمز عبورت رو بنویس</label>
                <input id="del_pw" type="password" name="password" class="field" required>
                @error('password', 'userDeletion')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                <button type="submit" class="mt-4 rounded-lg bg-hot px-5 py-2 text-sm text-white">مطمئنم، حذف کن</button>
            </form>
        </section>
    </div>
</div>
</x-app-layout>
