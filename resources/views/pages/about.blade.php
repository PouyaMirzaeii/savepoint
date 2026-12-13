<x-app-layout :title="__('About Us')">
    @php
        $stats = [
            ['مقاله', \App\Models\Article::published()->where('type', '!=', \App\Models\Article::TYPE_NEWS)->count(), '📰', 265],
            ['خبر', \App\Models\Article::published()->ofType(\App\Models\Article::TYPE_NEWS)->count(), '🎮', 200],
            ['بازی', class_exists(\App\Models\Game::class) ? \App\Models\Game::count() : 0, '🕹️', 150],
            ['عضو', \App\Models\User::count(), '👥', 35],
        ];

        $quick = [
            ['مقاله‌های بلند', url('/articles'), '📖', 265],
            ['اخبار گیم', url('/news'), '⚡', 200],
            ['نظرسنجی‌ها', url('/polls'), '📊', 330],
            ['انجمن', url('/community'), '💬', 150],
        ];

        $faq = [
            ['اخبار سایت از کجا میاد؟', 'از منبع‌های معتبر مثل PC Gamer، GameSpot، Eurogamer و GamesRadar. هر خبر به‌صورت خودکار و خلاصه ترجمه می‌شه و لینک منبع اصلی همیشه آخرش هست.'],
            ['می‌تونم تو سایت مقاله بنویسم یا همکاری کنم؟', 'آره! از فرم پایین همین صفحه یا از دیسکورد برام بنویس؛ نویسنده‌ی تازه همیشه خوش‌آمده.'],
            ['SavePoint رایگانه؟', 'کاملاً. خوندن همه‌چیز رایگانه و کد سایت هم متن‌بازه و روی GitHub هست.'],
            ['یه مشکل توی سایت دیدم، چیکار کنم؟', 'از همین فرم برام بنویس. گزارش‌های شما دقیقاً همونیه که سایت رو بهتر می‌کنه.'],
        ];
    @endphp

    <div class="mx-auto max-w-5xl space-y-8 px-4 py-12 sm:px-6" dir="rtl">

        <header class="panel hero-glow px-6 py-12 text-center">
            <p class="section-eyebrow" dir="ltr">PLAY · READ · SHARE</p>
            <h1 class="mt-4 font-display text-4xl font-bold leading-[1.6]">اینجا بازی‌ها فقط تموم نمی‌شن</h1>
            <p class="mt-3 leading-9 text-muted lg:whitespace-nowrap">
                SavePoint یک مجله‌ی گیم فارسیه برای کسایی که بعد از تیتراژ پایانی هنوز دلشون می‌خواد درباره‌ی بازی حرف بزنن.
            </p>

            {{-- آمار --}}
            <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:.75rem;margin-top:1.75rem">
                @foreach ($stats as [$label, $count, $emoji, $h])
                    <div style="display:inline-flex;align-items:center;gap:.5rem;padding:.4rem 1rem;border-radius:999px;
                                border:1px solid hsl({{ $h }} 80% 60% / .45);
                                background:linear-gradient(135deg, hsl({{ $h }} 80% 60% / .25), hsl({{ $h }} 80% 60% / .05));
                                box-shadow:0 0 18px hsl({{ $h }} 80% 60% / .22)">
                        <span>{{ $emoji }}</span>
                        <b class="font-display text-lg" style="color:hsl({{ $h }} 90% 80%)">{{ number_format($count) }}</b>
                        <span class="text-xs text-muted">{{ $label }}</span>
                    </div>
                @endforeach
            </div>

            {{-- لینک‌های سریع --}}
            <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:.5rem;margin-top:1rem">
                @foreach ($quick as [$label, $url, $emoji, $h])
                    <a href="{{ $url }}" class="text-sm transition hover:-translate-y-0.5"
                       style="display:inline-flex;align-items:center;gap:.4rem;padding:.3rem .9rem;border-radius:999px;
                              color:hsl({{ $h }} 90% 80%);border:1px solid hsl({{ $h }} 70% 60% / .4);background:hsl({{ $h }} 70% 60% / .1)">
                        {{ $emoji }} {{ $label }}
                    </a>
                @endforeach
            </div>
        </header>

        <div class="grid gap-8 lg:grid-cols-5">
            <section class="panel p-7 leading-9 lg:col-span-3">
                <h2 class="font-display text-2xl font-bold">من کی‌ام؟</h2>
                <p class="mt-4">درود، من پویام؛ ۲۴ ساله و فارغ‌التحصیل رشته‌ی مهندسی کامپیوتر. SavePoint پروژه‌ی شخصی منه؛ خودم دارم با Laravel روی فدورا می‌سازمش و همچنان در حال توسعه‌اش هستم.</p>
                <h2 class="mt-8 font-display text-2xl font-bold">چرا SavePoint؟</h2>
                <p class="mt-4">SavePoint همون نقطه‌ایه که وسط بازی می‌ایستی، ذخیره می‌کنی و نفس تازه می‌کنی. می‌خوام این سایت هم همین باشه: یک گوشه‌ی آروم برای خوندن درباره‌ی دنیاهایی که توشون وقت گذروندیم.</p>
            </section>

            <aside class="panel flex flex-col justify-center p-7 text-center lg:col-span-2">
                <img src="{{ asset('images/about/pouya.jpg') }}" alt="Pouya"
                     class="mx-auto h-52 w-52 rounded-full border-4 border-accent/60 object-cover">
                <p class="mt-4 font-display text-xl font-bold">Pouya</p>
                <p class="mt-1 text-sm text-muted">سازنده و نویسنده‌ی SavePoint</p>
                <p class="mt-6 text-sm text-muted">منو دنبال کن</p>
                <x-site.social-links class="mt-3 justify-center" />
            </aside>
        </div>

        <section class="panel p-7 sm:p-9" x-data="{ open: null }">
            <h2 class="text-center font-display text-2xl font-bold">سؤال‌های پرتکرار</h2>
            <div class="mt-6 divide-y divide-line">
                @foreach ($faq as $k => [$q, $a])
                    <div class="py-1">
                        <button type="button" class="flex w-full items-center justify-between gap-4 py-4 text-right font-semibold"
                                @click="open = open === {{ $k }} ? null : {{ $k }}" :aria-expanded="open === {{ $k }}">
                            <span>{{ $q }}</span>
                            <i data-lucide="chevron-down" class="h-5 w-5 shrink-0 text-accent transition" :class="open === {{ $k }} && 'rotate-180'"></i>
                        </button>
                        <p x-show="open === {{ $k }}" x-transition.opacity x-cloak class="pb-4 leading-9 text-muted">{{ $a }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <x-site.contact-form />
    </div>
</x-app-layout>
