<script setup>
import { computed, nextTick, onMounted, ref } from 'vue';
import { useHero, responsiveImage } from '@/composables/useResponsiveImage';
import Layout from '../Layout.vue';
import { useB, asset, pad } from '../composables/useB';
import { vReveal } from '../directives';
import FitText from '../Components/FitText.vue';
import SectionHead from '../Components/SectionHead.vue';
import Frame from '../Components/Frame.vue';
import Marquee from '../Components/Marquee.vue';
import Timetable from '../Components/Timetable.vue';
import CourtBooking from '../Components/CourtBooking.vue';
import Lightbox from '../Components/Lightbox.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';
import SunMark from '../Components/SunMark.vue';

const props = defineProps({
    seo: { type: Object, default: () => ({}) },
    courts: { type: Object, default: () => ({}) },
});

const { t, ml, site, L } = useB();

// Hero: tennis photo = the preloaded LCP image (App\Support\HeroImage, "(max-width: 768px) 100vw, 50vw")
const heroImg = useHero();
const spaImg = responsiveImage('img/spa/DSC_4700-scaled.webp', '(max-width: 768px) 100vw, 50vw');

// ---- Tabs: Sport | SPA (classic behaviour; #spa opens the spa tab) --------------------------
const tab = ref('sport');
const tabs = computed(() => [
    { key: 'sport', label: t('activities.sport'), desc: t('activities.sport_desc') },
    { key: 'spa', label: t('activities.spa'), desc: t('activities.spa_tab_desc') },
]);
const tabsEl = ref(null);
const quiet = () => window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
const choose = (key, scroll = false) => {
    const apply = () => {
        tab.value = key;
        try {
            history.replaceState(history.state, '', `${location.pathname}${location.search}${key === 'spa' ? '#spa' : ''}`);
        } catch { /* ignore */ }
        return nextTick();
    };
    if (key !== tab.value && document.startViewTransition && !quiet() && !scroll) document.startViewTransition(apply);
    else apply();
    if (scroll) nextTick(() => tabsEl.value?.scrollIntoView({ behavior: quiet() ? 'auto' : 'smooth', block: 'start' }));
};
const onTabKey = (e) => {
    const keys = tabs.value.map((x) => x.key);
    const i = keys.indexOf(tab.value);
    let next = null;
    if (e.key === 'ArrowRight') next = keys[(i + 1) % keys.length];
    if (e.key === 'ArrowLeft') next = keys[(i - 1 + keys.length) % keys.length];
    if (e.key === 'Home') next = keys[0];
    if (e.key === 'End') next = keys[keys.length - 1];
    if (!next) return;
    e.preventDefault();
    choose(next);
    nextTick(() => document.getElementById(`b-tab-${next}`)?.focus());
};
onMounted(() => {
    if (location.hash === '#spa') tab.value = 'spa';
});
const switchTo = (key) => choose(key, true);

// ---- Hours (Admin → Settings, classic values as fallback) ----------------------------------
const H = computed(() => ({
    courts: site.value.hours?.sport_courts || '08:00 – 22:00',
    fitnessWeek: site.value.hours?.fitness_weekdays || '06:30 – 22:00',
    fitnessWeekend: site.value.hours?.fitness_weekends || '09:00 – 20:00',
    spaWeek: site.value.hours?.spa_weekdays || '06:00 – 22:00',
    spaWeekend: site.value.hours?.spa_weekends || '09:00 – 20:00',
}));
const WEEK = [1, 2, 3, 4, 5];
const WEEKEND = [0, 6];
const EVERY = [0, 1, 2, 3, 4, 5, 6];
const courtHours = computed(() => [{ label: t('activities.everyday'), value: H.value.courts, days: EVERY }]);
const fitnessHours = computed(() => [
    { label: t('activities.monday_friday'), value: H.value.fitnessWeek, days: WEEK },
    { label: t('activities.saturday_sunday'), value: H.value.fitnessWeekend, days: WEEKEND },
]);
const spaHours = computed(() => [
    { label: t('activities.monday_friday'), value: H.value.spaWeek, days: WEEK },
    { label: t('activities.saturday_sunday'), value: H.value.spaWeekend, days: WEEKEND },
]);

// ---- Sport ----------------------------------------------------------------------------------
const board = computed(() => [
    { n: '04', label: t('activities.tennis_courts') },
    { n: '01', label: t('activities.tennis_court_grass') },
    { n: '02', label: t('activities.basket_courts') },
    { n: '01', label: t('activities.basketball_court') },
    { n: null, label: t('activities.football_pitch') },
]);
const marquee = computed(() => [
    ml({ en: 'Tennis', mk: 'Тенис', sr: 'Tenis', tr: 'Tenis', sq: 'Tenis' }),
    ml({ en: 'Basketball', mk: 'Кошарка', sr: 'Košarka', tr: 'Basketbol', sq: 'Basketboll' }),
    ml({ en: 'Football', mk: 'Фудбал', sr: 'Fudbal', tr: 'Futbol', sq: 'Futboll' }),
    ml({ en: 'Fitness', mk: 'Фитнес', sr: 'Fitnes', tr: 'Fitness', sq: 'Fitnes' }),
]);
const features = ['personal_instructor', 'cardio_equipment', 'strength_training', 'stretching_room', 'supervised_nutrition', 'exercise_program', 'food_supplements', 'juice_coffee_bar', 'locker_facilities', 'sauna', 'massage'];

// ---- SPA --------------------------------------------------------------------------------------
const services = computed(() => [
    { title: t('activities.hammam'), text: t('activities.hammam_desc'), image: 'img/spa/spa-banner-new-e1639394449773.webp', pos: '50% 60%' },
    { title: t('activities.classical_massages'), text: t('activities.massages_desc'), image: 'img/spa/spa_3.webp', pos: '50% 50%' },
    { title: t('activities.facial_body'), text: t('activities.treatments_desc'), image: 'img/spa/873e369b-5891-4821-890e-efe4baecc851-scaled.webp', pos: '50% 50%' },
]);
const spaGallery = computed(() => [
    { src: 'img/spa/9b59dce9-a19c-4190-a02d-cf60d3867e73-scaled.webp', alt: `${t('activities.spa')} — ${L.value.photo} 1` },
    { src: 'img/spa/c96990e3-ab05-4df6-bf05-7594be3c1c63-2-scaled.webp', alt: `${t('activities.spa')} — ${L.value.photo} 2` },
    { src: 'img/spa/spa_3.webp', alt: `${t('activities.spa')} — ${L.value.photo} 3` },
]);
const lightbox = ref(null);
const spaMail = computed(() => site.value.contact?.email_spa || '');
</script>

<template>
    <Layout
        :title="seo?.title || t('activities.page_title')"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
    >
        <!-- ============ SPLIT HERO: sport | spa ============ -->
        <section class="b-phero b-phero--tall b-ahero" aria-labelledby="b-act-title">
            <div class="b-ahero__panes">
                <div class="b-ahero__pane" :class="{ 'is-active': tab === 'sport' }" @click="switchTo('sport')">
                    <img v-bind="heroImg(asset('img/activities/teniszaweb.webp'))" :alt="t('activities.courts_title')" width="1707" height="2560" style="--pos: 50% 62%">
                    <div class="b-ahero__label">
                        <span class="b-index">(01)</span>
                        <button type="button" class="b-ahero__btn" :aria-controls="'b-panel-sport'" @click.stop="switchTo('sport')">
                            <span class="b-ahero__word">{{ t('activities.sport') }}</span>
                            <span class="b-ahero__go"><Icon name="arrow-down" /></span>
                        </button>
                        <span class="b-label b-ahero__desc">{{ t('activities.sport_desc') }}</span>
                    </div>
                </div>
                <div class="b-ahero__pane" :class="{ 'is-active': tab === 'spa' }" @click="switchTo('spa')">
                    <img v-bind="spaImg" :alt="t('activities.spa_title')" width="2560" height="1707" decoding="async" fetchpriority="low" style="--pos: 40% 50%">
                    <div class="b-ahero__label">
                        <span class="b-index">(02)</span>
                        <button type="button" class="b-ahero__btn" :aria-controls="'b-panel-spa'" @click.stop="switchTo('spa')">
                            <span class="b-ahero__word">{{ t('activities.spa') }}</span>
                            <span class="b-ahero__go"><Icon name="arrow-down" /></span>
                        </button>
                        <span class="b-label b-ahero__desc">{{ t('activities.spa_tab_desc') }}</span>
                    </div>
                </div>
                <SunMark class="b-ahero__sun" />
            </div>
            <div class="b-wrap b-ahero__foot">
                <p class="b-phero__eyebrow b-label"><span class="b-dot"></span>{{ t('activities.hero_subtitle') }}</p>
                <FitText id="b-act-title" tag="h1" class="b-phero__title" :text="t('activities.hero_title')" max="15rem" :min-chars-wide="9" />
            </div>
        </section>

        <!-- ============ TABS ============ -->
        <div id="b-act-tabs" ref="tabsEl" class="b-acttabs b-tone-night">
            <div class="b-wrap">
                <div class="b-acttabs__list" role="tablist" :aria-label="t('activities.hero_title')" @keydown="onTabKey">
                    <button
                        v-for="(item, i) in tabs"
                        :id="`b-tab-${item.key}`"
                        :key="item.key"
                        type="button"
                        role="tab"
                        class="b-acttabs__tab"
                        :aria-selected="tab === item.key ? 'true' : 'false'"
                        :aria-controls="`b-panel-${item.key}`"
                        :tabindex="tab === item.key ? 0 : -1"
                        @click="choose(item.key)"
                    >
                        <span class="b-index">({{ pad(i + 1) }})</span>
                        <span class="b-acttabs__name">{{ item.label }}</span>
                        <span class="b-acttabs__desc b-label">{{ item.desc }}</span>
                    </button>
                    <span class="b-acttabs__bar" :style="{ '--x': tab === 'spa' ? 1 : 0 }" aria-hidden="true"></span>
                </div>
            </div>
        </div>

        <!-- ================================================================ SPORT -->
        <div v-show="tab === 'sport'" id="b-panel-sport" role="tabpanel" aria-labelledby="b-tab-sport" class="b-actpanel">
            <!-- Courts -->
            <section class="b-section b-tone-night b-act-courts">
                <div class="b-wrap">
                    <SectionHead index="01" :eyebrow="t('activities.tennis_club')" :title="t('activities.courts_title')" />
                    <div class="b-grid b-act-courts__grid">
                        <div class="b-act-courts__text">
                            <div v-reveal class="b-prose">
                                <p>{{ t('activities.courts_desc') }}</p>
                                <p>{{ t('activities.courts_desc2') }}</p>
                                <p>{{ t('activities.courts_desc3') }}</p>
                            </div>
                            <Timetable :rows="courtHours" size="lg" />
                            <div class="b-feature__actions">
                                <Btn href="#book-court" :label="t('activities.book_court')" icon="arrow-down" />
                            </div>
                        </div>
                        <ol class="b-act-board" :aria-label="t('activities.our_facilities')">
                            <li v-for="(row, i) in board" :key="i" v-reveal :style="{ '--d': i }">
                                <span v-if="row.n" class="b-act-board__n" aria-hidden="true">{{ row.n }}</span>
                                <span v-else class="b-act-board__n b-act-board__n--sun" aria-hidden="true"><SunMark /></span>
                                <span class="b-act-board__label"><span v-if="row.n" class="b-sr">{{ Number(row.n) }} </span>{{ row.label }}</span>
                            </li>
                        </ol>
                    </div>

                    <div class="b-act-mosaic">
                        <Frame class="b-act-mosaic__a" src="img/activities/athlete-holding-racket-ball-scaled-e1638379849163.webp" :alt="t('activities.tennis_club')" ratio="16 / 7" pos="50% 35%" sizes="(min-width: 1024px) 64vw, 100vw" reveal parallax :caption="t('activities.tennis_club')" />
                        <Frame class="b-act-mosaic__b" src="img/activities/teniski-teren-scaled.webp" :alt="t('activities.tennis_court')" ratio="4 / 5" sizes="(min-width: 1024px) 32vw, 100vw" reveal :caption="t('activities.tennis_court')" :delay="1" />
                        <Frame class="b-act-mosaic__c" src="img/activities/kosarkarski-teren-scaled.webp" :alt="t('activities.basketball_court')" ratio="4 / 5" sizes="(min-width: 1024px) 32vw, 50vw" reveal :caption="t('activities.basketball_court')" :delay="2" />
                        <Frame class="b-act-mosaic__d" src="img/activities/edited5-scaled.webp" :alt="t('activities.football_pitch')" ratio="4 / 5" sizes="(min-width: 1024px) 32vw, 50vw" reveal :caption="t('activities.football_pitch')" :delay="3" />
                    </div>
                </div>
            </section>

            <!-- Marquee band -->
            <div class="b-act-band">
                <Marquee :items="marquee" tone="sun" tilt />
            </div>

            <!-- Showcase + fitness -->
            <section class="b-section b-tone-bone b-act-fit" style="padding-top: clamp(48px, 7vw, 110px)">
                <div class="b-wrap">
                    <ul class="b-act-trio" :aria-label="t('activities.sport')">
                        <li><Frame src="img/activities/slika-9-440x550.webp" :alt="ml({ en: 'Tennis', mk: 'Тенис', sr: 'Tenis', tr: 'Tenis', sq: 'Tenis' })" ratio="4 / 5" sizes="(min-width: 1024px) 30vw, 70vw" reveal round /></li>
                        <li><Frame src="img/activities/slika-10-440x550.webp" :alt="t('activities.sport')" ratio="4 / 5" sizes="(min-width: 1024px) 30vw, 70vw" reveal round :delay="1" /></li>
                        <li><Frame src="img/activities/image00003-440x550.webp" :alt="t('activities.our_facilities')" ratio="4 / 5" sizes="(min-width: 1024px) 30vw, 70vw" reveal round :delay="2" /></li>
                    </ul>

                    <div class="b-grid b-act-fit__grid">
                        <div class="b-act-fit__media">
                            <Frame src="img/activities/Fitness3-440x550.webp" :alt="t('activities.fitness_title')" ratio="4 / 5" sizes="(min-width: 1024px) 34vw, 80vw" reveal round />
                            <div class="b-act-fit__small">
                                <Frame src="img/activities/Fitness2-440x550.webp" :alt="t('activities.cardio_equipment')" ratio="4 / 5" sizes="(min-width: 1024px) 18vw, 45vw" reveal round :delay="2" />
                            </div>
                        </div>
                        <div class="b-act-fit__body">
                            <SectionHead index="02" :eyebrow="t('activities.premium_fitness')" :title="t('activities.fitness_title')" />
                            <div v-reveal class="b-prose">
                                <p>{{ t('activities.fitness_desc') }}</p>
                                <p>{{ t('activities.fitness_desc2') }}</p>
                            </div>
                            <Timetable :rows="fitnessHours" size="lg" />
                        </div>
                    </div>
                </div>
            </section>

            <!-- Facilities -->
            <section class="b-section b-tone-bone" style="padding-top: 0">
                <div class="b-wrap">
                    <SectionHead index="03" :eyebrow="t('activities.what_we_offer')" :title="t('activities.our_facilities')" />
                    <ol class="b-act-feat">
                        <li v-for="(key, i) in features" :key="key" v-reveal :style="{ '--d': i % 4 }">
                            <span class="b-index">{{ pad(i + 1) }}</span>
                            <span>{{ t(`activities.${key}`) }}</span>
                        </li>
                        <li v-reveal class="b-act-feat__cta" style="--d: 3">
                            <a href="#book-court"><span class="b-index">✺</span><span>{{ t('activities.book_court') }}</span><Icon name="arrow-down" /></a>
                        </li>
                    </ol>
                </div>
            </section>

            <!-- Court booking -->
            <section id="book-court" class="b-section b-tone-night b-act-book" aria-labelledby="b-book-title">
                <div class="b-wrap b-grid">
                    <div class="b-act-book__aside">
                        <p class="b-head__top b-label"><span class="b-head__index">(04)</span><span>{{ t('activities.tennis_club') }}</span></p>
                        <div class="b-cq">
                            <FitText id="b-book-title" tag="h2" :text="t('activities.book_court')" cq :anim="false" max="7rem" :min-chars="6" :min-chars-wide="8" />
                        </div>
                        <p class="b-lead b-soft">{{ t('activities.book_court_desc') }}</p>
                        <Timetable :rows="courtHours" />
                        <a v-if="site.contact?.phone_href" :href="site.contact.phone_href" class="b-more">{{ site.contact.phone }} <Icon name="phone" class="b-more__icon" /></a>
                    </div>
                    <div class="b-act-book__card b-tone-bone">
                        <CourtBooking :courts="courts" />
                    </div>
                </div>
            </section>

            <!-- Come visit / switch to SPA -->
            <section class="b-section b-tone-concrete b-act-next">
                <div class="b-wrap b-act-next__grid">
                    <div class="b-act-next__text">
                        <p class="b-label b-muted"><span class="b-index">(✺)</span>&nbsp; {{ t('activities.spend_quality_time') }}</p>
                        <div class="b-cq">
                            <FitText tag="h2" :text="t('activities.come_visit')" cq :anim="false" max="8rem" :min-chars="7" :min-chars-wide="9" />
                        </div>
                    </div>
                    <button type="button" class="b-act-next__card" @click="switchTo('spa')">
                        <span class="b-act-next__media"><img v-defer loading="lazy" decoding="async" v-bind="responsiveImage('img/spa/DSC_4700-scaled.webp', '(min-width: 1024px) 40vw, 100vw')" alt="" width="1200" height="800"></span>
                        <span class="b-act-next__body">
                            <span class="b-index">(02)</span>
                            <span class="b-act-next__name">{{ t('activities.spa') }}</span>
                            <span class="b-label">{{ t('activities.spa_tab_desc') }}</span>
                        </span>
                        <span class="b-act-next__go"><Icon name="arrow-up-right" /></span>
                    </button>
                </div>
            </section>
        </div>

        <!-- ================================================================ SPA -->
        <div v-show="tab === 'spa'" id="b-panel-spa" role="tabpanel" aria-labelledby="b-tab-spa" class="b-actpanel">
            <!-- Intro -->
            <section class="b-section b-tone-night b-act-spa">
                <div class="b-wrap b-grid b-act-spa__grid">
                    <div class="b-act-spa__body">
                        <SectionHead index="01" :eyebrow="`${t('activities.spa')} & Wellness`" :title="t('activities.spa_title')" />
                        <p v-reveal class="b-lead b-soft b-act-spa__lead">{{ t('activities.spa_intro') }}</p>
                        <Timetable :rows="spaHours" size="lg" />
                    </div>
                    <div class="b-act-spa__media">
                        <Frame src="img/spa/DSC_4700-scaled.webp" :alt="t('activities.spa_title')" ratio="4 / 5" pos="35% 50%" sizes="(min-width: 1024px) 45vw, 100vw" reveal parallax round />
                        <div class="b-act-spa__small">
                            <Frame src="img/spa/spa_2.webp" :alt="ml({ en: 'Wellness', mk: 'Велнес', sr: 'Wellness', tr: 'Wellness', sq: 'Mirëqenie' })" ratio="1 / 1" sizes="(min-width: 1024px) 18vw, 40vw" reveal round :delay="2" />
                        </div>
                        <SunMark class="b-act-spa__sun b-sun-spin" />
                    </div>
                </div>
            </section>

            <!-- Services -->
            <section class="b-section b-tone-bone">
                <div class="b-wrap">
                    <SectionHead index="02" :eyebrow="t('activities.our_services')" :title="t('activities.spa_services_title')" />
                    <ol class="b-act-svc">
                        <li v-for="(item, i) in services" :key="item.image" class="b-act-svc__item">
                            <Frame :src="item.image" :alt="item.title" ratio="4 / 3" :pos="item.pos" sizes="(min-width: 1024px) 31vw, (min-width: 768px) 46vw, 100vw" reveal round :delay="i" />
                            <div v-reveal class="b-act-svc__body" :style="{ '--d': i }">
                                <span class="b-act-svc__num" aria-hidden="true">{{ pad(i + 1) }}</span>
                                <h3 class="b-act-svc__title">{{ item.title }}</h3>
                                <p class="b-soft">{{ item.text }}</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </section>

            <!-- Gallery -->
            <section class="b-section b-tone-bone" style="padding-top: 0" :aria-label="L.openGallery">
                <div class="b-wrap">
                    <ul class="b-act-spagal">
                        <li v-for="(img, i) in spaGallery" :key="img.src" v-reveal="'clip'" :style="{ '--d': i }">
                            <button type="button" class="b-gal__btn" :aria-label="`${L.openGallery}: ${img.alt}`" @click="lightbox = i">
                                <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage(img.src, i === 0 ? '(min-width: 1024px) 60vw, 100vw' : '(min-width: 1024px) 30vw, 50vw')" :alt="img.alt" width="1200" height="800">
                                <span class="b-chip b-chip--glass">{{ pad(i + 1) }}</span>
                                <span class="b-gal__zoom"><Icon name="expand" /></span>
                            </button>
                        </li>
                    </ul>
                </div>
            </section>

            <!-- Spa CTA -->
            <section class="b-section b-tone-night b-act-spacta" aria-labelledby="b-spa-cta">
                <SunMark class="b-act-spacta__sun" />
                <div class="b-wrap b-act-next__grid">
                    <div class="b-act-next__text">
                        <p class="b-label b-muted"><span class="b-index">(✺)</span>&nbsp; {{ t('activities.spa') }} & Wellness</p>
                        <div class="b-cq">
                            <FitText id="b-spa-cta" tag="h2" :text="t('activities.spa_cta_title')" cq :anim="false" max="8rem" :min-chars="13" :min-chars-wide="13" />
                        </div>
                        <p class="b-lead b-soft">{{ t('activities.spa_cta_desc') }}</p>
                        <div class="b-cta__actions">
                            <Btn href="/contacts" size="lg" :label="t('activities.book_appointment')" />
                            <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" variant="ghost" icon="phone" size="lg" :label="site.contact.phone" />
                        </div>
                        <a v-if="spaMail" :href="`mailto:${spaMail}`" class="b-link b-act-spacta__mail">{{ spaMail }}</a>
                    </div>
                    <button type="button" class="b-act-next__card" @click="switchTo('sport')">
                        <span class="b-act-next__media"><img v-defer loading="lazy" decoding="async" v-bind="responsiveImage('img/activities/teniski-teren-scaled.webp', '(min-width: 1024px) 40vw, 100vw')" alt="" width="1067" height="1600" style="object-position: 50% 70%"></span>
                        <span class="b-act-next__body">
                            <span class="b-index">(01)</span>
                            <span class="b-act-next__name">{{ t('activities.sport') }}</span>
                            <span class="b-label">{{ t('activities.sport_desc') }}</span>
                        </span>
                        <span class="b-act-next__go"><Icon name="arrow-up-right" /></span>
                    </button>
                </div>
            </section>

            <Lightbox v-model="lightbox" :images="spaGallery" />
        </div>
    </Layout>
</template>

<style>
/* ---------- Split hero ---------- */
.b-ahero__panes { position: absolute; inset: 0; z-index: -1; display: grid; grid-template-rows: 1fr 1fr; background: var(--b-concrete); }
@media (min-width: 769px) { .b-ahero__panes { grid-template-rows: none; grid-template-columns: 1fr 1fr; } }
.b-ahero__pane { position: relative; overflow: hidden; cursor: pointer; isolation: isolate; }
.b-ahero__pane > img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: var(--pos, 50% 50%);
    animation: b-hero-in 1.8s var(--b-ease-out) backwards;
    transition: transform 1.2s var(--b-ease-out);
}
.b-ahero__pane::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
        linear-gradient(180deg, rgba(15, 15, 14, 0.7) 0%, rgba(15, 15, 14, 0.15) 28%, rgba(15, 15, 14, 0) 45%),
        linear-gradient(0deg, rgba(15, 15, 14, 0.9) 0%, rgba(15, 15, 14, 0.35) 34%, rgba(15, 15, 14, 0.05) 70%);
    transition: background-color var(--b-dur-slow) var(--b-ease);
}
.b-ahero__pane + .b-ahero__pane { border-top: 1px solid rgba(238, 233, 223, 0.25); }
@media (min-width: 769px) { .b-ahero__pane + .b-ahero__pane { border-top: 0; border-left: 1px solid rgba(238, 233, 223, 0.25); } }
@media (max-width: 768px) {
    /* stacked: the first pane only needs the header scrim, the second only the title scrim */
    .b-ahero__pane:first-child::after { background: linear-gradient(180deg, rgba(15, 15, 14, 0.75) 0%, rgba(15, 15, 14, 0.1) 40%, rgba(15, 15, 14, 0.35) 100%); }
    .b-ahero__pane:last-child::after { background: linear-gradient(180deg, rgba(15, 15, 14, 0.4) 0%, rgba(15, 15, 14, 0.15) 30%, rgba(15, 15, 14, 0.92) 100%); }
}
.b-ahero__label {
    position: absolute;
    z-index: 1;
    left: var(--b-gutter);
    right: var(--b-gutter);
    top: calc(var(--b-header-h) + clamp(20px, 6vh, 72px));
    display: grid;
    justify-items: start;
    gap: 10px;
    color: var(--b-bone);
    text-shadow: 0 1px 22px rgba(0, 0, 0, 0.35);
    animation: b-rise-soft 1s var(--b-ease-out) 350ms both;
}
.b-ahero__pane:last-child .b-ahero__label { animation-delay: 480ms; }
@media (max-width: 768px) {
    .b-ahero__pane:last-child .b-ahero__label { top: 18px; }
}
.b-ahero__btn { display: inline-flex; align-items: center; gap: clamp(10px, 1.2vw, 18px); text-align: left; }
.b-ahero__word {
    font-family: var(--b-font-display);
    font-size: clamp(2rem, 4.6vw, 5rem);
    font-weight: 700;
    line-height: 0.9;
    letter-spacing: -0.04em;
    text-transform: uppercase;
}
.b-ahero__go {
    display: grid;
    place-items: center;
    width: clamp(40px, 3.6vw, 56px);
    height: clamp(40px, 3.6vw, 56px);
    flex: none;
    border: 1px solid rgba(238, 233, 223, 0.5);
    border-radius: 50%;
    transition: background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease), border-color var(--b-dur) var(--b-ease), transform var(--b-dur) var(--b-ease);
}
.b-ahero__go svg { width: 45%; height: 45%; }
.b-ahero__desc { color: rgba(238, 233, 223, 0.85); }
.b-ahero__pane.is-active .b-ahero__go { background: var(--b-sun); border-color: var(--b-sun); color: var(--b-night); }
@media (hover: hover) {
    .b-ahero__pane:hover > img { transform: scale(1.04); }
    .b-ahero__pane:hover .b-ahero__go { background: var(--b-bone); border-color: var(--b-bone); color: var(--b-night); transform: translateY(4px); }
    .b-ahero__panes:has(.b-ahero__pane:hover) .b-ahero__pane:not(:hover)::after { background-color: rgba(15, 15, 14, 0.45); }
}
.b-ahero__sun {
    position: absolute;
    z-index: 2;
    left: 50%;
    top: 50%;
    width: clamp(54px, 7vw, 112px);
    color: var(--b-sun);
    translate: -50% -50%;
    pointer-events: none;
    animation: b-spin 40s linear infinite;
}
@media (max-width: 768px) { .b-ahero__sun { left: auto; right: var(--b-gutter); translate: 0 -50%; } }
.b-ahero__foot { position: relative; pointer-events: none; }
.b-ahero__foot > * { pointer-events: auto; }

/* ---------- Tabs ---------- */
.b-acttabs { position: relative; z-index: 1; padding-top: calc(var(--b-section) * 0.55 + 3vw); }
.b-acttabs__list { position: relative; display: grid; grid-template-columns: 1fr 1fr; border-bottom: 1px solid var(--b-line); }
.b-acttabs__tab {
    display: grid;
    justify-items: start;
    align-content: start;
    gap: 8px;
    padding: 0 12px clamp(18px, 2.4vw, 32px) 0;
    text-align: left;
    color: var(--b-fg-muted);
    transition: color var(--b-dur) var(--b-ease);
}
.b-acttabs__tab + .b-acttabs__tab { padding-left: clamp(12px, 2vw, 32px); border-left: 1px solid var(--b-line); }
.b-acttabs__name {
    font-family: var(--b-font-display);
    font-size: clamp(1.5rem, 4.6vw, 4.6rem);
    font-weight: 600;
    line-height: 0.95;
    letter-spacing: -0.04em;
    text-transform: uppercase;
}
.b-acttabs__desc { color: inherit; }
.b-acttabs__tab .b-index { color: inherit; }
.b-acttabs__tab[aria-selected='true'] { color: var(--b-fg); }
.b-acttabs__tab[aria-selected='true'] .b-index { color: var(--b-sun); }
.b-acttabs__tab:focus-visible { outline-offset: -2px; }
@media (hover: hover) { .b-acttabs__tab:not([aria-selected='true']):hover { color: var(--b-fg-soft); } }
.b-acttabs__bar {
    position: absolute;
    left: 0;
    bottom: -2px;
    width: 50%;
    height: 3px;
    background: var(--b-sun);
    transform: translateX(calc(var(--x, 0) * 100%));
    transition: transform var(--b-dur-slow) var(--b-ease);
}
.b-actpanel { scroll-margin-top: var(--b-header-h); }
#b-act-tabs { scroll-margin-top: 0; }

/* ---------- Courts ---------- */
.b-act-courts { padding-top: clamp(56px, 7vw, 110px); }
.b-act-courts__grid { row-gap: clamp(40px, 6vw, 72px); }
.b-act-courts__text { display: grid; gap: clamp(28px, 3vw, 40px); align-content: start; }
@media (min-width: 1024px) {
    .b-act-courts__text { grid-column: 1 / span 5; }
    .b-act-board { grid-column: 7 / -1; }
}
.b-act-board { border-top: 1px solid var(--b-line); counter-reset: none; }
.b-act-board li {
    --n: clamp(2.9rem, 6.4vw, 6.6rem);
    display: grid;
    grid-template-columns: calc(var(--n) * 1.62) minmax(0, 1fr);
    align-items: center;
    gap: clamp(12px, 2vw, 28px);
    padding: clamp(10px, 1.4vw, 18px) 0;
    border-bottom: 1px solid var(--b-line);
}
.b-act-board__n {
    font-family: var(--b-font-display);
    font-size: var(--n);
    font-weight: 200;
    line-height: 0.85;
    letter-spacing: -0.07em;
    color: var(--b-sun);
}
.b-act-board__n--sun svg { width: 0.62em; height: 0.62em; animation: b-spin 30s linear infinite; }
.b-act-board__label { font-family: var(--b-font-display); font-size: clamp(1.05rem, 1.8vw, 1.7rem); font-weight: 500; line-height: 1.12; letter-spacing: -0.025em; }

.b-act-mosaic { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--b-gap); margin-top: clamp(56px, 8vw, 120px); }
.b-act-mosaic__a,
.b-act-mosaic__b { grid-column: 1 / -1; }
.b-act-mosaic .b-act-mosaic__a { aspect-ratio: 16 / 9; }
.b-act-mosaic .b-act-mosaic__b { aspect-ratio: 4 / 3; }
@media (min-width: 1024px) {
    .b-act-mosaic { grid-template-columns: repeat(12, minmax(0, 1fr)); grid-template-areas: 'a a a a a a a a b b b b' 'c c c c d d d d b b b b'; }
    .b-act-mosaic .b-act-mosaic__a { grid-area: a; aspect-ratio: 16 / 7.5; }
    .b-act-mosaic .b-act-mosaic__b { grid-area: b; aspect-ratio: auto; height: 100%; }
    .b-act-mosaic .b-act-mosaic__c { grid-area: c; aspect-ratio: 4 / 3; }
    .b-act-mosaic .b-act-mosaic__d { grid-area: d; aspect-ratio: 4 / 3; }
}

.b-act-band { position: relative; background: linear-gradient(var(--b-night) 50%, var(--b-bone) 50%); overflow-x: clip; }

/* ---------- Showcase + fitness ---------- */
.b-act-trio { display: grid; grid-auto-flow: column; grid-auto-columns: min(72%, 300px); gap: var(--b-gap); overflow-x: auto; scroll-snap-type: x mandatory; margin-inline: calc(var(--b-gutter) * -1); padding-inline: var(--b-gutter); scrollbar-width: none; }
.b-act-trio::-webkit-scrollbar { display: none; }
.b-act-trio > li { scroll-snap-align: start; }
@media (min-width: 768px) {
    .b-act-trio { grid-auto-flow: row; grid-template-columns: repeat(3, minmax(0, 1fr)); overflow: visible; margin-inline: 0; padding-inline: 0; align-items: start; }
    .b-act-trio > li:nth-child(2) { margin-top: clamp(40px, 8vw, 140px); }
    .b-act-trio > li:nth-child(3) { margin-top: clamp(20px, 4vw, 70px); }
}
.b-act-fit__grid { margin-top: clamp(80px, 11vw, 180px); row-gap: clamp(48px, 6vw, 72px); align-items: center; }
.b-act-fit__media { position: relative; padding-right: 22%; }
.b-act-fit__small { position: absolute; right: 0; bottom: -8%; width: 42%; box-shadow: 0 24px 60px rgba(15, 15, 14, 0.25); border-radius: var(--b-r); }
.b-act-fit__body { display: grid; gap: clamp(24px, 3vw, 36px); align-content: start; }
.b-act-fit__body .b-head { margin-bottom: 0; }
@media (min-width: 1024px) {
    .b-act-fit__media { grid-column: 1 / span 6; }
    .b-act-fit__body { grid-column: 8 / -1; }
}

.b-act-feat { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); border-top: 1px solid var(--b-line); }
@media (min-width: 768px) { .b-act-feat { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (min-width: 1280px) { .b-act-feat { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.b-act-feat__cta { padding: 0 !important; border-bottom: 0 !important; }
.b-act-feat__cta a {
    position: relative;
    display: grid;
    gap: 14px;
    align-content: space-between;
    height: 100%;
    padding: 18px 16px 20px;
    border-radius: var(--b-r-sm);
    background: var(--b-sun);
    color: var(--b-night);
    transition: background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease);
}
.b-act-feat__cta .b-index { color: inherit; }
.b-act-feat__cta svg { position: absolute; right: 16px; top: 16px; width: 22px; height: 22px; transition: transform var(--b-dur) var(--b-ease); }
@media (hover: hover) {
    .b-act-feat__cta a:hover { background: var(--b-night); color: var(--b-bone); }
    .b-act-feat__cta a:hover svg { transform: translateY(4px); }
}
.b-act-feat li {
    display: grid;
    gap: 14px;
    align-content: space-between;
    min-height: clamp(116px, 10vw, 156px);
    padding: 18px 16px 20px 0;
    border-bottom: 1px solid var(--b-line);
    font-family: var(--b-font-display);
    font-size: clamp(1rem, 1.4vw, 1.3rem);
    font-weight: 500;
    letter-spacing: -0.02em;
    line-height: 1.15;
    overflow-wrap: anywhere;
}

/* ---------- Booking ---------- */
.b-act-book .b-grid { row-gap: clamp(36px, 5vw, 56px); }
.b-act-book__aside { display: grid; gap: clamp(20px, 2.4vw, 30px); align-content: start; justify-items: start; }
.b-act-book__aside > * { width: 100%; }
.b-act-book__aside .b-more { width: auto; }
.b-act-book__aside .b-cq { max-width: 36rem; }
.b-act-book__card { padding: clamp(20px, 3.6vw, 52px); border-radius: var(--b-r-lg); }
@media (min-width: 1024px) {
    .b-act-book__aside { grid-column: 1 / span 4; position: sticky; top: calc(var(--b-header-h) + 32px); align-self: start; }
    .b-act-book__card { grid-column: 6 / -1; }
}
@media (min-width: 1280px) { .b-act-book__card { grid-column: 6 / span 7; } }

/* ---------- Next (switch tab) ---------- */
.b-act-next__grid { display: grid; gap: clamp(36px, 5vw, 72px); align-items: end; }
@media (min-width: 1024px) { .b-act-next__grid { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); } }
.b-act-next__text { display: grid; gap: clamp(20px, 2.6vw, 32px); }
.b-act-next__card {
    position: relative;
    isolation: isolate;
    display: grid;
    align-content: end;
    min-height: clamp(260px, 30vw, 420px);
    overflow: hidden;
    padding: clamp(18px, 2.4vw, 30px);
    border-radius: var(--b-r-lg);
    text-align: left;
    color: var(--b-bone);
    background: var(--b-night);
}
.b-act-next__media { position: absolute; inset: 0; z-index: -1; }
.b-act-next__media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--b-ease-out); }
.b-act-next__media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(0deg, rgba(15, 15, 14, 0.85), rgba(15, 15, 14, 0.1) 70%); }
.b-act-next__body { display: grid; gap: 8px; justify-items: start; }
.b-act-next__name { font-family: var(--b-font-display); font-size: clamp(2.4rem, 5vw, 5rem); font-weight: 700; line-height: 0.9; letter-spacing: -0.045em; text-transform: uppercase; }
.b-act-next__go { position: absolute; top: clamp(18px, 2.4vw, 30px); right: clamp(18px, 2.4vw, 30px); display: grid; place-items: center; width: 52px; height: 52px; border-radius: 50%; background: var(--b-sun); color: var(--b-night); transition: transform var(--b-dur) var(--b-ease), background-color var(--b-dur) var(--b-ease); }
.b-act-next__go svg { width: 20px; height: 20px; }
@media (hover: hover) {
    .b-act-next__card:hover .b-act-next__media img { transform: scale(1.06); }
    .b-act-next__card:hover .b-act-next__go { transform: rotate(45deg); background: var(--b-bone); }
}

/* ---------- SPA ---------- */
.b-act-spa { padding-top: clamp(56px, 7vw, 110px); }
.b-act-spa__grid { row-gap: clamp(56px, 7vw, 96px); align-items: center; }
.b-act-spa__body { display: grid; gap: clamp(24px, 3vw, 36px); align-content: start; }
.b-act-spa__body .b-head { margin-bottom: 0; }
.b-act-spa__lead { max-width: 46ch; }
.b-act-spa__media { position: relative; padding-left: 14%; }
.b-act-spa__small { position: absolute; left: 0; bottom: -7%; width: 40%; border-radius: var(--b-r); box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45); }
.b-act-spa__sun { position: absolute; right: -12px; top: -24px; width: clamp(64px, 8vw, 120px); color: var(--b-sun); z-index: 2; }
@media (min-width: 1024px) {
    .b-act-spa__body { grid-column: 1 / span 6; }
    .b-act-spa__media { grid-column: 8 / -1; }
}
.b-act-spagal { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--b-gap); }
.b-act-spagal > li:first-child { grid-column: 1 / -1; }
.b-act-spagal > li:first-child .b-gal__btn { aspect-ratio: 16 / 10; }
@media (min-width: 1024px) {
    .b-act-spagal { grid-template-columns: repeat(12, minmax(0, 1fr)); grid-template-rows: auto auto; }
    .b-act-spagal > li:first-child { grid-column: 1 / span 8; grid-row: 1 / span 2; }
    .b-act-spagal > li:first-child .b-gal__btn { aspect-ratio: auto; height: 100%; min-height: 100%; }
    .b-act-spagal > li:not(:first-child) { grid-column: 9 / -1; }
}
.b-act-svc { display: grid; gap: clamp(48px, 6vw, 72px) var(--b-gap); }
@media (min-width: 768px) { .b-act-svc { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 1024px) {
    .b-act-svc { grid-template-columns: repeat(3, minmax(0, 1fr)); column-gap: clamp(20px, 2.4vw, 40px); align-items: start; }
    .b-act-svc__item:nth-child(2) { margin-top: clamp(48px, 7vw, 120px); }
    .b-act-svc__item:nth-child(3) { margin-top: clamp(24px, 3.5vw, 60px); }
}
.b-act-svc__item { display: grid; gap: clamp(18px, 2vw, 26px); align-content: start; }
.b-act-svc__body { display: grid; gap: 12px; padding-top: 16px; border-top: 1px solid var(--b-line-strong); }
.b-act-svc__num { font-family: var(--b-font-display); font-size: clamp(3rem, 5vw, 5rem); font-weight: 200; line-height: 0.85; letter-spacing: -0.07em; }
.b-act-svc__title { font-size: var(--b-fs-h3); font-weight: 500; letter-spacing: -0.03em; }
.b-act-svc__body .b-soft { max-width: 44ch; }

/* lightbox thumbnails (same look as Rooms/Show) */
.b-act-spagal .b-gal__btn { position: relative; display: block; width: 100%; aspect-ratio: 4 / 3; overflow: hidden; border-radius: var(--b-r); background: var(--b-concrete); cursor: zoom-in; }
.b-act-spagal .b-gal__btn img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--b-ease-out); }
.b-act-spagal .b-chip { position: absolute; left: 12px; top: 12px; }
.b-act-spagal .b-gal__zoom { position: absolute; right: 12px; bottom: 12px; display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; background: var(--b-bone); color: var(--b-night); transition: background-color var(--b-dur) var(--b-ease), transform var(--b-dur) var(--b-ease); }
.b-act-spagal .b-gal__zoom svg { width: 18px; height: 18px; }
@media (hover: hover) {
    .b-act-spagal .b-gal__btn:hover img { transform: scale(1.05); }
    .b-act-spagal .b-gal__btn:hover .b-gal__zoom { background: var(--b-sun); transform: scale(1.08); }
}
.b-act-spacta { overflow: hidden; }
.b-act-spacta__sun { position: absolute; left: -10vw; bottom: -18vw; width: 44vw; max-width: 680px; color: rgba(242, 183, 27, 0.07); pointer-events: none; animation: b-spin 90s linear infinite; }
.b-act-spacta__mail { justify-self: start; color: var(--b-fg-soft); font-family: var(--b-font-mono); font-size: 0.875rem; letter-spacing: 0.04em; }
</style>
