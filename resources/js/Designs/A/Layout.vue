<script setup>
// Design A ("Grand Luxury") page layout: SEO tags, fixed header + menu overlay, footer.
// Same SEO props as the classic Layout (pass them straight through from the page's `seo`).
import '../../../css/designs/a.css';
import SeoHead from '@/Components/Frontend/SeoHead.vue';
import SiteHeader from './Components/SiteHeader.vue';
import SiteFooter from './Components/SiteFooter.vue';
import { useLocale } from '@/composables/useLocale';

const { ml } = useLocale();

defineProps({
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
    // Kept for API parity with the classic Layout; Design A has no generic booking strip
    hideBookingSection: { type: Boolean, default: false },
    // false for pages without a photo hero: the header is solid from the start
    transparentHeader: { type: Boolean, default: true },
});
</script>

<template>
    <SeoHead
        :title="title" :description="description" :keywords="keywords" :image="image" :canonical="canonical"
        :alternate-urls="alternateUrls" :no-index="noIndex" :og-type="ogType" :schema="schema" :author="author"
        :published-time="publishedTime" :modified-time="modifiedTime" :section="section" :tags="tags"
        theme-color="#0F1C2E"
    />

    <div class="a-site">
        <a href="#a-main" class="a-skip">{{ ml({ en: 'Skip to content', mk: 'Прескокни до содржината', sr: 'Preskoči na sadržaj', tr: 'İçeriğe geç', sq: 'Kalo te përmbajtja' }) }}</a>
        <SiteHeader :transparent="transparentHeader" />
        <main id="a-main" class="a-main" :class="{ 'a-main--offset': !transparentHeader }" tabindex="-1">
            <slot />
        </main>
        <SiteFooter />
    </div>
</template>
