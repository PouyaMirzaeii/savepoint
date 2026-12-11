<x-app-layout :title="__('Privacy Policy')">
    <section class="mx-auto max-w-3xl space-y-5 px-4 py-16 leading-8 text-ink/90 sm:px-6">
        <h1 class="font-display text-3xl font-bold text-ink">{{ __('Privacy Policy') }}</h1>

        @if (app()->getLocale() === 'fa')
            <h2 class="font-display text-xl font-bold text-ink">اطلاعاتی که جمع می‌کنیم</h2>
            <p>هنگام ثبت‌نام: نام، نام کاربری، ایمیل و گذرواژه (به‌صورت هش‌شده). هنگام استفاده از سایت: دیدگاه‌ها، پاسخ‌های انجمن، لایک‌ها، نشان‌شده‌ها و رأی‌ها. هنگام تماس با ما: نام، ایمیل و متن پیام.</p>
            <h2 class="font-display text-xl font-bold text-ink">استفاده از اطلاعات</h2>
            <p>اطلاعات فقط برای اجرای امکانات سایت (ورود، نمایش دیدگاه، شمارش رأی و پاسخ به پیام‌ها) استفاده می‌شود و به شخص ثالث فروخته یا داده نمی‌شود.</p>
            <h2 class="font-display text-xl font-bold text-ink">کوکی‌ها</h2>
            <p>از کوکی برای نگه‌داشتن نشست ورود، زبان و پوسته (روشن/تیره) استفاده می‌کنیم.</p>
            <h2 class="font-display text-xl font-bold text-ink">حذف اطلاعات</h2>
            <p>می‌توانید حساب خود را از صفحه پروفایل حذف کنید؛ با حذف حساب، اطلاعات شما هم پاک می‌شود.</p>
            <p class="text-sm text-muted">این متن برای پروژه دانشگاهی نوشته شده و جایگزین مشاوره حقوقی نیست.</p>
        @else
            <h2 class="font-display text-xl font-bold text-ink">What we collect</h2>
            <p>On sign-up: name, username, email and password (hashed). While using the site: comments, forum replies, likes, bookmarks and votes. When you contact us: name, email and message.</p>
            <h2 class="font-display text-xl font-bold text-ink">How we use it</h2>
            <p>Only to run site features (login, comments, vote counting, replying to messages). We never sell or share it with third parties.</p>
            <h2 class="font-display text-xl font-bold text-ink">Cookies</h2>
            <p>We use cookies for your login session, language and theme (light/dark).</p>
            <h2 class="font-display text-xl font-bold text-ink">Deleting your data</h2>
            <p>You can delete your account from the profile page; your data is removed with it.</p>
            <p class="text-sm text-muted">This text was written for a university project and is not legal advice.</p>
        @endif
    </section>
</x-app-layout>
