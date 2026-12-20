<script setup>
// Tennis court restaurant · full-screen hero (the courts and the mountains), a short statement with
// the opening hours, coffee (full-bleed chapter), the desserts (400px originals in a wall, never
// enlarged), the pavilion in a cinematic letterbox band, birthdays and events, and a closing call
// over the terrace. Same props as classic (galleryImages, dishes).
import { computed } from 'vue';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import Chapter from '../Components/Chapter.vue';
import PhotoStrip from '../Components/PhotoStrip.vue';
import ClosingCall from '../Components/ClosingCall.vue';
import Button from '../Components/Button.vue';
import { useHero, responsiveImage } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';

const props = defineProps({
    galleryImages: { type: Array, default: () => [] },
    dishes: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const heroImg = useHero();
const { t, ml, s, site, siteName } = useB();

const openHours = computed(() => site.value.hours?.tennis_restaurant || '');

const copy = computed(() => ({
    heroText: ml({
        en: 'Coffee, drinks and food on a terrace beside the tennis courts.',
        mk: 'Кафе, пијалаци и храна на тераса покрај тениските терени.',
        sr: 'Kafa, pića i hrana na terasi pored teniskih terena.',
        tr: 'Tenis kortlarının yanındaki terasta kahve, içecekler ve yemek.',
        sq: 'Kafe, pije dhe ushqim në një tarracë pranë fushave të tenisit.',
    }),
    heroAlt: ml({ en: 'Tennis court with the mountains behind', mk: 'Тениски терен со планините во позадина', sr: 'Teniski teren sa planinama u pozadini', tr: 'Arkasında dağlar olan tenis kortu', sq: 'Fushë tenisi me malet në sfond' }),
    introLabel: ml({ en: 'By the courts', mk: 'Покрај теренот', sr: 'Pored terena', tr: 'Kortların yanında', sq: 'Pranë fushave' }),
    statement: [
        ml({ en: 'Good coffee, fresh drinks', mk: 'Добро кафе, свежи пијалаци', sr: 'Dobra kafa, sveža pića', tr: 'İyi kahve, taze içecekler', sq: 'Kafe e mirë, pije të freskëta' }),
        ml({ en: 'and the courts in view', mk: 'и поглед кон теренот', sr: 'i pogled na terene', tr: 've kortlara bakan bir teras', sq: 'dhe pamje nga fushat' }),
    ],
    intro: ml({
        en: 'Meet friends or colleagues through the day for coffee, cakes and light meals, or stay into the evening on the terrace.',
        mk: 'Сретнете се со пријатели или колеги во текот на денот на кафе, колач или лесен оброк, или останете до вечерта на терасата.',
        sr: 'Nađite se sa prijateljima ili kolegama tokom dana uz kafu, kolače i lake obroke, ili ostanite do večeri na terasi.',
        tr: 'Gün boyunca arkadaşlarınız veya iş arkadaşlarınızla kahve, pasta ve hafif yemekler için buluşun ya da akşama kadar terasta kalın.',
        sq: 'Takohuni me miqtë ose kolegët gjatë ditës për kafe, ëmbëlsira dhe vakte të lehta, ose qëndroni deri në mbrëmje në tarracë.',
    }),
    open: ml({ en: 'Open', mk: 'Работно време', sr: 'Radno vreme', tr: 'Açık', sq: 'Hapur' }),
    coffeeLabel: t('tennisRestaurant.great_coffee'),
    coffeeTitle: ml({ en: 'Coffee & cakes', mk: 'Кафе и колачи', sr: 'Kafa i kolači', tr: 'Kahve ve pastalar', sq: 'Kafe dhe ëmbëlsira' }),
    coffeeText: ml({
        en: 'Specialty coffee, cakes, snacks and pastries, served through the day.',
        mk: 'Специјалитети од кафе, колачи, грицки и печива, во текот на целиот ден.',
        sr: 'Specijaliteti od kafe, kolači, grickalice i peciva, tokom celog dana.',
        tr: 'Gün boyunca özel kahveler, pastalar, atıştırmalıklar ve hamur işleri.',
        sq: 'Kafe speciale, ëmbëlsira, meze dhe pasta, gjatë gjithë ditës.',
    }),
    coffeeAlt: ml({ en: 'An iced coffee on the terrace, with the garden behind', mk: 'Ладно кафе на терасата, со градината во позадина', sr: 'Ledena kafa na terasi, sa baštom u pozadini', tr: 'Terasta buzlu kahve, arkada bahçe', sq: 'Kafe e ftohtë në tarracë, me kopshtin në sfond' }),
    sweetsLabel: t('tennisRestaurant.our_gallery'),
    sweetsTitle: ml({ en: 'Desserts of the house', mk: 'Десерти на куќата', sr: 'Deserti kuće', tr: 'Evin tatlıları', sq: 'Ëmbëlsirat e shtëpisë' }),
    sweetAlt: ml({ en: 'Dessert at the tennis court restaurant', mk: 'Десерт во ресторанот на тениско', sr: 'Desert u restoranu na tenisu', tr: 'Tenis kortu restoranında tatlı', sq: 'Ëmbëlsirë në restorantin e tenisit' }),
    pavilionLabel: ml({ en: 'The terrace', mk: 'Терасата', sr: 'Terasa', tr: 'Teras', sq: 'Tarraca' }),
    pavilionTitle: ml({ en: 'In the garden, among the flowers', mk: 'Во градината, меѓу цвеќињата', sr: 'U bašti, među cvećem', tr: 'Bahçede, çiçeklerin arasında', sq: 'Në kopsht, mes luleve' }),
    pavilionAlt: ml({ en: 'The tennis court restaurant pavilion and its garden terrace with flowers', mk: 'Павилјонот на ресторанот на тениско и градината со цвеќиња', sr: 'Paviljon restorana na tenisu i bašta sa cvećem', tr: 'Tenis kortu restoranının pavyonu ve çiçekli bahçe terası', sq: 'Pavijoni i restorantit të tenisit dhe tarraca e kopshtit me lule' }),
    eventsTitle: ml({ en: 'Celebrate with us', mk: 'Прославете со нас', sr: 'Proslavite sa nama', tr: 'Bizimle kutlayın', sq: 'Festoni me ne' }),
    eventsText: ml({
        en: 'Birthdays, family gatherings, private parties and company events: tell us your date and we will plan it with you.',
        mk: 'Родендени, семејни собири, приватни забави и корпоративни настани: кажете ни го датумот и заедно ќе го испланираме.',
        sr: 'Rođendani, porodična okupljanja, privatne zabave i korporativni događaji: recite nam datum i zajedno ćemo ga isplanirati.',
        tr: 'Doğum günleri, aile buluşmaları, özel partiler ve şirket etkinlikleri: tarihinizi söyleyin, birlikte planlayalım.',
        sq: 'Ditëlindje, takime familjare, festa private dhe evente të kompanive: na tregoni datën dhe do ta planifikojmë së bashku.',
    }),
    eventsAlt: ml({ en: 'Chairs set on the lawn for a celebration', mk: 'Столици поставени на тревата за прослава', sr: 'Stolice postavljene na travnjaku za proslavu', tr: 'Bir kutlama için çimenlere dizilmiş sandalyeler', sq: 'Karrige të vendosura në lëndinë për një festim' }),
    closingLabel: ml({ en: 'Visit us', mk: 'Посетете нè', sr: 'Posetite nas', tr: 'Bizi ziyaret edin', sq: 'Na vizitoni' }),
    closingTitle: ml({ en: 'Cocktails & fresh juices', mk: 'Коктели и свежи сокови', sr: 'Kokteli i sveži sokovi', tr: 'Kokteyller ve taze meyve suları', sq: 'Kokteje dhe lëngje të freskëta' }),
    closingText: ml({
        en: 'Cocktails, fruit juices, wine and more, at the table or on the terrace.',
        mk: 'Коктели, овошни сокови, вино и уште многу, на маса или на терасата.',
        sr: 'Kokteli, voćni sokovi, vino i još mnogo toga, za stolom ili na terasi.',
        tr: 'Kokteyller, meyve suları, şarap ve daha fazlası; masada ya da terasta.',
        sq: 'Kokteje, lëngje frutash, verë dhe më shumë, në tryezë ose në tarracë.',
    }),
    closingAlt: ml({ en: 'A cocktail on a marble table in the tennis court restaurant', mk: 'Коктел на мермерна маса во ресторанот на тениско', sr: 'Koktel na mermernom stolu u restoranu na tenisu', tr: 'Tenis kortu restoranında mermer masada bir kokteyl', sq: 'Një koktej mbi tryezë mermeri në restorantin e tenisit' }),
}));

const sweets = computed(() => props.galleryImages.map((file, i) => ({ src: `img/tennis-restaurant/${file}`, alt: `${copy.value.sweetAlt} ${i + 1}` })));
const events = computed(() => [
    t('tennisRestaurant.birthday_parties'),
    t('tennisRestaurant.family_gatherings'),
    t('tennisRestaurant.private_events'),
    t('tennisRestaurant.corporate_celebrations'),
]);
const pavilion = computed(() => responsiveImage('img/tennis-restaurant/tennis-court-banner.webp', '100vw'));
</script>

<template>
    <Layout
        :title="seo?.title || t('tennisRestaurant.page_title')" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
    >
        <PageHero :image="heroImg(asset('img/activities/teniszaweb.webp'))" :alt="copy.heroAlt"
                  :label="siteName" :title="t('tennisRestaurant.hero_title')" :text="copy.heroText"
                  position="50% 62%" mobile-position="50% 60%" />

        <!-- Statement + hours -->
        <section class="b-intro" aria-labelledby="b-tennis-intro">
            <div v-reveal class="b-container b-container--narrow b-stagger">
                <p class="b-label">{{ copy.introLabel }}</p>
                <h2 id="b-tennis-intro" class="b-intro__statement" style="margin-top: 26px">
                    <span v-for="line in copy.statement" :key="line">{{ line }}</span>
                </h2>
                <span class="b-rule b-rule--center" aria-hidden="true" style="margin-block: 40px"></span>
                <p class="b-lead">{{ copy.intro }}</p>
                <p v-if="openHours" class="b-tennis-hours"><span class="b-label">{{ copy.open }}</span><span>{{ openHours }}</span></p>
            </div>
        </section>

        <Chapter image="img/tennis-restaurant/5C8B3760-FC2B-4EAD-B731-9663CD55A9D9-2048x2048.webp" :alt="copy.coffeeAlt"
                 :label="copy.coffeeLabel" :title="copy.coffeeTitle" :text="copy.coffeeText" align="left"
                 position="50% 88%" mobile-position="74% 50%" />

        <!-- Desserts -->
        <section v-if="sweets.length" class="b-section b-section--coal" aria-labelledby="b-tennis-sweets">
            <div class="b-container" style="margin-bottom: clamp(36px, 4.4vw, 64px)">
                <SectionTitle id="b-tennis-sweets" :label="copy.sweetsLabel" :title="copy.sweetsTitle" :rule="false" />
            </div>
            <PhotoStrip :label="copy.sweetsTitle" :images="sweets" :width="400" :height="340" layout="wall" :columns="5" />
        </section>

        <!-- The pavilion: a cinematic letterbox band (the photo is a 1920×500 panorama) -->
        <section v-reveal class="b-tennis-band b-clip" :aria-label="copy.pavilionTitle">
            <img v-defer v-bind="pavilion" :alt="copy.pavilionAlt" width="1920" height="500" loading="lazy" decoding="async">
            <div class="b-tennis-band__caption">
                <p class="b-label">{{ copy.pavilionLabel }}</p>
                <p class="b-tennis-band__title">{{ copy.pavilionTitle }}</p>
            </div>
        </section>

        <!-- Birthdays & events -->
        <section class="b-section" aria-labelledby="b-tennis-events">
            <div class="b-container b-tennis-events">
                <figure v-reveal class="b-frame b-clip b-tennis-events__photo">
                    <img v-defer :src="asset('img/tennis-restaurant/IMG_8753-prp6uzwtgs0wq8y7xcdjftwjbwyvk1dwtmjwmw6bns.webp')" :alt="copy.eventsAlt" width="500" height="500" loading="lazy" decoding="async">
                </figure>
                <div>
                    <SectionTitle id="b-tennis-events" :label="t('tennisRestaurant.birthdays_events')" :title="copy.eventsTitle" :text="copy.eventsText" />
                    <ul v-reveal class="b-tennis-list b-stagger">
                        <li v-for="item in events" :key="item">{{ item }}</li>
                    </ul>
                    <div class="b-actions" style="margin-top: 36px">
                        <Button href="/contacts">{{ t('tennisRestaurant.plan_event') }}</Button>
                    </div>
                </div>
            </div>
        </section>

        <ClosingCall image="img/library/terrace-cocktail.webp" :alt="copy.closingAlt" :label="copy.closingLabel" :title="copy.closingTitle"
                     :text="copy.closingText" :contacts="false" position="50% 60%">
            <p v-if="openHours" class="b-closing__facts" style="margin-top: 0">{{ copy.open }}  ·  {{ openHours }}</p>
            <div class="b-actions b-actions--center" style="margin-top: 32px">
                <Button href="/contacts" variant="sand">{{ t('tennisRestaurant.get_in_touch') }}</Button>
                <Button href="/restaurant" variant="link">{{ ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restoranti' }) }}</Button>
            </div>
        </ClosingCall>
    </Layout>
</template>

<style>
/* Tennis court restaurant (page-specific) */
.b-site .b-tennis-hours {
    display: inline-flex;
    align-items: baseline;
    gap: 18px;
    margin-top: 36px;
    font-size: 17px;
    letter-spacing: 0.08em;
}
.b-site .b-tennis-hours .b-label {
    display: inline;
}

/* Letterbox band: the 1920×500 panorama at its own proportions (taller crop on phones) */
.b-site .b-tennis-band {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    aspect-ratio: 16 / 10;
    max-height: 500px;
    width: 100%;
    background: var(--b-coal);
}
.b-site .b-tennis-band img {
    position: absolute;
    inset: 0;
    z-index: -2;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: 42% 50%;
}
.b-site .b-tennis-band::before {
    content: '';
    position: absolute;
    inset: 0;
    z-index: -1;
    background: linear-gradient(0deg, rgba(12, 11, 10, 0.78) 0%, rgba(12, 11, 10, 0) 55%), linear-gradient(180deg, rgba(12, 11, 10, 0.4) 0%, rgba(12, 11, 10, 0) 30%);
}
.b-site .b-tennis-band__caption {
    position: absolute;
    left: var(--b-gutter);
    right: var(--b-gutter);
    bottom: clamp(24px, 3.4vw, 48px);
}
.b-site .b-tennis-band__caption .b-label {
    margin-bottom: 10px;
}
.b-site .b-tennis-band__title {
    font-size: clamp(18px, 2vw, 28px);
    font-weight: 300;
    line-height: 1.3;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}
@media (min-width: 768px) {
    .b-site .b-tennis-band {
        aspect-ratio: 1920 / 500;
        max-height: none;
    }
}

/* Birthdays & events: the 500px photo at (at most) its own size beside the text */
.b-site .b-tennis-events {
    display: grid;
    gap: 48px;
}
.b-site .b-tennis-events__photo {
    width: 100%;
    max-width: 500px;
    aspect-ratio: 1;
}
@media (min-width: 1024px) {
    .b-site .b-tennis-events {
        grid-template-columns: minmax(0, 500px) minmax(0, 1fr);
        gap: clamp(64px, 8vw, 140px);
        align-items: center;
    }
}
.b-site .b-tennis-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0 24px;
    margin-top: 36px;
    border-top: 1px solid var(--b-line);
}
.b-site .b-tennis-list li {
    display: flex;
    align-items: baseline;
    gap: 14px;
    padding: 16px 0;
    border-bottom: 1px solid var(--b-line);
    font-size: 15.5px;
    line-height: 1.45;
}
.b-site .b-tennis-list li::before {
    content: '';
    flex: none;
    width: 12px;
    height: 1px;
    background: var(--b-sand);
    transform: translateY(-5px);
}
</style>
