@php
    $sections = [
        __('Lookups') => [
            ['route' => 'userlookup', 'icon' => 'fas fa-user', 'title' => __('User Lookup'), 'description' => __('Get detailed information about Discord users with creation date, profile picture, banner and badges.')],
            ['route' => 'guildlookup', 'icon' => 'fas fa-users', 'title' => __('Guild Lookup'), 'description' => __('Get detailed information about Discord guilds with creation date, Invite/Vanity URL, features and emojis.')],
            ['route' => 'applicationlookup', 'icon' => 'fas fa-puzzle-piece', 'title' => __('Application Lookup'), 'description' => __('Get detailed information about Discord applications with description, links, tags and flags.')],
            ['route' => 'inviteresolver', 'icon' => 'fas fa-link', 'title' => __('Invite Resolver'), 'description' => __('Get detailed information about every invite and vanity url including event information.')],
        ],
        __('Timestamps') => [
            ['route' => 'snowflake', 'icon' => 'far fa-snowflake', 'title' => __('Snowflake Decoder'), 'description' => __('Get the creation date of a Snowflake, and detailed information about Discord users and guilds.')],
            ['route' => 'timestamp', 'icon' => 'far fa-clock', 'title' => __('Timestamp Styles'), 'description' => __('Generate Discord timestamp styles based on a date, time, snowflake or timestamp.')],
            ['route' => 'snowflake-distance-calculator', 'icon' => 'fas fa-arrows-alt-h', 'title' => __('Snowflake Distance Calculator'), 'description' => __('Calculate the distance between two Discord Snowflakes.')],
        ],
        __('Your account') => [
            ['route' => 'guildlist', 'icon' => 'fab fa-discord', 'title' => __('Guild List'), 'description' => __('Show all the guilds you are on, with counters, permissions, features, experiments and more information about the guilds.')],
            ['route' => 'experiments.index', 'icon' => 'fas fa-flask', 'title' => __('Discord Experiments'), 'description' => __('All Discord Client & Guild Experiments with Rollout Status and detailed information about Treatments, Groups and Overrides.')],
        ],
        __('Advanced') => [
            ['route' => 'permissions-calculator', 'icon' => 'fas fa-sort-numeric-down', 'title' => __('Permissions Calculator'), 'description' => __('Calculate Discord permissions integer based on the required bot permissions.')],
            ['route' => 'guild-shard-calculator', 'icon' => 'fas fa-server', 'title' => __('Guild Shard Calculator'), 'description' => __('Calculate the Shard ID of a guild using the Guild ID and the total number of shards.')],
            ['route' => 'webhook-invalidator', 'icon' => 'fas fa-ban', 'title' => __('Discord Webhook Invalidator'), 'description' => __('Immediately delete a Discord webhook to eliminate evil webhooks.')],
            ['route' => 'domains', 'icon' => 'fas fa-virus', 'title' => __('Bad Domain Check'), 'description' => __('Check if a domain is listed as a bad domain on Discord.')],
            ['route' => 'murmurhash', 'icon' => 'fas fa-hashtag', 'title' => __('MurmurHash3 Calculator'), 'description' => __('Calculate the MurmurHash3 of a string with an optional Mod 10000.')],
        ],
    ];

    $searchTargets = [
        'user' => ['label' => __('User'), 'icon' => 'fas fa-user', 'url' => route('userlookup') . '/'],
        'guild' => ['label' => __('Guild'), 'icon' => 'fas fa-users', 'url' => route('guildlookup') . '/'],
        'application' => ['label' => __('Application'), 'icon' => 'fas fa-puzzle-piece', 'url' => route('applicationlookup') . '/'],
        'snowflake' => ['label' => __('Snowflake'), 'icon' => 'far fa-snowflake', 'url' => route('snowflake') . '/'],
        'invite' => ['label' => __('Invite'), 'icon' => 'fas fa-link', 'url' => route('inviteresolver') . '/'],
    ];
@endphp
<div class="space-y-16">
    {{-- Hero + universal search --}}
    <section
        class="mx-auto max-w-3xl pt-6 text-center md:pt-12"
        x-data="quickSearch(@js($searchTargets))"
        x-on:keydown.window="focusShortcut($event)"
    >
        <span class="chip mb-6 border border-discord-blurple/30 bg-discord-blurple/10 text-blurple-300">
            <i class="fas fa-bolt"></i> {{ __('Discord toolbox') }}
        </span>
        <h1 class="font-display text-5xl font-bold tracking-tight text-white md:text-7xl">
            <x-brand-name class="block" />
        </h1>
        <p class="mx-auto mt-5 max-w-xl text-lg text-gray-400">
            {{ config('app.tagline') ?: __('Decode snowflakes, inspect users, servers, apps and invites — instantly.') }}
        </p>

        <form x-on:submit.prevent="go(targets[0])" class="relative mx-auto mt-10 max-w-2xl">
            <div class="absolute inset-y-0 left-0 flex w-14 items-center justify-center text-gray-500">
                <i class="fas fa-search"></i>
            </div>
            <input
                x-model="query"
                x-ref="input"
                type="text"
                class="input w-full py-4 pl-14 pr-32 text-base shadow-2xl shadow-discord-blurple/10"
                placeholder="{{ __('Paste an ID, an invite link…') }}"
                autocomplete="off"
                spellcheck="false"
                autofocus
                data-1p-ignore
            />
            <div class="absolute inset-y-0 right-2 flex items-center">
                <kbd class="mr-2 hidden rounded-md border border-white/10 px-1.5 py-0.5 font-sans text-xs text-gray-500 sm:inline" x-show="!query">/</kbd>
                <button type="submit" class="btn btn-primary h-10 px-4 text-sm" x-bind:disabled="!targets.length">
                    {{ __('Search') }}
                </button>
            </div>
        </form>

        <div class="mt-4 flex min-h-8 flex-wrap justify-center gap-2" x-show="query" x-cloak>
            <template x-for="(target, index) in targets" :key="target">
                <button type="button" x-on:click="go(target)" class="btn h-8 px-3 text-xs" x-bind:class="index === 0 ? 'btn-primary' : 'btn-ghost'">
                    <i x-bind:class="options[target].icon"></i>
                    <span x-text="options[target].label"></span>
                </button>
            </template>
            <p x-show="!targets.length" class="text-sm text-gray-500">{{ __('Enter a Discord ID (17-20 digits) or an invite link.') }}</p>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-center gap-2" x-show="!query && history.length" x-cloak>
            <span class="text-xs text-gray-500">{{ __('Recent') }} :</span>
            <template x-for="item in history" :key="item.target + item.value">
                <a x-bind:href="options[item.target].url + item.value" class="chip font-mono hover:bg-discord-gray-5">
                    <i class="text-[10px] opacity-60" x-bind:class="options[item.target].icon"></i>
                    <span x-text="item.value"></span>
                </a>
            </template>
            <button type="button" x-on:click="clearHistory()" class="text-xs text-gray-500 hover:text-gray-300" title="{{ __('Clear') }}">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </section>

    {{-- Tools --}}
    @foreach($sections as $sectionTitle => $tools)
        <section>
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">{{ $sectionTitle }}</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($tools as $tool)
                    <x-link-card :url="route($tool['route'])" :icon="$tool['icon']" :title="$tool['title']" :description="$tool['description']" />
                @endforeach
            </div>
        </section>
    @endforeach
</div>

@script
<script>
    Alpine.data('quickSearch', (options) => ({
        options,
        query: '',
        history: [],

        init() {
            try { this.history = JSON.parse(localStorage.getItem('quickSearchHistory')) || []; } catch { this.history = []; }
        },

        focusShortcut(event) {
            if (event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
                event.preventDefault();
                this.$refs.input.focus();
            }
        },

        get value() {
            const query = this.query.trim();
            const invite = query.match(/(?:discord(?:app)?\.(?:gg|com\/invite)\/)([\w-]+)/i);
            return invite ? invite[1] : query;
        },

        get targets() {
            const value = this.value;
            if (/^\d{17,20}$/.test(value)) return ['user', 'guild', 'application', 'snowflake'];
            if (/^[\w-]{2,32}$/.test(value) && /[a-z]/i.test(value)) return ['invite'];
            return [];
        },

        go(target) {
            if (!target) return;
            const entry = { target, value: this.value };
            this.history = [entry, ...this.history.filter((item) => item.value !== entry.value || item.target !== target)].slice(0, 6);
            try { localStorage.setItem('quickSearchHistory', JSON.stringify(this.history)); } catch {}
            Livewire.navigate(this.options[target].url + encodeURIComponent(entry.value));
        },

        clearHistory() {
            this.history = [];
            try { localStorage.removeItem('quickSearchHistory'); } catch {}
        },
    }));
</script>
@endscript
