@php
    $routes = [
        ['name' => __('Home'), 'route' => 'home', 'subRoutes' => []],
        ['name' => __('Lookups'), 'route' => '', 'subRoutes' => [
            ['name' => __('User Lookup'), 'route' => 'userlookup', 'icon' => 'fas fa-user'],
            ['name' => __('Guild Lookup'), 'route' => 'guildlookup', 'icon' => 'fas fa-users'],
            ['name' => __('Application Lookup'), 'route' => 'applicationlookup', 'icon' => 'fas fa-puzzle-piece'],
            ['name' => __('Invite Resolver'), 'route' => 'inviteresolver', 'icon' => 'fas fa-link'],
        ]],
        ['name' => __('Timestamps'), 'route' => '', 'subRoutes' => [
            ['name' => __('Snowflake Decoder'), 'route' => 'snowflake', 'icon' => 'far fa-snowflake'],
            ['name' => __('Timestamp Styles'), 'route' => 'timestamp', 'icon' => 'far fa-clock'],
            ['name' => __('Snowflake Distance Calculator'), 'route' => 'snowflake-distance-calculator', 'icon' => 'fas fa-arrows-alt-h'],
        ]],
        ['name' => __('Guild List'), 'route' => 'guildlist', 'subRoutes' => []],
        ['name' => __('Experiments'), 'route' => 'experiments.index', 'subRoutes' => []],
        ['name' => __('Advanced'), 'route' => '', 'subRoutes' => [
            ['name' => __('Permissions Calculator'), 'route' => 'permissions-calculator', 'icon' => 'fas fa-sort-numeric-down'],
            ['name' => __('Guild Shard Calculator'), 'route' => 'guild-shard-calculator', 'icon' => 'fas fa-server'],
            ['name' => __('Discord Webhook Invalidator'), 'route' => 'webhook-invalidator', 'icon' => 'fas fa-ban'],
            ['name' => __('Bad Domain Check'), 'route' => 'domains', 'icon' => 'fas fa-virus'],
            ['name' => __('MurmurHash3 Calculator'), 'route' => 'murmurhash', 'icon' => 'fas fa-hashtag'],
        ]],
        ['name' => __('Help'), 'route' => 'help', 'subRoutes' => []],
    ];

    $isActive = fn ($route) => ($route['route'] && request()->routeIs($route['route']))
        || collect($route['subRoutes'])->contains(fn ($sub) => request()->routeIs($sub['route']));

    $languages = config('languages');
    $currentLanguage = $languages[app()->getLocale()] ?? reset($languages);
@endphp
<header x-data="{ mobileNavOpen: false }" class="sticky top-0 z-40 border-b border-white/5 bg-ink/70 backdrop-blur-xl">
    <div class="container mx-auto flex h-16 items-center justify-between gap-4 px-4 lg:px-10 xl:max-w-7xl">
        <a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5" aria-label="{{ config('app.name') }}">
            <img src="{{ asset('images/branding/icon.svg') }}" class="h-8 w-8 transition group-hover:rotate-[-6deg] group-hover:scale-105" alt="" width="32" height="32" />
            <x-brand-name class="text-lg" />
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="{{ __('Main navigation') }}">
            @foreach($routes as $route)
                @if($route['subRoutes'])
                    <div x-data="{ open: false }" x-on:mouseleave="open = false" class="relative">
                        <button
                            type="button"
                            x-on:mouseenter="open = true"
                            x-on:click="open = !open"
                            x-bind:aria-expanded="open"
                            class="inline-flex h-9 items-center gap-1 rounded-lg px-3 text-sm font-medium transition hover:bg-white/5 {{ $isActive($route) ? 'text-white' : 'text-gray-400 hover:text-white' }}"
                        >
                            {{ $route['name'] }}
                            <i class="fas fa-chevron-down text-[10px] opacity-60 transition" x-bind:class="open && 'rotate-180'"></i>
                        </button>
                        <div
                            x-cloak
                            x-show="open"
                            x-transition.origin.top.duration.150ms
                            class="absolute left-1/2 top-full w-72 -translate-x-1/2 pt-2"
                        >
                            <div class="card p-2">
                                @foreach($route['subRoutes'] as $subRoute)
                                    <a
                                        href="{{ route($subRoute['route']) }}"
                                        wire:navigate
                                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition {{ request()->routeIs($subRoute['route']) ? 'bg-discord-blurple/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}"
                                    >
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-discord-blurple/15 text-blurple-300">
                                            <i class="{{ $subRoute['icon'] }} text-xs"></i>
                                        </span>
                                        {{ $subRoute['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ route($route['route']) }}"
                        wire:navigate
                        class="inline-flex h-9 items-center rounded-lg px-3 text-sm font-medium transition hover:bg-white/5 {{ $isActive($route) ? 'text-white' : 'text-gray-400 hover:text-white' }}"
                    >
                        {{ $route['name'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            {{-- Language switcher --}}
            <div x-data="{ open: false }" class="relative">
                <button
                    type="button"
                    x-on:click="open = !open"
                    x-on:click.outside="open = false"
                    class="btn btn-ghost h-9 px-2.5 text-sm"
                    aria-label="{{ __('Language') }}"
                >
                    <img src="{{ asset('images/flags/' . $currentLanguage['flag-icon'] . '.svg') }}" class="h-3.5 w-5 rounded-[3px] object-cover" alt="" />
                    <span class="hidden uppercase sm:inline">{{ app()->getLocale() }}</span>
                </button>
                <div x-cloak x-show="open" x-transition.origin.top.right.duration.150ms class="absolute right-0 top-full z-50 mt-2 w-44">
                    <div class="card p-1.5">
                        @foreach($languages as $lang => $language)
                            <a
                                href="{{ route('language.switch', $lang) }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ $lang === app()->getLocale() ? 'bg-discord-blurple/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}"
                            >
                                <img src="{{ asset('images/flags/' . $language['flag-icon'] . '.svg') }}" class="h-3.5 w-5 rounded-[3px] object-cover" alt="" />
                                {{ $language['display'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            @guest
                <a href="{{ route('login') }}" class="btn btn-primary h-9 px-3.5 text-sm">
                    <i class="fab fa-discord"></i>
                    <span class="hidden sm:inline">{{ __('Login') }}</span>
                </a>
            @endguest

            @auth
                <div x-data="{ open: false }" class="relative">
                    <button
                        type="button"
                        class="btn btn-ghost h-9 pl-1.5 pr-3 text-sm"
                        x-on:click="open = !open"
                        x-on:click.outside="open = false"
                        x-bind:aria-expanded="open"
                        aria-haspopup="true"
                    >
                        <img src="{{ auth()->user()->avatarUrl }}" alt="" class="h-6 w-6 rounded-full" />
                        <span class="hidden max-w-32 truncate sm:inline">{{ auth()->user()->displayName }}</span>
                        <i class="fas fa-chevron-down text-[10px] opacity-60"></i>
                    </button>
                    <div x-cloak x-show="open" x-transition.origin.top.right.duration.150ms class="absolute right-0 top-full z-50 mt-2 w-64" role="menu">
                        <div class="card divide-y divide-white/5">
                            <div class="flex items-center gap-3 px-4 py-3">
                                <img src="{{ auth()->user()->avatarUrl }}" alt="" class="h-10 w-10 rounded-full" />
                                <div class="min-w-0 text-sm">
                                    <a href="{{ route('userlookup', auth()->user()->discord_id) }}" class="block truncate font-semibold text-white hover:text-blurple-300">
                                        {{ auth()->user()->displayName }}
                                    </a>
                                    <p class="truncate text-xs text-gray-400">&commat;{{ auth()->user()->username }}</p>
                                </div>
                            </div>
                            <div class="p-1.5">
                                <a role="menuitem" href="{{ route('guildlist') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-gray-300 transition hover:bg-white/5 hover:text-white">
                                    <i class="fas fa-server w-4 opacity-60"></i> {{ __('Guild List') }}
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" role="menuitem" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm text-gray-300 transition hover:bg-discord-red/10 hover:text-discord-red">
                                        <i class="fas fa-sign-out-alt w-4 opacity-60"></i> {{ __('Logout') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endauth

            <button
                x-on:click="mobileNavOpen = true"
                type="button"
                class="btn btn-ghost h-9 w-9 lg:hidden"
                aria-controls="mobileNav"
                aria-label="{{ __('Menu') }}"
            >
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>

    {{-- Mobile navigation --}}
    <div x-cloak x-show="mobileNavOpen" x-on:click="mobileNavOpen = false" x-transition.opacity class="fixed inset-0 z-40 bg-black/50 backdrop-blur-xs lg:hidden"></div>
    <nav
        x-cloak
        x-show="mobileNavOpen"
        x-on:keydown.escape.window="mobileNavOpen = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        id="mobileNav"
        class="fixed inset-y-0 right-0 z-50 h-dvh w-80 max-w-[85vw] overflow-y-auto border-l border-white/5 bg-discord-gray-1 lg:hidden"
        x-bind:role="mobileNavOpen ? 'dialog' : null"
        x-bind:aria-modal="mobileNavOpen ? 'true' : null"
    >
        <div class="flex h-16 items-center justify-between border-b border-white/5 px-5">
            <x-brand-name />
            <button x-on:click="mobileNavOpen = false" type="button" class="btn btn-ghost h-9 w-9" aria-label="{{ __('Close') }}">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="flex flex-col gap-6 p-5">
            @foreach($routes as $route)
                @if($route['subRoutes'])
                    <div class="space-y-1">
                        <h4 class="px-3 text-xs font-semibold uppercase tracking-wider text-blurple-400">{{ $route['name'] }}</h4>
                        @foreach($route['subRoutes'] as $subRoute)
                            <a href="{{ route($subRoute['route']) }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm {{ request()->routeIs($subRoute['route']) ? 'bg-discord-blurple/15 font-semibold text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                                <i class="{{ $subRoute['icon'] }} w-4 text-center text-xs opacity-60"></i>
                                {{ $subRoute['name'] }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <a href="{{ route($route['route']) }}" wire:navigate class="rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs($route['route']) ? 'bg-discord-blurple/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                        {{ $route['name'] }}
                    </a>
                @endif
            @endforeach
        </div>
    </nav>
</header>
