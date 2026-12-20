<script setup>
// Horizontal scroll-snap rail (native scrolling, no hijacking) with a progress bar driven by a
// scroll timeline and prev/next buttons on desktop. Items go in the default slot as <li>s.
//   <Rail :label="t('home.rooms_title')" item-width="min(80%, 380px)">
//       <li v-for="…"><RoomCard … /></li>
//   </Rail>
import { ref } from 'vue';
import { useB } from '../composables/useB';
import Icon from './Icon.vue';

const props = defineProps({
    label: { type: String, default: '' },
    itemWidth: { type: String, default: null },
    listClass: { type: [String, Array, Object], default: '' },
    nav: { type: Boolean, default: true },
});

const { L } = useB();
const list = ref(null);
const by = (dir) => {
    const el = list.value;
    if (!el) return;
    const item = el.querySelector(':scope > *');
    const step = item ? item.getBoundingClientRect().width + parseFloat(getComputedStyle(el).columnGap || 0) : el.clientWidth * 0.8;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    el.scrollBy({ left: dir * step, behavior: reduced ? 'auto' : 'smooth' });
};
</script>

<template>
    <div class="b-rail-wrap">
        <ul ref="list" class="b-rail" :class="listClass" :aria-label="label || undefined" :style="itemWidth ? { '--rail-item': itemWidth } : null" tabindex="0">
            <slot />
        </ul>
        <div v-if="nav" class="b-rail__nav b-wrap">
            <div class="b-rail__bar" aria-hidden="true"></div>
            <div class="b-rail__btns">
                <button type="button" class="b-icon-btn" :aria-label="L.previous" @click="by(-1)"><Icon name="arrow-left" /></button>
                <button type="button" class="b-icon-btn" :aria-label="L.next" @click="by(1)"><Icon name="arrow-right" /></button>
            </div>
        </div>
    </div>
</template>
