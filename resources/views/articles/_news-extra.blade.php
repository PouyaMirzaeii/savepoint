@php
    $isNews = $article->type === \App\Models\Article::TYPE_NEWS;
    $vid = $isNews ? $article->video_id : null;
    $rich = $isNews && str_contains((string) $article->content, '<!--rich-->');
@endphp

@if ($isNews)
<style>
    @if ($rich)
    #article-content { max-width: 46rem; margin-inline: auto; }
    #article-content p { font-size: 1.08rem; line-height: 2.15; margin: 1.15rem 0; text-align: justify; }
    #article-content > p:first-of-type { font-size: 1.22rem; font-weight: 600; line-height: 2.1; }
    #article-content p:last-child { margin-top: 2.2rem; text-align: start; }
    #article-content p:last-child a { display: inline-block; padding: .5rem 1.1rem; border-radius: .8rem; font-weight: 700;
        text-decoration: none; background: rgb(139 92 246 / .15); border: 1px solid rgb(139 92 246 / .5); transition: .2s; }
    #article-content p:last-child a:hover { background: #8b5cf6; color: #fff; }
    @endif
    .nv-wrap { margin: 2.5rem auto 0; max-width: 46rem; }
    .nv-title { display: flex; align-items: center; gap: .7rem; margin-bottom: 1rem; font-size: 1.3rem; font-weight: 900; }
    .nv-title i { width: 6px; height: 1.5rem; border-radius: 9px; background: linear-gradient(#22d3ee, #8b5cf6, #f43f5e); }
    .nv-title a { margin-inline-start: auto; font-size: .8rem; font-weight: 600; opacity: .7; text-decoration: none; }
    .nv-title a:hover { opacity: 1; }
    .nv-box { position: relative; overflow: hidden; aspect-ratio: 16 / 9; border-radius: 1.2rem; background: #05060b; direction: ltr;
        border: 1px solid rgb(139 92 246 / .45); box-shadow: 0 30px 60px -35px #8b5cf6; cursor: pointer; }
    .nv-box img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
    .nv-box:hover img { transform: scale(1.04); }
    .nv-box iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .nv-play { position: absolute; top: 50%; left: 50%; display: grid; place-items: center; width: 4.6rem; height: 4.6rem; padding-left: 5px;
        transform: translate(-50%, -50%); border-radius: 999px; font-size: 1.6rem; color: #fff; background: rgb(0 0 0 / .6);
        border: 2px solid rgb(255 255 255 / .7); backdrop-filter: blur(6px); transition: .25s; }
    .nv-box:hover .nv-play { transform: translate(-50%, -50%) scale(1.1); background: #8b5cf6; }
</style>
@endif

@if ($vid)
<section class="nv-wrap" aria-label="ویدیو">
    <h2 class="nv-title"><i></i>ویدیوی این خبر
        <a href="https://www.youtube.com/watch?v={{ $vid }}" target="_blank" rel="noopener nofollow">تماشا در یوتیوب ↗</a>
    </h2>
    <div class="nv-box" data-nv="{{ $vid }}" role="button" tabindex="0" aria-label="پخش ویدیو">
        <img src="https://i.ytimg.com/vi/{{ $vid }}/hqdefault.jpg" alt="{{ $article->title }}" loading="lazy">
        <span class="nv-play">▶</span>
    </div>
</section>
<script>
(() => {
    document.querySelectorAll('[data-nv]').forEach((box) => {
        const go = () => {
            const f = document.createElement('iframe');
            f.src = 'https://www.youtube-nocookie.com/embed/' + box.dataset.nv + '?autoplay=1&rel=0';
            f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            f.allowFullscreen = true;
            f.title = 'ویدیو';
            box.replaceChildren(f);
            box.style.cursor = 'auto';
        };
        box.addEventListener('click', go, { once: true });
        box.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); } }, { once: true });
    });
})();
</script>
@endif
