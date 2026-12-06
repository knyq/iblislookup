<div>
    <h2 class="page-title">{{ __('Bad Domain Check') }}</h2>
    <div class="py-12 xl:max-w-3xl mx-auto px-4 lg:px-10 space-y-3">
        <x-input-prepend-icon icon="fas fa-virus">
            <input
                wire:model="domain"
                wire:keydown.enter="checkDomain"
                type="text"
                placeholder="{{ __('Domain') }}"
                class="input pl-12 pr-5 py-3 leading-6 w-full"
                data-1p-ignore
                autofocus
            />
        </x-input-prepend-icon>

        <button
            wire:click="checkDomain"
            wire:loading.attr="disabled"
            type="button"
            class="inline-flex justify-center items-center gap-2 border font-semibold px-4 py-2 leading-6 w-full btn-primary"
        >
            <span wire:loading.remove>{{ __('Check Domain') }}</span>
            <span wire:loading><i class="fas fa-spinner fa-spin"></i> {{ __('Checking...') }}</span>
        </button>


        @if($domain && $isBadDomain)
            <x-error-message>
                <p>{{ __('This domain is on the bad domains list from Discord.') }}</p>
            </x-error-message>
        @elseif($domain && $isOfficialDomain)
            <x-success-message>
                <p>{{ __('This domain is an official Discord domain.') }}</p>
            </x-success-message>
        @elseif($domain && !$isBadDomain)
            <x-success-message>
                <p>{{ __('This domain is not on the bad domains list from Discord. However, this does not mean that this domain is automatically trustworthy. Be careful on which links you click!') }}</p>
            </x-success-message>
        @endif


    </div>
</div>
