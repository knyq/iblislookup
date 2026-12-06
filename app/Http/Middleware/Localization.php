<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class Localization
{
    /**
     * Locale priority: session choice (language switcher) > app default.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $available = array_keys(config('languages'));

        $locale = $request->session()->get('locale')
            ?? config('app.locale');

        if (in_array($locale, $available, true)) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
