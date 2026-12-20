<script setup>
// Contact · full-screen twilight hero, details beside the message form (POST /contacts, same fields
// as classic), a dark map, and the distances from the classic page.
import { ref, computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import Field from '../Components/Field.vue';
import Button from '../Components/Button.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';

const props = defineProps({
    page: Object,
    sections: { type: [Object, Array], default: () => ({}) },
    rooms: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
});

const inertiaPage = usePage();
const heroImg = useHero();
const { t, ml, s, site, siteName } = useB();
const hero = computed(() => (Array.isArray(props.sections) ? null : props.sections?.hero));

const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    name: '',
    lastname: '',
    email: '',
    phone: '',
    message: '',
});
const sent = ref('');
const submit = () => {
    form.post('/contacts', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            sent.value = inertiaPage.props.flash?.success || t('contact.success_message');
            setTimeout(() => { sent.value = ''; }, 10000);
        },
    });
};
const err = (key) => form.errors[key] || '';

const copy = computed(() => ({
    heroAlt: ml({ en: 'Hotel Alexandar Palace lit at twilight', mk: 'Хотел Александар Палас осветлен во самрак', sr: 'Hotel Alexandar Palace osvetljen u sumrak', tr: 'Alacakaranlıkta ışıklandırılmış Alexandar Palace Otel', sq: 'Hotel Alexandar Palace i ndriçuar në muzg' }),
    heroText: ml({ en: 'On the right bank of the Vardar, beside the city park. Reception is open around the clock.', mk: 'На десниот брег на Вардар, покрај Градскиот парк. Рецепцијата работи деноноќно.', sr: 'Na desnoj obali Vardara, pored Gradskog parka. Recepcija radi non-stop.', tr: 'Vardar\'ın sağ kıyısında, Şehir Parkı\'nın yanında. Resepsiyon 24 saat açıktır.', sq: 'Në bregun e djathtë të Vardarit, pranë Parkut të Qytetit. Recepsioni është i hapur gjatë gjithë kohës.' }),
    writeTitle: ml({ en: 'Write to us', mk: 'Пишете ни', sr: 'Pišite nam', tr: 'Bize yazın', sq: 'Na shkruani' }),
    reservations: ml({ en: 'Reservations & information', mk: 'Резервации и информации', sr: 'Rezervacije i informacije', tr: 'Rezervasyon ve bilgi', sq: 'Rezervime dhe informacione' }),
    sales: ml({ en: 'Sales & events', mk: 'Продажба и настани', sr: 'Prodaja i događaji', tr: 'Satış ve etkinlikler', sq: 'Shitje dhe evente' }),
    spa: ml({ en: 'Spa', mk: 'Спа', sr: 'Spa', tr: 'Spa', sq: 'Spa' }),
    mapTitle: ml({ en: 'Find us', mk: 'Пронајдете нè', sr: 'Pronađite nas', tr: 'Bizi bulun', sq: 'Na gjeni' }),
    gettingLabel: ml({ en: 'Getting here', mk: 'Како да стигнете', sr: 'Kako do nas', tr: 'Ulaşım', sq: 'Si të vini' }),
    gettingTitle: ml({ en: 'Distances from the hotel', mk: 'Растојанија од хотелот', sr: 'Udaljenosti od hotela', tr: 'Otelden mesafeler', sq: 'Distancat nga hoteli' }),
    borders: ml({ en: 'Borders', mk: 'Граници', sr: 'Granice', tr: 'Sınırlar', sq: 'Kufijtë' }),
}));

const min = (n) => `${n} ${n === 1 ? t('contact.minute') : t('contact.minutes')}`;
const distances = computed(() => [
    { place: t('contact.city_park'), value: `0.1 km · ${min(1)}` },
    { place: t('contact.city_center'), value: `3 km · ${min(7)}` },
    { place: t('contact.railway_station'), value: `5 km · ${min(10)}` },
    { place: t('contact.bus_station'), value: `5 km · ${min(10)}` },
    { place: t('contact.airport'), value: `23 km · ${min(30)}` },
    { place: t('contact.ski_center_mavrovo'), value: `${t('contact.hotel_bistra')} · 110 km` },
    { place: t('contact.ohrid_lake'), value: `${t('contact.hotel_metropol')} · 185 km` },
]);
const borders = computed(() => [
    { place: t('contact.serbia'), value: '47 km' },
    { place: t('contact.bulgaria'), value: '134 km' },
    { place: t('contact.greece'), value: '160 km' },
    { place: t('contact.albania'), value: '192 km' },
]);
</script>

<template>
    <Layout
        :title="seo?.title" :description="seo?.description" :keywords="seo?.keywords"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
        hide-booking-section
    >
        <PageHero :image="heroImg(asset('img/library/hotel-twilight.webp'))" :alt="copy.heroAlt"
                  :label="hero?.subtitle || t('contact.hero_subtitle')" :title="hero?.title || t('contact.hero_title')"
                  :text="copy.heroText" position="50% 45%" mobile-position="48% 50%" />

        <!-- Details + form -->
        <section class="b-section" aria-labelledby="b-contact-title">
            <div class="b-container b-contact">
                <div class="b-contact__info">
                    <SectionTitle id="b-contact-title" :label="siteName" :title="t('contact.get_in_touch')" />
                    <dl v-reveal class="b-contact__list b-stagger">
                        <div>
                            <dt class="b-label">{{ t('contact.address') }}</dt>
                            <dd>
                                <template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template>
                                <br><a v-if="site.contact?.map_url" :href="site.contact.map_url" target="_blank" rel="noopener" class="b-link" style="margin-top: 6px">{{ s.directions }}</a>
                            </dd>
                        </div>
                        <div>
                            <dt class="b-label">{{ t('contact.phone') }}</dt>
                            <dd>
                                <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="b-contact__phone b-underline">{{ site.contact.phone }}</a>
                                <span class="b-meta" style="display: block; margin-top: 4px">{{ s.reception247 }}</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="b-label">{{ t('contact.email_label') }}</dt>
                            <dd class="b-contact__emails">
                                <span v-if="site.contact?.email"><small>{{ copy.reservations }}</small><a :href="`mailto:${site.contact.email}`" class="b-underline">{{ site.contact.email }}</a></span>
                                <span v-if="site.contact?.email_sales"><small>{{ copy.sales }}</small><a :href="`mailto:${site.contact.email_sales}`" class="b-underline">{{ site.contact.email_sales }}</a></span>
                                <span v-if="site.contact?.email_spa"><small>{{ copy.spa }}</small><a :href="`mailto:${site.contact.email_spa}`" class="b-underline">{{ site.contact.email_spa }}</a></span>
                            </dd>
                        </div>
                        <div v-if="site.social?.instagram || site.social?.facebook">
                            <dt class="b-label">{{ s.follow }}</dt>
                            <dd class="b-social" style="margin-top: 6px">
                                <a v-if="site.social?.instagram" :href="site.social.instagram" target="_blank" rel="noopener" class="b-underline">Instagram</a>
                                <a v-if="site.social?.facebook" :href="site.social.facebook" target="_blank" rel="noopener" class="b-underline">Facebook</a>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div v-reveal="{ delay: 150 }" class="b-contact__form b-reveal">
                    <h3 class="b-h3" style="margin-bottom: 40px">{{ copy.writeTitle }}</h3>
                    <p v-if="sent" class="b-note b-note--success" role="status" style="margin-bottom: 32px">{{ sent }}</p>
                    <form class="b-form b-form--2" novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <Field id="name_contact" :label="t('contact.name')" :error="err('name')" v-slot="f">
                            <input id="name_contact" v-model="form.name" type="text" class="b-input" autocomplete="given-name" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="lastname_contact" :label="t('contact.last_name')" :error="err('lastname')" v-slot="f">
                            <input id="lastname_contact" v-model="form.lastname" type="text" class="b-input" autocomplete="family-name" :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="email_contact" :label="t('contact.email')" :error="err('email')" v-slot="f">
                            <input id="email_contact" v-model="form.email" type="email" class="b-input" autocomplete="email" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="phone_contact" :label="t('contact.telephone')" :error="err('phone')" v-slot="f">
                            <input id="phone_contact" v-model="form.phone" type="tel" class="b-input" autocomplete="tel" :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                        </Field>
                        <Field id="message_contact" :label="t('contact.message')" :error="err('message')" span v-slot="f">
                            <textarea id="message_contact" v-model="form.message" class="b-input" rows="5" required :aria-invalid="f.invalid" :aria-describedby="f.errorId"></textarea>
                        </Field>
                        <div class="b-span-2" style="margin-top: 8px">
                            <Button type="submit" variant="sand" :disabled="form.processing">{{ t('contact.submit') }}</Button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Map -->
        <section v-if="site.contact?.map_embed_url" class="b-map" :aria-label="copy.mapTitle">
            <iframe :title="`${siteName} · Google Maps`" :src="site.contact.map_embed_url" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            <div class="b-map__card">
                <p class="b-label">{{ copy.mapTitle }}</p>
                <p style="margin-top: 10px; line-height: 1.6"><template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template></p>
                <a v-if="site.contact?.map_url" :href="site.contact.map_url" target="_blank" rel="noopener" class="b-link" style="margin-top: 8px">{{ s.directions }}</a>
            </div>
        </section>

        <!-- Distances -->
        <section class="b-section b-section--coal" aria-labelledby="b-distances">
            <div class="b-container b-distances">
                <SectionTitle id="b-distances" :label="copy.gettingLabel" :title="copy.gettingTitle" />
                <div>
                    <dl v-reveal class="b-specs b-stagger">
                        <div v-for="d in distances" :key="d.place"><dt>{{ d.place }}</dt><dd>{{ d.value }}</dd></div>
                    </dl>
                    <p class="b-label" style="margin: 48px 0 8px">{{ copy.borders }}</p>
                    <dl v-reveal class="b-specs b-stagger">
                        <div v-for="d in borders" :key="d.place"><dt>{{ t('contact.border_with') }} {{ d.place }}</dt><dd>{{ d.value }}</dd></div>
                    </dl>
                    <p class="b-meta" style="margin-top: 28px">
                        {{ t('contact.airport_timetable') }}:
                        <a href="https://www.airports.com.mk" target="_blank" rel="noopener" class="b-underline" style="color: var(--b-ink)">airports.com.mk</a>
                    </p>
                </div>
            </div>
        </section>
    </Layout>
</template>
