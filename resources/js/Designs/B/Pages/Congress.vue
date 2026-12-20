<script setup>
// Congress centre · full-screen hero (the main hall), statement + capacities, the five hall layouts
// drawn in fine line, a strip of the halls (400px originals, never enlarged), a banquet chapter,
// the meeting rooms, the equipment list and the enquiry form (POST /congress/contact, same fields
// and honeypot as classic).
import { ref, computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import Chapter from '../Components/Chapter.vue';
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
const { t, ml, locale, s, site } = useB();

// Enquiry: same route, fields and honeypot as classic
const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    name: '',
    email: '',
    subject: '',
    message: '',
});
const sent = ref('');
const submit = () => {
    form.post('/congress/contact', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            sent.value = inertiaPage.props.flash?.success || copy.value.thanks;
            setTimeout(() => { sent.value = ''; }, 10000);
        },
    });
};
const err = (key) => form.errors[key] || '';

const num = (n) => (locale.value === 'en' ? n.toLocaleString('en-US') : n.toLocaleString('de-DE'));

const copy = computed(() => ({
    heroLabel: ml({ en: 'Meetings & conferences', mk: 'Состаноци и конференции', sr: 'Sastanci i konferencije', tr: 'Toplantılar ve konferanslar', sq: 'Mbledhje dhe konferenca' }),
    heroTitle: ml({ en: 'Congress Centre', mk: 'Конгресен центар', sr: 'Kongresni centar', tr: 'Kongre Merkezi', sq: 'Qendra e kongreseve' }),
    heroText: ml({
        en: 'Up to 1,500 people, a main hall that divides into four, and four meeting rooms.',
        mk: 'До 1.500 луѓе, главна сала што се дели на четири и четири сали за состаноци.',
        sr: 'Do 1.500 ljudi, glavna sala koja se deli na četiri i četiri sale za sastanke.',
        tr: '1.500 kişiye kadar, dörde bölünebilen ana salon ve dört toplantı odası.',
        sq: 'Deri në 1.500 persona, një sallë kryesore që ndahet në katër dhe katër salla mbledhjesh.',
    }),
    heroAlt: ml({ en: 'The congress hall set with rows of blue chairs', mk: 'Конгресната сала со редови сини столици', sr: 'Kongresna sala sa redovima plavih stolica', tr: 'Sıra sıra mavi sandalyelerle hazırlanmış kongre salonu', sq: 'Salla e kongreseve me rreshta karrigesh blu' }),
    introLabel: ml({ en: 'The congress centre', mk: 'Конгресниот центар', sr: 'Kongresni centar', tr: 'Kongre merkezi', sq: 'Qendra e kongreseve' }),
    statement: [
        ml({ en: 'Conferences, meetings', mk: 'Конференции, состаноци', sr: 'Konferencije, sastanci', tr: 'Konferanslar, toplantılar', sq: 'Konferenca, mbledhje' }),
        ml({ en: 'and banquets under one roof', mk: 'и банкети под еден покрив', sr: 'i banketi pod jednim krovom', tr: 've ziyafetler tek çatı altında', sq: 'dhe bankete nën një çati' }),
    ],
    intro: ml({
        en: 'The congress centre hosts business meetings, conferences and banquets, and every hall is set up to the plan you send us.',
        mk: 'Конгресниот центар е домаќин на деловни средби, конференции и банкети, а секоја сала се поставува според планот што ќе ни го испратите.',
        sr: 'Kongresni centar je domaćin poslovnih sastanaka, konferencija i banketa, a svaka sala se postavlja prema planu koji nam pošaljete.',
        tr: 'Kongre merkezi iş toplantılarına, konferanslara ve ziyafetlere ev sahipliği yapar; her salon bize gönderdiğiniz plana göre hazırlanır.',
        sq: 'Qendra e kongreseve pret takime biznesi, konferenca dhe bankete, dhe çdo sallë përgatitet sipas planit që na dërgoni.',
    }),
    setupsLabel: ml({ en: 'Layouts', mk: 'Распоред', sr: 'Raspored', tr: 'Düzenler', sq: 'Planimetria' }),
    setupsTitle: ml({ en: 'Set up your way', mk: 'Поставено по ваша мерка', sr: 'Postavljeno po vašoj meri', tr: 'Size göre düzenlenir', sq: 'E përgatitur sipas jush' }),
    setupsText: ml({
        en: 'The main hall divides into four halls, each arranged in the layout your event needs.',
        mk: 'Главната сала се дели на четири сали, секоја поставена во распоредот што му е потребен на вашиот настан.',
        sr: 'Glavna sala se deli na četiri sale, svaka postavljena u rasporedu koji je potreban vašem događaju.',
        tr: 'Ana salon dört salona bölünür; her biri etkinliğinizin gerektirdiği düzende hazırlanır.',
        sq: 'Salla kryesore ndahet në katër salla, secila e përgatitur sipas planimetrisë që i nevojitet eventit tuaj.',
    }),
    hallsLabel: ml({ en: 'The halls', mk: 'Салите', sr: 'Sale', tr: 'Salonlar', sq: 'Sallat' }),
    hallsTitle: ml({ en: 'Inside the congress centre', mk: 'Во конгресниот центар', sr: 'U kongresnom centru', tr: 'Kongre merkezinin içinden', sq: 'Brenda qendrës së kongreseve' }),
    hallAlt: ml({ en: 'Congress hall', mk: 'Конгресна сала', sr: 'Kongresna sala', tr: 'Kongre salonu', sq: 'Salla e kongreseve' }),
    banquetLabel: ml({ en: 'Banquets', mk: 'Банкети', sr: 'Banketi', tr: 'Ziyafetler', sq: 'Bankete' }),
    banquetTitle: ml({ en: 'Dinner for up to 750 guests', mk: 'Вечера за до 750 гости', sr: 'Večera za do 750 gostiju', tr: '750 misafire kadar akşam yemeği', sq: 'Darkë për deri në 750 të ftuar' }),
    banquetText: ml({
        en: 'Gala dinners, company celebrations and receptions after the last session.',
        mk: 'Свечени вечери, корпоративни прослави и коктели по последната сесија.',
        sr: 'Svečane večere, korporativne proslave i koktele posle poslednje sesije.',
        tr: 'Gala yemekleri, şirket kutlamaları ve son oturumun ardından resepsiyonlar.',
        sq: 'Darka gala, festime të kompanive dhe pritje pas seancës së fundit.',
    }),
    banquetAlt: ml({ en: 'The banquet hall set with round tables', mk: 'Банкетната сала со тркалезни маси', sr: 'Banket sala sa okruglim stolovima', tr: 'Yuvarlak masalarla hazırlanmış balo salonu', sq: 'Salla e banketeve me tryeza të rrumbullakëta' }),
    meetingLabel: ml({ en: 'Meeting rooms', mk: 'Сали за состаноци', sr: 'Sale za sastanke', tr: 'Toplantı odaları', sq: 'Salla mbledhjesh' }),
    meetingTitle: ml({ en: 'Four rooms for smaller meetings', mk: 'Четири сали за помали средби', sr: 'Četiri sale za manje sastanke', tr: 'Küçük toplantılar için dört oda', sq: 'Katër salla për takime më të vogla' }),
    meetingText: ml({
        en: 'For 10 to 60 people, each with modern audio-visual equipment and Wi‑Fi. Catering can be arranged.',
        mk: 'За 10 до 60 лица, секоја со модерна аудио-визуелна опрема и Wi‑Fi. Може да се организира и кетеринг.',
        sr: 'Za 10 do 60 osoba, svaka sa modernom audio-vizuelnom opremom i Wi‑Fi mrežom. Ketering se može organizovati.',
        tr: '10 ila 60 kişilik, her biri modern görsel-işitsel ekipman ve Wi‑Fi ile. İkram hizmeti ayarlanabilir.',
        sq: 'Për 10 deri në 60 persona, secila me pajisje moderne audio-vizuale dhe Wi‑Fi. Mund të organizohet edhe catering.',
    }),
    meetingAlt: ml({ en: 'Meeting room', mk: 'Сала за состаноци', sr: 'Sala za sastanke', tr: 'Toplantı odası', sq: 'Sallë mbledhjesh' }),
    equipmentLabel: ml({ en: 'Equipment', mk: 'Опрема', sr: 'Oprema', tr: 'Ekipman', sq: 'Pajisjet' }),
    equipmentTitle: ml({ en: 'Technical equipment on request', mk: 'Техничка опрема по барање', sr: 'Tehnička oprema na zahtev', tr: 'Talep üzerine teknik ekipman', sq: 'Pajisje teknike sipas kërkesës' }),
    formLabel: ml({ en: 'Enquiries', mk: 'Барања', sr: 'Upiti', tr: 'Talepler', sq: 'Kërkesa' }),
    formTitle: ml({ en: 'Tell us about your event', mk: 'Кажете ни за вашиот настан', sr: 'Recite nam o vašem događaju', tr: 'Bize etkinliğinizden bahsedin', sq: 'Na tregoni për eventin tuaj' }),
    formText: ml({
        en: 'Send us the date, the number of guests and the layout you have in mind, and our sales team will reply with availability and an offer.',
        mk: 'Испратете ни го датумот, бројот на гости и распоредот што го замислувате, а нашиот продажен тим ќе ви одговори со достапност и понуда.',
        sr: 'Pošaljite nam datum, broj gostiju i raspored koji zamišljate, a naš prodajni tim će vam odgovoriti sa dostupnošću i ponudom.',
        tr: 'Tarihi, misafir sayısını ve düşündüğünüz düzeni gönderin; satış ekibimiz müsaitlik ve bir teklifle size dönsün.',
        sq: 'Na dërgoni datën, numrin e të ftuarve dhe planimetrinë që keni në mend, dhe ekipi ynë i shitjeve do t’ju përgjigjet me disponueshmërinë dhe një ofertë.',
    }),
    sales: ml({ en: 'Sales & events', mk: 'Продажба и настани', sr: 'Prodaja i događaji', tr: 'Satış ve etkinlikler', sq: 'Shitje dhe evente' }),
    thanks: ml({
        en: 'Thank you for your enquiry. We will get back to you as soon as possible.',
        mk: 'Ви благодариме за вашето барање. Ќе ве контактираме во најкраток можен рок.',
        sr: 'Hvala na upitu. Javićemo vam se u najkraćem mogućem roku.',
        tr: 'Talebiniz için teşekkür ederiz. En kısa sürede size dönüş yapacağız.',
        sq: 'Faleminderit për kërkesën. Do t’ju kontaktojmë sa më shpejt.',
    }),
}));

const facts = computed(() => [
    { value: num(1500), label: ml({ en: 'Guests at a conference', mk: 'Гости на конференција', sr: 'Gostiju na konferenciji', tr: 'Konferans misafiri', sq: 'Të ftuar në konferencë' }) },
    { value: '750', label: ml({ en: 'Guests at a banquet', mk: 'Гости на банкет', sr: 'Gostiju na banketu', tr: 'Ziyafet misafiri', sq: 'Të ftuar në banket' }) },
    { value: '4', label: ml({ en: 'Halls from the main hall', mk: 'Сали од главната сала', sr: 'Sale od glavne sale', tr: 'Ana salondan dört salon', sq: 'Salla nga salla kryesore' }) },
    { value: '10–60', label: ml({ en: 'People per meeting room', mk: 'Лица во сала за состаноци', sr: 'Osoba po sali za sastanke', tr: 'Toplantı odası başına kişi', sq: 'Persona për sallë mbledhjesh' }) },
]);

// Hall layouts (fine-line plans; same five as classic)
const setups = computed(() => [
    { key: 'cinema', name: ml({ en: 'Theatre', mk: 'Кино', sr: 'Bioskop', tr: 'Tiyatro', sq: 'Kinema' }) },
    { key: 'banquet', name: ml({ en: 'Banquet', mk: 'Банкет', sr: 'Banket', tr: 'Ziyafet', sq: 'Banket' }) },
    { key: 'classroom', name: ml({ en: 'Classroom', mk: 'Училница', sr: 'Učionica', tr: 'Sınıf düzeni', sq: 'Klasë' }) },
    { key: 'ushape', name: ml({ en: 'U-shape', mk: 'У-форма', sr: 'U-oblik', tr: 'U düzeni', sq: 'Formë U' }) },
    { key: 'reception', name: ml({ en: 'Reception', mk: 'Коктел', sr: 'Koktel', tr: 'Kokteyl', sq: 'Koktej' }) },
]);

const hallImages = computed(() => [
    'img/congress/Kongresnasala1-400x300.jpg',
    'img/congress/Kongresnasala4-400x300.jpg',
    'img/congress/Cinema-stylee-300-n-400x300.jpg',
    'img/congress/PFZ_0395pp-400x300.jpg',
    'img/congress/kongress.centar-gallery-5-400x300.jpg',
    'img/congress/kongress.centar-gallery-6-400x300.jpg',
    'img/congress/Kongresnisali123-pozadina-2-400x300.jpg',
    'img/congress/4c393ec8-81ca-48ec-ae86-9d7952352265-400x300.jpg',
].map((src, i) => ({ src, alt: `${copy.value.hallAlt} ${i + 1}` })));

const meetingImages = ['img/congress-rooms/DSC_2972-400x400.jpg', 'img/congress-rooms/DSC_3352-400x400.jpg', 'img/congress-rooms/DSC_7644-400x400.jpg'];

// Same equipment list as classic, in each language
const equipmentData = {
    en: ['Infrared simultaneous translation system', 'Receivers', 'Microphones in conference system', 'Wireless microphones', 'Computers', 'Computers with internet connection', 'Analog telephone line/internet', 'Photocopy machines', 'Wireless internet', 'LCD projectors', 'Telephone / Fax', 'Screens', 'Audio recording', 'Flip charts', 'Audio equipment', 'Piano'],
    mk: ['Систем за симултан превод со инфрацрвена технологија', 'Приемници', 'Микрофони во конференциски систем', 'Безжични микрофони', 'Компјутери', 'Компјутери со интернет конекција', 'Аналогна телефонска линија/интернет', 'Фотокопир апарати', 'Безжичен интернет', 'LCD проектори', 'Телефон / Факс', 'Екрани', 'Аудио снимање', 'Флип чарт табли', 'Аудио опрема', 'Пијано'],
    sr: ['Sistem za simultano prevođenje sa infracrvenom tehnologijom', 'Prijemnici', 'Mikrofoni u konferencijskom sistemu', 'Bežični mikrofoni', 'Računari', 'Računari sa internet konekcijom', 'Analogna telefonska linija/internet', 'Fotokopir aparati', 'Bežični internet', 'LCD projektori', 'Telefon / Faks', 'Ekrani', 'Audio snimanje', 'Flip chart table', 'Audio oprema', 'Klavir'],
    tr: ['Kızılötesi simultane çeviri sistemi', 'Alıcılar', 'Konferans sistemi mikrofonları', 'Kablosuz mikrofonlar', 'Bilgisayarlar', 'İnternet bağlantılı bilgisayarlar', 'Analog telefon hattı/internet', 'Fotokopi makineleri', 'Kablosuz internet', 'LCD projektörler', 'Telefon / Faks', 'Ekranlar', 'Ses kaydı', 'Flip şart tahtaları', 'Ses ekipmanı', 'Piyano'],
    sq: ['Sistem përkthimi simultan me teknologji infra të kuqe', 'Marrës', 'Mikrofona në sistemin e konferencës', 'Mikrofona pa tel', 'Kompjuterë', 'Kompjuterë me lidhje interneti', 'Linjë telefonike analoge/internet', 'Makina fotokopjimi', 'Internet pa tel', 'Projektorë LCD', 'Telefon / Faks', 'Ekrane', 'Regjistrim audio', 'Tabela flip chart', 'Pajisje audio', 'Piano'],
};
const equipment = computed(() => equipmentData[locale.value] || equipmentData.en);
</script>

<template>
    <Layout
        :title="seo?.title || t('congress.hero_title')" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
        hide-booking-section
    >
        <PageHero class="b-cong-hero" :image="heroImg(asset('img/library/congress-hall.webp'))" :alt="copy.heroAlt"
                  :label="copy.heroLabel" :title="copy.heroTitle" :text="copy.heroText"
                  position="50% 60%" mobile-position="46% 50%">
            <Button href="#b-congress-form" native variant="sand">{{ s.sendEnquiry }}</Button>
        </PageHero>

        <!-- Statement + capacities -->
        <section class="b-section" aria-labelledby="b-congress-intro">
            <div class="b-container">
                <div v-reveal class="b-cong-intro b-stagger">
                    <p class="b-label">{{ copy.introLabel }}</p>
                    <h2 id="b-congress-intro" class="b-intro__statement">
                        <span v-for="line in copy.statement" :key="line">{{ line }}</span>
                    </h2>
                    <span class="b-rule b-rule--center" aria-hidden="true"></span>
                    <p class="b-lead">{{ copy.intro }}</p>
                </div>
                <dl v-reveal class="b-facts b-facts--4 b-facts--num b-stagger b-cong-facts">
                    <div v-for="fact in facts" :key="fact.label">
                        <dt>{{ fact.label }}</dt>
                        <dd>{{ fact.value }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- Layouts -->
        <section class="b-section b-section--coal" aria-labelledby="b-congress-setups">
            <div class="b-container">
                <SectionTitle id="b-congress-setups" :label="copy.setupsLabel" :title="copy.setupsTitle" :text="copy.setupsText" align="center" />
                <ul v-reveal class="b-setups b-stagger">
                    <li v-for="setup in setups" :key="setup.key" class="b-setup">
                        <svg class="b-setup__plan" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
                            <template v-if="setup.key === 'cinema'">
                                <line x1="22" y1="16" x2="98" y2="16" />
                                <template v-for="row in 4" :key="`r${row}`">
                                    <circle v-for="col in 6" :key="`c${row}-${col}`" :cx="22 + (col - 1) * 15.2" :cy="36 + (row - 1) * 18" r="3.2" />
                                </template>
                            </template>
                            <template v-else-if="setup.key === 'banquet'">
                                <circle cx="60" cy="60" r="22" />
                                <circle v-for="a in 8" :key="a" :cx="60 + 34 * Math.cos((a * Math.PI) / 4)" :cy="60 + 34 * Math.sin((a * Math.PI) / 4)" r="3.6" />
                            </template>
                            <template v-else-if="setup.key === 'classroom'">
                                <line x1="22" y1="16" x2="98" y2="16" />
                                <template v-for="row in 3" :key="`t${row}`">
                                    <rect x="20" :y="30 + (row - 1) * 28" width="34" height="8" />
                                    <rect x="66" :y="30 + (row - 1) * 28" width="34" height="8" />
                                    <circle v-for="col in 4" :key="`s${row}-${col}`" :cx="[28, 46, 74, 92][col - 1]" :cy="46 + (row - 1) * 28" r="3" />
                                </template>
                            </template>
                            <template v-else-if="setup.key === 'ushape'">
                                <path d="M32 24 V84 H88 V24" />
                                <path d="M40 24 V76 H80 V24" />
                                <circle v-for="y in [32, 46, 60, 74]" :key="`l${y}`" cx="22" :cy="y" r="3" />
                                <circle v-for="y in [32, 46, 60, 74]" :key="`r${y}`" cx="98" :cy="y" r="3" />
                                <circle v-for="x in [46, 60, 74]" :key="`b${x}`" :cx="x" cy="96" r="3" />
                            </template>
                            <template v-else>
                                <circle v-for="(p, i) in [[30, 34], [62, 26], [92, 40], [44, 66], [78, 72], [30, 96], [62, 94], [94, 98]]" :key="i" :cx="p[0]" :cy="p[1]" r="7" />
                            </template>
                        </svg>
                        <h3 class="b-setup__name">{{ setup.name }}</h3>
                    </li>
                </ul>
            </div>
        </section>

        <!-- The halls -->
        <section class="b-section" aria-labelledby="b-congress-halls">
            <div class="b-container" style="margin-bottom: clamp(36px, 4.4vw, 64px)">
                <SectionTitle id="b-congress-halls" :label="copy.hallsLabel" :title="copy.hallsTitle" :rule="false" />
            </div>
            <PhotoStrip :label="copy.hallsTitle" :images="hallImages" :width="400" :height="300" layout="wall" :columns="4" />
        </section>

        <Chapter image="img/celebrations/celebrations-banner.webp" :alt="copy.banquetAlt" :label="copy.banquetLabel"
                 :title="copy.banquetTitle" :text="copy.banquetText" align="center"
                 :links="[{ href: '/celebrations', label: t('nav.celebrations') }]" position="50% 55%" mobile-position="50% 50%" />

        <!-- Meeting rooms -->
        <section class="b-section" aria-labelledby="b-congress-meeting">
            <div class="b-container">
                <div class="b-cong-meeting">
                    <SectionTitle id="b-congress-meeting" :label="copy.meetingLabel" :title="copy.meetingTitle" :rule="false" />
                    <p v-reveal class="b-lead b-reveal">{{ copy.meetingText }}</p>
                </div>
                <div class="b-cong-meeting__photos">
                    <figure v-for="(src, i) in meetingImages" :key="src" v-reveal="{ delay: i * 140 }" class="b-frame b-clip">
                        <img v-defer :src="asset(src)" :alt="`${copy.meetingAlt} ${i + 1}`" width="400" height="400" loading="lazy" decoding="async">
                    </figure>
                </div>
            </div>
        </section>

        <!-- Equipment -->
        <section class="b-section b-section--coal" aria-labelledby="b-congress-equipment">
            <div class="b-container">
                <SectionTitle id="b-congress-equipment" :label="copy.equipmentLabel" :title="copy.equipmentTitle" />
                <ul v-reveal class="b-amenities b-stagger b-cong-equipment">
                    <li v-for="item in equipment" :key="item">{{ item }}</li>
                </ul>
            </div>
        </section>

        <!-- Enquiry -->
        <section id="b-congress-form" class="b-section b-anchor" aria-labelledby="b-congress-form-title">
            <div class="b-container b-contact">
                <div>
                    <SectionTitle id="b-congress-form-title" :label="copy.formLabel" :title="copy.formTitle" :text="copy.formText" />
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
                        <Field id="congress_name" :label="t('congress.your_name')" :error="err('name')" v-slot="f">
                            <input id="congress_name" v-model="form.name" type="text" class="b-input" autocomplete="name" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="congress_email" :label="t('congress.your_email')" :error="err('email')" v-slot="f">
                            <input id="congress_email" v-model="form.email" type="email" class="b-input" autocomplete="email" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="congress_subject" :label="t('congress.subject')" :error="err('subject')" span v-slot="f">
                            <input id="congress_subject" v-model="form.subject" type="text" class="b-input" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="congress_message" :label="t('congress.your_message')" :error="err('message')" span v-slot="f">
                            <textarea id="congress_message" v-model="form.message" class="b-input" rows="5" required :aria-invalid="f.invalid" :aria-describedby="f.errorId"></textarea>
                        </Field>
                        <div class="b-span-2" style="margin-top: 8px">
                            <Button type="submit" variant="sand" :disabled="form.processing">{{ form.processing ? t('congress.sending') : t('congress.send_inquiry') }}</Button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Congress centre (page-specific) */
.b-site .b-cong-intro {
    max-width: 860px;
    margin: 0 auto clamp(64px, 8vw, 112px);
    text-align: center;
}
.b-site .b-cong-intro .b-intro__statement {
    margin-top: 24px;
}
.b-site .b-cong-intro .b-rule {
    margin-block: 36px;
}
.b-site .b-cong-intro .b-lead {
    max-width: 620px;
    margin-inline: auto;
}

/* Hall layouts: five fine-line plans */
.b-site .b-setups {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    margin-top: clamp(48px, 6vw, 88px);
    border-top: 1px solid var(--b-line);
}
.b-site .b-setup {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 22px;
    padding: 36px 12px 34px;
    border-bottom: 1px solid var(--b-line);
    color: var(--b-sand);
    transition: color var(--b-t1) var(--b-ease);
}
.b-site .b-setup:nth-child(odd) {
    border-right: 1px solid var(--b-line);
}
.b-site .b-setup:last-child {
    grid-column: 1 / -1;
    border-right: 0;
}
.b-site .b-setup__plan {
    width: 96px;
    height: 96px;
    overflow: visible;
    transition: transform var(--b-t3) var(--b-ease);
}
.b-site .b-setup:hover .b-setup__plan {
    transform: scale(1.06);
}
.b-site .b-setup__name {
    font-size: 11.5px;
    font-weight: 450;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--b-ink);
}
@media (min-width: 900px) {
    .b-site .b-setups {
        grid-template-columns: repeat(5, minmax(0, 1fr));
        border-bottom: 1px solid var(--b-line);
    }
    .b-site .b-setup,
    .b-site .b-setup:nth-child(odd) {
        border-bottom: 0;
        border-right: 1px solid var(--b-line);
        padding: 52px 16px 46px;
    }
    .b-site .b-setup:last-child {
        grid-column: auto;
        border-right: 0;
    }
    .b-site .b-setup__plan {
        width: 116px;
        height: 116px;
    }
}

/* Meeting rooms: title and text side by side, then the three photos at (at most) their own 400px */
.b-site .b-cong-meeting {
    display: grid;
    gap: 24px;
    margin-bottom: clamp(40px, 5vw, 72px);
}
@media (min-width: 1024px) {
    .b-site .b-cong-meeting {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: clamp(48px, 6vw, 112px);
        align-items: end;
    }
}
.b-site .b-cong-meeting__photos {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 400px));
    justify-content: space-between;
    gap: 12px;
}
.b-site .b-cong-meeting__photos .b-frame {
    aspect-ratio: 1;
}
@media (max-width: 599px) {
    .b-site .b-cong-meeting__photos {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .b-site .b-cong-meeting__photos .b-frame:nth-child(3) {
        grid-column: 1 / -1;
        aspect-ratio: 3 / 2;
    }
}

/* Equipment: four even columns on desktop */
@media (min-width: 1024px) {
    .b-site .b-cong-equipment {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

/* Hero: a deeper centre shade, the rows of chairs are busy behind the text */
.b-site .b-cong-hero .b-hero__shade {
    background:
        radial-gradient(ellipse 52% 40% at 50% 50%, rgba(12, 11, 10, 0.5) 0%, rgba(12, 11, 10, 0) 100%),
        linear-gradient(180deg, rgba(12, 11, 10, 0.5) 0%, rgba(12, 11, 10, 0.1) 26%, rgba(12, 11, 10, 0.22) 58%, rgba(12, 11, 10, 0.85) 100%),
        rgba(12, 11, 10, 0.22);
}
</style>
