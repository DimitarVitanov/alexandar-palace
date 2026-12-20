<script setup>
// About: the hotel's story (CMS "history" or classic's text), a cypress band of facts the site
// already states, the local guide (restaurants, nature, culture with map links), a rooms band,
// main facilities and the FAQ. Same props, CMS sections and fallbacks as classic About.vue.
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import Accordion from '../Components/Accordion.vue';
import Heading from '../Components/Heading.vue';
import Icon from '../Components/Icon.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import KeyFigure from '../Components/KeyFigure.vue';
import SectionHead from '../Components/SectionHead.vue';
import TextLink from '../Components/TextLink.vue';
import { indexLabel } from '../lib/format';
import { media } from '../lib/media';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';
import { ABOUT_AMENITIES, ABOUT_FACILITIES, ABOUT_FAQ, ABOUT_HISTORY, V } from '../lib/venues';

const props = defineProps({
    page: Object,
    sections: Object,
    testimonials: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { locale, ml } = useLocale();
const site = useSite();

const hero = computed(() => props.sections?.hero || null);
const history = computed(() => props.sections?.history || null);
const local = computed(() => props.sections?.local_amenities || null);
const facilities = computed(() => props.sections?.facilities || null);
const faq = computed(() => props.sections?.faq || null);

const hotelLabel = { en: 'Alexandar Palace Hotel', mk: 'Хотел Александар Палас', sr: 'Hotel Alexandar Palace', tr: 'Alexandar Palace Otel', sq: 'Hoteli Alexandar Palace' };
const name = computed(() => site.value.site_name || 'Alexandar Palace');

const historyTitle = computed(() => history.value?.title || ml({ en: 'Our History', mk: 'Нашата Историја', sr: 'Naša Istorija', tr: 'Tarihimiz', sq: 'Historia Jonë' }));
const story = computed(() => ABOUT_HISTORY[locale.value] || ABOUT_HISTORY.en);
const historyImages = computed(() => [history.value?.data?.image1 || 'img/about-1.webp', history.value?.data?.image2 || 'img/about-us-two.webp']);

// Facts the site already states: classic About ("3 km from the centre", "next to the city park"),
// Contact distances, the congress capacity and the check-in time from Admin → Settings
const glance = computed(() => [
    { value: ml({ en: '3 km', mk: '3 км', sr: '3 km', tr: '3 km', sq: '3 km' }), label: ml(V.toCentre) },
    { value: ml({ en: '0.1 km', mk: '0,1 км', sr: '0,1 km', tr: '0,1 km', sq: '0,1 km' }), label: t('contact.city_park') },
    { value: '1500', label: t('congress.persons_conferences') },
    site.value.hotel?.checkin_time ? { value: site.value.hotel.checkin_time, label: ml(V.checkInFrom) } : null,
].filter(Boolean));

const localItems = computed(() => local.value?.data?.items || ABOUT_AMENITIES[locale.value] || ABOUT_AMENITIES.en);
const localImages = computed(() => local.value?.data?.images || ['img/about/restaurants.webp', 'img/about/nature.webp', 'img/about/culture.webp']);

const facilityItems = computed(() => facilities.value?.data?.items || ABOUT_FACILITIES[locale.value] || ABOUT_FACILITIES.en);
const faqItems = computed(() => faq.value?.data?.items || ABOUT_FAQ[locale.value] || ABOUT_FAQ.en);

const bandImage = media('img/suites/executive/7.webp', '100vw');
</script>

<template>
    <Layout
        :title="seo?.title || ml({ en: 'About Us', mk: 'За Нас', sr: 'O nama', tr: 'Hakkımızda', sq: 'Rreth Nesh' })"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
    >
        <PageHero
            :src="hero?.image || 'img/about-us-modified.webp'"
            :alt="name"
            :label="hero?.subtitle || ml({ en: 'Luxury Hotel Experience', mk: 'Луксузно Хотелско Искуство', sr: 'Luksuzno Hotelsko Iskustvo', tr: 'Lüks Otel Deneyimi', sq: 'Përvojë Hoteliere Luksoze' })"
            :title="hero?.title || ml({ en: 'About Alexandar Palace', mk: 'За Александар Палас', sr: 'O Alexandar Palace', tr: 'Alexandar Palace Hakkında', sq: 'Rreth Alexandar Palace' })"
            size="tall"
            position="46% 62%"
        >
            <template #aside>
                <a href="#story" class="a-scroll-cue a-label about-cue">
                    <span class="a-scroll-cue__line" aria-hidden="true"></span>
                    {{ ml(S.discover) }}
                </a>
            </template>
        </PageHero>

        <!-- Our history -->
        <section id="story" class="a-section a-tone-paper about-story" aria-labelledby="story-title">
            <div class="a-wrap a-grid about-story__grid">
                <p v-reveal class="a-label a-col about-story__label" style="--W: 3">{{ history?.subtitle || ml(hotelLabel) }}</p>
                <Heading id="story-title" class="a-col about-story__title" style="--S: 4; --W: 9" size="h1" :text="historyTitle" />

                <p v-if="!history?.content" v-reveal class="a-col about-story__lead" style="--S: 4; --W: 8">{{ story.lead }}</p>

                <div class="a-col about-story__media">
                    <ImageFrame :src="historyImages[0]" :alt="`${name} — ${historyTitle}`" ratio="4/3" position="40% 50%" sizes="(min-width: 900px) 56vw, 100vw" parallax />
                    <ImageFrame class="about-story__inset" :src="historyImages[1]" :alt="name" ratio="3/4" sizes="(min-width: 900px) 22vw, 56vw" />
                </div>
                <div class="a-col about-story__text">
                    <div v-if="history?.content" v-reveal class="a-prose" v-html="history.content"></div>
                    <div v-else v-reveal class="a-prose a-muted">
                        <p v-for="(paragraph, i) in story.body" :key="i">{{ paragraph }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- At a glance -->
        <section class="a-section a-section--tight a-tone-cypress about-glance" aria-labelledby="glance-title">
            <div class="a-wrap">
                <h2 id="glance-title" v-reveal class="a-label">{{ ml(V.atAGlance) }} · {{ name }}</h2>
                <ul v-reveal:stagger class="about-glance__list">
                    <li v-for="item in glance" :key="item.label"><KeyFigure :value="item.value" :label="item.label" /></li>
                </ul>
            </div>
        </section>

        <!-- Local amenities -->
        <section class="a-section a-tone-stone about-local" aria-labelledby="local-title">
            <div class="a-wrap a-grid">
                <div class="a-col about-local__head">
                    <SectionHead
                        :label="local?.subtitle || ml(hotelLabel)"
                        :title="local?.title || ml({ en: 'Local Amenities', mk: 'Локални Погодности', sr: 'Lokalne Pogodnosti', tr: 'Yerel Olanaklar', sq: 'Lehtësi Lokale' })"
                        heading-id="local-title"
                    />
                    <div v-if="local?.content" v-reveal="120" class="a-prose a-muted about-local__intro" v-html="local.content"></div>
                    <p v-else v-reveal="120" class="a-muted about-local__intro">{{ t('about.local_amenities_text') }}</p>
                </div>

                <ol class="a-col about-local__list">
                    <li v-for="(item, i) in localItems" :key="i" class="about-local__item" :class="{ 'is-portrait': i % 3 === 1 }">
                        <ImageFrame
                            v-if="localImages[i]"
                            class="about-local__media"
                            :src="localImages[i]"
                            :alt="item.title"
                            :ratio="i % 3 === 1 ? '4/5' : '3/2'"
                            :sizes="i % 3 === 1 ? '(min-width: 900px) 30vw, 100vw' : '(min-width: 900px) 52vw, 100vw'"
                        />
                        <div class="about-local__body">
                            <p v-reveal class="a-index">{{ indexLabel(i + 1) }}</p>
                            <h3 v-reveal class="a-h3">{{ item.title }}</h3>
                            <p v-reveal="100" class="a-muted about-local__desc">{{ item.description }}</p>
                            <ul v-if="item.links?.length" v-reveal="160" class="about-local__links">
                                <li v-for="link in item.links" :key="link.url">
                                    <a :href="link.url" target="_blank" rel="noopener" class="a-link a-link--plain">
                                        <Icon name="pin" /><span>{{ link.name }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <!-- Rooms band -->
        <section class="about-band" aria-labelledby="band-title">
            <div class="about-band__media a-parallax" aria-hidden="true">
                <div class="a-frame__layer">
                    <img v-defer v-bind="bandImage" alt="" loading="lazy" decoding="async" width="1600" height="1067">
                </div>
            </div>
            <div class="a-wrap about-band__content">
                <p v-reveal class="a-label about-band__label">{{ t('home.rooms_small') }}</p>
                <Heading id="band-title" size="h1" :text="t('home.rooms_title')" />
                <div v-reveal="200"><TextLink href="/rooms">{{ t('home.view_all_rooms') }}</TextLink></div>
            </div>
        </section>

        <!-- Main facilities + FAQ -->
        <section class="a-section a-tone-paper about-fac" aria-labelledby="fac-title">
            <div class="a-wrap">
                <SectionHead
                    :label="facilities?.subtitle || ml(hotelLabel)"
                    :title="facilities?.title || ml({ en: 'Main Facilities', mk: 'Главни Капацитети', sr: 'Glavni Sadržaji', tr: 'Ana Olanaklar', sq: 'Lehtësitë Kryesore' })"
                    heading-id="fac-title"
                />
                <ul v-reveal:stagger class="about-fac__list">
                    <li v-for="(item, i) in facilityItems" :key="i" class="about-fac__item">
                        <span class="a-num about-fac__num" aria-hidden="true">{{ indexLabel(i + 1) }}</span>
                        <h3 class="a-h4">{{ item.title }}</h3>
                        <p class="a-muted a-small">{{ item.description }}</p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="a-section a-section--flush-top a-tone-paper about-faq" aria-labelledby="faq-title">
            <div class="a-wrap a-grid about-faq__grid">
                <div class="a-col about-faq__head">
                    <SectionHead
                        :label="faq?.subtitle || ml({ en: 'Alexandar Palace Hotel FAQ', mk: 'Александар Палас Хотел', sr: 'Alexandar Palace Hotel FAQ', tr: 'Alexandar Palace Otel SSS', sq: 'Pyetjet e Shpeshta të Hotelit Alexandar Palace' })"
                        :title="faq?.title || ml({ en: 'Frequently Asked Questions', mk: 'Често Поставувани Прашања', sr: 'Često Postavljana Pitanja', tr: 'Sıkça Sorulan Sorular', sq: 'Pyetjet e Bëra Shpesh' })"
                        size="h3"
                        heading-id="faq-title"
                    />
                    <div v-if="faq?.content" v-reveal class="a-prose a-muted" v-html="faq.content"></div>
                    <p v-else v-reveal class="a-muted">{{ ml({ en: "Can't find your question in the list? Let us know your questions.", mk: 'Не го најдовте вашето прашање? Контактирајте нè.', sr: 'Ne pronalazite svoje pitanje na listi? Javite nam vaša pitanja.', tr: 'Sorunuzu listede bulamadınız mı? Sorularınızı bize iletin.', sq: 'Nuk e gjetët pyetjen tuaj në listë? Na tregoni pyetjet tuaja.' }) }}</p>
                    <div v-reveal="120"><TextLink href="/contacts">{{ ml({ en: 'Contact Us', mk: 'Контактирајте нè', sr: 'Kontaktirajte Nas', tr: 'Bizimle İletişime Geçin', sq: 'Na Kontaktoni' }) }}</TextLink></div>
                </div>
                <div class="a-col about-faq__list">
                    <Accordion :items="faqItems" />
                </div>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
@media (max-width: 899px) {
    .about-cue { display: none; }
}

/* Story */
.about-story__grid { row-gap: 28px; }
.about-story__label { padding-top: .9em; }
.about-story__lead {
    font-family: var(--a-serif);
    font-stretch: var(--a-wdth);
    font-weight: 300;
    font-size: clamp(1.375rem, 1.1rem + 1.15vw, 2.25rem);
    line-height: 1.3;
    letter-spacing: -.005em;
    text-wrap: pretty;
}
.about-story__media { margin-top: 20px; }
.about-story__media { position: relative; }
.about-story__text { display: grid; gap: 40px; align-content: start; }
.about-story__inset { position: relative; z-index: 1; width: 56%; margin: -22% 0 0 auto; border: 8px solid var(--a-paper); background: var(--a-paper); }
@media (min-width: 900px) {
    .about-story__grid { row-gap: 0; }
    .about-story__lead { margin-top: clamp(36px, 3.5vw, 56px); }
    .about-story__media { grid-column: 1 / span 7; margin-top: clamp(72px, 8vw, 140px); }
    .about-story__text { grid-column: 9 / span 4; margin-top: clamp(72px, 8vw, 140px); padding-top: 4%; }
    .about-story__inset { width: 36%; margin: -18% 7% 0 auto; border-width: 12px; }
}

/* At a glance */
.about-glance__list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 48px var(--a-gap); margin-top: clamp(32px, 4vw, 56px); }
.about-glance__list :deep(.a-figure__value) { font-size: clamp(2.75rem, 1.9rem + 4vw, 6.25rem); }
@media (min-width: 900px) {
    .about-glance__list { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}

/* Local amenities */
.about-local .a-grid { row-gap: 56px; }
.about-local__head { display: grid; gap: 28px; align-content: start; }
.about-local__intro { max-width: 30em; }
.about-local__list { display: grid; gap: clamp(64px, 8vw, 128px); }
.about-local__item { display: grid; gap: 28px; }
.about-local__body { display: grid; gap: 14px; justify-items: start; }
.about-local__desc { max-width: 34em; }
.about-local__links { display: flex; flex-wrap: wrap; gap: 4px 28px; margin-top: 6px; }
.about-local__links .a-link { color: var(--a-accent); }
@media (min-width: 900px) {
    .about-local__head { grid-column: 1 / span 4; position: sticky; top: calc(var(--a-header-h) + 40px); align-self: start; }
    .about-local__list { grid-column: 6 / span 7; }
    .about-local__item:not(.is-portrait) .about-local__body { grid-template-columns: 4em minmax(0, 1fr); column-gap: 0; }
    .about-local__item:not(.is-portrait) .about-local__body > :not(.a-index) { grid-column: 2; }
    .about-local__item:not(.is-portrait) .about-local__body > .a-index { grid-row: 1; padding-top: .7em; }
    .about-local__item.is-portrait { grid-template-columns: minmax(0, 3fr) minmax(0, 4fr); column-gap: var(--a-gap); align-items: end; }
    .about-local__item.is-portrait .about-local__media { grid-column: 2; grid-row: 1; }
    .about-local__item.is-portrait .about-local__body { grid-column: 1; grid-row: 1; padding-bottom: 8px; }
}

/* Rooms band */
.about-band { position: relative; isolation: isolate; overflow: hidden; min-height: 520px; height: 82vh; height: 82svh; display: flex; align-items: flex-end; color: var(--a-paper); background: var(--a-cypress); }
.about-band__media { position: absolute; inset: 0; z-index: -2; overflow: hidden; }
.about-band__media img { width: 100%; height: 100%; object-fit: cover; }
.about-band::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(to top, rgba(18, 17, 14, .6), rgba(18, 17, 14, .06) 60%); }
.about-band__content { padding-bottom: clamp(48px, 6vw, 112px); display: grid; gap: 20px; justify-items: start; }
.about-band__label { color: rgba(245, 241, 234, .85); }
.about-band .a-link { color: var(--a-paper); margin-top: 8px; }

/* Facilities */
.about-fac { padding-bottom: calc(var(--a-section) * .45); }
.about-fac__list { display: grid; gap: 0 var(--a-gap); margin-top: clamp(40px, 5vw, 80px); }
.about-fac__item { display: grid; grid-template-columns: 3.2em minmax(0, 1fr); gap: 8px 0; align-content: start; padding: 22px 0 28px; border-top: 1px solid var(--a-rule-strong); }
.about-fac__item > :not(.about-fac__num) { grid-column: 2; }
.about-fac__num { grid-row: 1 / span 2; font-size: 1.375rem; line-height: 1.1; color: var(--a-accent); }
@media (min-width: 640px) {
    .about-fac__item { grid-template-columns: minmax(0, 1fr); gap: 12px; padding: 26px 0 36px; }
    .about-fac__item > :not(.about-fac__num) { grid-column: 1; }
    .about-fac__num { grid-row: auto; font-size: 1.75rem; line-height: 1; margin-bottom: 18px; }
}
@media (min-width: 640px) { .about-fac__list { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 1100px) { .about-fac__list { grid-template-columns: repeat(4, minmax(0, 1fr)); } }

/* FAQ */
.about-faq__grid { row-gap: 48px; padding-top: calc(var(--a-section) * .55); }
.about-faq__head { display: grid; gap: 24px; align-content: start; justify-items: start; }
@media (min-width: 900px) {
    .about-faq__head { grid-column: 1 / span 4; }
    .about-faq__list { grid-column: 6 / span 7; }
}
</style>
