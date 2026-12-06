<div>
    <h2 class="page-title">{{ __('Legal Notice') }}</h2>
    <div class="py-12">
        <div class="card">
            <div class="p-5 lg:p-6 grow w-full space-y-8 select-none">
                <div class="space-y-3">
                    <div>
                        <h3 class="text-xl font-bold mb-2">{{ __('Legal Notice') }}</h3>
                        <div>{{ config('app.legal_firstname') }} {{ config('app.legal_lastname') }}</div>
                        <div>{{ config('app.legal_address') }}</div>
                        @if(config('app.legal_address_additional'))
                            <div>{{ config('app.legal_address_additional') }}</div>
                        @endif
                        <div>{{ config('app.legal_zipcode') }} {{ config('app.legal_city') }}</div>
                        <div>{{ config('app.legal_country') }}</div>
                    </div>

                    <div>
                        <div>{{ __('E-Mail') }}: <a href="mailto:{{ config('app.legal_email') }}" class="link">{{ config('app.legal_email') }}</a></div>
                        <div>{{ __('Phone') }}: <a href="tel:{{ config('app.legal_phone') }}" class="link">{{ config('app.legal_phone') }}</a></div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-bold mb-2">{{ __('Validity of this legal notice') }}</h3>
                    <div>
                        {{ __('This legal notice applies to the following websites including subdomains, social media accounts and other services, as long as they are listed here:') }}
                        <ul class="list-disc list-inside mt-1">
                            <li><a href="{{ config('app.url') }}" target="_blank" class="link">{{ config('app.url') }}</a></li>
                            @foreach(['github_url', 'twitter_url', 'discord_url'] as $key)
                                @if(config('app.' . $key))
                                    <li><a href="{{ config('app.' . $key) }}" target="_blank" rel="noopener" class="link">{{ config('app.' . $key) }}</a></li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-bold mb-2">{{ __('Disclaimer') }}</h3>
                    <div>{{ __(':app is not affiliated, associated, authorized, endorsed by, or in anyway officially connected with Discord Inc., or any of its subsidiaries or its affiliates.', ['app' => config('app.name')]) }}</div>
                    <div>{{ __('Any new products or features discovered are subject to change and not guaranteed to release.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
