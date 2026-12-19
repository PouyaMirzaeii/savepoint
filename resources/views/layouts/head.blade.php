@php
    $seo = $seo ?? [];
    $isFa = app()->getLocale() === 'fa';
    $fullTitle = (! empty($title) ? $title.' — ' : '').config('app.name');
    $ogTitle = ! empty($title) ? $title : config('app.name');
    $defaultDesc = $isFa
        ? 'سیوپوینت؛ مجله‌ی فارسی بازی‌های ویدیویی: خبر، تحلیل، نقد و راهنما برای گیمرها.'
        : 'SAVEPOINT — a Persian video game magazine: news, analysis, reviews and guides.';
    $desc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($seo['description'] ?? $defaultDesc))), 200);
    $query = http_build_query(request()->only(['category', 'source', 'page']));
    $canonical = url()->current().($query ? '?'.$query : '');
    $noindex = request()->is('search', 'community/new', 'login', 'register', 'forgot-password', 'reset-password/*', 'profile*', 'dashboard', 'admin*', 'contact/mine', 'locale/*');
    $ogType = $seo['type'] ?? 'website';
    $image = $seo['image'] ?? null;
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="color-scheme" content="dark light">

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $desc }}">
<link rel="canonical" href="{{ $canonical }}">
@if ($noindex)
    <meta name="robots" content="noindex,follow">
@endif

<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ $isFa ? 'fa_IR' : 'en_US' }}">
@if ($image)
    <meta property="og:image" content="{{ $image }}">
@endif
@if (! empty($seo['published']))
    <meta property="article:published_time" content="{{ $seo['published'] }}">
@endif
@if (! empty($seo['modified']))
    <meta property="article:modified_time" content="{{ $seo['modified'] }}">
@endif
<meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $desc }}">
@if ($image)
    <meta name="twitter:image" content="{{ $image }}">
@endif

@if (is_file(public_path('favicon.svg')))
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
@endif
@if (is_file(public_path('favicon.ico')) && filesize(public_path('favicon.ico')) > 0)
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
@endif
@if (is_file(public_path('apple-touch-icon.png')))
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
@endif

@if (! empty($seo['jsonld']))
    <script type="application/ld+json">{!! json_encode($seo['jsonld'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endif

{{-- Apply the saved theme before first paint (dark is the default) to avoid a flash --}}
<script>
    (function () {
        try {
            var saved = localStorage.getItem('savepoint-theme');
            document.documentElement.classList.toggle('dark', saved ? saved === 'dark' : true);
        } catch (e) {
            document.documentElement.classList.add('dark');
        }
    })();
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<script src="{{ asset('js/password-toggle.js') }}?v={{ @filemtime(public_path('js/password-toggle.js')) }}" defer></script>
