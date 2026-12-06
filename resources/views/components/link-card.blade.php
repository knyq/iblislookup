@props(['url', 'icon', 'title', 'description'])
<a
    href="{{ $url }}"
    @unless(str_starts_with($url, 'http') && ! str_starts_with($url, config('app.url'))) wire:navigate @endunless
    class="group card relative h-full p-5 transition duration-200 hover:-translate-y-0.5 hover:border-discord-blurple/40 hover:bg-discord-gray-1"
>
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-discord-blurple/10 to-transparent opacity-0 transition group-hover:opacity-100"></div>
    <div class="relative flex items-start gap-4">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-discord-blurple/15 text-lg text-blurple-300 ring-1 ring-discord-blurple/20 transition group-hover:bg-discord-blurple group-hover:text-white">
            <i class="{{ $icon }}"></i>
        </span>
        <div class="min-w-0">
            <h3 class="flex items-center gap-2 font-semibold text-white">
                {{ $title }}
                <i class="fas fa-arrow-right text-xs text-gray-500 opacity-0 transition group-hover:translate-x-0.5 group-hover:opacity-100"></i>
            </h3>
            <p class="mt-1 text-sm leading-relaxed text-gray-400">{!! $description !!}</p>
        </div>
    </div>
</a>
