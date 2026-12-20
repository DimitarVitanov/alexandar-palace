<script setup>
// "Check availability" section (the classic BookingSection's job): heading + text + phone, then the
// dates/guests search. With online booking off it becomes "coming soon · call or write to us".
// Layout.vue renders it before the footer unless the page passes :hide-booking-section="true".
//
// <BookingPanel :section="sections?.booking" tone="stone" />
// Props: section (CMS { title, subtitle, content }), tone ('stone' | 'paper' | 'cypress').
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useSite } from '@/composables/useSite';
import ALink from './ALink.vue';
import Heading from './Heading.vue';
import Icon from './Icon.vue';
import StaySearch from './StaySearch.vue';
import { vReveal } from '../lib/motion';

const props = defineProps({
    section: { type: Object, default: null },
    tone: { type: String, default: 'stone' },
    id: { type: String, default: 'availability' },
});

const { t } = useI18n();
const { ml } = useLocale();
const { onlineBooking, comingSoon } = useOnlineBooking();
const site = useSite();

const label = computed(() => props.section?.subtitle || site.value.site_name || t('home.booking_small'));
const title = computed(() => props.section?.title || t('home.booking_title'));
const infoLabel = computed(() => ml({ en: 'Info and Bookings', mk: 'Информации и резервации', sr: 'Informacije i rezervacije', tr: 'Bilgi ve Rezervasyon', sq: 'Informacione dhe Rezervime' }));
</script>

<template>
    <section :id="id" class="a-section" :class="`a-tone-${tone}`" :aria-labelledby="`${id}-title`">
        <div class="a-wrap">
            <div class="a-grid a-booking-panel">
                <div class="a-col" style="--W: 6">
                    <p v-reveal class="a-label">{{ label }}</p>
                    <Heading :id="`${id}-title`" class="a-booking-panel__title" :text="onlineBooking ? title : comingSoon.title" />
                </div>
                <div class="a-col a-booking-panel__text" style="--S: 8; --W: 5">
                    <div v-if="onlineBooking && section?.content" v-reveal class="a-prose a-muted" v-html="section.content"></div>
                    <p v-else-if="!onlineBooking" v-reveal class="a-muted a-measure">{{ comingSoon.text }}</p>
                    <a v-if="site.contact?.phone" v-reveal="120" :href="site.contact.phone_href" class="a-booking-panel__phone">
                        <span class="a-label">{{ onlineBooking ? infoLabel : comingSoon.phoneLabel }}</span>
                        <strong>{{ site.contact.phone }}</strong>
                    </a>
                    <div v-if="!onlineBooking" v-reveal="200" class="a-booking-panel__actions">
                        <ALink href="/contacts" class="a-btn a-btn--solid">{{ comingSoon.contact }} <Icon name="arrow" /></ALink>
                        <a v-if="site.contact?.email" :href="`mailto:${site.contact.email}`" class="a-link a-link--plain">{{ site.contact.email }}</a>
                    </div>
                </div>
            </div>
            <div v-if="onlineBooking" v-reveal="160" class="a-booking-panel__form">
                <StaySearch layout="row" :id-prefix="`${id}-stay`" />
            </div>
        </div>
    </section>
</template>

<style scoped>
.a-booking-panel { row-gap: 28px; align-items: end; }
.a-booking-panel__title { margin-top: 18px; }
.a-booking-panel__text { display: grid; gap: 22px; justify-items: start; }
.a-booking-panel__text :deep(.a-prose) { max-width: 30em; }
.a-booking-panel__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 16px 28px; margin-top: 6px; }
.a-booking-panel__form { margin-top: clamp(48px, 5vw, 88px); }
</style>
