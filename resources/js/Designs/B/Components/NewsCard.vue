<script setup>
// News post card (News/Index grid, related posts on News/Show). The whole card is one link.
// `feature` = the large lead story layout (photo beside the text from 1024px).
//   <NewsCard :post="post" :index="2" />
//   <NewsCard :post="first" feature title-tag="h2" />
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { useB, pad } from '../composables/useB';
import { formatDate, isoDate } from '../composables/dates';
import { vReveal } from '../directives';
import Icon from './Icon.vue';
import SunMark from './SunMark.vue';

const props = defineProps({
    post: { type: Object, required: true },
    index: { type: Number, default: 0 },
    feature: { type: Boolean, default: false },
    titleTag: { type: String, default: 'h3' },
    delay: { type: Number, default: 0 },
});

const { locale, L } = useB();
const text = (value) => (value && typeof value === 'object' ? value[locale.value] || value.en || '' : value || '');
const title = computed(() => text(props.post.title));
const excerpt = computed(() => text(props.post.excerpt));
const date = computed(() => formatDate(props.post.published_at, locale.value));
const sizes = computed(() => (props.feature ? '(min-width: 1024px) 58vw, 100vw' : '(min-width: 1024px) 31vw, (min-width: 768px) 46vw, 100vw'));
const image = computed(() => {
    const p = String(props.post.featured_image || '');
    if (!p) return null;
    return /^(https?:)?\/\//.test(p) ? { src: p } : responsiveImage(p, sizes.value);
});
</script>

<template>
    <article v-reveal :style="{ '--d': delay }" class="b-news" :class="{ 'b-news--feature': feature }">
        <Link :href="`/news/${post.slug}`" class="b-news__link">
            <span class="b-news__media">
                <img v-if="image" v-defer loading="lazy" decoding="async" v-bind="image" alt="" width="800" height="533">
                <SunMark v-else class="b-news__ph" />
                <span v-if="post.category" class="b-chip b-chip--glass b-news__cat">{{ post.category }}</span>
            </span>
            <span class="b-news__body">
                <span class="b-news__meta b-label">
                    <span v-if="index" class="b-index">{{ pad(index) }}</span>
                    <time v-if="date" :datetime="isoDate(post.published_at)">{{ date }}</time>
                </span>
                <component :is="titleTag" class="b-news__title">{{ title }}</component>
                <span v-if="excerpt" class="b-news__excerpt">{{ excerpt }}</span>
                <span class="b-more">{{ L.readMore }} <Icon name="arrow-right" class="b-more__icon" /></span>
            </span>
        </Link>
    </article>
</template>

<style>
/* Grid of cards (News/Index, related posts): 1 → 2 → 3 columns, the middle column dropped */
.b-news-grid { display: grid; gap: clamp(48px, 6vw, 72px) var(--b-gap); }
@media (min-width: 768px) { .b-news-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: clamp(20px, 2.4vw, 36px); } }
@media (min-width: 1024px) {
    .b-news-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .b-news-grid > :nth-child(3n + 2) { margin-top: clamp(40px, 5vw, 88px); }
    /* exactly two cards: two wide columns */
    .b-news-grid:has(> :nth-child(2):last-child) { grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: clamp(32px, 4vw, 72px); }
}

.b-news__link { display: grid; gap: clamp(16px, 1.8vw, 24px); align-content: start; height: 100%; }
.b-news__media { position: relative; display: block; aspect-ratio: 3 / 2; overflow: hidden; border-radius: var(--b-r); background: var(--b-surface); }
.b-news__media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--b-ease-out); }
.b-news__ph { position: absolute; inset: 50% auto auto 50%; width: 64px; translate: -50% -50%; color: var(--b-line-strong); }
.b-news__cat { position: absolute; left: 12px; top: 12px; }
.b-news__body { display: grid; gap: 12px; justify-items: start; align-content: start; }
.b-news__meta { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 8px 14px; color: var(--b-fg-muted); }
.b-news__title {
    font-family: var(--b-font-display);
    font-size: clamp(1.25rem, 1.8vw, 1.7rem);
    font-weight: 500;
    line-height: 1.1;
    letter-spacing: -0.03em;
    text-wrap: balance;
    transition: color var(--b-dur-fast) var(--b-ease);
}
.b-news__excerpt { max-width: 46ch; color: var(--b-fg-soft); font-size: 0.9375rem; line-height: 1.55; }
.b-news .b-more { margin-top: 6px; }
@media (hover: hover) {
    .b-news__link:hover .b-news__media img { transform: scale(1.05); }
    .b-news__link:hover .b-more__icon { background: var(--b-accent); color: var(--b-on-accent); border-color: var(--b-accent); transform: rotate(-45deg); }
}

/* Lead story */
@media (min-width: 1024px) {
    .b-news--feature .b-news__link { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); column-gap: clamp(32px, 4vw, 72px); align-items: end; }
}
.b-news--feature .b-news__media { aspect-ratio: 16 / 10; border-radius: var(--b-r-lg); }
.b-news--feature .b-news__title { font-size: var(--b-fs-h2); line-height: 1.02; letter-spacing: -0.04em; }
.b-news--feature .b-news__excerpt { font-size: var(--b-fs-lead); line-height: 1.5; }
</style>
