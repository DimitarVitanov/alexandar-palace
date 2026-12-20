<script setup>
// Design A · Celebrations & banquet hall. Same props as classic Celebrations
// (CelebrationController@index) and the same enquiry form: POST /celebrations/contact with
// website (honeypot), name, email, phone, event_date, guests, event_type, message.
import { ref, computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import KeyFacts from '@/Designs/A/Components/KeyFacts.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import IconFeature from '@/Designs/A/Components/IconFeature.vue';
import VenueGallery from '@/Designs/A/Components/VenueGallery.vue';
import EnquirySection from '@/Designs/A/Components/EnquirySection.vue';
import Field from '@/Designs/A/Components/Field.vue';
import Alert from '@/Designs/A/Components/Alert.vue';
import Button from '@/Designs/A/Components/Button.vue';
import { useLocale } from '@/composables/useLocale';
import { PHOTOS } from '@/Designs/A/lib/photos';
import { img, asset } from '@/Designs/A/lib/media';
import { useCopy } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

defineProps({
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const inertiaPage = usePage();
const copy = useCopy();

// config/designs.php → heroes.a.Celebrations
const HERO = PHOTOS.banquet.path;
const ENQUIRY = 'a-celebrations-enquiry';

// Enquiry form (same route and fields as classic)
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
const showSuccess = ref(false);
const successMessage = ref('');
const submit = () => {
    form.post('/celebrations/contact', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            showSuccess.value = true;
            successMessage.value = inertiaPage.props.flash?.success || t('celebrations.success_message');
            setTimeout(() => { showSuccess.value = false; }, 10000);
        },
    });
};
const hasErrors = computed(() => Object.keys(form.errors).length > 0);

const eventTypes = [
    { value: 'wedding', labelKey: 'wedding' },
    { value: 'anniversary', labelKey: 'anniversary' },
    { value: 'birthday', labelKey: 'birthday' },
    { value: 'corporate', labelKey: 'corporate_event' },
    { value: 'other', labelKey: 'other' },
];

const title = computed(() => ml({ en: 'Celebrations & banquet hall', mk: 'Прослави и банкет сала', sr: 'Proslave i banket sala', tr: 'Kutlamalar ve ziyafet salonu', sq: 'Festime dhe salla e banketeve' }));

const facts = computed(() => [
    { icon: 'guests', label: ml({ en: 'Banquet hall', mk: 'Банкет сала', sr: 'Banket sala', tr: 'Ziyafet salonu', sq: 'Salla e banketeve' }), value: ml({ en: 'Up to 750 guests', mk: 'До 750 гости', sr: 'Do 750 gostiju', tr: '750 kişiye kadar', sq: 'Deri në 750 të ftuar' }) },
    { icon: 'rings', label: ml({ en: 'Weddings', mk: 'Свадби', sr: 'Venčanja', tr: 'Düğünler', sq: 'Dasma' }), value: ml({ en: 'Packages', mk: 'Пакети', sr: 'Paketi', tr: 'Paketler', sq: 'Paketa' }) },
    { icon: 'cocktail', label: ml({ en: 'Family', mk: 'Семејни', sr: 'Porodične', tr: 'Aile', sq: 'Familjare' }), value: ml({ en: 'Anniversaries', mk: 'Годишнини', sr: 'Godišnjice', tr: 'Yıl dönümleri', sq: 'Përvjetorë' }) },
    { icon: 'congress', label: ml({ en: 'Business', mk: 'Деловни', sr: 'Poslovne', tr: 'Kurumsal', sq: 'Biznes' }), value: ml({ en: 'Company events', mk: 'Фирмени настани', sr: 'Firmene proslave', tr: 'Şirket etkinlikleri', sq: 'Evente kompanie' }) },
]);

// Included in all wedding packages (classic list)
const included = computed(() => [
    ml({ en: 'Sparkling wine for the opening ceremony', mk: 'Пенливо вино за отворањето на церемонијата', sr: 'Penušavo vino za otvaranje ceremonije', tr: 'Açılış töreni için köpüklü şarap', sq: 'Verë me shkumë për ceremoninë e hapjes' }),
    ml({ en: 'Flower arrangements on the bride and groom’s table', mk: 'Цветни аранжмани на масата на младенците', sr: 'Cvetni aranžmani na stolu mladenaca', tr: 'Gelin ve damat masasında çiçek aranjmanları', sq: 'Aranzhime lulesh në tavolinën e çiftit' }),
    ml({ en: 'The wedding cake', mk: 'Свадбена торта', sr: 'Svadbena torta', tr: 'Düğün pastası', sq: 'Torta e dasmës' }),
    ml({ en: 'Chair covers', mk: 'Навлаки за столици', sr: 'Presvlake za stolice', tr: 'Sandalye örtüleri', sq: 'Mbulesa për karriget' }),
    ml({ en: 'Candles on every table', mk: 'Свеќи на секоја маса', sr: 'Sveće na svakom stolu', tr: 'Her masada mumlar', sq: 'Qirinj në çdo tavolinë' }),
]);

const reasons = computed(() => [
    { icon: 'vip', title: ml({ en: 'Elegant halls', mk: 'Елегантни сали', sr: 'Elegantne sale', tr: 'Zarif salonlar', sq: 'Salla elegante' }), text: ml({ en: 'Elegant halls with lighting and decoration arranged for your celebration.', mk: 'Елегантни сали со осветлување и декорација подготвени за вашата прослава.', sr: 'Elegantne sale sa osvetljenjem i dekoracijom pripremljenim za vašu proslavu.', tr: 'Kutlamanız için ışık ve dekorasyonla hazırlanan zarif salonlar.', sq: 'Salla elegante me ndriçim dhe dekor të përgatitur për festën tuaj.' }) },
    { icon: 'guests', title: ml({ en: 'An experienced team', mk: 'Искусен тим', sr: 'Iskusan tim', tr: 'Deneyimli bir ekip', sq: 'Një ekip me përvojë' }), text: ml({ en: 'Our staff takes care of every detail, before and during the event.', mk: 'Нашиот персонал се грижи за секој детал, пред и за време на настанот.', sr: 'Naše osoblje brine o svakom detalju, pre i tokom događaja.', tr: 'Ekibimiz etkinlik öncesinde ve sırasında her ayrıntıyla ilgilenir.', sq: 'Stafi ynë kujdeset për çdo detaj, para dhe gjatë eventit.' }) },
    { icon: 'rings', title: ml({ en: 'Packages made for you', mk: 'Пакети по мерка', sr: 'Paketi po meri', tr: 'Size özel paketler', sq: 'Paketa sipas jush' }), text: ml({ en: 'Packages tailored to your wishes and your budget.', mk: 'Пакети прилагодени на вашите желби и буџет.', sr: 'Paketi prilagođeni vašim željama i budžetu.', tr: 'İsteklerinize ve bütçenize göre hazırlanan paketler.', sq: 'Paketa të përshtatura sipas dëshirave dhe buxhetit tuaj.' }) },
]);

const GALLERY = [
    'celebrations/svadba-1-400x340.jpg',
    'celebrations/svadba2-400x340.jpeg',
    'celebrations/svadba-3-400x340.jpeg',
    'celebrations/svadba4-pozadina-1-400x340.jpg',
    'celebrations/foaje-400x340.jpg',
    'celebrations/foajematicno4-400x340.jpg',
    'celebrations/foajematicno5-400x340.jpg',
    'celebrations/IMG_9336-400x340.jpeg',
];
const gallery = computed(() => GALLERY.map((file, i) => ({
    path: `img/${file}`,
    width: 400,
    height: 340,
    alt: ml({ en: `Celebration · ${i + 1}`, mk: `Прослава · ${i + 1}`, sr: `Proslava · ${i + 1}`, tr: `Kutlama · ${i + 1}`, sq: `Festim · ${i + 1}` }),
})));
</script>

<template>
    <Layout
        :title="seo?.title || t('celebrations.page_title')"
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
            position="50% 55%"
            :alt="ml(PHOTOS.banquet.alt)"
            :label="ml({ en: 'Weddings & celebrations', mk: 'Свадби и прослави', sr: 'Venčanja i proslave', tr: 'Düğünler ve kutlamalar', sq: 'Dasma dhe festime' })"
            :title="title"
            :text="ml({ en: 'Weddings, anniversaries and family celebrations for up to 750 guests.', mk: 'Свадби, годишнини и семејни прослави за до 750 гости.', sr: 'Venčanja, godišnjice i porodične proslave za do 750 gostiju.', tr: '750 kişiye kadar düğünler, yıl dönümleri ve aile kutlamaları.', sq: 'Dasma, përvjetorë dhe festime familjare për deri në 750 të ftuar.' })"
            :crumbs="[{ label: ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' }) }]"
        />

        <KeyFacts :items="facts" :label="title">
            <Button :href="`#${ENQUIRY}`" variant="gold" size="sm" arrow>{{ ml({ en: 'Plan your event', mk: 'Планирајте настан', sr: 'Isplanirajte događaj', tr: 'Etkinliğinizi planlayın', sq: 'Planifikoni eventin' }) }}</Button>
        </KeyFacts>

        <!-- Intro -->
        <section class="a-section a-section--after-overlap a-bg-white" aria-labelledby="a-cel-intro-title">
            <div class="a-container">
                <div class="a-split a-cel-intro">
                    <div v-reveal>
                        <p class="a-label">{{ ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' }) }}</p>
                        <h2 id="a-cel-intro-title" class="a-h2">{{ ml({ en: 'A grand hall for your big day', mk: 'Раскошна сала за вашиот голем ден', sr: 'Raskošna sala za vaš veliki dan', tr: 'Büyük gününüz için görkemli bir salon', sq: 'Një sallë madhështore për ditën tuaj të madhe' }) }}</h2>
                        <span class="a-rule a-rule--gold" style="margin: 30px 0" aria-hidden="true"></span>
                        <p class="a-lead">{{ ml({ en: 'The banquet hall at Aleksandar Palace welcomes weddings and celebrations for up to 750 guests.', mk: 'Банкетната сала во Александар Палас е домаќин на свадби и прослави за до 750 гости.', sr: 'Banket sala u hotelu Aleksandar Palace prima venčanja i proslave za do 750 gostiju.', tr: 'Aleksandar Palace’ın ziyafet salonu 750 kişiye kadar düğün ve kutlamalara ev sahipliği yapar.', sq: 'Salla e banketeve në Aleksandar Palace pret dasma dhe festime për deri në 750 të ftuar.' }) }}</p>
                        <p class="a-text" style="margin-top: 18px">{{ ml({
                            en: 'Our team plans every detail with you, from the welcome and the decoration to the menu and the cake, and adapts each package to your wishes and budget.',
                            mk: 'Нашиот тим ги планира сите детали со вас, од пречекот и декорацијата до менито и тортата, и го прилагодува секој пакет на вашите желби и буџет.',
                            sr: 'Naš tim sa vama planira svaki detalj, od dočeka i dekoracije do menija i torte, i prilagođava svaki paket vašim željama i budžetu.',
                            tr: 'Ekibimiz karşılamadan dekorasyona, menüden pastaya kadar her ayrıntıyı sizinle planlar ve her paketi isteklerinize ve bütçenize göre uyarlar.',
                            sq: 'Ekipi ynë planifikon çdo detaj me ju, nga pritja dhe dekorimi te menuja dhe torta, dhe e përshtat çdo paketë sipas dëshirave dhe buxhetit tuaj.',
                        }) }}</p>
                        <div class="a-actions" style="margin-top: 40px">
                            <Button :href="`#${ENQUIRY}`" variant="outline" arrow>{{ copy.sendEnquiry }}</Button>
                            <Button href="/congress-center" variant="link">{{ ml({ en: 'Congress Center', mk: 'Конгресен центар', sr: 'Kongresni centar', tr: 'Kongre Merkezi', sq: 'Qendra e Kongreseve' }) }}</Button>
                        </div>
                    </div>
                    <div class="a-duo" v-reveal="2">
                        <div class="a-duo__large">
                            <img v-defer v-bind="img('img/library/banquet-table.webp', '(min-width: 1024px) 34vw, 80vw')" :alt="ml({ en: 'A round table laid for a wedding dinner', mk: 'Тркалезна маса подготвена за свадбена вечера', sr: 'Okrugli sto postavljen za svadbenu večeru', tr: 'Düğün yemeği için hazırlanmış yuvarlak masa', sq: 'Tavolinë e rrumbullakët e shtruar për darkën e dasmës' })" width="1920" height="1080" loading="lazy" decoding="async" style="object-position: 62% 50%">
                        </div>
                        <div class="a-duo__small a-cel-intro__small">
                            <img v-defer :src="asset('img/celebrations/svadba-1-400x340.jpg')" :alt="ml({ en: 'The banquet hall set for a wedding', mk: 'Банкетната сала подготвена за свадба', sr: 'Banket sala pripremljena za venčanje', tr: 'Düğün için hazırlanmış ziyafet salonu', sq: 'Salla e banketeve e përgatitur për dasmë' })" width="400" height="340" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Wedding packages -->
        <section class="a-cel-packages" aria-labelledby="a-cel-packages-title">
            <div class="a-cel-packages__media">
                <img v-defer v-bind="img('img/library/banquet-tables-wide.webp', '(min-width: 1024px) 1280px, 100vw')" :alt="ml({ en: 'Tables set with candelabras and flowers in the banquet hall', mk: 'Маси со свеќници и цвеќиња во банкетната сала', sr: 'Stolovi sa svećnjacima i cvećem u banket sali', tr: 'Ziyafet salonunda şamdan ve çiçeklerle hazırlanmış masalar', sq: 'Tavolina me shandanë dhe lule në sallën e banketeve' })" width="1920" height="1080" loading="lazy" decoding="async">
            </div>
            <div class="a-cel-packages__panel" v-reveal>
                <p class="a-label a-label--light">{{ ml({ en: 'Wedding packages', mk: 'Свадбени пакети', sr: 'Svadbeni paketi', tr: 'Düğün paketleri', sq: 'Paketat e dasmës' }) }}</p>
                <h2 id="a-cel-packages-title" class="a-cel-packages__title">{{ ml({ en: 'Included in every wedding package', mk: 'Вклучено во секој свадбен пакет', sr: 'Uključeno u svaki svadbeni paket', tr: 'Her düğün paketine dahil', sq: 'Të përfshira në çdo paketë dasme' }) }}</h2>
                <ol class="a-cel-list">
                    <li v-for="(item, i) in included" :key="i">
                        <span class="a-cel-list__num" aria-hidden="true">{{ String(i + 1).padStart(2, '0') }}</span>
                        <span class="a-cel-list__text">{{ item }}</span>
                    </li>
                </ol>
                <div class="a-actions" style="margin-top: 40px">
                    <Button :href="`#${ENQUIRY}`" variant="gold" arrow>{{ copy.sendEnquiry }}</Button>
                </div>
            </div>
        </section>

        <!-- Why us -->
        <section class="a-section a-bg-ivory" aria-labelledby="a-cel-why-title">
            <div class="a-container">
                <SectionHeading align="center" :label="ml({ en: 'Why celebrate with us', mk: 'Зошто да славите со нас', sr: 'Zašto da slavite sa nama', tr: 'Neden bizimle kutlamalı', sq: 'Pse të festoni me ne' })">
                    <template #title><span id="a-cel-why-title">{{ ml({ en: 'Everything in one place, cared for', mk: 'Сè на едно место, со грижа', sr: 'Sve na jednom mestu, sa pažnjom', tr: 'Her şey tek bir yerde, özenle', sq: 'Gjithçka në një vend, me kujdes' }) }}</span></template>
                </SectionHeading>
                <ul class="a-cel-why">
                    <li v-for="(r, i) in reasons" :key="r.icon" v-reveal="i">
                        <IconFeature :icon="r.icon" :title="r.title" :text="r.text" />
                    </li>
                </ul>
            </div>
        </section>

        <!-- Gallery -->
        <section class="a-section a-bg-white" aria-labelledby="a-cel-gallery-title">
            <div class="a-container">
                <SectionHeading
                    align="split"
                    :label="t('nav.gallery')"
                    :text="ml({ en: 'Weddings, receptions and ceremonies at Aleksandar Palace.', mk: 'Свадби, приеми и церемонии во Александар Палас.', sr: 'Venčanja, prijemi i ceremonije u hotelu Aleksandar Palace.', tr: 'Aleksandar Palace’ta düğünler, resepsiyonlar ve törenler.', sq: 'Dasma, pritje dhe ceremoni në Aleksandar Palace.' })"
                >
                    <template #title><span id="a-cel-gallery-title">{{ ml({ en: 'Moments from the banquet hall', mk: 'Моменти од банкетната сала', sr: 'Trenuci iz banket sale', tr: 'Ziyafet salonundan anlar', sq: 'Momente nga salla e banketeve' }) }}</span></template>
                </SectionHeading>
                <VenueGallery :photos="gallery" :columns="4" />
            </div>
        </section>

        <!-- Enquiry -->
        <EnquirySection
            :id="ENQUIRY"
            :label="ml({ en: 'Enquiries', mk: 'Барања', sr: 'Upiti', tr: 'Talepler', sq: 'Kërkesa' })"
            :title="ml({ en: 'Plan your celebration', mk: 'Планирајте ја вашата прослава', sr: 'Isplanirajte svoju proslavu', tr: 'Kutlamanızı planlayın', sq: 'Planifikoni festën tuaj' })"
            :text="ml({ en: 'Share the date, the number of guests and your wishes, and our team will get back to you as soon as possible.', mk: 'Споделете го датумот, бројот на гости и вашите желби, а нашиот тим ќе ви одговори во најкраток можен рок.', sr: 'Podelite datum, broj gostiju i vaše želje, a naš tim će vam odgovoriti u najkraćem roku.', tr: 'Tarihi, misafir sayısını ve isteklerinizi paylaşın; ekibimiz en kısa sürede size dönüş yapsın.', sq: 'Ndani datën, numrin e të ftuarve dhe dëshirat tuaja, dhe ekipi ynë do t’ju përgjigjet sa më shpejt.' })"
        >
            <h3 class="a-h3">{{ ml({ en: 'Event details', mk: 'Детали за настанот', sr: 'Detalji događaja', tr: 'Etkinlik bilgileri', sq: 'Detajet e eventit' }) }}</h3>
            <Alert v-if="showSuccess" tone="success">{{ successMessage }}</Alert>
            <Alert v-if="hasErrors" tone="error">
                <template v-for="(error, key) in form.errors" :key="key">{{ error }}<br></template>
            </Alert>
            <form @submit.prevent="submit">
                <Honeypot v-model="form.website" />
                <div class="a-form-grid">
                    <Field id="a-cel-name" :label="t('celebrations.your_name')" :error="form.errors.name">
                        <input id="a-cel-name" v-model="form.name" class="a-input" type="text" autocomplete="name" required>
                    </Field>
                    <Field id="a-cel-email" :label="t('celebrations.your_email')" :error="form.errors.email">
                        <input id="a-cel-email" v-model="form.email" class="a-input" type="email" autocomplete="email" required>
                    </Field>
                    <Field id="a-cel-phone" :label="t('celebrations.phone')" :error="form.errors.phone">
                        <input id="a-cel-phone" v-model="form.phone" class="a-input" type="tel" autocomplete="tel">
                    </Field>
                    <Field id="a-cel-type" :label="t('celebrations.event_type')" :error="form.errors.event_type">
                        <div class="a-select">
                            <select id="a-cel-type" v-model="form.event_type">
                                <option value="">{{ t('celebrations.select_event_type') }}</option>
                                <option v-for="type in eventTypes" :key="type.value" :value="type.value">{{ t('celebrations.' + type.labelKey) }}</option>
                            </select>
                        </div>
                    </Field>
                    <Field id="a-cel-date" :label="t('celebrations.event_date')" :error="form.errors.event_date">
                        <input id="a-cel-date" v-model="form.event_date" class="a-input" type="date">
                    </Field>
                    <Field id="a-cel-guests" :label="t('celebrations.number_of_guests')" :error="form.errors.guests">
                        <input id="a-cel-guests" v-model="form.guests" class="a-input" type="number" inputmode="numeric" min="1" max="750">
                    </Field>
                    <Field id="a-cel-message" :label="t('celebrations.your_message')" :error="form.errors.message" full>
                        <textarea id="a-cel-message" v-model="form.message" class="a-textarea" rows="6" required></textarea>
                    </Field>
                </div>
                <div class="a-form-foot">
                    <Button type="submit" variant="gold" size="lg" arrow :disabled="form.processing">{{ form.processing ? t('celebrations.sending') : t('celebrations.send_inquiry') }}</Button>
                </div>
            </form>
        </EnquirySection>
    </Layout>
</template>

<style>
/* Celebrations · intro: the small photo is a 400×340 original, never shown larger */
.a-cel-intro__small { max-width: 300px; aspect-ratio: 400 / 340; }

/* Celebrations · packages: photo half + navy panel with a numbered list */
.a-cel-packages {
    display: grid;
    background: var(--a-navy);
    color: var(--a-on-dark);
}
.a-cel-packages__media {
    position: relative;
    min-height: 340px;
    aspect-ratio: 16 / 10;
    overflow: hidden;
}
.a-cel-packages__media img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.a-cel-packages__panel {
    padding: clamp(56px, 7vw, 112px) var(--a-gutter);
}
.a-cel-packages__title {
    color: #fff !important;
    font-size: var(--a-fs-h2);
    line-height: 1.12;
    max-width: 14ch;
}
.a-cel-list {
    display: grid;
    margin: 40px 0 0;
    padding: 0;
    list-style: none;
    border-top: 1px solid rgba(179, 147, 97, 0.45);
}
.a-cel-list li {
    display: flex;
    align-items: baseline;
    gap: 24px;
    padding: 20px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
.a-cel-list__num {
    flex: none;
    width: 2.2em;
    font-family: var(--a-serif);
    font-size: 1.375rem;
    color: var(--a-gold-light);
    font-variant-numeric: lining-nums;
}
.a-cel-list__text {
    font-size: 1.0625rem;
    line-height: 1.5;
    color: #fff;
}
@media (min-width: 1024px) {
    .a-cel-packages { grid-template-columns: minmax(0, 11fr) minmax(0, 9fr); }
    .a-cel-packages__media { aspect-ratio: auto; min-height: 720px; }
    .a-cel-packages__panel { align-self: center; padding-inline: clamp(48px, 5vw, 96px); }
}

/* Celebrations · why us */
.a-cel-why {
    display: grid;
    margin: 0;
    padding: 0;
    list-style: none;
    border-top: 1px solid var(--a-sand);
}
.a-cel-why > li { border-bottom: 1px solid var(--a-sand); }
@media (min-width: 900px) {
    .a-cel-why { grid-template-columns: repeat(3, minmax(0, 1fr)); border-bottom: 1px solid var(--a-sand); }
    .a-cel-why > li { border-bottom: 0; }
    .a-cel-why > li + li { border-left: 1px solid var(--a-sand); }
    .a-cel-why .a-feature--stacked { padding: 56px 40px; }
}
.a-cel-why .a-feature__text { max-width: 300px; margin-inline: auto; }
</style>
