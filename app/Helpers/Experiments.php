<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * @return array|mixed
 */
function getExperiments($experiment = 'all')
{
    $experiments = Cache::get('experiments:' . $experiment);

    return $experiments ?? fetchExperiments($experiment);
}

/**
 * Fetches experiments from the worker. Failures are cached for a minute so an
 * unreachable worker never slows every page view down (or crashes it).
 */
function fetchExperiments($experiment = 'all')
{
    $cacheKey = 'experiments:' . $experiment;

    try {
        $response = Http::connectTimeout(3)
            ->timeout(5)
            ->withUserAgent(config('app.name') . ' Experiments')
            ->get(config('discord.experiments_worker') . ($experiment == 'all' ? '' : '/' . $experiment));

        if ($response->ok()) {
            $responseJson = $response->json();
            Cache::put($cacheKey, $responseJson, 300);
            return $responseJson;
        }
    } catch (\Throwable $exception) {
        Log::warning('Experiments worker unreachable: ' . $exception->getMessage());
    }

    $fallback = $experiment == 'all' ? [] : null;
    Cache::put($cacheKey, $fallback ?? [], 60);

    return $fallback;
}
