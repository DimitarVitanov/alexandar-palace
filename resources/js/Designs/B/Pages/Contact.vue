<script setup>
import { computed, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '../Layout.vue';
import { useB, pad } from '../composables/useB';
import { vReveal } from '../directives';
import PageHero from '../Components/PageHero.vue';
import SectionHead from '../Components/SectionHead.vue';
import Field from '../Components/Field.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';
import SunMark from '../Components/SunMark.vue';

const props = defineProps({
    page: Object,
    sections: Object,
    rooms: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, page, site, L } = useB();
const hero = computed(() => props.sections?.hero);

// Same route, fields and honeypot as classic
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
            successMessage.value = page.props.flash?.success || t('contact.success_message');
            setTimeout(() => { showSuccess.value = false; }, 10000);
        },
    });
};

const emails = computed(() => [site.value.contact?.email, site.value.contact?.email_sales, site.value.contact?.email_spa].filter(Boolean));
const coords = computed(() => {
    const lat = Number(site.value.contact?.latitude);
    const lng = Number(site.value.contact?.longitude);
    return lat && lng ? `${lat.toFixed(4)}° N · ${lng.toFixed(4)}° E` : '';
});

// Distances (classic Contact page values and texts)
const distances = computed(() => [
    { km: '23', label: t('contact.airport'), note: `30 ${t('contact.minutes')}` },
    { km: '5', label: t('contact.railway_station'), note: `10 ${t('contact.minutes')}` },
    { km: '5', label: t('contact.bus_station'), note: `10 ${t('contact.minutes')}` },
    { km: '3', label: t('contact.city_center'), note: `7 ${t('contact.minutes')}` },
    { km: '0.1', label: t('contact.city_park'), note: `1 ${t('contact.minute')}` },
    { km: '110', label: t('contact.ski_center_mavrovo'), note: t('contact.hotel_bistra') },
    { km: '185', label: t('contact.ohrid_lake'), note: t('contact.hotel_metropol') },
    { km: '47', label: `${t('contact.border_with')} ${t('contact.serbia')}`, note: '' },
    { km: '134', label: `${t('contact.border_with')} ${t('contact.bulgaria')}`, note: '' },
    { km: '160', label: `${t('contact.border_with')} ${t('contact.greece')}`, note: '' },
    { km: '192', label: `${t('contact.border_with')} ${t('contact.albania')}`, note: '' },
]);
</script>

<template>
    <Layout
        :title="seo?.title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
    >
        <PageHero
            image="img/about-us-modified.webp"
            alt="Hotel Aleksandar Palace"
            pos="80% 80%"
            pos-mobile="40% 60%"
            :title="hero?.title || t('contact.hero_title')"
            :eyebrow="hero?.subtitle || t('contact.hero_subtitle')"
            max="13rem"
        >
            <template #top>{{ L.city }} · {{ site.contact?.country || 'MK' }}</template>
            <template #meta><span class="b-num">{{ coords }}</span></template>
        </PageHero>

        <section class="b-section b-section--after-hero b-tone-night">
            <div class="b-wrap b-grid b-ct">
                <!-- Channels -->
                <div class="b-ct__info">
                    <div v-if="site.contact?.phone" v-reveal class="b-ct__block">
                        <p class="b-label b-muted"><span class="b-index">01</span>&nbsp; {{ t('contact.phone') }}</p>
                        <a :href="site.contact.phone_href" class="b-ct__big b-link">{{ site.contact.phone }}</a>
                        <p v-if="site.contact.reception_hours" class="b-label b-muted"><span class="b-dot b-dot--pulse"></span>&nbsp; {{ L.reception }} · {{ site.contact.reception_hours }}</p>
                    </div>
                    <div v-if="emails.length" v-reveal class="b-ct__block" style="--d: 1">
                        <p class="b-label b-muted"><span class="b-index">02</span>&nbsp; {{ t('contact.email_label') }}</p>
                        <ul class="b-ct__mails">
                            <li v-for="mail in emails" :key="mail"><a :href="`mailto:${mail}`" class="b-link">{{ mail }}</a></li>
                        </ul>
                    </div>
                    <div v-reveal class="b-ct__block" style="--d: 2">
                        <p class="b-label b-muted"><span class="b-index">03</span>&nbsp; {{ t('contact.address') }}</p>
                        <address class="b-ct__addr"><template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template></address>
                        <a v-if="site.contact?.map_url" :href="site.contact.map_url" target="_blank" rel="noopener" class="b-more">{{ L.directions }} <Icon name="arrow-up-right" class="b-more__icon" /></a>
                    </div>
                    <div v-if="site.social?.instagram || site.social?.facebook" v-reveal class="b-ct__block" style="--d: 3">
                        <p class="b-label b-muted"><span class="b-index">04</span>&nbsp; {{ L.follow }}</p>
                        <div class="b-menu__social">
                            <a v-if="site.social?.facebook" :href="site.social.facebook" target="_blank" rel="noopener" class="b-icon-btn" aria-label="Facebook"><Icon name="facebook" /></a>
                            <a v-if="site.social?.instagram" :href="site.social.instagram" target="_blank" rel="noopener" class="b-icon-btn" aria-label="Instagram"><Icon name="instagram" /></a>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="b-ct__form b-tone-bone">
                    <h2 class="b-h2">{{ t('contact.get_in_touch') }}</h2>
                    <p v-if="showSuccess" class="b-alert b-alert--ok" role="status"><Icon name="check" />{{ successMessage }}</p>
                    <form class="b-form" autocomplete="off" @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <div class="b-form__row b-form__row--2">
                            <Field id="name_contact" :label="t('contact.name')" :error="form.errors.name" v-slot="f">
                                <input id="name_contact" v-model="form.name" type="text" class="b-input" autocomplete="given-name" required v-bind="f.attrs">
                            </Field>
                            <Field id="lastname_contact" :label="t('contact.last_name')" :error="form.errors.lastname" v-slot="f">
                                <input id="lastname_contact" v-model="form.lastname" type="text" class="b-input" autocomplete="family-name" v-bind="f.attrs">
                            </Field>
                            <Field id="email_contact" :label="t('contact.email')" :error="form.errors.email" v-slot="f">
                                <input id="email_contact" v-model="form.email" type="email" class="b-input" autocomplete="email" required v-bind="f.attrs">
                            </Field>
                            <Field id="phone_contact" :label="t('contact.telephone')" :error="form.errors.phone" v-slot="f">
                                <input id="phone_contact" v-model="form.phone" type="tel" class="b-input" autocomplete="tel" v-bind="f.attrs">
                            </Field>
                        </div>
                        <Field id="message_contact" :label="t('contact.message')" :error="form.errors.message" v-slot="f">
                            <textarea id="message_contact" v-model="form.message" class="b-input" rows="5" required v-bind="f.attrs"></textarea>
                        </Field>
                        <p v-if="form.errors.website" class="b-field__error" role="alert"><Icon name="alert" />{{ form.errors.website }}</p>
                        <div>
                            <Btn type="submit" size="lg" :label="t('contact.submit')" :disabled="form.processing" />
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Map -->
        <section v-if="site.contact?.map_embed_url" class="b-section b-tone-night" style="padding-top: 0">
            <div class="b-wrap">
                <div v-reveal="'clip'" class="b-map">
                    <iframe title="Hotel Aleksandar Palace on Google Maps" :src="site.contact.map_embed_url" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
                <div class="b-ct__mapbar b-label">
                    <span><SunMark class="b-ct__pin" /> {{ site.site_name }}</span>
                    <span class="b-num b-muted">{{ coords }}</span>
                </div>
            </div>
        </section>

        <!-- Distances -->
        <section class="b-section b-tone-bone">
            <div class="b-wrap">
                <SectionHead index="05" :eyebrow="L.city" :title="ml({ en: 'Distances', mk: 'Растојанија', sr: 'Udaljenosti', tr: 'Mesafeler', sq: 'Distancat' })">
                    <template #aside>
                        <a href="https://www.airports.com.mk" target="_blank" rel="noopener" class="b-more">{{ t('contact.airport_timetable') }} <Icon name="arrow-up-right" class="b-more__icon" /></a>
                    </template>
                </SectionHead>
                <ol class="b-dist">
                    <li v-for="(d, i) in distances" :key="i" v-reveal :style="{ '--d': i % 4 }">
                        <span class="b-index">{{ pad(i + 1) }}</span>
                        <p class="b-dist__km"><span class="b-num">{{ d.km }}</span><sup>km</sup></p>
                        <p class="b-dist__label">{{ d.label }}</p>
                        <p v-if="d.note" class="b-label b-muted">{{ d.note }}</p>
                    </li>
                </ol>
            </div>
        </section>
    </Layout>
</template>

<style>
.b-ct { row-gap: clamp(56px, 8vw, 96px); }
@media (min-width: 1024px) {
    .b-ct__info { grid-column: 1 / span 5; }
    .b-ct__form { grid-column: 7 / -1; align-self: start; }
}
.b-ct__info { display: grid; gap: clamp(36px, 4vw, 56px); align-content: start; }
.b-ct__block { display: grid; gap: 14px; justify-items: start; padding-top: 18px; border-top: 1px solid var(--b-line); }
.b-ct__big { font-family: var(--b-font-display); font-size: clamp(1.6rem, 3.2vw, 2.9rem); font-weight: 500; letter-spacing: -0.04em; line-height: 1.1; }
.b-ct__mails { display: grid; gap: 6px; font-size: clamp(1.05rem, 1.5vw, 1.35rem); }
.b-ct__mails a { overflow-wrap: anywhere; }
.b-ct__addr { font-style: normal; font-size: clamp(1.05rem, 1.5vw, 1.35rem); line-height: 1.45; }
.b-ct__form { display: grid; gap: clamp(24px, 3vw, 36px); padding: clamp(22px, 4vw, 56px); border-radius: var(--b-r-lg); }
.b-ct__mapbar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 12px; margin-top: 16px; }
.b-ct__mapbar > span { display: inline-flex; align-items: center; gap: 10px; }
.b-ct__pin { width: 20px; height: 20px; color: var(--b-sun); }

.b-dist { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); border-top: 1px solid var(--b-line); }
@media (min-width: 768px) { .b-dist { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (min-width: 1280px) { .b-dist { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.b-dist li { display: grid; gap: 8px; align-content: start; padding: 20px 16px 26px 0; border-bottom: 1px solid var(--b-line); }
.b-dist__km { margin-top: 10px; font-family: var(--b-font-display); font-size: clamp(2.4rem, 5vw, 4.6rem); font-weight: 600; letter-spacing: -0.05em; line-height: 0.9; }
.b-dist__km .b-num { font-family: inherit; }
.b-dist__km sup { margin-left: 0.15em; font-family: var(--b-font-mono); font-size: 0.75rem; font-weight: 500; letter-spacing: 0.06em; vertical-align: 2.4em; }
.b-dist__label { font-weight: 500; line-height: 1.3; }
</style>
