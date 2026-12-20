<script setup>
// Sun-yellow closing band before the footer (Layout renders it unless hideBookingSection):
// one line + the call / enquire (or book) actions + a quiet line of hotel facts.
// Online booking on: Book now + Call. Off: Call + Enquire. `title` overrides the line.
import { computed } from 'vue';
import { useB } from '../composables/useB';
import Btn from './Btn.vue';
import { vReveal } from '../directives';

const props = defineProps({
    title: { type: String, default: '' },
    eyebrow: { type: String, default: '' },
    text: { type: String, default: '' },
});

const { t, ml, site, L, onlineBooking } = useB();
const heading = computed(() => props.title || ml({
    en: 'Plan your stay.',
    mk: 'Испланирајте го престојот.',
    sr: 'Isplanirajte boravak.',
    tr: 'Konaklamanızı planlayın.',
    sq: 'Planifikoni qëndrimin.',
}));
// "Monday to Sunday 24/7" → "24/7" (otherwise the full text from Settings)
const reception = computed(() => {
    const hours = String(site.value.contact?.reception_hours || '');
    return /24\s*\/\s*7/.test(hours) ? '24/7' : hours;
});
// Longest word caps the size (no break inside a word on phones)
const word = computed(() => Math.max(6, ...heading.value.split(/\s+/).map((w) => w.length)));
const facts = computed(() => [
    reception.value && `${L.value.reception} ${reception.value}`,
    site.value.hotel?.checkin_time && `${L.value.checkIn} ${site.value.hotel.checkin_time}`,
    site.value.hotel?.checkout_time && `${L.value.checkOut} ${site.value.hotel.checkout_time}`,
].filter(Boolean));
</script>

<template>
    <section class="b-cta b-tone-sun" aria-labelledby="b-cta-title">
        <div class="b-wrap b-cta__inner">
            <h2 id="b-cta-title" v-reveal class="b-cta__title" :style="{ '--word': word }">{{ heading }}</h2>
            <div class="b-cta__side">
                <div class="b-cta__actions">
                    <template v-if="onlineBooking">
                        <Btn href="/booking" :label="t('nav.book_now')" size="lg" />
                        <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" variant="ghost" icon="phone" size="lg" :label="site.contact.phone" />
                    </template>
                    <template v-else>
                        <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" icon="phone" size="lg" :label="site.contact.phone" :aria-label="`${L.call}: ${site.contact.phone}`" />
                        <Btn href="/contacts" variant="ghost" size="lg" :label="L.enquire" />
                    </template>
                </div>
                <p v-if="facts.length" class="b-cta__facts">
                    <template v-for="(fact, i) in facts" :key="i"><span v-if="i" aria-hidden="true"> · </span>{{ fact }}</template>
                </p>
            </div>
        </div>
    </section>
</template>
