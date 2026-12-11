<x-app-layout :title="__('About Us')">
    @php
        $cards = [
            ['مقاله‌های بلند', 'داستان، لور و تحلیل بازی‌ها، فصل‌به‌فصل و با فهرست مطالب.', url('/articles'), 'newspaper'],
            ['اخبار گیم', 'تازه‌ترین خبرها از ژانرهای مختلف، با منبع در پایان هر خبر.', url('/news'), 'gamepad-2'],
            ['انجمن', 'جایی برای بحث، سؤال و تعریف کردن تجربه‌ی بازی‌ها.', url('/community'), 'message-circle'],
        ];
    @endphp

    <div class="mx-auto max-w-5xl space-y-8 px-4 py-12 sm:px-6" dir="rtl">

        <header class="panel hero-glow px-6 py-14 text-center">
            <p class="section-eyebrow" dir="ltr">PLAY · READ · SHARE</p>
            <h1 class="mt-4 font-display text-4xl font-bold leading-[1.6]">اینجا بازی‌ها فقط تموم نمی‌شن</h1>
            <p class="mx-auto mt-4 max-w-2xl leading-9 text-muted">
                SavePoint یک مجله‌ی گیم فارسیه برای کسایی که بعد از تیتراژ پایانی هنوز دلشون می‌خواد درباره‌ی بازی حرف بزنن.
            </p>
        </header>

        <div class="grid gap-8 lg:grid-cols-5">
            <section class="panel p-7 leading-9 lg:col-span-3">
                <h2 class="font-display text-2xl font-bold">من کی‌ام؟</h2>
                <p class="mt-4">سلام، من پویام؛ ۲۴ ساله و فارغ‌التحصیل رشته‌ی مهندسی کامپیوتر. SavePoint پروژه‌ی شخصی منه؛ خودم دارم با Laravel روی فدورا می‌سازمش و همچنان در حال توسعه‌اش هستم.</p>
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

        <section class="grid gap-5 sm:grid-cols-3">
            @foreach ($cards as [$title, $text, $url, $icon])
                <a href="{{ $url }}" class="panel block p-6 transition hover:-translate-y-1 hover:border-accent">
                    <i data-lucide="{{ $icon }}" class="h-6 w-6 text-accent"></i>
                    <h3 class="mt-4 font-display text-lg font-bold">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-7 text-muted">{{ $text }}</p>
                </a>
            @endforeach
        </section>

        <section class="panel mx-auto max-w-3xl p-7 sm:p-10">
            <h2 class="text-center font-display text-2xl font-bold">ارتباط با من</h2>
            <p class="mt-2 text-center text-sm text-muted">پیشنهاد، همکاری یا غلطی که پیدا کردی؟ برام بنویس.</p>

            <form method="POST" action="{{ route('contact.store') }}" class="mt-8 grid gap-5 sm:grid-cols-2">
                @csrf
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

                @foreach ([['name', 'نام', 'text', ''], ['email', 'ایمیل', 'email', ''], ['subject', 'موضوع', 'text', 'sm:col-span-2']] as [$field, $label, $type, $span])
                    <div class="{{ $span }}">
                        <label for="{{ $field }}" class="field-label">{{ $label }}</label>
                        <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" class="field" required>
                        @error($field)<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                    </div>
                @endforeach

                <div class="sm:col-span-2">
                    <label for="message" class="field-label">متن پیام</label>
                    <textarea id="message" name="message" rows="5" class="field" required minlength="10" maxlength="3000">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-hot">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-primary w-full py-3 sm:col-span-2">
                    <i data-lucide="send" class="h-4 w-4"></i> ارسال پیام
                </button>
            </form>
        </section>
    </div>
</x-app-layout>
