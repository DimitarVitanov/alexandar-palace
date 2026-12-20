<script setup>
// Public theme stylesheet (Bootstrap + Paradise), see resources/css/theme.css
import '../../../css/theme.css';
import { onMounted, onUnmounted, computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import Header from './Header.vue';
import Footer from './Footer.vue';
import BookingSection from './BookingSection.vue';
import { initTheme, destroyTheme } from '@/theme';

const props = defineProps({
    title: { type: String, default: '' },
    description: { type: String, default: '' },
    keywords: { type: String, default: '' },
    image: { type: String, default: '' },
    canonical: { type: String, default: '' },
    alternateUrls: { type: Object, default: () => ({}) },
    noIndex: { type: Boolean, default: false },
    ogType: { type: String, default: 'website' },
    schema: { type: [Object, Array], default: null },
    breadcrumbs: { type: Array, default: () => [] },
    author: { type: String, default: '' },
    publishedTime: { type: String, default: '' },
    modifiedTime: { type: String, default: '' },
    section: { type: String, default: '' },
    tags: { type: Array, default: () => [] },
    hideBookingSection: { type: Boolean, default: false },
});

const page = usePage();

// Page SEO (Admin → SEO): props passed by the page win, otherwise the page's `seo` prop
const pageSeo = computed(() => page.props.seo || {});
const meta = computed(() => ({
    title: props.title || pageSeo.value.title || '',
    description: props.description || pageSeo.value.description || '',
    keywords: props.keywords || pageSeo.value.keywords || '',
    image: props.image || pageSeo.value.image || '',
    canonical: props.canonical || pageSeo.value.canonical || '',
    alternateUrls: Object.keys(props.alternateUrls).length ? props.alternateUrls : (pageSeo.value.alternateUrls || {}),
    noIndex: props.noIndex || !!pageSeo.value.noindex,
    schema: props.schema || pageSeo.value.schema || null,
}));
const siteName = computed(() => page.props.seo?.site_name || 'Alexandar Palace');
const defaultImage = computed(() => page.props.seo?.default_image || page.props.site?.default_og_image || '/assets/paradise/img/contact_hero.webp');
const locale = computed(() => page.props.locale || 'en');
const ogLocaleMap = { en: 'en_US', mk: 'mk_MK', sr: 'sr_RS', tr: 'tr_TR', sq: 'sq_AL' };
const alternateLocales = computed(() => ['en', 'mk', 'sr', 'tr', 'sq'].filter((loc) => loc !== locale.value));

let schemaScript = null;

onMounted(() => {
    initTheme();
    
    // Inject schema.org JSON-LD manually to avoid re-render loops
    const schema = meta.value.schema;
    if (schema) {
        schemaScript = document.createElement('script');
        schemaScript.type = 'application/ld+json';
        schemaScript.textContent = JSON.stringify(Array.isArray(schema) ? schema : [schema]);
        document.head.appendChild(schemaScript);
    }
});

onUnmounted(() => {
    if (schemaScript && schemaScript.parentNode) {
        schemaScript.parentNode.removeChild(schemaScript);
    }
    
    destroyTheme();
});
</script>

<template>
    <Head>
        <title>{{ meta.title }}</title>
        
        <!-- Primary Meta Tags -->
        <meta v-if="meta.description" name="description" :content="meta.description">
        <meta v-if="meta.keywords" name="keywords" :content="meta.keywords">
        <meta v-if="author" name="author" :content="author">
        <meta v-if="meta.noIndex" name="robots" content="noindex, nofollow">
        <meta v-else name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        <link v-if="meta.canonical" rel="canonical" :href="meta.canonical">
        
        <!-- Open Graph / Facebook -->
        <meta property="og:type" :content="ogType">
        <meta property="og:site_name" :content="siteName">
        <meta property="og:title" :content="meta.title">
        <meta v-if="meta.description" property="og:description" :content="meta.description">
        <meta property="og:image" :content="meta.image || defaultImage">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta v-if="meta.canonical" property="og:url" :content="meta.canonical">
        <meta property="og:locale" :content="ogLocaleMap[locale] ?? 'en_US'">
        <meta v-for="loc in alternateLocales" :key="loc" property="og:locale:alternate" :content="ogLocaleMap[loc]">
        
        <!-- Article specific (for news/blog) -->
        <meta v-if="publishedTime" property="article:published_time" :content="publishedTime">
        <meta v-if="modifiedTime" property="article:modified_time" :content="modifiedTime">
        <meta v-if="section" property="article:section" :content="section">
        <meta v-for="tag in tags" :key="tag" property="article:tag" :content="tag">
        
        <!-- Twitter -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" :content="meta.title">
        <meta v-if="meta.description" name="twitter:description" :content="meta.description">
        <meta name="twitter:image" :content="meta.image || defaultImage">
        
        <!-- Alternate Languages -->
        <link v-for="(url, loc) in meta.alternateUrls" :key="loc" rel="alternate" :hreflang="loc" :href="url">
        <link v-if="Object.keys(meta.alternateUrls).length > 0" rel="alternate" hreflang="x-default" :href="meta.alternateUrls.en || meta.canonical">
        
        <!-- Additional SEO -->
        <meta name="format-detection" content="telephone=no">
        <meta name="theme-color" content="#1a1a1a">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        
        <!-- Geo Tags -->
        <meta name="geo.region" content="MK">
        <meta name="geo.placename" content="Skopje">
    </Head>

    <div class="layer"></div>

    <Header />

    <main>
        <slot />
    </main>

    <BookingSection v-if="!hideBookingSection" :rooms="$page.props.rooms || []" />

    <Footer />
</template>
