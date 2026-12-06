<div {{ $attributes->merge(['class' => 'card mx-auto max-w-xl']) }}>
    <div class="flex flex-col items-center gap-4 p-8 text-center">
        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-discord-blurple/15 text-2xl text-blurple-300">
            <i class="fab fa-discord"></i>
        </span>
        <h3 class="text-2xl font-bold text-white">{{ __('Login Required') }}</h3>
        <p class="text-gray-400">{{ __('To get an overview and stats about your guilds you need to log in with Discord.') }}</p>
        <p class="text-sm text-gray-500">{{ __('Only the "identify" and "guilds" scopes are requested. Nothing is ever posted on your behalf.') }}</p>
        <a href="{{ route('login') }}" class="btn btn-primary px-5 py-2.5">
            <i class="fab fa-discord"></i> {{ __('Login with Discord') }}
        </a>
    </div>
</div>
