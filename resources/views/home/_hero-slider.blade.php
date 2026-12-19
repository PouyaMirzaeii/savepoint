@php $fa = app()->getLocale() === 'fa'; @endphp
@if ($slides->count() >= 2)
<style>
    .hs { position: relative; border-radius: 1.5rem; overflow: hidden; direction: ltr; background: #0b0b10; border: 1px solid rgba(255,255,255,.08); box-shadow: 0 30px 80px -30px rgba(0,0,0,.8); touch-action: pan-y; user-select: none; outline: none; }
    .hs:focus-visible { box-shadow: 0 0 0 2px #8b6cff, 0 30px 80px -30px rgba(0,0,0,.8); }
    .hs-stage { position: relative; width: 100%; aspect-ratio: 4 / 5; max-height: 34rem; }
    .hs-slide { position: absolute; inset: 0; display: block; opacity: 0; visibility: hidden; z-index: 0; color: #fff; text-decoration: none; transition: opacity 1.1s ease, visibility 0s linear 1.1s; }
    .hs-slide.on { opacity: 1; visibility: visible; z-index: 1; transition: opacity 1.1s ease, visibility 0s; }
    .hs-slide img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transform: scale(1); transition: transform 0s linear 1.2s; }
    .hs-slide.on img { transform: scale(1.08); transition: transform 9s linear 0s; }
    .hs-shade { position: absolute; inset: 0; background: linear-gradient(to top, rgba(7,7,12,.96) 0%, rgba(7,7,12,.6) 34%, rgba(7,7,12,.08) 68%), linear-gradient(to left, rgba(7,7,12,.5), transparent 60%); }
    .hs-cap { position: absolute; right: 1.25rem; left: 1.25rem; bottom: 2.75rem; direction: rtl; text-align: right; }
    .hs-cap > * { display: block; opacity: 0; transform: translateY(16px); transition: opacity .8s ease, transform .8s ease; }
    .hs-slide.on .hs-cap > * { opacity: 1; transform: none; }
    .hs-slide.on .hs-cap > :nth-child(1) { transition-delay: .25s; }
    .hs-slide.on .hs-cap > :nth-child(2) { transition-delay: .4s; }
    .hs-slide.on .hs-cap > :nth-child(3) { transition-delay: .55s; }
    .hs-slide.on .hs-cap > :nth-child(4) { transition-delay: .7s; }
    .hs-cap > .hs-badge { display: inline-block; padding: .25rem .8rem; border-radius: 99px; background: #8b6cff; color: #fff; font-size: .75rem; font-weight: 600; }
    .hs-title { margin-top: .9rem; font-weight: 800; font-size: clamp(1.3rem, 2.7vw, 2.3rem); line-height: 1.75; text-shadow: 0 2px 24px rgba(0,0,0,.6); }
    .hs-cap > .hs-ex { display: none; margin-top: .6rem; color: rgba(255,255,255,.78); font-size: .92rem; line-height: 1.95; }
    .hs-cap > .hs-cta { display: inline-flex; align-items: center; gap: .5rem; margin-top: 1.1rem; padding: .55rem 1.1rem; border-radius: 99px; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.25); backdrop-filter: blur(8px); font-size: .85rem; font-weight: 600; transition: background .25s, color .25s; }
    .hs-slide:hover .hs-cta { background: #fff; color: #0b0b10; }
    .hs-top { position: absolute; top: 1rem; left: 1rem; right: 1rem; z-index: 4; display: flex; justify-content: space-between; align-items: center; pointer-events: none; }
    .hs-top > * { pointer-events: auto; }
    .hs-count { font-size: .8rem; letter-spacing: .12em; color: rgba(255,255,255,.85); font-variant-numeric: tabular-nums; padding: .3rem .8rem; border-radius: 99px; background: rgba(10,10,16,.5); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,.12); }
    .hs-arrows { display: none; gap: .5rem; }
    .hs-arrow { width: 2.5rem; height: 2.5rem; border-radius: 99px; display: grid; place-items: center; color: #fff; background: rgba(10,10,16,.5); border: 1px solid rgba(255,255,255,.15); backdrop-filter: blur(10px); cursor: pointer; transition: background .25s, transform .25s; }
    .hs-arrow:hover { background: rgba(255,255,255,.22); transform: scale(1.06); }
    .hs-rail { display: none; position: absolute; z-index: 3; left: 1.5rem; bottom: 1.5rem; width: 19rem; flex-direction: column; gap: .15rem; padding: .5rem; border-radius: 1.1rem; background: rgba(10,10,16,.55); border: 1px solid rgba(255,255,255,.1); backdrop-filter: blur(16px); }
    .hs-tab { all: unset; box-sizing: border-box; cursor: pointer; display: grid; grid-template-columns: auto 1fr; gap: .15rem .6rem; align-items: center; padding: .5rem .75rem; border-radius: .75rem; direction: rtl; color: rgba(255,255,255,.65); transition: background .25s, color .25s; }
    .hs-tab:hover, .hs-tab.on { background: rgba(255,255,255,.09); color: #fff; }
    .hs-tab:focus-visible { outline: 2px solid #8b6cff; }
    .hs-num { font-size: .72rem; opacity: .6; font-variant-numeric: tabular-nums; }
    .hs-tt { font-size: .78rem; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .hs-pb { grid-column: 1 / -1; display: block; height: 2px; border-radius: 2px; background: rgba(255,255,255,.12); overflow: hidden; }
    .hs-pb i, .hs-dot i { display: block; width: 100%; height: 100%; transform: scaleX(0); background: linear-gradient(90deg, #8b6cff, #facc15); }
    .hs-pb i { transform-origin: right; }
    .hs-dot i { transform-origin: left; }
    .hs-dots { position: absolute; z-index: 4; left: 0; right: 0; bottom: 1rem; display: flex; justify-content: center; gap: .45rem; }
    .hs-dot { all: unset; box-sizing: border-box; cursor: pointer; position: relative; width: .5rem; height: .5rem; border-radius: 99px; background: rgba(255,255,255,.4); overflow: hidden; transition: width .35s; }
    .hs-dot.on { width: 2.2rem; }
    @media (min-width: 640px) { .hs-cap > .hs-ex { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; } }
    @media (min-width: 1024px) {
        .hs-stage { aspect-ratio: 21 / 9; min-height: 26rem; max-height: 36rem; }
        .hs-cap { left: auto; right: 2.75rem; bottom: 2.75rem; width: min(42rem, 54%); }
        .hs-rail { display: flex; }
        .hs-arrows { display: flex; }
        .hs-dots { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .hs-slide, .hs-slide.on, .hs-slide img, .hs-slide.on img, .hs-cap > * { transition: none !important; }
        .hs-slide.on img { transform: none; }
    }
</style>

<section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between">
        <h2 class="font-display text-2xl font-bold">{{ $fa ? 'مقالات برگزیده' : 'Featured articles' }}</h2>
        <a href="{{ route('articles') }}" class="view-all">{{ __('View all') }}</a>
    </div>

    <div class="hs mt-6" data-hs tabindex="0" role="region" aria-roledescription="carousel" aria-label="{{ $fa ? 'مقالات برگزیده' : 'Featured articles' }}">
        <div class="hs-stage">
            @foreach ($slides as $k => $item)
                @php $src = asset('storage/'.$item->slide_image).'?v='.(filemtime(storage_path('app/public/'.$item->slide_image)) ?: 0); @endphp
                <a href="{{ route('articles.show', $item->slug) }}" class="hs-slide {{ $k === 0 ? 'on' : '' }}" draggable="false"
                   aria-hidden="{{ $k === 0 ? 'false' : 'true' }}" tabindex="{{ $k === 0 ? '0' : '-1' }}">
                    <img src="{{ $src }}" alt="" draggable="false" decoding="async" {{ $k === 0 ? 'fetchpriority=high' : 'loading=lazy' }}>
                    <span class="hs-shade"></span>
                    <span class="hs-cap">
                        <span class="hs-badge">{{ $item->category?->name ?? ($fa ? 'مقاله' : 'Article') }}</span>
                        <span class="hs-title font-display">{{ $item->title }}</span>
                        @if ($item->excerpt)
                            <span class="hs-ex">{{ \Illuminate\Support\Str::limit(strip_tags($item->excerpt), 160) }}</span>
                        @endif
                        <span class="hs-cta">
                            {{ $fa ? 'خواندن مقاله' : 'Read article' }}
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                        </span>
                    </span>
                </a>
            @endforeach
        </div>

        <div class="hs-top">
            <span class="hs-count">01 / {{ str_pad((string) $slides->count(), 2, '0', STR_PAD_LEFT) }}</span>
            <span class="hs-arrows">
                <button type="button" class="hs-arrow" data-dir="-1" aria-label="{{ $fa ? 'قبلی' : 'Previous' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                </button>
                <button type="button" class="hs-arrow" data-dir="1" aria-label="{{ $fa ? 'بعدی' : 'Next' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </span>
        </div>

        <div class="hs-rail" role="tablist">
            @foreach ($slides as $k => $item)
                <button type="button" class="hs-tab {{ $k === 0 ? 'on' : '' }}" role="tab" data-go="{{ $k }}" aria-selected="{{ $k === 0 ? 'true' : 'false' }}">
                    <span class="hs-num">0{{ $k + 1 }}</span>
                    <span class="hs-tt">{{ $item->title }}</span>
                    <span class="hs-pb"><i></i></span>
                </button>
            @endforeach
        </div>

        <div class="hs-dots">
            @foreach ($slides as $k => $item)
                <button type="button" class="hs-dot {{ $k === 0 ? 'on' : '' }}" data-go="{{ $k }}" aria-label="{{ $item->title }}"><i></i></button>
            @endforeach
        </div>
    </div>
</section>

<script>
(function () {
    function init(root) {
        var slides = [].slice.call(root.querySelectorAll('.hs-slide'));
        var ctrls = [].slice.call(root.querySelectorAll('[data-go]'));
        var cnt = root.querySelector('.hs-count');
        var n = slides.length, i = 0, DUR = 7000, elapsed = 0, last = null;
        var hv = false, fc = false, off = false, sx = null, swallow = false;
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var pad = function (x) { return (x < 10 ? '0' : '') + x; };
        var idx = function (c) { return parseInt(c.getAttribute('data-go'), 10); };

        function show(k) {
            i = ((k % n) + n) % n; elapsed = 0;
            slides.forEach(function (s, j) {
                var on = j === i;
                s.classList.toggle('on', on);
                s.setAttribute('aria-hidden', on ? 'false' : 'true');
                s.setAttribute('tabindex', on ? '0' : '-1');
            });
            ctrls.forEach(function (c) {
                var on = idx(c) === i, b = c.querySelector('i');
                c.classList.toggle('on', on);
                c.setAttribute('aria-selected', on ? 'true' : 'false');
                if (b) b.style.transform = 'scaleX(0)';
            });
            if (cnt) cnt.textContent = pad(i + 1) + ' / ' + pad(n);
        }
        function paint(p) {
            ctrls.forEach(function (c) {
                if (idx(c) !== i) return;
                var b = c.querySelector('i');
                if (b) b.style.transform = 'scaleX(' + p + ')';
            });
        }
        function tick(t) {
            if (last === null) last = t;
            var dt = t - last; last = t;
            if (dt > 200) dt = 16;
            if (!(hv || fc || off || document.hidden || reduce)) {
                elapsed += dt;
                if (elapsed >= DUR) show(i + 1); else paint(elapsed / DUR);
            }
            requestAnimationFrame(tick);
        }

        ctrls.forEach(function (c) { c.addEventListener('click', function () { show(idx(c)); }); });
        [].slice.call(root.querySelectorAll('[data-dir]')).forEach(function (b) {
            b.addEventListener('click', function () { show(i + parseInt(b.getAttribute('data-dir'), 10)); });
        });

        root.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') hv = true; });
        root.addEventListener('pointerleave', function () { hv = false; });
        var kb = function () { setTimeout(function () { fc = !!root.querySelector(':focus-visible'); }, 0); };
        root.addEventListener('focusin', kb);
        root.addEventListener('focusout', kb);
        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') { show(i - 1); e.preventDefault(); }
            if (e.key === 'ArrowRight') { show(i + 1); e.preventDefault(); }
        });

        root.addEventListener('pointerdown', function (e) { if (e.pointerType === 'mouse' && e.button !== 0) return; sx = e.clientX; swallow = false; });
        root.addEventListener('pointerup', function (e) {
            if (sx === null) return;
            var d = e.clientX - sx; sx = null;
            if (Math.abs(d) > 50) { swallow = true; show(i + (d < 0 ? 1 : -1)); }
        });
        root.addEventListener('pointercancel', function () { sx = null; });
        root.addEventListener('click', function (e) { if (swallow) { e.preventDefault(); e.stopPropagation(); swallow = false; } }, true);

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (es) { off = !es[0].isIntersecting; }, { threshold: 0.25 }).observe(root);
        }

        show(0);
        requestAnimationFrame(tick);
    }
    [].slice.call(document.querySelectorAll('[data-hs]')).forEach(init);
})();
</script>
@endif
