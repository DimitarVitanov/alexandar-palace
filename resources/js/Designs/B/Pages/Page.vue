<script setup>
// Generic CMS page (privacy policy, terms, …) · full-screen hero (config/designs.php → b.heroes.Page),
// the page's rich text in a reading column, its sections (half-bleed rows when they have a real
// photo, text blocks otherwise), and a short "questions?" call to reception.
import { computed } from 'vue';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import MediaRow from '../Components/MediaRow.vue';
import Button from '../Components/Button.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';
import { LIBRARY, isPlaceholder, localized } from '../media';

const props = defineProps({
    page: { type: Object, default: () => ({}) },
    sections: { type: [Object, Array], default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const heroImg = useHero();
const { t, ml, locale, s, site, siteName } = useB();

const title = computed(() => localized(props.page?.title, locale.value));
const cleanHtml = (html) => String(html || '').replace(/<img\b[^>]*\bsrc=["']([^"']*)["'][^>]*>/gi, (tag, src) => (isPlaceholder(src) ? '' : tag));
const content = computed(() => cleanHtml(localized(props.page?.content, locale.value)));

const blocks = computed(() => {
    const list = Array.isArray(props.sections) ? props.sections : Object.values(props.sections || {});
    return list
        .filter((section) => section && section.is_active !== false)
        .sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0))
        .map((section) => ({
            id: section.id ?? section.key,
            title: localized(section.title, locale.value),
            subtitle: localized(section.subtitle, locale.value),
            content: cleanHtml(localized(section.content, locale.value)),
            image: isPlaceholder(section.image) ? '' : section.image,
        }))
        .filter((block) => block.title || block.content);
});

const copy = computed(() => ({
    heroAlt: ml(LIBRARY.find((p) => p.src === 'img/library/bedroom-light.webp')?.alt || {}),
    questions: ml({ en: 'Any questions?', mk: 'Имате прашања?', sr: 'Imate pitanja?', tr: 'Sorunuz mu var?', sq: 'Keni pyetje?' }),
    questionsText: ml({ en: 'Write to us or call the reception, open around the clock.', mk: 'Пишете ни или јавете се на рецепцијата, која работи деноноќно.', sr: 'Pišite nam ili pozovite recepciju, koja radi non-stop.', tr: 'Bize yazın ya da 24 saat açık resepsiyonu arayın.', sq: 'Na shkruani ose telefononi recepsionin, të hapur gjatë gjithë kohës.' }),
}));
</script>

<template>
    <Layout
        :title="seo?.title" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
    >
        <PageHero :image="heroImg(asset('img/library/bedroom-light.webp'))" :alt="copy.heroAlt" :label="siteName" :title="title || siteName"
                  size="tall" position="50% 50%" mobile-position="62% 50%" />

        <section v-if="content" class="b-section" :aria-label="title">
            <div v-reveal class="b-container b-container--narrow b-prose b-pageprose b-reveal" v-html="content"></div>
        </section>

        <template v-if="blocks.length">
            <section class="b-section b-pageblocks" :class="{ 'b-section--top-0': content }" :aria-label="title">
                <template v-for="(block, i) in blocks" :key="block.id">
                    <MediaRow v-if="block.image" :src="block.image" :alt="block.title" :flip="i % 2 === 1">
                        <p v-if="block.subtitle" class="b-label">{{ block.subtitle }}</p>
                        <h2 v-if="block.title" class="b-h2">{{ block.title }}</h2>
                        <span class="b-rule" aria-hidden="true"></span>
                        <div class="b-prose" v-html="block.content"></div>
                    </MediaRow>
                    <div v-else class="b-container b-container--narrow b-pageblock">
                        <SectionTitle v-if="block.title" :label="block.subtitle" :title="block.title" />
                        <div v-reveal class="b-prose b-reveal" v-html="block.content"></div>
                    </div>
                </template>
            </section>
        </template>

        <section class="b-section b-section--coal b-center" aria-labelledby="b-page-questions">
            <div class="b-container b-container--narrow">
                <SectionTitle id="b-page-questions" :label="s.reception247" :title="copy.questions" :text="copy.questionsText" align="center" />
                <div v-reveal="{ delay: 200 }" class="b-actions b-actions--center b-reveal" style="margin-top: 40px">
                    <Button href="/contacts" variant="sand">{{ t('nav.contact') }}</Button>
                    <Button v-if="site.contact?.phone" :href="site.contact.phone_href" variant="link">{{ site.contact.phone }}</Button>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* ───────────── Generic page (design B) ───────────── */
.b-site .b-pageprose {
    font-size: 17px;
    line-height: 1.85;
}
.b-site .b-pageprose :where(h2) {
    margin-top: 2.2em;
    padding-top: 1.4em;
    border-top: 1px solid var(--b-line);
    font-size: clamp(20px, 1.8vw, 26px);
    font-weight: 300;
    letter-spacing: 0.14em;
}
.b-site .b-pageprose :where(h3) {
    margin-top: 1.8em;
    font-size: 13px;
    font-weight: 450;
    letter-spacing: 0.26em;
    color: var(--b-sand);
}
.b-site .b-pageprose > :first-child {
    margin-top: 0;
    padding-top: 0;
    border-top: 0;
}
.b-site .b-pageprose :where(img) {
    width: 100%;
    height: auto;
}
.b-site .b-pageblock + .b-pageblock,
.b-site .b-pageblocks .b-roomrow + .b-pageblock,
.b-site .b-pageblock + .b-roomrow {
    margin-top: clamp(72px, 8vw, 128px);
}
.b-site .b-pageblock .b-prose {
    margin-top: 8px;
}
</style>
