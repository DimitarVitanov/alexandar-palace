<script setup>
// Contact: details + form (POST /contacts, same fields as classic), map, distances (classic texts)
// and the availability panel (Layout).
import { computed, ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import Field from '../Components/Field.vue';
import Heading from '../Components/Heading.vue';
import Icon from '../Components/Icon.vue';
import Notice from '../Components/Notice.vue';
import SectionHead from '../Components/SectionHead.vue';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';

const props = defineProps({
    page: Object,
    sections: Object,
    rooms: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();
const inertiaPage = usePage();

const hero = computed(() => props.sections?.hero || null);

const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    name: '',
    lastname: '',
    email: '',
    phone: '',
    message: '',
});
const showSuccess = ref(false);
const successMessage = ref('');

const submit = () => {
    form.post('/contacts', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            showSuccess.value = true;
            successMessage.value = inertiaPage.props.flash?.success || t('contact.success_message');
            setTimeout(() => {
                showSuccess.value = false;
            }, 10000);
        },
    });
};

const err = (field) => form.errors[field] || '';
const aria = (field) => ({ 'aria-invalid': err(field) ? 'true' : null, 'aria-describedby': err(field) ? `${field}_contact-error` : null });

const emails = computed(() => [
    site.value.contact?.email ? { label: ml(S.general), value: site.value.contact.email } : null,
    site.value.contact?.email_sales ? { label: ml(S.sales), value: site.value.contact.email_sales } : null,
    site.value.contact?.email_spa ? { label: ml(S.spa), value: site.value.contact.email_spa } : null,
].filter(Boolean));

// The classic contact page's distances
const nearby = computed(() => [
    { name: t('contact.airport'), value: `23 km · 30 ${t('contact.minutes')}` },
    { name: t('contact.railway_station'), value: `5 km · 10 ${t('contact.minutes')}` },
    { name: t('contact.bus_station'), value: `5 km · 10 ${t('contact.minutes')}` },
    { name: t('contact.city_center'), value: `3 km · 7 ${t('contact.minutes')}` },
    { name: t('contact.city_park'), value: `0.1 km · 1 ${t('contact.minute')}` },
]);
const further = computed(() => [
    { name: t('contact.ski_center_mavrovo'), value: `${t('contact.hotel_bistra')} · 110 km` },
    { name: t('contact.ohrid_lake'), value: `${t('contact.hotel_metropol')} · 185 km` },
    { name: `${t('contact.border_with')} ${t('contact.serbia')}`, value: '47 km' },
    { name: `${t('contact.border_with')} ${t('contact.bulgaria')}`, value: '134 km' },
    { name: `${t('contact.border_with')} ${t('contact.greece')}`, value: '160 km' },
    { name: `${t('contact.border_with')} ${t('contact.albania')}`, value: '192 km' },
]);
</script>

<template>
    <Layout
        :title="seo?.title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
        :hide-booking-section="true"
    >
        <PageHero
            src="img/library/hotel-twilight.webp"
            :alt="ml({ en: 'The hotel at dusk, its facade lit against a violet sky', mk: 'Хотелот во самрак, со осветлена фасада под виолетово небо', sr: 'Hotel u sumrak, osvetljene fasade pod ljubičastim nebom', tr: 'Alacakaranlıkta otel, mor gökyüzü altında ışıklı cephesiyle', sq: 'Hoteli në muzg, me fasadën e ndriçuar nën qiellin vjollcë' })"
            :label="t('nav.contact')"
            :title="ml({ en: 'We are here, day and night.', mk: 'Тука сме, дење и ноќе.', sr: 'Tu smo, danju i noću.', tr: 'Gece gündüz buradayız.', sq: 'Jemi këtu, ditë e natë.' })"
            size="medium"
            position="42% 58%"
        />

        <!-- Details + form -->
        <section class="a-section a-tone-paper" aria-labelledby="touch-title">
            <div class="a-wrap a-grid contact-grid">
                <div class="a-col contact-info">
                    <div v-if="site.contact?.address_lines?.length" v-reveal class="contact-block">
                        <h2 class="a-label">{{ t('contact.address') }}</h2>
                        <address class="a-h3 contact-address">
                            <template v-for="(line, i) in site.contact.address_lines" :key="i"><br v-if="i">{{ line }}</template>
                        </address>
                        <a v-if="site.contact?.map_url" :href="site.contact.map_url" target="_blank" rel="noopener" class="a-link">
                            <span>{{ ml(S.openMap) }}</span><Icon name="arrow" />
                        </a>
                    </div>
                    <div v-if="site.contact?.phone" v-reveal="80" class="contact-block">
                        <h2 class="a-label">{{ t('contact.phone') }}</h2>
                        <a :href="site.contact.phone_href" class="a-h3 contact-big">{{ site.contact.phone }}</a>
                        <p v-if="site.contact?.reception_hours" class="a-small a-muted">{{ ml(S.reception) }} · {{ site.contact.reception_hours }}</p>
                    </div>
                    <div v-if="emails.length" v-reveal="140" class="contact-block">
                        <h2 class="a-label">{{ t('contact.email_label') }}</h2>
                        <dl class="contact-emails">
                            <div v-for="item in emails" :key="item.value">
                                <dt class="a-small a-muted">{{ item.label }}</dt>
                                <dd><a :href="`mailto:${item.value}`" class="a-inline-link">{{ item.value }}</a></dd>
                            </div>
                        </dl>
                    </div>
                    <div v-if="site.social?.facebook || site.social?.instagram" v-reveal="200" class="contact-block">
                        <h2 class="a-label">{{ ml(S.follow) }}</h2>
                        <div class="contact-social">
                            <a v-if="site.social?.instagram" :href="site.social.instagram" target="_blank" rel="noopener" class="a-link a-link--plain"><Icon name="instagram" /> Instagram</a>
                            <a v-if="site.social?.facebook" :href="site.social.facebook" target="_blank" rel="noopener" class="a-link a-link--plain"><Icon name="facebook" /> Facebook</a>
                        </div>
                    </div>
                </div>

                <div class="a-col contact-form-col">
                    <Heading id="touch-title" :text="ml({ en: 'Write to us', mk: 'Пишете ни', sr: 'Pišite nam', tr: 'Bize yazın', sq: 'Na shkruani' })" class="contact-form-col__title" />

                    <Notice v-if="showSuccess" tone="success" class="contact-success">{{ successMessage }}</Notice>

                    <form class="a-form a-form--2 contact-form" autocomplete="off" novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <Field id="name_contact" :label="t('contact.name')" :error="err('name')">
                            <input id="name_contact" v-model="form.name" class="a-input" type="text" autocomplete="given-name" required v-bind="aria('name')">
                        </Field>
                        <Field id="lastname_contact" :label="t('contact.last_name')" :error="err('lastname')">
                            <input id="lastname_contact" v-model="form.lastname" class="a-input" type="text" autocomplete="family-name" v-bind="aria('lastname')">
                        </Field>
                        <Field id="email_contact" :label="t('contact.email')" :error="err('email')">
                            <input id="email_contact" v-model="form.email" class="a-input" type="email" autocomplete="email" required v-bind="aria('email')">
                        </Field>
                        <Field id="phone_contact" :label="t('contact.telephone')" :error="err('phone')">
                            <input id="phone_contact" v-model="form.phone" class="a-input" type="tel" autocomplete="tel" v-bind="aria('phone')">
                        </Field>
                        <Field id="message_contact" :label="t('contact.message')" :error="err('message')" class="a-span-2">
                            <textarea id="message_contact" v-model="form.message" class="a-input" rows="5" required v-bind="aria('message')"></textarea>
                        </Field>
                        <div class="a-span-2 contact-submit">
                            <button type="submit" class="a-btn a-btn--solid" :disabled="form.processing">{{ t('contact.submit') }} <Icon name="arrow" /></button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Map -->
        <section v-if="site.contact?.map_embed_url" class="contact-map a-tone-stone" :aria-label="t('contact.address')">
            <iframe
                title="Hotel Aleksandar Palace on Google Maps"
                :src="site.contact.map_embed_url"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
            ></iframe>
        </section>

        <!-- Distances (classic texts) -->
        <section class="a-section a-tone-cypress contact-dist" aria-labelledby="dist-title">
            <div class="a-wrap a-grid">
                <div class="a-col" style="--W: 4">
                    <SectionHead :label="ml(S.gettingHere)" :title="ml(S.distances)" heading-id="dist-title" />
                    <a href="https://www.airports.com.mk" target="_blank" rel="noopener" class="a-link contact-dist__timetable">
                        <span>{{ t('contact.airport_timetable') }}</span><Icon name="arrow" />
                    </a>
                </div>
                <div class="a-col contact-dist__lists" style="--S: 6; --W: 7">
                    <ul v-reveal:stagger class="contact-dist__list">
                        <li v-for="item in nearby" :key="item.name"><span class="a-h4">{{ item.name }}</span><span class="a-label">{{ item.value }}</span></li>
                    </ul>
                    <ul v-reveal:stagger class="contact-dist__list">
                        <li v-for="item in further" :key="item.name"><span class="a-h4">{{ item.name }}</span><span class="a-label">{{ item.value }}</span></li>
                    </ul>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
.contact-grid { row-gap: 72px; }
.contact-info { display: grid; gap: 44px; align-content: start; }
.contact-block { display: grid; gap: 14px; justify-items: start; padding-top: 20px; border-top: 1px solid var(--a-rule); }
.contact-address { font-style: normal; }
.contact-big { color: var(--a-fg); }
.contact-emails { display: grid; gap: 12px; }
.contact-emails dd { margin-top: 2px; overflow-wrap: anywhere; }
.contact-social { display: flex; flex-wrap: wrap; gap: 8px 28px; }
.contact-form-col__title { margin: 18px 0 clamp(32px, 4vw, 56px); }
.contact-success { margin-bottom: 32px; }
.contact-submit { margin-top: 8px; }
@media (min-width: 900px) {
    .contact-info { grid-column: 1 / span 4; }
    .contact-form-col { grid-column: 6 / span 7; }
}

.contact-map { height: min(72vh, 640px); min-height: 380px; }
.contact-map iframe { display: block; width: 100%; height: 100%; border: 0; filter: grayscale(1) sepia(.18) contrast(.94) brightness(1.02); }

.contact-dist .a-grid { row-gap: 48px; }
.contact-dist__timetable { margin-top: 32px; }
.contact-dist__lists { display: grid; gap: 0 var(--a-gap); }
.contact-dist__list li { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: baseline; gap: 6px 20px; padding: 16px 0; border-bottom: 1px solid var(--a-rule); }
.contact-dist__list li .a-label { max-width: 15em; text-align: right; }
@media (min-width: 1100px) { .contact-dist__lists { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
</style>
