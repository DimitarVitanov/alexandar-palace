<script setup>
// Oversized uppercase type that always fits: words are packed into lines (at least
// `minChars` per line on phones, `minCharsWide` from 1024px) and the font size is
// computed from the longest line, so the line count — and the height — never depend on
// font loading (no layout shift). <br> in the text forces a break.
//   <FitText tag="h1" :text="room.name" max="10rem" />
//   <FitText :text="title" cq />   → sized to the nearest .b-cq container instead of the viewport
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { plain } from '../composables/useB';

const props = defineProps({
    text: { type: String, default: '' },
    lines: { type: Array, default: null },      // explicit lines (skip packing)
    tag: { type: String, default: 'div' },
    minChars: { type: Number, default: 8 },
    minCharsWide: { type: Number, default: 11 },
    max: { type: String, default: null },       // CSS length, e.g. '12rem'
    min: { type: String, default: null },
    weight: { type: [Number, String], default: null },
    cq: { type: Boolean, default: false },
    anim: { type: Boolean, default: true },
});

const wide = ref(typeof window !== 'undefined' && window.matchMedia('(min-width: 1024px)').matches);
let mq = null;
const onChange = (e) => { wide.value = e.matches; };
onMounted(() => {
    mq = window.matchMedia('(min-width: 1024px)');
    mq.addEventListener?.('change', onChange);
});
onUnmounted(() => mq?.removeEventListener?.('change', onChange));

const pack = (text, minChars) => {
    const out = [];
    for (const segment of plain(text).split('\n').map((s) => s.trim()).filter(Boolean)) {
        const words = segment.split(/\s+/);
        const max = Math.max(minChars, ...words.map((w) => w.length));
        let line = '';
        for (const word of words) {
            const next = line ? `${line} ${word}` : word;
            if (!line || next.length <= max) line = next;
            else { out.push(line); line = word; }
        }
        if (line) out.push(line);
    }
    return out;
};

const packed = computed(() => props.lines || pack(props.text, wide.value ? props.minCharsWide : props.minChars));
const chars = computed(() => Math.max(4, ...packed.value.map((l) => l.length)));
const label = computed(() => packed.value.join(' '));
// Headings get the whole text as their accessible name; the line spans are hidden
const heading = computed(() => /^h[1-6]$/.test(props.tag));
const style = computed(() => ({
    '--chars': chars.value,
    ...(props.max ? { '--fit-max': props.max } : {}),
    ...(props.min ? { '--fit-min': props.min } : {}),
    ...(props.weight ? { fontWeight: props.weight } : {}),
}));
</script>

<template>
    <component :is="tag" class="b-fit" :class="{ 'b-fit--cq': cq, 'b-fit--anim': anim }" :style="style" :aria-label="heading ? label : undefined">
        <span v-for="(line, i) in packed" :key="i" class="b-fit__line" :aria-hidden="heading ? 'true' : undefined"><span class="b-fit__inner" :style="{ '--i': i }">{{ line }}</span></span>
    </component>
</template>
