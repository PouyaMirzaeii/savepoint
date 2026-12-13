@php
    $trailerName = $article->game?->slug;
    $trailerFile = $trailerName ? 'trailers/'.$trailerName.'.mp4' : null;
    if (! ($trailerFile && \Illuminate\Support\Facades\Storage::disk('public')->exists($trailerFile))) {
        $trailerName = $article->slug;
        $trailerFile = 'trailers/'.$trailerName.'.mp4';
    }
    $trailerUrl = \Illuminate\Support\Facades\Storage::disk('public')->exists($trailerFile)
        ? asset('storage/'.$trailerFile) : null;
    $trailerPoster = $article->game?->cover_image ? asset('storage/'.$article->game->cover_image) : null;
    $trailerLabel = $article->game?->title;
    $trailerSubs = null; $subLang = 'fa'; $subLabel = 'فارسی';
    foreach ([['fa', 'فارسی'], ['en', 'English']] as [$l, $n]) {
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists('trailers/'.$trailerName.'.'.$l.'.vtt')) {
            $trailerSubs = asset('storage/trailers/'.$trailerName.'.'.$l.'.vtt'); $subLang = $l; $subLabel = $n; break;
        }
    }
@endphp

@if ($trailerUrl)
<style>
    .tp-wrap { margin-top: 2.5rem; }
    .tp-title { display: flex; align-items: center; gap: .7rem; margin-bottom: 1rem; font-size: 1.4rem; font-weight: 900; }
    .tp-title i { width: 6px; height: 1.6rem; border-radius: 9px; background: linear-gradient(#22d3ee, #8b5cf6, #f43f5e); }
    .tp { position: relative; margin-inline: auto; overflow: hidden; border-radius: 1.2rem; background: #05060b; color: #fff;
        border: 1px solid rgb(139 92 246 / .45); box-shadow: 0 30px 60px -35px #8b5cf6; transition: width .35s ease; direction: ltr; }
    .tp[data-size="s"] { width: min(100%, 26rem); }
    .tp[data-size="m"] { width: 100%; }
    .tp[data-size="l"] { width: min(94vw, 72rem); margin-inline: calc(50% - min(47vw, 36rem)); }
    .tp video { display: block; width: 100%; aspect-ratio: 16 / 9; background: #000; object-fit: contain; cursor: pointer; }
    .tp-big { position: absolute; top: 50%; left: 50%; display: grid; place-items: center; width: 4.5rem; height: 4.5rem; padding-left: 5px;
        transform: translate(-50%, -50%); border-radius: 999px; font-size: 1.6rem; background: rgb(0 0 0 / .6);
        border: 2px solid rgb(255 255 255 / .7); backdrop-filter: blur(6px); transition: .25s; cursor: pointer; }
    .tp-big:hover { transform: translate(-50%, -50%) scale(1.1); background: #8b5cf6; }
    .tp.is-playing .tp-big { opacity: 0; pointer-events: none; }
    .tp-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem .5rem; padding: .55rem .8rem;
        background: linear-gradient(120deg, rgb(20 18 40), rgb(8 12 24)); font-size: .8rem; }
    .tp-btn { display: inline-grid; place-items: center; min-width: 2.1rem; height: 2.1rem; padding: 0 .6rem; border-radius: .6rem; color: #fff;
        font-weight: 800; background: rgb(255 255 255 / .09); transition: .2s; white-space: nowrap; }
    .tp-btn:hover { background: #8b5cf6; }
    .tp-time { min-width: 6.2rem; text-align: center; color: rgb(255 255 255 / .75); font-variant-numeric: tabular-nums; }
    .tp-seek { flex: 1 1 10rem; accent-color: #8b5cf6; height: 1.2rem; cursor: pointer; }
    .tp-vol { width: 5rem; accent-color: #22d3ee; cursor: pointer; }
    .tp-menu { position: relative; }
    .tp-pop { position: absolute; bottom: 2.7rem; left: 0; display: none; flex-direction: column; min-width: 5rem; padding: .3rem; z-index: 5;
        border-radius: .7rem; background: #0d0f1c; border: 1px solid rgb(255 255 255 / .18); }
    .tp-menu.is-open .tp-pop { display: flex; }
    .tp-pop button { padding: .35rem .8rem; border-radius: .5rem; text-align: center; }
    .tp-pop button:hover { background: rgb(255 255 255 / .12); }
    .tp-pop button.is-on { background: #8b5cf6; font-weight: 800; }
    .tp video::cue { font-family: Vazirmatn, Tahoma, sans-serif; font-size: 1.15rem; line-height: 1.7; color: #fff; background: rgb(0 0 0 / .7); }
    .tp-cc.is-off { opacity: .45; text-decoration: line-through; }
    @media (max-width: 640px) { .tp-vol { display: none; } .tp[data-size="s"] { width: 100%; } }
</style>

<section class="tp-wrap" aria-label="تریلر">
    <h2 class="tp-title"><i></i>{{ $trailerLabel ? 'تریلر '.$trailerLabel : 'تریلر رسمی' }}</h2>

    <div class="tp" data-trailer data-size="m" tabindex="0">
        <video preload="metadata" playsinline @if ($trailerPoster) poster="{{ $trailerPoster }}" @endif src="{{ $trailerUrl }}">
            @if ($trailerSubs)<track kind="subtitles" srclang="{{ $subLang }}" label="{{ $subLabel }}" src="{{ $trailerSubs }}" default>@endif
        </video>
        <span class="tp-big" data-act="toggle">▶</span>

        <div class="tp-bar">
            <button type="button" class="tp-btn" data-act="toggle" title="پخش / توقف" data-play>▶</button>
            <span class="tp-time" data-time>0:00 / 0:00</span>
            <input type="range" class="tp-seek" data-seek min="0" max="1000" value="0" aria-label="جلو و عقب">
            <button type="button" class="tp-btn" data-act="mute" title="صدا" data-mute>🔊</button>
            <input type="range" class="tp-vol" data-vol min="0" max="1" step="0.05" value="1" aria-label="صدا">

            <div class="tp-menu" data-menu="speed">
                <button type="button" class="tp-btn" data-act="menu" title="سرعت پخش" data-speed-label>1x</button>
                <div class="tp-pop">
                    @foreach ([0.5, 0.75, 1, 1.25, 1.5, 2] as $rate)
                        <button type="button" data-rate="{{ $rate }}" class="{{ $rate == 1 ? 'is-on' : '' }}">{{ $rate }}x</button>
                    @endforeach
                </div>
            </div>

            <div class="tp-menu" data-menu="size">
                <button type="button" class="tp-btn" data-act="menu" title="اندازه‌ی پخش‌کننده">⤢ اندازه</button>
                <div class="tp-pop">
                    <button type="button" data-size-set="s">کوچک</button>
                    <button type="button" data-size-set="m" class="is-on">متوسط</button>
                    <button type="button" data-size-set="l">بزرگ</button>
                </div>
            </div>

            @if ($trailerSubs)<button type="button" class="tp-btn tp-cc" data-act="cc" title="Subtitles">CC {{ $subLabel }}</button>@endif
            <a class="tp-btn" href="{{ $trailerUrl }}" download="{{ $trailerName }}-trailer.mp4" title="دانلود ویدیو">⬇ دانلود</a>
            <button type="button" class="tp-btn" data-act="full" title="تمام‌صفحه">⛶</button>
        </div>
    </div>
</section>

<script>
(() => {
    document.querySelectorAll('[data-trailer]').forEach((box) => {
        const v = box.querySelector('video');
        const $ = (s) => box.querySelector(s);
        const seek = $('[data-seek]'), time = $('[data-time]'), vol = $('[data-vol]');
        const fmt = (t) => { t = Math.max(0, Math.floor(t || 0)); return Math.floor(t / 60) + ':' + String(t % 60).padStart(2, '0'); };
        const closeMenus = () => box.querySelectorAll('.tp-menu').forEach((m) => m.classList.remove('is-open'));
        const toggle = () => (v.paused ? v.play() : v.pause());

        const paint = () => {
            time.textContent = fmt(v.currentTime) + ' / ' + fmt(v.duration);
            if (!seek.matches(':active') && v.duration) seek.value = (v.currentTime / v.duration) * 1000;
        };
        v.addEventListener('timeupdate', paint);
        v.addEventListener('loadedmetadata', paint);
        v.addEventListener('play', () => { box.classList.add('is-playing'); $('[data-play]').textContent = '❚❚'; });
        v.addEventListener('pause', () => { box.classList.remove('is-playing'); $('[data-play]').textContent = '▶'; });
        v.addEventListener('click', toggle);
        v.addEventListener('loadedmetadata', () => { const t = v.textTracks[0]; if (t) t.mode = 'showing'; });
        seek.addEventListener('input', () => { if (v.duration) v.currentTime = (seek.value / 1000) * v.duration; });
        vol.addEventListener('input', () => { v.volume = vol.value; v.muted = v.volume === 0; $('[data-mute]').textContent = v.muted ? '🔇' : '🔊'; });

        box.addEventListener('click', (e) => {
            const act = e.target.closest('[data-act]')?.dataset.act;
            const rate = e.target.closest('[data-rate]');
            const size = e.target.closest('[data-size-set]');
            if (act === 'toggle') toggle();
            else if (act === 'mute') { v.muted = !v.muted; $('[data-mute]').textContent = v.muted ? '🔇' : '🔊'; }
            else if (act === 'cc') {
                const t = v.textTracks[0];
                if (t) { t.mode = t.mode === 'showing' ? 'hidden' : 'showing'; e.target.closest('[data-act]').classList.toggle('is-off', t.mode !== 'showing'); }
            }
            else if (act === 'full') { document.fullscreenElement ? document.exitFullscreen() : box.requestFullscreen?.(); }
            else if (act === 'menu') {
                const menu = e.target.closest('.tp-menu'), was = menu.classList.contains('is-open');
                closeMenus(); menu.classList.toggle('is-open', !was);
            } else if (rate) {
                v.playbackRate = parseFloat(rate.dataset.rate);
                $('[data-speed-label]').textContent = rate.dataset.rate + 'x';
                box.querySelectorAll('[data-rate]').forEach((b) => b.classList.toggle('is-on', b === rate)); closeMenus();
            } else if (size) {
                box.dataset.size = size.dataset.sizeSet;
                box.querySelectorAll('[data-size-set]').forEach((b) => b.classList.toggle('is-on', b === size)); closeMenus();
            }
        });
        document.addEventListener('click', (e) => { if (!box.contains(e.target)) closeMenus(); });
        box.addEventListener('keydown', (e) => {
            if (e.target.matches('input')) return;
            if (e.code === 'Space') { e.preventDefault(); toggle(); }
            if (e.code === 'ArrowRight') v.currentTime += 5;
            if (e.code === 'ArrowLeft') v.currentTime -= 5;
        });
    });
})();
</script>
@endif
