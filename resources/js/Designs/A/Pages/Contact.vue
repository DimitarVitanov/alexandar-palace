<script setup>
// Design A · contact. Same props and contact form (POST /contacts, honeypot) as classic Contact.
import { ref, computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import IconFeature from '@/Designs/A/Components/IconFeature.vue';
import Field from '@/Designs/A/Components/Field.vue';
import Alert from '@/Designs/A/Components/Alert.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useSite } from '@/composables/useSite';
import { useLocale } from '@/composables/useLocale';
import { usePhotos } from '@/Designs/A/lib/photos';
import { useCopy } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    page: Object,
    sections: { type: Object, default: () => ({}) },
    rooms: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const inertiaPage = usePage();
const site = useSite();
const copy = useCopy();
const photo = usePhotos();

// config/designs.php → heroes.a.Contact
const HERO = 'img/about-us-modified.webp';
const hero = computed(() => props.sections?.hero || {});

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
            setTimeout(() => { showSuccess.value = false; }, 10000);
        },
    });
};
const hasErrors = computed(() => Object.keys(form.errors).length > 0);

// Map: a static card first; Google Maps only loads when asked (keeps the page fast)
const mapLoaded = ref(false);

const distances = computed(() => [
    { value: '23 km', place: t('contact.airport'), note: `30 ${t('contact.minutes')}` },
    { value: '5 km', place: t('contact.railway_station'), note: `10 ${t('contact.minutes')}` },
    { value: '5 km', place: t('contact.bus_station'), note: `10 ${t('contact.minutes')}` },
    { value: '3 km', place: t('contact.city_center'), note: `7 ${t('contact.minutes')}` },
    { value: '0.1 km', place: t('contact.city_park'), note: `1 ${t('contact.minute')}` },
    { value: '110 km', place: t('contact.ski_center_mavrovo'), note: t('contact.hotel_bistra') },
    { value: '185 km', place: t('contact.ohrid_lake'), note: t('contact.hotel_metropol') },
    { value: '47 km', place: `${t('contact.border_with')} ${t('contact.serbia')}`, note: '' },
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
    >
        <PageHero
            :image="HERO"
            position="50% 62%"
            :alt="ml({ en: 'Hotel Aleksandar Palace by day', mk: 'Хотел Александар Палас преку ден', sr: 'Hotel Aleksandar Palace danju', tr: 'Gündüz Hotel Aleksandar Palace', sq: 'Hotel Aleksandar Palace gjatë ditës' })"
            :label="hero.subtitle || t('contact.hero_subtitle')"
            :title="hero.title || t('contact.hero_title')"
            :text="ml({ en: 'Our reception is open around the clock, every day of the year.', mk: 'Нашата рецепција е отворена деноноќно, секој ден во годината.', sr: 'Naša recepcija radi 24 sata, svakog dana u godini.', tr: 'Resepsiyonumuz yılın her günü 24 saat açıktır.', sq: 'Recepsioni ynë është i hapur gjatë gjithë kohës, çdo ditë të vitit.' })"
            :crumbs="[{ label: hero.title || t('contact.hero_title') }]"
            :overlap="false"
        />

        <section class="a-section a-bg-ivory" aria-labelledby="a-contact-title">
            <div class="a-container">
                <div class="a-split" style="align-items: start">
                    <div v-reveal>
                        <SectionHeading :label="ml({ en: 'Write to us', mk: 'Пишете ни', sr: 'Pišite nam', tr: 'Bize yazın', sq: 'Na shkruani' })" :text="ml({ en: 'Send us a message and our team will reply as soon as possible.', mk: 'Испратете ни порака и нашиот тим ќе ви одговори што е можно поскоро.', sr: 'Pošaljite nam poruku i naš tim će vam odgovoriti u najkraćem roku.', tr: 'Bize bir mesaj gönderin, ekibimiz en kısa sürede yanıt versin.', sq: 'Na dërgoni një mesazh dhe ekipi ynë do t’ju përgjigjet sa më shpejt.' })">
                            <template #title><span id="a-contact-title">{{ t('contact.get_in_touch') }}</span></template>
                        </SectionHeading>
                        <ul class="a-contact-list">
                            <li>
                                <IconFeature layout="inline" icon="pin" :title="t('contact.address')">
                                    <template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template>
                                </IconFeature>
                            </li>
                            <li v-if="site.contact?.phone">
                                <IconFeature layout="inline" icon="phone" :title="t('contact.phone')">
                                    <a :href="site.contact.phone_href">{{ site.contact.phone }}</a>
                                    <template v-if="site.contact.reception_hours"><br>{{ site.contact.reception_hours }}</template>
                                </IconFeature>
                            </li>
                            <li>
                                <IconFeature layout="inline" icon="mail" :title="t('contact.email_label')">
                                    <template v-if="site.contact?.email"><a :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a><br></template>
                                    <template v-if="site.contact?.email_sales"><a :href="`mailto:${site.contact.email_sales}`">{{ site.contact.email_sales }}</a><br></template>
                                    <a v-if="site.contact?.email_spa" :href="`mailto:${site.contact.email_spa}`">{{ site.contact.email_spa }}</a>
                                </IconFeature>
                            </li>
                            <li v-if="site.social?.facebook || site.social?.instagram">
                                <IconFeature layout="inline" icon="globe" :title="copy.followUs">
                                    <a v-if="site.social?.instagram" :href="site.social.instagram" target="_blank" rel="noopener">Instagram</a>
                                    <template v-if="site.social?.instagram && site.social?.facebook"> · </template>
                                    <a v-if="site.social?.facebook" :href="site.social.facebook" target="_blank" rel="noopener">Facebook</a>
                                </IconFeature>
                            </li>
                        </ul>
                    </div>

                    <div class="a-panel" v-reveal="1">
                        <h3 class="a-h3">{{ ml({ en: 'Send a message', mk: 'Испратете порака', sr: 'Pošaljite poruku', tr: 'Mesaj gönderin', sq: 'Dërgoni një mesazh' }) }}</h3>
                        <Alert v-if="showSuccess" tone="success" style="margin-top: 24px">{{ successMessage }}</Alert>
                        <Alert v-if="hasErrors" tone="error" style="margin-top: 24px">
                            <template v-for="(error, key) in form.errors" :key="key">{{ error }}<br></template>
                        </Alert>
                        <form style="margin-top: 32px" @submit.prevent="submit">
                            <Honeypot v-model="form.website" />
                            <div class="a-form-grid">
                                <Field id="name_contact" :label="t('contact.name')" :error="form.errors.name">
                                    <input id="name_contact" v-model="form.name" class="a-input" type="text" autocomplete="given-name" required>
                                </Field>
                                <Field id="lastname_contact" :label="t('contact.last_name')" :error="form.errors.lastname">
                                    <input id="lastname_contact" v-model="form.lastname" class="a-input" type="text" autocomplete="family-name">
                                </Field>
                                <Field id="email_contact" :label="t('contact.email')" :error="form.errors.email">
                                    <input id="email_contact" v-model="form.email" class="a-input" type="email" autocomplete="email" required>
                                </Field>
                                <Field id="phone_contact" :label="t('contact.telephone')" :error="form.errors.phone">
                                    <input id="phone_contact" v-model="form.phone" class="a-input" type="tel" autocomplete="tel">
                                </Field>
                                <Field id="message_contact" :label="t('contact.message')" :error="form.errors.message" full>
                                    <textarea id="message_contact" v-model="form.message" class="a-textarea" rows="6" required></textarea>
                                </Field>
                            </div>
                            <div class="a-form-foot">
                                <Button type="submit" variant="gold" size="lg" arrow :disabled="form.processing">{{ t('contact.submit') }}</Button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map (loads Google Maps on request) -->
        <section class="a-mapcard" aria-labelledby="a-map-title">
            <img v-if="!mapLoaded" v-defer v-bind="photo('twilight', '100vw')" alt="" loading="lazy" decoding="async">
            <iframe v-if="mapLoaded && site.contact?.map_embed_url" :src="site.contact.map_embed_url" title="Hotel Aleksandar Palace on Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            <div v-if="!mapLoaded" class="a-mapcard__card">
                <p class="a-label a-label--ruled">{{ ml({ en: 'Location', mk: 'Локација', sr: 'Lokacija', tr: 'Konum', sq: 'Vendndodhja' }) }}</p>
                <h2 id="a-map-title">{{ ml({ en: 'Find us in Skopje', mk: 'Најдете нè во Скопје', sr: 'Pronađite nas u Skoplju', tr: 'Bizi Üsküp’te bulun', sq: 'Na gjeni në Shkup' }) }}</h2>
                <p><template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template></p>
                <div class="a-actions">
                    <Button v-if="site.contact?.map_embed_url" variant="gold" icon="pin" @click="mapLoaded = true">{{ ml({ en: 'Show the map', mk: 'Прикажи ја мапата', sr: 'Prikaži mapu', tr: 'Haritayı göster', sq: 'Shfaq hartën' }) }}</Button>
                    <Button v-if="site.contact?.map_url" :href="site.contact.map_url" variant="outline" external>{{ copy.directions }}</Button>
                </div>
            </div>
            <h2 v-else id="a-map-title" class="a-sr-only">{{ ml({ en: 'Map', mk: 'Мапа', sr: 'Mapa', tr: 'Harita', sq: 'Harta' }) }}</h2>
        </section>

        <!-- Distances -->
        <section class="a-section a-bg-navy" aria-labelledby="a-dist-title">
            <div class="a-container">
                <SectionHeading align="split" tone="light" :label="ml({ en: 'Getting here', mk: 'Како да стигнете', sr: 'Kako do nas', tr: 'Ulaşım', sq: 'Si të vini' })" :text="ml({ en: 'On the right bank of the Vardar, next to the city park and about 3 km from the center of Skopje.', mk: 'На десниот брег на Вардар, до градскиот парк и на околу 3 км од центарот на Скопје.', sr: 'Na desnoj obali Vardara, pored gradskog parka i oko 3 km od centra Skoplja.', tr: 'Vardar’ın sağ kıyısında, şehir parkının yanında ve Üsküp merkezine yaklaşık 3 km uzaklıkta.', sq: 'Në bregun e djathtë të Vardarit, pranë parkut të qytetit dhe rreth 3 km nga qendra e Shkupit.' })">
                    <template #title><span id="a-dist-title">{{ ml({ en: 'Distances from the hotel', mk: 'Растојанија од хотелот', sr: 'Udaljenosti od hotela', tr: 'Otele uzaklıklar', sq: 'Distancat nga hoteli' }) }}</span></template>
                </SectionHeading>
                <ul class="a-distances">
                    <li v-for="(d, i) in distances" :key="i" v-reveal="i % 4">
                        <strong>{{ d.value }}</strong>
                        <span>{{ d.place }}</span>
                        <em v-if="d.note">{{ d.note }}</em>
                    </li>
                </ul>
                <p class="a-text" style="margin-top: 32px; color: var(--a-on-dark-muted); font-size: .875rem">
                    {{ t('contact.border_with') }}: {{ t('contact.serbia') }} 47 km · {{ t('contact.bulgaria') }} 134 km · {{ t('contact.greece') }} 160 km · {{ t('contact.albania') }} 192 km
                </p>
                <p class="a-text" style="margin-top: 8px; color: var(--a-on-dark-muted); font-size: .875rem">
                    {{ t('contact.airport_timetable') }}: <a href="https://www.airports.com.mk" target="_blank" rel="noopener" style="color: var(--a-gold-light); border-bottom: 1px solid currentColor">airports.com.mk</a>
                </p>
            </div>
        </section>
    </Layout>
</template>
