<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} — {{ config('app.name') }}</title>
    <style>
        body{margin:0;min-height:100vh;display:grid;place-items:center;background:#0b0f14;color:#e6e9ef;font-family:Vazirmatn,system-ui,sans-serif;text-align:center;padding:24px}
        b{font-size:72px}h1{font-size:28px;margin:12px 0}p{color:#8b93a1}
        a{display:inline-block;margin-top:20px;padding:10px 22px;border-radius:12px;background:#e6e9ef;color:#0b0f14;text-decoration:none}
    </style>
</head>
<body>
    <main>
        <b>{{ $code }}</b>
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
        <a href="/">{{ __('Back to home') }}</a>
    </main>
</body>
</html>
