<script>
// Set after the first page has rendered: later pages (client-side visits) fade in.
let booted = false;
</script>

<script setup>
// Design B page shell: SEO tags, fixed header, full-screen menu, page, footer.
// Same SEO props as the classic Layout (pass them straight through from the page's `seo` prop).
import '../../../css/designs/b.css';
import { ref, onMounted } from 'vue';
import SeoHead from '@/Components/Frontend/SeoHead.vue';
import SiteHeader from './Components/SiteHeader.vue';
import MenuOverlay from './Components/MenuOverlay.vue';
import SiteFooter from './Components/SiteFooter.vue';
import { useB } from './lib';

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
    hideBookingSection: { type: Boolean, default: false }, // accepted for parity with classic; design B has no booking strip
    headerIntro: { type: Boolean, default: false }, // home: header wordmark appears after the opening screen
});

const { s } = useB();
const menuOpen = ref(false);
const menuWarm = ref(false);
const entering = ref(booted);

onMounted(() => {
    booted = true;
});

const closeMenu = () => {
    if (!menuOpen.value) return;
    menuOpen.value = false;
    document.getElementById('b-menu-button')?.focus({ preventScroll: true });
};
</script>

<template>
    <SeoHead
        :title="title" :description="description" :keywords="keywords" :image="image" :canonical="canonical"
        :alternate-urls="alternateUrls" :no-index="noIndex" :og-type="ogType" :schema="schema" :author="author"
        :published-time="publishedTime" :modified-time="modifiedTime" :section="section" :tags="tags"
        theme-color="#0c0b0a"
    />

    <div class="b-site">
        <a href="#b-main" class="b-skip">{{ s.skip }}</a>
        <SiteHeader :menu-open="menuOpen" :intro="headerIntro" @toggle="menuOpen ? closeMenu() : (menuOpen = true)" @warm="menuWarm = true" />
        <MenuOverlay :open="menuOpen" :warm="menuWarm" @close="closeMenu" />
        <main id="b-main" class="b-main" :class="{ 'b-main--enter': entering }" tabindex="-1" :inert="menuOpen">
            <slot />
        </main>
        <SiteFooter :inert="menuOpen" />
    </div>
</template>
