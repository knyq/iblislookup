<?php

/**
 * Lists translation keys used in views/app code that are missing from a lang JSON file.
 * Usage: php scripts/missing-translations.php [locale=fr]
 */

$locale = $argv[1] ?? 'fr';
$base = dirname(__DIR__);
$translations = json_decode(file_get_contents("$base/lang/$locale.json"), true);

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$base/resources/views"));
$files = array_merge(iterator_to_array($iterator), iterator_to_array(new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$base/app"))));

$keys = [];
foreach ($files as $file) {
    if (!str_ends_with($file, '.php')) continue;
    preg_match_all("/(?:__|trans_choice)\(\s*'((?:[^'\\\\]|\\\\.)*)'/", file_get_contents($file), $matches);
    foreach ($matches[1] as $key) {
        $keys[stripslashes($key)] = true;
    }
}

foreach (array_keys($keys) as $key) {
    if (!array_key_exists($key, $translations)) {
        echo $key, PHP_EOL;
    }
}
