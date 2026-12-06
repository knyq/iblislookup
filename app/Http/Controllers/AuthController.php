<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function login(Request $request, bool $roleConnections = false)
    {
        $request->session()->put('loginRedirect', $this->safeRedirectUrl(url()->previous()));

        $scopes = ['identify', 'guilds'];

        if ($request->session()->get('joinDiscordAfterLogin')) {
            $scopes[] = 'guilds.join';
        }

        if ($roleConnections) {
            $scopes[] = 'role_connections.write';
        }

        return Socialite::driver('discord')
            ->setScopes($scopes)
            ->redirect();
    }

    public function loginWithRoleConnections(Request $request)
    {
        return $this->login($request, true);
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            Cache::forget('users:' . Auth::user()->discord_id . ':guilds');
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect($this->safeRedirectUrl(url()->previous()));
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $discordUser = Socialite::driver('discord')->user();
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->route('home');
        }

        if ($request->session()->pull('joinDiscordAfterLogin') && config('discord.bot_token')) {
            Http::withToken(config('discord.bot_token'), 'Bot')
                ->timeout(5)
                ->put(
                    config('discord.api_url') . '/guilds/' . config('discord.guild_id') . '/members/' . $discordUser->user['id'],
                    ['access_token' => $discordUser->token]
                );
        }

        $user = User::updateOrCreate(
            ['discord_id' => $discordUser->user['id']],
            [
                'username' => $discordUser->user['username'],
                'global_name' => $discordUser->user['global_name'] ?? null,
                'discriminator' => $discordUser->user['discriminator'] ?? '0',
                'avatar' => $discordUser->user['avatar'] ?? null,
                'locale' => $discordUser->user['locale'] ?? null,
                'flags' => $discordUser->user['flags'] ?? 0,
                'discord_token' => encrypt($discordUser->token),
            ]
        );

        $user->updateRoleConnectionsMetadata();

        Auth::login($user, true);

        return redirect($this->safeRedirectUrl($request->session()->pull('loginRedirect')));
    }

    public function switchLanguage(Request $request, string $locale): RedirectResponse
    {
        if (array_key_exists($locale, config('languages'))) {
            $request->session()->put('locale', $locale);
        }

        return redirect($this->safeRedirectUrl(url()->previous()));
    }

    /**
     * Only allow redirects back to this application (prevents open redirects).
     */
    protected function safeRedirectUrl(?string $url): string
    {
        if ($url && parse_url($url, PHP_URL_HOST) === parse_url(config('app.url'), PHP_URL_HOST)) {
            return $url;
        }

        return route('home');
    }
}
