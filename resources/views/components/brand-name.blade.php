@php
    // "IblisLookup" -> "Iblis" + highlighted "Lookup"; any other APP_NAME is shown as-is.
    $name = config('app.name');
    [$first, $second] = str_ends_with($name, 'Lookup') && $name !== 'Lookup'
        ? [substr($name, 0, -6), 'Lookup']
        : [$name, ''];
@endphp
<span {{ $attributes->merge(['class' => 'font-display font-bold tracking-tight text-white']) }}>{{ $first }}<span class="text-gradient">{{ $second }}</span></span>
