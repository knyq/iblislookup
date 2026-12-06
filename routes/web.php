<?php

use App\Http\Controllers\AuthController;
use App\Livewire;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Website
|--------------------------------------------------------------------------
*/

Route::get('/', Livewire\Home::class)->name('home');

/* Snowflakes */
Route::get('/snowflake/{snowflake?}', Livewire\Snowflake::class)->name('snowflake');
Route::get('/user/{snowflake?}', Livewire\Lookup\User::class)->name('userlookup');
Route::get('/guild/{snowflake?}', Livewire\Lookup\Guild::class)->name('guildlookup');
Route::get('/application/{snowflake?}', Livewire\Lookup\Application::class)->name('applicationlookup');
Route::get('/snowflake-distance/{snowflake1?}/{snowflake2?}', Livewire\SnowflakeDistance::class)->name('snowflake-distance-calculator');

Route::get('/guildlist', Livewire\Guildlist::class)->name('guildlist');

Route::get('/timestamp/{timestampSlug?}', Livewire\Timestamp::class)->name('timestamp');

/* Experiments */
Route::name('experiments.')->group(function () {
    Route::get('/experiments', Livewire\Experiments\Index::class)->name('index');
    Route::get('/experiments/{experimentId}', Livewire\Experiments\Show::class)->name('show');
    Route::redirect('/experiment/{experimentId}', '/experiments/{experimentId}', 301);
});

/* Other */
Route::get('/inviteresolver/{inviteCode?}/{eventId?}', Livewire\InviteResolver::class)->name('inviteresolver');

Route::get('/permissions-calculator/{permissions?}', Livewire\PermissionsCalculator::class)->name('permissions-calculator');
Route::get('/guild-shard-calculator/{guildId?}/{totalShards?}', Livewire\GuildShardCalculator::class)->name('guild-shard-calculator');
Route::get('/webhook-invalidator', Livewire\WebhookInvalidator::class)->name('webhook-invalidator');
Route::get('/domains', Livewire\Domains::class)->name('domains');
Route::get('/murmurhash', Livewire\Murmurhash::class)->name('murmurhash');
Route::get('/help', Livewire\Help::class)->name('help');

Route::name('legal.')->group(function () {
    Route::get('/legal-notice', Livewire\Legal\LegalNotice::class)->name('legalnotice');
    Route::get('/privacy-policy', Livewire\Legal\PrivacyPolicy::class)->name('privacypolicy');
    Route::get('/terms-of-service', Livewire\Legal\TermsOfService::class)->name('terms-of-service');
});


/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::get('/login/verify-role-connection', 'loginWithRoleConnections')->name('login.verify-role-connection');
    Route::get('/auth/callback', 'callback');
    Route::post('/logout', 'logout')->name('logout');
    Route::get('/language/{locale}', 'switchLanguage')->name('language.switch');
});


/*
|--------------------------------------------------------------------------
| Redirects
|--------------------------------------------------------------------------
*/

Route::redirect('/invite', config('discord.invite_url') ?? '/', 302)->name('invite');
Route::redirect('/discord', config('app.discord_url') ?? '/', 302)->name('discord');
