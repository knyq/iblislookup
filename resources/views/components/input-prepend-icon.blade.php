<div {{ $attributes->merge(['class' => 'relative']) }}>
    <div class="pointer-events-none absolute inset-y-0 left-0 flex w-12 items-center justify-center text-gray-500">
        <i class="{{ $icon }}"></i>
    </div>
    {{ $slot }}
</div>
