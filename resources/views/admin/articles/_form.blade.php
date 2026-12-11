@php
    $publishedAt = old('published_at', $article->published_at?->format('Y-m-d\TH:i'));
    $tagsValue = old('tags', $article->exists ? $article->tags->pluck('name')->implode('، ') : '');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-8 grid gap-8 lg:grid-cols-3">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    {{-- Main column --}}
    <div class="space-y-6 lg:col-span-2">
        <div>
            <label for="title" class="field-label">{{ __('Title') }}</label>
            <input id="title" name="title" value="{{ old('title', $article->title) }}" class="field" maxlength="200" required>
            <x-admin.error name="title" />
        </div>

        <div>
            <label for="subtitle" class="field-label">{{ __('Subtitle') }}</label>
            <input id="subtitle" name="subtitle" value="{{ old('subtitle', $article->subtitle) }}" class="field" maxlength="255">
            <x-admin.error name="subtitle" />
        </div>

        <div>
            <label for="excerpt" class="field-label">{{ __('Excerpt') }}</label>
            <textarea id="excerpt" name="excerpt" rows="3" class="field" maxlength="400">{{ old('excerpt', $article->excerpt) }}</textarea>
            <x-admin.error name="excerpt" />
        </div>

        <div x-data="{
                wrap(tag) {
                    const t = $refs.body, s = t.selectionStart, e = t.selectionEnd;
                    const sel = t.value.slice(s, e) || '...';
                    const html = tag === 'ul'
                        ? '<ul>\n<li>' + sel.split('\n').join('</li>\n<li>') + '</li>\n</ul>'
                        : '<' + tag + '>' + sel + '</' + tag + '>';
                    t.setRangeText(html, s, e, 'end');
                    t.focus();
                },
                link() {
                    const url = prompt('https://');
                    if (!url) return;
                    const t = $refs.body, s = t.selectionStart, e = t.selectionEnd;
                    t.setRangeText('<a href=\x22' + url + '\x22>' + (t.value.slice(s, e) || url) + '</a>', s, e, 'end');
                    t.focus();
                }
            }">
            <label for="content" class="field-label">{{ __('Content') }}</label>

            <div class="mb-2 flex flex-wrap gap-2">
                <button type="button" class="btn-outline px-3 py-1 text-xs" @click="wrap('h2')">H2</button>
                <button type="button" class="btn-outline px-3 py-1 text-xs" @click="wrap('h3')">H3</button>
                <button type="button" class="btn-outline px-3 py-1 text-xs font-bold" @click="wrap('strong')">B</button>
                <button type="button" class="btn-outline px-3 py-1 text-xs italic" @click="wrap('em')">I</button>
                <button type="button" class="btn-outline px-3 py-1 text-xs" @click="wrap('p')">{{ __('Paragraph') }}</button>
                <button type="button" class="btn-outline px-3 py-1 text-xs" @click="wrap('ul')">{{ __('List') }}</button>
                <button type="button" class="btn-outline px-3 py-1 text-xs" @click="wrap('blockquote')">{{ __('Quote') }}</button>
                <button type="button" class="btn-outline px-3 py-1 text-xs" @click="link()">{{ __('Link') }}</button>
            </div>

            <textarea id="content" name="content" x-ref="body" rows="20" dir="auto" class="field leading-7" required>{{ old('content', $article->content) }}</textarea>
            <x-admin.error name="content" />
        </div>
    </div>
