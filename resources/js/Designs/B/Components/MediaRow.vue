<script setup>
// A half-bleed row like RoomRow, for any subject: the photo (64vw, touching the screen edge) beside
// the default slot (label, title, text, lists, actions). `flip` puts the photo on the right.
// Phones: photo full width, text below. Place it directly in a section (not inside .b-container).
//   <MediaRow src="img/library/spa-pool-wide.webp" alt="…" :flip="i % 2 === 1">…</MediaRow>
import Frame from './Frame.vue';
import { vReveal } from '../reveal';

defineProps({
    src: { type: String, required: true }, // path under /assets/paradise
    alt: { type: String, default: '' },
    flip: { type: Boolean, default: false },
    position: { type: String, default: '' }, // object-position of the photo
    id: { type: String, default: undefined },
});
</script>

<template>
    <article :id="id" class="b-roomrow b-mediarow" :class="{ 'b-roomrow--flip': flip }">
        <div class="b-roomrow__media">
            <Frame :src="src" :alt="alt" :position="position" sizes="(min-width: 1024px) 64vw, 100vw" zoom reveal />
        </div>
        <div v-reveal class="b-roomrow__body b-stagger">
            <slot />
        </div>
    </article>
</template>
