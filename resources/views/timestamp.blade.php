<div>
    <h2 class="page-title">{{ __('Timestamp Styles') }}</h2>
    <div class="py-12 space-y-3">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-x-3 gap-y-3 md:gap-y-0">
            <x-input-prepend-icon icon="fas fa-calendar-alt">
                <input
                    wire:ignore
                    wire:model.live="date"
                    type="date"
                    class="input pl-12 pr-5 py-3 leading-6 w-full"
                />
            </x-input-prepend-icon>

            <x-input-prepend-icon icon="far fa-clock">
                <input
                    wire:ignore
                    wire:model.live="time"
                    type="time"
                    class="input pl-12 pr-5 py-3 leading-6 w-full"
                />
            </x-input-prepend-icon>

            <x-input-prepend-icon icon="fas fa-globe-europe">
                <select
                    wire:ignore
                    wire:model.live="timezone"
                    id="selectTimezone"
                    class="input pl-12 pr-5 py-3 leading-6 w-full">
                    @php
                        $tzList = DateTimeZone::listIdentifiers();
                        foreach ($tzList as $tz)
                            echo '<option value="' . $tz . '">' . $tz . '</option>';
                    @endphp
                </select>
            </x-input-prepend-icon>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-3 gap-y-3 md:gap-y-0">
            <x-input-prepend-icon icon="far fa-snowflake">
                <input
                    wire:ignore
                    wire:model.live="snowflake"
                    type="number"
                    placeholder="{{ __('Snowflake') }}"
                    class="input pl-12 pr-5 py-3 leading-6 w-full"
                />
            </x-input-prepend-icon>

            <x-input-prepend-icon icon="fas fa-code">
                <input
                    wire:ignore
                    wire:model.live="timestamp"
                    type="number"
                    placeholder="{{ __('Timestamp') }}"
                    class="input pl-12 pr-5 py-3 leading-6 w-full"
                />
            </x-input-prepend-icon>
        </div>
        <div class="card">
            <div class="p-5 lg:p-6 grow w-full">
                <div class="flex flex-col text-center md:text-left text-sm">
                    <div class="hidden md:grid grid-cols-1 md:grid-cols-3 p-3 border-b-2 border-discord-gray-4 font-semibold tracking-wider uppercase">
                        <div>{{ __('Syntax') }}</div>
                        <div>{{ __('Preview') }}</div>
                        <div>{{ __('Description') }}</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 p-3 border-b border-discord-gray-4">
                        <div class="order-last md:order-first"><x-input-copy value="<t:{{ $timestamp }}:t>" hash="{{ Str::random() }}" /></div>
                        <div class="my-2 md:my-auto" id="momentShortTime" wire:ignore></div>
                        <div class="my-auto order-first md:order-last">{{ __('Short Time') }}</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 p-3 border-b border-discord-gray-4">
                        <div class="order-last md:order-first"><x-input-copy value="<t:{{ $timestamp }}:T>" hash="{{ Str::random() }}" /></div>
                        <div class="my-2 md:my-auto" id="momentLongTime" wire:ignore></div>
                        <div class="my-auto order-first md:order-last">{{ __('Long Time') }}</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 p-3 border-b border-discord-gray-4">
                        <div class="order-last md:order-first"><x-input-copy value="<t:{{ $timestamp }}:d>" hash="{{ Str::random() }}" /></div>
                        <div class="my-2 md:my-auto" id="momentShortDate" wire:ignore></div>
                        <div class="my-auto order-first md:order-last">{{ __('Short Date') }}</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 p-3 border-b border-discord-gray-4">
                        <div class="order-last md:order-first"><x-input-copy value="<t:{{ $timestamp }}:D>" hash="{{ Str::random() }}" /></div>
                        <div class="my-2 md:my-auto" id="momentLongDate" wire:ignore></div>
                        <div class="my-auto order-first md:order-last">{{ __('Long Date') }}</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 p-3 border-b border-discord-gray-4">
                        <div class="order-last md:order-first"><x-input-copy value="<t:{{ $timestamp }}:f>" hash="{{ Str::random() }}" /></div>
                        <div class="my-2 md:my-auto" id="momentShortDateTime" wire:ignore></div>
                        <div class="my-auto order-first md:order-last">{{ __('Short Date/Time') }}</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 p-3 border-b border-discord-gray-4">
                        <div class="order-last md:order-first"><x-input-copy value="<t:{{ $timestamp }}:F>" hash="{{ Str::random() }}" /></div>
                        <div class="my-2 md:my-auto" id="momentLongDateTime" wire:ignore></div>
                        <div class="my-auto order-first md:order-last">{{ __('Long Date/Time') }}</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 p-3 border-b border-discord-gray-4">
                        <div class="order-last md:order-first"><x-input-copy value="<t:{{ $timestamp }}:R>" hash="{{ Str::random() }}" /></div>
                        <div class="my-2 md:my-auto" id="momentRelativeTime" wire:ignore></div>
                        <div class="my-auto order-first md:order-last">{{ __('Relative Time') }}</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 p-3">
                        <div class="order-last md:order-first"><x-input-copy value="{{ $timestamp }}" hash="{{ Str::random() }}" /></div>
                        <div class="my-auto">{{ $timestamp }}</div>
                        <div class="my-auto order-first md:order-last">{{ __('Timestamp') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@script
<script>
    const previews = { momentShortTime: 't', momentLongTime: 'T', momentShortDate: 'd', momentLongDate: 'D', momentShortDateTime: 'f', momentLongDateTime: 'F', momentRelativeTime: 'R' };
    let currentTimestamp = {{ (int) $timestamp }};

    const render = () => {
        const date = new Date(currentTimestamp * 1000);
        for (const [id, style] of Object.entries(previews)) {
            const element = document.getElementById(id);
            if (element) element.textContent = formatDiscordTimestamp(date, style);
        }
    };

    $wire.changeTimezone(Intl.DateTimeFormat().resolvedOptions().timeZone);
    $wire.on('updateTimestamp', ({ timestamp }) => { currentTimestamp = timestamp; render(); });

    render();
    const timer = setInterval(render, 1000);
    document.addEventListener('livewire:navigating', () => clearInterval(timer), { once: true });
</script>
@endscript
