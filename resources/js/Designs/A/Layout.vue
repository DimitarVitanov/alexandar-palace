<script setup>
// Design A page shell: SEO tags, header + overlay menu, the page, the availability panel
// (like classic's BookingSection), footer, and the phone booking bar.
// Same SEO props as the classic Layout (resources/js/Components/Frontend/Layout.vue), passed
// straight to SeoHead, so pages pass title/description/schema exactly as in classic.
import '../../../css/designs/a.css';
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';
import SeoHead from '@/Components/Frontend/SeoHead.vue';
import SiteHeader from './Components/SiteHeader.vue';
import MenuOverlay from './Components/MenuOverlay.vue';
import SiteFooter from './Components/SiteFooter.vue';
import MobileBookingBar from './Components/MobileBookingBar.vue';
import BookingPanel from './Components/BookingPanel.vue';
import { S } from './lib/strings';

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
    // Classic semantics: the availability panel shows before the footer unless hidden
    hideBookingSection: { type: Boolean, default: false },
    // Pages without a dark full-bleed hero start with the solid (paper) header
    solidHeader: { type: Boolean, default: false },
    // The phone booking bar (hide it on the reservation page itself)
    mobileBar: { type: Boolean, default: true },
});

const { ml } = useLocale();
const page = usePage();
const preview = Boolean(page.props.design?.preview);
const menu = ref(null);
const menuOpen = ref(false);
</script>

<template>
    <SeoHead
        :title="title" :description="description" :keywords="keywords" :image="image" :canonical="canonical"
        :alternate-urls="alternateUrls" :no-index="noIndex" :og-type="ogType" :schema="schema" :author="author"
        :published-time="publishedTime" :modified-time="modifiedTime" :section="section" :tags="tags"
        theme-color="#2F3A2F"
    />

    <div class="a-site" :class="{ 'is-preview': preview }">
        <a class="a-skip" href="#main">{{ ml(S.skip) }}</a>

        <SiteHeader :solid="solidHeader" :menu-open="menuOpen" @menu="menu?.open()" />
        <MenuOverlay ref="menu" @toggle="menuOpen = $event" />

        <main id="main" tabindex="-1">
            <slot />
        </main>

        <BookingPanel v-if="!hideBookingSection" />

        <SiteFooter />

        <MobileBookingBar v-if="mobileBar" />
    </div>
</template>
