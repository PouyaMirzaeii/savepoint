<x-app-layout :title="__('Terms of Service')">
    <section class="mx-auto max-w-3xl space-y-5 px-4 py-16 leading-8 text-ink/90 sm:px-6">
        <h1 class="font-display text-3xl font-bold text-ink">{{ __('Terms of Service') }}</h1>

        @if (app()->getLocale() === 'fa')
            <h2 class="font-display text-xl font-bold text-ink">قوانین استفاده</h2>
            <ul class="list-disc space-y-1 ps-6">
                <li>با ثبت‌نام و استفاده از سایت، این شرایط را می‌پذیرید.</li>
                <li>در دیدگاه‌ها و انجمن، محترمانه رفتار کنید. توهین، تبعیض، تبلیغات و هرزنامه ممنوع است.</li>
                <li>مسئولیت محتوایی که منتشر می‌کنید با خودتان است.</li>
                <li>مدیران می‌توانند محتوای نامناسب را حذف و حساب‌های متخلف را مسدود کنند.</li>
                <li>مقالات و نقدهای سایت متعلق به نویسندگان آن‌هاست؛ بازنشر بدون ذکر منبع مجاز نیست.</li>
            </ul>
            <p class="text-sm text-muted">این متن برای پروژه دانشگاهی نوشته شده و جایگزین مشاوره حقوقی نیست.</p>
        @else
            <h2 class="font-display text-xl font-bold text-ink">Rules of use</h2>
            <ul class="list-disc space-y-1 ps-6">
                <li>By registering and using the site you accept these terms.</li>
                <li>Be respectful in comments and the forum. No insults, discrimination, ads or spam.</li>
                <li>You are responsible for the content you post.</li>
                <li>Moderators may remove inappropriate content and ban offending accounts.</li>
                <li>Articles and reviews belong to their authors; republishing without credit is not allowed.</li>
            </ul>
            <p class="text-sm text-muted">This text was written for a university project and is not legal advice.</p>
        @endif
    </section>
</x-app-layout>
