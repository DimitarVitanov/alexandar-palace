<script setup>
// Full-screen closing call to action: photo, label, title, optional text, the hotel's address and
// phone, then actions (default slot: <Button>s; `planner` slot: a full-width <StayPlanner>).
import { computed } from 'vue';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB } from '../lib';

const props = defineProps({
    image: { type: String, required: true }, // path under /assets/paradise
    alt: { type: String, default: '' },
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    position: { type: String, default: '' },
    contacts: { type: Boolean, default: true }, // address + phone + check-in/out line
    layout: { type: String, default: 'center' }, // center | frame (title at the top, details at the foot)
});

const { s, site } = useB();
const img = computed(() => responsiveImage(props.image, '100vw'));
const facts = computed(() => [
    site.value.hotel?.checkin_time ? `${s.value.checkIn} ${site.value.hotel.checkin_time}` : null,
    site.value.hotel?.checkout_time ? `${s.value.checkOut} ${site.value.hotel.checkout_time}` : null,
    s.value.reception247,
].filter(Boolean));
</script>

<template>
    <section v-reveal class="b-closing" :class="{ 'b-closing--frame': layout === 'frame' }" :style="{ '--b-pos': position || undefined }">
        <div class="b-chapter__media">
            <img v-defer v-bind="img" :alt="alt" class="b-chapter__img" width="1600" height="1067" loading="lazy" decoding="async">
        </div>
        <div class="b-chapter__shade" aria-hidden="true"></div>
        <div class="b-closing__inner">
            <div v-reveal class="b-closing__top b-stagger">
                <p v-if="label" class="b-label">{{ label }}</p>
                <h2 class="b-h2">{{ title }}</h2>
                <span class="b-rule" aria-hidden="true"></span>
                <p v-if="text" class="b-lead" style="max-width: 560px">{{ text }}</p>
            </div>
            <div v-reveal="{ delay: 200 }" class="b-closing__bottom b-reveal">
                <div v-if="$slots.planner" class="b-closing__planner"><slot name="planner" /></div>
                <div v-if="contacts" class="b-closing__contact">
                    <span>{{ (site.contact?.address_lines || []).join(', ') }}</span>
                    <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="b-closing__phone b-underline">{{ site.contact.phone }}</a>
                    <p class="b-closing__facts">{{ facts.join('  ·  ') }}</p>
                </div>
                <div v-if="$slots.default" class="b-closing__actions"><slot /></div>
            </div>
        </div>
    </section>
</template>
