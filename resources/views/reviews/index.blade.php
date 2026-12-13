<x-app-layout :title="__('Reviews')">
    @php
        $scoreColor = fn ($s) => $s >= 8 ? 'bg-emerald-500' : ($s >= 6 ? 'bg-amber-500' : 'bg-hot');
        $hasErr = $errors->hasAny(['game_id', 'score', 'title', 'body']);
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold">{{ __('Reviews') }}</h1>
                <p class="mt-2 text-muted">{{ __('In-depth reviews with scores and verdicts') }}</p>
            </div>
            @auth
                <a href="#write" class="btn-primary px-6 py-2.5">✍️ نقد خودت رو بنویس</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary px-6 py-2.5">✍️ برای نوشتن نقد وارد شو</a>
            @endauth
        </div>

        <div class="mt-8 flex flex-wrap gap-2 text-sm">
            @foreach (['latest' => __('Newest'), 'score' => __('Highest score')] as $key => $label)
                <a href="{{ route('reviews', ['sort' => $key]) }}"
                   class="rounded-full border px-4 py-1.5 transition {{ $sort === $key ? 'border-accent bg-accent text-accent-ink' : 'border-line text-muted hover:text-ink' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($articles as $item)
                <div class="relative">
                    <x-site.article-card :article="$item" />
                    @if ($item->review)
                        @php $s = (float) $item->review->score; @endphp
                        <span dir="ltr"
                              class="absolute end-3 top-3 grid h-11 w-11 place-items-center rounded-xl font-display text-lg font-bold text-white shadow-card {{ $scoreColor($s) }}">{{ number_format($s, 1) }}</span>
                    @endif
                </div>
            @empty
                <p class="text-muted sm:col-span-2 lg:col-span-3">{{ __('Nothing here yet.') }}</p>
            @endforelse
        </div>

        <div class="mt-10">{{ $articles->links() }}</div>

        <section id="user-reviews" class="mt-20 scroll-mt-24" dir="rtl"
                 x-data="{ open: {{ $hasErr ? 'true' : 'false' }}, score: {{ (int) old('score', 8) }} }"
                 x-init="if (location.hash === '#write') open = true"
                 @hashchange.window="if (location.hash === '#write') { open = true; $nextTick(() => document.getElementById('write').scrollIntoView({ behavior: 'smooth' })) }">

            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl font-bold">نقد کاربران</h2>
                    <p class="mt-1 text-sm text-muted">نظر خودتون درباره‌ی بازی‌هایی که تموم کردید.</p>
                </div>
                @auth
                    <button type="button" @click="open = !open" class="rounded-full border border-line px-5 py-2 text-sm transition hover:border-accent hover:text-accent">
                        <span x-show="!open">✍️ نقد جدید</span><span x-show="open" x-cloak>بستن فرم</span>
                    </button>
                @endauth
            </div>

            @auth
                <div id="write" x-show="open" x-cloak class="panel mt-6 scroll-mt-24 p-7 sm:p-9">
                    <form method="POST" action="{{ route('reviews.user.store') }}" class="grid gap-5 sm:grid-cols-2">
                        @csrf
                        <div>
                            <label for="ur-game" class="field-label">بازی</label>
                            <select id="ur-game" name="game_id" class="field" required>
                                <option value="">یه بازی انتخاب کن</option>
                                @foreach ($games as $g)
                                    <option value="{{ $g->id }}" @selected(old('game_id') == $g->id)>{{ $g->title }}</option>
                                @endforeach
                            </select>
                            @error('game_id')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="ur-score" class="field-label flex items-center justify-between">
                                <span>امتیاز تو</span>
                                <b class="font-display text-lg text-accent" dir="ltr"><span x-text="score"></span> / 10</b>
                            </label>
                            <input id="ur-score" type="range" name="score" min="1" max="10" step="1" x-model="score" class="mt-2 w-full" style="accent-color:#8b5cf6">
                            @error('score')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="ur-title" class="field-label">تیتر نقد</label>
                            <input id="ur-title" name="title" value="{{ old('title') }}" class="field" required minlength="4" maxlength="120" placeholder="مثلاً: بهترین ماجراجویی چند سال اخیر">
                            @error('title')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="ur-body" class="field-label">نقدت (حداقل ۵۰ حرف)</label>
                            <x-site.spoiler-toolbar target="ur-body" />
                            <textarea id="ur-body" name="body" rows="6" class="field" required minlength="50" maxlength="3000">{{ old('body') }}</textarea>
                            @error('body')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                        </div>
                        <p class="text-xs text-muted sm:col-span-2">برای هر بازی فقط یه نقد داری؛ اگه دوباره بنویسی، نقد قبلیت ویرایش می‌شه.</p>
                        <button type="submit" class="btn-primary px-8 py-2.5 sm:col-span-2 sm:justify-self-start">ثبت نقد</button>
                    </form>
                </div>
            @endauth

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                @forelse ($userReviews as $ur)
                    @php $me = auth()->user(); @endphp
                    <article class="panel p-6" x-data="{ more: false }">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full bg-accent/15 text-sm font-semibold text-accent">
                                    @if ($ur->user->avatar_url)
                                        <img src="{{ $ur->user->avatar_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        {{ $ur->user->initial }}
                                    @endif
                                </div>
                                <div class="text-sm">
                                    <p class="font-semibold">{{ $ur->user->name }}</p>
                                    <p class="text-xs text-muted">درباره‌ی <span class="text-accent" dir="ltr">{{ $ur->game->title }}</span> · {{ $ur->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span dir="ltr" class="grid h-11 w-11 shrink-0 place-items-center rounded-xl font-display text-lg font-bold text-white {{ $scoreColor($ur->score) }}">{{ $ur->score }}</span>
                        </div>

                        <h3 class="mt-4 font-display text-lg font-bold leading-8">{{ $ur->title }}</h3>
                        <div class="mt-2 whitespace-pre-line break-words text-sm leading-8 text-ink/90"
                             :style="more ? '' : 'display:-webkit-box;-webkit-line-clamp:5;-webkit-box-orient:vertical;overflow:hidden'">{!! \App\Support\Spoiler::render($ur->body) !!}</div>
                        @if (mb_strlen($ur->body) > 280)
                            <button type="button" @click="more = !more" class="mt-2 text-xs text-accent hover:underline">
                                <span x-show="!more">ادامه‌ی نقد</span><span x-show="more" x-cloak>بستن</span>
                            </button>
                        @endif

                        @if ($me && ($me->id === $ur->user_id || $me->canAccessDashboard()))
                            <form method="POST" action="{{ route('reviews.user.destroy', $ur) }}" class="mt-3"
                                  onsubmit="return confirm('این نقد حذف بشه؟')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-muted transition hover:text-hot">حذف</button>
                            </form>
                        @endif
                    </article>
                @empty
                    <div class="panel p-10 text-center text-sm text-muted md:col-span-2">
                        هنوز کسی نقدی ننوشته. اولین نفر باش!
                    </div>
                @endforelse
            </div>
        </section>
    </section>

    <x-site.spoiler-assets />
</x-app-layout>
