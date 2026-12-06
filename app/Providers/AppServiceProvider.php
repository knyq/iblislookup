<?php

namespace App\Providers;

use App\Support\Meta;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use SocialiteProviders\Discord\DiscordExtendSocialite;
use SocialiteProviders\Manager\SocialiteWasCalled;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Meta::class);
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Event::listen(SocialiteWasCalled::class, [DiscordExtendSocialite::class, 'handle']);

        // Shared Discord API client: short timeouts so a slow Discord never blocks
        // PHP workers, plus a retry when Discord answers 429 / 5xx.
        Http::macro('discord', fn () => Http::acceptJson()
            ->withUserAgent('DiscordBot (' . config('app.url') . ', 2.0) ' . config('app.name'))
            ->connectTimeout(3)
            ->timeout(8)
            ->retry(2, function (int $attempt, \Throwable $exception) {
                $retryAfter = $exception instanceof RequestException ? $exception->response->header('Retry-After') : null;
                return $retryAfter ? min((int) ceil((float) $retryAfter * 1000), 3000) : 300 * $attempt;
            }, fn (\Throwable $exception) => $exception instanceof ConnectionException
                || ($exception instanceof RequestException && in_array($exception->response->status(), [429, 500, 502, 503, 504])), throw: false));

        Http::macro('discordBot', fn () => Http::discord()->withToken((string) config('discord.bot_token'), 'Bot'));
    }
}
