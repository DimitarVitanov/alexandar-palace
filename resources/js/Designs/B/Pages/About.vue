<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Layout from '../Layout.vue';
import { useB, pad } from '../composables/useB';
import { vReveal } from '../directives';
import { HISTORY, LOCAL_AMENITIES, FACILITIES, FAQ } from '../data/about';
import PageHero from '../Components/PageHero.vue';
import SectionHead from '../Components/SectionHead.vue';
import RevealText from '../Components/RevealText.vue';
import Marquee from '../Components/Marquee.vue';
import Frame from '../Components/Frame.vue';
import Stat from '../Components/Stat.vue';
import Icon from '../Components/Icon.vue';
import SunMark from '../Components/SunMark.vue';

const props = defineProps({
    page: Object,
    sections: [Object, Array],
    testimonials: Array,
    settings: [Object, Array],
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, locale, site, L } = useB();

// CMS sections (Admin → Pages → About), with the classic page's texts as fallbacks
const hero = computed(() => props.sections?.hero);
const history = computed(() => props.sections?.history);
const amenities = computed(() => props.sections?.local_amenities);
const facilities = computed(() => props.sections?.facilities);
const faq = computed(() => props.sections?.faq);

const hotelName = computed(() => ml({ en: 'Alexandar Palace Hotel', mk: 'Хотел Александар Палас', sr: 'Hotel Alexandar Palace', tr: 'Alexandar Palace Otel', sq: 'Hoteli Alexandar Palace' }));
const story = computed(() => HISTORY[locale.value] || HISTORY.en);
const places = computed(() => amenities.value?.data?.items || LOCAL_AMENITIES[locale.value] || LOCAL_AMENITIES.en);
const placeImages = computed(() => amenities.value?.data?.images || ['img/about/restaurants.webp', 'img/about/nature.webp', 'img/about/culture.webp']);
const facilityList = computed(() => facilities.value?.data?.items || FACILITIES[locale.value] || FACILITIES.en);
const faqList = computed(() => faq.value?.data?.items || FAQ[locale.value] || FAQ.en);

const coords = computed(() => {
    const lat = Number(site.value.contact?.latitude);
    const lng = Number(site.value.contact?.longitude);
    return lat && lng ? `${lat.toFixed(4)}° N · ${lng.toFixed(4)}° E` : '';
});
const reception = computed(() => (/24\s*\/\s*7/.test(String(site.value.contact?.reception_hours || '')) ? '24/7' : ''));

// Places around Skopje named in the page texts
const marquee = computed(() => [
    ml({ en: 'Matka Canyon', mk: 'Кањон Матка', sr: 'Kanjon Matka', tr: 'Matka Kanyonu', sq: 'Kanioni Matka' }),
    ml({ en: 'Vodno', mk: 'Водно', sr: 'Vodno', tr: 'Vodno', sq: 'Vodno' }),
    ml({ en: 'Old Bazaar', mk: 'Стара чаршија', sr: 'Stara čaršija', tr: 'Eski Çarşı', sq: 'Çarshia e Vjetër' }),
    ml({ en: 'Kale Fortress', mk: 'Тврдина Кале', sr: 'Tvrđava Kale', tr: 'Kale Kalesi', sq: 'Kalaja e Shkupit' }),
    ml({ en: 'Vardar', mk: 'Вардар', sr: 'Vardar', tr: 'Vardar', sq: 'Vardari' }),
]);

// Line icons for the classic facility icon keys (unknown keys get the sun)
const GLYPHS = {
    'customicon-private-parking': '<rect x="3.5" y="3.5" width="17" height="17" rx="3.5"/><path d="M9.5 17V7.5h3.4a2.9 2.9 0 0 1 0 5.8H9.5"/>',
    'customicon-wifi': '<path d="M2.5 9a14 14 0 0 1 19 0M5.5 12.3a9.5 9.5 0 0 1 13 0M8.6 15.5a5 5 0 0 1 6.8 0"/><circle cx="12" cy="18.8" r=".9" fill="currentColor"/>',
    'customicon-cocktail': '<path d="M4.5 4.5h15L12 12.5z"/><path d="M12 12.5V20M8 20h8M15 4.5l2.5-2.5"/><circle cx="10.2" cy="7.2" r="1"/>',
    'customicon-swimming-pool': '<path d="M8.5 14V5.8a2.1 2.1 0 0 1 3.8-1.2M14.5 14V5.8a2.1 2.1 0 0 1 3.8-1.2M8.5 8.2h6M8.5 11.6h6"/><path d="M2.5 17.5c1.6 0 1.6-1.2 3.2-1.2s1.6 1.2 3.2 1.2 1.6-1.2 3.1-1.2 1.6 1.2 3.2 1.2 1.6-1.2 3.2-1.2 1.6 1.2 3.1 1.2M2.5 20.8c1.6 0 1.6-1.2 3.2-1.2s1.6 1.2 3.2 1.2 1.6-1.2 3.1-1.2 1.6 1.2 3.2 1.2 1.6-1.2 3.2-1.2 1.6 1.2 3.1 1.2"/>',
};
</script>

<template>
    <Layout
        :title="seo?.title || ml({ en: 'About Us', mk: 'За Нас', sr: 'O Nama', tr: 'Hakkımızda', sq: 'Rreth Nesh' })"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
    >
        <PageHero
            :image="hero?.image || 'img/about-us-modified.webp'"
            :alt="site.site_name || 'Hotel Aleksandar Palace'"
            pos="62% 62%"
            pos-mobile="36% 62%"
            :title="hero?.title || ml({ en: 'About Alexandar Palace', mk: 'За Александар Палас', sr: 'O Alexandar Palace', tr: 'Alexandar Palace Hakkında', sq: 'Rreth Alexandar Palace' })"
            :eyebrow="hero?.subtitle || ml({ en: 'Luxury Hotel Experience', mk: 'Луксузно Хотелско Искуство', sr: 'Luksuzno Hotelsko Iskustvo', tr: 'Lüks Otel Deneyimi', sq: 'Përvojë Hoteliere Luksoze' })"
            size="tall"
            max="12.5rem"
            :min-chars-wide="16"
        >
            <template #top>(02) &nbsp;{{ L.city }}</template>
            <template #meta><span class="b-num">{{ coords }}</span></template>
        </PageHero>

        <!-- ============ 01 · HISTORY ============ -->
        <section class="b-section b-section--after-hero b-tone-night b-ab-story" aria-labelledby="b-ab-story-title">
            <div class="b-wrap b-grid b-ab-story__grid">
                <p class="b-label b-ab-story__label"><span class="b-index">(01)</span>&nbsp; {{ history?.subtitle || hotelName }}</p>
                <div class="b-ab-story__title">
                    <RevealText id="b-ab-story-title" tag="h2" class="b-h2" :text="history?.title || ml({ en: 'Our History', mk: 'Нашата Историја', sr: 'Naša Istorija', tr: 'Tarihimiz', sq: 'Historia Jonë' })" />
                </div>
                <p v-if="!history?.content" v-reveal class="b-ab-story__lead">{{ story.lead }}</p>
                <div class="b-ab-story__a">
                    <Frame :src="history?.data?.image1 || 'img/about-1.webp'" :alt="hotelName" ratio="3 / 2" sizes="(min-width: 1024px) 62vw, 100vw" reveal parallax caption="01" />
                </div>
                <div class="b-ab-story__b">
                    <Frame :src="history?.data?.image2 || 'img/about-us-two.webp'" :alt="hotelName" ratio="3 / 4" sizes="(min-width: 1024px) 24vw, 60vw" reveal caption="02" :delay="2" />
                </div>
                <div class="b-ab-story__text">
                    <div v-if="history?.content" v-reveal class="b-prose" v-html="history.content"></div>
                    <template v-else>
                        <p v-for="(para, i) in story.paragraphs" :key="i" v-reveal :style="{ '--d': i }">{{ para }}</p>
                    </template>
                </div>
            </div>

            <div class="b-wrap b-ab-story__stats">
                <div class="b-stats" style="--cols: 4">
                    <Stat :value="3" suffix="km" :label="t('contact.city_center')" />
                    <Stat value="0.1" suffix="km" :label="t('contact.city_park')" />
                    <Stat :value="23" suffix="km" :label="t('contact.airport')" />
                    <Stat v-if="reception" :value="reception" :label="L.reception" />
                    <Stat v-else :value="site.hotel?.checkin_time || '14:00'" :label="L.checkIn" />
                </div>
            </div>
        </section>

        <div class="b-ab-band">
            <Marquee :items="marquee" tone="sun" tilt />
        </div>

        <!-- ============ 02 · LOCAL AMENITIES ============ -->
        <section class="b-section b-tone-bone b-ab-places">
            <div class="b-wrap b-grid">
                <div class="b-ab-places__head">
                    <SectionHead index="02" :eyebrow="amenities?.subtitle || hotelName" :title="amenities?.title || ml({ en: 'Local Amenities', mk: 'Локални Погодности', sr: 'Lokalne Pogodnosti', tr: 'Yerel Olanaklar', sq: 'Lehtësi Lokale' })">
                        <div v-if="amenities?.content" class="b-head__lead" v-html="amenities.content"></div>
                        <p v-else class="b-head__lead">{{ t('about.local_amenities_text') }}</p>
                        <p class="b-label b-muted b-ab-places__where"><SunMark class="b-ab-places__sun" />{{ L.city }} · {{ coords }}</p>
                    </SectionHead>
                </div>
                <div class="b-ab-places__list">
                    <article v-for="(item, i) in places" :key="i" class="b-ab-place">
                        <Frame
                            v-if="placeImages[i]"
                            :src="placeImages[i]"
                            :alt="item.title"
                            :ratio="i % 2 ? '4 / 5' : '3 / 2'"
                            sizes="(min-width: 1024px) 46vw, 100vw"
                            :pos="i % 2 ? '50% 40%' : '50% 50%'"
                            reveal
                            round
                        />
                        <div class="b-ab-place__body">
                            <span class="b-ab-place__num" aria-hidden="true">{{ pad(i + 1) }}</span>
                            <div class="b-stack-y" style="--gap: 14px">
                                <h3 class="b-h3">{{ item.title }}</h3>
                                <p class="b-ab-place__text">{{ item.description }}</p>
                                <ul v-if="item.links?.length" class="b-ab-place__links">
                                    <li v-for="link in item.links" :key="link.url">
                                        <a :href="link.url" target="_blank" rel="noopener" class="b-ab-pin">
                                            <Icon name="pin" />
                                            <span>{{ link.name }}</span>
                                            <Icon name="arrow-up-right" class="b-ab-pin__go" />
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ============ 03 · FACILITIES ============ -->
        <section class="b-section b-tone-night">
            <div class="b-wrap">
                <SectionHead index="03" :eyebrow="facilities?.subtitle || hotelName" :title="facilities?.title || ml({ en: 'Main Facilities', mk: 'Главни Капацитети', sr: 'Glavni Sadržaji', tr: 'Ana Olanaklar', sq: 'Lehtësitë Kryesore' })" />
                <ol class="b-ab-fac">
                    <li v-for="(item, i) in facilityList" :key="i" v-reveal class="b-ab-fac__item" :style="{ '--d': i }">
                        <div class="b-ab-fac__top">
                            <span class="b-ab-fac__glyph">
                                <svg v-if="GLYPHS[item.icon]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" v-html="GLYPHS[item.icon]"></svg>
                                <SunMark v-else />
                            </span>
                            <span class="b-index">{{ pad(i + 1) }}</span>
                        </div>
                        <h3 class="b-ab-fac__title">{{ item.title }}</h3>
                        <p class="b-ab-fac__text">{{ item.description }}</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ============ 04 · FAQ ============ -->
        <section class="b-section b-tone-bone" aria-labelledby="b-ab-faq-title">
            <div class="b-wrap b-grid b-ab-faq">
                <div class="b-ab-faq__head">
                    <p class="b-head__top b-label"><span class="b-head__index">(04)</span><span>{{ faq?.subtitle || ml({ en: 'Alexandar Palace Hotel FAQ', mk: 'Александар Палас Хотел', sr: 'Alexandar Palace Hotel FAQ', tr: 'Alexandar Palace Otel SSS', sq: 'Pyetjet e Shpeshta të Hotelit Alexandar Palace' }) }}</span></p>
                    <RevealText id="b-ab-faq-title" tag="h2" class="b-h2" :text="faq?.title || ml({ en: 'Frequently Asked Questions', mk: 'Често Поставувани Прашања', sr: 'Često Postavljana Pitanja', tr: 'Sıkça Sorulan Sorular', sq: 'Pyetjet e Bëra Shpesh' })" />
                    <div v-if="faq?.content" class="b-soft b-ab-faq__lead" v-html="faq.content"></div>
                    <p v-else class="b-soft b-ab-faq__lead">{{ ml({ en: "Can't find your question in the list? Let us know your questions.", mk: 'Не го најдовте вашето прашање? Контактирајте нè.', sr: 'Ne pronalazite svoje pitanje na listi? Javite nam vaša pitanja.', tr: 'Sorunuzu listede bulamadınız mı? Sorularınızı bize iletin.', sq: 'Nuk e gjetët pyetjen tuaj në listë? Na tregoni pyetjet tuaja.' }) }}</p>
                    <Link href="/contacts" class="b-more">{{ ml({ en: 'Contact Us', mk: 'Контактирајте нè', sr: 'Kontaktirajte Nas', tr: 'Bizimle İletişime Geçin', sq: 'Na Kontaktoni' }) }} <Icon name="arrow-right" class="b-more__icon" /></Link>
                </div>
                <div class="b-faq">
                    <details v-for="(item, i) in faqList" :key="i" v-reveal class="b-faq__item" name="b-ab-faq" :style="{ '--d': i }">
                        <summary class="b-faq__q">
                            <span class="b-index">{{ pad(i + 1) }}</span>
                            <span class="b-faq__qt">{{ item.question }}</span>
                            <span class="b-faq__icon" aria-hidden="true"><Icon name="plus" /></span>
                        </summary>
                        <div class="b-faq__a"><p>{{ item.answer }}</p></div>
                    </details>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* About — page layout (tokens/components: resources/css/designs/b.css) */
.b-ab-story__grid { row-gap: clamp(28px, 4vw, 56px); }
.b-ab-story__label { color: var(--b-fg-muted); }
.b-ab-story__lead {
    max-width: 30ch;
    font-family: var(--b-font-display);
    font-size: clamp(1.12rem, 0.7rem + 1.6vw, 2.2rem);
    font-weight: 400;
    line-height: 1.22;
    letter-spacing: -0.03em;
    text-wrap: pretty;
}
.b-ab-story__b { width: 64%; margin: calc(-1 * clamp(80px, 22vw, 160px)) 0 0 auto; position: relative; z-index: 1; }
.b-ab-story__b .b-frame { box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.6); outline: 6px solid var(--b-night); }
.b-ab-story__text { display: grid; gap: 1.1em; color: var(--b-fg-soft); max-width: 62ch; }
.b-ab-story__stats { margin-top: clamp(64px, 9vw, 140px); }
@media (min-width: 1024px) {
    .b-ab-story__label { grid-column: 1 / span 3; padding-top: 0.9rem; }
    .b-ab-story__title { grid-column: 4 / -1; }
    .b-ab-story__lead { grid-column: 4 / -1; max-width: 38ch; }
    .b-ab-story__a { grid-column: 1 / span 8; margin-top: clamp(24px, 4vw, 72px); }
    .b-ab-story__b { grid-column: 10 / -1; width: auto; margin: 0; align-self: end; translate: 0 clamp(40px, 6vw, 110px); }
    .b-ab-story__b .b-frame { outline: 0; box-shadow: none; }
    .b-ab-story__text { grid-column: 4 / -1; max-width: none; display: block; columns: 2; column-gap: clamp(32px, 4vw, 72px); margin-top: clamp(24px, 5vw, 96px); }
    .b-ab-story__text > p { break-inside: avoid; margin-bottom: 1.1em; }
}

.b-ab-band { position: relative; background: linear-gradient(var(--b-night) 50%, var(--b-bone) 50%); overflow-x: clip; }

/* Local amenities: sticky head + postcards */
.b-ab-places .b-grid { row-gap: 0; }
.b-ab-places__where { display: flex; align-items: center; gap: 10px; }
.b-ab-places__sun { width: 18px; height: 18px; color: var(--b-night); }
.b-ab-places__list { display: grid; gap: clamp(64px, 9vw, 140px); }
.b-ab-place { display: grid; gap: clamp(20px, 2.4vw, 32px); }
.b-ab-place__body { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: clamp(16px, 2.4vw, 40px); align-items: start; }
.b-ab-place__num {
    font-family: var(--b-font-display);
    font-size: clamp(2.8rem, 6vw, 5.5rem);
    font-weight: 200;
    line-height: 0.8;
    letter-spacing: -0.07em;
}
.b-ab-place__text { color: var(--b-fg-soft); max-width: 58ch; }
.b-ab-place__links { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; }
.b-ab-pin {
    display: inline-flex;
    align-items: center;
    gap: 0.55em;
    min-height: 40px;
    padding: 0 0.85em 0 0.75em;
    border: 1px solid var(--b-line-strong);
    border-radius: var(--b-r-pill);
    font-family: var(--b-font-mono);
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    transition: background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease), border-color var(--b-dur) var(--b-ease);
}
.b-ab-pin svg { width: 15px; height: 15px; flex: none; }
.b-ab-pin__go { transition: transform var(--b-dur) var(--b-ease); }
@media (hover: hover) {
    .b-ab-pin:hover { background: var(--b-night); border-color: var(--b-night); color: var(--b-bone); }
    .b-ab-pin:hover .b-ab-pin__go { transform: rotate(45deg); color: var(--b-sun); }
}
@media (min-width: 1024px) {
    .b-ab-places__head { grid-column: 1 / span 5; position: sticky; top: calc(var(--b-header-h) + 40px); align-self: start; }
    .b-ab-places__head .b-head { margin-bottom: 0; }
    .b-ab-places__list { grid-column: 7 / -1; }
    .b-ab-place:nth-child(even) { padding-left: 14%; }
}

/* Facilities */
.b-ab-fac { display: grid; border-top: 1px solid var(--b-line); }
@media (min-width: 640px) { .b-ab-fac { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 1024px) { .b-ab-fac { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.b-ab-fac__item {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    grid-template-areas: 'top title' 'top text';
    column-gap: 20px;
    row-gap: 8px;
    padding: clamp(22px, 2.4vw, 32px) clamp(14px, 2vw, 28px) clamp(22px, 2.4vw, 32px) 0;
    border-bottom: 1px solid var(--b-line);
}
@media (min-width: 640px) {
    .b-ab-fac__item:nth-child(even) { padding-left: clamp(14px, 2vw, 28px); border-left: 1px solid var(--b-line); }
}
@media (min-width: 1024px) {
    .b-ab-fac__item + .b-ab-fac__item { padding-left: clamp(14px, 2vw, 28px); border-left: 1px solid var(--b-line); }
}
.b-ab-fac__top { grid-area: top; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; gap: 10px; }
.b-ab-fac__title { grid-area: title; }
.b-ab-fac__text { grid-area: text; }
@media (min-width: 640px) {
    .b-ab-fac__item { grid-template-columns: none; grid-template-areas: none; grid-template-rows: auto 1fr auto; row-gap: 18px; min-height: clamp(240px, 24vw, 340px); }
    .b-ab-fac__top { grid-area: auto; flex-direction: row; align-items: flex-start; justify-content: space-between; }
    .b-ab-fac__title, .b-ab-fac__text { grid-area: auto; }
}
.b-ab-fac__glyph {
    display: grid;
    place-items: center;
    width: clamp(56px, 5vw, 72px);
    aspect-ratio: 1;
    border: 1px solid var(--b-line-strong);
    border-radius: 50%;
    color: var(--b-sun);
    transition: background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease), border-color var(--b-dur) var(--b-ease), transform var(--b-dur) var(--b-ease);
}
.b-ab-fac__glyph svg { width: 46%; height: 46%; }
.b-ab-fac__title { align-self: end; margin-top: 4px; font-size: clamp(1.25rem, 1.9vw, 1.85rem); font-weight: 500; letter-spacing: -0.03em; line-height: 1.08; }
.b-ab-fac__text { color: var(--b-fg-soft); font-size: 0.9375rem; line-height: 1.55; max-width: 36ch; }
@media (hover: hover) {
    .b-ab-fac__item:hover .b-ab-fac__glyph { background: var(--b-sun); border-color: var(--b-sun); color: var(--b-night); transform: rotate(-8deg) scale(1.04); }
}

/* FAQ */
.b-ab-faq { row-gap: clamp(36px, 5vw, 56px); }
.b-ab-faq__head { display: grid; gap: clamp(18px, 2vw, 26px); align-content: start; justify-items: start; }
.b-ab-faq__head .b-head__top { width: 100%; }
.b-ab-faq__lead { max-width: 40ch; }
@media (min-width: 1024px) {
    .b-ab-faq__head { grid-column: 1 / span 5; position: sticky; top: calc(var(--b-header-h) + 40px); align-self: start; }
    .b-faq { grid-column: 7 / -1; }
}
.b-faq { border-top: 1px solid var(--b-line-strong); interpolate-size: allow-keywords; }
.b-faq__item { border-bottom: 1px solid var(--b-line-strong); }
.b-faq__q {
    display: grid;
    grid-template-columns: 2.6rem minmax(0, 1fr) auto;
    align-items: center;
    gap: 14px;
    padding: clamp(20px, 2.2vw, 30px) 0;
    cursor: pointer;
    list-style: none;
}
.b-faq__q::-webkit-details-marker { display: none; }
.b-faq__q:focus-visible { outline-offset: 4px; }
.b-faq__qt {
    font-family: var(--b-font-display);
    font-size: clamp(1.1rem, 1.8vw, 1.7rem);
    font-weight: 500;
    line-height: 1.15;
    letter-spacing: -0.03em;
    transition: transform var(--b-dur) var(--b-ease);
}
.b-faq__icon {
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    border: 1px solid var(--b-line-strong);
    border-radius: 50%;
    transition: transform var(--b-dur) var(--b-ease), background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease), border-color var(--b-dur) var(--b-ease);
}
.b-faq__icon svg { width: 18px; height: 18px; }
.b-faq__item[open] .b-faq__icon { transform: rotate(135deg); background: var(--b-night); border-color: var(--b-night); color: var(--b-sun); }
.b-faq__a { padding: 0 clamp(0px, 4vw, 56px) clamp(22px, 2.4vw, 32px) calc(2.6rem + 14px); }
.b-faq__a p { max-width: 58ch; color: var(--b-fg-soft); }
@media (hover: hover) {
    .b-faq__q:hover .b-faq__qt { transform: translateX(0.3em); }
    .b-faq__q:hover .b-faq__icon { border-color: var(--b-night); }
}
@supports selector(::details-content) {
    .b-faq__item::details-content {
        block-size: 0;
        overflow: clip;
        opacity: 0;
        transition: block-size var(--b-dur) var(--b-ease), opacity var(--b-dur) var(--b-ease), content-visibility var(--b-dur) allow-discrete;
    }
    .b-faq__item[open]::details-content { block-size: auto; opacity: 1; }
}
</style>
