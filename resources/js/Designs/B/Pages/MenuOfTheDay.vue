<script setup>
// Menu of the Day (/restaurant-menu): standalone presentation page, noindex like classic.
// Same data as classic: the admin menu sections, or the sample sections while it is empty.
import { computed, onMounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import Layout from '../Layout.vue';
import { useB, longestWord } from '../composables/useB';
import { vReveal } from '../directives';
import { DEMO_SECTIONS } from '../data/menuOfTheDay';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';

const props = defineProps({
    sections: { type: Array, default: () => [] },
    phone: { type: String, default: '' },
    seo: { type: Object, default: () => ({}) },
});

const { ml, locale, site, L } = useB();

const menuSections = computed(() => (props.sections.length ? props.sections : (DEMO_SECTIONS[locale.value] || DEMO_SECTIONS.en)));
const formatPrice = (price) => (price ? `${Number(price).toFixed(0)} MKD` : '');

const W = computed(() => ({
    title: ml({ en: 'Menu of the Day', mk: 'Мени на Денот', sr: 'Meni Dana', tr: 'Günün Menüsü', sq: 'Menyja e Ditës' }),
    intro: ml({ en: 'Prepared fresh in our kitchen every day.', mk: 'Секој ден свежо подготвено во нашата кујна.', sr: 'Svakog dana sveže pripremljeno u našoj kuhinji.', tr: 'Her gün mutfağımızda taze hazırlanır.', sq: 'Përgatitet i freskët në kuzhinën tonë çdo ditë.' }),
    pick: ml({ en: 'A dish of your choice from the list below', mk: 'Јадење по ваш избор од листата подолу', sr: 'Jelo po vašem izboru sa liste ispod', tr: 'Aşağıdaki listeden seçeceğiniz bir yemek', sq: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë' }),
    reserve: ml({ en: 'Reserve a Table', mk: 'Резервирајте Маса', sr: 'Rezervišite Sto', tr: 'Masa Rezervasyonu', sq: 'Rezervoni një Tavolinë' }),
    join: ml({ en: 'Join us for the menu of the day at Alexandar Palace. Our team will be glad to arrange your table.', mk: 'Придружете ни се за менито на денот во Александар Палас. Нашиот тим со задоволство ќе ви ја резервира масата.', sr: 'Pridružite nam se za meni dana u Aleksandar Palasu. Naš tim će rado rezervisati vaš sto.', tr: 'Alexandar Palace\'da günün menüsü için bize katılın. Ekibimiz masanızı ayarlamaktan mutluluk duyacaktır.', sq: 'Bashkohuni me ne për menynë e ditës në Alexandar Palace. Ekipi ynë do të jetë i lumtur t\'ju rezervojë tavolinën.' }),
    callUs: ml({ en: 'Call Us', mk: 'Јавете ни се', sr: 'Pozovite Nas', tr: 'Bizi Arayın', sq: 'Na Telefononi' }),
    dishes: ml({ en: 'dishes', mk: 'јадења', sr: 'jela', tr: 'yemek', sq: 'pjata' }),
    sections: ml({ en: 'Menu sections', mk: 'Делови од менито', sr: 'Delovi menija', tr: 'Menü bölümleri', sq: 'Pjesët e menysë' }),
}));

const callNumber = computed(() => props.phone || site.value.contact?.phone || '');
const callHref = computed(() => (props.phone ? `tel:${props.phone.replace(/[^\d+]/g, '')}` : site.value.contact?.phone_href || ''));

// Today's date in Skopje (after mount, so it is always the visitor's "today" there)
const today = ref('');
const dateLocales = { en: 'en-GB', mk: 'mk-MK', sr: 'sr-Latn-RS', tr: 'tr-TR', sq: 'sq-AL' };
onMounted(() => {
    try {
        const tag = dateLocales[locale.value] || 'en-GB';
        const long = new Intl.DateTimeFormat(tag, { weekday: 'long', day: 'numeric', month: 'long', timeZone: 'Europe/Skopje' });
        // Browsers without this language's names fall back to English: show a numeric date then
        today.value = long.resolvedOptions().locale.startsWith(locale.value)
            ? long.format(new Date())
            : new Intl.DateTimeFormat('de-DE', { day: '2-digit', month: '2-digit', year: 'numeric', timeZone: 'Europe/Skopje' }).format(new Date());
    } catch {
        today.value = '';
    }
});
</script>

<template>
    <Layout
        :title="seo?.title || W.title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :alternateUrls="seo?.alternateUrls"
        :noIndex="true"
        :hideBookingSection="true"
    >
        <!-- ============ HERO (typographic) ============ -->
        <section class="b-thero b-tone-night b-mod-hero" aria-labelledby="b-mod-title">
            <div class="b-wrap">
                <div class="b-thero__text">
                    <p class="b-kicker"><Link href="/restaurant" class="b-mod-back">À la carte</Link><template v-if="today"> · {{ today }}</template></p>
                    <h1 id="b-mod-title" class="b-thero__title" :style="{ '--word': longestWord(W.title) }">{{ W.title }}</h1>
                    <p class="b-thero__lead">{{ W.intro }}</p>
                </div>
                <nav class="b-mod-index" :aria-label="W.sections">
                    <a v-for="(section, i) in menuSections" :key="section.title" :href="`#b-mod-${i + 1}`" class="b-mod-index__item">
                        <span class="b-mod-index__name">{{ section.title }}</span>
                        <Icon name="arrow-down" class="b-mod-index__go" />
                    </a>
                </nav>
            </div>
        </section>

        <!-- ============ THE BOARD ============ -->
        <section class="b-tone-bone b-mod-board">
            <div class="b-wrap">
                <article v-for="(section, i) in menuSections" :id="`b-mod-${i + 1}`" :key="section.title" class="b-mod-sec b-grid" :aria-labelledby="`b-mod-h-${i + 1}`">
                    <header class="b-mod-sec__head">
                        <div class="b-stack-y" style="--gap: 12px">
                            <h2 :id="`b-mod-h-${i + 1}`" class="b-h2">{{ section.title }}</h2>
                            <p class="b-label b-muted">{{ section.subtitle || W.pick }}</p>
                        </div>
                    </header>
                    <ol class="b-mod-list">
                        <li v-for="(item, j) in section.items" :key="item.name" v-reveal class="b-mod-item" :style="{ '--d': j % 4 }">
                            <div class="b-mod-item__row">
                                <h3 class="b-mod-item__name">{{ item.name }}</h3>
                                <span class="b-mod-item__dots" aria-hidden="true"></span>
                                <span v-if="item.price" class="b-mod-item__price b-num">{{ formatPrice(item.price) }}</span>
                            </div>
                            <p v-if="item.description" class="b-mod-item__desc">{{ item.description }}</p>
                        </li>
                    </ol>
                </article>
            </div>
        </section>

        <!-- ============ RESERVE ============ -->
        <section class="b-tone-sun b-cta b-mod-reserve" aria-labelledby="b-mod-reserve">
            <div class="b-wrap b-cta__inner">
                <div class="b-cq">
                    <h2 id="b-mod-reserve" v-reveal class="b-cta__title" :style="{ '--word': longestWord(W.reserve) }">{{ W.reserve }}</h2>
                    <p class="b-cta__facts" style="margin-top: 18px; max-width: 46ch">{{ W.join }}</p>
                </div>
                <div class="b-cta__side">
                    <div class="b-cta__actions">
                        <Btn v-if="callNumber" :href="callHref" icon="phone" size="lg" :label="callNumber" :aria-label="`${W.callUs}: ${callNumber}`" />
                        <Btn href="/restaurant" variant="ghost" size="lg" icon="arrow-left" label="À la carte" />
                    </div>
                    <p v-if="site.hours?.restaurant || site.hours?.breakfast" class="b-cta__facts">
                        <template v-if="site.hours?.breakfast">{{ ml({ en: 'Breakfast', mk: 'Појадок', sr: 'Doručak', tr: 'Kahvaltı', sq: 'Mëngjesi' }) }} {{ site.hours.breakfast }}</template>
                        <template v-if="site.hours?.breakfast && site.hours?.restaurant"> · </template>
                        <template v-if="site.hours?.restaurant">{{ ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restorant' }) }} {{ site.hours.restaurant }}</template>
                    </p>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Menu of the Day — page layout */
.b-mod-hero .b-thero__text { margin-bottom: clamp(40px, 6vw, 88px); }
.b-mod-back { text-decoration: underline; text-decoration-color: rgba(238, 233, 223, 0.4); text-underline-offset: 0.25em; }
.b-mod-back:hover { color: var(--b-sun); }
.b-mod-index { display: grid; border-top: 1px solid var(--b-line); animation: b-rise-soft 1s var(--b-ease-out) 650ms backwards; }
@media (min-width: 768px) { .b-mod-index { grid-template-columns: repeat(auto-fit, minmax(0, 1fr)); } }
.b-mod-index__item {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    gap: 12px;
    padding: 16px 0;
    border-bottom: 1px solid var(--b-line);
    transition: color var(--b-dur-fast) var(--b-ease);
}
@media (min-width: 768px) {
    .b-mod-index__item { border-bottom: 0; padding: 18px 20px 18px 0; }
    .b-mod-index__item + .b-mod-index__item { padding-left: 20px; border-left: 1px solid var(--b-line); }
}
.b-mod-index__name { font-family: var(--b-font-display); font-size: clamp(1rem, 1.5vw, 1.35rem); font-weight: 500; letter-spacing: -0.02em; }
.b-mod-index__go { width: 18px; height: 18px; color: var(--b-fg-muted); transition: transform var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease); }
@media (hover: hover) {
    .b-mod-index__item:hover { color: var(--b-sun); }
    .b-mod-index__item:hover .b-mod-index__go { color: var(--b-sun); transform: translateY(3px); }
}

.b-mod-phone { display: inline-block; margin-top: 22px; font-family: var(--b-font-display); font-size: clamp(1.6rem, 3.4vw, 3rem); font-weight: 500; letter-spacing: -0.045em; line-height: 1.1; }
.b-mod-hours dd { font-size: clamp(0.95rem, 1.25vw, 1.2rem); }
@media (min-width: 640px) { .b-mod-hours dd { white-space: nowrap; } }
@media (max-width: 639px) { .b-mod-hours { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.b-mod-board { padding-block: clamp(24px, 4vw, 56px) var(--b-section); }
.b-mod-sec { row-gap: clamp(24px, 3vw, 40px); padding-block: clamp(48px, 7vw, 112px); border-bottom: 1px solid var(--b-line-strong); scroll-margin-top: 12px; }
.b-mod-sec:last-child { border-bottom: 0; padding-bottom: 0; }
.b-mod-sec__head { display: grid; gap: clamp(14px, 2vw, 28px); align-content: start; }
.b-mod-sec__num {
    font-family: var(--b-font-display);
    font-size: clamp(4.5rem, 12vw, 11rem);
    font-weight: 200;
    line-height: 0.8;
    letter-spacing: -0.07em;
}
@media (min-width: 1024px) {
    .b-mod-sec__head { grid-column: 1 / span 4; position: sticky; top: calc(var(--b-header-h) + 32px); align-self: start; }
    .b-mod-list { grid-column: 6 / -1; }
}
.b-mod-list { border-top: 1px solid var(--b-line); }
.b-mod-item { padding: clamp(18px, 2vw, 26px) 0; border-bottom: 1px solid var(--b-line); }
.b-mod-item__row { display: flex; align-items: baseline; gap: 14px; }
.b-mod-item__name { font-size: clamp(1.15rem, 1.9vw, 1.75rem); font-weight: 500; letter-spacing: -0.03em; line-height: 1.12; }
.b-mod-item__dots { flex: 1 1 24px; min-width: 24px; border-bottom: 2px dotted var(--b-line-strong); translate: 0 -0.3em; }
.b-mod-item__price {
    flex: none;
    font-size: 0.9375rem;
    font-weight: 500;
    letter-spacing: 0.02em;
    white-space: nowrap;
    transition: background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease);
}
.b-mod-item__desc { margin-top: 6px; max-width: 52ch; color: var(--b-fg-muted); font-size: 0.9375rem; }

</style>
