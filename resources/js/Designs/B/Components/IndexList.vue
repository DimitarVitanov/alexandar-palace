<script setup>
// Numbered index list: 01 / title / text / meta / →. Rows with an href become links; rows
// with an image reveal it beside the cursor row on hover (desktop, hover-capable devices).
//   <IndexList :items="[{ title, text, meta, href, image }]" />
//   <IndexList :items="facilities" cols="2" />      → two columns from 1024px
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { pad } from '../composables/useB';
import { vReveal } from '../directives';
import Icon from './Icon.vue';

defineProps({
    items: { type: Array, default: () => [] },
    start: { type: Number, default: 1 },
    cols: { type: [Number, String], default: 1 },
    titleTag: { type: String, default: 'h3' },
});

const isExternal = (href) => /^(https?:|tel:|mailto:)/.test(href || '');
</script>

<template>
    <ol class="b-ilist" :class="{ 'b-ilist--2': Number(cols) === 2 }">
        <li v-for="(item, i) in items" :key="i" v-reveal class="b-ilist__item" :style="{ '--d': i % 4 }">
            <component
                :is="item.href ? (isExternal(item.href) ? 'a' : Link) : 'div'"
                :href="item.href || undefined"
                :target="item.href && /^https?:/.test(item.href) ? '_blank' : undefined"
                :rel="item.href && /^https?:/.test(item.href) ? 'noopener' : undefined"
                class="b-ilist__row"
            >
                <span class="b-ilist__num b-index">{{ pad(start + i) }}</span>
                <component :is="titleTag" class="b-ilist__title">{{ item.title }}</component>
                <p v-if="item.text" class="b-ilist__text">{{ item.text }}</p>
                <span v-if="item.meta" class="b-ilist__meta b-label">{{ item.meta }}</span>
                <Icon v-if="item.href" :name="isExternal(item.href) ? 'arrow-up-right' : 'arrow-right'" class="b-ilist__go" />
                <span v-if="item.image" class="b-ilist__thumb" aria-hidden="true">
                    <img loading="lazy" decoding="async" v-bind="responsiveImage(item.image, '280px')" alt="" width="280" height="210">
                </span>
            </component>
        </li>
    </ol>
</template>
