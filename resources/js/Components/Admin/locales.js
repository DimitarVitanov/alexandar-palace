// Content locales edited in the admin CMS.
// Keep in sync with config/locales.php (tests/Feature/Admin/LocalesConfigTest asserts it).
export const LOCALES = [
    { code: 'en', label: 'English', native: 'English' },
    { code: 'mk', label: 'Macedonian', native: 'Македонски' },
    { code: 'sr', label: 'Serbian', native: 'Srpski' },
    { code: 'tr', label: 'Turkish', native: 'Türkçe' },
    { code: 'sq', label: 'Albanian', native: 'Shqip' },
];

export const LOCALE_CODES = LOCALES.map((locale) => locale.code);

export const FALLBACK_LOCALE = 'en';

/** { en: '', mk: '', sr: '', tr: '', sq: '' } (optionally pre-filled from an existing map) */
export const localeMap = (value = {}) => {
    const source = value && typeof value === 'object' ? value : { [FALLBACK_LOCALE]: value ?? '' };

    return Object.fromEntries(LOCALE_CODES.map((code) => [code, source[code] ?? '']));
};

/** Locales with a non-empty value */
export const filledLocales = (value) =>
    LOCALE_CODES.filter((code) => typeof value?.[code] === 'string' && value[code].trim() !== '');
