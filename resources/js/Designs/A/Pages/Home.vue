<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import SectionHead from '../Components/SectionHead.vue';
import Heading from '../Components/Heading.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import RoomCard from '../Components/RoomCard.vue';
import Rail from '../Components/Rail.vue';
import TextLink from '../Components/TextLink.vue';
import BookingPanel from '../Components/BookingPanel.vue';
import { dms, indexLabel, plainText } from '../lib/format';
import { media } from '../lib/media';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';

const props = defineProps({
    page: Object,
    sections: Object,
    rooms: { type: Array, default: () => [] },
    news: Array,
    testimonials: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
    lcp: Object,
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();

const hero = computed(() => props.sections?.hero || null);
const about = computed(() => props.sections?.about || null);
const band = computed(() => props.sections?.video_parallax || null);
const facilities = computed(() => props.sections?.facilities || null);
const facilityItems = computed(() => (Array.isArray(facilities.value?.data) ? facilities.value.data.filter((f) => f?.title) : []));

const heroVideo = computed(() => {
    const path = hero.value?.video || 'video/hero_video.mp4';
    return /^(https?:)?\/\//.test(path) || path.startsWith('/') ? path : `/assets/paradise/${path}`;
});

const coords = computed(() => {
    const c = site.value.contact || {};
    const lat = dms(c.latitude, 'N', 'S');
    const lng = dms(c.longitude, 'E', 'W');
    return lat && lng ? [lat, lng] : [];
});

// Last address line ("Skopje, Macedonia" / "Скопје, Македонија"), localized in Admin → Settings
const cityLine = computed(() => site.value.contact?.address_lines?.at(-1) || site.value.contact?.city || '');

const aboutTitle = computed(() => about.value?.title || t('home.about_title'));

// Restaurant, sport and spa: the classic home page's texts and photos
const experiences = computed(() => [
    { title: t('restaurant.title'), text: t('restaurant.description'), href: '/restaurant', image: 'img/restaurant/restaurant_hero.webp', ratio: '3/2' },
    { title: t('home.activities_sport'), text: t('home.activities_sport_desc'), href: '/activities', image: 'img/activities/teniski-teren-scaled.webp', ratio: '4/5' },
    { title: t('home.activities_spa'), text: t('home.activities_spa_desc'), href: '/amenities', image: 'img/spa/c96990e3-ab05-4df6-bf05-7594be3c1c63-2-scaled.webp', ratio: '3/2' },
]);

const bandImage = media('img/spa/26991eb2-5b77-4586-8283-1e6d42e61df8-scaled.webp', '100vw');
</script>

<template>
    <Layout
        :title="seo.title"
        :description="seo.description"
        :keywords="seo.keywords"
        :image="seo.image"
        :canonical="seo.canonical"
        :schema="seo.schema"
        :alternate-urls="seo.alternateUrls"
        :hide-booking-section="true"
    >
        <PageHero
            src="img/hero-video-poster.webp"
            :alt="ml({ en: 'Aerial view of the hotel', mk: 'Поглед од воздух кон хотелот', sr: 'Pogled iz vazduha na hotel', tr: 'Otelin havadan görünümü', sq: 'Pamje nga ajri e hotelit' })"
            :label="hero?.subtitle || t('home.hero_small')"
            :title="hero?.title || t('home.hero_title')"
            :video="heroVideo"
        >
            <template #aside>
                <p v-if="coords.length" class="a-label home-coords">
                    <span v-if="cityLine">{{ cityLine }}</span>
                    <span>{{ coords[0] }}</span>
                    <span>{{ coords[1] }}</span>
                </p>
                <a href="#intro" class="a-scroll-cue a-label">
                    <span class="a-scroll-cue__line" aria-hidden="true"></span>
                    {{ ml(S.discover) }}
                </a>
            </template>
        </PageHero>

        <!-- About -->
        <section id="intro" class="a-section a-tone-paper home-intro" aria-labelledby="intro-title">
            <div class="a-wrap a-grid">
                <p v-reveal class="a-label a-col home-intro__label" style="--W: 3">{{ about?.subtitle || t('home.about_small') }}</p>
                <Heading id="intro-title" class="a-col home-intro__title" style="--S: 4; --W: 8" :text="aboutTitle" />

                <div class="a-col home-intro__media" style="--W: 6">
                    <ImageFrame src="img/about-1.webp" :alt="plainText(aboutTitle)" ratio="4/5" position="38% 50%" sizes="(min-width: 900px) 48vw, 100vw" parallax />
                    <ImageFrame class="home-intro__inset" src="img/about-us-two.webp" :alt="plainText(aboutTitle)" ratio="3/4" sizes="(min-width: 900px) 24vw, 55vw" />
                </div>
                <div class="a-col home-intro__text" style="--S: 8; --W: 4">
                    <div v-if="about?.content" v-reveal class="a-prose" v-html="about.content"></div>
                    <TextLink v-reveal="120" href="/about">{{ t('nav.about') }}</TextLink>
                </div>
            </div>
        </section>

        <!-- Rooms & suites -->
        <section v-if="rooms.length" class="a-section a-tone-stone home-rooms" aria-labelledby="rooms-title">
            <div class="a-wrap">
                <SectionHead :label="t('home.rooms_small')" :title="t('home.rooms_title')" heading-id="rooms-title">
                    <template #aside>
                        <div class="home-rooms__aside">
                            <p class="a-num home-rooms__count" aria-hidden="true">{{ indexLabel(rooms.length) }}</p>
                            <TextLink href="/rooms">{{ t('home.view_all_rooms') }}</TextLink>
                        </div>
                    </template>
                </SectionHead>
            </div>
            <Rail class="home-rooms__rail" :label="t('home.rooms_title')">
                <li v-for="(room, i) in rooms" :key="room.id">
                    <RoomCard :room="room" :index="i + 1" />
                </li>
            </Rail>
        </section>

        <!-- Immersive band (CMS "video parallax" texts) -->
        <section class="home-band" :aria-labelledby="band?.title ? 'band-title' : null" :aria-label="band?.title ? null : t('home.activities_spa')">
            <div class="home-band__media a-parallax" aria-hidden="true">
                <div class="a-frame__layer">
                    <img v-defer v-bind="bandImage" alt="" loading="lazy" decoding="async" width="1600" height="1067">
                </div>
            </div>
            <div class="a-wrap home-band__content">
                <p v-if="band?.subtitle" v-reveal class="a-label home-band__label">{{ band.subtitle }}</p>
                <Heading v-if="band?.title" id="band-title" size="h1" :text="band.title" />
                <div v-reveal="200" class="home-band__link">
                    <TextLink href="/amenities">{{ t('home.activities_spa') }}</TextLink>
                </div>
            </div>
        </section>

        <!-- Restaurant, sport, spa -->
        <section class="a-section a-tone-paper home-exp" :aria-label="ml(S.experiences)">
            <div class="a-wrap">
                <p v-reveal class="a-label home-exp__kicker">{{ ml(S.experiences) }}</p>
                <article v-for="(item, i) in experiences" :key="item.href" class="a-grid home-exp__row" :class="{ 'is-flipped': i % 2 === 1 }">
                    <div class="a-col home-exp__media">
                        <ImageFrame :src="item.image" :alt="item.title" :ratio="item.ratio" sizes="(min-width: 900px) 56vw, 100vw" :parallax="i !== 1" />
                    </div>
                    <div class="a-col home-exp__text">
                        <div class="home-exp__card">
                            <p v-reveal class="a-index">{{ indexLabel(i + 1) }}</p>
                            <Heading :text="item.title" size="h2" class="home-exp__title" />
                            <p v-reveal="120" class="a-muted home-exp__body">{{ item.text }}</p>
                            <div v-reveal="200"><TextLink :href="item.href">{{ ml(S.discover) }}<span class="a-sr"> — {{ item.title }}</span></TextLink></div>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <!-- Facilities (CMS) -->
        <section v-if="facilityItems.length" class="a-section a-tone-cypress home-fac" aria-labelledby="fac-title">
            <div class="a-wrap a-grid">
                <div class="a-col" style="--W: 4">
                    <p v-reveal class="a-label">{{ facilities?.subtitle || t('home.facilities_small') }}</p>
                    <Heading id="fac-title" class="home-fac__title" :text="facilities?.title || t('home.facilities_title')" />
                </div>
                <ul v-reveal:stagger class="a-col home-fac__list" style="--S: 6; --W: 7">
                    <li v-for="(item, i) in facilityItems" :key="i" class="home-fac__item">
                        <span class="a-num home-fac__num" aria-hidden="true">{{ indexLabel(i + 1) }}</span>
                        <h3 class="a-h4">{{ item.title }}</h3>
                        <p v-if="item.description" class="a-muted a-small">{{ item.description }}</p>
                    </li>
                </ul>
            </div>
        </section>

        <BookingPanel :section="sections?.booking" tone="stone" />
    </Layout>
</template>

<style scoped>
.home-coords { display: grid; gap: 4px; }
@media (max-width: 899px) {
    .home-coords, .a-scroll-cue { display: none; }
}

/* About */
.home-intro { row-gap: 0; }
.home-intro .a-grid { row-gap: 28px; }
.home-intro__label { padding-top: .9em; }
.home-intro__media { position: relative; margin-top: clamp(28px, 5vw, 96px); }
.home-intro__inset { width: 54%; margin: -26% 0 0 auto; position: relative; z-index: 1; border: 8px solid var(--a-paper); background: var(--a-paper); }
.home-intro__text { display: grid; gap: 32px; justify-items: start; align-content: start; margin-top: 12px; }
@media (min-width: 900px) {
    .home-intro .a-grid { row-gap: 0; }
    .home-intro__inset { position: absolute; width: 46%; right: calc(-1 * (100% / 6 * 2.2)); bottom: -14%; margin: 0; border-width: 12px; }
    .home-intro__text { align-self: start; margin-top: clamp(28px, 5vw, 96px); padding-top: 18%; }
    .home-intro__media { margin-bottom: 14%; }
}

/* Rooms */
.home-rooms__aside { display: flex; align-items: flex-end; gap: 28px; }
.home-rooms__count { font-size: clamp(3rem, 2rem + 3vw, 5.5rem); line-height: .8; color: var(--a-fg-muted); }
.home-rooms__rail { margin-top: clamp(40px, 4vw, 72px); }
/* Gallery rhythm: every second card sits a little lower */
@media (min-width: 900px) {
    .home-rooms__rail :deep(.a-rail__track > li:nth-child(even)) { padding-top: clamp(40px, 4vw, 72px); }
}

/* Band */
.home-band { position: relative; isolation: isolate; overflow: hidden; min-height: 560px; height: 92vh; height: 92svh; display: flex; align-items: flex-end; color: var(--a-paper); background: var(--a-cypress); }
.home-band__media { position: absolute; inset: 0; z-index: -2; overflow: hidden; }
.home-band__media img { width: 100%; height: 100%; object-fit: cover; }
.home-band::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(to top, rgba(18, 17, 14, .62), rgba(18, 17, 14, .08) 58%); }
.home-band__content { padding-bottom: clamp(48px, 6vw, 112px); display: grid; gap: 20px; justify-items: start; }
.home-band__label { color: rgba(245, 241, 234, .85); }
.home-band__content :deep(.a-h1) { max-width: 12em; }
.home-band__link { margin-top: 12px; }
.home-band .a-link { color: var(--a-paper); }

/* Experiences */
.home-exp__kicker { margin-bottom: clamp(40px, 5vw, 80px); }
.home-exp__row { row-gap: 32px; align-items: center; }
.home-exp__row + .home-exp__row { margin-top: clamp(88px, 9vw, 168px); }
.home-exp__card { display: grid; gap: 20px; justify-items: start; }
.home-exp__title { margin-top: -4px; }
.home-exp__body { max-width: 30em; }
@media (min-width: 900px) {
    .home-exp__media { grid-column: 1 / span 7; grid-row: 1; }
    .home-exp__text { grid-column: 7 / span 5; grid-row: 1; position: relative; z-index: 1; }
    .home-exp__card { background: var(--a-paper); padding: clamp(36px, 3.5vw, 64px) 0 clamp(36px, 3.5vw, 64px) clamp(36px, 3.5vw, 64px); }
    .is-flipped .home-exp__media { grid-column: 7 / span 5; }
    .is-flipped .home-exp__text { grid-column: 1 / span 6; }
    .is-flipped .home-exp__card { padding: 0 clamp(36px, 3.5vw, 64px) 0 0; background: none; }
}

/* Facilities */
.home-fac .a-grid { row-gap: 48px; }
.home-fac__title { margin-top: 18px; }
.home-fac__list { display: grid; gap: 0 var(--a-gap); }
.home-fac__item { display: grid; gap: 10px; padding: 28px 0 32px; border-top: 1px solid var(--a-rule); }
.home-fac__num { font-size: 1.5rem; color: var(--a-accent); }
@media (min-width: 640px) {
    .home-fac__list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>
