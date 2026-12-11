@props(['comment', 'article', 'reply' => false])
@php
    $canDelete = auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->canAccessDashboard());
@endphp

<div id="comment-{{ $comment->id }}" x-data="{ replying: false }"
     class="cm-card scroll-mt-24 {{ $reply ? 'is-reply' : '' }}"
     style="--h: {{ ($comment->user_id * 67 + $comment->id * 29) % 360 }}">
    <div class="flex items-center gap-3">
        <div class="cm-avatar">
            @if ($comment->user->avatar_url)
                <img src="{{ $comment->user->avatar_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
            @else
                {{ $comment->user->initial }}
            @endif
        </div>
        <div>
            <p class="cm-name" dir="auto">{{ $comment->user->name }}</p>
            <p class="text-xs text-muted">{{ $comment->created_at->diffForHumans() }}</p>
        </div>
    </div>

    <p class="cm-text" dir="auto">{{ $comment->body }}</p>

    <div class="cm-actions">
        @auth
            @unless ($reply)
                <button type="button" @click="replying = !replying">{{ __('Reply') }}</button>
            @endunless
        @endauth

        @if ($canDelete)
            <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                  onsubmit='return confirm(@json(__("Delete this comment?")))'>
                @csrf
                @method('DELETE')
                <button type="submit">{{ __('Delete') }}</button>
            </form>
        @endif
    </div>

    @auth
        @unless ($reply)
            <form x-show="replying" style="display: none;" method="POST"
                  action="{{ route('articles.comments.store', $article->slug) }}" class="mt-3">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <textarea name="body" rows="2" class="field" required minlength="2" maxlength="2000"></textarea>
                <button type="submit" class="btn-primary mt-2 px-4 py-1.5 text-xs">{{ __('Reply') }}</button>
            </form>
        @endunless
    @endauth

    {{ $slot }}
</div>
