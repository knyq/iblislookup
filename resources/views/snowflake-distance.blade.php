<div>
    <h2 class="page-title">{{ __('Snowflake Distance') }}</h2>
    <div class="py-12 xl:max-w-3xl mx-auto px-4 lg:px-10 space-y-3">
        <x-input-prepend-icon icon="far fa-snowflake">
            <input
                wire:model.live="snowflake1Display"
                placeholder="{{ __('Snowflake 1') }}"
                type="number"
                class="input pl-12 pr-5 py-3 leading-6 w-full"
                autofocus
            />
        </x-input-prepend-icon>

        <x-input-prepend-icon icon="far fa-snowflake">
            <input
                wire:model.live="snowflake2"
                placeholder="{{ __('Snowflake 2') }}"
                type="number"
                class="input pl-12 pr-5 py-3 leading-6 w-full"
            />
        </x-input-prepend-icon>

        @if($errorMessage)
            <x-error-message>
                {{ $errorMessage }}
            </x-error-message>
        @elseif($snowflake1 && $snowflake2 && $snowflake1 != '-')
            <div class="card">
                <div class="p-5 lg:p-6 grow w-full text-center text-2xl font-bold">
                    {{-- __('The Snowflakes occured at the same time.') --}}
                    {{ __('Distance between the two Snowflakes:') }}
                    @php
                        $interval = \Carbon\Carbon::createFromTimestampMs(min($snowflake1Timestamp, $snowflake2Timestamp))
                            ->diff(\Carbon\Carbon::createFromTimestampMs(max($snowflake1Timestamp, $snowflake2Timestamp)));
                        $parts = [
                            'year|years' => $interval->y,
                            'month|months' => $interval->m,
                            'day|days' => $interval->d,
                            'hour|hours' => $interval->h,
                            'minute|minutes' => $interval->i,
                            'second|seconds' => $interval->s,
                            'millisecond|milliseconds' => (int) round($interval->f * 1000),
                        ];
                    @endphp
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7">
                        @foreach($parts as $label => $value)
                            <div class="rounded-xl bg-discord-gray-3 px-3 py-4">
                                <div class="font-display text-3xl text-blurple-300">{{ $value }}</div>
                                <div class="text-xs font-medium uppercase tracking-wider text-gray-400">{{ trans_choice($label, $value) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <x-date-information snowflake="{{ $snowflake1 }}" title="Snowflake 1" />
            <x-date-information snowflake="{{ $snowflake2 }}" title="Snowflake 2" />
        @endif

    </div>

</div>
