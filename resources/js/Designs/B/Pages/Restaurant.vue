<script setup>
// Restaurant (à la carte) · there are no photos of the main restaurant, so the page is led by type:
// a split hero (title on black, the terrace photo on the right; full-bleed on phones), the kitchen
// beside a menu-card of hours and reservations, three moments of the day, the tennis-court
// restaurant, and a closing call. The à la carte menu stays hidden, as in classic.
import { computed } from 'vue';
import Layout from '../Layout.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import Chapter from '../Components/Chapter.vue';
import ClosingCall from '../Components/ClosingCall.vue';
import Button from '../Components/Button.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';

defineProps({
    page: Object,
    sections: { type: [Object, Array], default: () => ({}) },
    menuCategories: { type: Array, default: () => [] }, // the à la carte menu is not shown yet (same as classic)
    seo: { type: Object, default: () => ({}) },
});

const heroImg = useHero();
const { t, ml, s, site } = useB();

const hours = computed(() => site.value.hours || {});
const phones = computed(() => site.value.contact?.restaurant_phones || []);
const kitchenCloses = computed(() => hours.value.kitchen_closes || '23:00');

const copy = computed(() => ({
    kicker: ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restorant' }),
    title: 'À la carte',
    heroText: ml({
        en: 'Macedonian flavours and contemporary cooking, from breakfast to a late dinner.',
        mk: 'Македонски вкусови и современа кујна, од појадок до доцна вечера.',
        sr: 'Makedonski ukusi i savremena kuhinja, od doručka do kasne večere.',
        tr: 'Makedon lezzetleri ve çağdaş mutfak; kahvaltıdan geç akşam yemeğine kadar.',
        sq: 'Shije maqedonase dhe kuzhinë bashkëkohore, nga mëngjesi deri në darkën e vonë.',
    }),
    heroAlt: ml({ en: 'A cocktail on a marble table, set for dinner', mk: 'Коктел на мермерна маса, поставена за вечера', sr: 'Koktel na mermernom stolu, postavljenom za večeru', tr: 'Akşam yemeği için hazırlanmış mermer masada bir kokteyl', sq: 'Një koktej mbi tryezë mermeri, e shtruar për darkë' }),
    reserve: ml({ en: 'Reserve a table', mk: 'Резервирајте маса', sr: 'Rezervišite sto', tr: 'Masa ayırtın', sq: 'Rezervoni një tryezë' }),
    breakfast: ml({ en: 'Breakfast', mk: 'Појадок', sr: 'Doručak', tr: 'Kahvaltı', sq: 'Mëngjesi' }),
    restaurant: ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restoranti' }),
    kitchen: ml({ en: 'Kitchen', mk: 'Кујна', sr: 'Kuhinja', tr: 'Mutfak', sq: 'Kuzhina' }),
    until: (time) => ml({ en: `until ${time}`, mk: `до ${time}`, sr: `do ${time}`, tr: `${time}'e kadar`, sq: `deri ${time}` }),
    kitchenLabel: ml({ en: 'The kitchen', mk: 'Кујната', sr: 'Kuhinja', tr: 'Mutfak', sq: 'Kuzhina' }),
    kitchenTitle: [
        ml({ en: 'Macedonian flavours,', mk: 'Македонски вкусови,', sr: 'Makedonski ukusi,', tr: 'Makedon lezzetleri,', sq: 'Shije maqedonase,' }),
        ml({ en: 'contemporary cooking', mk: 'современа кујна', sr: 'savremena kuhinja', tr: 'çağdaş mutfak', sq: 'kuzhinë bashkëkohore' }),
    ],
    kitchenText: ml({
        en: 'Our chefs cook with local ingredients and recipes from the region, and bring them to the table in a lighter, modern way.',
        mk: 'Нашите готвачи готват со локални состојки и рецепти од регионот и ги носат на масата на полесен, современ начин.',
        sr: 'Naši kuvari kuvaju sa lokalnim namirnicama i receptima iz regiona i iznose ih na sto na lakši, savremen način.',
        tr: 'Şeflerimiz yerel malzemeler ve bölgenin tarifleriyle pişirir, onları masaya daha hafif ve modern bir yorumla getirir.',
        sq: 'Kuzhinierët tanë gatuajnë me përbërës vendas dhe receta të rajonit, dhe i sjellin në tryezë në një mënyrë më të lehtë e moderne.',
    }),
    hoursLabel: ml({ en: 'Opening hours', mk: 'Работно време', sr: 'Radno vreme', tr: 'Çalışma saatleri', sq: 'Orari' }),
    reservations: ml({ en: 'Reservations', mk: 'Резервации', sr: 'Rezervacije', tr: 'Rezervasyon', sq: 'Rezervime' }),
    momentsLabel: ml({ en: 'Through the day', mk: 'Во текот на денот', sr: 'Tokom dana', tr: 'Gün boyunca', sq: 'Gjatë ditës' }),
    momentsTitle: ml({ en: 'From the first coffee to dessert', mk: 'Од првото кафе до десертот', sr: 'Od prve kafe do deserta', tr: 'İlk kahveden tatlıya', sq: 'Nga kafeja e parë te ëmbëlsira' }),
    tennisAlt: ml({ en: 'Tennis court with the mountains behind', mk: 'Тениски терен со планините во позадина', sr: 'Teniski teren sa planinama u pozadini', tr: 'Arkasında dağlar olan tenis kortu', sq: 'Fushë tenisi me malet në sfond' }),
    tennisLabel: ml({ en: 'Also at the hotel', mk: 'Исто така во хотелот', sr: 'Takođe u hotelu', tr: 'Otelde ayrıca', sq: 'Gjithashtu në hotel' }),
    tennisText: ml({
        en: 'Coffee, fresh drinks and light meals on a terrace beside the tennis courts.',
        mk: 'Кафе, свежи пијалаци и лесни оброци на тераса покрај тениските терени.',
        sr: 'Kafa, sveža pića i laki obroci na terasi pored teniskih terena.',
        tr: 'Tenis kortlarının yanındaki terasta kahve, taze içecekler ve hafif yemekler.',
        sq: 'Kafe, pije të freskëta dhe vakte të lehta në një tarracë pranë fushave të tenisit.',
    }),
    closingTitle: ml({ en: 'Book your table', mk: 'Резервирајте ја вашата маса', sr: 'Rezervišite svoj sto', tr: 'Masanızı ayırtın', sq: 'Rezervoni tryezën tuaj' }),
    closingText: ml({
        en: `Call the restaurant and we will set your table. The kitchen is open until ${kitchenCloses.value}.`,
        mk: `Јавете се во ресторанот и ќе ви ја подготвиме масата. Кујната работи до ${kitchenCloses.value}.`,
        sr: `Pozovite restoran i pripremićemo vaš sto. Kuhinja radi do ${kitchenCloses.value}.`,
        tr: `Restoranı arayın, masanızı hazırlayalım. Mutfak ${kitchenCloses.value}'e kadar açıktır.`,
        sq: `Telefononi restorantin dhe ne do t’jua përgatisim tryezën. Kuzhina punon deri në orën ${kitchenCloses.value}.`,
    }),
    closingAlt: ml({ en: 'Hotel Alexandar Palace lit at twilight', mk: 'Хотел Александар Палас осветлен во самрак', sr: 'Hotel Alexandar Palace osvetljen u sumrak', tr: 'Alacakaranlıkta ışıklandırılmış Alexandar Palace Otel', sq: 'Hotel Alexandar Palace i ndriçuar në muzg' }),
}));

const hoursRows = computed(() => [
    { label: copy.value.breakfast, value: hours.value.breakfast || '06:30 – 10:00' },
    hours.value.restaurant ? { label: copy.value.restaurant, value: hours.value.restaurant } : null,
    { label: copy.value.kitchen, value: copy.value.until(kitchenCloses.value) },
].filter(Boolean));

const moments = computed(() => [
    {
        label: hours.value.breakfast || '06:30 – 10:00',
        title: copy.value.breakfast,
        text: ml({ en: 'Start the day here, before a meeting or a walk in the city park.', mk: 'Започнете го денот овде, пред состанок или прошетка низ Градскиот парк.', sr: 'Započnite dan ovde, pre sastanka ili šetnje Gradskim parkom.', tr: 'Güne burada başlayın; bir toplantıdan ya da Şehir Parkı’nda bir yürüyüşten önce.', sq: 'Filloni ditën këtu, para një takimi ose një shëtitjeje në Parkun e Qytetit.' }),
    },
    {
        label: ml({ en: 'Midday', mk: 'Пладне', sr: 'Podne', tr: 'Öğle', sq: 'Mesdita' }),
        title: ml({ en: 'Lunch', mk: 'Ручек', sr: 'Ručak', tr: 'Öğle yemeği', sq: 'Dreka' }),
        text: ml({ en: 'A business lunch between meetings, or a long table with family.', mk: 'Деловен ручек меѓу два состанока или долга трпеза со семејството.', sr: 'Poslovni ručak između sastanaka ili duga trpeza sa porodicom.', tr: 'Toplantılar arasında bir iş yemeği ya da ailenizle uzun bir sofra.', sq: 'Një drekë pune mes takimeve, ose një tryezë e gjatë me familjen.' }),
    },
    {
        label: copy.value.until(kitchenCloses.value),
        title: ml({ en: 'Dinner', mk: 'Вечера', sr: 'Večera', tr: 'Akşam yemeği', sq: 'Darka' }),
        text: ml({ en: 'Dinner for two or with friends, until late in the evening.', mk: 'Вечера во двајца или со пријатели, до доцна навечер.', sr: 'Večera udvoje ili sa prijateljima, do kasno uveče.', tr: 'İki kişilik ya da arkadaşlarla, akşamın geç saatlerine kadar.', sq: 'Darkë për dy ose me miqtë, deri vonë në mbrëmje.' }),
    },
]);
</script>

<template>
    <Layout
        :title="seo?.title || `${copy.kicker} ${copy.title}`" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
    >
        <!-- Split hero: title on black, the terrace photo (preloaded) on the right -->
        <section class="b-resthero" aria-labelledby="b-rest-title">
            <div class="b-resthero__media">
                <img v-bind="heroImg(asset('img/library/terrace-cocktail.webp'))" :alt="copy.heroAlt" class="b-resthero__img b-kenburns" fetchpriority="high" decoding="async">
            </div>
            <div class="b-resthero__shade" aria-hidden="true"></div>
            <div class="b-resthero__content">
                <h1 id="b-rest-title" class="b-resthero__title">
                    <span class="b-resthero__kicker">{{ copy.kicker }}</span>
                    <span class="b-resthero__name">{{ copy.title }}</span>
                </h1>
                <span class="b-rule" aria-hidden="true"></span>
                <p class="b-resthero__text">{{ copy.heroText }}</p>
                <dl class="b-resthero__hours">
                    <div><dt>{{ copy.breakfast }}</dt><dd>{{ hours.breakfast || '06:30 – 10:00' }}</dd></div>
                    <div><dt>{{ copy.kitchen }}</dt><dd>{{ copy.until(kitchenCloses) }}</dd></div>
                </dl>
                <div class="b-actions">
                    <Button v-if="phones[0]" :href="phones[0].href" variant="sand">{{ copy.reserve }}</Button>
                    <Button href="/tennis-restaurant" variant="link">{{ t('nav.tennis_restaurant') }}</Button>
                </div>
            </div>
        </section>

        <!-- The kitchen + hours card -->
        <section class="b-section" aria-labelledby="b-rest-kitchen">
            <div class="b-container b-rest-kitchen">
                <div v-reveal class="b-stagger">
                    <p class="b-label">{{ copy.kitchenLabel }}</p>
                    <h2 id="b-rest-kitchen" class="b-intro__statement" style="margin-top: 24px">
                        <span v-for="line in copy.kitchenTitle" :key="line">{{ line }}</span>
                    </h2>
                    <span class="b-rule" aria-hidden="true"></span>
                    <p class="b-lead" style="max-width: 520px">{{ copy.kitchenText }}</p>
                </div>
                <div v-reveal="{ delay: 150 }" class="b-card-frame b-rest-card b-reveal">
                    <p class="b-label b-rest-card__label">{{ copy.hoursLabel }}</p>
                    <dl class="b-rest-card__rows">
                        <div v-for="row in hoursRows" :key="row.label" class="b-leader">
                            <dt>{{ row.label }}</dt>
                            <dd>{{ row.value }}</dd>
                        </div>
                    </dl>
                    <span class="b-rule b-rule--center" aria-hidden="true"></span>
                    <p class="b-label b-rest-card__label">{{ copy.reservations }}</p>
                    <p class="b-rest-card__phones">
                        <a v-for="p in phones" :key="p.href" :href="p.href" class="b-underline">{{ p.number }}</a>
                        <a v-if="!phones.length && site.contact?.phone" :href="site.contact.phone_href" class="b-underline">{{ site.contact.phone }}</a>
                    </p>
                </div>
            </div>
        </section>

        <!-- Through the day -->
        <section class="b-section b-section--coal" aria-labelledby="b-rest-moments">
            <div class="b-container">
                <SectionTitle id="b-rest-moments" :label="copy.momentsLabel" :title="copy.momentsTitle" />
                <div v-reveal class="b-trio b-stagger" style="margin-top: clamp(40px, 5vw, 72px)">
                    <article v-for="m in moments" :key="m.title">
                        <p class="b-label">{{ m.label }}</p>
                        <h3 class="b-h3">{{ m.title }}</h3>
                        <p>{{ m.text }}</p>
                    </article>
                </div>
            </div>
        </section>

        <Chapter image="img/activities/teniszaweb.webp" :alt="copy.tennisAlt" :label="copy.tennisLabel" :title="t('nav.tennis_restaurant')"
                 :text="copy.tennisText" align="right" :links="[{ href: '/tennis-restaurant', label: s.discover }]"
                 position="50% 62%" mobile-position="50% 60%" />

        <ClosingCall image="img/library/hotel-twilight.webp" :alt="copy.closingAlt" :label="copy.reservations" :title="copy.closingTitle"
                     :contacts="false" position="50% 50%" layout="frame">
            <div class="b-rest-closing">
                <p class="b-rest-closing__text">{{ copy.closingText }}</p>
                <div class="b-actions">
                    <Button v-for="(p, i) in phones" :key="p.href" :href="p.href" :variant="i === 0 ? 'sand' : 'outline'">{{ p.number }}</Button>
                    <Button v-if="!phones.length && site.contact?.phone" :href="site.contact.phone_href" variant="sand">{{ site.contact.phone }}</Button>
                </div>
            </div>
        </ClosingCall>
    </Layout>
</template>

<style>
/* Restaurant (page-specific) */

/* Split hero. Phones: the photo fills the top half, the type sits below it on black. Desktop: the
   type on black at the left, the photo fills the right half. The photo never covers the whole
   viewport, so Chrome counts it as the Largest Contentful Paint (see README). */
.b-site .b-resthero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: 100vh;
    min-height: 100svh;
    display: flex;
    flex-direction: column;
    background: var(--b-black);
}
.b-site .b-resthero__media {
    position: relative;
    z-index: -2;
    flex: none;
    height: 50vh;
    height: 50svh;
    min-height: 300px;
    overflow: hidden;
}
.b-site .b-resthero__img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: 50% 58%;
    transform-origin: 50% 60%;
}
.b-site .b-resthero__shade {
    position: absolute;
    inset: 0 0 auto;
    z-index: -1;
    height: 50vh;
    height: 50svh;
    min-height: 300px;
    background:
        linear-gradient(0deg, rgba(12, 11, 10, 1) 0%, rgba(12, 11, 10, 0) 38%),
        linear-gradient(180deg, rgba(12, 11, 10, 0.55) 0%, rgba(12, 11, 10, 0) 26%);
}
.b-site .b-resthero__content {
    width: 100%;
    margin-top: -36px;
    padding: 0 var(--b-gutter) calc(64px + var(--b-switcher-room));
}
.b-site .b-resthero__content > * {
    animation: b-rise var(--b-t4) var(--b-ease) both;
}
.b-site .b-resthero__content > :nth-child(2) { animation-delay: 150ms; }
.b-site .b-resthero__content > :nth-child(3) { animation-delay: 300ms; }
.b-site .b-resthero__content > :nth-child(4) { animation-delay: 420ms; }
.b-site .b-resthero__content > :nth-child(5) { animation-delay: 540ms; }
.b-site .b-resthero__title {
    display: flex;
    flex-direction: column;
    gap: 18px;
    font-weight: 300;
    text-transform: uppercase;
}
.b-site .b-resthero__kicker {
    font-size: 12px;
    font-weight: 450;
    letter-spacing: 0.42em;
    color: var(--b-sand);
}
.b-site .b-resthero__name {
    font-size: clamp(42px, 5.6vw, 92px);
    line-height: 1;
    letter-spacing: 0.1em;
    white-space: nowrap;
}
.b-site .b-resthero .b-rule {
    margin: 30px 0 26px;
}
.b-site .b-resthero__text {
    max-width: 440px;
    font-size: var(--b-fs-lead);
    line-height: 1.65;
    font-weight: 300;
}
.b-site .b-resthero__hours {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 36px;
    margin: 26px 0 30px;
}
.b-site .b-resthero__hours dt {
    font-size: var(--b-fs-label);
    font-weight: 450;
    letter-spacing: var(--b-track-label);
    text-transform: uppercase;
    color: var(--b-sand);
}
.b-site .b-resthero__hours dd {
    margin-top: 4px;
    font-size: 16px;
    letter-spacing: 0.06em;
}
@media (min-width: 900px) {
    .b-site .b-resthero {
        height: 100vh;
        height: 100svh;
        min-height: 620px;
        flex-direction: row;
        align-items: center;
    }
    .b-site .b-resthero__media {
        position: absolute;
        inset: 0 0 0 50%;
        height: auto;
    }
    .b-site .b-resthero__shade {
        inset: 0 0 0 50%;
        height: auto;
        background: linear-gradient(90deg, rgba(12, 11, 10, 0.55) 0%, rgba(12, 11, 10, 0) 28%), linear-gradient(180deg, rgba(12, 11, 10, 0.45) 0%, rgba(12, 11, 10, 0) 22%);
    }
    .b-site .b-resthero__content {
        width: 50%;
        margin-top: 0;
        padding: var(--b-header-h) clamp(32px, 5vw, 96px) 0 var(--b-gutter);
    }
}

/* Closing: the text sits at the foot with the phone numbers, the lit building stays clear */
.b-site .b-rest-closing {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 26px;
}
.b-site .b-rest-closing__text {
    max-width: 460px;
    color: var(--b-ink);
}
@media (min-width: 1024px) {
    .b-site .b-rest-closing {
        flex-direction: row;
        align-items: flex-end;
        justify-content: space-between;
        gap: 48px;
        width: 100%;
    }
    .b-site .b-closing--frame .b-closing__actions:has(.b-rest-closing) {
        width: 100%;
    }
}

/* The kitchen + the hours card */
.b-site .b-rest-kitchen {
    display: grid;
    gap: 64px;
}
@media (min-width: 1024px) {
    .b-site .b-rest-kitchen {
        grid-template-columns: minmax(0, 6fr) minmax(0, 5fr);
        gap: clamp(64px, 8vw, 140px);
        align-items: center;
    }
}
.b-site .b-rest-card {
    text-align: center;
}
.b-site .b-rest-card__label {
    margin-bottom: 22px;
}
.b-site .b-rest-card__rows {
    display: grid;
    gap: 16px;
    text-align: left;
}
.b-site .b-rest-card__rows dt {
    font-size: 12px;
    font-weight: 450;
    letter-spacing: 0.28em;
    text-transform: uppercase;
}
.b-site .b-rest-card__rows dd {
    font-size: 16px;
    letter-spacing: 0.06em;
    color: var(--b-ink-2);
}
.b-site .b-rest-card .b-rule {
    margin: 40px auto 34px;
}
.b-site .b-rest-card__phones {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    font-size: clamp(20px, 1.9vw, 26px);
    font-weight: 300;
    letter-spacing: 0.1em;
}
</style>
