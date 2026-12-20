<script setup>
// About: the hotel's story (CMS "history" or classic's text), a cypress band of facts the site
// already states, the local guide (restaurants, nature, culture with map links), a rooms band,
// main facilities and the FAQ. Same props, CMS sections and fallbacks as classic About.vue.
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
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
import { media } from '../lib/media';
import { vReveal } from '../lib/motion';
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
const page = usePage();

const hero = computed(() => props.sections?.hero || null);
const history = computed(() => props.sections?.history || null);
const local = computed(() => props.sections?.local_amenities || null);
const facilities = computed(() => props.sections?.facilities || null);
const faq = computed(() => props.sections?.faq || null);

const name = computed(() => site.value.site_name || 'Alexandar Palace');

// Display copy is Design A's own (the CMS texts stay as body copy)
const copy = {
    label: { en: 'About the hotel', mk: 'За хотелот', sr: 'O hotelu', tr: 'Otel hakkında', sq: 'Rreth hotelit' },
    title: { en: 'By the park, on the banks of the Vardar.', mk: 'Покрај паркот, на брегот на Вардар.', sr: 'Pored parka, na obali Vardara.', tr: 'Parkın yanında, Vardar kıyısında.', sq: 'Pranë parkut, në brigjet e Vardarit.' },
    heroAlt: { en: 'The hotel seen across the lawn, with the mountains behind', mk: 'Хотелот гледан преку тревникот, со планините зад него', sr: 'Hotel viđen preko travnjaka, s planinama iza', tr: 'Çimenlerin ötesinden otel ve arkasındaki dağlar', sq: 'Hoteli parë përtej lëndinës, me malet pas' },
    story: { en: 'Our story', mk: 'Нашата приказна', sr: 'Naša priča', tr: 'Hikâyemiz', sq: 'Historia jonë' },
    lead: {
        en: 'Aleksandar Palace stands on the right bank of the Vardar, beside the city park and three kilometres from the centre of Skopje: close to the life of the city, with a calm of its own.',
        mk: 'Александар Палас се наоѓа на десниот брег на Вардар, до градскиот парк и на три километри од центарот на Скопје: блиску до животот на градот, а со свој мир.',
        sr: 'Aleksandar Palas se nalazi na desnoj obali Vardara, pored gradskog parka i tri kilometra od centra Skoplja: blizu gradskog života, a sa sopstvenim mirom.',
        tr: 'Aleksandar Palace, Vardar’ın sağ kıyısında, şehir parkının yanında ve Üsküp merkezine üç kilometre uzaklıkta yer alır: şehrin hayatına yakın, kendine ait bir sükûnetle.',
        sq: 'Aleksandar Palace ndodhet në bregun e djathtë të Vardarit, pranë parkut të qytetit dhe tre kilometra nga qendra e Shkupit: afër jetës së qytetit, me qetësinë e vet.',
    },
    local: { en: 'Skopje, close by', mk: 'Скопје, во близина', sr: 'Skoplje, u blizini', tr: 'Yakınınızdaki Üsküp', sq: 'Shkupi, pranë jush' },
    localIntro: {
        en: 'Restaurants, mountains and old streets within easy reach: a few of the places we send our guests, with directions.',
        mk: 'Ресторани, планини и стари улици на дофат: неколку места што им ги препорачуваме на нашите гости, со упатства до нив.',
        sr: 'Restorani, planine i stare ulice nadohvat ruke: nekoliko mesta koja preporučujemo našim gostima, s uputstvima.',
        tr: 'Restoranlar, dağlar ve eski sokaklar elinizin altında: misafirlerimize önerdiğimiz birkaç yer ve yol tarifleri.',
        sq: 'Restorante, male dhe rrugë të vjetra në afërsi: disa vende që ua rekomandojmë mysafirëve tanë, me udhëzime.',
    },
    facilities: { en: 'With every stay', mk: 'Со секој престој', sr: 'Uz svaki boravak', tr: 'Her konaklamada', sq: 'Me çdo qëndrim' },
    faq: { en: 'Questions & answers', mk: 'Прашања и одговори', sr: 'Pitanja i odgovori', tr: 'Sorular ve yanıtlar', sq: 'Pyetje dhe përgjigje' },
};

const historyTitle = computed(() => ml(copy.story));
const story = computed(() => ABOUT_HISTORY[locale.value] || ABOUT_HISTORY.en);
// Rooms band: the real size range of the room types
const roomRange = computed(() => {
    const sizes = (page.props.rooms || []).map((room) => Number(room.square_meters)).filter((n) => n > 0);
    if (sizes.length < 2) return '';
    return `${Math.min(...sizes)}–${Math.max(...sizes)} m²`;
});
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
            :alt="ml(copy.heroAlt)"
            :label="ml(copy.label)"
            :title="ml(copy.title)"
            size="tall"
            position="46% 62%"
        />

        <!-- Our history -->
        <section id="story" class="a-section a-tone-paper about-story" aria-labelledby="story-title">
            <div class="a-wrap a-grid about-story__grid">
                <Heading id="story-title" class="a-col about-story__title" style="--W: 3" size="h3" :text="historyTitle" />
                <p v-reveal class="a-col about-story__lead" style="--S: 4; --W: 9">{{ ml(copy.lead) }}</p>

                <div class="a-col about-story__media">
                    <ImageFrame :src="historyImages[0]" :alt="`${name} — ${historyTitle}`" ratio="4/3" position="40% 50%" sizes="(min-width: 900px) 56vw, 100vw" parallax />
                    <ImageFrame class="about-story__inset" :src="historyImages[1]" :alt="name" ratio="3/4" sizes="(min-width: 900px) 22vw, 56vw" />
                </div>
                <div class="a-col about-story__text">
                    <div v-if="history?.content" v-reveal class="a-prose" v-html="history.content"></div>
                    <div v-else v-reveal class="a-prose a-muted">
                        <p v-for="(paragraph, i) in story.body.slice(0, 2)" :key="i">{{ paragraph }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- At a glance -->
        <section class="a-section a-section--tight a-tone-cypress about-glance" aria-labelledby="glance-title">
            <div class="a-wrap">
                <h2 id="glance-title" v-reveal class="a-label">{{ ml(V.atAGlance) }}</h2>
                <ul v-reveal:stagger class="about-glance__list">
                    <li v-for="item in glance" :key="item.label"><KeyFigure :value="item.value" :label="item.label" /></li>
                </ul>
            </div>
        </section>

        <!-- Local amenities -->
        <section class="a-section a-tone-stone about-local" aria-labelledby="local-title">
            <div class="a-wrap a-grid">
                <div class="a-col about-local__head">
                    <SectionHead :title="ml(copy.local)" heading-id="local-title" />
                    <p v-reveal="120" class="a-muted about-local__intro">{{ ml(copy.localIntro) }}</p>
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
                <p v-if="roomRange" v-reveal class="a-label about-band__label">{{ roomRange }}</p>
                <Heading id="band-title" size="h1" :text="t('home.rooms_title')" />
                <div v-reveal="200"><TextLink href="/rooms">{{ t('home.view_all_rooms') }}</TextLink></div>
            </div>
        </section>

        <!-- Main facilities + FAQ -->
        <section class="a-section a-tone-paper about-fac" aria-labelledby="fac-title">
            <div class="a-wrap">
                <SectionHead :title="ml(copy.facilities)" heading-id="fac-title" />
                <ul v-reveal:stagger class="about-fac__list">
                    <li v-for="(item, i) in facilityItems" :key="i" class="about-fac__item">
                        <h3 class="a-h4">{{ item.title }}</h3>
                        <p class="a-muted a-small">{{ item.description }}</p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="a-section a-section--flush-top a-tone-paper about-faq" aria-labelledby="faq-title">
            <div class="a-wrap a-grid about-faq__grid">
                <div class="a-col about-faq__head">
                    <SectionHead :title="ml(copy.faq)" size="h3" heading-id="faq-title" />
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

/* Story */
.about-story__grid { row-gap: 28px; }
.about-story__title { padding-top: .5em; }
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
    .about-story__lead { margin-top: 0; }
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
.about-fac__item { display: grid; gap: 10px; align-content: start; padding: 22px 0 28px; border-top: 1px solid var(--a-rule-strong); }
@media (min-width: 640px) { .about-fac__item { padding: 26px 24px 36px 0; } }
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
