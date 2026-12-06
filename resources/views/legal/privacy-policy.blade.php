<div>
    <h2 class="page-title">{{ __('Privacy Policy') }}</h2>
    <div class="py-12">
        @if(\Illuminate\Support\Facades\View::exists('legal.content.privacy-policy'))
            <div class="card">
                <div class="p-5 lg:p-6 grow w-full space-y-8 select-none">
                    @include('legal.content.privacy-policy')
                </div>
            </div>
        @else
            <x-error-message>
                Failed to load Privacy Policy content.
            </x-error-message>
        @endif
    </div>
</div>
