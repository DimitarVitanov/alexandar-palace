<script setup>
// Congress Center: an architectural page — capacities set large, the five hall setups drawn as
// hairline floor plans, the venue photographs, meeting rooms, equipment and the enquiry form
// (POST /congress/contact with classic's fields + Honeypot). Texts are classic's congress.* keys.
import { computed, ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import Field from '../Components/Field.vue';
import Icon from '../Components/Icon.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import KeyFigure from '../Components/KeyFigure.vue';
import Notice from '../Components/Notice.vue';
import SectionHead from '../Components/SectionHead.vue';
import VenueGallery from '../Components/VenueGallery.vue';
import VenueNext from '../Components/VenueNext.vue';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';
import { CONGRESS_EQUIPMENT } from '../lib/venues';

defineProps({
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { locale, ml } = useLocale();
const site = useSite();
const inertiaPage = usePage();

const hallLabel = () => ml({ en: 'Congress Hall', mk: 'Конгресна Сала', sr: 'Kongresna Sala', tr: 'Kongre Salonu', sq: 'Salla e Kongresit' });
const roomLabel = () => ml({ en: 'Meeting Room', mk: 'Сала за Состаноци', sr: 'Sala za Sastanke', tr: 'Toplantı Salonu', sq: 'Sallë Mbledhjesh' });

const gallery = computed(() => [
    'congress/Kongresnasala1-400x300.jpg',
    'congress/Kongresnasala4-400x300.jpg',
    'congress/Cinema-stylee-300-n-400x300.jpg',
    'congress/PFZ_0395pp-400x300.jpg',
    'congress/kongress.centar-gallery-5-400x300.jpg',
    'congress/kongress.centar-gallery-6-400x300.jpg',
    'congress/Kongresnisali123-pozadina-2-400x300.jpg',
    'congress/4c393ec8-81ca-48ec-ae86-9d7952352265-400x300.jpg',
].map((file, i) => ({ src: `img/${file}`, alt: `${hallLabel()} ${i + 1}` })));

const meetingImages = ['congress-rooms/DSC_2972-400x400.jpg', 'congress-rooms/DSC_3352-400x400.jpg', 'congress-rooms/DSC_7644-400x400.jpg'];

const setups = computed(() => [
    { key: 'cinema', name: t('congress.cinema') },
    { key: 'banquet', name: t('congress.banquette') },
    { key: 'classroom', name: t('congress.classroom') },
    { key: 'u', name: t('congress.u_style') },
    { key: 'reception', name: t('congress.reception') },
]);

// Display copy is Design A's own; classic's congress.* texts stay as body copy
const copy = {
    label: { en: 'Meetings & conferences', mk: 'Состаноци и конференции', sr: 'Sastanci i konferencije', tr: 'Toplantılar ve konferanslar', sq: 'Takime dhe konferenca' },
    lead: { en: 'Conferences for up to 1,500 people, in a hall that divides into four.', mk: 'Конференции до 1.500 луѓе, во сала што се дели на четири.', sr: 'Konferencije za do 1.500 ljudi, u sali koja se deli na četiri.', tr: 'Dörde bölünebilen bir salonda 1.500 kişiye kadar konferanslar.', sq: 'Konferenca deri në 1.500 veta, në një sallë që ndahet në katër.' },
    alt: { en: 'The congress hall set theatre-style with rows of blue chairs', mk: 'Конгресната сала поставена како кино, со редови сини столици', sr: 'Kongresna sala postavljena bioskopski, s redovima plavih stolica', tr: 'Sıra sıra mavi sandalyelerle tiyatro düzeninde kongre salonu', sq: 'Salla e kongreseve e rregulluar si kinema, me rreshta karrigesh blu' },
    intro: { en: 'Room for every format', mk: 'Простор за секој формат', sr: 'Prostor za svaki format', tr: 'Her format için alan', sq: 'Hapësirë për çdo format' },
    introText: {
        en: 'From a keynote for 1,500 to a board meeting for ten: one main hall that divides into four, and four smaller meeting rooms, under one roof with the hotel’s rooms and restaurant.',
        mk: 'Од пленарна сесија за 1.500 луѓе до состанок на управен одбор за десетмина: една главна сала што се дели на четири и четири помали сали за состаноци, под ист покрив со собите и ресторанот на хотелот.',
        sr: 'Od plenarne sesije za 1.500 ljudi do sastanka uprave za desetoro: jedna glavna sala koja se deli na četiri i četiri manje sale za sastanke, pod istim krovom sa sobama i restoranom hotela.',
        tr: '1.500 kişilik bir açılış konuşmasından on kişilik bir yönetim toplantısına: dörde bölünebilen bir ana salon ve dört küçük toplantı odası; hepsi otelin odaları ve restoranıyla aynı çatı altında.',
        sq: 'Nga një seancë plenare për 1.500 veta deri te një mbledhje bordi për dhjetë: një sallë kryesore që ndahet në katër dhe katër salla më të vogla takimesh, nën një çati me dhomat dhe restorantin e hotelit.',
    },
    setups: { en: 'Five ways to set the hall', mk: 'Пет начини за поставување на салата', sr: 'Pet načina postavke sale', tr: 'Salonu düzenlemenin beş yolu', sq: 'Pesë mënyra për të rregulluar sallën' },
    halls: { en: 'The halls', mk: 'Салите', sr: 'Sale', tr: 'Salonlar', sq: 'Sallat' },
};

const meetingPoints = computed(() => [t('congress.capacity_10_60'), t('congress.modern_av'), t('congress.high_speed_wifi'), t('congress.catering_available')]);
const equipment = computed(() => CONGRESS_EQUIPMENT[locale.value] || CONGRESS_EQUIPMENT.en);

// Floor-plan geometry (viewBox 0 0 120 120)
const range = (n) => Array.from({ length: n }, (_, i) => i);
const ring = (n, r, cx = 60, cy = 62) => range(n).map((i) => ({ x: cx + r * Math.sin((i / n) * Math.PI * 2), y: cy - r * Math.cos((i / n) * Math.PI * 2) }));

// Enquiry form: same route and fields as classic Congress.vue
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
                sq: 'Faleminderit për pyetjen tuaj! Do t\'ju kontaktojmë sa më shpejt të jetë e mundur.',
            });
            setTimeout(() => {
                showSuccess.value = false;
            }, 10000);
        },
    });
};
const err = (field) => form.errors[field] || '';
const aria = (field) => ({ 'aria-invalid': err(field) ? 'true' : null, 'aria-describedby': err(field) ? `cg-${field}-error` : null });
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
        :hide-booking-section="true"
        solid-header
    >
        <PageHero
            layout="stacked"
            src="img/congress/kongres-sala-banner.webp"
            :alt="ml(copy.alt)"
            :label="ml(copy.label)"
            :title="t('congress.hero_title')"
            :lead="ml(copy.lead)"
            position="50% 62%"
        >
            <template #actions>
                <a href="#enquiry" class="a-btn a-btn--solid">{{ t('congress.request_info') }} <Icon name="arrow" /></a>
            </template>
        </PageHero>

        <!-- Intro + capacities -->
        <section class="a-section a-tone-paper cg-intro" aria-labelledby="cg-intro-title">
            <div class="a-wrap a-grid cg-intro__grid">
                <div class="a-col cg-intro__head">
                    <SectionHead :title="ml(copy.intro)" size="h1" heading-id="cg-intro-title" />
                </div>
                <p v-reveal class="a-col a-lead cg-intro__lead">{{ ml(copy.introText) }}</p>
                <ul v-reveal:stagger class="a-col cg-intro__figures">
                    <li><KeyFigure value="1500" :label="t('congress.persons_conferences')" /></li>
                    <li><KeyFigure value="750" :label="t('congress.persons_banquets')" /></li>
                    <li><KeyFigure value="4" :label="t('congress.meeting_rooms')" /></li>
                </ul>
                <div v-reveal class="a-col cg-intro__note">
                    <svg class="cg-split" viewBox="0 0 120 64" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
                        <rect x=".5" y=".5" width="119" height="63" />
                        <path d="M30.5 1v62M60.5 1v62M90.5 1v62" stroke-dasharray="3 3" />
                    </svg>
                    <p class="a-muted">{{ t('congress.hall_division_text') }}</p>
                </div>
            </div>
        </section>

        <!-- Hall setups, drawn as floor plans -->
        <section class="a-section a-tone-cypress cg-setups" aria-labelledby="cg-setups-title">
            <div class="a-wrap">
                <SectionHead :title="ml(copy.setups)" heading-id="cg-setups-title" />
                <ul v-reveal:stagger class="cg-setups__list">
                    <li v-for="setup in setups" :key="setup.key" class="cg-setup">
                        <svg class="cg-setup__plan" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
                            <template v-if="setup.key === 'cinema'">
                                <path class="cg-accent" d="M22 14h76" stroke-width="2" />
                                <template v-for="r in range(5)" :key="`r${r}`">
                                    <circle v-for="c in range(7)" :key="`c${r}-${c}`" :cx="24 + c * 12" :cy="34 + r * 15" r="3.4" />
                                </template>
                            </template>
                            <template v-else-if="setup.key === 'banquet'">
                                <circle class="cg-accent" cx="60" cy="62" r="24" />
                                <circle v-for="(p, k) in ring(10, 36)" :key="k" :cx="p.x" :cy="p.y" r="4.2" />
                            </template>
                            <template v-else-if="setup.key === 'classroom'">
                                <path class="cg-accent" d="M22 14h76" stroke-width="2" />
                                <template v-for="r in range(3)" :key="`t${r}`">
                                    <rect :x="18" :y="30 + r * 28" width="38" height="7" />
                                    <rect :x="64" :y="30 + r * 28" width="38" height="7" />
                                    <circle v-for="c in range(3)" :key="`l${r}-${c}`" :cx="25 + c * 12" :cy="44 + r * 28" r="3.4" />
                                    <circle v-for="c in range(3)" :key="`r${r}-${c}`" :cx="71 + c * 12" :cy="44 + r * 28" r="3.4" />
                                </template>
                            </template>
                            <template v-else-if="setup.key === 'u'">
                                <path class="cg-accent" d="M30 14h60" stroke-width="2" />
                                <path d="M30 34v60h60V34h-9v51H39V34z" />
                                <circle v-for="k in range(5)" :key="`a${k}`" cx="22" :cy="40 + k * 12" r="3.4" />
                                <circle v-for="k in range(5)" :key="`b${k}`" cx="98" :cy="40 + k * 12" r="3.4" />
                                <circle v-for="k in range(4)" :key="`c${k}`" :cx="42 + k * 12" cy="102" r="3.4" />
                            </template>
                            <template v-else>
                                <circle v-for="(p, k) in [{ x: 32, y: 34 }, { x: 88, y: 34 }, { x: 60, y: 62 }, { x: 32, y: 90 }, { x: 88, y: 90 }]" :key="k" class="cg-accent" :cx="p.x" :cy="p.y" r="8" />
                                <template v-for="(p, k) in [{ x: 32, y: 34 }, { x: 88, y: 34 }, { x: 60, y: 62 }, { x: 32, y: 90 }, { x: 88, y: 90 }]" :key="`g${k}`">
                                    <circle v-for="(q, j) in ring(4, 15, p.x, p.y)" :key="j" :cx="q.x" :cy="q.y" r="2.4" />
                                </template>
                            </template>
                        </svg>
                        <p class="cg-setup__name"><span>{{ setup.name }}</span></p>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Venue photographs -->
        <section class="a-section a-tone-paper cg-gallery" aria-labelledby="cg-gallery-title">
            <div class="a-wrap">
                <SectionHead :title="ml(copy.halls)" heading-id="cg-gallery-title" />
                <VenueGallery class="cg-gallery__grid" :images="gallery" :label="t('congress.gallery_title')" ratio="4/3" :columns="4" />
            </div>
        </section>

        <!-- Meeting rooms -->
        <section class="a-section a-tone-stone cg-rooms" aria-labelledby="cg-rooms-title">
            <div class="a-wrap a-grid cg-rooms__grid">
                <div class="a-col cg-rooms__text">
                    <SectionHead :title="t('congress.meeting_rooms')" heading-id="cg-rooms-title" />
                    <p v-reveal class="a-muted cg-rooms__desc">{{ t('congress.meeting_rooms_text') }}</p>
                    <ul v-reveal:stagger class="cg-rooms__points">
                        <li v-for="point in meetingPoints" :key="point"><span>{{ point }}</span></li>
                    </ul>
                </div>
                <div class="a-col cg-rooms__media">
                    <ImageFrame v-for="(file, i) in meetingImages" :key="file" :class="`cg-rooms__img cg-rooms__img--${i + 1}`" :src="`img/${file}`" :alt="`${roomLabel()} ${i + 1}`" ratio="1/1" sizes="(min-width: 900px) 22vw, 46vw" />
                </div>
            </div>
        </section>

        <!-- Equipment -->
        <section class="a-section a-tone-cypress cg-equip" aria-labelledby="cg-equip-title">
            <div class="a-wrap">
                <SectionHead :title="t('congress.additional_equipment')" heading-id="cg-equip-title" />
                <ol v-reveal:stagger class="cg-equip__list">
                    <li v-for="item in equipment" :key="item"><span>{{ item }}</span></li>
                </ol>
            </div>
        </section>

        <!-- Enquiry -->
        <section id="enquiry" class="a-section a-tone-paper cg-form" aria-labelledby="cg-form-title">
            <div class="a-wrap a-grid cg-form__grid">
                <div class="a-col cg-form__head">
                    <SectionHead :title="t('congress.request_info')" heading-id="cg-form-title" />
                    <p v-reveal class="a-muted cg-form__intro">{{ t('congress.form_intro') }}</p>
                    <dl v-reveal="120" class="cg-form__direct">
                        <div v-if="site.contact?.email_sales || site.contact?.email">
                            <dt class="a-label">{{ ml(S.sales) }}</dt>
                            <dd><a :href="`mailto:${site.contact.email_sales || site.contact.email}`" class="a-inline-link">{{ site.contact.email_sales || site.contact.email }}</a></dd>
                        </div>
                        <div v-if="site.contact?.phone">
                            <dt class="a-label">{{ ml(S.call) }}</dt>
                            <dd><a :href="site.contact.phone_href" class="a-inline-link">{{ site.contact.phone }}</a></dd>
                        </div>
                    </dl>
                </div>

                <div class="a-col cg-form__body">
                    <Notice v-if="showSuccess" tone="success" class="cg-form__ok">{{ successMessage }}</Notice>
                    <form class="a-form a-form--2" novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <Field id="cg-name" :label="`${t('congress.your_name')} *`" :error="err('name')">
                            <input id="cg-name" v-model="form.name" class="a-input" type="text" autocomplete="name" required v-bind="aria('name')">
                        </Field>
                        <Field id="cg-email" :label="`${t('congress.your_email')} *`" :error="err('email')">
                            <input id="cg-email" v-model="form.email" class="a-input" type="email" autocomplete="email" required v-bind="aria('email')">
                        </Field>
                        <Field id="cg-subject" :label="`${t('congress.subject')} *`" :error="err('subject')" class="a-span-2">
                            <input id="cg-subject" v-model="form.subject" class="a-input" type="text" required v-bind="aria('subject')">
                        </Field>
                        <Field id="cg-message" :label="`${t('congress.your_message')} *`" :error="err('message')" class="a-span-2">
                            <textarea id="cg-message" v-model="form.message" class="a-input" rows="5" required v-bind="aria('message')"></textarea>
                        </Field>
                        <div class="a-span-2 cg-form__submit">
                            <button type="submit" class="a-btn a-btn--solid" :disabled="form.processing">
                                {{ form.processing ? t('congress.sending') : t('congress.send_inquiry') }} <Icon name="arrow" />
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <VenueNext
            href="/celebrations"
            :title="t('nav.celebrations')"
            :text="ml({ en: 'Weddings, anniversaries and family celebrations for up to 750 guests.', mk: 'Свадби, годишнини и семејни прослави за до 750 гости.', sr: 'Venčanja, godišnjice i porodične proslave za do 750 gostiju.', tr: '750 kişiye kadar düğünler, yıl dönümleri ve aile kutlamaları.', sq: 'Dasma, përvjetorë dhe festa familjare deri në 750 të ftuar.' })"
            image="img/celebrations/celebrations-banner.webp"
            tone="stone"
        />
    </Layout>
</template>

<style scoped>
/* Intro */
.cg-intro__grid { row-gap: 32px; }
.cg-intro__lead { max-width: 26em; }
.cg-intro__figures { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 40px var(--a-gap); margin-top: clamp(24px, 4vw, 72px); }
.cg-intro__note { display: grid; grid-template-columns: 96px minmax(0, 1fr); gap: 24px; align-items: center; margin-top: 16px; }
.cg-split { width: 96px; height: auto; color: var(--a-accent); }
@media (min-width: 640px) { .cg-intro__figures { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (min-width: 900px) {
    .cg-intro__head { grid-column: 1 / span 8; }
    .cg-intro__lead { grid-column: 7 / span 6; margin-top: clamp(8px, 2vw, 32px); }
    .cg-intro__figures { grid-column: 1 / -1; }
    .cg-intro__note { grid-column: 7 / span 6; grid-template-columns: 120px minmax(0, 1fr); }
    .cg-split { width: 120px; }
}

/* Setups */
.cg-setups__list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); margin-top: clamp(40px, 5vw, 80px); border-top: 1px solid var(--a-rule-strong); border-left: 1px solid var(--a-rule); }
.cg-setup { display: grid; gap: 18px; padding: clamp(20px, 2.4vw, 36px); border-right: 1px solid var(--a-rule); border-bottom: 1px solid var(--a-rule); }
.cg-setup:last-child { grid-column: 1 / -1; }
.cg-setup__plan { width: min(100%, 150px); height: auto; justify-self: center; margin-block: 8px; color: rgba(245, 241, 234, .82); transition: color .5s var(--a-ease), transform .8s var(--a-ease); }
.cg-setup__plan .cg-accent { color: var(--a-accent); stroke: var(--a-accent); }
.cg-setup:hover .cg-setup__plan { color: var(--a-paper); transform: scale(1.04); }
.cg-setup__name { display: flex; gap: 12px; align-items: baseline; font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: var(--a-fs-h4); line-height: 1.2; }
.cg-setup__name .a-index { font-family: var(--a-sans); }
@media (min-width: 900px) {
    .cg-setups__list { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    .cg-setup:last-child { grid-column: auto; }
    .cg-setup__plan { margin-block: 24px 12px; }
}

/* Gallery */
.cg-gallery__grid { margin-top: clamp(40px, 5vw, 80px); }

/* Meeting rooms */
.cg-rooms__grid { row-gap: 56px; align-items: center; }
.cg-rooms__text { display: grid; gap: 28px; align-content: start; }
.cg-rooms__desc { max-width: 32em; }
.cg-rooms__points { border-top: 1px solid var(--a-rule-strong); }
.cg-rooms__points li { display: flex; gap: 14px; align-items: baseline; padding: 14px 0; border-bottom: 1px solid var(--a-rule); }
.cg-rooms__media { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--a-gap); align-items: start; }
.cg-rooms__img--2 { margin-top: 28%; }
.cg-rooms__img--3 { margin-top: -22%; width: 82%; justify-self: end; }
@media (min-width: 900px) {
    .cg-rooms__text { grid-column: 1 / span 5; }
    .cg-rooms__media { grid-column: 7 / span 6; }
}

/* Equipment */
.cg-equip__list { display: grid; gap: 0 var(--a-gap); margin-top: clamp(40px, 5vw, 72px); border-top: 1px solid var(--a-rule-strong); }
.cg-equip__list li { display: flex; align-items: center; padding: 16px 0 15px; border-bottom: 1px solid var(--a-rule); }
@media (min-width: 640px) { .cg-equip__list { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 1100px) { .cg-equip__list { grid-template-columns: repeat(4, minmax(0, 1fr)); } .cg-equip__list li { min-height: 76px; } }

/* Form */
.cg-form__grid { row-gap: 56px; }
.cg-form__head { display: grid; gap: 28px; align-content: start; }
.cg-form__intro { max-width: 30em; }
.cg-form__direct { display: grid; gap: 18px; padding-top: 24px; border-top: 1px solid var(--a-rule); }
.cg-form__direct dd { margin-top: 4px; overflow-wrap: anywhere; }
.cg-form__ok { margin-bottom: 32px; }
.cg-form__submit { margin-top: 8px; }
@media (min-width: 900px) {
    .cg-form__head { grid-column: 1 / span 5; position: sticky; top: calc(var(--a-header-h) + 32px); align-self: start; }
    .cg-form__body { grid-column: 7 / span 6; }
}
</style>
