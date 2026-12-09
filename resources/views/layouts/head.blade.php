<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="color-scheme" content="dark light">

<title>{{ !empty($title) ? $title.' — ' : '' }}{{ config('app.name') }}</title>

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
