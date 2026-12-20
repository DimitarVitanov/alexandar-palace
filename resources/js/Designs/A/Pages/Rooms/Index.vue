<script setup>
// Design A · Rooms & suites. Same props as classic Rooms/Index (RoomController@index),
// including the availability search results (?check_in, ?check_out, ?adults, ?children).
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import BookingBar from '@/Designs/A/Components/BookingBar.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { img } from '@/Designs/A/lib/media';
import { useRoomText } from '@/Designs/A/lib/rooms';
import { useCopy, formatDate } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    rooms: { type: Array, default: () => [] },
    searchParams: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
    featuredImage: String,
});

const { t } = useI18n();
const { ml, locale } = useLocale();
const site = useSite();
const copy = useCopy();
const r = useRoomText();
const { onlineBooking } = useOnlineBooking();

// config/designs.php → heroes.a['Rooms/Index']
const HERO = 'img/library/suite-presidential-living.webp';

const searched = computed(() => Boolean(props.searchParams?.has_searched));
const fmt = (value) => formatDate(value, locale.value, 'long');

const query = computed(() => {
    if (!searched.value) return '';
    const q = new URLSearchParams({ adults: props.searchParams.adults, children: props.searchParams.children });
    if (props.searchParams.check_in && props.searchParams.check_out) {
        q.set('check_in', props.searchParams.check_in);
        q.set('check_out', props.searchParams.check_out);
    }
    return q.toString();
});
const roomHref = (room) => `/rooms/${room.slug}${query.value ? `?${query.value}` : ''}`;
const bookingHref = (room) => `/booking?room=${encodeURIComponent(room.slug)}${query.value ? `&${query.value}` : ''}`;
const resetSearch = () => router.get('/rooms');

const guestsLine = computed(() => {
    const a = props.searchParams?.adults || 0;
    const c = props.searchParams?.children || 0;
    const parts = [ml({ en: `${a} ${a === 1 ? 'adult' : 'adults'}`, mk: `${a} ${a === 1 ? 'возрасен' : 'возрасни'}`, sr: `odraslih: ${a}`, tr: `${a} yetişkin`, sq: `${a} të rritur` })];
    if (c) parts.push(ml({ en: `${c} ${c === 1 ? 'child' : 'children'}`, mk: `${c} ${c === 1 ? 'дете' : 'деца'}`, sr: `dece: ${c}`, tr: `${c} çocuk`, sq: `${c} fëmijë` }));
    return parts.join(' · ');
});
</script>

<template>
    <Layout
        :title="seo.title"
        :description="seo.description"
        :keywords="seo.keywords"
        :image="seo.image"
        :canonical="seo.canonical"
        :schema="seo.schema"
        :alternate-urls="seo.alternateUrls"
    >
        <PageHero
            :image="HERO"
            :alt="ml({ en: 'Living room of the Presidential Suite', mk: 'Дневната соба на Претседателскиот апартман', sr: 'Dnevna soba Predsedničkog apartmana', tr: 'Başkanlık Süiti oturma odası', sq: 'Dhoma e ndenjes e Suitës Presidenciale' })"
            :label="ml({ en: 'Accommodation', mk: 'Сместување', sr: 'Smeštaj', tr: 'Konaklama', sq: 'Akomodimi' })"
            :title="t('home.rooms_title')"
            :text="ml({ en: 'From a quiet single room to the Presidential Suite with its own salon and dining room.', mk: 'Од тивка еднокреветна соба до Претседателскиот апартман со сопствен салон и трпезарија.', sr: 'Od mirne jednokrevetne sobe do Predsedničkog apartmana sa sopstvenim salonom i trpezarijom.', tr: 'Sakin bir tek kişilik odadan kendi salonu ve yemek odası olan Başkanlık Süiti’ne.', sq: 'Nga një dhomë teke e qetë deri te Suita Presidenciale me sallon dhe dhomë ngrënieje të vetën.' })"
            :crumbs="[{ label: t('home.rooms_title') }]"
        />

        <BookingBar :defaults="searchParams?.has_searched ? searchParams : {}" />

        <section class="a-section a-section--after-overlap a-bg-ivory">
            <div class="a-container">
                <!-- Search results -->
                <div v-if="searched && rooms.length" class="a-search-summary">
                    <div>
                        <h2>{{ ml({ en: 'Available rooms', mk: 'Достапни соби', sr: 'Dostupne sobe', tr: 'Uygun odalar', sq: 'Dhoma të disponueshme' }) }} <span class="a-text">({{ rooms.length }} / {{ searchParams.total_rooms }})</span></h2>
                        <p>
                            <template v-if="searchParams.check_in && searchParams.check_out">{{ fmt(searchParams.check_in) }} – {{ fmt(searchParams.check_out) }} · </template>{{ guestsLine }}
                        </p>
                    </div>
                    <Button variant="outline" size="sm" @click="resetSearch">{{ ml({ en: 'Show all', mk: 'Прикажи ги сите', sr: 'Prikaži sve', tr: 'Tümünü göster', sq: 'Shfaq të gjitha' }) }}</Button>
                </div>

                <div v-else-if="searched" class="a-empty">
                    <Icon name="calendar" :size="44" :stroke="1.2" />
                    <h2>{{ ml({ en: 'No rooms available', mk: 'Нема достапни соби', sr: 'Nema dostupnih soba', tr: 'Uygun oda yok', sq: 'Nuk ka dhoma të disponueshme' }) }}</h2>
                    <p v-if="searchParams.check_in && searchParams.check_out">{{ ml({
                        en: `No rooms are available from ${fmt(searchParams.check_in)} to ${fmt(searchParams.check_out)}.`,
                        mk: `Нема достапни соби од ${fmt(searchParams.check_in)} до ${fmt(searchParams.check_out)}.`,
                        sr: `Nema dostupnih soba od ${fmt(searchParams.check_in)} do ${fmt(searchParams.check_out)}.`,
                        tr: `${fmt(searchParams.check_in)} – ${fmt(searchParams.check_out)} tarihleri için uygun oda yok.`,
                        sq: `Nuk ka dhoma të disponueshme nga ${fmt(searchParams.check_in)} deri më ${fmt(searchParams.check_out)}.`,
                    }) }}</p>
                    <p v-else>{{ ml({ en: `No room is available for ${searchParams.adults + searchParams.children} guests.`, mk: `Нема достапна соба за ${searchParams.adults + searchParams.children} гости.`, sr: `Nema dostupne sobe za ${searchParams.adults + searchParams.children} gostiju.`, tr: `${searchParams.adults + searchParams.children} misafir için uygun oda yok.`, sq: `Nuk ka dhomë të disponueshme për ${searchParams.adults + searchParams.children} mysafirë.` }) }}</p>
                    <p>{{ ml({ en: 'Please try different dates or contact us directly.', mk: 'Ве молиме изберете други датуми или контактирајте нè директно.', sr: 'Molimo pokušajte sa drugim datumima ili nas kontaktirajte direktno.', tr: 'Lütfen farklı tarihler deneyin veya doğrudan bizimle iletişime geçin.', sq: 'Ju lutemi provoni data të tjera ose na kontaktoni drejtpërdrejt.' }) }}</p>
                    <div class="a-actions">
                        <Button variant="gold" @click="resetSearch">{{ ml({ en: 'Show all rooms', mk: 'Прикажи ги сите соби', sr: 'Prikaži sve sobe', tr: 'Tüm odaları göster', sq: 'Shfaq të gjitha dhomat' }) }}</Button>
                        <Button href="/contacts" variant="outline">{{ copy.contactUs }}</Button>
                    </div>
                </div>

                <SectionHeading
                    v-if="!searched"
                    align="center"
                    :label="ml({ en: 'Rooms & suites', mk: 'Соби и апартмани', sr: 'Sobe i apartmani', tr: 'Odalar ve süitler', sq: 'Dhoma dhe suita' })"
                    :title="ml({ en: 'Choose your stay', mk: 'Изберете го вашиот престој', sr: 'Izaberite svoj boravak', tr: 'Konaklamanızı seçin', sq: 'Zgjidhni qëndrimin tuaj' })"
                    :text="ml({ en: 'Every room has Wi-Fi, a Smart TV and a mini bar, and every guest has access to the spa and indoor pool.', mk: 'Секоја соба има Wi-Fi, Smart TV и мини бар, а секој гостин има пристап до спа центарот и внатрешниот базен.', sr: 'Svaka soba ima Wi-Fi, Smart TV i mini bar, a svaki gost ima pristup spa centru i unutrašnjem bazenu.', tr: 'Her odada Wi-Fi, Akıllı TV ve mini bar bulunur; her misafir spa ve kapalı havuzu kullanabilir.', sq: 'Çdo dhomë ka Wi-Fi, TV Smart dhe mini bar, dhe çdo mysafir ka qasje në spa dhe pishinën e brendshme.' })"
                />

                <!-- Room rows -->
                <article v-for="(room, i) in rooms" :key="room.id" class="a-room-row" :class="{ 'a-room-row--flip': i % 2 }">
                    <Link :href="roomHref(room)" class="a-room-row__media a-zoom" tabindex="-1" aria-hidden="true" v-reveal>
                        <img v-defer v-bind="img(room.featured_image, '(min-width: 1024px) 58vw, 100vw')" alt="" width="1200" height="800" loading="lazy" decoding="async">
                        <span class="a-room-row__index">{{ String(i + 1).padStart(2, '0') }}</span>
                    </Link>
                    <div class="a-room-row__panel" v-reveal="1">
                        <p class="a-label">{{ r.kind(room) }}</p>
                        <h2 class="a-room-row__title"><Link :href="roomHref(room)">{{ room.name }}</Link></h2>
                        <p v-if="r.short(room)" class="a-room-row__text">{{ r.short(room) }}</p>
                        <ul class="a-facts-inline">
                            <li v-if="room.square_meters"><Icon name="area" :size="18" :stroke="1.3" />{{ r.size(room) }}</li>
                            <li v-if="room.max_guests"><Icon name="guests" :size="18" :stroke="1.3" />{{ r.guests(room.max_guests) }}</li>
                            <li v-if="room.bed_type"><Icon name="bed" :size="18" :stroke="1.3" />{{ r.bed(room) }}</li>
                        </ul>
                        <ul v-if="room.amenities?.length" class="a-chips">
                            <li v-for="a in room.amenities.slice(0, 3).map(r.amenity)" :key="a.key"><Icon :name="a.icon" :size="15" :stroke="1.3" />{{ a.label }}</li>
                        </ul>
                        <div class="a-room-row__foot">
                            <p class="a-price"><span class="a-price__from">{{ copy.from }}</span> <strong>€{{ r.price(room) }}</strong> <span class="a-price__unit">/ {{ copy.night }}</span></p>
                            <div class="a-actions">
                                <Button :href="roomHref(room)" variant="outline" size="sm">{{ copy.viewDetails }}</Button>
                                <Button v-if="onlineBooking" :href="bookingHref(room)" variant="gold" size="sm">{{ copy.bookNow }}</Button>
                                <Button v-else href="/contacts" variant="gold" size="sm">{{ copy.enquire }}</Button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <CtaBand
            :label="copy.reservations"
            :title="ml({ en: 'Need help choosing?', mk: 'Ви треба помош при изборот?', sr: 'Potrebna vam je pomoć pri izboru?', tr: 'Seçim için yardıma mı ihtiyacınız var?', sq: 'Keni nevojë për ndihmë në zgjedhje?' })"
            :text="ml({ en: 'Our reservations team will gladly advise you on the right room for your stay.', mk: 'Нашиот тим за резервации со задоволство ќе ве посоветува за вистинската соба за вашиот престој.', sr: 'Naš tim za rezervacije rado će vam pomoći da izaberete pravu sobu za svoj boravak.', tr: 'Rezervasyon ekibimiz konaklamanız için doğru odayı seçmenize memnuniyetle yardımcı olur.', sq: 'Ekipi ynë i rezervimeve me kënaqësi do t’ju këshillojë për dhomën e duhur për qëndrimin tuaj.' })"
        >
            <Button v-if="site.contact?.phone" :href="site.contact.phone_href" variant="gold" icon="phone">{{ site.contact.phone }}</Button>
            <Button href="/contacts" variant="light">{{ copy.contactUs }}</Button>
        </CtaBand>
    </Layout>
</template>
