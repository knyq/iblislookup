<div class="flex justify-center md:justify-start">
    <div class="flex items-center">
        <input
            id="input{{ $hash }}"
            class="input rounded-r-none z-1 px-3 py-2 leading-5 text-sm -mr-px"
            type="text"
            value="{{ $value }}"
            readonly
        />
        <button
            onclick="copyToClipboard('input{{ $hash }}', 'success{{ $hash }}')"
            type="button"
            class="inline-flex justify-center items-center space-x-2 border font-semibold px-3 py-2.5 leading-6 text-sm rounded-r btn-primary"
        >
            <i class="far fa-clipboard"></i>
        </button>
    </div>

    <p id="success{{ $hash }}" class="text-xs text-green-500 mt-1 hidden">{{ __('Successfully copied to the clipboard.') }}</p>
</div>
