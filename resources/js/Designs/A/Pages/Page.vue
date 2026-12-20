<script setup>
// Generic CMS page (PageController::show): hero with the page title, the page content as a long
// read, then its sections — photo + text rows that alternate sides, or text-only rows.
import { computed } from 'vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import Heading from '../Components/Heading.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import { plainText } from '../lib/format';
import { vReveal } from '../lib/motion';

const props = defineProps({
    page: { type: Object, default: () => ({}) },
    sections: { type: [Object, Array], default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const { ml } = useLocale();
const site = useSite();

const title = computed(() => plainText(props.page?.title || '') || site.value.site_name || 'Alexandar Palace');
const blocks = computed(() => Object.values(props.sections || {})
    .filter((section) => section && section.is_active !== false && (section.title || section.content || section.image)));
</script>

<template>
    <Layout
        :title="seo?.title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
        :no-index="Boolean(page?.noindex)"
    >
        <PageHero
            src="img/library/suite-presidential-vanity.webp"
            :alt="ml({ en: 'A vanity with a round mirror and glasses in a suite', mk: 'Тоалетна маса со тркалезно огледало и чаши во апартман', sr: 'Toaletni sto s okruglim ogledalom i čašama u apartmanu', tr: 'Bir süitte yuvarlak aynalı makyaj masası ve bardaklar', sq: 'Një tavolinë tualeti me pasqyrë të rrumbullakët dhe gota në një suitë' })"
            :title="page?.title || title"
            size="medium"
            position="50% 40%"
        />

        <!-- Page content -->
        <section v-if="page?.content" class="a-section a-tone-paper cms-intro" :aria-label="title">
            <div class="a-wrap a-grid cms-intro__grid">
                <p v-reveal class="a-col a-label cms-intro__label">{{ title }}</p>
                <div v-reveal="80" class="a-col a-prose cms-intro__body" v-html="page.content"></div>
            </div>
        </section>

        <!-- Sections -->
        <section v-if="blocks.length" class="a-section a-tone-paper cms-sections" :class="{ 'a-section--flush-top': page?.content }" :aria-label="title">
            <div class="a-wrap">
                <article
                    v-for="(block, i) in blocks"
                    :key="block.id || i"
                    class="a-grid cms-row"
                    :class="{ 'has-image': block.image, 'is-flipped': i % 2 === 1 }"
                    :aria-labelledby="block.title ? `cms-${i}` : null"
                >
                    <div v-if="block.image" class="a-col cms-row__media">
                        <ImageFrame :src="block.image" :alt="plainText(block.title || title)" :ratio="i % 2 ? '4/5' : '4/3'" sizes="(min-width: 900px) 56vw, 100vw" />
                    </div>
                    <div class="a-col cms-row__head">
                        <p v-if="block.subtitle" v-reveal class="a-label">{{ block.subtitle }}</p>
                        <Heading v-if="block.title" :id="`cms-${i}`" :text="block.title" size="h2" />
                    </div>
                    <div v-if="block.content" v-reveal="120" class="a-col a-prose cms-row__body" v-html="block.content"></div>
                </article>
            </div>
        </section>

        <!-- Nothing yet -->
        <section v-if="!page?.content && !blocks.length" class="a-section a-tone-paper">
            <div class="a-wrap">
                <p class="a-lead a-muted">{{ ml({ en: 'This page is being prepared.', mk: 'Оваа страница се подготвува.', sr: 'Ova stranica se priprema.', tr: 'Bu sayfa hazırlanıyor.', sq: 'Kjo faqe po përgatitet.' }) }}</p>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
.cms-intro__grid { row-gap: 24px; }
.cms-intro__label { padding-top: .5em; }
.cms-intro__body { font-size: 1.125rem; line-height: 1.7; }
.cms-intro__body > :deep(p:first-child) { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: var(--a-fs-lead); line-height: 1.38; }
@media (min-width: 900px) {
    .cms-intro__label { grid-column: 1 / span 3; }
    .cms-intro__body { grid-column: 5 / span 7; }
}

.cms-row { row-gap: 24px; align-items: start; padding-top: 28px; border-top: 1px solid var(--a-rule); }
.cms-row + .cms-row { margin-top: clamp(88px, 9vw, 168px); }
.cms-row__head { display: grid; gap: 14px; align-content: start; }
.cms-row__body { margin-top: 4px; }
.cms-row.has-image { border-top: 0; padding-top: 0; row-gap: 28px; }
@media (min-width: 900px) {
    .cms-row__head { grid-column: 1 / span 4; }
    .cms-row__body { grid-column: 6 / span 7; margin-top: 0; }
    /* With a photo: image on 7 columns, title + text beside it, sides alternate */
    .cms-row.has-image { align-items: center; }
    .cms-row.has-image .cms-row__media { grid-column: 1 / span 7; grid-row: 1 / span 2; }
    .cms-row.has-image .cms-row__head { grid-column: 9 / span 4; grid-row: 1; align-self: end; }
    .cms-row.has-image .cms-row__body { grid-column: 9 / span 4; grid-row: 2; align-self: start; }
    .cms-row.has-image.is-flipped .cms-row__media { grid-column: 7 / span 5; }
    .cms-row.has-image.is-flipped .cms-row__head, .cms-row.has-image.is-flipped .cms-row__body { grid-column: 2 / span 4; }
}
</style>
