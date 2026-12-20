<script setup>
// A news post teaser: photo (or, without one, a limestone plate with the date), date · category,
// serif title, excerpt and "Read more". One stretched link makes the whole card clickable.
//
// <NewsCard :post="post" />                       3:2 card, h3
// <NewsCard :post="post" feature heading="h2" />  the lead story: wide photo + text beside it
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import ALink from './ALink.vue';
import Icon from './Icon.vue';
import ImageFrame from './ImageFrame.vue';
import { formatDay, plainText } from '../lib/format';
import { vReveal } from '../lib/motion';

const props = defineProps({
    post: { type: Object, required: true },
    feature: { type: Boolean, default: false },
    heading: { type: String, default: 'h3' },
    sizes: { type: String, default: '(min-width: 900px) 30vw, 100vw' },
});

const { t } = useI18n();
const { locale } = useLocale();

const href = computed(() => `/news/${props.post.slug}`);
const iso = computed(() => (props.post.published_at ? String(props.post.published_at).slice(0, 10) : ''));
const date = computed(() => (iso.value ? formatDay(iso.value, locale.value, { day: 'numeric', month: 'long', year: 'numeric' }) : ''));
const day = computed(() => (iso.value ? String(Number(iso.value.slice(8, 10))) : ''));
const month = computed(() => (iso.value ? formatDay(iso.value, locale.value, { month: 'long', year: 'numeric' }) : ''));
const title = computed(() => plainText(props.post.title || ''));
const excerpt = computed(() => plainText(props.post.excerpt || ''));
</script>

<template>
    <article class="a-news-card" :class="{ 'a-news-card--feature': feature }">
        <div class="a-news-card__media">
            <ImageFrame v-if="post.featured_image" :src="post.featured_image" :alt="title" :ratio="feature ? '3/2' : '4/3'" :sizes="sizes" />
            <div v-else v-reveal:fade class="a-news-card__plate a-tone-stone" :style="{ aspectRatio: feature ? '3 / 2' : '4 / 3' }" aria-hidden="true">
                <span class="a-num a-news-card__day">{{ day || '—' }}</span>
                <span class="a-label">{{ month }}</span>
            </div>
        </div>
        <div class="a-news-card__body">
            <p class="a-label a-news-card__meta">
                <time v-if="iso" :datetime="iso">{{ date }}</time>
                <span v-if="iso && post.category" aria-hidden="true"> · </span>
                <span v-if="post.category">{{ post.category }}</span>
            </p>
            <component :is="heading" class="a-news-card__title">{{ title }}</component>
            <p v-if="excerpt" class="a-muted a-news-card__excerpt">{{ excerpt }}</p>
            <ALink :href="href" class="a-link a-news-card__link">
                <span>{{ t('home.read_more') }}<span class="a-sr"> — {{ title }}</span></span>
                <Icon name="arrow" />
            </ALink>
        </div>
    </article>
</template>

<style scoped>
.a-news-card { position: relative; display: grid; gap: 22px; align-content: start; }
.a-news-card__media :deep(.a-frame__layer) { transition: transform 1.4s var(--a-ease); }
.a-news-card:hover .a-news-card__media :deep(.a-frame__layer) { transform: scale(1.035); }
.a-news-card__plate { display: grid; align-content: end; gap: 10px; padding: clamp(20px, 2.4vw, 36px); width: 100%; }
.a-news-card__day { font-size: clamp(4rem, 3rem + 4vw, 7.5rem); line-height: .8; }
.a-news-card__body { display: grid; gap: 14px; justify-items: start; }
.a-news-card__meta { display: flex; flex-wrap: wrap; gap: 0 .2em; }
.a-news-card__title { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: clamp(1.5rem, 1.3rem + .8vw, 2.125rem); line-height: 1.1; text-wrap: balance; }
.a-news-card__excerpt { max-width: 32em; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.a-news-card__link { margin-top: 4px; }
.a-news-card__link::after { content: ''; position: absolute; inset: 0; z-index: 1; }

@media (min-width: 900px) {
    .a-news-card--feature { grid-template-columns: repeat(12, minmax(0, 1fr)); column-gap: var(--a-gap); align-items: end; }
    .a-news-card--feature .a-news-card__media { grid-column: 1 / span 7; }
    .a-news-card--feature .a-news-card__body { grid-column: 9 / span 4; gap: 18px; padding-bottom: 8px; }
    .a-news-card--feature .a-news-card__title { font-weight: 300; font-size: var(--a-fs-h2); line-height: 1.04; letter-spacing: -.012em; }
    .a-news-card--feature .a-news-card__excerpt { -webkit-line-clamp: 5; }
}
</style>
