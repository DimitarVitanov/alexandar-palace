<script setup>
// Rooms & Suites · full-screen hero, availability search (when online booking is on), one large
// photo row per room type, stay details, closing call. Same props and search query as classic.
import { computed } from 'vue';
import Layout from '../../Layout.vue';
import PageHero from '../../Components/PageHero.vue';
import RoomRow from '../../Components/RoomRow.vue';
import StayPlanner from '../../Components/StayPlanner.vue';
import ClosingCall from '../../Components/ClosingCall.vue';
import Button from '../../Components/Button.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../../reveal';
import { useB, asset } from '../../lib';

const props = defineProps({
    rooms: { type: Array, default: () => [] },
    searchParams: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
    featuredImage: String,
});

const heroImg = useHero();
const { t, ml, s, site, siteName, locale, onlineBooking, guests } = useB();

const searched = computed(() => Boolean(props.searchParams?.has_searched));

const dateLocales = { en: 'en-GB', mk: 'mk-MK', sr: 'sr-Latn-RS', tr: 'tr-TR', sq: 'sq-AL' };
const formatDate = (value) => (value ? new Date(`${value}T00:00:00`).toLocaleDateString(dateLocales[locale.value] || 'en-GB', { day: 'numeric', month: 'long' }) : '');

// Keep the visitor's search on the room and booking links (same as classic)
const availabilityQuery = () => {
    if (!searched.value) return '';
    const query = new URLSearchParams({ adults: props.searchParams.adults, children: props.searchParams.children });
    if (props.searchParams.check_in && props.searchParams.check_out) {
        query.set('check_in', props.searchParams.check_in);
        query.set('check_out', props.searchParams.check_out);
    }
    return query.toString();
};
const roomHref = (room) => {
    const query = availabilityQuery();
    return `/rooms/${room.slug}${query ? `?${query}` : ''}`;
};
const bookingHref = (room) => {
    const query = availabilityQuery();
    return `/booking?room=${encodeURIComponent(room.slug)}${query ? `&${query}` : ''}`;
};

const copy = computed(() => ({
    heroText: ml({
        en: 'Single and double rooms, and junior, executive and presidential suites.',
        mk: 'Единечни и двокреветни соби, и јуниор, извршни и претседателски апартмани.',
        sr: 'Jednokrevetne i dvokrevetne sobe, i junior, izvršni i predsednički apartmani.',
        tr: 'Tek ve çift kişilik odalar; junior, executive ve başkanlık süitleri.',
        sq: 'Dhoma teke dhe dyshe, si dhe suita junior, ekzekutive dhe presidenciale.',
    }),
    heroAlt: ml({ en: 'The study of the Presidential Suite, with crystal chandeliers', mk: 'Работниот простор на Претседателскиот апартман со кристални лустери', sr: 'Radni kutak Predsedničkog apartmana sa kristalnim lusterima', tr: 'Kristal avizeli Başkanlık Süiti çalışma alanı', sq: 'Studioja e Suitës Presidenciale me llambadarë kristali' }),
    results: ml({ en: 'Available for your dates', mk: 'Достапно за вашите датуми', sr: 'Dostupno za vaše datume', tr: 'Tarihleriniz için müsait', sq: 'Të lira për datat tuaja' }),
    resultsGuests: ml({ en: 'Rooms for your party', mk: 'Соби за вашето друштво', sr: 'Sobe za vaše društvo', tr: 'Grubunuza uygun odalar', sq: 'Dhoma për grupin tuaj' }),
    of: (n, total) => ml({ en: `${n} of ${total} room types`, mk: `${n} од ${total} типови соби`, sr: `${n} od ${total} tipova soba`, tr: `${total} oda tipinden ${n}`, sq: `${n} nga ${total} lloje dhomash` }),
    showAll: ml({ en: 'Show all rooms', mk: 'Прикажи ги сите соби', sr: 'Prikaži sve sobe', tr: 'Tüm odaları göster', sq: 'Shfaq të gjitha dhomat' }),
    noneTitle: ml({ en: 'Nothing available for this search', mk: 'Нема достапни соби за ова пребарување', sr: 'Nema dostupnih soba za ovu pretragu', tr: 'Bu arama için müsait oda yok', sq: 'Asgjë e lirë për këtë kërkim' }),
    noneText: ml({ en: 'Try other dates, or contact us and our team will find an option for you.', mk: 'Обидете се со други датуми или контактирајте нè и нашиот тим ќе најде решение за вас.', sr: 'Pokušajte druge datume ili nas kontaktirajte i naš tim će pronaći rešenje za vas.', tr: 'Başka tarihler deneyin veya bize ulaşın, ekibimiz size uygun bir seçenek bulsun.', sq: 'Provoni data të tjera ose na kontaktoni dhe ekipi ynë do të gjejë një zgjidhje për ju.' }),
    planTitle: ml({ en: 'Find your dates', mk: 'Изберете датуми', sr: 'Izaberite datume', tr: 'Tarihlerinizi seçin', sq: 'Zgjidhni datat' }),
    detailsLabel: ml({ en: 'Good to know', mk: 'Корисно да знаете', sr: 'Dobro je znati', tr: 'Bilmeniz gerekenler', sq: 'Mirë të dini' }),
    detailsTitle: ml({ en: 'Your stay', mk: 'Вашиот престој', sr: 'Vaš boravak', tr: 'Konaklamanız', sq: 'Qëndrimi juaj' }),
    closingTitle: ml({ en: 'Plan your stay', mk: 'Планирајте го престојот', sr: 'Isplanirajte boravak', tr: 'Konaklamanızı planlayın', sq: 'Planifikoni qëndrimin' }),
    closingText: ml({ en: 'Our reservations team will help you choose the right room and arrange the details of your stay.', mk: 'Нашиот тим за резервации ќе ви помогне да ја изберете вистинската соба и да ги средите деталите на престојот.', sr: 'Naš tim za rezervacije pomoći će vam da izaberete pravu sobu i dogovorite detalje boravka.', tr: 'Rezervasyon ekibimiz doğru odayı seçmenize ve konaklamanızın ayrıntılarını düzenlemenize yardımcı olur.', sq: 'Ekipi ynë i rezervimeve do t\'ju ndihmojë të zgjidhni dhomën e duhur dhe të rregulloni detajet e qëndrimit.' }),
    closingAlt: ml({ en: 'A bedroom with a tufted headboard and soft window light', mk: 'Спална соба со тапацирано узглавје и мека светлина од прозорецот', sr: 'Spavaća soba sa tapaciranim uzglavljem i mekim svetlom sa prozora', tr: 'Kapitone başlıklı ve yumuşak pencere ışıklı bir yatak odası', sq: 'Dhomë gjumi me kokë shtrati të veshur dhe dritë të butë nga dritarja' }),
}));

const stayFacts = computed(() => [
    { label: s.value.checkIn, value: s.value.fromTime(site.value.hotel?.checkin_time || '14:00') },
    { label: s.value.checkOut, value: s.value.untilTime(site.value.hotel?.checkout_time || '11:00') },
    { label: s.value.reception, value: '24/7' },
    { label: s.value.parking, value: s.value.parkingValue },
]);
</script>

<template>
    <Layout
        :title="seo.title" :description="seo.description" :keywords="seo.keywords" :image="seo.image"
        :canonical="seo.canonical" :schema="seo.schema" :alternate-urls="seo.alternateUrls"
    >
        <PageHero
            :image="heroImg(asset(featuredImage || 'img/library/suite-presidential-study.webp'))"
            :alt="copy.heroAlt" :label="siteName" :title="t('home.rooms_title')" :text="copy.heroText"
            position="50% 50%" mobile-position="40% 50%"
        />

        <!-- Availability search (online booking only) -->
        <section v-if="onlineBooking" class="b-section b-section--tight b-section--coal" aria-labelledby="b-plan-title">
            <div class="b-container">
                <h2 id="b-plan-title" class="b-label">{{ copy.planTitle }}</h2>
                <StayPlanner id-prefix="rooms-plan" :check-in="searchParams?.check_in || ''" :check-out="searchParams?.check_out || ''"
                             :adults="searchParams?.adults || 1" :children="searchParams?.children || 0" />
            </div>
        </section>

        <section class="b-section" :aria-label="t('home.rooms_title')" :style="onlineBooking ? 'padding-top: clamp(64px, 7vw, 112px)' : null">
            <div class="b-container">
                <!-- Search summary -->
                <div v-if="searched" v-reveal class="b-reveal" style="margin-bottom: clamp(56px, 8vw, 112px)">
                    <div class="b-actions" style="justify-content: space-between; align-items: flex-end; border-bottom: 1px solid var(--b-line); padding-bottom: 28px">
                        <div>
                            <p class="b-label">{{ searchParams.check_in ? copy.results : copy.resultsGuests }}</p>
                            <p class="b-h3" style="margin-top: 12px">
                                <template v-if="searchParams.check_in && searchParams.check_out">{{ formatDate(searchParams.check_in) }} – {{ formatDate(searchParams.check_out) }} · </template>
                                {{ guests((searchParams.adults || 0) + (searchParams.children || 0)) }}
                            </p>
                            <p v-if="rooms.length" class="b-meta" style="margin-top: 6px">{{ copy.of(rooms.length, searchParams.total_rooms) }}</p>
                        </div>
                        <Button href="/rooms" variant="link">{{ copy.showAll }}</Button>
                    </div>
                </div>

                <!-- No results -->
                <div v-if="searched && !rooms.length" v-reveal class="b-stagger b-center" style="padding-block: 24px 40px">
                    <h2 class="b-h2">{{ copy.noneTitle }}</h2>
                    <span class="b-rule b-rule--center" aria-hidden="true"></span>
                    <p class="b-lead" style="max-width: 560px; margin-inline: auto">{{ copy.noneText }}</p>
                    <div class="b-actions b-actions--center" style="margin-top: 36px">
                        <Button href="/rooms" variant="sand">{{ copy.showAll }}</Button>
                        <Button href="/contacts">{{ s.sendEnquiry }}</Button>
                    </div>
                </div>

            </div>
            <RoomRow v-for="(room, index) in rooms" :key="room.id" :room="room" :href="roomHref(room)"
                     :book-href="onlineBooking ? bookingHref(room) : ''" :flip="index % 2 === 1" />
        </section>

        <!-- Stay details -->
        <section class="b-section b-section--coal" aria-labelledby="b-stay-title">
            <div class="b-container">
                <div v-reveal class="b-stagger" style="margin-bottom: 48px">
                    <p class="b-label">{{ copy.detailsLabel }}</p>
                    <h2 id="b-stay-title" class="b-h2" style="margin-top: 18px">{{ copy.detailsTitle }}</h2>
                </div>
                <dl v-reveal class="b-facts b-facts--4 b-stagger">
                    <div v-for="fact in stayFacts" :key="fact.label">
                        <dt>{{ fact.label }}</dt>
                        <dd>{{ fact.value }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <ClosingCall image="img/library/bedroom-window.webp" :alt="copy.closingAlt" :label="siteName" :title="copy.closingTitle" :text="copy.closingText" :contacts="true">
            <div class="b-actions b-actions--center">
                <Button :href="onlineBooking ? '/booking' : '/contacts'" variant="sand">{{ onlineBooking ? s.bookStay : s.sendEnquiry }}</Button>
            </div>
        </ClosingCall>
    </Layout>
</template>
