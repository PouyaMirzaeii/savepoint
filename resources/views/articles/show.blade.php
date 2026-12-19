<x-app-layout :title="$article->title">
    @php $img = $article->cover_image ?: $article->game?->cover_image; @endphp

    <article class="article-panel mx-auto max-w-4xl px-5 py-8 sm:px-12 sm:py-12">
        <header>
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <a href="{{ route('category', $article->category->slug) }}" class="font-semibold"
                   style="color: {{ $article->category->color }}">{{ $article->category->name }}</a>
                <span class="text-muted">{{ $article->published_at->translatedFormat('j F Y') }}</span>
                <span class="text-muted">· {{ __(':n min read', ['n' => $article->reading_time]) }}</span>
            </div>

            <h1 class="mt-4 font-display text-3xl font-bold leading-[1.5] sm:text-4xl">{{ $article->title }}</h1>

            @if ($article->subtitle)
                <p class="mt-3 text-center text-lg text-muted">{{ $article->subtitle }}</p>
            @endif

            <p class="mt-5 text-sm text-muted">
                {{ __('By') }} <span class="font-medium text-ink">{{ $article->author->name }}</span>
                @if ($article->game) · <span dir="auto">{{ $article->game->title }}</span> @endif
            </p>
        </header>

        @if ($img)
            <img src="{{ asset('storage/'.$img) }}" alt="{{ $article->title }}"
                 class="mt-8 w-full rounded-2xl border border-line object-cover">
        @endif

        
<nav id="article-toc" class="article-toc mt-10" hidden aria-label="فهرست مطالب">
    <h2>در این مقاله می‌خوانید</h2>

    <div id="article-toc-wrap" class="article-toc__wrap">
        <ul id="article-toc-list"></ul>
    </div>

    <button
        id="article-toc-toggle"
        class="article-toc__toggle"
        type="button"
        aria-expanded="false"
        aria-controls="article-toc-wrap"
        hidden
    >
        نمایش همه سرفصل‌ها
        <span aria-hidden="true">⌄</span>
    </button>
</nav>

<div id="article-content" class="article-body mt-10">{!! $article->content !!}</div>
@include('articles._news-extra')
<script>
/* pauseOthers: فقط یک صدا هم‌زمان پخش شود */
document.addEventListener('play', function (e) {
  var t = e.target;
  if (!t || !t.matches || !t.matches('audio,video')) return;
  if (t.tagName === 'VIDEO' && t.muted) return;
  document.querySelectorAll('audio,video').forEach(function (m) {
    if (m !== t && !m.paused && !(m.tagName === 'VIDEO' && m.muted)) m.pause();
  });
}, true);
</script>
<script>
(function(){
  var h=document.querySelector('h1'); if(!h) return;
  function fit(){
    h.style.whiteSpace='nowrap'; h.style.fontSize='';
    var s=parseFloat(getComputedStyle(h).fontSize);
    while(h.scrollWidth>h.clientWidth && s>20){ s-=1; h.style.fontSize=s+'px'; }
    if(h.scrollWidth>h.clientWidth){ h.style.whiteSpace=''; h.style.fontSize=''; }
  }
  fit(); addEventListener('resize',fit);
  if(document.fonts) document.fonts.ready.then(fit);
})();
</script>

    @include('articles._trailer')

<script>
document.addEventListener('DOMContentLoaded', () => {
    const article = document.getElementById('article-content');
    const toc = document.getElementById('article-toc');
    const list = document.getElementById('article-toc-list');
    const wrap = document.getElementById('article-toc-wrap');
    const toggle = document.getElementById('article-toc-toggle');

    if (!article || !toc || !list || !wrap || !toggle) return;

    const headings = article.querySelectorAll('h2, h3');
    if (!headings.length) return;

    const usedIds = new Set();

    headings.forEach((heading, index) => {
        const base = heading.textContent.trim()
            .toLowerCase()
            .normalize('NFKC')
            .replace(/[^\p{L}\p{N}]+/gu, '-')
            .replace(/^-|-$/g, '') || `section-${index + 1}`;

        let id = base;
        let suffix = 2;

        while (usedIds.has(id) || document.getElementById(id)) {
            id = `${base}-${suffix++}`;
        }

        usedIds.add(id);
        heading.id = id;

        const item = document.createElement('li');
        if (heading.tagName === 'H3') item.classList.add('toc-subitem');

        const link = document.createElement('a');
        link.href = `#${id}`;
        link.textContent = heading.textContent.trim();

        item.appendChild(link);
        list.appendChild(item);
    });

    toc.hidden = false;

    if (list.children.length <= 6) return;

    wrap.classList.add('is-collapsible');
    wrap.style.maxHeight = '10rem';
    toggle.hidden = false;

    toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') === 'true';

        if (expanded) {
            wrap.style.maxHeight = '10rem';
            wrap.classList.remove('is-expanded');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.innerHTML = 'نمایش همه سرفصل‌ها <span aria-hidden="true">⌄</span>';
        } else {
            wrap.style.maxHeight = wrap.scrollHeight + 'px';
            wrap.classList.add('is-expanded');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.innerHTML = 'بستن فهرست <span aria-hidden="true">⌃</span>';
        }
    });

    wrap.addEventListener('transitionend', () => {
        if (toggle.getAttribute('aria-expanded') === 'true') {
            wrap.style.maxHeight = 'none';
        }
    });
});
</script>


        @if ($article->tags->isNotEmpty())
            <div class="mt-10 flex flex-wrap gap-2">
                @foreach ($article->tags as $tag)
                    <span class="rounded-full border border-line px-3 py-1 text-xs text-muted">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif

        @include('articles._review')

        @include('articles._actions')


        @if ($previous || $next)
            <nav class="mt-12 grid gap-4 border-t border-line pt-8 sm:grid-cols-2">
                @if ($previous)
                    <a href="{{ route('articles.show', $previous->slug) }}" class="rounded-xl border border-line p-4 transition hover:border-accent/60">
                        <span class="text-xs text-muted">{{ $article->type === \App\Models\Article::TYPE_NEWS ? 'خبر قبلی' : __('Previous article') }}</span>
                        <span class="mt-1 block text-sm font-semibold">{{ $previous->title }}</span>
                    </a>
                @endif
                @if ($next)
                    <a href="{{ route('articles.show', $next->slug) }}" class="rounded-xl border border-line p-4 transition hover:border-accent/60 sm:col-start-2">
                        <span class="text-xs text-muted">{{ $article->type === \App\Models\Article::TYPE_NEWS ? 'خبر بعدی' : __('Next article') }}</span>
                        <span class="mt-1 block text-sm font-semibold">{{ $next->title }}</span>
                    </a>
                @endif
            </nav>
        @endif
    </article>

    @include('articles._comments')

    @if ($related->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pb-28 pt-20 sm:px-6 lg:px-8">
            <h2 class="text-center font-display text-3xl font-black">{{ $article->type === \App\Models\Article::TYPE_NEWS ? 'خبرهای مرتبط' : __('Related articles') }}</h2>
            <div class="mt-12 flex flex-wrap justify-center gap-5">
                @foreach ($related as $item)
                    <div class="w-full sm:w-[calc(50%-0.625rem)] lg:w-[calc(33.333%-0.85rem)]"><x-site.article-card :article="$item" /></div>
                @endforeach
            </div>
        </section>
    @endif
</x-app-layout>
