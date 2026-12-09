@php($isRtl = in_array(app()->getLocale(), config('savepoint.rtl_locales'), true))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" class="dark">
    <head>
        @include('layouts.head', ['title' => null])
    </head>
    <body class="min-h-screen bg-bg font-sans text-ink antialiased">
        <div class="hero-glow relative flex min-h-screen flex-col items-center justify-center px-4 py-12">
            <div class="absolute end-4 top-4 flex items-center gap-1">
                <x-site.locale-switch />
                <x-site.theme-toggle />
            </div>

            <a href="{{ route('home') }}" class="transition hover:opacity-90" aria-label="{{ config('savepoint.name') }}">
                <x-site.logo size="lg" />
            </a>

            <div class="mt-8 w-full max-w-md rounded-2xl border border-line bg-surface p-6 shadow-card sm:p-8">
                {{ $slot }}
            </div>

            <a href="{{ route('home') }}" class="mt-6 text-sm text-muted transition hover:text-ink">
                {{ __('Back to home') }}
            </a>
        </div>

        <x-site.toast />
    </body>
</html>
