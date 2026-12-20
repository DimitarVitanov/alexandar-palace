<script setup>
// Serif heading that reveals line by line. `text` may contain <br> (CMS titles do); other tags
// are dropped and entities decoded. Lines are measured after the fonts load, so the stagger
// follows the real line breaks at every width.
//
// <Heading as="h1" size="display" :text="hero.title" reveal="load" />
// <Heading :text="t('home.rooms_title')" />            (h2, size h2, reveals on scroll)
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { textLines } from '../lib/format';
import { prefersReducedMotion, whenVisible } from '../lib/motion';

const props = defineProps({
    as: { type: String, default: 'h2' },
    text: { type: String, default: '' },
    // display | h1 | h2 | h3 | h4
    size: { type: String, default: 'h2' },
    // true: when scrolled into view · 'load': right away, as a CSS animation that never starts
    // fully transparent (heroes: the H1 can be the Largest Contentful Paint) · false: static
    reveal: { type: [Boolean, String], default: true },
    delay: { type: Number, default: 0 },
});

const el = ref(null);
const shown = ref(!props.reveal);
const lines = computed(() => textLines(props.text).map((line) => line.split(' ').filter(Boolean)));

let stop = () => {};

// Give every word the index of the visual line it sits on
function measure() {
    const root = el.value;
    if (!root) return;
    let line = -1;
    let lastTop = null;
    root.querySelectorAll('.a-w').forEach((word) => {
        const top = word.offsetTop;
        if (lastTop === null || top > lastTop + 4) {
            line += 1;
            lastTop = top;
        }
        word.style.setProperty('--l', line);
    });
}

function show() {
    shown.value = true;
}

onMounted(async () => {
    if (!props.reveal) return;
    await nextTick();
    measure();
    document.fonts?.ready.then(() => !shown.value && measure());
    if (props.reveal === 'load' || prefersReducedMotion()) return show();
    stop = whenVisible(el.value, show);
});

watch(() => props.text, () => nextTick(measure));

onBeforeUnmount(() => stop());
</script>

<template>
    <component
        :is="as"
        ref="el"
        :class="[`a-${size}`, { 'a-split': reveal === true, 'a-split-load': reveal === 'load', 'is-in': shown }]"
        :style="delay ? { '--d': `${delay}ms` } : null"
    >
        <template v-for="(words, li) in lines" :key="li">
            <br v-if="li">
            <template v-for="(word, wi) in words" :key="`${li}-${wi}`"><span class="a-w">{{ word }}</span>{{ wi < words.length - 1 ? ' ' : '' }}</template>
        </template>
    </component>
</template>
