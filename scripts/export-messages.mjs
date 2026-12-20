#!/usr/bin/env node
/**
 * Export the default UI strings from resources/js/i18n/messages.js to a JSON
 * snapshot that the backend can import (Admin -> Translations -> "Sync defaults"
 * or `php artisan translations:sync`).
 *
 *   node scripts/export-messages.mjs                 # writes database/data/i18n-defaults.json
 *   node scripts/export-messages.mjs path/to/out.json
 *
 * Re-run it whenever messages.js changes (or use `php artisan translations:sync --export`).
 * Only string leaves are exported; the structure is { locale: { group: { key: value } } }.
 */
import { writeFileSync, mkdirSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const source = resolve(root, 'resources/js/i18n/messages.js');
const target = resolve(root, process.argv[2] || 'database/data/i18n-defaults.json');

const { default: messages } = await import(pathToFileURL(source).href);

const flatten = (node, prefix = '') => {
    const out = {};
    for (const [key, value] of Object.entries(node || {})) {
        const path = prefix ? `${prefix}.${key}` : key;
        if (value && typeof value === 'object' && !Array.isArray(value)) {
            Object.assign(out, flatten(value, path));
        } else if (typeof value === 'string') {
            out[path] = value;
        }
    }
    return out;
};

const result = {};
let count = 0;

for (const [locale, groups] of Object.entries(messages)) {
    result[locale] = {};
    for (const [group, entries] of Object.entries(groups || {})) {
        if (!entries || typeof entries !== 'object') continue;
        // Keys deeper than group.key are flattened with dots ("a.b") so the
        // (group, key) table structure is preserved.
        result[locale][group] = flatten(entries);
        count += Object.keys(result[locale][group]).length;
    }
}

mkdirSync(dirname(target), { recursive: true });
writeFileSync(
    target,
    JSON.stringify({ source: 'resources/js/i18n/messages.js', messages: result }, null, 2) + '\n',
);

console.log(`Exported ${count} strings for ${Object.keys(result).length} locales to ${target}`);
