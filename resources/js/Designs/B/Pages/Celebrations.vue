<script setup>
import { computed, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '../Layout.vue';
import { useB } from '../composables/useB';
import { vReveal, vCount } from '../directives';
import PageHero from '../Components/PageHero.vue';
import SectionHead from '../Components/SectionHead.vue';
import RevealText from '../Components/RevealText.vue';
import VenueGallery from '../Components/VenueGallery.vue';
import EnquiryBand from '../Components/EnquiryBand.vue';
import Field from '../Components/Field.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';

defineProps({
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, page, site, L } = useB();
const c = (key) => t(`celebrations.${key}`);

// Same route, fields and honeypot as classic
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
            successMessage.value = page.props.flash?.success || c('success_message');
            setTimeout(() => { showSuccess.value = false; }, 10000);
        },
    });
};

const eventTypes = [
    { value: 'wedding', key: 'wedding' },
    { value: 'anniversary', key: 'anniversary' },
    { value: 'birthday', key: 'birthday' },
    { value: 'corporate', key: 'corporate_event' },
    { value: 'other', key: 'other' },
];

// Classic's included services, with line glyphs
const included = computed(() => [
    { key: 'sparkling_wine', glyph: '<path d="M6.8 3h4.4l-.5 4.8a1.7 1.7 0 0 1-3.4 0z"/><path d="M9 9.6V19M6.5 19h5"/><path d="M13.3 3h4.4l-.5 4.8a1.7 1.7 0 0 1-3.4 0z"/><path d="M15.5 9.6V19M13 19h5"/><path d="M12.2 1.6l.3.9M10.4 2.2l.5.6M14 2.2l-.5.6"/>' },
    { key: 'flower_arrangements', glyph: '<circle cx="12" cy="8" r="2.1"/><path d="M12 5.9c0-2 1.3-3 2.5-2.6 1.3.5 1.2 2.3-.6 3.1M12 5.9c0-2-1.3-3-2.5-2.6-1.3.5-1.2 2.3.6 3.1M14 8.6c1.9.6 2.5 2 1.8 3.1-.8 1-2.5.6-2.9-1.2M10 8.6c-1.9.6-2.5 2-1.8 3.1.8 1 2.5.6 2.9-1.2"/><path d="M12 10.1V21M12 17.2c-2.4 0-3.9-1.4-4.4-3.4M12 15.6c2 0 3.4-1 3.9-2.7"/>' },
    { key: 'brides_cake', glyph: '<path d="M5 20.5v-7h14v7M3.5 20.5h17"/><path d="M5 16.2c1.2 1 2.3 1 3.5 0s2.3-1 3.5 0 2.3 1 3.5 0 2.3-1 3.5 0"/><path d="M8 13.5V9.6h8v3.9M12 9.6V6.8"/><path d="M12 3.2c.9 1 .9 2.1 0 3.2-.9-1.1-.9-2.2 0-3.2z"/>' },
    { key: 'chair_covers', glyph: '<path d="M7.6 3h8.8l-.5 8.6H8.1z"/><path d="M6 11.6h12v3.2H6zM7.4 14.8l-1 6.2M16.6 14.8l1 6.2"/><path d="M12 7.2l-2.3-1.4v2.8zM12 7.2l2.3-1.4v2.8z"/>' },
    { key: 'candles', glyph: '<path d="M7.6 21v-9.6h3.2V21M13.2 21V8.4h3.2V21M5.5 21h13"/><path d="M9.2 9.6c-.8-.8-.8-1.7 0-2.7.8 1 .8 1.9 0 2.7zM14.8 6.6c-.8-.8-.8-1.7 0-2.7.8 1 .8 1.9 0 2.7z"/>' },
]);


const gallery = computed(() => [
    'celebrations/svadba-1-400x340.jpg',
    'celebrations/svadba2-400x340.jpeg',
    'celebrations/svadba-3-400x340.jpeg',
    'celebrations/svadba4-pozadina-1-400x340.jpg',
    'celebrations/foaje-400x340.jpg',
    'celebrations/foajematicno4-400x340.jpg',
    'celebrations/foajematicno5-400x340.jpg',
    'celebrations/IMG_9336-400x340.jpeg',
].map((file, i) => ({ src: `img/${file}`, alt: `${ml({ en: 'Celebration', mk: 'Прослава', sr: 'Proslava', tr: 'Kutlama', sq: 'Festim' })} ${i + 1}` })));

const C = computed(() => ({
    lead: ml({
        en: 'Weddings, anniversaries and family celebrations for up to 750 guests.',
        mk: 'Свадби, годишнини и семејни прослави за до 750 гости.',
        sr: 'Venčanja, godišnjice i porodične proslave za do 750 gostiju.',
        tr: '750 misafire kadar düğün, yıl dönümü ve aile kutlamaları.',
        sq: 'Dasma, përvjetore dhe festa familjare deri në 750 të ftuar.',
    }),
    statement: ml({ en: 'A banquet hall that seats 750.', mk: 'Банкет сала за 750 гости.', sr: 'Banket sala za 750 gostiju.', tr: '750 kişilik bir ziyafet salonu.', sq: 'Një sallë banketi për 750 të ftuar.' }),
    intro: ml({
        en: 'Weddings, anniversaries, birthdays and corporate dinners, prepared by the hotel’s own kitchen and banquet team.',
        mk: 'Свадби, годишнини, родендени и корпоративни вечери, подготвени од кујната и банкет тимот на хотелот.',
        sr: 'Venčanja, godišnjice, rođendani i korporativne večere, koje pripremaju kuhinja i banket tim hotela.',
        tr: 'Düğünler, yıl dönümleri, doğum günleri ve kurumsal yemekler; otelin kendi mutfağı ve ziyafet ekibi tarafından hazırlanır.',
        sq: 'Dasma, përvjetore, ditëlindje dhe darka korporative, të përgatitura nga kuzhina dhe ekipi i banketeve të hotelit.',
    }),
    included: ml({ en: 'Included in every wedding package', mk: 'Вклучено во секој свадбен пакет', sr: 'Uključeno u svaki svadbeni paket', tr: 'Her düğün paketine dahil', sq: 'Të përfshira në çdo paketë dasme' }),
    gallery: ml({ en: 'Gallery', mk: 'Галерија', sr: 'Galerija', tr: 'Galeri', sq: 'Galeria' }),
    orCall: ml({ en: 'or call', mk: 'или јавете се на', sr: 'ili pozovite', tr: 'veya arayın', sq: 'ose telefononi' }),
}));
const salesEmail = computed(() => site.value.contact?.email_sales || site.value.contact?.email || '');
const required = computed(() => ml({ en: '* required', mk: '* задолжително', sr: '* obavezno', tr: '* zorunlu', sq: '* e detyrueshme' }));
</script>

<template>
    <Layout
        :title="seo?.title || c('page_title')"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
        :hideBookingSection="true"
    >
        <PageHero
            image="img/celebrations/celebrations-banner.webp"
            :alt="ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' })"
            pos="50% 60%"
            pos-mobile="55% 60%"
            :eyebrow="site.site_name || ''"
            :title="c('hero_title')"
            :lead="C.lead"
            size="tall"
        >
            <div class="b-hero__actions">
                <Btn href="#contact-form" size="lg" :label="c('plan_your_event')" icon="arrow-down" />
                <a v-if="site.contact?.phone_href" :href="site.contact.phone_href" class="b-textlink">{{ C.orCall }}&nbsp;<span>{{ site.contact.phone }}</span></a>
            </div>
        </PageHero>

        <!-- ============ INTRO + 750 ============ -->
        <section class="b-section b-tone-night b-ce-intro">
            <div class="b-wrap b-grid">
                <div class="b-ce-intro__text">
                    <RevealText tag="h2" class="b-h2" :text="C.statement" />
                    <p v-reveal class="b-ce-intro__lead">{{ C.intro }}</p>
                </div>
                <div class="b-ce-intro__num" aria-hidden="true">
                    <span v-count="750" class="b-ce-750__value">750</span>
                    <p class="b-ce-750__label">{{ c('guests') }}</p>
                </div>
            </div>
        </section>

        <!-- ============ 02 · WHAT'S INCLUDED (programme) ============ -->
        <section class="b-section b-tone-bone b-ce-inc" style="padding-top: clamp(56px, 7vw, 110px)">
            <div class="b-wrap">
                <SectionHead :title="C.included" />
                <ol class="b-ce-prog">
                    <li v-for="(item, i) in included" :key="item.key" v-reveal class="b-ce-prog__item" :style="{ '--d': i }">
                        <span class="b-ce-prog__node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" v-html="item.glyph"></svg></span>
                        <p class="b-ce-prog__text">{{ c(item.key) }}</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ============ 03 · GALLERY ============ -->
        <section class="b-section b-tone-night">
            <div class="b-wrap">
                <SectionHead :title="C.gallery" />
            </div>
            <VenueGallery :images="gallery" layout="rail" :label="C.gallery" sizes="(min-width: 1024px) 340px, 76vw" />
        </section>

        <!-- ============ 05 · ENQUIRY ============ -->
        <EnquiryBand id="contact-form" :title="c('plan_your_event')" :text="c('form_intro')">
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
                    <Field id="ce_name" :label="`${c('your_name')} *`" :error="form.errors.name" v-slot="f">
                        <input id="ce_name" v-model="form.name" type="text" class="b-input" autocomplete="name" required v-bind="f.attrs">
                    </Field>
                    <Field id="ce_email" :label="`${c('your_email')} *`" :error="form.errors.email" v-slot="f">
                        <input id="ce_email" v-model="form.email" type="email" class="b-input" autocomplete="email" required v-bind="f.attrs">
                    </Field>
                    <Field id="ce_phone" :label="c('phone')" :error="form.errors.phone" v-slot="f">
                        <input id="ce_phone" v-model="form.phone" type="tel" class="b-input" autocomplete="tel" v-bind="f.attrs">
                    </Field>
                    <Field id="ce_type" :label="c('event_type')" :error="form.errors.event_type" v-slot="f">
                        <select id="ce_type" v-model="form.event_type" class="b-input" v-bind="f.attrs">
                            <option value="">{{ c('select_event_type') }}</option>
                            <option v-for="type in eventTypes" :key="type.value" :value="type.value">{{ c(type.key) }}</option>
                        </select>
                    </Field>
                    <Field id="ce_date" :label="c('event_date')" :error="form.errors.event_date" v-slot="f">
                        <input id="ce_date" v-model="form.event_date" type="date" class="b-input" v-bind="f.attrs">
                    </Field>
                    <Field id="ce_guests" :label="c('number_of_guests')" :error="form.errors.guests" v-slot="f">
                        <input id="ce_guests" v-model="form.guests" type="number" min="1" max="750" inputmode="numeric" class="b-input" v-bind="f.attrs">
                    </Field>
                </div>
                <Field id="ce_message" :label="`${c('your_message')} *`" :error="form.errors.message" v-slot="f">
                    <textarea id="ce_message" v-model="form.message" class="b-input" rows="6" required v-bind="f.attrs"></textarea>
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
/* Celebrations — page layout */
.b-ce-intro .b-grid { row-gap: clamp(40px, 6vw, 72px); align-items: end; }
.b-ce-intro__text { display: grid; gap: clamp(18px, 2.4vw, 30px); align-content: start; }
.b-ce-intro__lead { max-width: 48ch; font-size: var(--b-fs-lead); line-height: 1.5; color: var(--b-fg-soft); }
.b-ce-intro__num { display: grid; justify-items: stretch; gap: 14px; container-type: inline-size; }
.b-ce-750 { position: relative; transform-origin: 100% 100%; }
.b-ce-750__value {
    position: relative;
    display: block;
    text-align: right;
    font-family: var(--b-font-display);
    font-size: min(36cqi, 16rem);
    font-weight: 300;
    line-height: 0.8;
    letter-spacing: -0.07em;
    color: var(--b-bone);
    font-variant-numeric: tabular-nums;
}
.b-ce-750__sun { position: absolute; z-index: 0; left: 0; top: -30%; width: 38%; color: var(--b-bone); opacity: 0.08; }
.b-ce-750__label { text-align: right; color: var(--b-fg-muted); font-size: 1rem; }
@media (min-width: 1024px) {
    .b-ce-intro__text { grid-column: 1 / span 6; }
    .b-ce-intro__num { grid-column: 7 / -1; }
}


/* Programme (included services) */
.b-ce-prog { position: relative; display: grid; gap: 0; }
.b-ce-prog::before { content: ''; position: absolute; left: 28px; top: 28px; bottom: 28px; width: 1px; background: var(--b-line-strong); }
.b-ce-prog__item { position: relative; display: grid; grid-template-columns: 56px minmax(0, 1fr); grid-template-areas: 'node text' 'node text'; column-gap: 20px; row-gap: 6px; padding: 14px 0 22px; }
.b-ce-prog__node {
    grid-area: node;
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: var(--b-sun);
    color: var(--b-night);
    box-shadow: 0 0 0 8px var(--b-bone);
    transition: transform var(--b-dur) var(--b-ease), background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease);
}
.b-ce-prog__node svg { width: 50%; height: 50%; }
.b-ce-prog__item .b-index { grid-area: idx; align-self: end; }
.b-ce-prog__text { grid-area: text; max-width: 26ch; font-family: var(--b-font-display); font-size: clamp(1.05rem, 1.5vw, 1.4rem); font-weight: 500; letter-spacing: -0.025em; line-height: 1.2; }
@media (min-width: 1024px) {
    .b-ce-prog { grid-template-columns: repeat(5, minmax(0, 1fr)); column-gap: clamp(16px, 2vw, 32px); }
    .b-ce-prog::before { left: 0; right: 0; top: 40px; bottom: auto; width: auto; height: 1px; }
    .b-ce-prog__item { grid-template-columns: none; grid-template-areas: 'node' 'text'; row-gap: 22px; padding: 12px 0 0; align-content: start; }
    .b-ce-prog__node { width: clamp(56px, 4.6vw, 72px); height: clamp(56px, 4.6vw, 72px); }
    .b-ce-prog__item .b-index { margin-top: 10px; }
}
@media (hover: hover) {
    .b-ce-prog__item:hover .b-ce-prog__node { background: var(--b-night); color: var(--b-sun); transform: rotate(-10deg) scale(1.06); }
}

/* Why us */
.b-ce-why { display: grid; border-top: 1px solid var(--b-line-strong); }
@media (min-width: 900px) { .b-ce-why { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
.b-ce-why__item { position: relative; display: grid; gap: 14px; align-content: start; padding: clamp(24px, 3vw, 40px) clamp(0px, 2vw, 32px) clamp(28px, 3vw, 44px) 0; border-bottom: 1px solid var(--b-line); }
@media (min-width: 900px) { .b-ce-why__item + .b-ce-why__item { padding-left: clamp(16px, 2vw, 32px); border-left: 1px solid var(--b-line); } }
.b-ce-why__item::before { content: ''; position: absolute; left: 0; right: 0; top: -1px; height: 3px; background: var(--b-night); transform: scaleX(0); transform-origin: 0 50%; transition: transform var(--b-dur-slow) var(--b-ease); }
.b-ce-why__num { font-family: var(--b-font-display); font-size: clamp(4rem, 8vw, 7.5rem); font-weight: 200; line-height: 0.8; letter-spacing: -0.07em; margin-bottom: clamp(12px, 3vw, 40px); }
.b-ce-why__title { font-size: clamp(1.3rem, 2vw, 1.9rem); font-weight: 500; letter-spacing: -0.03em; }
.b-ce-why__text { max-width: 38ch; color: var(--b-fg-soft); }
@media (hover: hover) { .b-ce-why__item:hover::before { transform: none; } }

@media (max-width: 639px) { .b-ce-hero-call, .b-ce-hero-sub { display: none !important; } }
</style>
