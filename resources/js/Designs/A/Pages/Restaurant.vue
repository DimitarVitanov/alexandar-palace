<script setup>
// Restaurant À La Carte: classic's texts (intro, "Enjoy…the Chef"), opening hours and the
// reservation phones from Admin → Settings, a still life from the kitchen and the next venue.
// The à la carte menu stays hidden, exactly like classic (showMenu = false there), so
// `menuCategories` is accepted but not rendered.
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import Heading from '../Components/Heading.vue';
import Icon from '../Components/Icon.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import VenueNext from '../Components/VenueNext.vue';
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

const pageTitle = () => ml({ en: 'Restaurant À La Carte', mk: 'Ресторан À La Carte', sr: 'Restoran À La Carte', tr: 'À La Carte Restoran', sq: 'Restorant À La Carte' });
const hotelLabel = { en: 'Alexandar Palace Hotel', mk: 'Хотел Александар Палас', sr: 'Hotel Alexandar Palace', tr: 'Alexandar Palace Otel', sq: 'Hoteli Alexandar Palace' };

const lead = { en: 'Experience culinary excellence at our award-winning restaurant, where traditional Macedonian flavors meet contemporary cuisine.', mk: 'Доживејте кулинарска извонредност во нашиот награден ресторан, каде традиционалните македонски вкусови се среќаваат со современата кујна.', sr: 'Doživite kulinarsku izvrsnost u našem nagrađivanom restoranu, gde se tradicionalni makedonski ukusi susreću sa savremenom kuhinjom.', tr: 'Geleneksel Makedon lezzetlerinin çağdaş mutfakla buluştuğu ödüllü restoranımızda mutfak mükemmelliğini yaşayın.', sq: 'Përjetoni përsosmërinë kulinare në restorantin tonë të vlerësuar, ku shijet tradicionale maqedonase takohen me kuzhinën bashkëkohore.' };
const body = { en: 'Our talented chefs craft each dish with passion, using locally sourced ingredients and time-honored recipes passed down through generations. Whether you\'re enjoying a leisurely breakfast, a business lunch, or an intimate dinner, our restaurant offers an unforgettable dining experience.', mk: 'Нашите талентирани готвачи со страст го подготвуваат секое јадење, користејќи локално набавени состојки и рецепти пренесувани низ генерации. Без разлика дали уживате во опуштен појадок, деловен ручек или интимна вечера, нашиот ресторан нуди незаборавно кулинарско искуство.', sr: 'Naši talentovani kuvari sa strašću pripremaju svako jelo, koristeći lokalno nabavljene sastojke i recepte koji se prenose kroz generacije. Bilo da uživate u opuštenom doručku, poslovnom ručku ili intimnoj večeri, naš restoran nudi nezaboravno kulinarsko iskustvo.', tr: 'Yetenekli şeflerimiz, yerel olarak temin edilen malzemeler ve nesillerden nesillere aktarılan tarifler kullanarak her yemeği tutkuyla hazırlar. İster keyifli bir kahvaltının, ister iş yemeğinin, isterse samimi bir akşam yemeğinin tadını çıkarın, restoranımız unutulmaz bir yemek deneyimi sunar.', sq: 'Kuzhinierët tanë të talentuar përgatisin çdo pjatë me pasion, duke përdorur përbërës vendas dhe receta të trashëguara nga breza në breza. Qoftë duke shijuar një mëngjes të qetë, një drekë pune apo një darkë intime, restoranti ynë ofron një përvojë kulinare të paharrueshme.' };
const signature = computed(() => ml({ en: 'Enjoy...the Chef', mk: 'Уживајте...со Шефот', sr: 'Uživajte...sa Šefom', tr: 'Afiyet olsun...Şef ile', sq: 'Shijoni...me Shefin' }).replace('...', '…<br>'));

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
    >
        <PageHero
            src="img/restaurant/restaurant_hero.webp"
            :alt="pageTitle()"
            :label="ml(hotelLabel)"
            :title="pageTitle()"
            size="tall"
            position="64% 50%"
        >
            <template #aside>
                <p v-if="site.hours?.restaurant" class="rest-hero__hours">
                    <span class="a-label">{{ ml(V.openingHours) }}</span>
                    <span class="a-num">{{ site.hours.restaurant }}</span>
                </p>
            </template>
        </PageHero>

        <!-- Intro -->
        <section id="first_section" class="a-section a-tone-paper rest-intro" aria-labelledby="rest-intro-title">
            <div class="a-wrap a-grid rest-intro__grid">
                <div class="a-col rest-intro__text">
                    <p v-reveal class="a-label">{{ ml(hotelLabel) }}</p>
                    <Heading id="rest-intro-title" size="display" class="rest-intro__title" text="À La Carte" />
                    <p v-reveal class="a-lead rest-intro__lead">{{ ml(lead) }}</p>
                    <p v-reveal="120" class="a-muted rest-intro__body">{{ ml(body) }}</p>
                </div>
                <div class="a-col rest-intro__media">
                    <ImageFrame src="img/daymenu/img-2.jpg" :alt="pageTitle()" ratio="4/5" position="58% 50%" sizes="(min-width: 900px) 40vw, 100vw" parallax />
                    <ImageFrame class="rest-intro__inset" src="img/daymenu/img-4.jpg" alt="" ratio="1/1" position="30% 50%" sizes="(min-width: 900px) 20vw, 52vw" />
                </div>
            </div>
        </section>

        <!-- Hours & reservations -->
        <section class="a-section a-tone-cypress rest-hours" aria-labelledby="rest-hours-title">
            <div class="a-wrap a-grid">
                <div class="a-col rest-hours__head">
                    <p v-reveal class="a-label">{{ ml(V.openingHours) }}</p>
                    <Heading id="rest-hours-title" :text="ml(V.hoursAndTables)" />
                </div>
                <div class="a-col rest-hours__body">
                    <dl v-reveal:stagger class="rest-hours__list">
                        <div v-for="row in hours" :key="row.label" class="rest-hours__row">
                            <dt class="a-label">{{ row.label }}</dt>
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

        <!-- Still life + signature -->
        <section class="a-section a-tone-paper rest-still" :aria-label="ml(V.fromKitchen)">
            <div class="a-wrap a-grid rest-still__grid">
                <ImageFrame class="a-col rest-still__a" src="img/daymenu/img-1.jpg" alt="" ratio="4/5" position="40% 50%" sizes="(min-width: 900px) 26vw, 46vw" />
                <div class="a-col rest-still__quote">
                    <p v-reveal class="a-label">{{ ml(V.fromKitchen) }}</p>
                    <Heading as="p" size="h1" class="rest-still__sign" :text="signature" />
                    <span class="rest-still__rule" aria-hidden="true"></span>
                </div>
                <ImageFrame class="a-col rest-still__b" src="img/daymenu/img-3.jpg" alt="" ratio="3/4" position="46% 50%" sizes="(min-width: 900px) 22vw, 46vw" />
            </div>
        </section>

        <VenueNext
            href="/tennis-restaurant"
            :title="t('nav.tennis_restaurant')"
            :text="t('tennisRestaurant.intro_text')"
            image="img/tennis-restaurant/IMG_2602-1536x2048.webp"
            position="50% 62%"
            class="a-section--flush-top"
        />
    </Layout>
</template>

<style scoped>
.rest-hero__hours { display: grid; gap: 8px; }
.rest-hero__hours .a-num { font-size: clamp(1.5rem, 1.2rem + 1vw, 2.25rem); line-height: 1; color: var(--a-paper); }
@media (max-width: 899px) { .rest-hero__hours { display: none; } }

/* Intro */
.rest-intro__grid { row-gap: 56px; }
.rest-intro__text { display: grid; gap: 22px; align-content: start; justify-items: start; }
.rest-intro__title { margin: 4px 0 10px; }
.rest-intro__lead { max-width: 22em; }
.rest-intro__body { max-width: 32em; }
.rest-intro__media { position: relative; padding-bottom: 14%; }
.rest-intro__inset { position: absolute; left: -2%; bottom: 0; width: 44%; border: 8px solid var(--a-paper); background: var(--a-paper); }
@media (min-width: 900px) {
    .rest-intro__grid { align-items: center; }
    .rest-intro__text { grid-column: 1 / span 5; padding-bottom: 6%; }
    .rest-intro__media { grid-column: 7 / span 6; padding: 0 0 0 16%; }
    .rest-intro__inset { left: 0; bottom: -12%; width: 40%; border-width: 12px; }
}

/* Hours */
.rest-hours .a-grid { row-gap: 48px; }
.rest-hours__head { display: grid; gap: 18px; align-content: start; }
.rest-hours__body { display: grid; gap: 48px; }
.rest-hours__list { border-top: 1px solid var(--a-rule-strong); }
.rest-hours__row { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; padding: 20px 0 18px; border-bottom: 1px solid var(--a-rule); }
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

/* Still life */
.rest-still__grid { row-gap: 32px; align-items: start; }
.rest-still__quote { display: grid; gap: 22px; justify-items: center; text-align: center; padding-block: 8px 24px; }
.rest-still__sign { max-width: 9em; }
.rest-still__rule { width: 1px; height: 56px; background: var(--a-rule-strong); }
.rest-still__a { --s: 1; --w: 3; }
.rest-still__b { --s: 4; --w: 3; margin-top: 56px; }
@media (max-width: 899px) {
    .rest-still__quote { grid-row: 1; grid-column: 1 / -1; }
}
@media (min-width: 900px) {
    .rest-still__grid { align-items: center; }
    .rest-still__a { grid-column: 1 / span 4; margin-top: -4%; }
    .rest-still__quote { grid-column: 5 / span 4; }
    .rest-still__b { grid-column: 10 / span 3; margin-top: 22%; }
}
</style>
