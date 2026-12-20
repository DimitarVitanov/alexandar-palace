<script setup>
// Round badge with a slowly turning ring of mono text around a centre mark (decorative).
// The text is spread over the whole circle with textLength, so any language fits.
//   <RingBadge text="À la carte · Enjoy the chef" />          → sun disc, night text
//   <RingBadge :text="…" tone="night"><TennisBall /></RingBadge>
import { computed } from 'vue';
import SunMark from './SunMark.vue';

const props = defineProps({
    text: { type: String, default: '' },
    tone: { type: String, default: 'sun' },   // sun | night | bone
    repeat: { type: Number, default: 2 },
});

const uid = `b-ring-${Math.random().toString(36).slice(2, 8)}`;
const R = 74;
const ring = computed(() => Array.from({ length: props.repeat }, () => `${props.text.toUpperCase()} ✺ `).join(''));
</script>

<template>
    <span class="b-ring" :class="`b-ring--${tone}`" aria-hidden="true">
        <svg class="b-ring__svg" viewBox="0 0 200 200" focusable="false">
            <defs><path :id="uid" :d="`M100,100 m-${R},0 a${R},${R} 0 1,1 ${R * 2},0 a${R},${R} 0 1,1 -${R * 2},0`" /></defs>
            <g class="b-ring__spin">
                <text class="b-ring__text"><textPath :href="`#${uid}`" :textLength="Math.floor(2 * Math.PI * R) - 4" lengthAdjust="spacing">{{ ring }}</textPath></text>
            </g>
        </svg>
        <span class="b-ring__mid"><slot><SunMark /></slot></span>
    </span>
</template>

<style>
.b-ring {
    position: relative;
    display: inline-grid;
    place-items: center;
    width: clamp(120px, 12vw, 190px);
    aspect-ratio: 1;
    border-radius: 50%;
    background: var(--b-sun);
    color: var(--b-night);
    flex: none;
}
.b-ring--night { background: var(--b-night); color: var(--b-bone); }
.b-ring--night .b-ring__mid { color: var(--b-sun); }
.b-ring--bone { background: var(--b-bone); color: var(--b-night); }
.b-ring__svg { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; }
.b-ring__spin { transform-origin: 100px 100px; animation: b-spin 26s linear infinite; }
.b-ring__text { font-family: var(--b-font-mono); font-size: 13px; font-weight: 500; letter-spacing: 0.08em; fill: currentColor; }
.b-ring__mid { display: grid; place-items: center; width: 38%; aspect-ratio: 1; }
.b-ring__mid > svg { width: 100%; height: 100%; }
</style>
