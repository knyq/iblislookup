<?php

/**
 * Merges lang/{locale}.additions.json into lang/{locale}.json (existing keys win unless --force).
 * Usage: php scripts/merge-translations.php fr [--force]
 */

$locale = $argv[1] ?? 'fr';
$force = in_array('--force', $argv, true);
$base = dirname(__DIR__) . '/lang';

$current = json_decode(file_get_contents("$base/$locale.json"), true);
$additions = json_decode(file_get_contents("$base/$locale.additions.json"), true) ?? exit("Invalid additions JSON\n");

$added = 0;
foreach ($additions as $key => $value) {
    if ($force || !array_key_exists($key, $current)) {
        $current[$key] = $value;
        $added++;
    }
}

file_put_contents("$base/$locale.json", json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
echo "$added translations merged into $locale.json" . PHP_EOL;
