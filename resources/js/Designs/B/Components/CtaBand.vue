<script setup>
// Sun-yellow closing band before the footer (Layout renders it unless hideBookingSection).
// Online booking on: "Check availability" + Book now + Call. Off: the "coming soon" texts
// + Call + Enquire. Pass title/eyebrow/text (CMS) to override the defaults.
import { computed } from 'vue';
import { useB } from '../composables/useB';
import Btn from './Btn.vue';
import SunMark from './SunMark.vue';
import FitText from './FitText.vue';
import { vReveal } from '../directives';

const props = defineProps({
    title: { type: String, default: '' },
    eyebrow: { type: String, default: '' },
    text: { type: String, default: '' },
});

const { t, site, L, onlineBooking, comingSoon } = useB();
const heading = computed(() => (onlineBooking.value ? props.title || t('home.booking_title') : comingSoon.value.title));
// "Monday to Sunday 24/7" → "24/7" (otherwise the full text from Settings)
const reception = computed(() => {
    const hours = String(site.value.contact?.reception_hours || '');
    return /24\s*\/\s*7/.test(hours) ? '24/7' : hours;
});
const body = computed(() => (onlineBooking.value ? String(props.text || '').replace(/<[^>]+>/g, '') : comingSoon.value.text));
</script>

<template>
    <section class="b-cta b-section b-tone-sun" aria-labelledby="b-cta-title">
        <SunMark class="b-cta__sun" />
        <div class="b-wrap">
            <p class="b-head__top b-label" style="margin-bottom: clamp(28px, 4vw, 56px)"><span class="b-head__index">(✺)</span><span>{{ eyebrow || site.site_name }}</span></p>
            <div class="b-cta__grid">
                <div v-reveal class="b-cq">
                    <FitText id="b-cta-title" tag="h2" class="b-cta__title" :text="heading" cq max="8rem" :min-chars-wide="10" :anim="false" />
                </div>
                <div>
                    <p v-if="body" class="b-lead" style="color: var(--b-fg-soft)">{{ body }}</p>
                    <div class="b-cta__actions">
                        <Btn v-if="onlineBooking" href="/booking" :label="t('nav.book_now')" size="lg" />
                        <Btn v-else href="/contacts" :label="L.enquire" size="lg" />
                        <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" variant="ghost" icon="phone" size="lg" :label="site.contact.phone" />
                    </div>
                    <dl class="b-specs b-specs--3" style="margin-top: 36px">
                        <div v-if="site.hotel?.checkin_time"><dt class="b-label">{{ L.checkIn }}</dt><dd class="b-num">{{ site.hotel.checkin_time }}</dd></div>
                        <div v-if="site.hotel?.checkout_time"><dt class="b-label">{{ L.checkOut }}</dt><dd class="b-num">{{ site.hotel.checkout_time }}</dd></div>
                        <div v-if="reception"><dt class="b-label">{{ L.reception }}</dt><dd>{{ reception }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </section>
</template>
