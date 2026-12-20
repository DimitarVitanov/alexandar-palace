<script setup>
// Amenities · the guest directory (classic's QR page): hero, the essentials band with an index,
// then one half-bleed row per area (spa, sport, dining, rooms, events) with hours from Admin →
// Settings, and a closing call to reception. Keeps all of classic's content; no star rating.
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import MediaRow from '../Components/MediaRow.vue';
import ClosingCall from '../Components/ClosingCall.vue';
import Button from '../Components/Button.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';
import { LIBRARY } from '../media';

const props = defineProps({
    amenities: { type: Object, default: () => ({}) },
    contact: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const page = usePage();
const heroImg = useHero();
const { t, ml, s, site, siteName } = useB();
const libAlt = (src) => ml(LIBRARY.find((p) => p.src === src)?.alt || {});

// Admin → Settings first (kept up to date), the controller's values as a fallback
const phone = computed(() => site.value.contact?.phone || props.contact?.phone || '');
const phoneHref = computed(() => site.value.contact?.phone_href || (phone.value ? `tel:${phone.value.replace(/[^\d+]/g, '')}` : ''));
const email = computed(() => site.value.contact?.email || props.contact?.email || '');
const h = computed(() => site.value.hours || {});
const roomsList = computed(() => page.props.rooms || []);

const L = (en, mk, sr, tr, sq) => ({ en, mk, sr, tr, sq });
const list = (items) => items.map((item) => ml(item));

const copy = computed(() => ({
    heroAlt: libAlt('img/library/spa-relax.webp'),
    title: ml(L('Amenities & services', 'Содржини и услуги', 'Sadržaji i usluge', 'Olanaklar ve hizmetler', 'Ambientet dhe shërbimet')),
    text: ml(L('Welcome. Everything the hotel offers, from the spa to the courts, in one place.', 'Добредојдовте. Сè што нуди хотелот, од спа центарот до теренот, на едно место.', 'Dobrodošli. Sve što hotel nudi, od spa centra do terena, na jednom mestu.', 'Hoş geldiniz. Spa\'dan kortlara, otelin sunduğu her şey tek bir yerde.', 'Mirë se vini. Gjithçka që ofron hoteli, nga spa te fushat, në një vend.')),
    free: ml(L('Free', 'Бесплатен', 'Besplatan', 'Ücretsiz', 'Falas')),
    index: ml(L('In this guide', 'Во овој водич', 'U ovom vodiču', 'Bu rehberde', 'Në këtë udhëzues')),
    contactTitle: ml(L('How can we help?', 'Како можеме да помогнеме?', 'Kako možemo da pomognemo?', 'Size nasıl yardımcı olabiliriz?', 'Si mund t\'ju ndihmojmë?')),
    thanks: ml(L(
        `Thank you for choosing ${siteName.value}. We wish you a pleasant stay.`,
        'Ви благодариме што го избравте Александар Палас. Ви посакуваме пријатен престој.',
        `Hvala što ste izabrali ${siteName.value}. Želimo vam prijatan boravak.`,
        `${siteName.value}'ı seçtiğiniz için teşekkür ederiz. Keyifli bir konaklama dileriz.`,
        `Faleminderit që zgjodhët ${siteName.value}. Ju dëshirojmë një qëndrim të këndshëm.`,
    )),
    callReception: ml(L('Call reception', 'Јавете се на рецепција', 'Pozovite recepciju', 'Resepsiyonu arayın', 'Telefononi recepsionin')),
    sendEmail: ml(L('Send an e-mail', 'Испратете е-пошта', 'Pošaljite e-poštu', 'E-posta gönderin', 'Dërgoni email')),
    closingAlt: libAlt('img/library/hotel-twilight.webp'),
    inRoom: ml(L('In every room', 'Во секоја соба', 'U svakoj sobi', 'Her odada', 'Në çdo dhomë')),
    services: ml(L('Services', 'Услуги', 'Usluge', 'Hizmetler', 'Shërbimet')),
}));

const essentials = computed(() => [
    { label: 'Wi-Fi', value: copy.value.free },
    { label: s.value.parking, value: s.value.parkingValue },
    { label: s.value.reception, value: '24/7' },
    { label: `${s.value.checkIn} / ${s.value.checkOut}`, value: `${site.value.hotel?.checkin_time || '14:00'} / ${site.value.hotel?.checkout_time || '11:00'}` },
]);

const areas = computed(() => [
    {
        id: 'spa',
        index: ml(L('Spa', 'Спа', 'Spa', 'Spa', 'Spa')),
        src: 'img/library/spa-pool-cascade.webp',
        position: '60% 50%',
        label: ml(L('Relax', 'Релаксација', 'Opuštanje', 'Rahatlama', 'Relaks')),
        title: ml(L('Spa & Wellness', 'Спа и велнес', 'Spa i velnes', 'Spa ve Wellness', 'Spa dhe mirëqenie')),
        text: ml(L('An indoor pool with a water cascade, a sauna and a hammam, massages and treatments.', 'Затворен базен со водопад, сауна и хамам, масажи и третмани.', 'Zatvoreni bazen sa kaskadom, sauna i hamam, masaže i tretmani.', 'Şelaleli kapalı havuz, sauna ve hamam, masajlar ve bakımlar.', 'Pishinë e mbyllur me ujëvarë, saunë dhe hamam, masazhe dhe trajtime.')),
        items: list([
            L('Indoor pool', 'Затворен базен', 'Zatvoreni bazen', 'Kapalı havuz', 'Pishinë e mbyllur'),
            L('Sauna & hammam', 'Сауна и хамам', 'Sauna i hamam', 'Sauna ve hamam', 'Saunë dhe hamam'),
            L('Massages', 'Масажи', 'Masaže', 'Masajlar', 'Masazhe'),
            L('Treatments', 'Третмани', 'Tretmani', 'Bakımlar', 'Trajtime'),
        ]),
        specs: [
            { label: t('activities.monday_friday'), value: h.value.spa_weekdays || '06:00 – 22:00' },
            { label: t('activities.saturday_sunday'), value: h.value.spa_weekends || '09:00 – 20:00' },
        ],
        links: [{ href: '/activities#spa', native: true, label: ml(L('Spa treatments', 'Спа третмани', 'Spa tretmani', 'Spa bakımları', 'Trajtimet e spa-së')) }],
    },
    {
        id: 'sport',
        index: ml(L('Sport', 'Спорт', 'Sport', 'Spor', 'Sport')),
        src: 'img/library/sport-football.webp',
        position: '50% 62%',
        label: ml(L('Stay active', 'Останете активни', 'Ostanite aktivni', 'Aktif kalın', 'Qëndroni aktivë')),
        title: ml(L('Sport & Recreation', 'Спорт и рекреација', 'Sport i rekreacija', 'Spor ve Rekreasyon', 'Sport dhe rekreacion')),
        text: ml(L('Tennis, basketball and football in the hotel grounds, and a fitness centre with personal trainers.', 'Тенис, кошарка и фудбал во кругот на хотелот, и фитнес центар со лични тренери.', 'Tenis, košarka i fudbal u krugu hotela, i fitnes centar sa ličnim trenerima.', 'Otel arazisinde tenis, basketbol ve futbol; kişisel antrenörlü bir fitness merkezi.', 'Tenis, basketboll dhe futboll brenda hotelit, si dhe palestër me trajnerë personalë.')),
        items: list([
            L('4 professional tennis courts', '4 професионални тениски терени', '4 profesionalna teniska terena', '4 profesyonel tenis kortu', '4 fusha profesionale tenisi'),
            L('2 basketball courts', '2 кошаркарски терени', '2 košarkaška terena', '2 basketbol sahası', '2 fusha basketbolli'),
            L('Football pitch', 'Фудбалско игралиште', 'Fudbalsko igralište', 'Futbol sahası', 'Fushë futbolli'),
            L('Modern fitness centre', 'Модерен фитнес центар', 'Moderan fitnes centar', 'Modern fitness merkezi', 'Qendër moderne fitnesi'),
            L('Personal trainers', 'Лични тренери', 'Lični treneri', 'Kişisel antrenörler', 'Trajnerë personalë'),
        ]),
        specs: [
            { label: ml(L('Courts · daily', 'Терени · секој ден', 'Tereni · svaki dan', 'Kortlar · her gün', 'Fushat · çdo ditë')), value: h.value.sport_courts || '08:00 – 22:00' },
            { label: ml(L('Fitness · Mon – Fri', 'Фитнес · пон – пет', 'Fitnes · pon – pet', 'Fitness · Pzt – Cum', 'Palestra · Hën – Pre')), value: h.value.fitness_weekdays || '06:30 – 22:00' },
            { label: ml(L('Fitness · Sat – Sun', 'Фитнес · саб – нед', 'Fitnes · sub – ned', 'Fitness · Cmt – Paz', 'Palestra · Sht – Die')), value: h.value.fitness_weekends || '09:00 – 20:00' },
        ],
        links: [
            { href: '/activities#book-court', native: true, label: t('activities.book_court') },
            { href: '/activities', label: t('nav.activities') },
        ],
    },
    {
        id: 'dining',
        index: ml(L('Dining', 'Ресторани', 'Restorani', 'Yemek', 'Ushqim')),
        src: 'img/library/terrace-cocktail.webp',
        position: '50% 58%',
        label: ml(L('Dine', 'Гастрономија', 'Gastronomija', 'Lezzet', 'Gastronomi')),
        title: ml(L('Restaurants & bars', 'Ресторани и барови', 'Restorani i barovi', 'Restoranlar ve barlar', 'Restorante dhe bare')),
        text: ml(L('The main restaurant for international and local cuisine, and the tennis-court restaurant for lighter meals and drinks.', 'Главниот ресторан со интернационална и локална кујна, и ресторанот на тениско за полесни јадења и пијалаци.', 'Glavni restoran sa internacionalnom i lokalnom kuhinjom, i restoran na teniskim terenima za lakša jela i pića.', 'Uluslararası ve yerel mutfağıyla ana restoran; hafif yemekler ve içecekler için tenis kortu restoranı.', 'Restoranti kryesor me kuzhinë ndërkombëtare dhe vendase, dhe restoranti i tenisit për vakte të lehta e pije.')),
        items: list([
            L('Breakfast buffet', 'Шведска маса за појадок', 'Švedski sto za doručak', 'Açık büfe kahvaltı', 'Bufe mëngjesi'),
            L('Pool bar', 'Бар до базенот', 'Bar kod bazena', 'Havuz barı', 'Bar pranë pishinës'),
            L('Room service 24h', 'Room service 24 часа', 'Posluga u sobi 24h', '24 saat oda servisi', 'Shërbim në dhomë 24 orë'),
            L('Lobby lounge', 'Лоби бар', 'Lobi bar', 'Lobi barı', 'Sallon i lobit'),
        ]),
        specs: [
            { label: ml(L('Main restaurant', 'Главен ресторан', 'Glavni restoran', 'Ana restoran', 'Restoranti kryesor')), value: h.value.restaurant || '07:00 – 23:00' },
            h.value.breakfast ? { label: ml(L('Breakfast', 'Појадок', 'Doručak', 'Kahvaltı', 'Mëngjesi')), value: h.value.breakfast } : null,
            { label: t('nav.tennis_restaurant'), value: h.value.tennis_restaurant || '10:00 – 22:00' },
        ].filter(Boolean),
        links: [
            { href: '/restaurant', label: ml(L('Restaurant', 'Ресторан', 'Restoran', 'Restoran', 'Restoranti')) },
            { href: '/tennis-restaurant', label: t('nav.tennis_restaurant') },
        ],
    },
    {
        id: 'rooms',
        index: ml(L('Rooms', 'Соби', 'Sobe', 'Odalar', 'Dhoma')),
        src: 'img/library/suite-presidential-living.webp',
        position: '50% 55%',
        label: ml(L('Stay', 'Престој', 'Boravak', 'Konaklama', 'Qëndrimi')),
        title: t('nav.rooms'),
        text: ml(L('From the Single Room to the Presidential Suite.', 'Од единечна соба до Претседателскиот апартман.', 'Od jednokrevetne sobe do Predsedničkog apartmana.', 'Tek kişilik odadan Başkanlık Süiti\'ne.', 'Nga dhoma teke te Suita Presidenciale.')),
        rooms: true,
        itemsLabel: copy.value.inRoom,
        items: list([
            L('Free Wi-Fi', 'Бесплатен Wi-Fi', 'Besplatan Wi-Fi', 'Ücretsiz Wi-Fi', 'Wi-Fi falas'),
            L('Smart TV', 'Smart TV', 'Smart TV', 'Akıllı TV', 'TV smart'),
            L('Air conditioning', 'Клима уред', 'Klima uređaj', 'Klima', 'Kondicioner'),
            L('Safe', 'Сеф', 'Sef', 'Kasa', 'Kasafortë'),
            L('Mini bar', 'Мини бар', 'Mini bar', 'Mini bar', 'Minibar'),
            L('Premium bedding', 'Премиум постелнина', 'Premium posteljina', 'Premium yatak takımı', 'Çarçafë premium'),
        ]),
        specs: [],
        links: [{ href: '/rooms', label: t('home.view_all_rooms') }],
    },
    {
        id: 'events',
        index: ml(L('Events', 'Настани', 'Događaji', 'Etkinlikler', 'Evente')),
        src: 'img/celebrations/celebrations-banner.webp',
        position: '50% 50%',
        label: ml(L('Gather', 'Средби', 'Okupljanja', 'Buluşmalar', 'Takime')),
        title: ml(L('Events & Conferences', 'Настани и конференции', 'Događaji i konferencije', 'Etkinlikler ve Konferanslar', 'Evente dhe konferenca')),
        text: ml(L('A congress centre for up to 1,500 people, and banquets for up to 750 guests.', 'Конгресен центар за до 1.500 луѓе и банкети за до 750 гости.', 'Kongresni centar za do 1.500 ljudi i banketi za do 750 gostiju.', '1.500 kişiye kadar kongre merkezi ve 750 misafire kadar ziyafetler.', 'Qendër kongresesh për deri në 1.500 persona dhe bankete për deri në 750 të ftuar.')),
        itemsLabel: copy.value.services,
        items: list([
            L('AV equipment', 'АВ опрема', 'AV oprema', 'Görsel-işitsel ekipman', 'Pajisje AV'),
            L('Catering', 'Кетеринг', 'Ketering', 'Catering', 'Katering'),
            L('Event planning', 'Организација на настани', 'Organizacija događaja', 'Etkinlik planlama', 'Planifikim eventesh'),
            L('Accommodation', 'Сместување', 'Smeštaj', 'Konaklama', 'Akomodim'),
        ]),
        specs: [
            { label: t('nav.congress'), value: ml(L('Conferences, seminars, meetings', 'Конференции, семинари, состаноци', 'Konferencije, seminari, sastanci', 'Konferans, seminer, toplantı', 'Konferenca, seminare, takime')) },
            { label: t('nav.celebrations'), value: ml(L('Weddings, anniversaries, parties', 'Свадби, годишнини, прослави', 'Venčanja, godišnjice, proslave', 'Düğün, yıldönümü, kutlama', 'Dasma, përvjetorë, festa')) },
        ],
        links: [
            { href: '/congress-center', label: t('nav.congress') },
            { href: '/celebrations', label: t('nav.celebrations') },
        ],
    },
].map((area) => ({ ...area, alt: libAlt(area.src) || area.title })));

const index = computed(() => [...areas.value.map((a) => ({ id: a.id, label: a.index })), { id: 'contact', label: t('nav.contact') }]);
const go = (e, id) => {
    const el = document.getElementById(id);
    if (!el) return;
    e.preventDefault();
    el.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
    history.replaceState(history.state, '', `#${id}`);
};
</script>

<template>
    <Layout
        :title="seo?.title" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
    >
        <PageHero :image="heroImg(asset('img/library/spa-relax.webp'))" :alt="copy.heroAlt" :label="siteName" :title="copy.title"
                  :text="copy.text" position="50% 62%" mobile-position="38% 50%" />

        <!-- Essentials + index -->
        <section class="b-section b-section--tight" :aria-label="copy.index">
            <div class="b-container">
                <dl v-reveal class="b-facts b-facts--4 b-stagger">
                    <div v-for="item in essentials" :key="item.label"><dt>{{ item.label }}</dt><dd>{{ item.value }}</dd></div>
                </dl>
                <nav v-reveal="{ delay: 200 }" class="b-guide b-reveal" :aria-label="copy.index">
                    <span class="b-label">{{ copy.index }}</span>
                    <ul>
                        <li v-for="item in index" :key="item.id"><a :href="`#${item.id}`" class="b-underline" @click="go($event, item.id)">{{ item.label }}</a></li>
                    </ul>
                </nav>
            </div>
        </section>

        <!-- Areas -->
        <section class="b-section b-section--top-0 b-areas" :aria-label="copy.title">
            <MediaRow v-for="(area, i) in areas" :id="area.id" :key="area.id" :src="area.src" :alt="area.alt" :position="area.position" :flip="i % 2 === 1">
                <p class="b-label">{{ area.label }}</p>
                <h2 class="b-h2">{{ area.title }}</h2>
                <span class="b-rule" aria-hidden="true"></span>
                <p class="b-text">{{ area.text }}</p>
                <ul v-if="area.rooms && roomsList.length" class="b-area__rooms">
                    <li v-for="room in roomsList" :key="room.id"><Button :href="`/rooms/${room.slug}`" variant="link">{{ room.name }}</Button></li>
                </ul>
                <div v-if="area.items?.length">
                    <p v-if="area.itemsLabel" class="b-field__label b-area__sub">{{ area.itemsLabel }}</p>
                    <ul class="b-amenities b-area__list">
                        <li v-for="item in area.items" :key="item">{{ item }}</li>
                    </ul>
                </div>
                <dl v-if="area.specs.length" class="b-specs b-area__specs">
                    <div v-for="spec in area.specs" :key="spec.label"><dt>{{ spec.label }}</dt><dd>{{ spec.value }}</dd></div>
                </dl>
                <div class="b-actions b-area__links">
                    <Button v-for="(link, j) in area.links" :key="link.href" :href="link.href" :native="link.native" :variant="j === 0 ? 'outline' : 'link'">{{ link.label }}</Button>
                </div>
            </MediaRow>
        </section>

        <!-- Reception -->
        <div id="contact" class="b-anchor">
            <ClosingCall image="img/library/hotel-twilight.webp" :alt="copy.closingAlt" :label="s.reception247" :title="copy.contactTitle" layout="frame">
                <div class="b-actions b-actions--center">
                    <Button v-if="phone" :href="phoneHref" variant="sand">{{ copy.callReception }}</Button>
                    <Button v-if="email" :href="`mailto:${email}`" variant="link">{{ copy.sendEmail }}</Button>
                </div>
                <p class="b-amen-thanks">{{ copy.thanks }}</p>
            </ClosingCall>
        </div>
    </Layout>
</template>

<style>
/* ───────────── Amenities (design B) ───────────── */
.b-site .b-guide {
    display: flex;
    flex-direction: column;
    gap: 18px;
    margin-top: clamp(48px, 6vw, 80px);
}
.b-site .b-guide ul {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 32px;
}
.b-site .b-guide a {
    font-size: 13px;
    font-weight: 450;
    letter-spacing: 0.24em;
    text-transform: uppercase;
    color: var(--b-ink);
}
@media (min-width: 1024px) {
    .b-site .b-guide {
        flex-direction: row;
        align-items: baseline;
        justify-content: space-between;
    }
}
@media (min-width: 1024px) {
    .b-site .b-areas .b-roomrow {
        grid-template-columns: minmax(0, 56fr) minmax(0, 44fr);
    }
    .b-site .b-areas .b-roomrow--flip {
        grid-template-columns: minmax(0, 44fr) minmax(0, 56fr);
    }
    .b-site .b-areas .b-roomrow__media .b-frame {
        height: min(92svh, 900px);
    }
    .b-site .b-areas .b-roomrow__body {
        max-width: 680px;
        padding: 0 var(--b-gutter) 0 clamp(48px, 5.5vw, 104px);
    }
    .b-site .b-areas .b-roomrow--flip .b-roomrow__body {
        padding: 0 clamp(48px, 5.5vw, 104px) 0 var(--b-gutter);
    }
}
.b-site .b-amen-thanks {
    margin-top: 22px;
    font-size: 14px;
    line-height: 1.6;
    color: var(--b-ink-2);
}
.b-site .b-areas .b-roomrow {
    scroll-margin-top: var(--b-header-h);
}
.b-site .b-area__sub {
    display: block;
    margin: 30px 0 -6px;
}
.b-site .b-areas .b-area__list {
    margin-top: 18px;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0 24px;
}
.b-site .b-areas .b-area__list li {
    padding: 12px 0;
    font-size: 15px;
}
.b-site .b-area__specs {
    margin-top: 22px;
}
.b-site .b-area__rooms {
    display: grid;
    gap: 0 24px;
    margin-top: 18px;
}
@media (min-width: 640px) {
    .b-site .b-area__rooms {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
.b-site .b-area__rooms .b-link {
    min-height: 40px;
    font-size: 11px;
    letter-spacing: 0.2em;
}
.b-site .b-area__rooms .b-link::after {
    width: 16px;
}
.b-site .b-area__links {
    margin-top: 28px;
}
.b-site .b-areas .b-roomrow__body .b-rule {
    margin: 22px 0;
}
</style>
