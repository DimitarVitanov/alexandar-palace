<script setup>
// Public theme stylesheet (Bootstrap + Paradise), see resources/css/theme.css
import '../../../css/theme.css';
import { onMounted, onUnmounted } from 'vue';
import Header from './Header.vue';
import Footer from './Footer.vue';
import BookingSection from './BookingSection.vue';
import SeoHead from './SeoHead.vue';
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

onMounted(() => initTheme());
onUnmounted(() => destroyTheme());
</script>

<template>
    <SeoHead
        :title="title" :description="description" :keywords="keywords" :image="image" :canonical="canonical"
        :alternate-urls="alternateUrls" :no-index="noIndex" :og-type="ogType" :schema="schema" :author="author"
        :published-time="publishedTime" :modified-time="modifiedTime" :section="section" :tags="tags"
    />

    <div class="layer"></div>

    <Header />

    <main>
        <slot />
    </main>

    <BookingSection v-if="!hideBookingSection" :rooms="$page.props.rooms || []" />

    <Footer />
</template>
