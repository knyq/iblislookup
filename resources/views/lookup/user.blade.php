<div>
    <h2 class="page-title">{{ __('User Lookup') }}</h2>
    <div class="py-12 xl:max-w-3xl mx-auto px-4 lg:px-10 space-y-3">
        <x-input-prepend-icon icon="far fa-snowflake">
            <input
                wire:model="snowflake"
                wire:keydown.enter="fetchUser"
                type="number"
                placeholder="{{ __('User ID') }}"
                class="input pl-12 pr-5 py-3 leading-6 w-full"
                data-1p-ignore
                autofocus
            />
        </x-input-prepend-icon>

        <button
            wire:click="fetchUser"
            wire:loading.attr="disabled"
            type="button"
            class="inline-flex justify-center items-center gap-2 border font-semibold px-4 py-2 leading-6 w-full btn-primary"
        >
            <span wire:loading.remove>{{ __('Fetch Discord Information') }}</span>
            <span wire:loading><i class="fas fa-spinner fa-spin"></i> {{ __('Fetching...') }}</span>
        </button>

        @if($errorMessage)
            <x-error-message>
                {{ $errorMessage }}
            </x-error-message>
        @endif

        @if($rateLimitHit)
            <x-error-message>
                {{ __('You send too many requests!') }}
                @auth
                    {{ __('Please try again in :SECONDS seconds.', ['seconds' => $rateLimitAvailableIn ]) }}
                @endauth
                @guest
                    {{ __('Please try again in :SECONDS seconds or log in with your Discord account to increase the limit.', ['seconds' => $rateLimitAvailableIn ]) }}
                @endguest
            </x-error-message>
        @endif

        @if($userData == null && $fetched)
            <x-error-message>
                <p>{{ __('No Discord user could be found for the entered Snowflake.') }}</p>
                <p>{!! __('If you want to search for a :guild or :application instead, check out our other tools.', ['guild' => '<a href="' . route('guildlookup', ['snowflake' => $snowflake]) . '" class="link">guild</a>', 'application' => '<a href="' . route('applicationlookup', ['snowflake' => $snowflake]) . '" class="link">application</a>']) !!}</p>
            </x-error-message>
        @endif

        @if($userData)
            <x-user-card :user="$userData" />

            @if($userData['isBot'])
                <a role="button" href="{{ route('applicationlookup', ['snowflake' => $userData['id']]) }}" class="inline-flex justify-center items-center gap-2 border font-semibold px-4 py-2 leading-6 w-full btn-primary">
                    {{ __('More information about this application') }}
                </a>
            @endif
        @endif
    </div>
</div>
