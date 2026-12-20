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
import SectionHead from '../Components/SectionHead.vue';
import VenueGallery from '../Components/VenueGallery.vue';
import VenueNext from '../Components/VenueNext.vue';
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
]);

// Display copy is Design A's own; the classic texts stay as body copy
const copy = {
    lead: {
        en: 'Coffee in the morning, lunch in the shade and cocktails at sunset, on a terrace beside the tennis courts.',
        mk: 'Кафе наутро, ручек во хладовина и коктели на зајдисонце, на тераса покрај тениските терени.',
        sr: 'Kafa ujutru, ručak u hladovini i kokteli u sumrak, na terasi pored teniskih terena.',
        tr: 'Sabah kahvesi, gölgede öğle yemeği ve gün batımında kokteyller; tenis kortlarının yanındaki bir terasta.',
        sq: 'Kafe në mëngjes, drekë në hije dhe koktej në perëndim të diellit, në një tarracë pranë fushave të tenisit.',
    },
    day: { en: 'Coffee, drinks and something sweet', mk: 'Кафе, пијалаци и нешто слатко', sr: 'Kafa, pića i nešto slatko', tr: 'Kahve, içecekler ve tatlı bir şeyler', sq: 'Kafe, pije dhe diçka e ëmbël' },
    events: { en: 'Birthdays and family gatherings', mk: 'Родендени и семејни собири', sr: 'Rođendani i porodična okupljanja', tr: 'Doğum günleri ve aile buluşmaları', sq: 'Ditëlindje dhe mbledhje familjare' },
    eventsText: {
        en: 'A table for the family, a birthday by the courts or a small company party: tell us the date and we will prepare the rest.',
        mk: 'Маса за семејството, роденден покрај теренот или мала фирмена прослава: кажете ни го датумот, а ние ќе го подготвиме останатото.',
        sr: 'Sto za porodicu, rođendan pored terena ili mala firmina proslava: recite nam datum, a mi ćemo pripremiti ostalo.',
        tr: 'Aile için bir masa, kortların yanında bir doğum günü ya da küçük bir şirket kutlaması: tarihi söyleyin, gerisini biz hazırlayalım.',
        sq: 'Një tavolinë për familjen, një ditëlindje pranë fushave ose një festë e vogël kompanie: na tregoni datën dhe ne përgatisim të tjerat.',
    },
    sweets: { en: 'Cakes and desserts', mk: 'Торти и десерти', sr: 'Torte i deserti', tr: 'Pastalar ve tatlılar', sq: 'Torta dhe ëmbëlsira' },
    visit: { en: 'Find us by the courts', mk: 'Најдете нè покрај тениските терени', sr: 'Pronađite nas pored teniskih terena', tr: 'Bizi tenis kortlarının yanında bulun', sq: 'Na gjeni pranë fushave të tenisit' },
    terrace: { en: 'The restaurant terrace among flowers, with umbrellas and the tennis courts beyond', mk: 'Терасата на ресторанот меѓу цвеќиња, со чадори и тениските терени зад неа', sr: 'Terasa restorana među cvećem, sa suncobranima i teniskim terenima iza', tr: 'Çiçekler arasında şemsiyeli restoran terası ve ötesinde tenis kortları', sq: 'Tarraca e restorantit mes luleve, me çadra dhe fushat e tenisit përtej' },
};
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
                <img class="a-hero__img" v-bind="heroImg" :alt="ml(copy.terrace)" width="1920" height="500">
            </div>
            <div class="a-wrap a-grid tr-hero__intro">
                <p class="a-col a-lead tr-hero__lead">{{ ml(copy.lead) }}</p>
            </div>
        </section>

        <!-- Coffee, drinks, events -->
        <section class="a-section a-tone-stone tr-day" aria-labelledby="tr-day-title">
            <div class="a-wrap a-grid tr-day__grid">
                <div class="a-col tr-day__media">
                    <ImageFrame src="img/library/terrace-cocktail.webp" :alt="t('tennisRestaurant.fresh_drinks')" ratio="3/4" position="50% 60%" sizes="(min-width: 900px) 40vw, 100vw" parallax />
                </div>
                <div class="a-col tr-day__text">
                    <SectionHead :title="ml(copy.day)" heading-id="tr-day-title" />
                    <ol class="tr-day__list">
                        <li v-for="(item, i) in features" :key="item.title" v-reveal="i * 90" class="tr-day__item">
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
                    <SectionHead :title="ml(copy.events)" heading-id="tr-events-title" />
                    <p v-reveal class="a-muted tr-events__desc">{{ ml(copy.eventsText) }}</p>
                    <ul v-reveal:stagger class="tr-events__list">
                        <li v-for="item in occasions" :key="item"><span>{{ item }}</span></li>
                    </ul>
                    <div v-reveal="160">
                        <ALink href="/contacts" class="a-btn">{{ t('tennisRestaurant.plan_event') }} <Icon name="arrow" /></ALink>
                    </div>
                </div>
                <div class="a-col tr-events__media">
                    <ImageFrame src="img/tennis-restaurant/IMG_8753-prp6uzwtgs0wq8y7xcdjftwjbwyvk1dwtmjwmw6bns.webp" :alt="t('tennisRestaurant.birthdays_events')" ratio="1/1" sizes="(min-width: 900px) 400px, 100vw" />
                </div>
            </div>
        </section>

        <!-- Gallery -->
        <section v-if="gallery.length" class="a-section a-tone-cypress tr-gallery" aria-labelledby="tr-gallery-title">
            <div class="a-wrap">
                <SectionHead :title="ml(copy.sweets)" heading-id="tr-gallery-title" />
                <VenueGallery class="tr-gallery__grid" :images="gallery" :label="t('tennisRestaurant.gallery_title')" ratio="1/1" :columns="5" />
            </div>
        </section>

        <!-- Visit -->
        <section class="a-section a-tone-stone tr-visit" aria-labelledby="tr-visit-title">
            <div class="a-wrap a-grid tr-visit__grid">
                <div class="a-col tr-visit__head">
                    <Heading id="tr-visit-title" size="h1" :text="ml(copy.visit)" />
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

        <VenueNext
            href="/congress-center"
            :title="t('nav.congress')"
            :text="ml({ en: 'A main hall for up to 1,500 people that divides into four, and four meeting rooms for 10 to 60.', mk: 'Главна сала за до 1.500 луѓе што се дели на четири, и четири сали за состаноци за 10 до 60 луѓе.', sr: 'Glavna sala za do 1.500 ljudi koja se deli na četiri, i četiri sale za sastanke za 10 do 60 ljudi.', tr: '1.500 kişiye kadar dörde bölünebilen bir ana salon ve 10–60 kişilik dört toplantı odası.', sq: 'Një sallë kryesore deri në 1.500 veta që ndahet në katër, dhe katër salla takimesh për 10 deri në 60 veta.' })"
            image="img/library/congress-hall.webp"
        />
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
@media (min-width: 900px) {
    .tr-hero__media { aspect-ratio: 1920 / 600; }
    .tr-hero__lead { grid-column: 1 / span 7; font-size: clamp(1.5rem, 1.1rem + 1vw, 2.25rem); line-height: 1.28; }
}

/* Coffee & drinks */
.tr-day__grid { row-gap: 48px; }
.tr-day__text { display: grid; gap: clamp(36px, 4vw, 56px); align-content: start; }
.tr-day__list { border-top: 1px solid var(--a-rule-strong); }
.tr-day__item { display: grid; gap: 8px; padding: 22px 0 24px; border-bottom: 1px solid var(--a-rule); }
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
    .tr-events__media { grid-column: 8 / span 5; justify-self: end; width: 100%; max-width: 400px; }
}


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
