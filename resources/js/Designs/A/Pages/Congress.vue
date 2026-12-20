<script setup>
// Design A · Congress Center. Same props as classic Congress (CongressController@index) and
// the same enquiry form: POST /congress/contact with website (honeypot), name, email, subject, message.
import { ref, computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import KeyFacts from '@/Designs/A/Components/KeyFacts.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import VenueGallery from '@/Designs/A/Components/VenueGallery.vue';
import EnquirySection from '@/Designs/A/Components/EnquirySection.vue';
import Field from '@/Designs/A/Components/Field.vue';
import Alert from '@/Designs/A/Components/Alert.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { PHOTOS } from '@/Designs/A/lib/photos';
import { img, asset } from '@/Designs/A/lib/media';
import { useCopy, formatNumber } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

defineProps({
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml, locale } = useLocale();
const inertiaPage = usePage();
const copy = useCopy();
const num = (n) => formatNumber(n, locale.value);

// config/designs.php → heroes.a.Congress
const HERO = PHOTOS.congress.path;
const ENQUIRY = 'a-congress-enquiry';

// Enquiry form (same route and fields as classic)
const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    name: '',
    email: '',
    subject: '',
    message: '',
});
const showSuccess = ref(false);
const successMessage = ref('');
const submit = () => {
    form.post('/congress/contact', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            showSuccess.value = true;
            successMessage.value = inertiaPage.props.flash?.success || ml({
                en: 'Thank you for your inquiry! We will get back to you as soon as possible.',
                mk: 'Ви благодариме за вашето прашање! Ќе ве контактираме во најкраток можен рок.',
                sr: 'Hvala vam na upitu! Kontaktiraćemo vas u najkraćem mogućem roku.',
                tr: 'Talebiniz için teşekkür ederiz! En kısa sürede size geri döneceğiz.',
                sq: 'Faleminderit për pyetjen tuaj! Do t’ju kontaktojmë sa më shpejt të jetë e mundur.',
            });
            setTimeout(() => { showSuccess.value = false; }, 10000);
        },
    });
};
const hasErrors = computed(() => Object.keys(form.errors).length > 0);

const facts = computed(() => [
    { icon: 'congress', label: ml({ en: 'Conferences', mk: 'Конференции', sr: 'Konferencije', tr: 'Konferanslar', sq: 'Konferenca' }), value: ml({ en: `Up to ${num(1500)}`, mk: `До ${num(1500)}`, sr: `Do ${num(1500)}`, tr: `${num(1500)} kişiye kadar`, sq: `Deri në ${num(1500)}` }) },
    { icon: 'dining', label: ml({ en: 'Banquets', mk: 'Банкети', sr: 'Banketi', tr: 'Ziyafetler', sq: 'Banketa' }), value: ml({ en: 'Up to 750', mk: 'До 750', sr: 'Do 750', tr: '750 kişiye kadar', sq: 'Deri në 750' }) },
    { icon: 'area', label: ml({ en: 'Main hall', mk: 'Главна сала', sr: 'Glavna sala', tr: 'Ana salon', sq: 'Salla kryesore' }), value: ml({ en: 'Divides into 4', mk: 'Се дели на 4', sr: 'Deli se na 4', tr: '4’e bölünür', sq: 'Ndahet në 4' }) },
    { icon: 'guests', label: ml({ en: 'Meeting rooms', mk: 'Сали за состаноци', sr: 'Sale za sastanke', tr: 'Toplantı odaları', sq: 'Salla mbledhjesh' }), value: ml({ en: '4 · 10–60 people', mk: '4 · 10–60 лица', sr: '4 · 10–60 osoba', tr: '4 · 10–60 kişi', sq: '4 · 10–60 veta' }) },
]);

// Hall setups (classic: cinema, banquette, classroom, U style, reception) as line diagrams
const setups = computed(() => [
    { key: 'cinema', name: ml({ en: 'Cinema', mk: 'Кино', sr: 'Bioskop', tr: 'Sinema', sq: 'Kinema' }), text: ml({ en: 'Rows of chairs facing the stage', mk: 'Редови столици свртени кон сцената', sr: 'Redovi stolica okrenuti ka bini', tr: 'Sahneye dönük sandalye sıraları', sq: 'Rreshta karrigesh përballë skenës' }) },
    { key: 'banquet', name: ml({ en: 'Banquet', mk: 'Банкет', sr: 'Banket', tr: 'Ziyafet', sq: 'Banket' }), text: ml({ en: 'Round tables for dinners and galas', mk: 'Тркалезни маси за вечери и гала настани', sr: 'Okrugli stolovi za večere i gala događaje', tr: 'Akşam yemekleri ve galalar için yuvarlak masalar', sq: 'Tavolina të rrumbullakëta për darka dhe gala' }) },
    { key: 'classroom', name: ml({ en: 'Classroom', mk: 'Училница', sr: 'Učionica', tr: 'Sınıf', sq: 'Klasë' }), text: ml({ en: 'Rows of tables for working sessions', mk: 'Редови маси за работни сесии', sr: 'Redovi stolova za radne sesije', tr: 'Çalışma oturumları için sıra masalar', sq: 'Rreshta tavolinash për seanca pune' }) },
    { key: 'ushape', name: ml({ en: 'U-shape', mk: 'У-форма', sr: 'U-oblik', tr: 'U düzeni', sq: 'Formë U' }), text: ml({ en: 'Tables in a U for discussion', mk: 'Маси во форма на У за дискусија', sr: 'Stolovi u obliku slova U za diskusiju', tr: 'Tartışma için U düzeninde masalar', sq: 'Tavolina në formë U për diskutim' }) },
    { key: 'reception', name: ml({ en: 'Reception', mk: 'Прием', sr: 'Prijem', tr: 'Resepsiyon', sq: 'Pritje' }), text: ml({ en: 'Standing format with high tables', mk: 'Стоечки формат со високи маси', sr: 'Format na stojećim mestima sa visokim stolovima', tr: 'Yüksek masalarla ayakta format', sq: 'Format në këmbë me tavolina të larta' }) },
]);

// Diagram geometry (viewBox 0 0 120 104)
const cinemaSeats = [];
for (const y of [30, 43, 56, 69, 82]) for (const x of [20, 32, 44, 76, 88, 100]) cinemaSeats.push([x, y]);
const banquetTables = [[34, 32], [86, 32], [34, 78], [86, 78]];
const ring = (cx, cy, r, n) => Array.from({ length: n }, (_, i) => [cx + r * Math.cos((i / n) * 2 * Math.PI), cy + r * Math.sin((i / n) * 2 * Math.PI)]);
const banquetChairs = banquetTables.flatMap(([x, y]) => ring(x, y, 17.5, 8));
const classroomRows = [28, 54, 80];
const receptionTables = [[24, 30], [60, 22], [96, 30], [40, 56], [80, 56], [24, 84], [96, 84]];

const capacities = computed(() => [
    {
        space: ml({ en: 'Congress hall', mk: 'Конгресна сала', sr: 'Kongresna sala', tr: 'Kongre salonu', sq: 'Salla e kongreseve' }),
        format: ml({ en: 'Conferences & congresses', mk: 'Конференции и конгреси', sr: 'Konferencije i kongresi', tr: 'Konferans ve kongreler', sq: 'Konferenca dhe kongrese' }),
        capacity: ml({ en: `Up to ${num(1500)} guests`, mk: `До ${num(1500)} гости`, sr: `Do ${num(1500)} gostiju`, tr: `${num(1500)} kişiye kadar`, sq: `Deri në ${num(1500)} të ftuar` }),
        note: ml({ en: 'The main hall divides into four halls', mk: 'Главната сала се дели на четири сали', sr: 'Glavna sala se deli na četiri sale', tr: 'Ana salon dört salona bölünür', sq: 'Salla kryesore ndahet në katër salla' }),
    },
    {
        space: ml({ en: 'Congress hall', mk: 'Конгресна сала', sr: 'Kongresna sala', tr: 'Kongre salonu', sq: 'Salla e kongreseve' }),
        format: ml({ en: 'Banquets & gala dinners', mk: 'Банкети и гала вечери', sr: 'Banketi i gala večere', tr: 'Ziyafet ve gala yemekleri', sq: 'Banketa dhe darka gala' }),
        capacity: ml({ en: 'Up to 750 guests', mk: 'До 750 гости', sr: 'Do 750 gostiju', tr: '750 kişiye kadar', sq: 'Deri në 750 të ftuar' }),
        note: ml({ en: 'Setup arranged to your request', mk: 'Распоред по ваше барање', sr: 'Raspored po vašem zahtevu', tr: 'Düzen isteğinize göre hazırlanır', sq: 'Rregullimi sipas kërkesës suaj' }),
    },
    {
        space: ml({ en: 'Meeting rooms (4)', mk: 'Сали за состаноци (4)', sr: 'Sale za sastanke (4)', tr: 'Toplantı odaları (4)', sq: 'Salla mbledhjesh (4)' }),
        format: ml({ en: 'Business meetings', mk: 'Деловни средби', sr: 'Poslovni sastanci', tr: 'İş toplantıları', sq: 'Takime pune' }),
        capacity: ml({ en: '10 to 60 people', mk: 'Од 10 до 60 лица', sr: 'Od 10 do 60 osoba', tr: '10 ila 60 kişi', sq: 'Nga 10 deri në 60 veta' }),
        note: ml({ en: 'Each equipped for business meetings', mk: 'Секоја опремена за деловни средби', sr: 'Svaka opremljena za poslovne sastanke', tr: 'Her biri iş toplantıları için donatılmış', sq: 'Secila e pajisur për takime pune' }),
    },
]);

const GALLERY = [
    'congress/Kongresnasala1-400x300.jpg',
    'congress/Kongresnasala4-400x300.jpg',
    'congress/Cinema-stylee-300-n-400x300.jpg',
    'congress/PFZ_0395pp-400x300.jpg',
    'congress/kongress.centar-gallery-5-400x300.jpg',
    'congress/kongress.centar-gallery-6-400x300.jpg',
    'congress/Kongresnisali123-pozadina-2-400x300.jpg',
    'congress/4c393ec8-81ca-48ec-ae86-9d7952352265-400x300.jpg',
];
const gallery = computed(() => GALLERY.map((file, i) => ({
    path: `img/${file}`,
    width: 400,
    height: 300,
    alt: ml({ en: `Congress Center · ${i + 1}`, mk: `Конгресен центар · ${i + 1}`, sr: `Kongresni centar · ${i + 1}`, tr: `Kongre Merkezi · ${i + 1}`, sq: `Qendra e Kongreseve · ${i + 1}` }),
})));

const ROOMS = ['congress-rooms/DSC_7644-400x400.jpg', 'congress-rooms/DSC_2972-400x400.jpg', 'congress-rooms/DSC_3352-400x400.jpg'];
const roomAlt = (i) => ml({ en: `Meeting room · ${i + 1}`, mk: `Сала за состаноци · ${i + 1}`, sr: `Sala za sastanke · ${i + 1}`, tr: `Toplantı odası · ${i + 1}`, sq: `Sallë mbledhjesh · ${i + 1}` });

// Additional equipment (classic list)
const EQUIPMENT = {
    en: ['Infrared simultaneous interpretation system', 'Receivers', 'Conference-system microphones', 'Wireless microphones', 'Computers', 'Computers with internet connection', 'Analog telephone line / internet', 'Photocopiers', 'Wireless internet', 'LCD projectors', 'Telephone / fax', 'Screens', 'Audio recording', 'Flip charts', 'Audio equipment', 'Piano'],
    mk: ['Систем за симултан превод со инфрацрвена технологија', 'Приемници', 'Микрофони во конференциски систем', 'Безжични микрофони', 'Компјутери', 'Компјутери со интернет конекција', 'Аналогна телефонска линија / интернет', 'Фотокопир апарати', 'Безжичен интернет', 'LCD проектори', 'Телефон / факс', 'Екрани', 'Аудио снимање', 'Флип чарт табли', 'Аудио опрема', 'Пијано'],
    sr: ['Sistem za simultano prevođenje sa infracrvenom tehnologijom', 'Prijemnici', 'Mikrofoni u konferencijskom sistemu', 'Bežični mikrofoni', 'Računari', 'Računari sa internet konekcijom', 'Analogna telefonska linija / internet', 'Fotokopir aparati', 'Bežični internet', 'LCD projektori', 'Telefon / faks', 'Ekrani', 'Audio snimanje', 'Flip chart table', 'Audio oprema', 'Klavir'],
    tr: ['Kızılötesi simultane çeviri sistemi', 'Alıcılar', 'Konferans sistemi mikrofonları', 'Kablosuz mikrofonlar', 'Bilgisayarlar', 'İnternet bağlantılı bilgisayarlar', 'Analog telefon hattı / internet', 'Fotokopi makineleri', 'Kablosuz internet', 'LCD projektörler', 'Telefon / faks', 'Ekranlar', 'Ses kaydı', 'Flip chart', 'Ses ekipmanı', 'Piyano'],
    sq: ['Sistem përkthimi simultan me teknologji infra të kuqe', 'Marrës', 'Mikrofona në sistemin e konferencës', 'Mikrofona pa tel', 'Kompjuterë', 'Kompjuterë me lidhje interneti', 'Linjë telefonike analoge / internet', 'Makina fotokopjimi', 'Internet pa tel', 'Projektorë LCD', 'Telefon / faks', 'Ekrane', 'Regjistrim audio', 'Tabela flip chart', 'Pajisje audio', 'Piano'],
};
const equipment = computed(() => EQUIPMENT[locale.value] || EQUIPMENT.en);
</script>

<template>
    <Layout
        :title="seo?.title || t('congress.hero_title')"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
        hide-booking-section
    >
        <PageHero
            :image="HERO"
            position="50% 60%"
            :alt="ml(PHOTOS.congress.alt)"
            :label="ml({ en: 'Meetings & events', mk: 'Состаноци и настани', sr: 'Sastanci i događaji', tr: 'Toplantılar ve etkinlikler', sq: 'Takime dhe evente' })"
            :title="ml({ en: 'Congress Center', mk: 'Конгресен центар', sr: 'Kongresni centar', tr: 'Kongre Merkezi', sq: 'Qendra e Kongreseve' })"
            :text="ml({ en: `A main hall for up to ${num(1500)} guests that divides into four, and four meeting rooms for 10 to 60 people.`, mk: `Главна сала за до ${num(1500)} гости што се дели на четири и четири сали за состаноци за 10 до 60 лица.`, sr: `Glavna sala za do ${num(1500)} gostiju koja se deli na četiri i četiri sale za sastanke za 10 do 60 osoba.`, tr: `Dörde bölünebilen ${num(1500)} kişilik ana salon ve 10 ila 60 kişilik dört toplantı odası.`, sq: `Një sallë kryesore për deri në ${num(1500)} të ftuar që ndahet në katër, dhe katër salla mbledhjesh për 10 deri në 60 veta.` })"
            :crumbs="[{ label: ml({ en: 'Congress Center', mk: 'Конгресен центар', sr: 'Kongresni centar', tr: 'Kongre Merkezi', sq: 'Qendra e Kongreseve' }) }]"
        />

        <KeyFacts :items="facts" :label="ml({ en: 'Capacities', mk: 'Капацитети', sr: 'Kapaciteti', tr: 'Kapasiteler', sq: 'Kapacitetet' })">
            <Button :href="`#${ENQUIRY}`" variant="gold" size="sm" arrow>{{ copy.sendEnquiry }}</Button>
        </KeyFacts>

        <!-- Intro -->
        <section class="a-section a-section--after-overlap a-bg-white" aria-labelledby="a-cg-intro-title">
            <div class="a-container">
                <div class="a-split a-cg-intro">
                    <div v-reveal>
                        <p class="a-label">{{ ml({ en: 'The congress center', mk: 'Конгресниот центар', sr: 'Kongresni centar', tr: 'Kongre merkezi', sq: 'Qendra e kongreseve' }) }}</p>
                        <h2 id="a-cg-intro-title" class="a-h2">{{ ml({ en: 'Conferences, congresses and gala dinners', mk: 'Конференции, конгреси и свечени вечери', sr: 'Konferencije, kongresi i svečane večere', tr: 'Konferanslar, kongreler ve gala yemekleri', sq: 'Konferenca, kongrese dhe darka gala' }) }}</h2>
                        <span class="a-rule a-rule--gold" style="margin: 30px 0" aria-hidden="true"></span>
                        <p class="a-lead">{{ ml({
                            en: `The congress center hosts business meetings, conferences, congresses and banquets, from a small seminar to an event for ${num(1500)} guests.`,
                            mk: `Конгресниот центар е домаќин на деловни средби, конференции, конгреси и банкети, од мал семинар до настан за ${num(1500)} гости.`,
                            sr: `Kongresni centar je domaćin poslovnih sastanaka, konferencija, kongresa i banketa, od malog seminara do događaja za ${num(1500)} gostiju.`,
                            tr: `Kongre merkezi; iş toplantılarına, konferanslara, kongrelere ve ziyafetlere, küçük bir seminerden ${num(1500)} kişilik bir etkinliğe kadar ev sahipliği yapar.`,
                            sq: `Qendra e kongreseve pret takime pune, konferenca, kongrese dhe banketa, nga një seminar i vogël deri te një event për ${num(1500)} të ftuar.`,
                        }) }}</p>
                        <p class="a-text" style="margin-top: 18px">{{ ml({
                            en: 'Depending on the event, the main hall divides into four separate halls, and each setup is arranged to your request.',
                            mk: 'Во зависност од настанот, главната сала се дели на четири посебни сали, а секој распоред се подготвува по ваше барање.',
                            sr: 'U zavisnosti od događaja, glavna sala se deli na četiri zasebne sale, a svaki raspored se priprema po vašem zahtevu.',
                            tr: 'Etkinliğe göre ana salon dört ayrı salona bölünür ve her düzen isteğinize göre hazırlanır.',
                            sq: 'Në varësi të eventit, salla kryesore ndahet në katër salla të veçanta dhe çdo rregullim përgatitet sipas kërkesës suaj.',
                        }) }}</p>
                        <div class="a-actions" style="margin-top: 40px">
                            <Button :href="`#${ENQUIRY}`" variant="outline" arrow>{{ copy.sendEnquiry }}</Button>
                            <Button href="/celebrations" variant="link">{{ ml({ en: 'Weddings & celebrations', mk: 'Свадби и прослави', sr: 'Venčanja i proslave', tr: 'Düğünler ve kutlamalar', sq: 'Dasma dhe festime' }) }}</Button>
                        </div>
                    </div>
                    <div class="a-duo" v-reveal="2">
                        <div class="a-duo__large">
                            <img v-defer v-bind="img('img/celebrations/celebrations-banner.webp', '(min-width: 1024px) 44vw, 82vw')" :alt="ml({ en: 'The congress hall set for a gala dinner', mk: 'Конгресната сала подготвена за свечена вечера', sr: 'Kongresna sala pripremljena za svečanu večeru', tr: 'Gala yemeği için hazırlanmış kongre salonu', sq: 'Salla e kongreseve e përgatitur për një darkë gala' })" width="1920" height="1080" loading="lazy" decoding="async" style="object-position: 38% 50%">
                        </div>
                        <div class="a-duo__small a-cg-intro__small">
                            <img v-defer :src="asset('img/congress/PFZ_0395pp-400x300.jpg')" :alt="ml({ en: 'Round tables set in the hall', mk: 'Тркалезни маси поставени во салата', sr: 'Okrugli stolovi postavljeni u sali', tr: 'Salonda kurulmuş yuvarlak masalar', sq: 'Tavolina të rrumbullakëta të vendosura në sallë' })" width="400" height="300" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Setups & capacities -->
        <section class="a-section a-bg-navy a-cg-setups" aria-labelledby="a-cg-setups-title">
            <div class="a-container">
                <SectionHeading
                    align="split"
                    tone="light"
                    :label="ml({ en: 'Hall setups', mk: 'Распоред на салата', sr: 'Raspored sale', tr: 'Salon düzenleri', sq: 'Rregullimi i sallës' })"
                    :text="ml({ en: 'Choose the setup that suits your program; our team prepares the hall to your request.', mk: 'Изберете го распоредот што одговара на вашата програма; нашиот тим ја подготвува салата по ваше барање.', sr: 'Izaberite raspored koji odgovara vašem programu; naš tim priprema salu po vašem zahtevu.', tr: 'Programınıza uygun düzeni seçin; ekibimiz salonu isteğinize göre hazırlar.', sq: 'Zgjidhni rregullimin që i përshtatet programit tuaj; ekipi ynë e përgatit sallën sipas kërkesës suaj.' })"
                >
                    <template #title><span id="a-cg-setups-title">{{ ml({ en: 'Arranged for your event', mk: 'Подготвено за вашиот настан', sr: 'Pripremljeno za vaš događaj', tr: 'Etkinliğinize göre düzenlenir', sq: 'E rregulluar për eventin tuaj' }) }}</span></template>
                </SectionHeading>

                <ul class="a-setups">
                    <li v-for="(s, i) in setups" :key="s.key" class="a-setup" v-reveal="i">
                        <svg class="a-setup__plan" viewBox="0 0 120 104" fill="none" aria-hidden="true">
                            <template v-if="s.key === 'cinema'">
                                <rect x="22" y="8" width="76" height="6" rx="1" class="a-setup__stage" />
                                <circle v-for="([x, y], k) in cinemaSeats" :key="k" :cx="x" :cy="y" r="3.4" class="a-setup__seat" />
                            </template>
                            <template v-else-if="s.key === 'banquet'">
                                <circle v-for="([x, y], k) in banquetTables" :key="`t${k}`" :cx="x" :cy="y" r="10.5" class="a-setup__table" />
                                <circle v-for="([x, y], k) in banquetChairs" :key="`c${k}`" :cx="x" :cy="y" r="2.8" class="a-setup__seat" />
                            </template>
                            <template v-else-if="s.key === 'classroom'">
                                <rect x="22" y="6" width="76" height="6" rx="1" class="a-setup__stage" />
                                <template v-for="y in classroomRows" :key="y">
                                    <rect x="14" :y="y" width="40" height="7" rx="1" class="a-setup__table" />
                                    <rect x="66" :y="y" width="40" height="7" rx="1" class="a-setup__table" />
                                    <circle v-for="x in [22, 34, 46, 74, 86, 98]" :key="x" :cx="x" :cy="y + 14" r="3" class="a-setup__seat" />
                                </template>
                            </template>
                            <template v-else-if="s.key === 'ushape'">
                                <rect x="36" y="6" width="48" height="6" rx="1" class="a-setup__stage" />
                                <path d="M28 24 H36 V76 H84 V24 H92 V84 H28 Z" class="a-setup__table" />
                                <circle v-for="y in [32, 46, 60, 74]" :key="`l${y}`" cx="19" :cy="y" r="3" class="a-setup__seat" />
                                <circle v-for="y in [32, 46, 60, 74]" :key="`r${y}`" cx="101" :cy="y" r="3" class="a-setup__seat" />
                                <circle v-for="x in [40, 54, 66, 80]" :key="`b${x}`" :cx="x" cy="93" r="3" class="a-setup__seat" />
                            </template>
                            <template v-else>
                                <circle v-for="([x, y], k) in receptionTables" :key="k" :cx="x" :cy="y" r="6.5" class="a-setup__table" />
                                <circle v-for="([x, y], k) in receptionTables" :key="`d${k}`" :cx="x" :cy="y" r="1.6" class="a-setup__seat" />
                                <rect x="40" y="80" width="40" height="8" rx="1" class="a-setup__stage" />
                            </template>
                        </svg>
                        <h3 class="a-setup__name">{{ s.name }}</h3>
                        <p class="a-setup__text">{{ s.text }}</p>
                    </li>
                </ul>

                <div class="a-capacity" v-reveal>
                    <h3 class="a-capacity__title">{{ ml({ en: 'Capacities at a glance', mk: 'Капацитети накратко', sr: 'Kapaciteti ukratko', tr: 'Bir bakışta kapasiteler', sq: 'Kapacitetet me një vështrim' }) }}</h3>
                    <table class="a-capacity__table">
                        <thead>
                            <tr>
                                <th scope="col">{{ ml({ en: 'Space', mk: 'Простор', sr: 'Prostor', tr: 'Alan', sq: 'Hapësira' }) }}</th>
                                <th scope="col">{{ ml({ en: 'Format', mk: 'Формат', sr: 'Format', tr: 'Format', sq: 'Formati' }) }}</th>
                                <th scope="col">{{ ml({ en: 'Capacity', mk: 'Капацитет', sr: 'Kapacitet', tr: 'Kapasite', sq: 'Kapaciteti' }) }}</th>
                                <th scope="col">{{ ml({ en: 'Details', mk: 'Детали', sr: 'Detalji', tr: 'Ayrıntılar', sq: 'Detaje' }) }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(row, i) in capacities" :key="i">
                                <th scope="row">{{ row.space }}</th>
                                <td>{{ row.format }}</td>
                                <td class="a-capacity__num">{{ row.capacity }}</td>
                                <td>{{ row.note }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Gallery -->
        <section class="a-section a-bg-white" aria-labelledby="a-cg-gallery-title">
            <div class="a-container">
                <SectionHeading
                    align="split"
                    :label="t('nav.gallery')"
                    :text="ml({ en: 'Congresses, gala dinners and receptions in the main hall.', mk: 'Конгреси, свечени вечери и приеми во главната сала.', sr: 'Kongresi, svečane večere i prijemi u glavnoj sali.', tr: 'Ana salonda kongreler, gala yemekleri ve resepsiyonlar.', sq: 'Kongrese, darka gala dhe pritje në sallën kryesore.' })"
                >
                    <template #title><span id="a-cg-gallery-title">{{ ml({ en: 'Events at the congress center', mk: 'Настани во конгресниот центар', sr: 'Događaji u kongresnom centru', tr: 'Kongre merkezinden etkinlikler', sq: 'Evente në qendrën e kongreseve' }) }}</span></template>
                </SectionHeading>
                <VenueGallery :photos="gallery" :columns="4" />
            </div>
        </section>

        <!-- Meeting rooms -->
        <section class="a-section a-bg-ivory" aria-labelledby="a-cg-rooms-title">
            <div class="a-container">
                <div class="a-split a-split--even a-cg-rooms">
                    <div v-reveal>
                        <p class="a-label">{{ ml({ en: 'Business meetings', mk: 'Деловни средби', sr: 'Poslovni sastanci', tr: 'İş toplantıları', sq: 'Takime pune' }) }}</p>
                        <h2 id="a-cg-rooms-title" class="a-h2">{{ ml({ en: 'Four meeting rooms', mk: 'Четири сали за состаноци', sr: 'Četiri sale za sastanke', tr: 'Dört toplantı odası', sq: 'Katër salla mbledhjesh' }) }}</h2>
                        <p class="a-lead" style="margin-top: 26px">{{ ml({
                            en: 'For smaller groups, four meeting rooms seat from 10 to 60 people. Each is equipped for business meetings and arranged to your requirements.',
                            mk: 'За помали групи, четирите сали за состаноци примаат од 10 до 60 лица. Секоја е опремена за деловни средби и се уредува според вашите барања.',
                            sr: 'Za manje grupe, četiri sale za sastanke primaju od 10 do 60 osoba. Svaka je opremljena za poslovne sastanke i uređuje se prema vašim zahtevima.',
                            tr: 'Daha küçük gruplar için dört toplantı odası 10 ila 60 kişi alır. Her biri iş toplantıları için donatılmıştır ve isteklerinize göre düzenlenir.',
                            sq: 'Për grupe më të vogla, katër sallat e mbledhjeve presin nga 10 deri në 60 veta. Secila është e pajisur për takime pune dhe rregullohet sipas kërkesave tuaja.',
                        }) }}</p>
                        <ul class="a-cg-checks">
                            <li><Icon name="guests" :size="22" :stroke="1.2" />{{ t('congress.capacity_10_60') }}</li>
                            <li><Icon name="tv" :size="22" :stroke="1.2" />{{ t('congress.modern_av') }}</li>
                            <li><Icon name="wifi" :size="22" :stroke="1.2" />{{ t('congress.high_speed_wifi') }}</li>
                            <li><Icon name="dining" :size="22" :stroke="1.2" />{{ t('congress.catering_available') }}</li>
                        </ul>
                    </div>
                    <div class="a-cg-rooms__photos" v-reveal="2">
                        <figure v-for="(file, i) in ROOMS" :key="file" class="a-cg-rooms__tile" :class="{ 'is-main': i === 0 }">
                            <img v-defer :src="asset(`img/${file}`)" :alt="roomAlt(i)" width="400" height="400" loading="lazy" decoding="async">
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        <!-- Equipment -->
        <section class="a-section a-section--tight a-bg-white" aria-labelledby="a-cg-eq-title">
            <div class="a-container">
                <SectionHeading
                    align="split"
                    size="md"
                    :label="ml({ en: 'Technical equipment', mk: 'Техничка опрема', sr: 'Tehnička oprema', tr: 'Teknik ekipman', sq: 'Pajisje teknike' })"
                    :text="ml({ en: 'Available for your event, from simultaneous interpretation to a piano.', mk: 'На располагање за вашиот настан, од симултан превод до пијано.', sr: 'Na raspolaganju za vaš događaj, od simultanog prevođenja do klavira.', tr: 'Simultane çeviriden piyanoya kadar etkinliğiniz için hazır.', sq: 'Në dispozicion për eventin tuaj, nga përkthimi simultan deri te pianoja.' })"
                >
                    <template #title><span id="a-cg-eq-title">{{ ml({ en: 'Additional equipment', mk: 'Дополнителна опрема', sr: 'Dodatna oprema', tr: 'Ek ekipman', sq: 'Pajisje shtesë' }) }}</span></template>
                </SectionHeading>
                <ul class="a-amenities a-cg-equipment">
                    <li v-for="(item, i) in equipment" :key="i" v-reveal="i % 4"><Icon name="check" :size="18" :stroke="1.5" />{{ item }}</li>
                </ul>
            </div>
        </section>

        <!-- Enquiry -->
        <EnquirySection
            :id="ENQUIRY"
            :label="ml({ en: 'Enquiries', mk: 'Барања', sr: 'Upiti', tr: 'Talepler', sq: 'Kërkesa' })"
            :title="ml({ en: 'Plan your event with us', mk: 'Планирајте го настанот со нас', sr: 'Isplanirajte događaj sa nama', tr: 'Etkinliğinizi bizimle planlayın', sq: 'Planifikoni eventin me ne' })"
            :text="ml({ en: 'Tell us about your event and our sales team will reply as soon as possible.', mk: 'Кажете ни повеќе за вашиот настан и нашиот продажен тим ќе ви одговори што е можно поскоро.', sr: 'Recite nam nešto o svom događaju i naš prodajni tim će vam odgovoriti u najkraćem roku.', tr: 'Bize etkinliğinizden bahsedin, satış ekibimiz en kısa sürede size dönüş yapsın.', sq: 'Na tregoni për eventin tuaj dhe ekipi ynë i shitjeve do t’ju përgjigjet sa më shpejt.' })"
        >
            <h3 class="a-h3">{{ ml({ en: 'Request information', mk: 'Побарајте информации', sr: 'Zatražite informacije', tr: 'Bilgi isteyin', sq: 'Kërkoni informacion' }) }}</h3>
            <Alert v-if="showSuccess" tone="success">{{ successMessage }}</Alert>
            <Alert v-if="hasErrors" tone="error">
                <template v-for="(error, key) in form.errors" :key="key">{{ error }}<br></template>
            </Alert>
            <form @submit.prevent="submit">
                <Honeypot v-model="form.website" />
                <div class="a-form-grid">
                    <Field id="a-cg-name" :label="t('congress.your_name')" :error="form.errors.name">
                        <input id="a-cg-name" v-model="form.name" class="a-input" type="text" autocomplete="name" required>
                    </Field>
                    <Field id="a-cg-email" :label="t('congress.your_email')" :error="form.errors.email">
                        <input id="a-cg-email" v-model="form.email" class="a-input" type="email" autocomplete="email" required>
                    </Field>
                    <Field id="a-cg-subject" :label="t('congress.subject')" :error="form.errors.subject" full>
                        <input id="a-cg-subject" v-model="form.subject" class="a-input" type="text" required>
                    </Field>
                    <Field id="a-cg-message" :label="t('congress.your_message')" :error="form.errors.message" full>
                        <textarea id="a-cg-message" v-model="form.message" class="a-textarea" rows="6" required></textarea>
                    </Field>
                </div>
                <div class="a-form-foot">
                    <Button type="submit" variant="gold" size="lg" arrow :disabled="form.processing">{{ form.processing ? t('congress.sending') : t('congress.send_inquiry') }}</Button>
                </div>
            </form>
        </EnquirySection>
    </Layout>
</template>

<style>
/* Congress · intro: the small photo is a 400×300 original, never shown larger */
.a-cg-intro__small { max-width: 300px; aspect-ratio: 4 / 3; }

/* Congress · hall setups (gold line diagrams on navy) */
.a-setups {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;
}
@media (min-width: 720px) { .a-setups { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (min-width: 1100px) { .a-setups { grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 16px; } }
.a-setup {
    position: relative;
    padding: clamp(24px, 2.6vw, 36px) clamp(16px, 2vw, 24px) clamp(26px, 2.6vw, 34px);
    border: 1px solid rgba(179, 147, 97, 0.28);
    background: rgba(255, 255, 255, 0.025);
    text-align: center;
    transition: border-color 0.5s var(--a-ease), background 0.5s var(--a-ease);
}
.a-setup:hover { border-color: rgba(179, 147, 97, 0.75); background: rgba(255, 255, 255, 0.05); }
.a-setup__plan {
    display: block;
    width: min(100%, 132px);
    height: auto;
    margin: 0 auto 22px;
    overflow: visible;
    transition: transform 0.7s var(--a-ease);
}
.a-setup:hover .a-setup__plan { transform: translateY(-4px); }
.a-setup__stage { fill: var(--a-gold); opacity: 0.85; }
.a-setup__table { stroke: var(--a-gold-light); stroke-width: 1.1; fill: rgba(205, 178, 127, 0.08); }
.a-setup__seat { fill: var(--a-gold-light); }
.a-setup__name {
    font-size: clamp(1.1875rem, 1.1rem + 0.35vw, 1.375rem);
    line-height: 1.3;
}
.a-setup__text {
    margin-top: 8px !important;
    font-size: 0.875rem;
    line-height: 1.55;
    color: var(--a-on-dark-muted);
}
.a-setups > :last-child:nth-child(odd) { grid-column: 1 / -1; }
@media (min-width: 720px) { .a-setups > :last-child:nth-child(odd) { grid-column: auto; } }

/* Congress · capacities table */
.a-capacity { margin-top: clamp(56px, 6vw, 88px); }
.a-capacity__title {
    margin-bottom: 22px !important;
    font-size: var(--a-fs-h4);
}
.a-capacity__table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9375rem;
    color: var(--a-on-dark);
}
.a-capacity__table thead th {
    padding: 0 16px 14px 0;
    border-bottom: 1px solid rgba(179, 147, 97, 0.55);
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    text-align: left;
    color: var(--a-gold-light);
}
.a-capacity__table tbody :is(th, td) {
    padding: 22px 16px 22px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    text-align: left;
    vertical-align: baseline;
}
.a-capacity__table tbody th {
    font-family: var(--a-serif);
    font-size: 1.1875rem;
    font-weight: 400;
    color: #fff;
}
.a-capacity__num {
    font-family: var(--a-serif);
    font-size: 1.1875rem;
    color: var(--a-gold-light);
    white-space: nowrap;
}
.a-capacity__table tbody td:last-child { color: var(--a-on-dark-muted); }
@media (max-width: 759px) {
    .a-capacity__table thead { display: none; }
    .a-capacity__table,
    .a-capacity__table tbody,
    .a-capacity__table tr,
    .a-capacity__table :is(th, td) { display: block; }
    .a-capacity__table tr { padding: 20px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.12); }
    .a-capacity__table tr:first-child { border-top: 1px solid rgba(179, 147, 97, 0.55); }
    .a-capacity__table tbody :is(th, td) { padding: 2px 0; border: 0; }
    .a-capacity__table tbody td:nth-child(2) { font-size: 0.8125rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--a-gold-light); }
    .a-capacity__num { margin-top: 6px; }
}

/* Congress · meeting rooms: one 400px photo and two smaller ones (never upscaled) */
.a-cg-checks {
    display: grid;
    margin: 32px 0 0;
    padding: 0;
    list-style: none;
    border-top: 1px solid var(--a-sand);
}
.a-cg-checks li {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 0;
    border-bottom: 1px solid var(--a-sand);
    color: var(--a-text);
}
.a-cg-checks .a-icon { color: var(--a-gold); flex: none; }
.a-cg-rooms__photos {
    display: grid;
    grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
    gap: 14px;
    width: min(100%, 600px);
    margin-inline: auto;
}
.a-cg-rooms__tile {
    position: relative;
    margin: 0;
    min-height: 0;
    overflow: hidden;
    background: var(--a-ivory-deep);
}
.a-cg-rooms__tile.is-main {
    grid-row: span 2;
    aspect-ratio: 1;
    box-shadow: var(--a-shadow-soft);
}
.a-cg-rooms__tile img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.4s var(--a-ease);
}
.a-cg-rooms__tile:hover img { transform: scale(1.05); }

/* Congress · equipment list: a tidier rhythm for long labels */
.a-cg-equipment li { align-items: flex-start; line-height: 1.5; }
.a-cg-equipment .a-icon { margin-top: 3px; }
</style>
