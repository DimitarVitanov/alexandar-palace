<script setup>
// Celebrations · full-screen hero (the banquet hall set for a wedding), a short statement, a full-bleed
// wall of celebrations (400px originals, never enlarged), what every wedding package includes in a
// framed card, three short promises and the enquiry form (POST /celebrations/contact, same fields and
// honeypot as classic).
import { ref, computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import PhotoStrip from '../Components/PhotoStrip.vue';
import Field from '../Components/Field.vue';
import Button from '../Components/Button.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';

defineProps({
    seo: { type: Object, default: () => ({}) },
});

const inertiaPage = usePage();
const heroImg = useHero();
const { t, ml, s, site } = useB();

// Enquiry: same route, fields and honeypot as classic
const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    name: '',
    email: '',
    phone: '',
    event_date: '',
    guests: '',
    event_type: '',
    message: '',
});
const sent = ref('');
const submit = () => {
    form.post('/celebrations/contact', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            sent.value = inertiaPage.props.flash?.success || t('celebrations.success_message');
            setTimeout(() => { sent.value = ''; }, 10000);
        },
    });
};
const err = (key) => form.errors[key] || '';

const eventTypes = [
    { value: 'wedding', labelKey: 'wedding' },
    { value: 'anniversary', labelKey: 'anniversary' },
    { value: 'birthday', labelKey: 'birthday' },
    { value: 'corporate', labelKey: 'corporate_event' },
    { value: 'other', labelKey: 'other' },
];

const copy = computed(() => ({
    heroLabel: ml({ en: 'Banquet hall', mk: 'Банкетна сала', sr: 'Banket sala', tr: 'Balo salonu', sq: 'Salla e banketeve' }),
    heroTitle: ml({ en: 'Weddings & Celebrations', mk: 'Свадби и прослави', sr: 'Venčanja i proslave', tr: 'Düğünler ve Kutlamalar', sq: 'Dasma dhe festime' }),
    heroText: ml({
        en: 'A banquet hall for up to 750 guests, prepared for your day.',
        mk: 'Банкетна сала за до 750 гости, подготвена за вашиот ден.',
        sr: 'Banket sala za do 750 gostiju, pripremljena za vaš dan.',
        tr: '750 misafire kadar, sizin gününüz için hazırlanan bir balo salonu.',
        sq: 'Një sallë banketesh për deri në 750 të ftuar, e përgatitur për ditën tuaj.',
    }),
    heroAlt: ml({ en: 'The banquet hall set for a wedding, with round tables and evening light', mk: 'Банкетната сала подготвена за свадба, со тркалезни маси и вечерно светло', sr: 'Banket sala postavljena za venčanje, sa okruglim stolovima i večernjim svetlom', tr: 'Yuvarlak masalar ve akşam ışığıyla düğüne hazırlanmış balo salonu', sq: 'Salla e banketeve e shtruar për një dasmë, me tryeza të rrumbullakëta dhe dritë mbrëmjeje' }),
    introLabel: ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' }),
    statement: [
        ml({ en: 'Celebrate', mk: 'Прославете', sr: 'Proslavite', tr: 'Şehir Parkı’nın yanında', sq: 'Festoni' }),
        ml({ en: 'beside the city park', mk: 'покрај Градскиот парк', sr: 'pored Gradskog parka', tr: 'kutlayın', sq: 'pranë Parkut të Qytetit' }),
    ],
    intro: ml({
        en: 'Weddings, anniversaries, birthdays and company events for up to 750 guests. Our events team plans the hall, the menu and the details with you.',
        mk: 'Свадби, годишнини, родендени и корпоративни настани за до 750 гости. Нашиот тим за настани заедно со вас ги планира салата, менито и деталите.',
        sr: 'Venčanja, godišnjice, rođendani i korporativni događaji za do 750 gostiju. Naš tim za događaje sa vama planira salu, meni i detalje.',
        tr: '750 misafire kadar düğünler, yıl dönümleri, doğum günleri ve şirket etkinlikleri. Etkinlik ekibimiz salonu, menüyü ve ayrıntıları sizinle birlikte planlar.',
        sq: 'Dasma, përvjetorë, ditëlindje dhe evente të kompanive për deri në 750 të ftuar. Ekipi ynë i eventeve planifikon me ju sallën, menynë dhe detajet.',
    }),
    includedLabel: ml({ en: 'Weddings', mk: 'Свадби', sr: 'Venčanja', tr: 'Düğünler', sq: 'Dasma' }),
    includedTitle: ml({ en: 'In every wedding package', mk: 'Во секој свадбен пакет', sr: 'U svakom svadbenom paketu', tr: 'Her düğün paketinde', sq: 'Në çdo paketë dasme' }),
    included: [
        ml({ en: 'Sparkling wine for the opening toast', mk: 'Пенливо вино за свечениот почеток', sr: 'Penušavo vino za svečanu zdravicu', tr: 'Açılış kadehi için köpüklü şarap', sq: 'Verë e gazuar për dollinë e hapjes' }),
        ml({ en: 'Flowers on the bride and groom’s table', mk: 'Цвеќе на масата на младенците', sr: 'Cveće na stolu mladenaca', tr: 'Gelin ve damadın masasında çiçekler', sq: 'Lule në tryezën e nuses dhe dhëndrit' }),
        ml({ en: 'The wedding cake', mk: 'Свадбена торта', sr: 'Svadbena torta', tr: 'Düğün pastası', sq: 'Torta e dasmës' }),
        ml({ en: 'Covers for every chair', mk: 'Навлаки за сите столови', sr: 'Navlake za sve stolice', tr: 'Tüm sandalyeler için örtüler', sq: 'Mbulesa për çdo karrige' }),
        ml({ en: 'Candles on every table', mk: 'Свеќи на секоја маса', sr: 'Sveće na svakom stolu', tr: 'Her masada mumlar', sq: 'Qirinj në çdo tryezë' }),
    ],
    includedText: ml({
        en: 'Whatever the size of the wedding, these are always part of the day.',
        mk: 'Без разлика колку е голема свадбата, ова секогаш е дел од денот.',
        sr: 'Bez obzira na veličinu svadbe, ovo je uvek deo tog dana.',
        tr: 'Düğün ne büyüklükte olursa olsun, bunlar her zaman günün bir parçasıdır.',
        sq: 'Sido që të jetë madhësia e dasmës, këto janë gjithmonë pjesë e ditës.',
    }),
    includedCard: ml({ en: 'Included', mk: 'Вклучено', sr: 'Uključeno', tr: 'Dahil', sq: 'Të përfshira' }),
    galleryLabel: ml({ en: 'Gallery', mk: 'Галерија', sr: 'Galerija', tr: 'Galeri', sq: 'Galeria' }),
    galleryTitle: ml({ en: 'Celebrations at the hotel', mk: 'Прослави во хотелот', sr: 'Proslave u hotelu', tr: 'Otelde kutlamalar', sq: 'Festime në hotel' }),
    photoAlt: ml({ en: 'Celebration at Alexandar Palace', mk: 'Прослава во Александар Палас', sr: 'Proslava u Alexandar Palace', tr: 'Alexandar Palace’ta kutlama', sq: 'Festim në Alexandar Palace' }),
    promisesLabel: ml({ en: 'With us', mk: 'Со нас', sr: 'Sa nama', tr: 'Bizimle', sq: 'Me ne' }),
    promisesTitle: ml({ en: 'Planned together, down to the details', mk: 'Заедно испланирано, до детали', sr: 'Zajedno isplanirano, do detalja', tr: 'Birlikte, en ince ayrıntısına kadar', sq: 'Planifikuar së bashku, deri në detaje' }),
    formLabel: ml({ en: 'Enquiries', mk: 'Барања', sr: 'Upiti', tr: 'Talepler', sq: 'Kërkesa' }),
    formTitle: t('celebrations.plan_your_event'),
    formText: ml({
        en: 'Tell us the date, the number of guests and the kind of celebration, and our events team will get back to you with availability and an offer.',
        mk: 'Кажете ни го датумот, бројот на гости и видот на прославата, а нашиот тим за настани ќе ви одговори со достапност и понуда.',
        sr: 'Recite nam datum, broj gostiju i vrstu proslave, a naš tim za događaje će vam odgovoriti sa dostupnošću i ponudom.',
        tr: 'Tarihi, misafir sayısını ve kutlamanın türünü bize bildirin; etkinlik ekibimiz müsaitlik ve bir teklifle size dönsün.',
        sq: 'Na tregoni datën, numrin e të ftuarve dhe llojin e festimit, dhe ekipi ynë i eventeve do t’ju përgjigjet me disponueshmërinë dhe një ofertë.',
    }),
    sales: ml({ en: 'Sales & events', mk: 'Продажба и настани', sr: 'Prodaja i događaji', tr: 'Satış ve etkinlikler', sq: 'Shitje dhe evente' }),
    optional: ml({ en: 'optional', mk: 'опционално', sr: 'opciono', tr: 'isteğe bağlı', sq: 'opsionale' }),
}));

const promises = computed(() => [
    {
        label: ml({ en: 'The hall', mk: 'Салата', sr: 'Sala', tr: 'Salon', sq: 'Salla' }),
        title: ml({ en: 'Space and light', mk: 'Простор и светло', sr: 'Prostor i svetlo', tr: 'Ferahlık ve ışık', sq: 'Hapësirë dhe dritë' }),
        text: ml({ en: 'A banquet hall and foyer for receptions, ceremonies and dinners of up to 750 guests.', mk: 'Банкетна сала и фоаје за коктели, церемонии и вечери до 750 гости.', sr: 'Banket sala i foaje za koktele, ceremonije i večere do 750 gostiju.', tr: '750 misafire kadar resepsiyon, tören ve akşam yemekleri için balo salonu ve fuaye.', sq: 'Një sallë banketesh dhe hollë për pritje, ceremoni dhe darka deri në 750 të ftuar.' }),
    },
    {
        label: ml({ en: 'The team', mk: 'Тимот', sr: 'Tim', tr: 'Ekip', sq: 'Ekipi' }),
        title: ml({ en: 'One team for the day', mk: 'Еден тим за целиот ден', sr: 'Jedan tim za ceo dan', tr: 'Gün boyunca tek ekip', sq: 'Një ekip për gjithë ditën' }),
        text: ml({ en: 'Our events staff prepare the hall and look after your guests from the first toast to the last dance.', mk: 'Нашиот тим ја подготвува салата и се грижи за вашите гости од првата здравица до последниот танц.', sr: 'Naš tim priprema salu i brine o vašim gostima od prve zdravice do poslednjeg plesa.', tr: 'Etkinlik ekibimiz salonu hazırlar ve ilk kadehten son dansa kadar misafirlerinizle ilgilenir.', sq: 'Stafi ynë i eventeve përgatit sallën dhe kujdeset për të ftuarit nga dollia e parë deri te vallja e fundit.' }),
    },
    {
        label: ml({ en: 'Your package', mk: 'Вашиот пакет', sr: 'Vaš paket', tr: 'Paketiniz', sq: 'Paketa juaj' }),
        title: ml({ en: 'Made to measure', mk: 'По ваша мерка', sr: 'Po vašoj meri', tr: 'Size özel', sq: 'Sipas masës suaj' }),
        text: ml({ en: 'Menus and packages put together around your plans and your budget.', mk: 'Менија и пакети составени според вашите планови и буџет.', sr: 'Meniji i paketi sastavljeni prema vašim planovima i budžetu.', tr: 'Planlarınıza ve bütçenize göre hazırlanan menüler ve paketler.', sq: 'Menu dhe paketa të përgatitura sipas planeve dhe buxhetit tuaj.' }),
    },
]);

const galleryImages = computed(() => [
    'img/celebrations/svadba-1-400x340.jpg',
    'img/celebrations/svadba4-pozadina-1-400x340.jpg',
    'img/celebrations/foajematicno4-400x340.jpg',
    'img/celebrations/svadba2-400x340.jpeg',
    'img/celebrations/foaje-400x340.jpg',
    'img/celebrations/svadba-3-400x340.jpeg',
    'img/celebrations/foajematicno5-400x340.jpg',
    'img/celebrations/IMG_9336-400x340.jpeg',
].map((src, i) => ({ src, alt: `${copy.value.photoAlt} ${i + 1}` })));
</script>

<template>
    <Layout
        :title="seo?.title || t('celebrations.page_title')" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
        hide-booking-section
    >
        <PageHero :image="heroImg(asset('img/celebrations/celebrations-banner.webp'))" :alt="copy.heroAlt"
                  :label="copy.heroLabel" :title="copy.heroTitle" :text="copy.heroText"
                  position="50% 55%" mobile-position="42% 50%">
            <Button href="#b-celebrations-form" native variant="sand">{{ s.sendEnquiry }}</Button>
        </PageHero>

        <!-- Statement -->
        <section class="b-intro" aria-labelledby="b-cel-intro">
            <div v-reveal class="b-container b-container--narrow b-stagger">
                <p class="b-label">{{ copy.introLabel }}</p>
                <h2 id="b-cel-intro" class="b-intro__statement" style="margin-top: 26px">
                    <span v-for="line in copy.statement" :key="line">{{ line }}</span>
                </h2>
                <span class="b-rule b-rule--center" aria-hidden="true" style="margin-block: 40px"></span>
                <p class="b-lead">{{ copy.intro }}</p>
            </div>
        </section>

        <!-- Gallery: a full-bleed wall of the celebration photos -->
        <section class="b-section b-section--top-0" aria-labelledby="b-cel-gallery">
            <div class="b-container" style="margin-bottom: clamp(36px, 4.4vw, 64px)">
                <SectionTitle id="b-cel-gallery" :label="copy.galleryLabel" :title="copy.galleryTitle" :rule="false" />
            </div>
            <PhotoStrip :label="copy.galleryTitle" :images="galleryImages" :width="400" :height="340" layout="wall" :columns="4" />
        </section>

        <!-- Wedding packages -->
        <section class="b-section b-section--coal" aria-labelledby="b-cel-included">
            <div class="b-container b-cel-package">
                <SectionTitle id="b-cel-included" :label="copy.includedLabel" :title="copy.includedTitle" :text="copy.includedText">
                    <div class="b-actions" style="margin-top: 36px">
                        <Button href="#b-celebrations-form" native>{{ s.sendEnquiry }}</Button>
                    </div>
                </SectionTitle>
                <div v-reveal="{ delay: 150 }" class="b-card-frame b-reveal">
                    <p class="b-label b-center" style="margin-bottom: 26px">{{ copy.includedCard }}</p>
                    <ul class="b-cel-list">
                        <li v-for="item in copy.included" :key="item">{{ item }}</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Promises -->
        <section class="b-section" aria-labelledby="b-cel-promises">
            <div class="b-container">
                <SectionTitle id="b-cel-promises" :label="copy.promisesLabel" :title="copy.promisesTitle" />
                <div v-reveal class="b-trio b-stagger" style="margin-top: clamp(40px, 5vw, 72px)">
                    <article v-for="item in promises" :key="item.label">
                        <p class="b-label">{{ item.label }}</p>
                        <h3 class="b-h3">{{ item.title }}</h3>
                        <p>{{ item.text }}</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Enquiry -->
        <section id="b-celebrations-form" class="b-section b-section--coal b-anchor" aria-labelledby="b-cel-form-title">
            <div class="b-container b-contact">
                <div>
                    <SectionTitle id="b-cel-form-title" :label="copy.formLabel" :title="copy.formTitle" :text="copy.formText" />
                    <dl v-reveal class="b-contact__list b-stagger" style="margin-top: 40px">
                        <div v-if="site.contact?.email_sales || site.contact?.email">
                            <dt class="b-label">{{ copy.sales }}</dt>
                            <dd><a :href="`mailto:${site.contact.email_sales || site.contact.email}`" class="b-underline">{{ site.contact.email_sales || site.contact.email }}</a></dd>
                        </div>
                        <div v-if="site.contact?.phone">
                            <dt class="b-label">{{ s.phone }}</dt>
                            <dd><a :href="site.contact.phone_href" class="b-contact__phone b-underline">{{ site.contact.phone }}</a></dd>
                        </div>
                    </dl>
                </div>

                <div v-reveal="{ delay: 150 }" class="b-reveal">
                    <p v-if="sent" class="b-note b-note--success" role="status" style="margin-bottom: 32px">{{ sent }}</p>
                    <form class="b-form b-form--2" novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <Field id="cel_name" :label="t('celebrations.your_name')" :error="err('name')" v-slot="f">
                            <input id="cel_name" v-model="form.name" type="text" class="b-input" autocomplete="name" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="cel_email" :label="t('celebrations.your_email')" :error="err('email')" v-slot="f">
                            <input id="cel_email" v-model="form.email" type="email" class="b-input" autocomplete="email" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="cel_phone" :label="t('celebrations.phone')" :optional="copy.optional" :error="err('phone')" v-slot="f">
                            <input id="cel_phone" v-model="form.phone" type="tel" class="b-input" autocomplete="tel" :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="cel_event_type" :label="t('celebrations.event_type')" :optional="copy.optional" :error="err('event_type')" v-slot="f">
                            <select id="cel_event_type" v-model="form.event_type" class="b-input" :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                <option value="">{{ t('celebrations.select_event_type') }}</option>
                                <option v-for="type in eventTypes" :key="type.value" :value="type.value">{{ t(`celebrations.${type.labelKey}`) }}</option>
                            </select>
                        </Field>
                        <Field id="cel_event_date" :label="t('celebrations.event_date')" :optional="copy.optional" :error="err('event_date')" v-slot="f">
                            <input id="cel_event_date" v-model="form.event_date" type="date" class="b-input" :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="cel_guests" :label="t('celebrations.number_of_guests')" :optional="copy.optional" :error="err('guests')" v-slot="f">
                            <input id="cel_guests" v-model="form.guests" type="number" min="1" max="750" inputmode="numeric" class="b-input" :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="cel_message" :label="t('celebrations.your_message')" :error="err('message')" span v-slot="f">
                            <textarea id="cel_message" v-model="form.message" class="b-input" rows="5" required :aria-invalid="f.invalid" :aria-describedby="f.errorId"></textarea>
                        </Field>
                        <div class="b-span-2" style="margin-top: 8px">
                            <Button type="submit" variant="sand" :disabled="form.processing">{{ form.processing ? t('celebrations.sending') : t('celebrations.send_inquiry') }}</Button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Celebrations (page-specific) */
.b-site .b-cel-package {
    display: grid;
    gap: 56px;
}
@media (min-width: 1024px) {
    .b-site .b-cel-package {
        grid-template-columns: minmax(0, 5fr) minmax(0, 6fr);
        gap: clamp(64px, 8vw, 140px);
        align-items: center;
    }
}
.b-site .b-cel-list {
    border-top: 1px solid var(--b-line);
}
.b-site .b-cel-list li {
    display: flex;
    align-items: baseline;
    gap: 18px;
    padding: 17px 0;
    border-bottom: 1px solid var(--b-line);
    font-size: 16.5px;
    line-height: 1.5;
    letter-spacing: 0.02em;
}
.b-site .b-cel-list li::before {
    content: '';
    flex: none;
    width: 14px;
    height: 1px;
    background: var(--b-sand);
    transform: translateY(-5px);
}
</style>
