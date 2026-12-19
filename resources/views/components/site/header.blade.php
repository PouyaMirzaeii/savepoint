@php
    $links = [
        ['label' => __('Home'), 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => __('Articles'), 'href' => url('/articles'), 'active' => request()->is('articles*') && ($navType ?? 'article') !== 'news'],
        ['label' => __('Reviews'), 'href' => url('/reviews'), 'active' => request()->is('reviews*')],
        ['label' => __('Gaming News'), 'href' => url('/news'), 'active' => request()->is('news*') || (request()->is('articles/*') && ($navType ?? '') === 'news')],
        ['label' => __('Community'), 'href' => url('/community'), 'active' => request()->is('community*')],
        ['label' => __('Polls'), 'href' => url('/polls'), 'active' => request()->is('polls*')],
        ['label' => __('About Us'), 'href' => url('/about'), 'active' => request()->is('about*')],
    ];
@endphp

<header x-data="{ open: false, search: false }"
        @keydown.escape.window="open = false; search = false"
        class="sticky top-0 z-40 border-b border-line/70 bg-bg/80 backdrop-blur-xl">

    <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:px-6 lg:px-8">

        {{-- Logo: first in DOM, so it sits on the right in RTL and on the left in LTR --}}
        <a href="{{ route('home') }}" class="me-2 shrink-0 transition hover:opacity-90" aria-label="{{ config('savepoint.name') }}">
            <x-site.logo />
        </a>

        {{-- Desktop navigation --}}
        <nav class="nav-box hidden items-center lg:ms-auto lg:flex max-xl:[&_.nav-item]:px-2.5 max-xl:[&_.nav-item]:text-[13px]" aria-label="{{ __('Main navigation') }}">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" class="nav-item" @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="ms-auto flex items-center gap-1 sm:gap-2">
            {{-- Search --}}
            <button type="button"
                    @click="search = !search; $nextTick(() => $refs.q && $refs.q.focus())"
                    class="icon-btn"
                    :class="search && 'bg-surface-2 text-ink'"
                    aria-label="{{ __('Search') }}"
                    :aria-expanded="search">
                <i data-lucide="search" class="h-[18px] w-[18px]"></i>
            </button>

            <x-site.locale-switch />
            <x-site.theme-toggle />

            @guest
                <div class="hidden items-center gap-2 ps-2 sm:flex">
                    <a href="{{ route('login') }}" class="btn-ghost">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="btn-primary">{{ __('Register') }}</a>
                </div>
            @endguest

            @auth
                <div class="relative" x-data="{ menu: false }" @click.outside="menu = false" @keydown.escape.window="menu = false">
                    <button type="button" @click="menu = !menu"
                            class="flex items-center gap-2 rounded-full border border-line bg-surface py-1 ps-1 pe-2.5 transition hover:border-accent/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent sm:pe-3"
                            :aria-expanded="menu" aria-haspopup="true">
                        <span class="grid h-7 w-7 place-items-center overflow-hidden rounded-full bg-accent/15 text-xs font-bold text-accent">
                            @if (auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                            @else
                                {{ auth()->user()->initial }}
                            @endif
                        </span>
                        <span class="hidden max-w-[7rem] truncate text-sm font-medium xl:block" dir="ltr">{{ auth()->user()->username }}</span>
                        <i data-lucide="chevron-down" class="h-4 w-4 text-muted"></i>
                    </button>

                    <div x-show="menu" x-cloak
                         x-transition:enter="transition duration-150 ease-out"
                         x-transition:enter-start="-translate-y-1 scale-95 opacity-0"
                         x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                         x-transition:leave="transition duration-100 ease-in"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="absolute end-0 mt-2 w-56 origin-top-right overflow-hidden rounded-xl border border-line bg-surface shadow-card rtl:origin-top-left">
                        <div class="border-b border-line px-4 py-3">
                            <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-muted" dir="ltr">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="p-1.5 text-sm">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-ink transition hover:bg-surface-2">
                                <i data-lucide="layout-dashboard" class="h-4 w-4 text-muted"></i>{{ __('Dashboard') }}
                            </a>
                            @if (auth()->user()->canAccessDashboard())
                            <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-ink transition hover:bg-surface-2">{{ __('Manage articles') }}</a>
                            <a href="{{ route('admin.polls.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-ink transition hover:bg-surface-2">{{ __('Manage polls') }}</a>
                            @php $pendingMessages = \App\Models\ContactMessage::whereNull('replied_at')->whereNull('archived_at')->count(); @endphp
                            <a href="{{ route('admin.messages.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-ink transition hover:bg-surface-2">
                                {{ __('Message inbox') }}
                                @if ($pendingMessages > 0)<span class="ms-auto rounded-full bg-accent px-2 text-[10px] font-semibold text-white">{{ $pendingMessages }}</span>@endif
                            </a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-ink transition hover:bg-surface-2">
                                <i data-lucide="settings" class="h-4 w-4 text-muted"></i>{{ __('Profile') }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-start text-hot transition hover:bg-hot/10">
                                    <i data-lucide="log-out" class="h-4 w-4"></i>{{ __('Log Out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth

            {{-- Hamburger (below lg) --}}
            <button type="button" @click="open = !open" class="icon-btn lg:hidden"
                    aria-label="{{ __('Menu') }}" :aria-expanded="open">
                <i data-lucide="menu" class="h-5 w-5" x-show="!open"></i>
                <i data-lucide="x" class="h-5 w-5" x-show="open" x-cloak></i>
            </button>
        </div>
    </div>

    {{-- Search bar --}}
    <div x-show="search" x-cloak
         x-transition:enter="transition duration-200 ease-out"
         x-transition:enter-start="-translate-y-2 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         class="border-t border-line/70 bg-bg/95">
        <form method="GET" action="{{ route('search') }}" role="search" class="mx-auto flex max-w-3xl items-center gap-2 px-4 py-3 sm:px-6">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted"></i>
                <input x-ref="q" type="search" name="q" value="{{ request('q') }}" maxlength="100"
                       placeholder="{{ __('Search articles, games, tags, authors…') }}"
                       class="w-full rounded-lg border-line bg-surface py-2.5 ps-10 pe-3 text-sm text-ink placeholder:text-muted/70 focus:border-accent focus:ring-accent">
            </div>
            <button type="submit" class="btn-primary">{{ __('Search') }}</button>
        </form>
    </div>

    {{-- Mobile / tablet menu --}}
    <div x-show="open" x-cloak
         x-transition:enter="transition duration-200 ease-out"
         x-transition:enter-start="-translate-y-2 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         class="border-t border-line/70 bg-bg/95 lg:hidden">
        <nav class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6" aria-label="{{ __('Main navigation') }}">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}"
                   @if ($link['active']) aria-current="page" @endif
                   class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium transition
                          {{ $link['active'] ? 'bg-accent/10 text-accent' : 'text-muted hover:bg-surface-2 hover:text-ink' }}">
                    {{ $link['label'] }}
                    @if ($link['active'])<span class="h-1.5 w-1.5 rounded-full bg-accent"></span>@endif
                </a>
            @endforeach

            @guest
                <div class="grid grid-cols-2 gap-2 pt-3 sm:hidden">
                    <a href="{{ route('login') }}" class="btn-outline">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="btn-primary">{{ __('Register') }}</a>
                </div>
            @endguest
        </nav>
    </div>
</header>
