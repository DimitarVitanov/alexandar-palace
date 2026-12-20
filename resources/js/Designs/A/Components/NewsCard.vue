<script setup>
// News article card: 3:2 photo (placeholder images replaced by a library photo), category and
// date, serif title, excerpt and a "Read more" line. The whole card is one link.
//   <NewsCard :post="post" />                       grid card
//   <NewsCard :post="post" layout="feature" as="h2" />   wide card (photo left, text right ≥ 900px)
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Icon from './Icon.vue';
import { img } from '../lib/media';
import { useNews } from '../lib/news';

const props = defineProps({
    post: { type: Object, required: true },
    layout: { type: String, default: 'card' }, // card | feature
    as: { type: String, default: 'h3' },
    sizes: { type: String, default: '' },
});

const { t } = useI18n();
const n = useNews();
const href = computed(() => `/news/${props.post.slug}`);
const image = computed(() => img(n.photo(props.post), props.sizes || (props.layout === 'feature' ? '(min-width: 900px) 58vw, 100vw' : '(min-width: 1024px) 400px, (min-width: 640px) 50vw, 100vw')));
</script>

<template>
    <article class="a-news-card" :class="`a-news-card--${layout}`">
        <div class="a-news-card__media a-zoom">
            <img v-defer v-bind="image" :alt="n.photoAlt(post)" loading="lazy" decoding="async">
        </div>
        <div class="a-news-card__body">
            <p class="a-news-card__meta">
                <span v-if="post.category" class="a-news-card__cat">{{ n.category(post) }}</span>
                <time v-if="post.published_at" :datetime="n.isoDate(post)">{{ n.date(post) }}</time>
            </p>
            <component :is="as" class="a-news-card__title">
                <Link :href="href" class="a-stretched">{{ post.title }}</Link>
            </component>
            <p v-if="post.excerpt" class="a-news-card__text">{{ post.excerpt }}</p>
            <span class="a-link-arrow a-news-card__more" aria-hidden="true">{{ t('home.read_more') }} <Icon name="arrow-right" :size="16" :stroke="1.3" /></span>
        </div>
    </article>
</template>

<style>
/* NewsCard (Design A) */
.a-news-card {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
    background: #fff;
    transition: box-shadow 0.6s var(--a-ease), transform 0.6s var(--a-ease);
}
.a-news-card:hover { box-shadow: var(--a-shadow-card); }
.a-news-card__media {
    position: relative;
    aspect-ratio: 3 / 2;
    background: var(--a-ivory-deep);
}
.a-news-card__media img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.a-news-card:hover .a-zoom img { transform: scale(1.05); }
.a-news-card__body {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: clamp(24px, 2.6vw, 34px);
}
.a-news-card__meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px 14px;
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--a-muted);
}
.a-news-card__cat {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    color: var(--a-gold-ink);
}
.a-news-card__cat::after {
    content: '';
    width: 18px;
    height: 1px;
    background: var(--a-gold);
}
.a-news-card__title {
    margin-top: 16px !important;
    font-size: clamp(1.375rem, 1.25rem + 0.5vw, 1.75rem);
    line-height: 1.25;
}
.a-news-card__title a { transition: color 0.3s; }
.a-news-card:hover .a-news-card__title a { color: var(--a-gold-ink); }
.a-news-card__text {
    margin-top: 14px !important;
    font-size: 0.9375rem;
    line-height: 1.7;
    color: var(--a-muted);
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.a-news-card__more {
    align-self: flex-start;
    margin-top: auto;
    padding-top: 26px;
}
.a-news-card__more::after { bottom: 0; }
.a-news-card:hover .a-news-card__more::after { transform: scaleX(1); }
.a-news-card:hover .a-news-card__more .a-icon { transform: translateX(4px); }
@media (min-width: 900px) {
    .a-news-card--feature {
        display: grid;
        grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
        box-shadow: var(--a-shadow-soft);
    }
    .a-news-card--feature .a-news-card__media { aspect-ratio: auto; min-height: 460px; }
    .a-news-card--feature .a-news-card__body {
        justify-content: center;
        padding: clamp(40px, 5vw, 72px);
    }
    .a-news-card--feature .a-news-card__title { font-size: var(--a-fs-h2); line-height: 1.12; margin-top: 22px !important; }
    .a-news-card--feature .a-news-card__text { -webkit-line-clamp: 5; font-size: var(--a-fs-lead); margin-top: 22px !important; }
    .a-news-card--feature .a-news-card__more { margin-top: 0; padding-top: 36px; }
}
/* news grids: one, two or four cards sit in balanced columns instead of a half-empty row of three
   (add class a-news-grid--<count> next to a-grid-3) */
@media (min-width: 1024px) {
    .a-grid-3:is(.a-news-grid--2, .a-news-grid--4) { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .a-grid-3.a-news-grid--1 { grid-template-columns: minmax(0, 560px); justify-content: center; }
}
</style>
