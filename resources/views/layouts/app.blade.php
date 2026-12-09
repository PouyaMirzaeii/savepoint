@php($isRtl = in_array(app()->getLocale(), config('savepoint.rtl_locales'), true))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" class="dark">
    <head>
        @include('layouts.head', ['title' => $attributes->get('title')])
    </head>
    <body class="min-h-screen bg-bg font-sans text-ink antialiased">
        <div class="flex min-h-screen flex-col">
            <x-site.header />

            @isset($header)
                <div class="border-b border-line bg-surface/50">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            <main class="flex-1">
                {{ $slot }}
            </main>

            <x-site.footer />
        </div>

        <x-site.toast />
        <x-site.back-to-top />
    </body>
</html>
