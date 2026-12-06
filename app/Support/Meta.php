<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Minimal SEO / OpenGraph meta tag store, rendered once in the layout.
 * Usage: Meta::set('title', 'Foo')->set('description', 'Bar');
 */
class Meta
{
    protected array $tags = [];

    public static function set(string $key, ?string $value): static
    {
        $meta = app(static::class);
        $meta->tags[$key] = $value;

        return $meta;
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return app(static::class)->tags[$key] ?? $default;
    }

    public function when(mixed $condition, callable $callback): static
    {
        if ($condition) {
            $callback($this);
        }

        return $this;
    }

    public function toHtml(): string
    {
        $appName = config('app.name');
        $tags = array_merge([
            'robots' => 'index, follow',
            'theme-color' => config('app.theme_color'),
            'og:site_name' => $appName,
            'og:type' => 'website',
            'og:title' => $appName,
            'og:image' => asset('images/branding/icon.png'),
            'og:url' => request()->url(),
            'og:locale' => str_replace('-', '_', app()->getLocale()),
            'twitter:card' => 'summary',
        ], array_filter($this->tags, fn ($value) => $value !== null));

        $title = isset($this->tags['title']) ? Str::limit($this->tags['title'], 60, '').' | '.$appName : $appName;
        $html = '<title>'.e($title).'</title>'.PHP_EOL;
        $html .= '<link rel="canonical" href="'.e(request()->url()).'">'.PHP_EOL;

        foreach ($tags as $key => $value) {
            if ($key === 'title') {
                continue;
            }
            $attribute = str_starts_with($key, 'og:') ? 'property' : 'name';
            $html .= '<meta '.$attribute.'="'.e($key).'" content="'.e($value).'">'.PHP_EOL;
        }

        return $html;
    }
}
