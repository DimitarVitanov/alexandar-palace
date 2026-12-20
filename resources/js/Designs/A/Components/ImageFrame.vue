<script setup>
// A below-the-fold photograph in a fixed aspect-ratio box (no layout shift), lazy + v-defer,
// with the design's clip-path reveal and optional scroll parallax.
//
// <ImageFrame src="img/about-1.webp" :alt="…" ratio="4/5" sizes="(min-width: 900px) 50vw, 100vw" parallax />
//
// Props: src (CMS/theme path or URL), alt, ratio ("4/5", "3/2", "16/9", "1/1" …), sizes,
// position (object-position), reveal ('clip' | 'fade' | false), parallax, vt (view-transition-name),
// eager (above the fold: no lazy/v-defer). Slot: caption → <figcaption>.
import { computed } from 'vue';
import { media } from '../lib/media';
import { vReveal } from '../lib/motion';

const props = defineProps({
    src: { type: String, default: '' },
    alt: { type: String, default: '' },
    ratio: { type: String, default: '4/5' },
    sizes: { type: String, default: '(min-width: 900px) 50vw, 100vw' },
    position: { type: String, default: '' },
    reveal: { type: [String, Boolean], default: 'clip' },
    parallax: { type: Boolean, default: false },
    vt: { type: String, default: '' },
    eager: { type: Boolean, default: false },
});

const img = computed(() => media(props.src, props.sizes));
const kind = computed(() => (props.reveal === true ? 'clip' : props.reveal));

// Intrinsic size hints from the ratio (the CSS box decides the real size)
const dims = computed(() => {
    const [w, h] = props.ratio.split('/').map((n) => Number(n.trim()) || 1);
    return { width: 1200, height: Math.round((1200 * h) / w) };
});

const style = computed(() => ({
    '--ratio': props.ratio.replace('/', ' / '),
    ...(props.position ? { '--pos': props.position } : {}),
}));
</script>

<template>
    <figure
        v-if="kind"
        v-reveal:[kind]
        class="a-frame"
        :class="{ 'a-parallax': parallax }"
        :style="style"
    >
        <div class="a-frame__box" :style="vt ? { viewTransitionName: vt } : null">
            <div class="a-frame__layer">
                <img v-if="eager" v-bind="img" :alt="alt" :width="dims.width" :height="dims.height" decoding="async">
                <img v-else v-defer v-bind="img" :alt="alt" :width="dims.width" :height="dims.height" loading="lazy" decoding="async">
            </div>
        </div>
        <figcaption v-if="$slots.caption" class="a-frame__caption"><slot name="caption" /></figcaption>
    </figure>
    <figure v-else class="a-frame" :class="{ 'a-parallax': parallax }" :style="style">
        <div class="a-frame__box" :style="vt ? { viewTransitionName: vt } : null">
            <div class="a-frame__layer">
                <img v-if="eager" v-bind="img" :alt="alt" :width="dims.width" :height="dims.height" decoding="async">
                <img v-else v-defer v-bind="img" :alt="alt" :width="dims.width" :height="dims.height" loading="lazy" decoding="async">
            </div>
        </div>
        <figcaption v-if="$slots.caption" class="a-frame__caption"><slot name="caption" /></figcaption>
    </figure>
</template>
