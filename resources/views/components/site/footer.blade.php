@php
    // Cached for an hour; moves to a View Composer when more shared data appears.
    $footerCategories = \Illuminate\Support\Facades\Cache::remember(
        'footer.categories.'.app()->getLocale(),
        3600,
        fn () => \App\Models\Category::orderBy('sort_order')->limit(8)->get(['name', 'slug'])->toArray()
    );

    $quick = [
        [__('Home'), route('home')],
        [__('Articles'), url('/articles')],
        [__('Reviews'), url('/reviews')],
        [__('Gaming News'), url('/news')],
        [__('Community'), url('/community')],
        [__('Polls'), url('/polls')],
    ];

    $company = [
        [__('About Us'), route('about')],
        [__('Contact Us'), route('contact')],
        [__('Privacy Policy'), route('privacy')],
        [__('Terms of Service'), route('terms')],
    ];

    $social = config('savepoint.social');
    $socials = [
        ['GitHub', $social['github'], 'code-xml'],
        ['Instagram', $social['instagram'], 'camera'],
        ['Telegram', $social['telegram'], 'send'],
        ['Discord', $social['discord'], 'message-circle'],
    ];
@endphp

<footer class="mt-24 border-t border-line bg-surface/40">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">

            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" class="inline-block"><x-site.logo /></a>
                <p class="mt-4 max-w-sm text-sm leading-7 text-muted">
                    {{ __('SAVEPOINT is an independent gaming magazine and community: reviews, deep dives and news from the games we love.') }}
                </p>

                <div class="mt-6">
                    <p class="mb-3 text-xs font-semibold uppercase tracking-[0.18em] text-muted">{{ __('Follow us') }}</p>
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($socials as [$name, $url, $icon])
                            <li>
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3 py-1.5 text-xs font-medium text-muted transition hover:border-accent/60 hover:text-accent">
                                    <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5"></i>{{ $name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-2 lg:col-start-6">
                <h3 class="section-eyebrow mb-4">{{ __('Quick links') }}</h3>
                <ul class="space-y-2.5 text-sm">
                    @foreach ($quick as [$label, $url])
                        <li><a href="{{ $url }}" class="text-muted transition hover:text-ink">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="section-eyebrow mb-4">{{ __('Categories') }}</h3>
                <ul class="space-y-2.5 text-sm">
                    @forelse ($footerCategories as $category)
                        <li><a href="{{ url('/category/'.$category["slug"]) }}" class="text-muted transition hover:text-ink">{{ $category["name"] }}</a></li>
                    @empty
                        <li class="text-muted">—</li>
                    @endforelse
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="section-eyebrow mb-4">{{ __('SAVEPOINT') }}</h3>
                <ul class="space-y-2.5 text-sm">
                    @foreach ($company as [$label, $url])
                        <li><a href="{{ $url }}" class="text-muted transition hover:text-ink">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-line pt-6 text-xs text-muted sm:flex-row">
            <p>© {{ now()->year }} {{ config('savepoint.name') }}. {{ __('All rights reserved.') }}</p>
            <p>{{ __('Built with Laravel, Tailwind CSS and a lot of coffee.') }}</p>
        </div>
    </div>
</footer>
