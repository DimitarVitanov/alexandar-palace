// Date helpers for Design B (news dates, booking summaries). Dates are shown in the hotel's
// time zone so a post published "11 Dec" reads the same for every visitor. Chrome ships no
// Intl data for Macedonian and Albanian, so those two are formatted from the names below.
const TAGS = { en: 'en-GB', mk: 'mk-MK', sr: 'sr-Latn-RS', tr: 'tr-TR', sq: 'sq-AL' };
const NAMES = {
    mk: {
        months: ['јануари', 'февруари', 'март', 'април', 'мај', 'јуни', 'јули', 'август', 'септември', 'октомври', 'ноември', 'декември'],
        short: ['јан.', 'фев.', 'мар.', 'апр.', 'мај', 'јун.', 'јул.', 'авг.', 'сеп.', 'окт.', 'ное.', 'дек.'],
        days: ['нед.', 'пон.', 'вт.', 'сре.', 'чет.', 'пет.', 'саб.'],
    },
    sq: {
        months: ['janar', 'shkurt', 'mars', 'prill', 'maj', 'qershor', 'korrik', 'gusht', 'shtator', 'tetor', 'nëntor', 'dhjetor'],
        short: ['jan', 'shk', 'mar', 'pri', 'maj', 'qer', 'korr', 'gush', 'sht', 'tet', 'nën', 'dhj'],
        days: ['Die', 'Hën', 'Mar', 'Mër', 'Enj', 'Pre', 'Sht'],
    },
};
const WEEK = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

export const localeTag = (locale) => TAGS[locale] || locale || 'en-GB';

const supported = new Map();
const isSupported = (tag) => {
    if (!supported.has(tag)) {
        let ok = false;
        try { ok = Intl.DateTimeFormat.supportedLocalesOf(tag).length > 0; } catch { ok = false; }
        supported.set(tag, ok);
    }
    return supported.get(tag);
};

// Day/month/year/weekday of a Date (optionally in a time zone), via a locale every browser has
const parts = (date, timeZone) => {
    const out = {};
    new Intl.DateTimeFormat('en-GB', { timeZone, year: 'numeric', month: 'numeric', day: 'numeric', weekday: 'short' })
        .formatToParts(date)
        .forEach((p) => { out[p.type] = p.value; });
    return { day: Number(out.day), month: Number(out.month) - 1, year: Number(out.year), weekday: WEEK.indexOf(out.weekday) };
};

const format = (date, locale, options, timeZone) => {
    const tag = localeTag(locale);
    const names = NAMES[locale];
    if (!names || isSupported(tag)) {
        return new Intl.DateTimeFormat(tag, { ...(timeZone ? { timeZone } : {}), ...options }).format(date);
    }
    const p = parts(date, timeZone);
    const out = [];
    if (options.weekday) out.push(`${names.days[p.weekday]},`);
    if (options.day) out.push(p.day);
    if (options.month) out.push(options.month === 'long' ? names.months[p.month] : names.short[p.month]);
    if (options.year) out.push(p.year);
    return out.join(' ');
};

// "2024-12-11T00:00:00+01:00" → "11 December 2024" (in the given locale)
export const formatDate = (value, locale = 'en', options = { day: 'numeric', month: 'long', year: 'numeric' }) => {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return String(value);
    try {
        return format(date, locale, options, 'Europe/Skopje');
    } catch {
        return date.toLocaleDateString();
    }
};

// "2024-12-11T00:00:00+01:00" → "2024-12-11" (for <time datetime>)
export const isoDate = (value) => {
    const match = String(value || '').match(/^\d{4}-\d{2}-\d{2}/);
    return match ? match[0] : undefined;
};

// "2026-12-24" (a calendar day, no time zone) → "Thu, 24 Dec"
export const formatDay = (ymd, locale = 'en', options = { weekday: 'short', day: 'numeric', month: 'short' }) => {
    const [y, m, d] = String(ymd || '').split('-').map(Number);
    if (!y || !m || !d) return '';
    try {
        return format(new Date(y, m - 1, d), locale, options);
    } catch {
        return ymd;
    }
};
