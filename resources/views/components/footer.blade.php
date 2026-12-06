<footer class="mt-16 border-t border-white/5 bg-discord-gray-2/60">
    <div class="container mx-auto px-4 py-12 lg:px-10 xl:max-w-7xl">
        <div class="flex flex-col gap-8 md:flex-row md:items-start md:justify-between">
            <div class="max-w-md space-y-3">
                <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center gap-2.5">
                    <img src="{{ asset('images/branding/icon.svg') }}" class="h-7 w-7" alt="" width="28" height="28" />
                    <x-brand-name />
                </a>
                <p class="text-sm text-gray-400">
                    {{ config('app.tagline') ?: __('Get more out of Discord with :app', ['app' => config('app.name')]) }}
                </p>
                <p class="text-xs leading-relaxed text-gray-500">
                    {{ __(':app is not affiliated, associated, authorized, endorsed by, or in anyway officially connected with Discord Inc., or any of its subsidiaries or its affiliates.', ['app' => config('app.name')]) }}
                </p>
            </div>

            <div class="flex flex-col gap-4 md:items-end">
                <nav class="flex gap-2">
                    @foreach(['discord_url' => 'fab fa-discord', 'github_url' => 'fab fa-github', 'twitter_url' => 'fab fa-x-twitter'] as $key => $icon)
                        @if(config('app.' . $key))
                            <a href="{{ config('app.' . $key) }}" target="_blank" rel="noopener" class="btn btn-ghost h-10 w-10 text-lg" aria-label="{{ ucfirst(strtok($key, '_')) }}">
                                <i class="{{ $icon }}"></i>
                            </a>
                        @endif
                    @endforeach
                </nav>
                <nav class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-gray-400">
                    <a class="hover:text-white" href="{{ route('help') }}" wire:navigate>{{ __('Help') }}</a>
                    <a class="hover:text-white" href="{{ route('legal.legalnotice') }}" wire:navigate>{{ __('Legal Notice') }}</a>
                    <a class="hover:text-white" href="{{ route('legal.terms-of-service') }}" wire:navigate>{{ __('Terms of Service') }}</a>
                    <a class="hover:text-white" href="{{ route('legal.privacypolicy') }}" wire:navigate>{{ __('Privacy Policy') }}</a>
                </nav>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-white/5 pt-6 text-xs text-gray-500 sm:flex-row sm:justify-between">
            <span>
                &copy; {{ date('Y') }} {{ config('app.name') }} &middot;
                {!! __('Based on :upstream (AGPL-3.0)', ['upstream' => '<a class="hover:text-gray-300" href="https://github.com/discordlookup/discordlookup" target="_blank" rel="noopener">DiscordLookup</a>']) !!}
            </span>
            @if($commit = getCurrentGitCommitShort())
                <span>
                    {{ __('Commit') }}
                    @if(config('app.github_url'))
                        <a class="font-mono hover:text-gray-300" href="{{ config('app.github_url') }}/commit/{{ getCurrentGitCommit() }}" target="_blank" rel="noopener">{{ $commit }}</a>
                    @else
                        <span class="font-mono">{{ $commit }}</span>
                    @endif
                </span>
            @endif
        </div>
    </div>
</footer>
