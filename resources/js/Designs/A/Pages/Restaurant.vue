<script setup>
// Restaurant À La Carte. There are no photographs of the room itself, so the page is type-led:
// a title page with one small still life (the preloaded hero image), a statement, opening hours
// and reservation phones from Admin → Settings, the menu of the day and the next venue.
// The à la carte menu stays hidden, exactly like classic (showMenu = false there), so
// `menuCategories` is accepted but not rendered.
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useHero } from '@/composables/useResponsiveImage';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import Heading from '../Components/Heading.vue';
import Icon from '../Components/Icon.vue';
import TextLink from '../Components/TextLink.vue';
import VenueNext from '../Components/VenueNext.vue';
import { media } from '../lib/media';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';
import { V } from '../lib/venues';

defineProps({
    page: Object,
    sections: Object,
    menuCategories: Array,
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();
const inertia = usePage();
const hero = useHero();

const pageTitle = () => ml({ en: 'Restaurant À La Carte', mk: 'Ресторан À La Carte', sr: 'Restoran À La Carte', tr: 'À La Carte Restoran', sq: 'Restorant À La Carte' });

// The server preloads this image (App\Support\HeroImage); reuse exactly its src/srcset
const heroImg = computed(() => (inertia.props.lcp ? hero('img/restaurant/restaurant_hero.webp') : { ...media('img/restaurant/restaurant_hero.webp', '100vw'), fetchpriority: 'high' }));

const copy = {
    label: { en: 'Dining at the hotel', mk: 'Ресторан во хотелот', sr: 'Restoran u hotelu', tr: 'Otelde yemek', sq: 'Ushqimi në hotel' },
    lead: { en: 'From breakfast to a late dinner.', mk: 'Од појадок до доцна вечера.', sr: 'Od doručka do kasne večere.', tr: 'Kahvaltıdan geç akşam yemeğine.', sq: 'Nga mëngjesi deri në darkën e vonë.' },
    alt: { en: 'Cheese, figs and red wine on a wooden board', mk: 'Сирења, смокви и црвено вино на дрвена даска', sr: 'Sirevi, smokve i crno vino na drvenoj dasci', tr: 'Ahşap tahta üzerinde peynir, incir ve kırmızı şarap', sq: 'Djathë, fiq dhe verë e kuqe mbi një dërrasë druri' },
    statement: {
        en: 'Traditional Macedonian recipes and contemporary dishes, made with local produce: an easy breakfast, a business lunch or a long dinner.',
        mk: 'Традиционални македонски рецепти и современи јадења, подготвени со локални намирници: лежерен појадок, деловен ручек или долга вечера.',
        sr: 'Tradicionalni makedonski recepti i savremena jela, pripremljena od lokalnih namirnica: opušten doručak, poslovni ručak ili duga večera.',
        tr: 'Yerel malzemelerle hazırlanan geleneksel Makedon tarifleri ve çağdaş yemekler: keyifli bir kahvaltı, bir iş yemeği ya da uzun bir akşam yemeği.',
        sq: 'Receta tradicionale maqedonase dhe pjata bashkëkohore, të gatuara me produkte vendase: një mëngjes i qetë, një drekë pune ose një darkë e gjatë.',
    },
    dayTitle: { en: 'Menu of the day', mk: 'Мени на денот', sr: 'Meni dana', tr: 'Günün menüsü', sq: 'Menuja e ditës' },
    dayText: {
        en: 'A short menu that changes every day: a few starters, main dishes and desserts from the kitchen.',
        mk: 'Кратко мени што се менува секој ден: неколку предјадења, главни јадења и десерти од кујната.',
        sr: 'Kratak meni koji se menja svakog dana: nekoliko predjela, glavnih jela i deserta iz kuhinje.',
        tr: 'Her gün değişen kısa bir menü: mutfaktan birkaç başlangıç, ana yemek ve tatlı.',
        sq: 'Një menu e shkurtër që ndryshon çdo ditë: disa antipasta, pjata kryesore dhe ëmbëlsira nga kuzhina.',
    },
    dayLink: { en: 'Today’s menu', mk: 'Денешното мени', sr: 'Današnji meni', tr: 'Bugünün menüsü', sq: 'Menuja e sotme' },
};

const hours = computed(() => [
    { label: ml({ en: 'Breakfast', mk: 'Појадок', sr: 'Doručak', tr: 'Kahvaltı', sq: 'Mëngjesi' }), value: site.value.hours?.breakfast || '06:30 – 10:00' },
    site.value.hours?.restaurant ? { label: ml(V.restaurant), value: site.value.hours.restaurant } : null,
    { label: ml(V.kitchen), value: site.value.hours?.kitchen_closes || '23:00' },
].filter(Boolean));
const phones = computed(() => site.value.contact?.restaurant_phones || []);
</script>

<template>
    <Layout
        :title="seo?.title || pageTitle()"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
        solid-header
    >
        <!-- Title page -->
        <section class="a-tone-paper rest-hero" aria-labelledby="rest-title">
            <div class="a-wrap a-grid rest-hero__grid">
                <div class="rest-hero__text">
                    <p class="a-label">{{ ml(copy.label) }}</p>
                    <Heading id="rest-title" as="h1" size="display" class="rest-hero__title" :text="pageTitle()" reveal="load" />
                    <p class="a-lead rest-hero__lead">{{ ml(copy.lead) }}</p>
                </div>
                <figure class="rest-hero__media">
                    <img v-bind="heroImg" :alt="ml(copy.alt)" width="1600" height="1000">
                </figure>
            </div>
        </section>

        <!-- Statement -->
        <section class="a-section a-tone-paper rest-intro" :aria-label="pageTitle()">
            <div class="a-wrap">
                <p v-reveal class="rest-intro__text">{{ ml(copy.statement) }}</p>
            </div>
        </section>

        <!-- Hours & reservations -->
        <section class="a-section a-tone-cypress rest-hours" aria-labelledby="rest-hours-title">
            <div class="a-wrap a-grid">
                <div class="a-col rest-hours__head">
                    <Heading id="rest-hours-title" :text="ml(V.hoursAndTables)" />
                </div>
                <div class="a-col rest-hours__body">
                    <dl v-reveal:stagger class="rest-hours__list">
                        <div v-for="row in hours" :key="row.label" class="rest-hours__row">
                            <dt>{{ row.label }}</dt>
                            <dd class="a-num">{{ row.value }}</dd>
                        </div>
                    </dl>
                    <div v-if="phones.length" v-reveal="160" class="rest-hours__phones">
                        <p class="a-label">{{ ml(S.reservations) }}</p>
                        <a v-for="phone in phones" :key="phone.href" :href="phone.href" class="rest-hours__phone">
                            <Icon name="phone" /><span>{{ phone.number }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Menu of the day -->
        <section class="a-section a-tone-paper rest-day" aria-labelledby="rest-day-title">
            <div class="a-wrap a-grid">
                <div class="a-col rest-day__head">
                    <Heading id="rest-day-title" :text="ml(copy.dayTitle)" />
                </div>
                <div class="a-col rest-day__body">
                    <p v-reveal class="a-muted">{{ ml(copy.dayText) }}</p>
                    <div v-reveal="120"><TextLink href="/restaurant-menu">{{ ml(copy.dayLink) }}</TextLink></div>
                </div>
            </div>
        </section>

        <VenueNext
            href="/tennis-restaurant"
            :title="t('nav.tennis_restaurant')"
            :text="ml({ en: 'Coffee, cocktails and long afternoons on the terrace beside the tennis courts.', mk: 'Кафе, коктели и долги попладниња на терасата покрај тениските терени.', sr: 'Kafa, kokteli i duga popodneva na terasi pored teniskih terena.', tr: 'Tenis kortlarının yanındaki terasta kahve, kokteyller ve uzun öğleden sonralar.', sq: 'Kafe, koktej dhe pasdite të gjata në tarracën pranë fushave të tenisit.' })"
            image="img/library/terrace-cocktail.webp"
            position="50% 62%"
        />
    </Layout>
</template>

<style scoped>
/* Title page */
.rest-hero { padding-top: calc(var(--a-header-h) + clamp(48px, 7vw, 120px)); padding-bottom: clamp(48px, 6vw, 96px); }
.rest-hero__grid { row-gap: 40px; align-items: end; }
.rest-hero__text, .rest-hero__media { grid-column: 1 / -1; min-width: 0; }
.rest-hero__text { display: grid; gap: 24px; justify-items: start; }
.rest-hero__title { max-width: 8em; }
.rest-hero__lead { color: var(--a-fg-muted); }
.rest-hero__media { margin: 0; aspect-ratio: 4 / 5; overflow: hidden; background: var(--a-placeholder); }
.rest-hero__media img { width: 100%; height: 100%; object-fit: cover; object-position: 66% 50%; animation: a-hero-settle 2.4s var(--a-ease) both; }
@media (max-width: 899px) {
    .rest-hero__media { aspect-ratio: 3 / 2; }
}
@media (min-width: 900px) {
    .rest-hero__text { grid-column: 1 / span 7; padding-bottom: 8px; }
    .rest-hero__media { grid-column: 9 / span 4; }
}

/* Statement */
.rest-intro { padding-top: clamp(40px, 5vw, 96px); }
.rest-intro__text {
    max-width: 22em;
    font-family: var(--a-serif);
    font-stretch: var(--a-wdth);
    font-weight: 300;
    font-size: clamp(1.625rem, 1.05rem + 2.25vw, 3.125rem);
    line-height: 1.2;
    letter-spacing: -.012em;
    text-wrap: pretty;
}
@media (min-width: 900px) {
    .rest-intro__text { margin-left: calc((100% - 11 * var(--a-gap)) / 12 * 3 + var(--a-gap) * 3); }
}

/* Hours */
.rest-hours .a-grid { row-gap: 48px; }
.rest-hours__head { display: grid; gap: 18px; align-content: start; }
.rest-hours__body { display: grid; gap: 48px; }
.rest-hours__list { border-top: 1px solid var(--a-rule-strong); }
.rest-hours__row { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; padding: 20px 0 18px; border-bottom: 1px solid var(--a-rule); }
.rest-hours__row dt { color: var(--a-fg-muted); }
.rest-hours__row dd { font-size: clamp(1.5rem, 1.15rem + 1.5vw, 2.5rem); line-height: 1.05; white-space: nowrap; }
.rest-hours__phones { display: grid; gap: 10px; justify-items: start; }
.rest-hours__phones .a-label { margin-bottom: 6px; }
.rest-hours__phone { display: inline-flex; align-items: center; gap: 14px; color: var(--a-fg); font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: clamp(1.5rem, 1.2rem + 1.2vw, 2.25rem); line-height: 1.2; }
.rest-hours__phone .a-icon { width: 20px; height: 20px; color: var(--a-accent); }
.rest-hours__phone span { background: linear-gradient(currentColor, currentColor) 0 100% / 0 1px no-repeat; transition: background-size .8s var(--a-ease); }
.rest-hours__phone:hover span { background-size: 100% 1px; }
@media (min-width: 900px) {
    .rest-hours__head { grid-column: 1 / span 5; }
    .rest-hours__body { grid-column: 7 / span 6; }
    .rest-hours__phones { grid-template-columns: auto auto; column-gap: 48px; }
    .rest-hours__phones .a-label { grid-column: 1 / -1; }
}

/* Menu of the day */
.rest-day .a-grid { row-gap: 24px; }
.rest-day__body { display: grid; gap: 24px; justify-items: start; align-content: end; }
.rest-day__body p { max-width: 30em; }
@media (min-width: 900px) {
    .rest-day__head { grid-column: 1 / span 6; }
    .rest-day__body { grid-column: 7 / span 5; }
}
</style>
