<script setup>
// Sticky stacking cards: each card sticks a little lower than the previous one and slides over
// it; with scroll-driven animations the covered card shrinks and dims (its animation timeline is
// the next card's view timeline). Cards alternate image side on desktop.
//   <StackCards :items="[{ eyebrow, title, text, href, cta, image, tone: 'concrete' }]" />
// tone per card: night | concrete | bone | sun
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { pad } from '../composables/useB';
import Icon from './Icon.vue';

const props = defineProps({
    items: { type: Array, default: () => [] },
    titleTag: { type: String, default: 'h3' },
});

const uid = Math.random().toString(36).slice(2, 7);
const name = (i) => `--bs-${uid}-${i}`;
const scope = computed(() => ({ timelineScope: props.items.map((_, i) => name(i)).join(', ') }));
</script>

<template>
    <ol class="b-stack" :style="scope">
        <li
            v-for="(item, i) in items"
            :key="i"
            class="b-stack__card"
            :class="[`b-tone-${item.tone || 'concrete'}`, { 'has-next': i < items.length - 1 }]"
            :style="{ '--i': i, viewTimelineName: name(i), animationTimeline: i < items.length - 1 ? name(i + 1) : undefined }"
        >
            <div class="b-stack__body">
                <div class="b-stack-y" style="--gap: 18px">
                    <span class="b-label b-muted">{{ item.eyebrow }}</span>
                    <component :is="titleTag" class="b-h2">{{ item.title }}</component>
                </div>
                <div class="b-stack-y" style="--gap: 26px">
                    <p class="b-soft" style="max-width: 46ch">{{ item.text }}</p>
                    <div style="display: flex; align-items: flex-end; justify-content: space-between; gap: 16px">
                        <Link v-if="item.href" :href="item.href" class="b-more">{{ item.cta }} <Icon name="arrow-right" class="b-more__icon" /></Link>
                        <span class="b-stack__num" aria-hidden="true">{{ pad(i + 1) }}</span>
                    </div>
                </div>
            </div>
            <div class="b-stack__media b-parallax">
                <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage(item.image, '(min-width: 1024px) 58vw, 100vw')" :alt="item.alt || item.title" width="1200" height="900" :style="{ objectPosition: item.pos || '50% 50%' }">
            </div>
        </li>
    </ol>
</template>
