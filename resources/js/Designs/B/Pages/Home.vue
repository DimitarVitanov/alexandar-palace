<script setup>
import { computed, onMounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { afterLoad, whenNear } from '@/theme/loader';
import { effectivePrice } from '@/utils/roomPrice';
import Layout from '../Layout.vue';
import { useB, asset, pad, formatPrice } from '../composables/useB';
import { vReveal } from '../directives';
import FitText from '../Components/FitText.vue';
import RevealText from '../Components/RevealText.vue';
import SectionHead from '../Components/SectionHead.vue';
import BookingCapsule from '../Components/BookingCapsule.vue';
import Marquee from '../Components/Marquee.vue';
import BentoTile from '../Components/BentoTile.vue';
import Rail from '../Components/Rail.vue';
import StackCards from '../Components/StackCards.vue';
import IndexList from '../Components/IndexList.vue';
import Stat from '../Components/Stat.vue';
import Frame from '../Components/Frame.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';
import SunMark from '../Components/SunMark.vue';

const props = defineProps({
    page: Object,
    sections: Object,
    rooms: { type: Array, default: () => [] },
    news: Array,
    testimonials: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
    // Hero poster (preloaded in app.blade.php, see App\Support\HeroImage)
    lcp: Object,
});

const { t, ml, site, L, roomPrice, roomSpecs } = useB();

const hero = computed(() => props.sections?.hero);
const about = computed(() => props.sections?.about);
const pool = computed(() => props.sections?.video_parallax);
const facilities = computed(() => props.sections?.facilities);
const booking = computed(() => props.sections?.booking);

const siteName = computed(() => site.value.site_name || 'Alexandar Palace');
const coords = computed(() => {
    const lat = Number(site.value.contact?.latitude);
    const lng = Number(site.value.contact?.longitude);
    return lat && lng ? `${lat.toFixed(4)}° N — ${lng.toFixed(4)}° E` : '';
});
const reception = computed(() => {
    const hours = String(site.value.contact?.reception_hours || '');
    return /24\s*\/\s*7/.test(hours) ? '24/7' : '';
});

// ---- Hero video: desktop only, after load, never with reduced motion or data saver
const heroVideo = ref(null);
const heroPlaying = ref(false);
const quiet = () => window.matchMedia?.('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData;
onMounted(() => afterLoad().then(() => {
    if (window.innerWidth >= 768 && !quiet()) heroVideo.value = asset(hero.value?.video || 'video/hero_video.mp4');
}));

// ---- Pool band video (desktop, when it comes near)
const poolEl = ref(null);
const poolVideo = ref(null);
onMounted(() => {
    if (!poolEl.value) return;
    afterLoad().then(() => whenNear(poolEl.value, '600px')).then(() => {
        if (window.innerWidth >= 768 && !quiet()) poolVideo.value = asset('video/swimming_pool_2.mp4');
    });
});

// ---- Marquee words
const marquee = computed(() => [
    ml({ en: 'Spa', mk: 'Спа', sr: 'Spa', tr: 'Spa', sq: 'Spa' }),
    ml({ en: 'Congress', mk: 'Конгреси', sr: 'Kongresi', tr: 'Kongre', sq: 'Kongrese' }),
    ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' }),
    ml({ en: 'Tennis', mk: 'Тенис', sr: 'Tenis', tr: 'Tenis', sq: 'Tenis' }),
    ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restorant' }),
]);

// ---- Rooms
const minPrice = computed(() => {
    const prices = props.rooms.map((r) => effectivePrice(r)).filter((p) => p > 0);
    return prices.length ? Math.min(...prices) : 0;
});
const activeRoom = ref(0);

// ---- Stack cards (classic home texts)
const stack = computed(() => [
    { eyebrow: t('nav.restaurant'), title: t('restaurant.title'), text: t('restaurant.description'), href: '/restaurant', cta: t('home.read_more'), image: 'img/restaurant/restaurant_hero.webp', tone: 'concrete' },
    { eyebrow: t('home.activities_subtitle'), title: t('home.activities_sport'), text: t('home.activities_sport_desc'), href: '/activities', cta: t('home.read_more'), image: 'img/activities/teniski-teren-scaled.webp', pos: '50% 70%', tone: 'bone' },
    { eyebrow: t('home.activities_subtitle'), title: t('home.activities_spa'), text: t('home.activities_spa_desc'), href: '/amenities', cta: t('home.read_more'), image: 'img/spa/873e369b-5891-4821-890e-efe4baecc851-scaled.webp', tone: 'sun' },
]);

const facilityItems = computed(() => (facilities.value?.data || []).map((f) => ({ title: f.title, text: f.description })));
</script>

<template>
    <Layout
        :title="seo.title"
        :description="seo.description"
        :keywords="seo.keywords"
        :image="seo.image"
        :canonical="seo.canonical"
        :schema="seo.schema"
        :alternateUrls="seo.alternateUrls"
        :cta="booking ? { title: booking.title, eyebrow: booking.subtitle, text: booking.content } : null"
    >
        <!-- ============ HERO ============ -->
        <section class="b-hero" aria-labelledby="b-home-title">
            <div class="b-hero__media" style="--pos: 40% 42%">
                <img v-if="lcp" :src="lcp.src" :srcset="lcp.srcset" :sizes="lcp.sizes" alt="" fetchpriority="high">
                <img v-else :src="asset('img/hero-video-poster.webp')" alt="" fetchpriority="high">
                <video v-if="heroVideo" :class="{ 'is-playing': heroPlaying }" muted autoplay loop playsinline preload="auto" aria-hidden="true" tabindex="-1" :src="heroVideo" @loadeddata="(e) => e.target.play().catch(() => {})" @playing="heroPlaying = true"></video>
            </div>
            <div class="b-hero__top b-wrap b-label">
                <span><span class="b-index">(✺)</span> {{ hero?.subtitle || t('home.hero_small') }}</span>
                <span class="b-hero__coords b-num">{{ coords }}</span>
            </div>
            <div class="b-wrap">
                <div class="b-hero__body">
                    <p class="b-hero__title" v-html="hero?.title || t('home.hero_title')"></p>
                    <BookingCapsule />
                </div>
                <div class="b-sd-exit">
                    <FitText id="b-home-title" tag="h1" class="b-hero__wm" :text="siteName" max="15.5rem" :min-chars-wide="9" />
                </div>
            </div>
        </section>

        <!-- ============ INTRO ============ -->
        <section class="b-section b-section--after-hero b-tone-night b-intro">
            <div class="b-wrap b-grid">
                <p class="b-label b-intro__label"><span class="b-index">(01)</span>&nbsp; {{ about?.subtitle || t('home.about_small') }}</p>
                <div class="b-intro__title">
                    <RevealText tag="h2" class="b-h2" :text="about?.title || t('home.about_title')" />
                </div>
                <div class="b-intro__media">
                    <Frame src="img/about-1.webp" :alt="about?.title || t('home.about_title')" ratio="4 / 3" sizes="(min-width: 1024px) 55vw, 100vw" reveal parallax caption="01" />
                </div>
                <div class="b-intro__text">
                    <div v-reveal class="b-prose" v-html="about?.content || ''"></div>
                    <div class="b-intro__small">
                        <Frame src="img/about-us-two.webp" :alt="about?.title || t('home.about_title')" ratio="3 / 4" sizes="(min-width: 1024px) 22vw, 50vw" reveal caption="02" :delay="1" />
                    </div>
                </div>
            </div>
            <div class="b-wrap" style="margin-top: clamp(64px, 9vw, 140px)">
                <div class="b-stats" style="--cols: 4">
                    <Stat :value="1500" :label="t('congress.persons_conferences')" />
                    <Stat :value="750" :label="t('congress.persons_banquets')" />
                    <Stat :value="4" :label="t('activities.tennis_courts')" />
                    <Stat v-if="reception" :value="reception" :label="L.reception" />
                    <Stat v-else :value="rooms.length" :label="t('home.rooms_title')" />
                </div>
            </div>
        </section>

        <!-- ============ MARQUEE ============ -->
        <div class="b-split-band">
            <Marquee :items="marquee" tone="sun" tilt />
        </div>

        <!-- ============ BENTO ============ -->
        <section class="b-section b-tone-bone" style="padding-top: clamp(48px, 7vw, 110px)">
            <div class="b-wrap">
                <SectionHead index="02" :eyebrow="siteName" :title="ml({ en: 'Stay, meet, celebrate', mk: 'Престој, средби, прослави', sr: 'Boravak, sastanci, proslave', tr: 'Konaklayın, buluşun, kutlayın', sq: 'Qëndroni, takohuni, festoni' })" />
                <div class="b-bento">
                    <BentoTile size="xl" index="01" :title="t('nav.rooms')" href="/rooms" image="img/suites/presidential/3.webp" pos="40% 60%" :meta="minPrice ? `${L.from} €${formatPrice(minPrice)}` : ''" :text="t('home.rooms_small')" title-tag="h3" />
                    <BentoTile size="lg" index="02" :title="t('home.activities_spa')" href="/amenities" image="img/spa/DSC_4700-scaled.webp" :meta="site.hours?.spa_weekdays || ''" :delay="1" />
                    <BentoTile size="lg" index="03" :title="t('nav.congress')" href="/congress-center" image="img/congress/kongres-sala-banner.webp" :text="`1500 ${t('congress.persons_conferences')}`" :delay="2" />
                    <BentoTile size="tall" index="04" :title="t('nav.celebrations')" href="/celebrations" image="img/celebrations/celebrations-banner.webp" pos="60% 50%" :text="`750 ${t('celebrations.guests')}`" />
                    <BentoTile size="wide" index="05" :title="t('nav.tennis_restaurant')" href="/tennis-restaurant" image="img/tennis-restaurant/tennis-court-banner.webp" :meta="site.hours?.tennis_restaurant || ''" :delay="1" />
                    <BentoTile size="sm" index="06" :title="t('activities.tennis_club')" href="/activities" image="img/activities/teniszaweb.webp" pos="50% 70%" :meta="site.hours?.sport_courts || ''" :delay="2" />
                    <BentoTile v-if="site.contact?.phone_href" size="xs" tone="sun" :href="site.contact.phone_href" icon="phone" :meta="L.reception" :title="reception || L.call" :text="site.contact.phone" :delay="3" />
                </div>
            </div>
        </section>

        <!-- ============ ROOMS ============ -->
        <section v-if="rooms.length" class="b-section b-tone-night" aria-labelledby="b-rooms-title">
            <div class="b-wrap">
                <SectionHead index="03" :eyebrow="t('home.rooms_small')" :title="t('home.rooms_title')">
                    <template #aside><Btn href="/rooms" variant="ghost" :label="t('home.view_all_rooms')" /></template>
                </SectionHead>
            </div>
            <div class="b-wrap b-rooms">
                <div class="b-rooms__preview" aria-hidden="true">
                    <img v-for="(room, i) in rooms" :key="room.id" v-defer loading="lazy" decoding="async" v-bind="responsiveImage(room.featured_image, '40vw')" alt="" width="800" height="920" :class="{ 'is-active': activeRoom === i }">
                    <span class="b-chip b-chip--glass">{{ pad(activeRoom + 1) }} / {{ pad(rooms.length) }}</span>
                </div>
                <div class="b-rooms__railwrap">
                    <Rail :label="t('home.rooms_title')" list-class="b-rooms__list">
                        <li v-for="(room, i) in rooms" :key="room.id" @mouseenter="activeRoom = i" @focusin="activeRoom = i">
                            <Link :href="`/rooms/${room.slug}`" class="b-roomrow">
                                <span class="b-roomrow__media">
                                    <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage(room.featured_image, '80vw')" :alt="room.name" width="600" height="660">
                                    <span v-if="roomPrice(room)" class="b-chip b-chip--sun">{{ L.from }} {{ roomPrice(room) }}</span>
                                </span>
                                <span class="b-roomrow__num b-index">{{ pad(i + 1) }}</span>
                                <h3 class="b-roomrow__name">{{ room.name }}</h3>
                                <span class="b-roomrow__specs b-label">
                                    <span v-for="spec in roomSpecs(room)" :key="spec.icon"><Icon :name="spec.icon" /><span class="b-sr">{{ spec.label }}: </span>{{ spec.text }}</span>
                                </span>
                                <span v-if="roomPrice(room)" class="b-roomrow__price b-chip b-chip--sun">{{ roomPrice(room) }} {{ L.perNight }}</span>
                                <span class="b-roomrow__go"><Icon name="arrow-right" /></span>
                            </Link>
                        </li>
                    </Rail>
                </div>
            </div>
        </section>

        <!-- ============ EXPERIENCES (stacking cards) ============ -->
        <section class="b-section b-tone-night" style="padding-top: 0">
            <div class="b-wrap">
                <SectionHead index="04" :eyebrow="t('home.activities_subtitle')" :title="ml({ en: 'Restaurant, sport & spa', mk: 'Ресторан, спорт и спа', sr: 'Restoran, sport i spa', tr: 'Restoran, spor ve spa', sq: 'Restorant, sport dhe spa' })" />
                <StackCards :items="stack" />
            </div>
        </section>

        <!-- ============ FACILITIES ============ -->
        <section v-if="facilityItems.length" class="b-section b-tone-bone">
            <div class="b-wrap">
                <SectionHead index="05" :eyebrow="facilities?.subtitle || t('home.facilities_small')" :title="facilities?.title || t('home.facilities_title')" />
                <IndexList :items="facilityItems" cols="2" />
            </div>
        </section>

        <!-- ============ POOL BAND ============ -->
        <section v-if="pool?.title" ref="poolEl" class="b-pool b-tone-night">
            <div class="b-pool__media b-parallax">
                <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage('img/spa/DSC_4700-scaled.webp', '100vw')" alt="" width="1600" height="1067">
                <video v-if="poolVideo" muted autoplay loop playsinline preload="metadata" aria-hidden="true" tabindex="-1" :src="poolVideo" @loadeddata="(e) => e.target.play().catch(() => {})"></video>
            </div>
            <div class="b-wrap b-pool__inner">
                <p class="b-label"><span class="b-index">(06)</span>&nbsp; {{ pool.subtitle }}</p>
                <div class="b-sd-grow">
                    <FitText tag="h2" :text="pool.title" :anim="false" max="11rem" :min-chars-wide="12" />
                </div>
                <div class="b-pool__foot">
                    <SunMark class="b-pool__sun b-sun-spin" />
                    <Link href="/amenities" class="b-more">{{ t('home.activities_spa') }} <Icon name="arrow-right" class="b-more__icon" /></Link>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Home-only layout (tokens and components come from resources/css/designs/b.css) */
.b-intro .b-grid { row-gap: clamp(28px, 4vw, 56px); }
.b-intro__label { color: var(--b-fg-muted); }
@media (min-width: 1024px) {
    .b-intro__label { grid-column: 1 / span 3; padding-top: 0.9rem; }
    .b-intro__title { grid-column: 4 / -1; }
    .b-intro__media { grid-column: 1 / span 7; margin-top: clamp(24px, 3vw, 48px); }
    .b-intro__text { grid-column: 9 / -1; margin-top: clamp(24px, 3vw, 48px); }
}
.b-intro__text { display: grid; gap: clamp(32px, 5vw, 72px); align-content: start; }
.b-intro__small { width: 62%; margin-left: auto; }
@media (min-width: 1024px) { .b-intro__small { width: 78%; margin-left: 0; } }

.b-split-band { position: relative; background: linear-gradient(var(--b-night) 50%, var(--b-bone) 50%); overflow-x: clip; }

.b-pool { position: relative; isolation: isolate; overflow: hidden; min-height: max(560px, 92svh); display: flex; align-items: flex-end; color: var(--b-bone); }
.b-pool__media { position: absolute; inset: 0; z-index: -1; overflow: hidden; background: var(--b-concrete); }
.b-pool__media img,
.b-pool__media video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.b-pool__media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(0deg, rgba(15, 15, 14, 0.88), rgba(15, 15, 14, 0.15) 55%, rgba(15, 15, 14, 0.45)); }
.b-pool__inner { display: grid; gap: clamp(20px, 3vw, 36px); padding-block: clamp(72px, 10vw, 140px) clamp(36px, 5vw, 64px); }
.b-pool__inner .b-sd-grow { transform-origin: 0 100%; }
.b-pool__foot { display: flex; align-items: center; justify-content: space-between; gap: 24px; padding-top: clamp(16px, 2vw, 28px); border-top: 1px solid rgba(238, 233, 223, 0.2); }
.b-pool__sun { width: clamp(44px, 5vw, 72px); color: var(--b-sun); }
</style>
