<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! app(\App\Support\Meta::class)->toHtml() !!}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/branding/favicon/favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/branding/favicon/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/branding/favicon/favicon.png') }}">
    <link rel="search" type="application/opensearchdescription+xml" title="{{ config('app.name') }}" href="/opensearch.xml">
    <link rel="preconnect" href="https://cdn.discordapp.com" crossorigin>

    @foreach (config('languages') as $lang => $language)
        <link rel="alternate" hreflang="{{ $lang }}" href="{{ route('language.switch', $lang) }}">
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-full flex-col">
    <div class="pointer-events-none fixed inset-x-0 top-0 -z-10 h-[40rem] app-backdrop" aria-hidden="true"></div>
    <div class="pointer-events-none fixed inset-x-0 top-0 -z-10 h-[40rem] app-grid" aria-hidden="true"></div>

    <x-navbar />

    <main class="grow">
        <div class="container mx-auto px-4 py-10 lg:px-10 lg:py-14 xl:max-w-7xl animate-fade-up">
            {{ $slot }}
        </div>
    </main>

    <x-footer />

    @stack('scripts')

    @if(config('app.plausible_url') && config('app.plausible_website_domain'))
        <script defer data-domain="{{ config('app.plausible_website_domain') }}" src="{{ config('app.plausible_url') }}/js/script.js"></script>
    @endif
</body>
</html>
