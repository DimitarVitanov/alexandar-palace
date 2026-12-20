<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useHero } from '@/composables/useResponsiveImage';
import Layout from '../Layout.vue';
import { useB, asset, pad } from '../composables/useB';
import { vReveal } from '../directives';
import SectionHead from '../Components/SectionHead.vue';
import RevealText from '../Components/RevealText.vue';
import FitText from '../Components/FitText.vue';
import Frame from '../Components/Frame.vue';
import Stat from '../Components/Stat.vue';
import RingBadge from '../Components/RingBadge.vue';
import OpenNow from '../Components/OpenNow.vue';
import VenueGallery from '../Components/VenueGallery.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';
import SunMark from '../Components/SunMark.vue';

const props = defineProps({
    galleryImages: { type: Array, default: () => [] },
    dishes: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, site, L } = useB();

// Hero image preloaded by the server (App\Support\HeroImage, 100vw): a 1920×500 panorama,
// shown as a full-bleed strip under the title instead of being blown up behind it
const heroImg = useHero();
const pano = computed(() => heroImg(asset('img/tennis-restaurant/tennis-court-banner.webp')));

const tr = (key) => t(`tennisRestaurant.${key}`);

const features = computed(() => [
    { title: tr('great_coffee'), text: tr('coffee_desc'), glyph: '<path d="M4 9.5h12.5v4.5a6 6 0 0 1-6 6h-.5a6 6 0 0 1-6-6V9.5z"/><path d="M16.5 11.2h1.3a2.6 2.6 0 0 1 0 5.2h-1.6"/><path d="M8.2 3.6c-.9 1.1.9 2 0 3.2M12.2 3.6c-.9 1.1.9 2 0 3.2"/>' },
    { title: tr('fresh_drinks'), text: tr('drinks_desc'), glyph: '<path d="M5.5 6.5h13l-1.8 13.5H7.3z"/><path d="M6.2 11h11.6"/><path d="M13.5 6.5l3-4.5h2.5"/><circle cx="17.6" cy="6.6" r="2.4"/>' },
    { title: tr('birthdays_events'), text: tr('events_desc'), glyph: '<path d="M12 2.8a6.2 6.2 0 0 1 6.2 6.2c0 4.1-3.6 7.3-6.2 7.3S5.8 13.1 5.8 9A6.2 6.2 0 0 1 12 2.8z"/><path d="M11.1 16.3l-.6 1.4h3l-.6-1.4M12 17.7c0 1.6-2.2 1.9-2.2 3.5"/><path d="M9.2 7.2a3 3 0 0 1 2-1.9"/>' },
]);
const occasions = computed(() => [tr('birthday_parties'), tr('family_gatherings'), tr('private_events'), tr('corporate_celebrations')]);
const gallery = computed(() => props.galleryImages.map((file, i) => ({ src: `img/tennis-restaurant/${file}`, alt: `${tr('gallery_title')} — ${L.value.photo} ${i + 1}` })));
const reception = computed(() => (/24\s*\/\s*7/.test(String(site.value.contact?.reception_hours || '')) ? '24/7' : ''));
</script>

<template>
    <Layout
        :title="seo?.title || tr('page_title')"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
        :hideBookingSection="true"
    >
        <!-- ============ HERO: title + courtside panorama ============ -->
        <section class="b-tr-hero b-tone-night" aria-labelledby="b-tr-title">
            <div class="b-wrap b-tr-hero__head">
                <div class="b-tr-hero__top b-label">
                    <span>(05) <span class="b-tr-hero__sub">&nbsp;{{ tr('hero_subtitle') }}</span></span>
                    <OpenNow :hours="site.hours?.tennis_restaurant" />
                </div>
                <div class="b-tr-hero__row">
                    <p class="b-phero__eyebrow b-label"><span class="b-dot"></span>{{ tr('welcome_to') }}</p>
                    <div class="b-feature__actions b-tr-hero__actions">
                        <Btn href="/contacts" :label="tr('plan_event')" />
                        <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" variant="ghost" icon="phone" :label="L.call" :aria-label="`${L.call}: ${site.contact.phone}`" />
                    </div>
                </div>
                <FitText id="b-tr-title" tag="h1" class="b-tr-hero__title" :text="tr('hero_title')" max="12.5rem" :min-chars="10" :min-chars-wide="12" />
            </div>
            <figure class="b-tr-hero__pano">
                <img v-bind="pano" :alt="tr('page_title')" width="1920" height="500">
                <Link href="/activities" class="b-tr-hero__pin b-chip b-chip--glass b-chip--lg"><SunMark class="b-tr-hero__sun" />{{ t('activities.tennis_club') }}<span v-if="site.hours?.sport_courts" class="b-num">· {{ site.hours.sport_courts }}</span><Icon name="arrow-up-right" /></Link>
            </figure>
        </section>

        <!-- ============ 01 · INTRO ============ -->
        <section class="b-section b-tone-bone b-tr-intro">
            <div class="b-wrap b-grid">
                <div class="b-tr-intro__text">
                    <p class="b-head__top b-label"><span class="b-head__index">(01)</span><span>{{ tr('intro_title') }}</span></p>
                    <RevealText tag="h2" class="b-h2 b-tr-intro__title" :text="tr('coffee_quote')" />
                    <p v-reveal class="b-tr-intro__lead">{{ tr('intro_text') }}</p>
                    <div class="b-stats b-tr-intro__stats" style="--cols: 2">
                        <Stat :value="100" suffix="%" :label="tr('fresh_ingredients')" />
                        <Stat :value="5" suffix="★" :label="tr('service_rating')" />
                    </div>
                </div>
                <div class="b-tr-intro__media">
                    <div class="b-tr-intro__big">
                        <Frame src="img/tennis-restaurant/5C8B3760-FC2B-4EAD-B731-9663CD55A9D9-2048x2048.webp" :alt="tr('great_coffee')" ratio="4 / 5" pos="50% 40%" sizes="(min-width: 1024px) 40vw, 86vw" reveal parallax round />
                    </div>
                    <div class="b-tr-intro__small">
                        <Frame src="img/tennis-restaurant/IMG_2602-1536x2048.webp" :alt="tr('fresh_drinks')" ratio="1 / 1" pos="50% 62%" sizes="(min-width: 1024px) 18vw, 44vw" reveal :delay="2" round />
                    </div>
                    <RingBadge class="b-tr-intro__ball" tone="night" :text="`${tr('great_coffee')} · ${tr('fresh_drinks')} · ${tr('birthdays_events')}`" :repeat="1">
                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><circle cx="24" cy="24" r="21.5" /><path d="M8.5 9.5c6.5 4.5 9 9.6 9 14.5s-2.5 10-9 14.5M39.5 9.5c-6.5 4.5-9 9.6-9 14.5s2.5 10 9 14.5" /></svg>
                    </RingBadge>
                </div>
            </div>
        </section>

        <!-- ============ 02 · COFFEE, DRINKS, EVENTS ============ -->
        <section class="b-section b-tone-night">
            <div class="b-wrap">
                <SectionHead index="02" :eyebrow="tr('page_title')" :title="ml({ en: 'Coffee, drinks & celebrations', mk: 'Кафе, пијалоци и прослави', sr: 'Kafa, pića i proslave', tr: 'Kahve, içecekler ve kutlamalar', sq: 'Kafe, pije dhe festime' })" />
                <ol class="b-tr-feat">
                    <li v-for="(f, i) in features" :key="i" v-reveal class="b-tr-feat__card" :style="{ '--d': i }">
                        <div class="b-tr-feat__top">
                            <span class="b-tr-feat__glyph"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" v-html="f.glyph"></svg></span>
                            <span class="b-tr-feat__num" aria-hidden="true">{{ pad(i + 1) }}</span>
                        </div>
                        <h3 class="b-tr-feat__title">{{ f.title }}</h3>
                        <p class="b-tr-feat__text">{{ f.text }}</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ============ 03 · BIRTHDAYS & EVENTS ============ -->
        <section class="b-section b-tone-bone b-tr-events" aria-labelledby="b-tr-events-title">
            <div class="b-wrap b-grid">
                <div class="b-tr-events__media">
                    <Frame src="img/tennis-restaurant/IMG_8753-prp6uzwtgs0wq8y7xcdjftwjbwyvk1dwtmjwmw6bns.webp" :alt="tr('birthdays_events')" ratio="1 / 1" sizes="(min-width: 1024px) 36vw, 100vw" reveal round />
                    <span class="b-badge-sun b-tr-events__badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" v-html="features[2].glyph"></svg></span>
                </div>
                <div class="b-tr-events__body">
                    <p class="b-head__top b-label"><span class="b-head__index">(03)</span><span>{{ tr('birthdays_events') }}</span></p>
                    <RevealText id="b-tr-events-title" tag="h2" class="b-h2" :text="tr('celebrate_title')" />
                    <p v-reveal class="b-tr-events__text">{{ tr('events_desc') }}</p>
                    <ul class="b-tr-events__list">
                        <li v-for="(item, i) in occasions" :key="i" v-reveal :style="{ '--d': i }"><span class="b-tr-events__check"><Icon name="check" /></span>{{ item }}</li>
                    </ul>
                    <div><Btn href="/contacts" size="lg" :label="tr('plan_event')" /></div>
                </div>
            </div>
        </section>

        <!-- ============ 04 · QUOTE ============ -->
        <section class="b-section b-tone-concrete b-tr-quote">
            <div class="b-wrap b-grid">
                <span class="b-tr-quote__mark" aria-hidden="true">“</span>
                <figure class="b-tr-quote__fig">
                    <blockquote v-reveal class="b-tr-quote__text"><p>{{ tr('testimonial_text') }}</p></blockquote>
                    <figcaption v-reveal class="b-tr-quote__by b-label" style="--d: 2"><span class="b-tr-quote__line"></span>{{ tr('testimonial_author') }}</figcaption>
                </figure>
            </div>
        </section>

        <!-- ============ 05 · GALLERY ============ -->
        <section v-if="gallery.length" class="b-section b-tone-bone">
            <div class="b-wrap">
                <SectionHead index="05" :eyebrow="tr('our_gallery')" :title="tr('gallery_title')">
                    <template #aside><span class="b-label b-muted">{{ pad(gallery.length) }} {{ L.photos }}</span></template>
                </SectionHead>
                <VenueGallery :images="gallery" :cols="5" ratio="4 / 5" stagger :label="tr('gallery_title')" sizes="(min-width: 1024px) 20vw, 50vw" />
            </div>
        </section>

        <!-- ============ CTA ============ -->
        <section class="b-cta b-section b-tone-sun" aria-labelledby="b-tr-cta">
            <SunMark class="b-cta__sun" />
            <div class="b-wrap">
                <p class="b-head__top b-label" style="margin-bottom: clamp(28px, 4vw, 56px)"><span class="b-head__index">(✺)</span><span>{{ tr('page_title') }}</span></p>
                <div class="b-cta__grid">
                    <div v-reveal class="b-cq">
                        <FitText id="b-tr-cta" tag="h2" :text="tr('ready_experience')" cq :anim="false" max="8rem" :min-chars-wide="10" />
                    </div>
                    <div>
                        <p class="b-lead" style="color: var(--b-fg-soft)">{{ tr('visit_us') }}</p>
                        <div class="b-cta__actions">
                            <Btn href="/contacts" size="lg" :label="tr('get_in_touch')" />
                            <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" variant="ghost" icon="phone" size="lg" :label="site.contact.phone" />
                        </div>
                        <dl class="b-specs b-specs--3 b-tr-hours" style="margin-top: 36px">
                            <div v-if="site.hours?.tennis_restaurant"><dt class="b-label">{{ t('nav.tennis_restaurant') }}</dt><dd class="b-num">{{ site.hours.tennis_restaurant }}</dd></div>
                            <div v-if="site.hours?.sport_courts"><dt class="b-label">{{ t('activities.tennis_club') }}</dt><dd class="b-num">{{ site.hours.sport_courts }}</dd></div>
                            <div v-if="reception"><dt class="b-label">{{ L.reception }}</dt><dd>{{ reception }}</dd></div>
                        </dl>
                    </div>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Tennis Court Restaurant — page layout */
.b-tr-hero { position: relative; z-index: 2; padding-top: calc(var(--b-header-h) + 14px); overflow-x: clip; }
.b-tr-hero__top { display: flex; align-items: center; justify-content: space-between; gap: 12px; color: rgba(238, 233, 223, 0.85); animation: b-fade-in 900ms var(--b-ease-out) 300ms both; }
.b-tr-hero__row { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 18px 24px; margin-top: clamp(40px, 9vh, 120px); }
.b-tr-hero__row .b-phero__eyebrow { margin-bottom: 0; }
.b-tr-hero__actions { animation: b-rise-soft 1s var(--b-ease-out) 550ms backwards; }
.b-tr-hero__title { margin-top: clamp(18px, 2.4vw, 32px); margin-bottom: -0.36em; position: relative; z-index: 1; }
.b-tr-hero__head { position: relative; z-index: 1; }
.b-tr-hero__pano { position: relative; z-index: 0; overflow: hidden; aspect-ratio: 16 / 11; background: var(--b-concrete); }
@media (min-width: 640px) { .b-tr-hero__pano { aspect-ratio: 2 / 1; } }
@media (min-width: 1024px) { .b-tr-hero__pano { aspect-ratio: 1920 / 560; } }
.b-tr-hero__pano img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 46% 62%; animation: b-hero-in 1.8s var(--b-ease-out) backwards; }
.b-tr-hero__pano::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(15, 15, 14, 0.55), rgba(15, 15, 14, 0) 30%, rgba(15, 15, 14, 0) 70%, rgba(15, 15, 14, 0.35)); pointer-events: none; }
.b-tr-hero__pin { position: absolute; z-index: 1; left: var(--b-gutter); bottom: clamp(12px, 2vw, 24px); }
.b-tr-hero__sun { width: 14px; height: 14px; color: var(--b-sun); }
.b-tr-hero__pin svg:last-child { width: 14px; height: 14px; transition: transform var(--b-dur) var(--b-ease); }
@media (hover: hover) { .b-tr-hero__pin:hover svg:last-child { transform: rotate(45deg); } }
@media (max-width: 639px) {
    .b-tr-hero__row { margin-top: clamp(36px, 8vh, 72px); }
    .b-tr-hero__actions { width: 100%; }
    .b-tr-hero__sub { display: none; }
    .b-tr-hero__title { margin-bottom: -0.52em; }
    .b-tr-hero__actions .b-btn--ghost { display: none; }
}

/* Intro */
.b-tr-intro .b-grid { row-gap: clamp(56px, 8vw, 96px); align-items: center; }
.b-tr-intro__text { display: grid; gap: clamp(20px, 2.6vw, 34px); align-content: start; }
.b-tr-intro__title { max-width: 14ch; }
.b-tr-intro__lead { max-width: 46ch; font-size: var(--b-fs-lead); line-height: 1.5; color: var(--b-fg-soft); }
.b-tr-intro__stats { margin-top: clamp(8px, 2vw, 24px); }
.b-tr-intro__stats .b-stat__value sup { color: var(--b-night); }
.b-tr-intro__media { position: relative; padding: 0 0 clamp(56px, 10vw, 96px) 0; }
.b-tr-intro__big { width: 82%; margin-left: auto; }
.b-tr-intro__small { position: absolute; left: 0; bottom: 0; width: 44%; z-index: 1; rotate: -4deg; }
.b-tr-intro__small .b-frame { outline: clamp(5px, 0.7vw, 10px) solid var(--b-bone); }
.b-tr-intro__ball { position: absolute; z-index: 2; right: -2%; bottom: 4%; width: clamp(104px, 11vw, 168px); }
@media (min-width: 1024px) {
    .b-tr-intro__text { grid-column: 1 / span 6; }
    .b-tr-intro__media { grid-column: 8 / -1; }
}

/* Features */
.b-tr-feat { display: grid; gap: var(--b-gap); }
@media (min-width: 900px) {
    .b-tr-feat { grid-template-columns: repeat(3, minmax(0, 1fr)); grid-template-rows: auto minmax(clamp(90px, 11vw, 170px), 1fr) auto; row-gap: 0; }
    .b-tr-feat > .b-tr-feat__card { grid-row: span 3; grid-template-rows: subgrid; min-height: 0; row-gap: 18px; }
}
.b-tr-feat__card {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: grid;
    grid-template-rows: auto 1fr auto;
    gap: 18px;
    min-height: clamp(300px, 30vw, 440px);
    padding: clamp(22px, 2.6vw, 36px);
    border-radius: var(--b-r-lg);
    background: var(--b-concrete);
    transition: color var(--b-dur) var(--b-ease);
}
.b-tr-feat__card::before { content: ''; position: absolute; inset: 0; z-index: -1; background: var(--b-sun); transform: translateY(101%); transition: transform var(--b-dur-slow) var(--b-ease); }
.b-tr-feat__top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
.b-tr-feat__glyph { display: grid; place-items: center; width: clamp(56px, 5vw, 72px); aspect-ratio: 1; border-radius: 50%; background: var(--b-sun); color: var(--b-night); transition: background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease), transform var(--b-dur) var(--b-ease); }
.b-tr-feat__glyph svg { width: 48%; height: 48%; }
.b-tr-feat__num { font-family: var(--b-font-display); font-size: clamp(3.2rem, 6vw, 6rem); font-weight: 200; line-height: 0.8; letter-spacing: -0.07em; color: var(--b-sun); transition: color var(--b-dur) var(--b-ease); }
.b-tr-feat__title { align-self: end; font-size: clamp(1.35rem, 2.2vw, 2.1rem); font-weight: 500; letter-spacing: -0.035em; line-height: 1.04; }
.b-tr-feat__text { color: var(--b-fg-soft); max-width: 40ch; transition: color var(--b-dur) var(--b-ease); }
@media (hover: hover) {
    .b-tr-feat__card:hover { color: var(--b-night); }
    .b-tr-feat__card:hover::before { transform: none; }
    .b-tr-feat__card:hover .b-tr-feat__glyph { background: var(--b-night); color: var(--b-sun); transform: rotate(-10deg); }
    .b-tr-feat__card:hover .b-tr-feat__num,
    .b-tr-feat__card:hover .b-tr-feat__text { color: var(--b-night); }
}

/* Events */
.b-tr-events .b-grid { row-gap: clamp(40px, 6vw, 72px); align-items: center; }
.b-tr-events__media { position: relative; max-width: 560px; }
.b-tr-events__badge { position: absolute; top: clamp(14px, 2vw, 28px); right: clamp(14px, 2vw, 28px); width: clamp(72px, 7vw, 110px); }
.b-tr-events__badge svg { width: 42%; height: 42%; }
.b-tr-events__body { display: grid; gap: clamp(20px, 2.4vw, 30px); align-content: start; }
.b-tr-events__text { max-width: 50ch; font-size: var(--b-fs-lead); line-height: 1.5; color: var(--b-fg-soft); }
.b-tr-events__list { display: grid; border-top: 1px solid var(--b-line); }
@media (min-width: 640px) { .b-tr-events__list { grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 24px; } }
.b-tr-events__list li { display: flex; align-items: center; gap: 12px; padding: 14px 0; border-bottom: 1px solid var(--b-line); font-family: var(--b-font-display); font-size: clamp(0.98rem, 1.2vw, 1.12rem); font-weight: 500; letter-spacing: -0.02em; }
.b-tr-events__check { display: grid; place-items: center; flex: none; width: 30px; height: 30px; border-radius: 50%; background: var(--b-night); color: var(--b-sun); }
.b-tr-events__check svg { width: 15px; height: 15px; }
@media (min-width: 1024px) {
    .b-tr-events__media { grid-column: 1 / span 5; }
    .b-tr-events__body { grid-column: 7 / -1; }
}

/* Quote */
.b-tr-quote .b-grid { align-items: start; }
.b-tr-quote__mark { font-family: var(--b-font-display); font-size: clamp(7rem, 16vw, 15rem); font-weight: 800; line-height: 0.7; color: var(--b-sun); height: 0.55em; }
.b-tr-quote__fig { display: grid; gap: clamp(24px, 3vw, 40px); }
.b-tr-quote__text p { max-width: 30ch; font-family: var(--b-font-display); font-size: clamp(1.4rem, 3vw, 3rem); font-weight: 400; line-height: 1.16; letter-spacing: -0.035em; text-wrap: pretty; }
.b-tr-quote__by { display: flex; align-items: center; gap: 14px; color: var(--b-sun); }
.b-tr-quote__line { width: 48px; height: 1px; background: currentColor; }
@media (min-width: 1024px) {
    .b-tr-quote__mark { grid-column: 1 / span 2; }
    .b-tr-quote__fig { grid-column: 3 / -1; }
}

.b-tr-hours dd { font-size: clamp(1rem, 1.4vw, 1.35rem); }
</style>
