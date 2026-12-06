<div>
    <h2 class="page-title">{{ __('Terms of Service') }}</h2>
    <div class="py-12">
        @if(\Illuminate\Support\Facades\View::exists('legal.content.terms-of-service'))
            <div class="card">
                <div class="p-5 lg:p-6 grow w-full space-y-8 select-none">
                    @include('legal.content.terms-of-service')
                </div>
            </div>
        @else
            <x-error-message>
                Failed to load Terms of Service content.
            </x-error-message>
        @endif
    </div>
</div>
