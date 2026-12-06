<?php

/**
 * @param $int
 * @return bool
 */
function validateInt($int): bool
{
    return filter_var($int, FILTER_VALIDATE_INT);
}

/**
 * @param $count
 * @param $total
 * @param $decimals
 * @return string
 */
function calcPercent($count, $total, int $decimals = 1)
{
    if($total == 0) return 0;
    return round($count / $total * 100, $decimals);
}

/**
 * Current git commit hash (resolved once per process, never throws).
 *
 * @return false|string
 */
function getCurrentGitCommit()
{
    static $commit = null;
    if ($commit !== null) return $commit;

    $commit = false;
    $gitDir = base_path('.git');
    $head = @file_get_contents($gitDir . '/HEAD');
    if ($head === false) return $commit;

    $head = trim($head);
    if (!str_starts_with($head, 'ref: ')) return $commit = $head;

    $ref = substr($head, 5);
    $hash = @file_get_contents($gitDir . '/' . $ref);
    if ($hash === false && ($packed = @file_get_contents($gitDir . '/packed-refs'))) {
        preg_match('/^([0-9a-f]{40}) ' . preg_quote($ref, '/') . '$/m', $packed, $matches);
        $hash = $matches[1] ?? false;
    }

    return $commit = $hash ? trim($hash) : false;
}

/**
 * @return false|string
 */
function getCurrentGitCommitShort()
{
    $commit = getCurrentGitCommit();
    return $commit ? substr($commit, 0, 7) : false;
}

/**
 * @param $inputString
 * @param $maxLength
 * @return string
 */
function cutString($inputString, $maxLength) {
    if (mb_strlen($inputString) > $maxLength)
        return mb_substr($inputString, 0, $maxLength - 1) . '…';
    return $inputString;
}

/**
 * Get default keywords
 *
 * @return string
 */
function getDefaultKeywords()
{
    $keywords = [
        'discord',
        'discord lookup',
        strtolower(config('app.name')),
        'lookup',
        'snowflake',
        'toolbox',
        'tool box',
        'guild count',
        'invite info',
        'user info',
        'discord tools',
        'tools',
        'experiments',
        'rollouts',
        'search',
        'discord search',
    ];

    return implode(', ', $keywords);
}
