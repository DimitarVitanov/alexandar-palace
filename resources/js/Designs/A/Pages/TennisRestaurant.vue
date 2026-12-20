<script setup>
// Tennis Court Restaurant: a daylight page. The preloaded banner is a wide panorama (1920×500),
// so instead of cropping it into a tall dark hero, the H1 sits on paper and the panorama runs
// full width beneath it at (almost) its own proportions. Then coffee & drinks, birthdays & events,
// the guest quote, the dessert gallery and a visit CTA — all classic's texts (tennisRestaurant.*).
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useHero } from '@/composables/useResponsiveImage';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import ALink from '../Components/ALink.vue';
import Heading from '../Components/Heading.vue';
import Icon from '../Components/Icon.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import KeyFigure from '../Components/KeyFigure.vue';
import SectionHead from '../Components/SectionHead.vue';
import VenueGallery from '../Components/VenueGallery.vue';
import VenueNext from '../Components/VenueNext.vue';
import { indexLabel } from '../lib/format';
import { media } from '../lib/media';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';
import { V } from '../lib/venues';

const props = defineProps({
    galleryImages: { type: Array, default: () => [] },
    dishes: Array,
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();
const page = usePage();
const hero = useHero();

// Same image the server preloads (App\Support\HeroImage, sizes 100vw)
const BANNER = 'img/tennis-restaurant/tennis-court-banner.webp';
const heroImg = computed(() => (page.props.lcp ? hero(BANNER) : { ...media(BANNER, '100vw'), fetchpriority: 'high' }));

const hours = computed(() => site.value.hours?.tennis_restaurant || '');

const features = computed(() => [
    { title: t('tennisRestaurant.great_coffee'), text: t('tennisRestaurant.coffee_desc') },
    { title: t('tennisRestaurant.fresh_drinks'), text: t('tennisRestaurant.drinks_desc') },
    { title: t('tennisRestaurant.birthdays_events'), text: t('tennisRestaurant.events_desc') },
]);
const occasions = computed(() => [t('tennisRestaurant.birthday_parties'), t('tennisRestaurant.family_gatherings'), t('tennisRestaurant.private_events'), t('tennisRestaurant.corporate_celebrations')]);
const gallery = computed(() => props.galleryImages.filter(Boolean).map((file, i) => ({ src: `img/tennis-restaurant/${file}`, alt: `${t('tennisRestaurant.gallery_title')} — ${ml(S.photo)} ${i + 1}` })));
</script>

<template>
    <Layout
        :title="seo?.title || t('tennisRestaurant.page_title')"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
        solid-header
    >
        <!-- Hero: title on paper, the panorama beneath -->
        <section class="a-tone-paper tr-hero" aria-labelledby="tr-title">
            <div class="a-wrap tr-hero__head">
                <div class="tr-hero__meta">
                    <p class="a-label">{{ t('tennisRestaurant.hero_subtitle') }}</p>
                    <p v-if="hours" class="a-label tr-hero__hours">{{ ml(V.openingHours) }} <span class="a-num">{{ hours }}</span></p>
                </div>
                <Heading id="tr-title" as="h1" size="display" class="tr-hero__title" :text="t('tennisRestaurant.hero_title')" reveal="load" />
            </div>
            <div class="tr-hero__media">
                <img class="a-hero__img" v-bind="heroImg" :alt="t('tennisRestaurant.page_title')" width="1920" height="500">
            </div>
            <div class="a-wrap a-grid tr-hero__intro">
                <p class="a-col a-lead tr-hero__lead">{{ t('tennisRestaurant.intro_text') }}</p>
                <div class="a-col tr-hero__stats">
                    <KeyFigure value="100%" :label="t('tennisRestaurant.fresh_ingredients')" size="md" />
                    <KeyFigure :label="t('tennisRestaurant.service_rating')" size="md">5<span class="tr-star">★</span></KeyFigure>
                </div>
            </div>
        </section>

        <!-- Coffee, drinks, events -->
        <section class="a-section a-tone-stone tr-day" aria-labelledby="tr-day-title">
            <div class="a-wrap a-grid tr-day__grid">
                <div class="a-col tr-day__media">
                    <ImageFrame src="img/tennis-restaurant/IMG_2602-1536x2048.webp" :alt="t('tennisRestaurant.fresh_drinks')" ratio="3/4" position="50% 60%" sizes="(min-width: 900px) 40vw, 100vw" parallax />
                </div>
                <div class="a-col tr-day__text">
                    <SectionHead :label="t('nav.tennis_restaurant')" :title="t('tennisRestaurant.coffee_quote')" heading-id="tr-day-title" />
                    <ol class="tr-day__list">
                        <li v-for="(item, i) in features" :key="item.title" v-reveal="i * 90" class="tr-day__item">
                            <span class="a-index">{{ indexLabel(i + 1) }}</span>
                            <h3 class="a-h4">{{ item.title }}</h3>
                            <p class="a-muted">{{ item.text }}</p>
                        </li>
                    </ol>
                    <ImageFrame class="tr-day__inset" src="img/tennis-restaurant/5C8B3760-FC2B-4EAD-B731-9663CD55A9D9-2048x2048.webp" :alt="t('tennisRestaurant.great_coffee')" ratio="1/1" position="50% 40%" sizes="(min-width: 900px) 18vw, 50vw" />
                </div>
            </div>
        </section>

        <!-- Birthdays & events -->
        <section id="events" class="a-section a-tone-paper tr-events" aria-labelledby="tr-events-title">
            <div class="a-wrap a-grid tr-events__grid">
                <div class="a-col tr-events__text">
                    <SectionHead :label="t('tennisRestaurant.birthdays_events')" :title="t('tennisRestaurant.celebrate_title')" heading-id="tr-events-title" />
                    <p v-reveal class="a-muted tr-events__desc">{{ t('tennisRestaurant.events_desc') }}</p>
                    <ul v-reveal:stagger class="tr-events__list">
                        <li v-for="(item, i) in occasions" :key="item"><span class="a-index">{{ indexLabel(i + 1) }}</span><span>{{ item }}</span></li>
                    </ul>
                    <div v-reveal="160">
                        <ALink href="/contacts" class="a-btn">{{ t('tennisRestaurant.plan_event') }} <Icon name="arrow" /></ALink>
                    </div>
                </div>
                <div class="a-col tr-events__media">
                    <ImageFrame src="img/tennis-restaurant/IMG_8753-prp6uzwtgs0wq8y7xcdjftwjbwyvk1dwtmjwmw6bns.webp" :alt="t('tennisRestaurant.birthdays_events')" ratio="1/1" sizes="(min-width: 900px) 36vw, 100vw" />
                </div>
            </div>
        </section>

        <!-- Guest words -->
        <section class="a-section a-tone-cypress tr-quote" :aria-label="t('tennisRestaurant.testimonial_author')">
            <figure class="a-wrap tr-quote__fig">
                <span class="tr-quote__mark" aria-hidden="true">“</span>
                <blockquote v-reveal class="tr-quote__text">
                    <p>{{ t('tennisRestaurant.testimonial_text') }}</p>
                </blockquote>
                <figcaption v-reveal="160" class="a-label tr-quote__by"><span aria-hidden="true" class="tr-quote__line"></span>{{ t('tennisRestaurant.testimonial_author') }}<span aria-hidden="true" class="tr-quote__line"></span></figcaption>
            </figure>
        </section>

        <!-- Gallery -->
        <section v-if="gallery.length" class="a-section a-tone-paper tr-gallery" aria-labelledby="tr-gallery-title">
            <div class="a-wrap">
                <SectionHead :label="t('tennisRestaurant.our_gallery')" :title="t('tennisRestaurant.gallery_title')" heading-id="tr-gallery-title" />
                <VenueGallery class="tr-gallery__grid" :images="gallery" :label="t('tennisRestaurant.gallery_title')" ratio="1/1" :columns="5" />
            </div>
        </section>

        <!-- Visit -->
        <section class="a-section a-tone-stone tr-visit" aria-labelledby="tr-visit-title">
            <div class="a-wrap a-grid tr-visit__grid">
                <div class="a-col tr-visit__head">
                    <Heading id="tr-visit-title" size="h1" :text="t('tennisRestaurant.ready_experience')" />
                    <p v-reveal="120" class="a-lead a-muted">{{ t('tennisRestaurant.visit_us') }}</p>
                </div>
                <div class="a-col tr-visit__side">
                    <dl v-if="hours" v-reveal class="tr-visit__hours">
                        <dt class="a-label">{{ ml(V.openingHours) }}</dt>
                        <dd class="a-num">{{ hours }}</dd>
                    </dl>
                    <a v-if="site.contact?.phone" v-reveal="80" :href="site.contact.phone_href" class="tr-visit__phone">
                        <span class="a-label">{{ ml(S.call) }}</span>
                        <span class="a-h4">{{ site.contact.phone }}</span>
                    </a>
                    <div v-reveal="160">
                        <ALink href="/contacts" class="a-btn a-btn--solid">{{ t('tennisRestaurant.get_in_touch') }} <Icon name="arrow" /></ALink>
                    </div>
                </div>
            </div>
        </section>

        <VenueNext href="/congress-center" :title="t('nav.congress')" :text="t('congress.intro_text')" image="img/congress/kongres-sala-banner.webp" />
    </Layout>
</template>

<style scoped>
/* Hero */
.tr-hero { padding-top: calc(var(--a-header-h) + clamp(36px, 5vw, 88px)); }
.tr-hero__head { display: grid; gap: 22px; padding-bottom: clamp(28px, 3.4vw, 56px); }
.tr-hero__meta { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px 24px; }
.tr-hero__hours .a-num { margin-left: 8px; font-size: 1rem; letter-spacing: 0; text-transform: none; color: var(--a-fg); }
.tr-hero__title { max-width: 14em; font-size: clamp(2.875rem, 1.2rem + 6.6vw, 8.75rem); line-height: .96; }
.tr-hero__media { position: relative; overflow: hidden; aspect-ratio: 2 / 1; background: var(--a-stone); }
.tr-hero__media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 50% 55%; filter: brightness(1.1) saturate(1.04); }
.tr-hero__intro { row-gap: 40px; padding-block: clamp(40px, 5vw, 96px) var(--a-section); }
.tr-hero__lead { max-width: 24em; }
.tr-star { margin-left: .06em; font-family: var(--a-sans); font-size: .42em; vertical-align: .9em; color: var(--a-accent); }
.tr-hero__stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--a-gap); align-self: end; }
@media (min-width: 900px) {
    .tr-hero__media { aspect-ratio: 1920 / 600; }
    .tr-hero__lead { grid-column: 1 / span 7; font-size: clamp(1.5rem, 1.1rem + 1vw, 2.25rem); line-height: 1.28; }
    .tr-hero__stats { grid-column: 9 / span 4; }
}

/* Coffee & drinks */
.tr-day__grid { row-gap: 48px; }
.tr-day__text { display: grid; gap: clamp(36px, 4vw, 56px); align-content: start; }
.tr-day__list { border-top: 1px solid var(--a-rule-strong); }
.tr-day__item { display: grid; grid-template-columns: 3em minmax(0, 1fr); gap: 6px 0; padding: 22px 0 24px; border-bottom: 1px solid var(--a-rule); }
.tr-day__item .a-index { grid-row: 1 / span 2; padding-top: .45em; }
.tr-day__item > :not(.a-index) { grid-column: 2; }
.tr-day__item p { max-width: 34em; }
.tr-day__inset { width: 52%; justify-self: end; }
@media (max-width: 899px) {
    .tr-day__text { display: contents; }
    .tr-day__text > * { grid-column: 1 / -1; }
    .tr-day__media { order: 1; }
    .tr-day__list { order: 2; }
    .tr-day__inset { order: 3; grid-column: 3 / -1; width: 100%; margin-top: -8px; }
}
@media (min-width: 900px) {
    .tr-day__media { grid-column: 1 / span 5; align-self: start; position: sticky; top: calc(var(--a-header-h) + 32px); }
    .tr-day__text { grid-column: 7 / span 6; }
    .tr-day__inset { width: 40%; }
}

/* Events */
.tr-events__grid { row-gap: 48px; align-items: center; }
.tr-events__text { display: grid; gap: 28px; justify-items: start; }
.tr-events__desc { max-width: 32em; }
.tr-events__list { width: 100%; display: grid; gap: 0 var(--a-gap); border-top: 1px solid var(--a-rule-strong); }
.tr-events__list li { display: flex; gap: 14px; align-items: baseline; padding: 14px 0; border-bottom: 1px solid var(--a-rule); }
@media (min-width: 640px) { .tr-events__list { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 900px) {
    .tr-events__text { grid-column: 1 / span 6; }
    .tr-events__media { grid-column: 8 / span 5; }
}

/* Quote */
.tr-quote__fig { display: grid; justify-items: center; text-align: center; margin: 0 auto; }
.tr-quote__mark { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: clamp(6rem, 4rem + 8vw, 12rem); line-height: .7; height: .42em; color: var(--a-accent); }
.tr-quote__text { max-width: 26em; margin: 0; font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: clamp(1.5rem, 1.15rem + 1.5vw, 2.625rem); line-height: 1.26; text-wrap: balance; }
.tr-quote__by { display: inline-flex; align-items: center; gap: 18px; margin-top: clamp(32px, 4vw, 56px); color: var(--a-accent); }
.tr-quote__line { width: 40px; height: 1px; background: currentColor; opacity: .6; }

/* Gallery */
.tr-gallery__grid { margin-top: clamp(40px, 5vw, 80px); }

/* Visit */
.tr-visit__grid { row-gap: 48px; align-items: end; }
.tr-visit__head { display: grid; gap: 22px; }
.tr-visit__side { display: grid; gap: 28px; justify-items: start; }
.tr-visit__hours { display: grid; gap: 6px; }
.tr-visit__hours dd { font-size: clamp(1.75rem, 1.4rem + 1.4vw, 2.75rem); line-height: 1; }
.tr-visit__phone { display: grid; gap: 6px; color: var(--a-fg); }
@media (min-width: 900px) {
    .tr-visit__head { grid-column: 1 / span 7; }
    .tr-visit__side { grid-column: 9 / span 4; }
}
</style>
