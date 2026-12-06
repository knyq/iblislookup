/*
|--------------------------------------------------------------------------
| IblisLookup front-end helpers
|--------------------------------------------------------------------------
| Alpine.js ships with Livewire 3, so no framework is bundled here.
| Everything below is dependency-free (Intl + fetch replace moment & jQuery).
*/

const DISCORD_EPOCH = 1420070400000;

// vegeta897/snow-stamp is licensed under the MIT License ( https://github.com/vegeta897/snow-stamp/blob/main/src/convert.js )
window.validateSnowflake = function (snowflake, epoch = DISCORD_EPOCH) {
    if (!Number.isInteger(+snowflake)) {
        return "That doesn't look like a valid snowflake. Snowflakes contain only numbers.";
    }
    if (snowflake < 4194304) {
        return "That doesn't look like a valid snowflake. Snowflakes are much larger numbers.";
    }

    const timestamp = convertSnowflakeToDate(snowflake, epoch);
    if (isNaN(timestamp.getTime())) {
        return "That doesn't look like a valid snowflake. Snowflakes have fewer digits.";
    }

    return timestamp;
};

window.convertSnowflakeToDate = function (snowflake, epoch = DISCORD_EPOCH) {
    return new Date(snowflake / 4194304 + epoch);
};

window.copyToClipboard = async function (inputElemId, successElemId) {
    const inputElem = document.getElementById(inputElemId);
    await navigator.clipboard.writeText(inputElem.value);

    const successElem = document.getElementById(successElemId);
    successElem.style.display = 'block';
    setTimeout(() => (successElem.style.display = 'none'), 3000);
};

const locale = () => document.documentElement.lang || navigator.language;

/** Discord-like timestamp formats (<t:…:X>) rendered with the visitor's locale. */
window.formatDiscordTimestamp = function (date, style) {
    const options = {
        t: { timeStyle: 'short' },
        T: { timeStyle: 'medium' },
        d: { dateStyle: 'short' },
        D: { dateStyle: 'long' },
        f: { dateStyle: 'long', timeStyle: 'short' },
        F: { dateStyle: 'full', timeStyle: 'short' },
    }[style];

    return options ? new Intl.DateTimeFormat(locale(), options).format(date) : formatRelativeTime(date);
};

/** "il y a 3 ans" / "in 2 days" using Intl.RelativeTimeFormat. */
window.formatRelativeTime = function (date) {
    const units = [
        ['year', 31536000], ['month', 2592000], ['day', 86400],
        ['hour', 3600], ['minute', 60], ['second', 1],
    ];
    const seconds = Math.round((date.getTime() - Date.now()) / 1000);
    const rtf = new Intl.RelativeTimeFormat(locale(), { numeric: 'auto' });

    for (const [unit, size] of units) {
        if (Math.abs(seconds) >= size || unit === 'second') {
            return rtf.format(Math.round(seconds / size), unit);
        }
    }
};

/** Calendar-accurate difference between two dates (years → milliseconds). */
window.dateDifference = function (a, b) {
    const [start, end] = a <= b ? [new Date(a), new Date(b)] : [new Date(b), new Date(a)];
    const diff = { years: 0, months: 0, days: 0, hours: 0, minutes: 0, seconds: 0, milliseconds: 0 };

    const anchorFor = () => {
        const anchor = new Date(start);
        anchor.setUTCFullYear(start.getUTCFullYear() + diff.years, start.getUTCMonth() + diff.months);
        return anchor;
    };

    diff.years = end.getUTCFullYear() - start.getUTCFullYear();
    diff.months = end.getUTCMonth() - start.getUTCMonth();
    if (diff.months < 0) { diff.years--; diff.months += 12; }

    let anchor = anchorFor();
    if (anchor > end) {
        diff.months--;
        if (diff.months < 0) { diff.years--; diff.months += 12; }
        anchor = anchorFor();
    }

    let rest = end - anchor;
    for (const [key, size] of [['days', 86400000], ['hours', 3600000], ['minutes', 60000], ['seconds', 1000], ['milliseconds', 1]]) {
        diff[key] = Math.floor(rest / size);
        rest -= diff[key] * size;
    }

    return diff;
};

/** Public Discord invite endpoint, queried from the visitor's browser (avoids server IP rate limits). */
window.fetchDiscordInvite = async function (inviteCode, eventId = null) {
    const params = new URLSearchParams({ with_counts: 'true', with_expiration: 'true' });
    if (eventId) params.set('guild_scheduled_event_id', eventId);

    try {
        const response = await fetch(`https://discord.com/api/v10/invites/${encodeURIComponent(inviteCode)}?${params}`);
        return response.ok ? await response.json() : null;
    } catch {
        return null;
    }
};
