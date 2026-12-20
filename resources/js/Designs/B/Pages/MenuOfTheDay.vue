<script setup>
// Menu of the day (/restaurant-menu, noindex, not linked yet) · a type-led menu card: a full-screen
// typographic opening with an index of the courses, one section per course (sticky heading beside
// the dishes, dotted leaders to the price), and a call to reserve. Same data as classic: the
// `sections` from Admin → Menu, or classic's fallback menu while there are none.
import { computed } from 'vue';
import Layout from '../Layout.vue';
import Wordmark from '../Components/Wordmark.vue';
import ScrollHint from '../Components/ScrollHint.vue';
import ClosingCall from '../Components/ClosingCall.vue';
import Button from '../Components/Button.vue';
import { vReveal } from '../reveal';
import { useB } from '../lib';
import { demoSectionsData } from '../data/dayMenuDemo';

const props = defineProps({
    sections: { type: Array, default: () => [] },
    phone: { type: String, default: '' },
    seo: { type: Object, default: () => ({}) },
});

const { ml, locale, site } = useB();

const menuSections = computed(() => (props.sections.length ? props.sections : (demoSectionsData[locale.value] || demoSectionsData.en)));
const formatPrice = (price) => (price ? `${Number(price).toFixed(0)} MKD` : '');

const callHref = computed(() => (props.phone ? `tel:${props.phone.replace(/[^\d+]/g, '')}` : site.value.contact?.phone_href || ''));
const callNumber = computed(() => props.phone || site.value.contact?.phone || '');

const copy = computed(() => ({
    title: ml({ en: 'Menu of the Day', mk: 'Мени на денот', sr: 'Meni dana', tr: 'Günün Menüsü', sq: 'Menyja e ditës' }),
    kicker: ml({ en: 'Restaurant · À la carte', mk: 'Ресторан · À la carte', sr: 'Restoran · À la carte', tr: 'Restoran · À la carte', sq: 'Restorant · À la carte' }),
    lead: ml({
        en: 'Prepared fresh by our kitchen, every day.',
        mk: 'Секој ден свежо подготвено во нашата кујна.',
        sr: 'Svakog dana sveže pripremljeno u našoj kuhinji.',
        tr: 'Mutfağımızda her gün taze hazırlanır.',
        sq: 'Përgatitur të freskëta nga kuzhina jonë, çdo ditë.',
    }),
    courses: ml({ en: 'Courses', mk: 'Јадења', sr: 'Jela', tr: 'Bölümler', sq: 'Pjatat' }),
    choice: ml({ en: 'A dish of your choice from the list below', mk: 'Јадење по ваш избор од листата подолу', sr: 'Jelo po vašem izboru sa liste ispod', tr: 'Aşağıdaki listeden seçeceğiniz bir yemek', sq: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë' }),
    reserveLabel: ml({ en: 'Reservations', mk: 'Резервации', sr: 'Rezervacije', tr: 'Rezervasyon', sq: 'Rezervime' }),
    reserveTitle: ml({ en: 'Reserve a table', mk: 'Резервирајте маса', sr: 'Rezervišite sto', tr: 'Masa ayırtın', sq: 'Rezervoni një tryezë' }),
    reserveText: ml({
        en: 'Join us for the menu of the day at Alexandar Palace. Our team will be glad to arrange your table.',
        mk: 'Придружете ни се за менито на денот во Александар Палас. Нашиот тим со задоволство ќе ви ја резервира масата.',
        sr: 'Pridružite nam se za meni dana u Aleksandar Palasu. Naš tim će rado rezervisati vaš sto.',
        tr: 'Alexandar Palace’ta günün menüsü için bize katılın. Ekibimiz masanızı ayarlamaktan mutluluk duyacaktır.',
        sq: 'Bashkohuni me ne për menynë e ditës në Alexandar Palace. Ekipi ynë do të jetë i lumtur t’ju rezervojë tavolinën.',
    }),
    back: ml({ en: 'Back to the restaurant', mk: 'Назад кон ресторанот', sr: 'Nazad na restoran', tr: 'Restorana dön', sq: 'Kthehu te restoranti' }),
    closingAlt: ml({ en: 'A cocktail on a marble table, set for dinner', mk: 'Коктел на мермерна маса, поставена за вечера', sr: 'Koktel na mermernom stolu, postavljenom za večeru', tr: 'Akşam yemeği için hazırlanmış mermer masada bir kokteyl', sq: 'Një koktej mbi tryezë mermeri, e shtruar për darkë' }),
}));
</script>

<template>
    <Layout
        :title="seo?.title || copy.title" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :alternate-urls="seo?.alternateUrls" no-index hide-booking-section
    >
        <!-- Opening: the menu card's cover -->
        <section class="b-daymenu-open" aria-labelledby="b-daymenu-title">
            <div class="b-daymenu-open__frame" aria-hidden="true"></div>
            <div class="b-daymenu-open__inner">
                <Wordmark size="lg" />
                <span class="b-rule b-rule--center" aria-hidden="true"></span>
                <p class="b-label">{{ copy.kicker }}</p>
                <h1 id="b-daymenu-title" class="b-display b-daymenu-open__title">{{ copy.title }}</h1>
                <p class="b-daymenu-open__lead">{{ copy.lead }}</p>
                <nav class="b-daymenu-index" :aria-label="copy.courses">
                    <a v-for="(section, i) in menuSections" :key="section.title" :href="`#b-menu-${i}`" class="b-underline">{{ section.title }}</a>
                </nav>
            </div>
            <ScrollHint />
        </section>

        <!-- Courses -->
        <section v-for="(section, i) in menuSections" :id="`b-menu-${i}`" :key="section.title"
                 class="b-section b-anchor b-daymenu-sec" :class="{ 'b-section--coal': i % 2 === 0 }" :aria-labelledby="`b-menu-title-${i}`">
            <div class="b-container b-daymenu-sec__grid">
                <header v-reveal class="b-daymenu-sec__head b-stagger">
                    <p class="b-label">{{ section.subtitle || copy.choice }}</p>
                    <h2 :id="`b-menu-title-${i}`" class="b-h2">{{ section.title }}</h2>
                    <span class="b-rule" aria-hidden="true"></span>
                </header>
                <ul v-reveal class="b-daymenu-items b-stagger">
                    <li v-for="item in section.items" :key="item.name">
                        <div :class="{ 'b-leader': item.price }">
                            <h3 class="b-daymenu-items__name">{{ item.name }}</h3>
                            <span v-if="item.price" class="b-daymenu-items__price">{{ formatPrice(item.price) }}</span>
                        </div>
                        <p v-if="item.description">{{ item.description }}</p>
                    </li>
                </ul>
            </div>
        </section>

        <ClosingCall image="img/library/terrace-cocktail.webp" :alt="copy.closingAlt" :label="copy.reserveLabel" :title="copy.reserveTitle"
                     :text="copy.reserveText" :contacts="false" position="50% 60%">
            <div class="b-actions b-actions--center">
                <Button v-if="callNumber" :href="callHref" variant="sand">{{ callNumber }}</Button>
                <Button href="/restaurant" variant="link">{{ copy.back }}</Button>
            </div>
        </ClosingCall>
    </Layout>
</template>

<style>
/* Menu of the day (page-specific) */
.b-site .b-daymenu-open {
    position: relative;
    min-height: 100vh;
    min-height: 100svh;
    display: grid;
    place-items: center;
    padding: calc(var(--b-header-h) + 48px) var(--b-gutter) calc(140px + var(--b-switcher-room));
    text-align: center;
    background:
        radial-gradient(ellipse 60% 50% at 50% 45%, rgba(191, 174, 148, 0.08) 0%, rgba(191, 174, 148, 0) 100%),
        var(--b-black);
}
.b-site .b-daymenu-open__frame {
    position: absolute;
    inset: calc(var(--b-header-h) + 12px) clamp(12px, 3vw, 40px) clamp(12px, 3vw, 40px);
    border: 1px solid var(--b-line);
    pointer-events: none;
    animation: b-fade var(--b-t4) var(--b-ease) 200ms both;
}
.b-site .b-daymenu-open__frame::before {
    content: '';
    position: absolute;
    inset: 8px;
    border: 1px solid rgba(191, 174, 148, 0.22);
}
.b-site .b-daymenu-open__inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    max-width: 900px;
}
.b-site .b-daymenu-open__inner > * {
    animation: b-rise var(--b-t4) var(--b-ease) both;
}
.b-site .b-daymenu-open__inner > :nth-child(2) { animation-delay: 150ms; }
.b-site .b-daymenu-open__inner > :nth-child(3) { animation-delay: 300ms; }
.b-site .b-daymenu-open__inner > :nth-child(4) { animation-delay: 420ms; }
.b-site .b-daymenu-open__inner > :nth-child(5) { animation-delay: 540ms; }
.b-site .b-daymenu-open__inner > :nth-child(6) { animation-delay: 660ms; }
.b-site .b-daymenu-open .b-rule {
    margin: 34px auto 30px;
}
.b-site .b-daymenu-open__title {
    margin-top: 22px;
}
.b-site .b-daymenu-open__lead {
    margin-top: 26px;
    font-size: var(--b-fs-lead);
    font-weight: 300;
    color: var(--b-ink-2);
}
.b-site .b-daymenu-index {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px 34px;
    margin-top: 44px;
    font-size: 11.5px;
    font-weight: 450;
    letter-spacing: 0.28em;
    text-transform: uppercase;
}

/* A course: sticky heading beside the dishes */
.b-site .b-daymenu-sec__grid {
    display: grid;
    gap: 40px;
}
.b-site .b-daymenu-sec__head .b-label {
    margin-bottom: 18px;
}
.b-site .b-daymenu-sec__head .b-rule {
    margin: 26px 0 0;
}
@media (min-width: 1024px) {
    .b-site .b-daymenu-sec__grid {
        grid-template-columns: minmax(0, 4fr) minmax(0, 7fr);
        gap: clamp(64px, 8vw, 140px);
        align-items: start;
    }
    .b-site .b-daymenu-sec__head {
        position: sticky;
        top: calc(var(--b-header-h) + 48px);
    }
}
.b-site .b-daymenu-items {
    border-top: 1px solid var(--b-line);
}
.b-site .b-daymenu-items li {
    padding: 24px 0 22px;
    border-bottom: 1px solid var(--b-line);
}
.b-site .b-daymenu-items__name {
    font-size: clamp(14.5px, 1.2vw, 16px);
    font-weight: 400;
    line-height: 1.4;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}
.b-site .b-daymenu-items__price {
    font-size: 15px;
    letter-spacing: 0.08em;
    color: var(--b-sand);
}
.b-site .b-daymenu-items p {
    margin-top: 6px;
    font-size: 15px;
    line-height: 1.6;
    color: var(--b-ink-3);
}
</style>
