<script setup>
// Celebrations & Banquet Hall: the softest of the venue pages — centred type, an arched window as
// the recurring frame, warm photographs. Classic's texts (celebrations.*), the 750-guest capacity,
// what every wedding package includes, the gallery and the enquiry form (POST /celebrations/contact,
// classic's fields + Honeypot).
import { computed, ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import DateField from '../Components/DateField.vue';
import Field from '../Components/Field.vue';
import Icon from '../Components/Icon.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import KeyFigure from '../Components/KeyFigure.vue';
import Notice from '../Components/Notice.vue';
import SectionHead from '../Components/SectionHead.vue';
import VenueGallery from '../Components/VenueGallery.vue';
import VenueNext from '../Components/VenueNext.vue';
import { indexLabel, todayISO } from '../lib/format';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';

defineProps({
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();
const inertiaPage = usePage();

const photoLabel = () => ml({ en: 'Celebration', mk: 'Прослава', sr: 'Proslava', tr: 'Kutlama', sq: 'Festim' });

const gallery = computed(() => [
    'celebrations/svadba-1-400x340.jpg',
    'celebrations/svadba2-400x340.jpeg',
    'celebrations/svadba-3-400x340.jpeg',
    'celebrations/svadba4-pozadina-1-400x340.jpg',
    'celebrations/foaje-400x340.jpg',
    'celebrations/foajematicno4-400x340.jpg',
    'celebrations/foajematicno5-400x340.jpg',
    'celebrations/IMG_9336-400x340.jpeg',
].map((file, i) => ({ src: `img/${file}`, alt: `${photoLabel()} ${i + 1}` })));

const included = computed(() => ['sparkling_wine', 'flower_arrangements', 'brides_cake', 'chair_covers', 'candles'].map((key) => t(`celebrations.${key}`)));

const reasons = computed(() => [
    { title: t('celebrations.elegant_spaces'), text: t('celebrations.elegant_spaces_desc') },
    { title: t('celebrations.expert_team'), text: t('celebrations.expert_team_desc') },
    { title: t('celebrations.custom_packages'), text: t('celebrations.custom_packages_desc') },
]);

const eventTypes = [
    { value: 'wedding', labelKey: 'wedding' },
    { value: 'anniversary', labelKey: 'anniversary' },
    { value: 'birthday', labelKey: 'birthday' },
    { value: 'corporate', labelKey: 'corporate_event' },
    { value: 'other', labelKey: 'other' },
];

// Enquiry form: same route and fields as classic Celebrations.vue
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
            setTimeout(() => {
                showSuccess.value = false;
            }, 10000);
        },
    });
};
const err = (field) => form.errors[field] || '';
const aria = (field) => ({ 'aria-invalid': err(field) ? 'true' : null, 'aria-describedby': err(field) ? `cel-${field}-error` : null });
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
        :hide-booking-section="true"
    >
        <PageHero
            src="img/celebrations/celebrations-banner.webp"
            :alt="ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' })"
            :label="t('celebrations.hero_subtitle')"
            :title="t('celebrations.hero_title')"
            position="50% 55%"
        >
            <template #actions>
                <a href="#enquiry" class="a-btn a-btn--light">{{ t('celebrations.plan_your_event') }} <Icon name="arrow" /></a>
            </template>
        </PageHero>

        <!-- Intro -->
        <section class="a-section a-tone-paper cel-intro" aria-labelledby="cel-intro-title">
            <div class="a-wrap">
                <SectionHead :label="t('celebrations.unforgettable_moments')" :title="t('celebrations.leading_venue')" size="h1" align="center" heading-id="cel-intro-title" />
                <p v-reveal="120" class="a-lead cel-intro__lead">{{ t('celebrations.intro_text') }}</p>
                <div class="a-grid cel-intro__stage">
                    <ImageFrame class="cel-intro__side" src="img/celebrations/foajematicno4-400x340.jpg" :alt="`${photoLabel()} — ${t('celebrations.elegant_spaces')}`" ratio="4/5" sizes="(min-width: 900px) 20vw, 40vw" />
                    <ImageFrame class="cel-arch cel-intro__arch" src="img/tennis-restaurant/IMG_8753-prp6uzwtgs0wq8y7xcdjftwjbwyvk1dwtmjwmw6bns.webp" :alt="t('celebrations.wedding')" ratio="4/5" position="46% 50%" sizes="(min-width: 900px) 28vw, 80vw" />
                    <div v-reveal="160" class="cel-intro__figure">
                        <KeyFigure value="750" :label="t('celebrations.guests')" size="xl" />
                    </div>
                </div>
            </div>
        </section>

        <!-- Included in every wedding package -->
        <section class="a-section a-tone-stone cel-incl" aria-labelledby="cel-incl-title">
            <div class="a-wrap a-grid cel-incl__grid">
                <div class="a-col cel-incl__head">
                    <SectionHead :label="t('celebrations.whats_included')" :title="t('celebrations.wedding_packages')" heading-id="cel-incl-title" />
                </div>
                <ol v-reveal:stagger class="a-col cel-incl__list">
                    <li v-for="(item, i) in included" :key="item">
                        <span class="a-index">{{ indexLabel(i + 1) }}</span>
                        <span class="cel-incl__text">{{ item }}</span>
                    </li>
                </ol>
            </div>
        </section>

        <!-- Gallery -->
        <section class="a-section a-tone-paper cel-gallery" aria-labelledby="cel-gallery-title">
            <div class="a-wrap">
                <SectionHead :label="t('celebrations.our_gallery')" :title="t('celebrations.gallery_title')" heading-id="cel-gallery-title" />
                <VenueGallery class="cel-gallery__grid" :images="gallery" :label="t('celebrations.gallery_title')" ratio="6/5" :columns="4" />
            </div>
        </section>

        <!-- Why us -->
        <section class="a-section a-tone-cypress cel-why" aria-labelledby="cel-why-title">
            <div class="a-wrap">
                <SectionHead :label="t('celebrations.why_choose_us')" :title="t('celebrations.perfect_venue')" align="center" heading-id="cel-why-title" />
                <ul v-reveal:stagger class="cel-why__list">
                    <li v-for="(item, i) in reasons" :key="item.title" class="cel-why__item">
                        <span class="a-num cel-why__num" aria-hidden="true">{{ indexLabel(i + 1) }}</span>
                        <h3 class="a-h3">{{ item.title }}</h3>
                        <p class="a-muted">{{ item.text }}</p>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Enquiry -->
        <section id="enquiry" class="a-section a-tone-paper cel-form" aria-labelledby="cel-form-title">
            <div class="a-wrap a-grid cel-form__grid">
                <div class="a-col cel-form__head">
                    <SectionHead :label="t('celebrations.get_in_touch')" :title="t('celebrations.plan_your_event')" heading-id="cel-form-title" />
                    <p v-reveal class="a-muted cel-form__intro">{{ t('celebrations.form_intro') }}</p>
                    <ImageFrame class="cel-arch cel-form__arch" src="img/celebrations/svadba4-pozadina-1-400x340.jpg" alt="" ratio="3/4" sizes="(min-width: 900px) 18vw, 40vw" />
                    <dl class="cel-form__direct">
                        <div v-if="site.contact?.phone">
                            <dt class="a-label">{{ ml(S.call) }}</dt>
                            <dd><a :href="site.contact.phone_href" class="a-inline-link">{{ site.contact.phone }}</a></dd>
                        </div>
                        <div v-if="site.contact?.email_sales || site.contact?.email">
                            <dt class="a-label">{{ ml(S.sales) }}</dt>
                            <dd><a :href="`mailto:${site.contact.email_sales || site.contact.email}`" class="a-inline-link">{{ site.contact.email_sales || site.contact.email }}</a></dd>
                        </div>
                    </dl>
                </div>

                <div class="a-col cel-form__body">
                    <Notice v-if="showSuccess" tone="success" class="cel-form__ok">{{ successMessage }}</Notice>
                    <form class="a-form a-form--2" novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <Field id="cel-name" :label="`${t('celebrations.your_name')} *`" :error="err('name')">
                            <input id="cel-name" v-model="form.name" class="a-input" type="text" autocomplete="name" required v-bind="aria('name')">
                        </Field>
                        <Field id="cel-email" :label="`${t('celebrations.your_email')} *`" :error="err('email')">
                            <input id="cel-email" v-model="form.email" class="a-input" type="email" autocomplete="email" required v-bind="aria('email')">
                        </Field>
                        <Field id="cel-phone" :label="t('celebrations.phone')" :error="err('phone')">
                            <input id="cel-phone" v-model="form.phone" class="a-input" type="tel" autocomplete="tel" v-bind="aria('phone')">
                        </Field>
                        <Field id="cel-event_type" :label="t('celebrations.event_type')" :error="err('event_type')">
                            <select id="cel-event_type" v-model="form.event_type" class="a-input" v-bind="aria('event_type')">
                                <option value="">{{ t('celebrations.select_event_type') }}</option>
                                <option v-for="type in eventTypes" :key="type.value" :value="type.value">{{ t(`celebrations.${type.labelKey}`) }}</option>
                            </select>
                        </Field>
                        <div class="a-field">
                            <DateField id="cel-event_date" v-model="form.event_date" :label="t('celebrations.event_date')" :min="todayISO()" :invalid="!!err('event_date')" :describedby="err('event_date') ? 'cel-event_date-error' : null" />
                            <p v-if="err('event_date')" id="cel-event_date-error" class="a-field__error" role="alert">{{ err('event_date') }}</p>
                        </div>
                        <Field id="cel-guests" :label="t('celebrations.number_of_guests')" :error="err('guests')">
                            <input id="cel-guests" v-model="form.guests" class="a-input" type="number" inputmode="numeric" min="1" max="750" v-bind="aria('guests')">
                        </Field>
                        <Field id="cel-message" :label="`${t('celebrations.your_message')} *`" :error="err('message')" class="a-span-2">
                            <textarea id="cel-message" v-model="form.message" class="a-input" rows="5" required v-bind="aria('message')"></textarea>
                        </Field>
                        <div class="a-span-2 cel-form__submit">
                            <button type="submit" class="a-btn a-btn--solid" :disabled="form.processing">
                                {{ form.processing ? t('celebrations.sending') : t('celebrations.send_inquiry') }} <Icon name="arrow" />
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <VenueNext href="/restaurant" :title="t('restaurant.title')" :text="t('restaurant.description')" image="img/restaurant/restaurant_hero.webp" tone="stone" />
    </Layout>
</template>

<style scoped>
/* The arched window: the page's recurring frame */
.cel-arch :deep(.a-frame__box) { border-radius: 999px 999px 0 0; }

/* Intro */
.cel-intro__lead { max-width: 30em; margin: clamp(28px, 3vw, 44px) auto 0; text-align: center; color: var(--a-fg-muted); }
.cel-intro__stage { margin-top: clamp(56px, 7vw, 120px); row-gap: 32px; align-items: end; }
.cel-intro__arch { grid-column: 1 / -1; width: 78%; justify-self: center; }
.cel-intro__side { grid-column: 1 / span 3; grid-row: 2; }
.cel-intro__figure { grid-column: 4 / span 3; grid-row: 2; align-self: start; }
@media (min-width: 900px) {
    .cel-intro__stage { align-items: center; }
    .cel-intro__side { grid-column: 1 / span 3; grid-row: 1; align-self: end; margin-bottom: 8%; }
    .cel-intro__arch { grid-column: 5 / span 4; grid-row: 1; width: 100%; }
    .cel-intro__figure { grid-column: 10 / span 3; grid-row: 1; align-self: start; margin-top: 18%; }
}

/* Included */
.cel-incl__grid { row-gap: 48px; }
.cel-incl__list { border-top: 1px solid var(--a-rule-strong); counter-reset: none; }
.cel-incl__list li { display: grid; grid-template-columns: 3em minmax(0, 1fr); align-items: baseline; padding: 22px 0 20px; border-bottom: 1px solid var(--a-rule); }
.cel-incl__text { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: clamp(1.375rem, 1.15rem + .9vw, 2rem); line-height: 1.2; text-wrap: balance; }
@media (min-width: 900px) {
    .cel-incl__head { grid-column: 1 / span 5; position: sticky; top: calc(var(--a-header-h) + 32px); align-self: start; }
    .cel-incl__list { grid-column: 7 / span 6; }
}

/* Gallery */
.cel-gallery__grid { margin-top: clamp(40px, 5vw, 80px); }

/* Why us */
.cel-why__list { display: grid; gap: 0 var(--a-gap); margin-top: clamp(40px, 5vw, 80px); }
.cel-why__item { display: grid; gap: 14px; justify-items: center; text-align: center; padding: 36px 8px 40px; border-top: 1px solid var(--a-rule); }
.cel-why__item p { max-width: 24em; }
.cel-why__num { font-size: 1.75rem; line-height: 1; color: var(--a-accent); margin-bottom: 8px; }
@media (min-width: 900px) {
    .cel-why__list { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .cel-why__item { padding: 44px clamp(16px, 2vw, 40px) 8px; border-top: 0; border-left: 1px solid var(--a-rule); }
    .cel-why__item:first-child { border-left: 0; }
}

/* Form */
.cel-form__grid { row-gap: 56px; }
.cel-form__head { display: grid; gap: 28px; align-content: start; justify-items: start; }
.cel-form__intro { max-width: 30em; }
.cel-form__arch { width: min(46%, 220px); }
.cel-form__direct { display: grid; gap: 18px; width: 100%; padding-top: 24px; border-top: 1px solid var(--a-rule); }
.cel-form__direct dd { margin-top: 4px; overflow-wrap: anywhere; }
.cel-form__ok { margin-bottom: 32px; }
.cel-form__submit { margin-top: 8px; }
.cel-form .a-field > .a-date { padding-top: 0; }
@media (max-width: 899px) { .cel-form__arch { display: none; } }
@media (min-width: 900px) {
    .cel-form__head { grid-column: 1 / span 5; }
    .cel-form__body { grid-column: 7 / span 6; }
}
</style>
