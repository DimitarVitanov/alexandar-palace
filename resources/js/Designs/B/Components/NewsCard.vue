<script setup>
// News card (News index, related news): photo 3:2, date · category, title, excerpt, "Read more".
// A record still pointing to a theme demo file gets a library photo instead (media.js).
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Frame from './Frame.vue';
import { useB } from '../lib';
import { photoOr, formatDate, isoDate, localized } from '../media';

const props = defineProps({
    post: { type: Object, required: true },
    level: { type: Number, default: 3 },
});
const { t, locale } = useB();
const title = computed(() => localized(props.post.title, locale.value));
const excerpt = computed(() => localized(props.post.excerpt, locale.value));
</script>

<template>
    <Link :href="`/news/${post.slug}`" class="b-newscard">
        <Frame :src="photoOr(post.featured_image, post.id)" alt="" ratio="3 / 2" sizes="(min-width: 768px) 32vw, 100vw" />
        <div class="b-newscard__body">
            <p class="b-label">
                <time v-if="post.published_at" :datetime="isoDate(post.published_at)">{{ formatDate(post.published_at, locale) }}</time>
                <template v-if="post.category"><span v-if="post.published_at" aria-hidden="true"> · </span>{{ post.category }}</template>
            </p>
            <component :is="`h${level}`" class="b-newscard__title">{{ title }}</component>
            <p v-if="excerpt" class="b-newscard__excerpt">{{ excerpt }}</p>
            <span class="b-link b-newscard__more" aria-hidden="true">{{ t('home.read_more') }}</span>
        </div>
    </Link>
</template>

<style>
.b-site .b-newscard {
    display: block;
}
.b-site .b-newscard .b-frame img {
    transition: transform 1.6s var(--b-ease);
}
.b-site .b-newscard:hover .b-frame img {
    transform: scale(1.04);
}
.b-site .b-newscard__body {
    padding-top: 24px;
}
.b-site .b-newscard__title {
    margin: 12px 0 10px;
    font-size: var(--b-fs-h3);
    font-weight: 300;
    line-height: 1.35;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    text-wrap: balance;
    transition: color var(--b-t1) var(--b-ease);
}
.b-site .b-newscard:hover .b-newscard__title {
    color: var(--b-sand);
}
.b-site .b-newscard__excerpt {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    font-size: 15px;
    line-height: 1.65;
    color: var(--b-ink-2);
}
.b-site .b-newscard__more {
    margin-top: 14px;
}
.b-site .b-newscard:hover .b-newscard__more {
    color: var(--b-sand);
}
.b-site .b-newscard:hover .b-newscard__more::after {
    width: 64px;
}
.b-site .b-newsgrid {
    margin-top: clamp(40px, 5vw, 72px);
}
@media (min-width: 768px) {
    .b-site .b-newsgrid--2 {
        grid-template-columns: repeat(2, 1fr);
        gap: 56px clamp(24px, 3vw, 48px);
    }
}
</style>
