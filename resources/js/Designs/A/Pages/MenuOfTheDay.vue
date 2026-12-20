<script setup>
// Menu of the Day (/restaurant-menu, noindex, not linked from the menu yet — as in classic).
// Classic is a standalone full-screen slider with its own stylesheet (day_menu.css, not loaded
// here); Design A sets the same data as a printed menu card: the day's date, the sections with
// dotted leaders and prices, type only (there are no photographs of the kitchen's own dishes).
// Same data as classic: `sections` from the controller, classic's sample menu when empty.
import { computed, onMounted, ref } from 'vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import Heading from '../Components/Heading.vue';
import Icon from '../Components/Icon.vue';
import TextLink from '../Components/TextLink.vue';
import { intlLocale } from '../lib/format';
import { prefersReducedMotion, vReveal } from '../lib/motion';
import { MENU_DEMO } from '../lib/venues';

const props = defineProps({
    sections: { type: Array, default: () => [] },
    phone: { type: String, default: '' },
    seo: { type: Object, default: () => ({}) },
});

const { locale, ml } = useLocale();
const site = useSite();

const title = () => ml({ en: 'Menu of the Day', mk: 'Мени на Денот', sr: 'Meni Dana', tr: 'Günün Menüsü', sq: 'Menyja e Ditës' });
const menu = computed(() => (props.sections.length ? props.sections : MENU_DEMO[locale.value] || MENU_DEMO.en));
const fallbackSubtitle = () => ml({ en: 'A dish of your choice from the list below', mk: 'Јадење по ваш избор од листата подолу', sr: 'Jelo po vašem izboru sa liste ispod', tr: 'Aşağıdaki listeden seçeceğiniz bir yemek', sq: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë' });

// Same price format as classic
const formatPrice = (price) => (price ? `${Number(price).toFixed(0)} MKD` : '');


const phoneNumber = computed(() => props.phone || site.value.contact?.phone || '');
const phoneHref = computed(() => (props.phone ? `tel:${props.phone.replace(/[^\d+]/g, '')}` : site.value.contact?.phone_href));

// Today's date, written out (Chrome has no Intl data for Macedonian and Albanian)
const LONG = {
    mk: { days: ['недела', 'понеделник', 'вторник', 'среда', 'четврток', 'петок', 'сабота'], months: ['јануари', 'февруари', 'март', 'април', 'мај', 'јуни', 'јули', 'август', 'септември', 'октомври', 'ноември', 'декември'] },
    sq: { days: ['e diel', 'e hënë', 'e martë', 'e mërkurë', 'e enjte', 'e premte', 'e shtunë'], months: ['janar', 'shkurt', 'mars', 'prill', 'maj', 'qershor', 'korrik', 'gusht', 'shtator', 'tetor', 'nëntor', 'dhjetor'] },
};
const today = ref('');
const formatToday = () => {
    const d = new Date();
    const names = LONG[locale.value];
    if (names) return `${names.days[d.getDay()]}, ${d.getDate()} ${names.months[d.getMonth()]} ${d.getFullYear()}`;
    return new Intl.DateTimeFormat(intlLocale(locale.value), { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(d);
};

onMounted(() => {
    today.value = formatToday();
});

const jump = (event, i) => {
    const el = document.getElementById(`menu-${i + 1}`);
    if (!el) return;
    event.preventDefault();
    el.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'start' });
    history.replaceState(null, '', `#menu-${i + 1}`);
};
</script>

<template>
    <Layout
        :title="seo?.title || title()"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
        :no-index="true"
        :hide-booking-section="true"
        solid-header
    >
        <!-- Card head -->
        <section class="a-tone-paper mod-head" aria-labelledby="mod-title">
            <div class="a-wrap mod-head__inner">
                <p class="a-label">{{ site.site_name || 'Alexandar Palace' }}</p>
                <Heading id="mod-title" as="h1" size="display" class="mod-head__title" :text="title()" reveal="load" />
                <p class="mod-head__date" aria-live="off">{{ today || ' ' }}</p>
                <span class="mod-ornament" aria-hidden="true"><i></i></span>
                <p class="a-lead a-muted mod-head__lead">{{ ml({ en: 'A short menu from our kitchen, different every day.', mk: 'Кратко мени од нашата кујна, различно секој ден.', sr: 'Kratak meni iz naše kuhinje, drugačiji svakog dana.', tr: 'Mutfağımızdan her gün değişen kısa bir menü.', sq: 'Një menu e shkurtër nga kuzhina jonë, e ndryshme çdo ditë.' }) }}</p>
                <nav v-if="menu.length > 1" class="mod-index" :aria-label="title()">
                    <a v-for="(section, i) in menu" :key="section.title" :href="`#menu-${i + 1}`" class="mod-index__link" @click="jump($event, i)">
                        {{ section.title }}
                    </a>
                </nav>
            </div>
        </section>

        <!-- Sections -->
        <div class="a-tone-paper mod-body">
            <div class="a-wrap a-grid mod-body__grid">
                <div class="a-col mod-list">
                    <section
                        v-for="(section, i) in menu"
                        :id="`menu-${i + 1}`"
                        :key="section.title"
                        :data-index="i"
                        class="mod-section"
                        :aria-labelledby="`menu-${i + 1}-title`"
                    >
                        <header class="mod-section__head">
                            <h2 :id="`menu-${i + 1}-title`" v-reveal class="a-h2">{{ section.title }}</h2>
                            <p v-reveal="80" class="a-label">{{ section.subtitle || fallbackSubtitle() }}</p>
                        </header>
                        <ul class="mod-items">
                            <li v-for="item in section.items" :key="item.name" v-reveal class="mod-item">
                                <div class="mod-item__line">
                                    <h3 class="mod-item__name">{{ item.name }}</h3>
                                    <span v-if="item.price" class="mod-item__dots" aria-hidden="true"></span>
                                    <span v-if="item.price" class="a-num mod-item__price">{{ formatPrice(item.price) }}</span>
                                </div>
                                <p v-if="item.description" class="a-muted mod-item__desc">{{ item.description }}</p>
                            </li>
                        </ul>
                    </section>
                </div>
            </div>
        </div>

        <!-- Reserve -->
        <section class="a-section a-tone-stone mod-reserve" aria-labelledby="mod-reserve-title">
            <div class="a-wrap a-grid mod-reserve__grid">
                <div class="a-col mod-reserve__text">
                    <Heading id="mod-reserve-title" size="h1" :text="ml({ en: 'Reserve a table', mk: 'Резервирајте маса', sr: 'Rezervišite sto', tr: 'Masa ayırtın', sq: 'Rezervoni një tavolinë' })" />
                    <p v-reveal="120" class="a-muted mod-reserve__lead">{{ ml({ en: 'Join us for the menu of the day at Alexandar Palace. Our team will be glad to arrange your table.', mk: 'Придружете ни се за менито на денот во Александар Палас. Нашиот тим со задоволство ќе ви ја резервира масата.', sr: 'Pridružite nam se za meni dana u Aleksandar Palasu. Naš tim će rado rezervisati vaš sto.', tr: 'Alexandar Palace\'da günün menüsü için bize katılın. Ekibimiz masanızı ayarlamaktan mutluluk duyacaktır.', sq: 'Bashkohuni me ne për menynë e ditës në Alexandar Palace. Ekipi ynë do të jetë i lumtur t\'ju rezervojë tavolinën.' }) }}</p>
                </div>
                <div class="a-col mod-reserve__side">
                    <a v-if="phoneNumber" v-reveal :href="phoneHref" class="mod-reserve__phone">
                        <span class="a-label">{{ ml({ en: 'Call Us', mk: 'Јавете ни се', sr: 'Pozovite Nas', tr: 'Bizi Arayın', sq: 'Na Telefononi' }) }}</span>
                        <span class="mod-reserve__number"><Icon name="phone" />{{ phoneNumber }}</span>
                    </a>
                    <div v-reveal="120">
                        <TextLink href="/restaurant" back>{{ ml({ en: 'Restaurant À La Carte', mk: 'Ресторан À La Carte', sr: 'Restoran À La Carte', tr: 'À La Carte Restoran', sq: 'Restorant À La Carte' }) }}</TextLink>
                    </div>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
/* Head */
.mod-head { padding: calc(var(--a-header-h) + clamp(48px, 7vw, 128px)) 0 clamp(56px, 7vw, 120px); }
.mod-head__inner { display: grid; justify-items: center; text-align: center; gap: 22px; }
.mod-head__title { margin-top: 4px; }
.mod-head__date { min-height: 1.4em; font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: clamp(1.125rem, 1rem + .5vw, 1.5rem); line-height: 1.4; letter-spacing: .01em; }
.mod-head__date::first-letter { text-transform: uppercase; }
.mod-head__lead { max-width: 24em; }
.mod-ornament { position: relative; display: block; width: min(320px, 70%); height: 1px; margin-block: 6px; background: var(--a-rule-strong); }
.mod-ornament i { position: absolute; left: 50%; top: 50%; width: 9px; height: 9px; margin: -4.5px 0 0 -4.5px; border: 1px solid var(--a-accent); background: var(--a-bg); transform: rotate(45deg); }
.mod-index { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px 32px; margin-top: 18px; }
.mod-index__link { display: inline-flex; align-items: baseline; gap: 10px; padding-block: 6px; color: var(--a-fg); font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: 1.25rem; background: linear-gradient(currentColor, currentColor) 0 100% / 0 1px no-repeat; transition: background-size .7s var(--a-ease); }
.mod-index__link:hover { background-size: 100% 1px; }

/* Body */
.mod-body { padding-bottom: var(--a-section); border-top: 1px solid var(--a-rule); }
.mod-section { padding-top: clamp(56px, 6vw, 112px); scroll-margin-top: calc(var(--a-header-h) + 8px); }
.mod-section__head { display: grid; gap: 12px; justify-items: start; margin-bottom: clamp(24px, 3vw, 40px); }
.mod-items { border-top: 1px solid var(--a-rule-strong); }
.mod-item { padding: 20px 0 22px; border-bottom: 1px solid var(--a-rule); }
.mod-item__line { display: flex; align-items: baseline; gap: 12px; }
.mod-item__name { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: clamp(1.25rem, 1.12rem + .5vw, 1.625rem); line-height: 1.2; text-wrap: balance; }
.mod-item__dots { flex: 1; min-width: 24px; height: 1px; transform: translateY(-.3em); background-image: radial-gradient(circle, var(--a-fg-muted) .7px, transparent 1px); background-size: 6px 1px; background-repeat: repeat-x; opacity: .7; }
.mod-item__price { flex: none; font-size: clamp(1.125rem, 1.05rem + .3vw, 1.375rem); white-space: nowrap; }
.mod-item__desc { margin-top: 6px; font-size: var(--a-fs-small); max-width: 34em; }

@media (min-width: 900px) {
    .mod-list { grid-column: 3 / span 8; }
    .mod-section__head { justify-items: center; text-align: center; }
}

/* Reserve */
.mod-reserve__grid { row-gap: 40px; align-items: end; }
.mod-reserve__text { display: grid; gap: 22px; }
.mod-reserve__lead { max-width: 30em; }
.mod-reserve__side { display: grid; gap: 32px; justify-items: start; }
.mod-reserve__phone { display: grid; gap: 8px; color: var(--a-fg); }
.mod-reserve__number { display: inline-flex; align-items: center; gap: 14px; font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: clamp(1.75rem, 1.3rem + 1.8vw, 3rem); line-height: 1.1; }
.mod-reserve__number .a-icon { width: 22px; height: 22px; color: var(--a-accent); }
@media (min-width: 900px) {
    .mod-reserve__text { grid-column: 1 / span 7; }
    .mod-reserve__side { grid-column: 9 / span 4; }
}
</style>
