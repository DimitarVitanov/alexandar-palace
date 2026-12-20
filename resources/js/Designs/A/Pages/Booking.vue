<script setup>
// Design A · reservation request. Same props, fields, availability check and POST /bookings
// as the classic Booking page. With online booking off it shows the "coming soon" contact panel.
import { computed, ref, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import RoomCard from '@/Designs/A/Components/RoomCard.vue';
import Field from '@/Designs/A/Components/Field.vue';
import Alert from '@/Designs/A/Components/Alert.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useSite } from '@/composables/useSite';
import { img } from '@/Designs/A/lib/media';
import { effectivePrice } from '@/Designs/A/lib/rooms';
import { useCopy } from '@/Designs/A/lib/copy';

const props = defineProps({
    rooms: { type: Array, default: () => [] },
    selectedRoomId: Number,
    bookingDefaults: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const page = usePage();
const { ml } = useLocale();
const { onlineBooking, comingSoon } = useOnlineBooking();
const site = useSite();
const copy = useCopy();

const t = computed(() => ({
    hotelName: ml({ en: 'Aleksandar Palace Hotel', mk: 'Хотел Александар Палас', sr: 'Hotel Aleksandar Palace', tr: 'Aleksandar Palace Otel', sq: 'Hoteli Aleksandar Palace' }),
    requestReservation: ml({ en: 'Request a reservation', mk: 'Барање за резервација', sr: 'Zahtev za rezervaciju', tr: 'Rezervasyon talebi', sq: 'Kërkesë për rezervim' }),
    heroSubtitle: ml({ en: 'We will review your request and reply as soon as possible.', mk: 'Ќе го разгледаме вашето барање и ќе одговориме што е можно поскоро.', sr: 'Razmotrićemo vaš zahtev i odgovoriti u najkraćem mogućem roku.', tr: 'Talebinizi inceleyip en kısa sürede yanıt vereceğiz.', sq: 'Do ta shqyrtojmë kërkesën tuaj dhe do të përgjigjemi sa më shpejt të jetë e mundur.' }),
    yourStay: ml({ en: 'Your stay', mk: 'Вашиот престој', sr: 'Vaš boravak', tr: 'Konaklamanız', sq: 'Qëndrimi juaj' }),
    perNight: ml({ en: 'per night', mk: 'по ноќ', sr: 'po noći', tr: 'gecelik', sq: 'për natë' }),
    nights: ml({ en: 'Nights', mk: 'Ноќевања', sr: 'Noćenja', tr: 'Gece', sq: 'Netë' }),
    ratePerNight: ml({ en: 'Rate per night', mk: 'Цена по ноќ', sr: 'Cena po noći', tr: 'Gecelik ücret', sq: 'Çmimi për natë' }),
    estimatedTotal: ml({ en: 'Estimated total', mk: 'Проценет вкупен износ', sr: 'Procenjeni ukupan iznos', tr: 'Tahmini toplam', sq: 'Totali i vlerësuar' }),
    reservationNote: ml({ en: 'Your reservation is not confirmed until you receive a confirmation email from our team.', mk: 'Вашата резервација не е потврдена додека не добиете потврда по е-пошта од нашиот тим.', sr: 'Vaša rezervacija nije potvrđena dok ne dobijete potvrdu putem e-pošte od našeg tima.', tr: 'Ekibimizden bir onay e-postası alana kadar rezervasyonunuz onaylanmış sayılmaz.', sq: 'Rezervimi juaj nuk konfirmohet derisa të merrni një email konfirmimi nga ekipi ynë.' }),
    reservationDetails: ml({ en: 'Reservation details', mk: 'Детали за резервација', sr: 'Detalji rezervacije', tr: 'Rezervasyon detayları', sq: 'Detajet e rezervimit' }),
    planYourStay: ml({ en: 'Plan your stay', mk: 'Планирајте го вашиот престој', sr: 'Isplanirajte svoj boravak', tr: 'Konaklamanızı planlayın', sq: 'Planifikoni qëndrimin tuaj' }),
    guestDetails: ml({ en: 'Guest details', mk: 'Податоци за гостинот', sr: 'Podaci o gostu', tr: 'Misafir bilgileri', sq: 'Të dhënat e mysafirit' }),
    roomOrSuite: ml({ en: 'Room or suite', mk: 'Соба или апартман', sr: 'Soba ili apartman', tr: 'Oda veya süit', sq: 'Dhomë ose suitë' }),
    selectRoom: ml({ en: 'Select a room or suite', mk: 'Изберете соба или апартман', sr: 'Izaberite sobu ili apartman', tr: 'Bir oda veya süit seçin', sq: 'Zgjidhni një dhomë ose suitë' }),
    adults: ml({ en: 'Adults', mk: 'Возрасни', sr: 'Odrasli', tr: 'Yetişkinler', sq: 'Të rritur' }),
    children: ml({ en: 'Children', mk: 'Деца', sr: 'Deca', tr: 'Çocuklar', sq: 'Fëmijë' }),
    firstName: ml({ en: 'First name', mk: 'Име', sr: 'Ime', tr: 'Ad', sq: 'Emri' }),
    lastName: ml({ en: 'Last name', mk: 'Презиме', sr: 'Prezime', tr: 'Soyad', sq: 'Mbiemri' }),
    email: ml({ en: 'Email address', mk: 'Е-пошта', sr: 'E-adresa', tr: 'E-posta adresi', sq: 'Adresa e emailit' }),
    phone: ml({ en: 'Phone number', mk: 'Телефон', sr: 'Broj telefona', tr: 'Telefon numarası', sq: 'Numri i telefonit' }),
    passportId: ml({ en: 'Passport / ID number', mk: 'Пасош / број на лична карта', sr: 'Pasoš / broj lične karte', tr: 'Pasaport / Kimlik numarası', sq: 'Pasaportë / Numri i letërnjoftimit' }),
    specialRequests: ml({ en: 'Special requests', mk: 'Посебни барања', sr: 'Posebni zahtevi', tr: 'Özel istekler', sq: 'Kërkesa të veçanta' }),
    optional: ml({ en: 'optional', mk: 'опционално', sr: 'opciono', tr: 'isteğe bağlı', sq: 'opsionale' }),
    specialRequestsPlaceholder: ml({ en: 'Arrival time, accessibility requirements or other requests', mk: 'Време на пристигнување, потреби за пристапност или други барања', sr: 'Vreme dolaska, zahtevi za pristupačnost ili druge napomene', tr: 'Varış saati, erişilebilirlik gereksinimleri veya diğer istekler', sq: 'Ora e mbërritjes, kërkesat për aksesueshmëri ose kërkesa të tjera' }),
    sendRequest: ml({ en: 'Send reservation request', mk: 'Испрати барање за резервација', sr: 'Pošalji zahtev za rezervaciju', tr: 'Rezervasyon talebi gönder', sq: 'Dërgo kërkesën për rezervim' }),
    sendingRequest: ml({ en: 'Sending request…', mk: 'Се испраќа барањето…', sr: 'Slanje zahteva…', tr: 'Talep gönderiliyor…', sq: 'Duke dërguar kërkesën…' }),
    backToRooms: ml({ en: 'Back to rooms', mk: 'Назад кон собите', sr: 'Nazad na sobe', tr: 'Odalara dön', sq: 'Kthehu te dhomat' }),
    requestOnItsWay: ml({ en: 'Your request is on its way', mk: 'Вашето барање е испратено', sr: 'Vaš zahtev je poslat', tr: 'Talebiniz iletildi', sq: 'Kërkesa juaj u dërgua' }),
    teamWillReview: ml({ en: 'Our reservations team will review the details and contact you as soon as possible.', mk: 'Нашиот тим за резервации ќе ги разгледа деталите и ќе ве контактира што е можно поскоро.', sr: 'Naš tim za rezervacije će pregledati detalje i kontaktirati vas u najkraćem roku.', tr: 'Rezervasyon ekibimiz detayları inceleyip en kısa sürede sizinle iletişime geçecektir.', sq: 'Ekipi ynë i rezervimeve do t’i shqyrtojë detajet dhe do t’ju kontaktojë sa më shpejt të jetë e mundur.' }),
    exploreRooms: ml({ en: 'Explore rooms & suites', mk: 'Разгледајте ги собите', sr: 'Istražite sobe i apartmane', tr: 'Odaları ve süitleri keşfedin', sq: 'Eksploroni dhomat dhe suitat' }),
    checkingAvailability: ml({ en: 'Checking availability…', mk: 'Проверка на достапност…', sr: 'Proverava se dostupnost…', tr: 'Müsaitlik kontrol ediliyor…', sq: 'Duke kontrolluar disponueshmërinë…' }),
    notAvailable: ml({ en: 'The selected room is not available for these dates. Please choose different dates or another room.', mk: 'Избраната соба не е достапна за овие датуми. Ве молиме изберете други датуми или друга соба.', sr: 'Izabrana soba nije dostupna za ove datume. Molimo izaberite druge datume ili drugu sobu.', tr: 'Seçilen oda bu tarihler için uygun değil. Lütfen başka tarihler veya başka bir oda seçin.', sq: 'Dhoma e zgjedhur nuk është e disponueshme për këto data. Ju lutemi zgjidhni data të tjera ose një dhomë tjetër.' }),
    roomsCount: ml({ en: 'Number of rooms', mk: 'Број на соби', sr: 'Broj soba', tr: 'Oda sayısı', sq: 'Numri i dhomave' }),
    totalRooms: ml({ en: 'Rooms', mk: 'Соби', sr: 'Sobe', tr: 'Odalar', sq: 'Dhomat' }),
    selectARoom: ml({ en: 'Choose a room to see the price of your stay.', mk: 'Изберете соба за да ја видите цената на престојот.', sr: 'Izaberite sobu da vidite cenu boravka.', tr: 'Konaklama fiyatını görmek için bir oda seçin.', sq: 'Zgjidhni një dhomë për të parë çmimin e qëndrimit.' }),
}));

const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    room_id: props.selectedRoomId || '',
    rooms_count: 1,
    name: '',
    last_name: '',
    email: '',
    phone: '',
    passport_id: '',
    check_in: props.bookingDefaults.check_in || '',
    check_out: props.bookingDefaults.check_out || '',
    adults: props.bookingDefaults.adults || 1,
    children: props.bookingDefaults.children || 0,
    special_requests: '',
});

const today = new Date().toISOString().split('T')[0];
const selectedRoom = computed(() => props.rooms.find((room) => room.id === Number(form.room_id)));
const maxGuests = computed(() => (selectedRoom.value?.max_guests || 10) * Math.max(1, form.rooms_count || 1));
const totalGuests = computed(() => (form.adults || 0) + (form.children || 0));
const guestsExceedMax = computed(() => selectedRoom.value && totalGuests.value > maxGuests.value);

// Availability (same endpoint and rules as classic)
const availabilityStatus = ref({ available: true, message: '', checking: false });
const checkAvailability = async () => {
    if (!form.room_id || !form.check_in || !form.check_out) {
        availabilityStatus.value = { available: true, message: '', checking: false };
        return;
    }
    availabilityStatus.value.checking = true;
    const started = Date.now();
    const wait = async () => {
        const elapsed = Date.now() - started;
        if (elapsed < 600) await new Promise((resolve) => setTimeout(resolve, 600 - elapsed));
    };
    try {
        const response = await fetch(`/api/rooms/${form.room_id}/availability?check_in=${form.check_in}&check_out=${form.check_out}&rooms_count=${form.rooms_count || 1}`);
        const data = await response.json();
        await wait();
        availabilityStatus.value = { ...data, checking: false };
    } catch {
        await wait();
        availabilityStatus.value = { available: false, message: ml({ en: 'Error checking availability', mk: 'Грешка при проверка на достапност', sr: 'Greška prilikom provere dostupnosti', tr: 'Müsaitlik kontrol edilirken hata oluştu', sq: 'Gabim gjatë kontrollimit të disponueshmërisë' }), checking: false };
    }
};
watch([() => form.room_id, () => form.check_in, () => form.check_out, () => form.rooms_count], checkAvailability, { immediate: true });
const roomNotAvailable = computed(() => !availabilityStatus.value.available && !availabilityStatus.value.checking);

const nights = computed(() => {
    if (!form.check_in || !form.check_out) return 0;
    const diff = Math.round((new Date(`${form.check_out}T00:00:00`) - new Date(`${form.check_in}T00:00:00`)) / 86400000);
    return diff > 0 ? diff : 0;
});
const totalPrice = computed(() => (!selectedRoom.value || !nights.value ? 0 : effectivePrice(selectedRoom.value) * nights.value * Math.max(1, form.rooms_count || 1)));
const formatPrice = (price) => Number(price).toFixed(2);

const submit = () => form.post('/bookings', { preserveScroll: true });

const heroImage = computed(() => selectedRoom.value?.featured_image || 'img/about-us-modified.webp');
const hasErrors = computed(() => Object.keys(form.errors).length > 0);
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
            :image="heroImage"
            size="medium"
            :alt="selectedRoom?.name || t.hotelName"
            :label="t.hotelName"
            :title="onlineBooking ? t.requestReservation : comingSoon.title"
            :text="onlineBooking ? t.heroSubtitle : ''"
            :crumbs="[{ label: copy.reservations }]"
            :overlap="!onlineBooking || Boolean($page.props.flash?.success)"
        />

        <!-- Online booking off: contact panel -->
        <template v-if="!onlineBooking">
            <div class="a-overlap">
                <div class="a-container">
                    <div class="a-panel a-panel--center">
                        <p class="a-label a-label--ruled">{{ copy.reservations }}</p>
                        <h2 class="a-panel__title">{{ ml({ en: 'Reserve by phone or email', mk: 'Резервирајте по телефон или е-пошта', sr: 'Rezervišite telefonom ili e-poštom', tr: 'Telefon veya e-posta ile rezervasyon', sq: 'Rezervoni me telefon ose email' }) }}</h2>
                        <p class="a-panel__text">{{ comingSoon.text }}</p>
                        <div class="a-panel__contacts">
                            <a v-if="site.contact?.phone" :href="site.contact.phone_href"><Icon name="phone" :size="22" :stroke="1.2" />{{ site.contact.phone }}</a>
                            <a v-if="site.contact?.email" :href="`mailto:${site.contact.email}`"><Icon name="mail" :size="22" :stroke="1.2" />{{ site.contact.email }}</a>
                        </div>
                        <div class="a-actions">
                            <Button href="/contacts" variant="gold" arrow>{{ copy.sendEnquiry }}</Button>
                            <Button href="/rooms" variant="outline">{{ t.exploreRooms }}</Button>
                        </div>
                    </div>
                </div>
            </div>
            <section v-if="rooms.length" class="a-section a-bg-white">
                <div class="a-container">
                    <SectionHeading align="split" :label="ml({ en: 'Accommodation', mk: 'Сместување', sr: 'Smeštaj', tr: 'Konaklama', sq: 'Akomodimi' })" :title="ml({ en: 'Rooms & suites', mk: 'Соби и апартмани', sr: 'Sobe i apartmani', tr: 'Odalar ve süitler', sq: 'Dhoma dhe suita' })">
                        <template #actions><Button href="/rooms" variant="link" arrow>{{ t.exploreRooms }}</Button></template>
                    </SectionHeading>
                    <div class="a-grid-3">
                        <RoomCard v-for="room in rooms.slice(0, 3)" :key="room.id" :room="room" />
                    </div>
                </div>
            </section>
        </template>

        <!-- Request sent -->
        <div v-else-if="$page.props.flash?.success" class="a-overlap a-overlap--pad">
            <div class="a-container">
                <div class="a-panel a-panel--center" role="status">
                    <span class="a-success-mark"><Icon name="check" :size="34" :stroke="1.3" /></span>
                    <p class="a-label a-label--ruled">{{ t.hotelName }}</p>
                    <h2 class="a-panel__title">{{ t.requestOnItsWay }}</h2>
                    <p class="a-panel__text">{{ $page.props.flash.success }}</p>
                    <p class="a-panel__text" style="margin-top: 8px">{{ t.teamWillReview }}</p>
                    <div class="a-actions" style="margin-top: 36px">
                        <Button href="/rooms" variant="outline">{{ t.exploreRooms }}</Button>
                        <Button href="/" variant="link" arrow>{{ copy.home }}</Button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reservation form -->
        <section v-else class="a-section a-bg-ivory" style="padding-top: clamp(56px, 6vw, 96px)">
            <div class="a-container">
                <div class="a-split a-split--wide">
                    <div class="a-panel">
                        <p class="a-label">{{ t.reservationDetails }}</p>
                        <h2 class="a-h2">{{ t.planYourStay }}</h2>

                        <form style="margin-top: 40px" novalidate @submit.prevent="submit">
                            <Honeypot v-model="form.website" />
                            <Alert v-if="hasErrors" tone="error" style="margin-bottom: 28px">
                                {{ ml({ en: 'Please check the highlighted fields.', mk: 'Ве молиме проверете ги означените полиња.', sr: 'Molimo proverite označena polja.', tr: 'Lütfen işaretli alanları kontrol edin.', sq: 'Ju lutemi kontrolloni fushat e shënuara.' }) }}
                            </Alert>
                            <div class="a-form-grid">
                                <Field id="room_id" :label="t.roomOrSuite" :error="form.errors.room_id" full>
                                    <div class="a-select">
                                        <select id="room_id" v-model="form.room_id" required>
                                            <option value="" disabled>{{ t.selectRoom }}</option>
                                            <option v-for="room in rooms" :key="room.id" :value="room.id">{{ room.name }} — {{ copy.from }} €{{ formatPrice(effectivePrice(room)) }} / {{ copy.night }}</option>
                                        </select>
                                    </div>
                                </Field>
                                <Field id="check_in" :label="copy.checkIn" :error="form.errors.check_in">
                                    <input id="check_in" v-model="form.check_in" type="date" class="a-input" :min="today" required>
                                </Field>
                                <Field id="check_out" :label="copy.checkOut" :error="form.errors.check_out">
                                    <input id="check_out" v-model="form.check_out" type="date" class="a-input" :min="form.check_in || today" required>
                                </Field>
                            </div>
                            <div class="a-form-grid a-form-grid--3" style="margin-top: 24px">
                                <Field id="rooms_count" :label="t.roomsCount" :error="form.errors.rooms_count">
                                    <input id="rooms_count" v-model.number="form.rooms_count" type="number" min="1" max="100" class="a-input" required>
                                </Field>
                                <Field id="adults" :label="t.adults" :error="form.errors.adults">
                                    <input id="adults" v-model.number="form.adults" type="number" min="1" :max="maxGuests" class="a-input" required>
                                </Field>
                                <Field id="children" :label="t.children" :error="form.errors.children">
                                    <input id="children" v-model.number="form.children" type="number" min="0" :max="maxGuests - 1" class="a-input" required>
                                </Field>
                                <div class="a-field--full">
                                    <Alert v-if="roomNotAvailable" tone="error">{{ t.notAvailable }}</Alert>
                                    <Alert v-else-if="availabilityStatus.checking" tone="info">{{ t.checkingAvailability }}</Alert>
                                    <Alert v-else-if="guestsExceedMax" tone="warning">{{ ml({
                                        en: `The selected room can accommodate a maximum of ${maxGuests} guests. You have selected ${totalGuests} guests.`,
                                        mk: `Избраната соба може да прими најмногу ${maxGuests} гости. Избравте ${totalGuests} гости.`,
                                        sr: `Izabrana soba može da primi najviše ${maxGuests} gostiju. Izabrali ste ${totalGuests} gostiju.`,
                                        tr: `Seçilen oda en fazla ${maxGuests} misafir alabilir. ${totalGuests} misafir seçtiniz.`,
                                        sq: `Dhoma e zgjedhur mund të akomodojë deri në ${maxGuests} mysafirë. Keni zgjedhur ${totalGuests} mysafirë.`,
                                    }) }}</Alert>
                                </div>
                            </div>

                            <p class="a-label" style="margin-top: 40px">{{ t.guestDetails }}</p>
                            <div class="a-form-grid">
                                <Field id="name" :label="t.firstName" :error="form.errors.name">
                                    <input id="name" v-model="form.name" type="text" autocomplete="given-name" class="a-input" required>
                                </Field>
                                <Field id="last_name" :label="t.lastName" :error="form.errors.last_name">
                                    <input id="last_name" v-model="form.last_name" type="text" autocomplete="family-name" class="a-input" required>
                                </Field>
                                <Field id="email" :label="t.email" :error="form.errors.email">
                                    <input id="email" v-model="form.email" type="email" autocomplete="email" class="a-input" required>
                                </Field>
                                <Field id="phone" :label="t.phone" :error="form.errors.phone">
                                    <input id="phone" v-model="form.phone" type="tel" autocomplete="tel" class="a-input" required>
                                </Field>
                                <Field id="passport_id" :label="t.passportId" :error="form.errors.passport_id" full>
                                    <input id="passport_id" v-model="form.passport_id" type="text" autocomplete="off" class="a-input" required>
                                </Field>
                                <Field id="special_requests" :label="t.specialRequests" :optional="t.optional" :error="form.errors.special_requests" full>
                                    <textarea id="special_requests" v-model="form.special_requests" class="a-textarea" rows="4" :placeholder="t.specialRequestsPlaceholder"></textarea>
                                </Field>
                            </div>
                            <div class="a-form-foot">
                                <Button type="submit" variant="gold" size="lg" arrow :disabled="form.processing || guestsExceedMax || roomNotAvailable || availabilityStatus.checking">
                                    {{ form.processing ? t.sendingRequest : t.sendRequest }}
                                </Button>
                                <Button href="/rooms" variant="link">{{ t.backToRooms }}</Button>
                            </div>
                        </form>
                    </div>

                    <aside class="a-aside a-aside--sticky" :aria-label="t.yourStay">
                        <p class="a-label a-label--light">{{ t.yourStay }}</p>
                        <div v-if="selectedRoom" class="a-summary-room">
                            <div class="a-summary-room__img">
                                <img v-defer v-bind="img(selectedRoom.featured_image, '(min-width: 1024px) 34vw, 100vw')" :alt="selectedRoom.name" loading="lazy" decoding="async">
                            </div>
                            <h3 class="a-aside__title">{{ selectedRoom.name }}</h3>
                            <p class="a-price"><span class="a-price__from">{{ copy.from }}</span> <strong>€{{ formatPrice(effectivePrice(selectedRoom)) }}</strong> <span class="a-price__unit">{{ t.perNight }}</span></p>
                        </div>
                        <p v-else class="a-aside__note" style="margin-top: 0">{{ t.selectARoom }}</p>
                        <ul v-if="selectedRoom && nights > 0" class="a-aside__list">
                            <li><span>{{ t.totalRooms }}</span><strong>{{ form.rooms_count }}</strong></li>
                            <li><span>{{ t.nights }}</span><strong>{{ nights }}</strong></li>
                            <li><span>{{ t.ratePerNight }}</span><strong>€{{ formatPrice(effectivePrice(selectedRoom)) }}</strong></li>
                            <li class="is-total"><span>{{ t.estimatedTotal }}</span><strong>€{{ formatPrice(totalPrice) }}</strong></li>
                        </ul>
                        <p class="a-aside__note">{{ t.reservationNote }}</p>
                        <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="a-aside__phone"><Icon name="phone" :size="20" :stroke="1.3" />{{ site.contact.phone }}</a>
                    </aside>
                </div>
            </div>
        </section>
    </Layout>
</template>
