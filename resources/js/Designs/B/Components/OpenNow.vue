<script setup>
// Live "Open now · 07:00 – 23:00" status for a venue, from an hours text in Settings.
// Skopje time; the state appears after mount inside the same pill (no layout shift).
//   <OpenNow :hours="site.hours?.restaurant" />
//   <OpenNow :hours="site.hours?.tennis_restaurant" glass />     → over photos
import { computed } from 'vue';
import { useB } from '../composables/useB';
import { isOpen, parseRange, useSkopjeClock } from '../composables/hours';

const props = defineProps({
    hours: { type: String, default: '' },
    glass: { type: Boolean, default: false },
});

const { ml } = useB();
const now = useSkopjeClock();
const open = computed(() => isOpen(parseRange(props.hours), now.value));
const state = computed(() => (open.value
    ? ml({ en: 'Open now', mk: 'Отворено', sr: 'Otvoreno', tr: 'Şu an açık', sq: 'Hapur tani' })
    : ml({ en: 'Closed now', mk: 'Затворено', sr: 'Zatvoreno', tr: 'Şu an kapalı', sq: 'Mbyllur tani' })));
</script>

<template>
    <span v-if="hours" class="b-open b-chip" :class="{ 'b-chip--glass': glass, 'is-open': open === true, 'is-closed': open === false }">
        <span class="b-open__dot" aria-hidden="true"></span>
        <span v-if="open !== null" class="b-open__state">{{ state }} ·</span>
        <span class="b-num">{{ hours }}</span>
    </span>
</template>

<style>
.b-open { gap: 0.55em; }
.b-open__dot { position: relative; width: 0.6em; height: 0.6em; border-radius: 50%; background: var(--b-fg-muted); flex: none; }
.b-open.is-open .b-open__dot { background: var(--b-sun); }
.b-open.is-open .b-open__dot::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: var(--b-sun); animation: b-open-ping 2.4s var(--b-ease-out) infinite; }
.b-open.is-closed .b-open__dot { background: transparent; border: 1px solid currentColor; }
.b-open__state { animation: b-fade-in 500ms var(--b-ease-out) both; }
@keyframes b-open-ping { from { transform: scale(1); opacity: 0.7; } 70%, to { transform: scale(2.8); opacity: 0; } }
</style>
