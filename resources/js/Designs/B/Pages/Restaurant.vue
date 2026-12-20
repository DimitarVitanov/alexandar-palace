<script setup>
import { computed } from 'vue';
import Layout from '../Layout.vue';
import { useB } from '../composables/useB';
import { vReveal } from '../directives';
import { fmtMinutes, parseRange, parseTime, useSkopjeClock } from '../composables/hours';
import PageHero from '../Components/PageHero.vue';
import SectionHead from '../Components/SectionHead.vue';
import RevealText from '../Components/RevealText.vue';
import Marquee from '../Components/Marquee.vue';
import BentoTile from '../Components/BentoTile.vue';
import RingBadge from '../Components/RingBadge.vue';
import OpenNow from '../Components/OpenNow.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';
import SunMark from '../Components/SunMark.vue';

const props = defineProps({
    page: Object,
    sections: [Object, Array],
    menuCategories: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, site, L } = useB();

// The À La Carte menu stays hidden (like classic) until the real dishes, photos and prices are in.

const title = computed(() => ml({ en: 'Restaurant À La Carte', mk: 'Ресторан À La Carte', sr: 'Restoran À La Carte', tr: 'À La Carte Restoran', sq: 'Restorant À La Carte' }));
// Hero lines: the restaurant word, then "À La Carte"
const heroTitle = computed(() => ml({ en: 'Restaurant<br>À La Carte', mk: 'Ресторан<br>À La Carte', sr: 'Restoran<br>À La Carte', tr: 'À La Carte<br>Restoran', sq: 'Restorant<br>À La Carte' }));
const lead = computed(() => ml({ en: 'Experience culinary excellence at our award-winning restaurant, where traditional Macedonian flavors meet contemporary cuisine.', mk: 'Доживејте кулинарска извонредност во нашиот награден ресторан, каде традиционалните македонски вкусови се среќаваат со современата кујна.', sr: 'Doživite kulinarsku izvrsnost u našem nagrađivanom restoranu, gde se tradicionalni makedonski ukusi susreću sa savremenom kuhinjom.', tr: 'Geleneksel Makedon lezzetlerinin çağdaş mutfakla buluştuğu ödüllü restoranımızda mutfak mükemmelliğini yaşayın.', sq: 'Përjetoni përsosmërinë kulinare në restorantin tonë të vlerësuar, ku shijet tradicionale maqedonase takohen me kuzhinën bashkëkohore.' }));
const body = computed(() => ml({ en: 'Our talented chefs craft each dish with passion, using locally sourced ingredients and time-honored recipes passed down through generations. Whether you\'re enjoying a leisurely breakfast, a business lunch, or an intimate dinner, our restaurant offers an unforgettable dining experience.', mk: 'Нашите талентирани готвачи со страст го подготвуваат секое јадење, користејќи локално набавени состојки и рецепти пренесувани низ генерации. Без разлика дали уживате во опуштен појадок, деловен ручек или интимна вечера, нашиот ресторан нуди незаборавно кулинарско искуство.', sr: 'Naši talentovani kuvari sa strašću pripremaju svako jelo, koristeći lokalno nabavljene sastojke i recepte koji se prenose kroz generacije. Bilo da uživate u opuštenom doručku, poslovnom ručku ili intimnoj večeri, naš restoran nudi nezaboravno kulinarsko iskustvo.', tr: 'Yetenekli şeflerimiz, yerel olarak temin edilen malzemeler ve nesillerden nesillere aktarılan tarifler kullanarak her yemeği tutkuyla hazırlar. İster keyifli bir kahvaltının, ister iş yemeğinin, isterse samimi bir akşam yemeğinin tadını çıkarın, restoranımız unutulmaz bir yemek deneyimi sunar.', sq: 'Kuzhinierët tanë të talentuar përgatisin çdo pjatë me pasion, duke përdorur përbërës vendas dhe receta të trashëguara nga breza në breza. Qoftë duke shijuar një mëngjes të qetë, një drekë pune apo një darkë intime, restoranti ynë ofron një përvojë kulinare të paharrueshme.' }));
const signature = computed(() => ml({ en: 'Enjoy...the Chef', mk: 'Уживајте...со Шефот', sr: 'Uživajte...sa Šefom', tr: 'Afiyet olsun...Şef ile', sq: 'Shijoni...me Shefin' }));

const W = computed(() => ({
    breakfast: ml({ en: 'Breakfast', mk: 'Појадок', sr: 'Doručak', tr: 'Kahvaltı', sq: 'Mëngjesi' }),
    lunch: ml({ en: 'Lunch', mk: 'Ручек', sr: 'Ručak', tr: 'Öğle yemeği', sq: 'Dreka' }),
    dinner: ml({ en: 'Dinner', mk: 'Вечера', sr: 'Večera', tr: 'Akşam yemeği', sq: 'Darka' }),
    restaurant: ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restorant' }),
    kitchen: ml({ en: 'Kitchen', mk: 'Кујна', sr: 'Kuhinja', tr: 'Mutfak', sq: 'Kuzhina' }),
    reservations: ml({ en: 'Reservations', mk: 'Резервации', sr: 'Rezervacije', tr: 'Rezervasyonlar', sq: 'Rezervime' }),
    reserve: ml({ en: 'Reserve a Table', mk: 'Резервирајте Маса', sr: 'Rezervišite Sto', tr: 'Masa Rezervasyonu', sq: 'Rezervoni një Tavolinë' }),
    hours: ml({ en: 'Hours & reservations', mk: 'Работно време и резервации', sr: 'Radno vreme i rezervacije', tr: 'Saatler ve rezervasyon', sq: 'Orari dhe rezervimet' }),
    now: ml({ en: 'Now', mk: 'Сега', sr: 'Sada', tr: 'Şimdi', sq: 'Tani' }),
    more: ml({ en: 'More to discover', mk: 'Откријте повеќе', sr: 'Otkrijte više', tr: 'Daha fazlasını keşfedin', sq: 'Zbuloni më shumë' }),
}));

// Hours from Admin → Settings (classic fallbacks)
const breakfastHours = computed(() => site.value.hours?.breakfast || '06:30 – 10:00');
const kitchenCloses = computed(() => site.value.hours?.kitchen_closes || '23:00');
const restaurantHours = computed(() => site.value.hours?.restaurant || '');
const kitchenText = computed(() => {
    const k = kitchenCloses.value;
    return ml({ en: `The kitchen is open until ${k}.`, mk: `Кујната работи до ${k}ч.`, sr: `Kuhinja radi do ${k}č.`, tr: `Mutfak ${k}'a kadar açıktır.`, sq: `Kuzhina punon deri në orën ${k}.` });
});
const phones = computed(() => {
    const list = site.value.contact?.restaurant_phones || [];
    if (list.length) return list;
    return site.value.contact?.phone ? [{ number: site.value.contact.phone, href: site.value.contact.phone_href }] : [];
});

// Day timeline (06:00 → 24:00 unless the hours reach further)
const now = useSkopjeClock();
const timeline = computed(() => {
    const tracks = [];
    const b = parseRange(breakfastHours.value);
    const r = parseRange(restaurantHours.value);
    const k = parseTime(kitchenCloses.value);
    if (r) tracks.push({ key: 'r', label: W.value.restaurant, range: r, text: restaurantHours.value });
    if (b) tracks.push({ key: 'b', label: W.value.breakfast, range: b, text: breakfastHours.value, sun: true });
    if (!tracks.length) return null;
    const ends = tracks.map((tr) => (tr.range.to < tr.range.from ? 1440 : tr.range.to));
    const start = Math.min(360, ...tracks.map((tr) => Math.floor(tr.range.from / 180) * 180));
    const end = Math.max(1440, ...ends);
    const span = end - start;
    const pct = (m) => `${(((m - start) / span) * 100).toFixed(3)}%`;
    const ticks = [];
    for (let m = start; m <= end; m += 180) ticks.push({ m, left: pct(m), label: m === 1440 ? '24:00' : fmtMinutes(m), edge: m === start ? 'first' : m + 180 > end ? 'last' : '' });
    return {
        ticks,
        tracks: tracks.map((tr, i) => ({ ...tr, left: pct(tr.range.from), width: `${(((Math.min(tr.range.to < tr.range.from ? 1440 : tr.range.to, end) - tr.range.from) / span) * 100).toFixed(3)}%`, i })),
        kitchen: k !== null && k > start && k <= end ? { left: pct(k), text: fmtMinutes(k) } : null,
        now: now.value !== null && now.value >= start && now.value <= end ? { left: pct(now.value), text: fmtMinutes(now.value) } : null,
    };
});

const marquee = computed(() => [W.value.breakfast, W.value.lunch, W.value.dinner, 'À la carte']);
</script>

<template>
    <Layout
        :title="seo?.title || title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
    >
        <PageHero
            image="img/restaurant/restaurant_hero.webp"
            :alt="title"
            pos="50% 50%"
            pos-mobile="74% 50%"
            :title="heroTitle"
            eyebrow="Alexandar Palace Hotel"
            size="tall"
            max="12rem"
            :min-chars="10"
            :min-chars-wide="10"
        >
            <template #top>(04) &nbsp;À la carte</template>
            <template #meta><OpenNow :hours="restaurantHours" glass /></template>
            <div class="b-feature__actions b-rx-hero-actions">
                <Btn v-if="phones[0]" :href="phones[0].href" icon="phone" :label="W.reserve" :aria-label="`${W.reserve}: ${phones[0].number}`" />
                <Btn href="#b-rx-hours" variant="ghost" icon="clock" :label="W.hours" />
            </div>
        </PageHero>

        <!-- ============ 01 · INTRO ============ -->
        <section class="b-section b-section--after-hero b-tone-night b-rx-intro">
            <div class="b-wrap b-grid">
                <p class="b-label b-rx-intro__label"><span class="b-index">(01)</span>&nbsp; À la carte</p>
                <div class="b-rx-intro__statement">
                    <RevealText tag="h2" class="b-rx-statement" :text="lead" />
                </div>
                <div class="b-rx-intro__body">
                    <p v-reveal class="b-soft b-rx-intro__text">{{ body }}</p>
                    <p v-reveal class="b-rx-sign" style="--d: 1"><span class="b-rx-sign__line" aria-hidden="true"></span>{{ signature }}</p>
                </div>
                <div class="b-rx-intro__badge">
                    <RingBadge :text="`À la carte ✺ ${signature}`" :repeat="1" />
                </div>
            </div>
        </section>

        <div class="b-rx-band">
            <Marquee :items="marquee" tone="sun" tilt="r" reverse />
        </div>

        <!-- ============ 02 · HOURS + RESERVATIONS ============ -->
        <section id="b-rx-hours" class="b-section b-tone-bone b-rx-hours">
            <div class="b-wrap">
                <SectionHead index="02" :eyebrow="`${W.breakfast} · ${W.lunch} · ${W.dinner}`" :title="W.hours" />

                <figure v-if="timeline" v-reveal="'fade'" class="b-rx-tl" :aria-label="`${W.restaurant}: ${restaurantHours} · ${W.breakfast}: ${breakfastHours} · ${kitchenText}`">
                    <div class="b-rx-tl__plot" aria-hidden="true">
                        <span v-for="(tick, i) in timeline.ticks" :key="tick.m" class="b-rx-tl__tick" :class="[tick.edge && `is-${tick.edge}`, i % 2 && 'is-odd']" :style="{ left: tick.left }"><span class="b-num">{{ tick.label }}</span></span>
                        <div v-for="track in timeline.tracks" :key="track.key" class="b-rx-tl__track">
                            <span class="b-rx-tl__bar" :class="{ 'is-sun': track.sun }" :style="{ left: track.left, width: track.width, '--d': track.i + 1 }">
                                <span class="b-rx-tl__name">{{ track.label }}</span>
                                <span class="b-rx-tl__time b-num">{{ track.text }}</span>
                            </span>
                        </div>
                        <span v-if="timeline.kitchen" class="b-rx-tl__mark" :style="{ left: timeline.kitchen.left }"><span class="b-label">{{ W.kitchen }} · {{ timeline.kitchen.text }}</span></span>
                        <span v-if="timeline.now" class="b-rx-tl__now" :style="{ left: timeline.now.left }"><span class="b-label">{{ W.now }} {{ timeline.now.text }}</span></span>
                    </div>
                    <figcaption class="b-rx-tl__cap b-label"><SunMark class="b-rx-tl__sun" />{{ L.city }} · {{ L.localTime }}</figcaption>
                </figure>

                <div class="b-grid b-rx-res">
                    <dl class="b-specs b-rx-res__specs">
                        <div><dt class="b-label">{{ W.breakfast }}</dt><dd class="b-num">{{ breakfastHours }}</dd></div>
                        <div v-if="restaurantHours"><dt class="b-label">{{ W.restaurant }}</dt><dd class="b-num">{{ restaurantHours }}</dd></div>
                        <div><dt class="b-label">{{ W.kitchen }}</dt><dd>{{ kitchenText }}</dd></div>
                    </dl>
                    <div v-if="phones.length" class="b-rx-res__phones b-tone-night">
                        <p class="b-label b-muted"><span class="b-dot b-dot--pulse"></span>&nbsp; {{ W.reservations }}</p>
                        <a v-for="p in phones" :key="p.href" :href="p.href" class="b-rx-phone">
                            <span class="b-rx-phone__num">{{ p.number }}</span>
                            <span class="b-rx-phone__go"><Icon name="phone" /></span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ 03 · MORE ============ -->
        <section class="b-section b-tone-night">
            <div class="b-wrap">
                <SectionHead index="03" :eyebrow="L.explore" :title="W.more" />
                <div class="b-bento b-rx-bento">
                    <BentoTile size="tall" index="05" :title="t('nav.tennis_restaurant')" href="/tennis-restaurant" image="img/tennis-restaurant/tennis-court-banner.webp" pos="50% 50%" :meta="site.hours?.tennis_restaurant || ''" :text="t('tennisRestaurant.intro_text')" />
                    <BentoTile size="wide" index="07" :title="t('nav.celebrations')" href="/celebrations" image="img/celebrations/celebrations-banner.webp" pos="50% 60%" :text="`750 ${t('celebrations.guests')}`" :delay="1" />
                    <BentoTile size="wide" index="06" :title="t('nav.congress')" href="/congress-center" image="img/congress/kongres-sala-banner.webp" :text="`1500 ${t('congress.persons_conferences')}`" :delay="2" />
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Restaurant — page layout */
.b-rx-intro .b-grid { row-gap: clamp(28px, 4vw, 56px); }
.b-rx-intro__label { color: var(--b-fg-muted); }
.b-rx-statement {
    max-width: 22ch;
    font-size: clamp(1.7rem, 4.1vw, 4.3rem);
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.04em;
}
.b-rx-intro__body { display: grid; gap: clamp(22px, 3vw, 36px); align-content: start; }
.b-rx-intro__text { max-width: 54ch; font-size: var(--b-fs-lead); line-height: 1.55; }
.b-rx-sign { display: flex; align-items: center; gap: 16px; font-family: var(--b-font-mono); font-size: 0.875rem; letter-spacing: 0.08em; text-transform: uppercase; color: var(--b-sun); }
.b-rx-sign__line { width: clamp(40px, 6vw, 96px); height: 1px; background: currentColor; }
.b-rx-intro__badge { display: flex; justify-content: flex-end; }
@media (min-width: 1024px) {
    .b-rx-intro__label { grid-column: 1 / span 3; padding-top: 1.2rem; }
    .b-rx-intro__statement { grid-column: 4 / -1; }
    .b-rx-intro__body { grid-column: 4 / span 6; margin-top: clamp(16px, 3vw, 48px); }
    .b-rx-intro__badge { grid-column: 10 / -1; align-items: flex-end; }
}

.b-rx-band { position: relative; background: linear-gradient(var(--b-night) 50%, var(--b-bone) 50%); overflow-x: clip; }

/* Day timeline */
.b-rx-tl { margin: 0 0 clamp(48px, 6vw, 96px); }
.b-rx-tl__plot {
    position: relative;
    display: grid;
    gap: clamp(10px, 1.2vw, 16px);
    padding: 40px 0 46px;
    border-block: 1px solid var(--b-line-strong);
}
.b-rx-tl__tick { position: absolute; top: 0; bottom: 0; width: 1px; background: var(--b-line); }
.b-rx-tl__tick .b-num { position: absolute; top: 10px; left: 0; translate: -50% 0; font-size: 0.6875rem; letter-spacing: 0.06em; color: var(--b-fg-muted); }
.b-rx-tl__tick.is-first .b-num { translate: 0 0; }
.b-rx-tl__tick.is-last .b-num { translate: -100% 0; }
.b-rx-tl__track { position: relative; height: clamp(54px, 6vw, 84px); }
.b-rx-tl__bar {
    position: absolute;
    top: 0;
    bottom: 0;
    z-index: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-width: 0;
    padding: 10px clamp(10px, 1.2vw, 16px);
    color: var(--b-bone);
}
.b-rx-tl__bar::before {
    content: '';
    position: absolute;
    inset: 0;
    z-index: -1;
    border-radius: var(--b-r-sm);
    background: var(--b-night);
    transform-origin: 0 50%;
    transition: transform 1.1s var(--b-ease);
    transition-delay: calc(var(--d, 0) * 140ms);
}
.b-rx-tl__bar > span { transition: opacity 600ms var(--b-ease-out); transition-delay: calc(500ms + var(--d, 0) * 140ms); }
.b-rx-tl__bar.is-sun { color: var(--b-night); }
.b-rx-tl__bar.is-sun::before { background: var(--b-sun); }
.b-rx-tl__name { font-family: var(--b-font-display); font-size: clamp(0.85rem, 1.3vw, 1.2rem); font-weight: 600; letter-spacing: -0.02em; line-height: 1.05; white-space: nowrap; }
.b-rx-tl__time { font-size: 0.6875rem; letter-spacing: 0.04em; white-space: nowrap; opacity: 0.8; }
.b-rx-tl.b-rv:not(.is-in) .b-rx-tl__bar::before { transform: scaleX(0); }
.b-rx-tl.b-rv:not(.is-in) .b-rx-tl__bar > span { opacity: 0; }
.b-rx-tl__mark,
.b-rx-tl__now { position: absolute; top: 34px; bottom: 0; width: 0; border-left: 1px dashed var(--b-night); }
.b-rx-tl__mark .b-label,
.b-rx-tl__now .b-label { position: absolute; bottom: 12px; right: 8px; white-space: nowrap; font-size: 0.6875rem; }
.b-rx-tl__mark { bottom: -30px; }
.b-rx-tl__mark .b-label { bottom: 0; }
.b-rx-tl__now { z-index: 2; top: 30px; width: 4px; margin-left: -2px; border: 0; border-inline: 1px solid var(--b-night); background: var(--b-sun); }
.b-rx-tl__now::before { content: ''; position: absolute; top: -6px; left: -5px; width: 12px; height: 12px; border-radius: 50%; background: var(--b-sun); outline: 2px solid var(--b-night); }
.b-rx-tl__now .b-label { left: 8px; right: auto; padding: 3px 7px; border-radius: var(--b-r-xs); background: var(--b-night); color: var(--b-sun); }
.b-rx-tl__cap { display: flex; align-items: center; gap: 10px; margin-top: 44px; color: var(--b-fg-muted); }
.b-rx-tl__sun { width: 16px; height: 16px; color: var(--b-night); }
@media (max-width: 639px) {
    .b-rx-hero-actions .b-btn--ghost { display: none; }
    .b-rx-tl__tick.is-odd .b-num { display: none; }
    .b-rx-tl__time { display: none; }
}

/* Reservations */
.b-rx-res { row-gap: clamp(32px, 4vw, 48px); align-items: start; }
.b-rx-res__specs { --cols: 1; grid-template-columns: 1fr; }
.b-rx-res__specs dd { font-size: clamp(1.1rem, 1.7vw, 1.55rem); }
.b-rx-res__phones { display: grid; gap: 6px; padding: clamp(20px, 3vw, 40px); border-radius: var(--b-r-lg); }
.b-rx-res__phones > .b-label { margin-bottom: 10px; }
.b-rx-phone {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: clamp(14px, 1.6vw, 22px) 0;
    border-top: 1px solid var(--b-line);
}
.b-rx-phone__num { font-family: var(--b-font-display); font-size: clamp(1.35rem, 3.4vw, 3.2rem); font-weight: 500; letter-spacing: -0.045em; line-height: 1; white-space: nowrap; }
.b-rx-phone__go {
    display: grid;
    place-items: center;
    flex: none;
    width: clamp(44px, 4.4vw, 60px);
    aspect-ratio: 1;
    border-radius: 50%;
    background: var(--b-sun);
    color: var(--b-night);
    transition: transform var(--b-dur) var(--b-ease), background-color var(--b-dur) var(--b-ease);
}
.b-rx-phone__go svg { width: 42%; height: 42%; }
@media (hover: hover) {
    .b-rx-phone:hover .b-rx-phone__go { background: var(--b-bone); transform: rotate(-12deg) scale(1.06); }
    .b-rx-phone:hover .b-rx-phone__num { color: var(--b-sun); }
}
@media (min-width: 1024px) {
    .b-rx-res__specs { grid-column: 1 / span 5; }
    .b-rx-res__phones { grid-column: 7 / -1; }
}
</style>
