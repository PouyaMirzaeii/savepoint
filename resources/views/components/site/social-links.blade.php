@php
    $social = config('savepoint.social');
    $items = [
        ['telegram', 'Telegram', $social['telegram'], '#229ED9'],
        ['discord', 'Discord', '#', '#5865F2'],
        ['github', 'GitHub', $social['github'], '#24292F'],
    ];
@endphp

<ul {{ $attributes->merge(['class' => 'flex flex-wrap gap-2']) }}>
    @foreach ($items as [$icon, $name, $url, $color])
        <li>
            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" @if ($icon === 'discord') data-discord="{{ $social['discord'] }}" @endif class="social-btn" style="--brand: {{ $color }}">
                <img src="{{ asset('images/social/'.$icon.'.svg') }}" alt="">
                <span dir="ltr">{{ $name }}</span>
            </a>
        </li>
    @endforeach
</ul>
