<script setup>
// Endless band of words separated by spinning suns (decorative; hidden from screen readers).
// Pure CSS animation; prefers-reduced-motion stops it.
//   <Marquee :items="['Spa', 'Congress', 'Tennis']" tone="sun" tilt />
// tone: sun | night | bone | concrete   tilt: rotate the band (-2.4deg) — reverse: run right
import SunMark from './SunMark.vue';

defineProps({
    items: { type: Array, default: () => [] },
    tone: { type: String, default: 'sun' },
    tilt: { type: [Boolean, String], default: false },   // true | 'r'
    reverse: { type: Boolean, default: false },
    small: { type: Boolean, default: false },
    speed: { type: Number, default: 38 },
});
</script>

<template>
    <div class="b-marquee-wrap" aria-hidden="true">
        <div class="b-marquee" :class="[`b-tone-${tone}`, { 'b-marquee--tilt': tilt === true, 'b-marquee--tilt-r': tilt === 'r', 'b-marquee--rev': reverse, 'b-marquee--sm': small }]" :style="{ '--speed': `${speed}s` }">
            <div class="b-marquee__track">
                <div v-for="copy in 2" :key="copy" class="b-marquee__group">
                    <template v-for="round in 2" :key="round">
                        <span v-for="(item, i) in items" :key="`${round}-${i}`" class="b-marquee__item">{{ item }}<SunMark /></span>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
