<script setup>
// The five site languages as real links: the current URL with ?locale=xx (SetLocale stores the
// choice in the session, exactly like /locale/xx, and the URL is the page's hreflang alternate).
// Full page load, so vue-i18n and the CMS texts reload in the new language.
// <LanguageLinks short />  → EN · МК · SR · TR · SQ
import { usePage } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

defineProps({ short: { type: Boolean, default: false } });

const LANGS = [
    { code: 'en', name: 'English', short: 'EN' },
    { code: 'mk', name: 'Македонски', short: 'МК' },
    { code: 'sr', name: 'Srpski', short: 'SR' },
    { code: 'tr', name: 'Türkçe', short: 'TR' },
    { code: 'sq', name: 'Shqip', short: 'SQ' },
];

const page = usePage();
const { locale } = useLocale();

const hrefFor = (code) => {
    const url = new URL(page.url || '/', 'http://x');
    url.searchParams.set('locale', code);
    return url.pathname + url.search;
};
</script>

<template>
    <ul class="a-langs">
        <li v-for="lang in LANGS" :key="lang.code">
            <a
                :href="hrefFor(lang.code)"
                :hreflang="lang.code"
                :lang="lang.code"
                :aria-current="lang.code === locale ? 'true' : null"
                :aria-label="short ? lang.name : null"
            >{{ short ? lang.short : lang.name }}</a>
        </li>
    </ul>
</template>
