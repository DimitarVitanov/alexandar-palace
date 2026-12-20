<script setup>
// Design B layout: SEO tags, header, full-screen menu, phone pill bar, closing CTA band and
// footer. Same SEO props as classic Components/Frontend/Layout.vue (pages pass them through).
// The design's stylesheet is imported here so it lands in the page's CSS in <head>.
import '../../../css/designs/b.css';
import { ref } from 'vue';
import SeoHead from '@/Components/Frontend/SeoHead.vue';
import { useB } from './composables/useB';
import Header from './Components/Header.vue';
import MenuOverlay from './Components/MenuOverlay.vue';
import MobileBar from './Components/MobileBar.vue';
import Footer from './Components/Footer.vue';
import CtaBand from './Components/CtaBand.vue';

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
    // Hide the closing "book / enquire" band (pages that end with their own booking block)
    hideBookingSection: { type: Boolean, default: false },
    // Texts for the closing band: { title, eyebrow, text } (e.g. the CMS "booking" section)
    cta: { type: Object, default: null },
});

const { L } = useB();
const menuOpen = ref(false);
</script>

<template>
    <div class="b-app">
        <SeoHead
            :title="title" :description="description" :keywords="keywords" :image="image" :canonical="canonical"
            :alternate-urls="alternateUrls" :no-index="noIndex" :og-type="ogType" :schema="schema" :author="author"
            :published-time="publishedTime" :modified-time="modifiedTime" :section="section" :tags="tags"
            theme-color="#0f0f0e"
        />

        <a href="#main" class="b-skip">{{ L.skip }}</a>

        <Header :menu-open="menuOpen" @menu="menuOpen = true" />

        <main id="main" tabindex="-1" style="outline: none">
            <slot />
        </main>

        <CtaBand v-if="!hideBookingSection" v-bind="cta || {}" />

        <Footer />

        <MobileBar :menu-open="menuOpen" @menu="menuOpen = true" />
        <MenuOverlay v-model:open="menuOpen" />
    </div>
</template>
