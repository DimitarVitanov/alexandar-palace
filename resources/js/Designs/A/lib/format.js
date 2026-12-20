// Small formatting helpers shared by Design A pages.

const INTL = { en: 'en-GB', mk: 'mk-MK', sr: 'sr-Latn-RS', tr: 'tr-TR', sq: 'sq-AL' };

export const intlLocale = (locale) => INTL[locale] || 'en-GB';

// "80" or "80.50"
export const formatPrice = (price) => {
    const num = Number(price);
    return Number.isInteger(num) ? String(num) : num.toFixed(2);
};

const pad = (n) => String(n).padStart(2, '0');

// Local calendar date as YYYY-MM-DD (toISOString would use UTC)
export const isoDate = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;

export const todayISO = () => isoDate(new Date());

export const addDays = (iso, days) => {
    const date = iso ? new Date(`${iso}T00:00:00`) : new Date();
    date.setDate(date.getDate() + days);
    return isoDate(date);
};

export const nightsBetween = (from, to) => {
    if (!from || !to) return 0;
    const diff = Math.round((new Date(`${to}T00:00:00`) - new Date(`${from}T00:00:00`)) / 86400000);
    return diff > 0 ? diff : 0;
};

// Chrome ships no Intl data for Macedonian and Albanian, so those names are spelled out here
const NAMES = {
    mk: { days: ['нед', 'пон', 'вто', 'сре', 'чет', 'пет', 'саб'], months: ['јан', 'фев', 'мар', 'апр', 'мај', 'јун', 'јул', 'авг', 'септ', 'окт', 'ное', 'дек'] },
    sq: { days: ['Die', 'Hën', 'Mar', 'Mër', 'Enj', 'Pre', 'Sht'], months: ['jan', 'shk', 'mar', 'pri', 'maj', 'qer', 'korr', 'gush', 'sht', 'tet', 'nën', 'dhj'] },
};
const supported = {};
const hasIntl = (tag) => {
    if (!(tag in supported)) {
        try {
            supported[tag] = Intl.DateTimeFormat.supportedLocalesOf([tag]).length > 0;
        } catch {
            supported[tag] = false;
        }
    }
    return supported[tag];
};

// "Fri 26 Dec" in the page language (options: weekday/day/month/year as for Intl)
export const formatDay = (iso, locale, options = { weekday: 'short', day: 'numeric', month: 'short' }) => {
    if (!iso) return '';
    const date = new Date(`${iso}T00:00:00`);
    if (Number.isNaN(date.getTime())) return iso;
    const tag = intlLocale(locale);
    if (NAMES[locale] && !hasIntl(tag)) {
        const n = NAMES[locale];
        const text = [options.weekday ? n.days[date.getDay()] : '', date.getDate(), n.months[date.getMonth()], options.year ? date.getFullYear() : '']
            .filter((part) => part !== '')
            .join(' ');
        return text.charAt(0).toUpperCase() + text.slice(1);
    }
    return new Intl.DateTimeFormat(tag, options).format(date);
};

// 42.0108086 -> 42°00′39″ N
export const dms = (value, positive, negative) => {
    const num = Number(value);
    if (!value || Number.isNaN(num)) return '';
    const abs = Math.abs(num);
    const deg = Math.floor(abs);
    const minFloat = (abs - deg) * 60;
    const min = Math.floor(minFloat);
    const sec = Math.round((minFloat - min) * 60);
    return `${deg}°${pad(min)}′${pad(sec)}″ ${num >= 0 ? positive : negative}`;
};

// CMS titles may contain <br> and entities; returns plain-text lines
export const textLines = (html) => {
    if (!html) return [];
    return String(html)
        .split(/<br\s*\/?>/i)
        .map((line) => decode(line.replace(/<[^>]*>/g, '')).replace(/\s+/g, ' ').trim())
        .filter(Boolean);
};

// The same text as one line (for alt texts and aria labels)
export const plainText = (html) => textLines(html).join(' ');

const ENTITIES = { amp: '&', lt: '<', gt: '>', quot: '"', '#39': "'", apos: "'", nbsp: ' ' };
function decode(text) {
    return text.replace(/&(#\d+|#x[0-9a-f]+|[a-z]+);/gi, (match, code) => {
        if (ENTITIES[code.toLowerCase()]) return ENTITIES[code.toLowerCase()];
        if (code[0] === '#') {
            const n = code[1].toLowerCase() === 'x' ? parseInt(code.slice(2), 16) : parseInt(code.slice(1), 10);
            return Number.isNaN(n) ? match : String.fromCodePoint(n);
        }
        return match;
    });
}

// Two-digit index: 1 -> "01"
export const indexLabel = (n) => pad(n);
