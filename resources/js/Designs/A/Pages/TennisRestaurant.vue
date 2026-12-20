<script setup>
// Design A · Tennis Court Restaurant. Same props as classic TennisRestaurant
// (TennisRestaurantController@index: galleryImages = the 400×340 dessert photos, dishes unused
// like classic). Classic's invented stats and testimonial are left out.
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import KeyFacts from '@/Designs/A/Components/KeyFacts.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import IconFeature from '@/Designs/A/Components/IconFeature.vue';
import ParallaxBanner from '@/Designs/A/Components/ParallaxBanner.vue';
import VenueGallery from '@/Designs/A/Components/VenueGallery.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { usePhotos, PHOTOS } from '@/Designs/A/lib/photos';
import { img } from '@/Designs/A/lib/media';
import { useCopy } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    galleryImages: { type: Array, default: () => [] },
    dishes: Array,
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();
const photo = usePhotos();
const copy = useCopy();

// config/designs.php → heroes.a.TennisRestaurant
const HERO = PHOTOS.tennisCourts.path;
const FRAPPE = 'img/tennis-restaurant/5C8B3760-FC2B-4EAD-B731-9663CD55A9D9-2048x2048.webp';
const EVENT = 'img/tennis-restaurant/IMG_8753-prp6uzwtgs0wq8y7xcdjftwjbwyvk1dwtmjwmw6bns.webp'; // 500×500
const hours = computed(() => site.value.hours?.tennis_restaurant || '10:00 – 22:00');

const title = computed(() => ml({ en: 'Tennis Court Restaurant', mk: 'Ресторан на Тениско', sr: 'Restoran kod teniskih terena', tr: 'Tenis Kortu Restoranı', sq: 'Restoranti te fushat e tenisit' }));

const facts = computed(() => [
    { icon: 'clock', label: ml({ en: 'Opening hours', mk: 'Работно време', sr: 'Radno vreme', tr: 'Çalışma saatleri', sq: 'Orari' }), value: hours.value },
    { icon: 'dining', label: ml({ en: 'Coffee', mk: 'Кафе', sr: 'Kafa', tr: 'Kahve', sq: 'Kafe' }), value: ml({ en: 'Cakes & pastries', mk: 'Колачи и печива', sr: 'Kolači i peciva', tr: 'Pasta ve börek', sq: 'Ëmbëlsira dhe pasta' }) },
    { icon: 'cocktail', label: ml({ en: 'Drinks', mk: 'Пијалаци', sr: 'Pića', tr: 'İçecekler', sq: 'Pije' }), value: ml({ en: 'Cocktails & wine', mk: 'Коктели и вино', sr: 'Kokteli i vino', tr: 'Kokteyl ve şarap', sq: 'Kokteje dhe verë' }) },
    { icon: 'rings', label: ml({ en: 'Events', mk: 'Настани', sr: 'Događaji', tr: 'Etkinlikler', sq: 'Evente' }), value: ml({ en: 'Birthdays', mk: 'Родендени', sr: 'Rođendani', tr: 'Doğum günleri', sq: 'Ditëlindje' }) },
]);

const features = computed(() => [
    {
        icon: 'cup',
        title: ml({ en: 'Coffee & cakes', mk: 'Кафе и колачи', sr: 'Kafa i kolači', tr: 'Kahve ve pasta', sq: 'Kafe dhe ëmbëlsira' }),
        text: ml({ en: 'Meet friends or colleagues during the day over coffee, cakes, snacks and pastries.', mk: 'Сретнете се со пријатели или колеги во текот на денот на кафе, колачи, закуски и печива.', sr: 'Nađite se sa prijateljima ili kolegama tokom dana uz kafu, kolače, grickalice i peciva.', tr: 'Gün içinde arkadaşlarınız veya iş arkadaşlarınızla kahve, pasta, atıştırmalık ve hamur işleri eşliğinde buluşun.', sq: 'Takohuni gjatë ditës me miq ose kolegë me kafe, ëmbëlsira, meze dhe pasta.' }),
    },
    {
        icon: 'cocktail',
        title: ml({ en: 'Fresh drinks', mk: 'Освежителни пијалаци', sr: 'Osvežavajuća pića', tr: 'Ferahlatıcı içecekler', sq: 'Pije freskuese' }),
        text: ml({ en: 'Cocktails, fresh fruit juices, wine and more, served on the terrace.', mk: 'Коктели, свежи овошни сокови, вино и уште многу, послужени на терасата.', sr: 'Kokteli, sveži voćni sokovi, vino i još mnogo toga, posluženi na terasi.', tr: 'Kokteyller, taze meyve suları, şarap ve daha fazlası terasta servis edilir.', sq: 'Kokteje, lëngje frutash të freskëta, verë dhe më shumë, të shërbyera në tarracë.' }),
    },
    {
        icon: 'tennis',
        title: ml({ en: 'After the match', mk: 'По натпреварот', sr: 'Posle meča', tr: 'Maçtan sonra', sq: 'Pas ndeshjes' }),
        text: ml({ en: 'The restaurant is part of the hotel’s sport complex, ideal for a break after tennis, basketball or football.', mk: 'Ресторанот е дел од хотелскиот спортски комплекс, идеален за пауза по тенис, кошарка или фудбал.', sr: 'Restoran je deo hotelskog sportskog kompleksa, idealan za predah posle tenisa, košarke ili fudbala.', tr: 'Restoran, otelin spor kompleksinin bir parçasıdır; tenis, basketbol ya da futbol sonrası mola için idealdir.', sq: 'Restoranti është pjesë e kompleksit sportiv të hotelit, ideal për një pushim pas tenisit, basketbollit ose futbollit.' }),
    },
]);

const occasions = computed(() => [
    ml({ en: 'Birthday parties', mk: 'Роденденски забави', sr: 'Rođendanske proslave', tr: 'Doğum günü partileri', sq: 'Festa ditëlindjesh' }),
    ml({ en: 'Family gatherings', mk: 'Семејни собири', sr: 'Porodična okupljanja', tr: 'Aile buluşmaları', sq: 'Takime familjare' }),
    ml({ en: 'Private events', mk: 'Приватни настани', sr: 'Privatni događaji', tr: 'Özel etkinlikler', sq: 'Evente private' }),
    ml({ en: 'Corporate celebrations', mk: 'Корпоративни прослави', sr: 'Korporativne proslave', tr: 'Kurumsal kutlamalar', sq: 'Festime korporative' }),
]);

const desserts = computed(() => (props.galleryImages || []).map((file, i) => ({
    path: `img/tennis-restaurant/${file}`,
    width: 400,
    height: 340,
    alt: ml({ en: `Dessert at the Tennis Court Restaurant · ${i + 1}`, mk: `Десерт во Ресторанот на Тениско · ${i + 1}`, sr: `Desert u restoranu kod teniskih terena · ${i + 1}`, tr: `Tenis Kortu Restoranı’nda tatlı · ${i + 1}`, sq: `Ëmbëlsirë në restorantin te fushat e tenisit · ${i + 1}` }),
})));
</script>

<template>
    <Layout
        :title="seo?.title || title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
    >
        <PageHero
            :image="HERO"
            position="50% 46%"
            :alt="ml(PHOTOS.tennisCourts.alt)"
            :label="ml({ en: 'Terrace & café', mk: 'Тераса и кафе', sr: 'Terasa i kafe', tr: 'Teras ve kafe', sq: 'Tarracë dhe kafe' })"
            :title="title"
            :text="ml({ en: 'Coffee, fresh drinks and relaxed meals on the terrace beside the hotel’s tennis courts.', mk: 'Кафе, освежителни пијалаци и опуштени оброци на терасата покрај хотелските тениски терени.', sr: 'Kafa, osvežavajuća pića i opušteni obroci na terasi pored hotelskih teniskih terena.', tr: 'Otelin tenis kortlarının yanındaki terasta kahve, ferahlatıcı içecekler ve keyifli yemekler.', sq: 'Kafe, pije freskuese dhe vakte të qeta në tarracën pranë fushave të tenisit të hotelit.' })"
            :crumbs="[{ label: title }]"
        />

        <KeyFacts :items="facts" :label="title">
            <Button href="/contacts" variant="gold" size="sm" arrow>{{ copy.contactUs }}</Button>
        </KeyFacts>

        <!-- Welcome -->
        <section class="a-section a-section--after-overlap a-bg-ivory" aria-labelledby="a-tennis-intro-title">
            <div class="a-container">
                <div class="a-split a-tennis-intro">
                    <div v-reveal>
                        <p class="a-label">{{ ml({ en: 'The terrace', mk: 'Терасата', sr: 'Terasa', tr: 'Teras', sq: 'Tarraca' }) }}</p>
                        <h2 id="a-tennis-intro-title" class="a-h2">{{ ml({ en: 'Coffee, drinks and good company by the courts', mk: 'Кафе, пијалаци и добро друштво покрај теренот', sr: 'Kafa, pića i dobro društvo pored terena', tr: 'Kortların yanında kahve, içecek ve keyifli sohbet', sq: 'Kafe, pije dhe shoqëri e mirë pranë fushave' }) }}</h2>
                        <span class="a-rule a-rule--gold" style="margin: 30px 0" aria-hidden="true"></span>
                        <p class="a-lead">{{ ml({ en: 'Tasty food, good coffee and friendly staff, with a view of the courts and the mountains beyond.', mk: 'Вкусна храна, добро кафе и љубезен персонал, со поглед кон теренот и планините зад него.', sr: 'Ukusna hrana, dobra kafa i ljubazno osoblje, uz pogled na terene i planine iza njih.', tr: 'Lezzetli yemekler, iyi kahve ve güler yüzlü ekip; kortlara ve ardındaki dağlara bakan bir manzarayla.', sq: 'Ushqim i shijshëm, kafe e mirë dhe staf i sjellshëm, me pamje nga fushat dhe malet përtej tyre.' }) }}</p>
                        <p class="a-text" style="margin-top: 18px">{{ ml({ en: 'Stop by after a match, meet friends in the afternoon or stay on into the evening.', mk: 'Свратете по натпреварот, сретнете се со пријатели попладне или останете до доцна навечер.', sr: 'Svratite posle meča, nađite se sa prijateljima popodne ili ostanite do kasno uveče.', tr: 'Maçtan sonra uğrayın, öğleden sonra arkadaşlarınızla buluşun ya da akşama kadar kalın.', sq: 'Kaloni pas ndeshjes, takohuni me miq pasdite ose qëndroni deri në mbrëmje.' }) }}</p>
                        <p class="a-tennis-hours"><Icon name="clock" :size="18" :stroke="1.3" />{{ ml({ en: 'Opening hours', mk: 'Работно време', sr: 'Radno vreme', tr: 'Çalışma saatleri', sq: 'Orari' }) }}<strong>{{ hours }}</strong></p>
                    </div>
                    <div class="a-duo" v-reveal="2">
                        <div class="a-duo__large">
                            <img v-defer v-bind="photo('terrace', '(min-width: 1024px) 44vw, 82vw')" loading="lazy" decoding="async" style="object-position: 50% 60%">
                        </div>
                        <div class="a-duo__small">
                            <img v-defer :src="img(FRAPPE).src" :alt="ml({ en: 'An iced coffee on the terrace', mk: 'Ладно кафе на терасата', sr: 'Ledena kafa na terasi', tr: 'Terasta buzlu kahve', sq: 'Kafe e ftohtë në tarracë' })" width="2048" height="2048" loading="lazy" decoding="async" style="object-position: 62% 50%">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- What we serve -->
        <section class="a-section a-bg-white" aria-labelledby="a-tennis-serve-title">
            <div class="a-container">
                <SectionHeading align="center" :label="ml({ en: 'What we serve', mk: 'Што служиме', sr: 'Šta služimo', tr: 'Neler sunuyoruz', sq: 'Çfarë shërbejmë' })">
                    <template #title><span id="a-tennis-serve-title">{{ ml({ en: 'From morning coffee to evening drinks', mk: 'Од утринско кафе до вечерни пијалаци', sr: 'Od jutarnje kafe do večernjih pića', tr: 'Sabah kahvesinden akşam içeceklerine', sq: 'Nga kafeja e mëngjesit te pijet e mbrëmjes' }) }}</span></template>
                </SectionHeading>
                <ul class="a-tennis-serve">
                    <li v-for="(f, i) in features" :key="f.icon" v-reveal="i">
                        <div class="a-feature a-feature--stacked a-feature--dark">
                            <span class="a-feature__icon">
                                <svg v-if="f.icon === 'cup'" class="a-icon" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M4 9h13v5a6 6 0 0 1-6 6h-1a6 6 0 0 1-6-6z" /><path vector-effect="non-scaling-stroke" d="M17 10.5h1.5a2.5 2.5 0 0 1 0 5H16.5" /><path vector-effect="non-scaling-stroke" d="M8 2.5c-.8 1 .8 2 0 3.2M12 2.5c-.8 1 .8 2 0 3.2" /><path vector-effect="non-scaling-stroke" d="M3 22h16" /></svg>
                                <Icon v-else :name="f.icon" :size="44" :stroke="1.2" />
                            </span>
                            <div class="a-feature__body">
                                <h3 class="a-feature__title">{{ f.title }}</h3>
                                <div class="a-feature__text">{{ f.text }}</div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Birthdays & events -->
        <section class="a-section a-bg-ivory" aria-labelledby="a-tennis-events-title">
            <div class="a-container">
                <div class="a-split a-tennis-events">
                    <div class="a-tennis-events__media" v-reveal>
                        <figure class="a-tennis-events__photo">
                            <img v-defer :src="img(EVENT).src" :alt="ml({ en: 'Chairs dressed for an event on the lawn', mk: 'Столици подготвени за настан на тревата', sr: 'Stolice pripremljene za događaj na travnjaku', tr: 'Çimenlikte bir etkinlik için hazırlanmış sandalyeler', sq: 'Karrige të përgatitura për një event në lëndinë' })" width="500" height="500" loading="lazy" decoding="async">
                        </figure>
                        <span class="a-tennis-events__badge" aria-hidden="true"><Icon name="rings" :size="30" :stroke="1.2" /></span>
                    </div>
                    <div v-reveal="2">
                        <p class="a-label">{{ ml({ en: 'Birthdays & events', mk: 'Родендени и настани', sr: 'Rođendani i događaji', tr: 'Doğum günleri ve etkinlikler', sq: 'Ditëlindje dhe evente' }) }}</p>
                        <h2 id="a-tennis-events-title" class="a-h2">{{ ml({ en: 'Celebrate with us by the courts', mk: 'Прославете со нас покрај теренот', sr: 'Proslavite sa nama pored terena', tr: 'Kortların yanında bizimle kutlayın', sq: 'Festoni me ne pranë fushave' }) }}</h2>
                        <p class="a-lead" style="margin-top: 26px">{{ ml({ en: 'Let us look after your birthday, family gathering or company celebration on the terrace, so you can enjoy it as a guest.', mk: 'Препуштете ни ги вашиот роденден, семеен собир или фирмена прослава на терасата, за да уживате како гостин.', sr: 'Prepustite nam svoj rođendan, porodično okupljanje ili firmenu proslavu na terasi, da biste uživali kao gost.', tr: 'Doğum gününüzü, aile buluşmanızı ya da şirket kutlamanızı terasta bize bırakın, siz misafir olarak keyfini çıkarın.', sq: 'Na lini ne ditëlindjen, takimin familjar ose festën e kompanisë në tarracë, që ju ta shijoni si mysafir.' }) }}</p>
                        <ul class="a-tennis-occasions">
                            <li v-for="o in occasions" :key="o"><Icon name="check" :size="18" :stroke="1.5" />{{ o }}</li>
                        </ul>
                        <div class="a-actions" style="margin-top: 40px">
                            <Button href="/contacts" variant="gold" arrow>{{ ml({ en: 'Plan your event', mk: 'Планирајте настан', sr: 'Isplanirajte događaj', tr: 'Etkinliğinizi planlayın', sq: 'Planifikoni eventin' }) }}</Button>
                            <Button v-if="site.contact?.phone" :href="site.contact.phone_href" variant="link" icon="phone">{{ site.contact.phone }}</Button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sport -->
        <ParallaxBanner
            :image="photo('tennisRacket', '100vw')"
            position="50% 62%"
            :label="ml({ en: 'Sport', mk: 'Спорт', sr: 'Sport', tr: 'Spor', sq: 'Sport' })"
            :title="ml({ en: 'Book a court, then stay for coffee', mk: 'Резервирајте терен, а потоа останете на кафе', sr: 'Rezervišite teren, a zatim ostanite na kafi', tr: 'Bir kort ayırtın, ardından kahve için kalın', sq: 'Rezervoni një fushë, pastaj qëndroni për kafe' })"
            :text="ml({ en: 'Four tennis courts, two basketball courts and a football pitch are part of the same sport complex.', mk: 'Четири тениски терени, два кошаркарски терени и фудбалско игралиште се дел од истиот спортски комплекс.', sr: 'Četiri teniska terena, dva košarkaška terena i fudbalski teren deo su istog sportskog kompleksa.', tr: 'Dört tenis kortu, iki basketbol sahası ve bir futbol sahası aynı spor kompleksinin parçasıdır.', sq: 'Katër fusha tenisi, dy fusha basketbolli dhe një fushë futbolli janë pjesë e të njëjtit kompleks sportiv.' })"
        >
            <Button href="/activities" variant="gold" arrow>{{ ml({ en: 'Sport & activities', mk: 'Спорт и активности', sr: 'Sport i aktivnosti', tr: 'Spor ve aktiviteler', sq: 'Sport dhe aktivitete' }) }}</Button>
        </ParallaxBanner>

        <!-- Desserts -->
        <section v-if="desserts.length" class="a-section a-bg-white" aria-labelledby="a-tennis-gallery-title">
            <div class="a-container">
                <SectionHeading
                    align="split"
                    :label="t('nav.gallery')"
                    :text="ml({ en: 'A few of the cakes and desserts served with our coffee.', mk: 'Дел од колачите и десертите што ги служиме со кафето.', sr: 'Deo kolača i deserta koje služimo uz kafu.', tr: 'Kahvemizin yanında sunduğumuz pasta ve tatlılardan birkaçı.', sq: 'Disa nga ëmbëlsirat dhe desertet që shërbejmë me kafenë.' })"
                >
                    <template #title><span id="a-tennis-gallery-title">{{ ml({ en: 'Cakes and desserts', mk: 'Колачи и десерти', sr: 'Kolači i deserti', tr: 'Pastalar ve tatlılar', sq: 'Ëmbëlsira dhe deserte' }) }}</span></template>
                </SectionHeading>
                <VenueGallery :photos="desserts" :columns="5" />
            </div>
        </section>

        <CtaBand
            :label="title"
            :title="ml({ en: 'See you on the terrace', mk: 'Се гледаме на терасата', sr: 'Vidimo se na terasi', tr: 'Terasta görüşmek üzere', sq: 'Shihemi në tarracë' })"
            :text="ml({ en: `Open ${hours}. For events and group reservations, our team will be glad to help.`, mk: `Отворено ${hours}. За настани и групни резервации, нашиот тим со задоволство ќе ви помогне.`, sr: `Otvoreno ${hours}. Za događaje i grupne rezervacije naš tim će vam rado pomoći.`, tr: `Açık: ${hours}. Etkinlikler ve grup rezervasyonları için ekibimiz memnuniyetle yardımcı olur.`, sq: `E hapur ${hours}. Për evente dhe rezervime grupore, ekipi ynë do t’ju ndihmojë me kënaqësi.` })"
        >
            <Button href="/contacts" variant="gold" arrow>{{ copy.contactUs }}</Button>
            <Button v-if="site.contact?.phone" :href="site.contact.phone_href" variant="light" icon="phone">{{ site.contact.phone }}</Button>
        </CtaBand>
    </Layout>
</template>

<style>
/* Tennis restaurant · intro */
.a-tennis-hours {
    display: flex;
    align-items: center;
    gap: 12px;
    max-width: 460px;
    margin-top: 36px !important;
    padding-top: 22px;
    border-top: 1px solid var(--a-sand);
    font-size: 0.8125rem;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--a-gold-ink);
}
.a-tennis-hours strong {
    margin-left: auto;
    font-family: var(--a-serif);
    font-size: 1.375rem;
    font-weight: 400;
    letter-spacing: 0;
    text-transform: none;
    color: var(--a-navy);
}

/* Tennis restaurant · three features in hairline cells */
.a-tennis-serve {
    display: grid;
    margin: 0;
    padding: 0;
    list-style: none;
    border-top: 1px solid var(--a-line);
}
.a-tennis-serve > li { border-bottom: 1px solid var(--a-line); }
@media (min-width: 900px) {
    .a-tennis-serve { grid-template-columns: repeat(3, minmax(0, 1fr)); border-bottom: 1px solid var(--a-line); }
    .a-tennis-serve > li { border-bottom: 0; }
    .a-tennis-serve > li + li { border-left: 1px solid var(--a-line); }
    .a-tennis-serve .a-feature--stacked { padding: 56px 40px; }
}
.a-tennis-serve .a-feature__text { max-width: 320px; margin-inline: auto; }

/* Tennis restaurant · events (500px photo kept at its own size) */
.a-tennis-events__media {
    position: relative;
    width: min(100%, 500px);
    margin-inline: auto;
    padding: 0 28px 28px 0;
}
.a-tennis-events__media::before {
    content: '';
    position: absolute;
    right: 0;
    bottom: 0;
    width: 70%;
    height: 70%;
    border: 1px solid var(--a-gold);
}
.a-tennis-events__photo {
    position: relative;
    margin: 0;
    aspect-ratio: 1;
    overflow: hidden;
    background: var(--a-ivory-deep);
    box-shadow: var(--a-shadow-card);
}
.a-tennis-events__photo img { width: 100%; height: 100%; object-fit: cover; }
.a-tennis-events__badge {
    position: absolute;
    top: 24px;
    left: -18px;
    display: grid;
    place-items: center;
    width: 76px;
    height: 76px;
    border-radius: 50%;
    background: var(--a-navy);
    color: var(--a-gold-light);
    box-shadow: var(--a-shadow-soft);
}
@media (max-width: 639px) {
    .a-tennis-events__badge { left: 12px; top: 12px; width: 60px; height: 60px; }
}
.a-tennis-occasions {
    display: grid;
    gap: 0 32px;
    margin: 32px 0 0;
    padding: 0;
    list-style: none;
}
@media (min-width: 640px) { .a-tennis-occasions { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.a-tennis-occasions li {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 0;
    border-bottom: 1px solid var(--a-sand);
    color: var(--a-text);
    font-size: 0.9375rem;
}
.a-tennis-occasions .a-icon { color: var(--a-gold); flex: none; }
</style>
