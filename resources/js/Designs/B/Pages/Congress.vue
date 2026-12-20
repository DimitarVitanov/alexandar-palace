<script setup>
import { computed, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '../Layout.vue';
import { useB } from '../composables/useB';
import { vReveal } from '../directives';
import { EQUIPMENT } from '../data/congress';
import PageHero from '../Components/PageHero.vue';
import SectionHead from '../Components/SectionHead.vue';
import RevealText from '../Components/RevealText.vue';
import Stat from '../Components/Stat.vue';
import Frame from '../Components/Frame.vue';
import SetupPlans from '../Components/SetupPlans.vue';
import VenueGallery from '../Components/VenueGallery.vue';
import EnquiryBand from '../Components/EnquiryBand.vue';
import Field from '../Components/Field.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';

defineProps({
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, locale, page, site, L } = useB();
const c = (key) => t(`congress.${key}`);

// Same route, fields and honeypot as classic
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
            successMessage.value = page.props.flash?.success || ml({
                en: 'Thank you for your inquiry! We will get back to you as soon as possible.',
                mk: 'Ви благодариме за вашето прашање! Ќе ве контактираме во најкраток можен рок.',
                sr: 'Hvala vam na upitu! Kontaktiraćemo vas u najkraćem mogućem roku.',
                tr: 'Talebiniz için teşekkür ederiz! En kısa sürede size geri döneceğiz.',
                sq: 'Faleminderit për pyetjen tuaj! Do t\'ju kontaktojmë sa më shpejt të jetë e mundur.',
            });
            setTimeout(() => { showSuccess.value = false; }, 10000);
        },
    });
};

const C = computed(() => ({
    lead: ml({
        en: 'One hall for up to 1,500 people that divides into four, and four meeting rooms for 10 to 60.',
        mk: 'Сала за до 1.500 луѓе што се дели на четири, и четири сали за состаноци за 10 до 60 луѓе.',
        sr: 'Sala za do 1.500 ljudi koja se deli na četiri, i četiri sale za sastanke za 10 do 60 ljudi.',
        tr: 'Dörde bölünebilen 1.500 kişilik bir salon ve 10–60 kişilik dört toplantı odası.',
        sq: 'Një sallë deri në 1 500 persona që ndahet në katër, dhe katër salla mbledhjesh për 10 deri në 60 persona.',
    }),
    statement: ml({
        en: 'From a board meeting to a congress of 1,500.',
        mk: 'Од состанок на одбор до конгрес со 1.500 учесници.',
        sr: 'Od sastanka odbora do kongresa sa 1.500 učesnika.',
        tr: 'Yönetim kurulu toplantısından 1.500 kişilik kongreye.',
        sq: 'Nga mbledhja e bordit te kongresi me 1 500 pjesëmarrës.',
    }),
    intro: ml({
        en: 'The congress centre hosts conferences, business meetings and banquets. The main hall divides into four, and every hall is set up the way your event needs.',
        mk: 'Конгресниот центар е домаќин на конференции, деловни средби и банкети. Главната сала се дели на четири, а секоја сала се поставува според потребите на вашиот настан.',
        sr: 'Kongresni centar je domaćin konferencija, poslovnih sastanaka i banketa. Glavna sala se deli na četiri, a svaka sala se postavlja prema potrebama vašeg događaja.',
        tr: 'Kongre merkezi konferanslara, iş toplantılarına ve ziyafetlere ev sahipliği yapar. Ana salon dörde bölünebilir ve her salon etkinliğinizin ihtiyacına göre düzenlenir.',
        sq: 'Qendra e kongreseve pret konferenca, takime biznesi dhe banket. Salla kryesore ndahet në katër dhe çdo sallë përgatitet sipas nevojave të eventit tuaj.',
    }),
    orCall: ml({ en: 'or call', mk: 'или јавете се на', sr: 'ili pozovite', tr: 'veya arayın', sq: 'ose telefononi' }),
}));

const hallAlt = (i) => `${ml({ en: 'Congress Hall', mk: 'Конгресна Сала', sr: 'Kongresna Sala', tr: 'Kongre Salonu', sq: 'Salla e Kongresit' })} ${i + 1}`;
const gallery = computed(() => [
    'congress/Kongresnasala1-400x300.jpg',
    'congress/Kongresnasala4-400x300.jpg',
    'congress/Cinema-stylee-300-n-400x300.jpg',
    'congress/PFZ_0395pp-400x300.jpg',
    'congress/kongress.centar-gallery-5-400x300.jpg',
    'congress/kongress.centar-gallery-6-400x300.jpg',
    'congress/Kongresnisali123-pozadina-2-400x300.jpg',
    'congress/4c393ec8-81ca-48ec-ae86-9d7952352265-400x300.jpg',
].map((file, i) => ({ src: `img/${file}`, alt: hallAlt(i) })));
const meetingImages = ['congress-rooms/DSC_2972-400x400.jpg', 'congress-rooms/DSC_3352-400x400.jpg', 'congress-rooms/DSC_7644-400x400.jpg'];
const meetingAlt = (i) => `${ml({ en: 'Meeting Room', mk: 'Сала за Состаноци', sr: 'Sala za Sastanke', tr: 'Toplantı Salonu', sq: 'Sallë Mbledhjesh' })} ${i + 1}`;

const setups = computed(() => [c('cinema'), c('banquette'), c('classroom'), c('u_style'), c('reception')]);
const equipment = computed(() => EQUIPMENT[locale.value] || EQUIPMENT.en);
const perks = computed(() => [c('capacity_10_60'), c('modern_av'), c('high_speed_wifi'), c('catering_available')]);
const salesEmail = computed(() => site.value.contact?.email_sales || site.value.contact?.email || '');
const required = computed(() => ml({ en: '* required', mk: '* задолжително', sr: '* obavezno', tr: '* zorunlu', sq: '* e detyrueshme' }));
</script>

<template>
    <Layout
        :title="seo?.title || c('hero_title')"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
        :hideBookingSection="true"
    >
        <PageHero
            image="img/library/congress-hall.webp"
            :alt="ml({ en: 'Congress Center', mk: 'Конгресен Центар', sr: 'Kongresni Centar', tr: 'Kongre Merkezi', sq: 'Qendra e Kongreseve' })"
            pos="50% 60%"
            pos-mobile="40% 60%"
            :eyebrow="site.site_name || ''"
            :title="c('hero_title')"
            :lead="C.lead"
            size="tall"
        >
            <div class="b-hero__actions">
                <Btn href="#contact-form" size="lg" :label="c('request_info')" icon="arrow-down" />
                <a v-if="site.contact?.phone_href" :href="site.contact.phone_href" class="b-textlink">{{ C.orCall }}&nbsp;<span>{{ site.contact.phone }}</span></a>
            </div>
        </PageHero>

        <!-- ============ 01 · INTRO + CAPACITY ============ -->
        <section class="b-section b-section--after-hero b-tone-night b-cg-intro">
            <div class="b-wrap b-grid">
                <div class="b-cg-intro__title"><RevealText tag="h2" class="b-h2" :text="C.statement" /></div>
                <p v-reveal class="b-cg-intro__lead">{{ C.intro }}</p>
            </div>
            <div class="b-wrap b-cg-intro__stats">
                <div class="b-stats" style="--cols: 3">
                    <Stat :value="1500" :label="c('persons_conferences')" />
                    <Stat :value="750" :label="c('persons_banquets')" />
                    <Stat :value="4" :label="c('meeting_rooms')" />
                </div>
            </div>
            <div class="b-wrap">
                <figure v-reveal="'fade'" class="b-cg-hall">
                    <svg class="b-cg-hall__plan" viewBox="0 0 480 200" role="img" :aria-label="c('hall_division_text')">
                        <rect class="b-cg-hall__wall" x="1" y="1" width="478" height="198" rx="3" />
                        <line v-for="x in [120, 240, 360]" :key="x" class="b-cg-hall__cut" :x1="x" y1="1" :x2="x" y2="199" />
                        <text v-for="(l, i) in ['A', 'B', 'C', 'D']" :key="l" class="b-cg-hall__tag" :x="60 + i * 120" y="108" text-anchor="middle">{{ l }}</text>
                        <rect v-for="i in 4" :key="`d${i}`" class="b-cg-hall__door" :x="40 + (i - 1) * 120" y="194" width="40" height="6" />
                    </svg>
                    <figcaption class="b-cg-hall__text">
                        <span class="b-label b-muted">{{ ml({ en: 'Main hall', mk: 'Главна сала', sr: 'Glavna sala', tr: 'Ana salon', sq: 'Salla kryesore' }) }} · 1 → 4</span>
                        <span>{{ c('hall_division_text') }}</span>
                    </figcaption>
                </figure>
            </div>
        </section>

        <!-- ============ 02 · ROOM SET-UPS (blueprint) ============ -->
        <section class="b-section b-tone-concrete">
            <div class="b-wrap">
                <SectionHead :title="c('room_setup_options')" />
                <SetupPlans :names="setups" :label="c('room_setup_options')" />
            </div>
        </section>

        <!-- ============ 03 · GALLERY ============ -->
        <section class="b-section b-tone-bone">
            <div class="b-wrap">
                <SectionHead :title="c('gallery_title')" />
                <VenueGallery :images="gallery" :cols="4" ratio="4 / 3" :label="c('gallery_title')" />
            </div>
        </section>

        <!-- ============ 04 · MEETING ROOMS ============ -->
        <section class="b-section b-tone-night b-cg-meet" aria-labelledby="b-cg-meet-title">
            <div class="b-wrap b-grid">
                <div class="b-cg-meet__text">
                    <RevealText id="b-cg-meet-title" tag="h2" class="b-h2" :text="c('meeting_rooms')" />
                    <p v-reveal class="b-soft b-cg-meet__lead">{{ c('meeting_rooms_text') }}</p>
                    <ul class="b-cg-perks">
                        <li v-for="(perk, i) in perks" :key="i" v-reveal :style="{ '--d': i }"><span class="b-cg-perks__check"><Icon name="check" /></span>{{ perk }}</li>
                    </ul>
                </div>
                <div class="b-cg-meet__media">
                    <div v-for="(img, i) in meetingImages" :key="img" class="b-cg-meet__img" :style="{ '--i': i }">
                        <Frame :src="`img/${img}`" :alt="meetingAlt(i)" ratio="1 / 1" sizes="(min-width: 1024px) 15vw, 33vw" reveal :delay="i" />
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ 05 · EQUIPMENT ============ -->
        <section class="b-section b-tone-bone">
            <div class="b-wrap">
                <SectionHead :title="c('additional_equipment')" />
                <ol class="b-cg-eq">
                    <li v-for="(item, i) in equipment" :key="i" v-reveal :style="{ '--d': i % 4 }">
                        <span class="b-cg-eq__name">{{ item }}</span>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ============ 06 · ENQUIRY ============ -->
        <EnquiryBand id="contact-form" :title="c('request_info')" :text="c('form_intro')">
            <template #aside>
                <div class="b-enq__lines">
                    <a v-if="site.contact?.phone_href" :href="site.contact.phone_href"><span class="b-label">{{ t('contact.phone') }}</span><span>{{ site.contact.phone }}</span></a>
                    <a v-if="salesEmail" :href="`mailto:${salesEmail}`"><span class="b-label">{{ t('contact.email_label') }}</span><span>{{ salesEmail }}</span></a>
                </div>
            </template>

            <p v-if="showSuccess" class="b-alert b-alert--ok" role="status"><Icon name="check" />{{ successMessage }}</p>
            <form class="b-form" @submit.prevent="submit">
                <Honeypot v-model="form.website" />
                <div class="b-form__row b-form__row--2">
                    <Field id="cg_name" :label="`${c('your_name')} *`" :error="form.errors.name" v-slot="f">
                        <input id="cg_name" v-model="form.name" type="text" class="b-input" autocomplete="name" required v-bind="f.attrs">
                    </Field>
                    <Field id="cg_email" :label="`${c('your_email')} *`" :error="form.errors.email" v-slot="f">
                        <input id="cg_email" v-model="form.email" type="email" class="b-input" autocomplete="email" required v-bind="f.attrs">
                    </Field>
                </div>
                <Field id="cg_subject" :label="`${c('subject')} *`" :error="form.errors.subject" v-slot="f">
                    <input id="cg_subject" v-model="form.subject" type="text" class="b-input" required v-bind="f.attrs">
                </Field>
                <Field id="cg_message" :label="`${c('your_message')} *`" :error="form.errors.message" v-slot="f">
                    <textarea id="cg_message" v-model="form.message" class="b-input" rows="6" required v-bind="f.attrs"></textarea>
                </Field>
                <p v-if="form.errors.website" class="b-field__error" role="alert"><Icon name="alert" />{{ form.errors.website }}</p>
                <div class="b-enq__foot">
                    <Btn type="submit" size="lg" :label="form.processing ? c('sending') : c('send_inquiry')" :disabled="form.processing" />
                    <span class="b-label b-enq__req">{{ required }}</span>
                </div>
            </form>
        </EnquiryBand>
    </Layout>
</template>

<style>
/* Congress — page layout */
.b-cg-intro .b-grid { row-gap: clamp(24px, 3vw, 44px); }
.b-cg-intro__label { color: var(--b-fg-muted); }
.b-cg-intro__lead { max-width: 52ch; font-size: var(--b-fs-lead); line-height: 1.5; color: var(--b-fg-soft); }
.b-cg-intro__stats { margin-top: clamp(56px, 8vw, 120px); }
@media (min-width: 1024px) {
    .b-cg-intro__title { grid-column: 1 / span 8; }
    .b-cg-intro__lead { grid-column: 7 / -1; }
}
@media (max-width: 1023px) { .b-cg-intro .b-stat:last-child { grid-column: 1 / -1; padding-left: 0; border-left: 0; } }

.b-cg-hall { display: grid; gap: clamp(20px, 3vw, 48px); align-items: center; margin-top: clamp(40px, 5vw, 72px); }
@media (min-width: 1024px) { .b-cg-hall { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); } }
.b-cg-hall__plan { width: 100%; height: auto; overflow: visible; }
.b-cg-hall__wall { fill: rgba(238, 233, 223, 0.03); stroke: var(--b-bone); stroke-width: 1.5; }
.b-cg-hall__cut { stroke: var(--b-sun); stroke-width: 2; stroke-dasharray: 6 6; transform-box: fill-box; transform-origin: 50% 0; transition: transform 900ms var(--b-ease); }
.b-cg-hall__cut:nth-of-type(2) { transition-delay: 150ms; }
.b-cg-hall__cut:nth-of-type(3) { transition-delay: 300ms; }
.b-cg-hall.b-rv:not(.is-in) .b-cg-hall__cut { transform: scaleY(0); }
.b-cg-hall__tag { fill: var(--b-bone); font-family: var(--b-font-display); font-size: 44px; font-weight: 300; letter-spacing: -0.04em; }
.b-cg-hall__door { fill: var(--b-night); stroke: var(--b-bone); stroke-width: 1; }
.b-cg-hall__text { display: grid; gap: 14px; }
.b-cg-hall__text > span:last-child { font-family: var(--b-font-display); font-size: clamp(1.15rem, 1.9vw, 1.8rem); font-weight: 400; line-height: 1.25; letter-spacing: -0.03em; text-wrap: pretty; }

/* Meeting rooms */
.b-cg-meet .b-grid { row-gap: clamp(48px, 6vw, 72px); align-items: center; }
.b-cg-meet__text { display: grid; gap: clamp(18px, 2.2vw, 28px); align-content: start; }
.b-cg-meet__lead { max-width: 50ch; font-size: var(--b-fs-lead); line-height: 1.5; }
.b-cg-perks { display: grid; border-top: 1px solid var(--b-line); }
.b-cg-perks li { display: flex; align-items: center; gap: 14px; padding: 14px 0; border-bottom: 1px solid var(--b-line); font-family: var(--b-font-display); font-size: clamp(0.98rem, 1.3vw, 1.15rem); font-weight: 500; letter-spacing: -0.02em; }
.b-cg-perks__check { display: grid; place-items: center; flex: none; width: 30px; height: 30px; border-radius: 50%; border: 1px solid var(--b-line-strong); color: var(--b-sun); }
.b-cg-perks__check svg { width: 15px; height: 15px; }
.b-cg-meet__media { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: var(--b-gap); padding-bottom: clamp(40px, 6vw, 96px); }
.b-cg-meet__img { translate: 0 calc(var(--i) * clamp(20px, 3vw, 48px)); }
@media (min-width: 1024px) {
    .b-cg-meet__text { grid-column: 1 / span 5; }
    .b-cg-meet__media { grid-column: 7 / -1; }
}

/* Equipment spec sheet */
.b-cg-eq { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); border-top: 1px solid var(--b-line-strong); }
@media (min-width: 768px) { .b-cg-eq { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (min-width: 1280px) { .b-cg-eq { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.b-cg-eq li {
    display: grid;
    align-content: space-between;
    gap: 18px;
    min-height: clamp(112px, 10vw, 150px);
    padding: 16px 16px 20px 0;
    border-bottom: 1px solid var(--b-line);
    transition: background-color var(--b-dur) var(--b-ease);
}
.b-cg-eq__name { font-family: var(--b-font-display); font-size: clamp(0.95rem, 1.3vw, 1.25rem); font-weight: 500; letter-spacing: -0.02em; line-height: 1.18; hyphens: auto; overflow-wrap: anywhere; }
@media (max-width: 639px) { .b-cg-hero-call, .b-cg-hero-sub { display: none !important; } }
</style>
