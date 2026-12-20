<script setup>
// A news post: photo hero (the preloaded featured image) or, without a photo, a quiet paper title
// page with the solid header; the article set as a long read; related posts below.
// Article SEO props (ogType, publishedTime, section, tags…) pass through like the classic page.
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import Layout from '../../Layout.vue';
import PageHero from '../../Components/PageHero.vue';
import Heading from '../../Components/Heading.vue';
import NewsCard from '../../Components/NewsCard.vue';
import TextLink from '../../Components/TextLink.vue';
import { formatDay, plainText } from '../../lib/format';
import { media } from '../../lib/media';
import { vReveal } from '../../lib/motion';

const props = defineProps({
    news: { type: Object, required: true },
    related: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { locale, ml } = useLocale();

const title = computed(() => plainText(props.news.title || ''));
const iso = computed(() => (props.news.published_at ? String(props.news.published_at).slice(0, 10) : ''));
const date = computed(() => (iso.value ? formatDay(iso.value, locale.value, { day: 'numeric', month: 'long', year: 'numeric' }) : ''));
const label = computed(() => [props.news.category, date.value].filter(Boolean).join(' · '));
const excerpt = computed(() => plainText(props.news.excerpt || ''));
const hasImage = computed(() => Boolean(props.news.featured_image));
// Full-bleed only when the photo has a wide responsive variant; smaller photos are framed at their
// own size on a paper title page (never upscaled). Unknown files are assumed to be 800px wide.
const largest = computed(() => Math.max(0, ...String(media(props.news.featured_image || '').srcset || '').split(',').map((part) => parseInt(part.trim().split(' ')[1], 10) || 0)));
const wide = computed(() => largest.value >= 1600);
const framedWidth = computed(() => largest.value || 800);
const relatedPosts = computed(() => (props.related || []).filter(Boolean).slice(0, 3));

const L = computed(() => ({
    related: ml({ en: 'Related News', mk: 'Слични новости', sr: 'Сличне вести', tr: 'İlgili Haberler', sq: 'Lajme të Ngjashme' }),
    published: ml({ en: 'Published', mk: 'Објавено', sr: 'Objavljeno', tr: 'Yayınlandı', sq: 'Publikuar' }),
    category: ml({ en: 'Category', mk: 'Категорија', sr: 'Kategorija', tr: 'Kategori', sq: 'Kategoria' }),
}));
</script>

<template>
    <Layout
        :title="seo?.title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
        :og-type="seo?.ogType || 'article'"
        :published-time="seo?.publishedTime"
        :modified-time="seo?.modifiedTime"
        :section="seo?.section"
        :tags="seo?.tags || []"
        :solid-header="!hasImage || !wide"
    >
        <PageHero
            v-if="hasImage"
            :key="news.id"
            :src="news.featured_image"
            :alt="title"
            :label="label"
            :title="title"
            size="medium"
            :layout="wide ? 'overlay' : 'stacked'"
            :media-max="wide ? 0 : framedWidth"
        />

        <!-- Title page when the post has no photo -->
        <header v-else class="a-tone-paper post-head">
            <div class="a-wrap">
                <p class="a-label">{{ label || t('home.news_title') }}</p>
                <Heading as="h1" size="h1" :text="title" reveal="load" class="post-head__title" />
            </div>
        </header>

        <article class="a-section a-tone-paper post" :class="{ 'post--plain': !hasImage }" :aria-label="title">
            <div class="a-wrap a-grid post__grid">
                <aside class="a-col post__meta">
                    <dl>
                        <div v-if="date">
                            <dt class="a-label">{{ L.published }}</dt>
                            <dd><time :datetime="iso">{{ date }}</time></dd>
                        </div>
                        <div v-if="news.category">
                            <dt class="a-label">{{ L.category }}</dt>
                            <dd>{{ news.category }}</dd>
                        </div>
                    </dl>
                    <TextLink href="/news" back>{{ t('home.news_title') }}</TextLink>
                </aside>
                <div class="a-col post__main">
                    <p v-if="excerpt" v-reveal class="a-lead post__lead">{{ excerpt }}</p>
                    <div v-if="news.content" v-reveal="80" class="a-prose post__body" v-html="news.content"></div>
                </div>
            </div>
        </article>

        <!-- Related -->
        <section v-if="relatedPosts.length" class="a-section a-tone-stone post-related" aria-labelledby="related-title">
            <div class="a-wrap">
                <div class="post-related__head">
                    <h2 id="related-title" v-reveal class="a-h2">{{ L.related }}</h2>
                    <TextLink href="/news">{{ t('home.view_all_news') }}</TextLink>
                </div>
                <ul class="post-related__grid">
                    <li v-for="post in relatedPosts" :key="post.id">
                        <NewsCard :post="post" />
                    </li>
                </ul>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
.post-head { padding-top: calc(var(--a-header-h) + clamp(56px, 8vw, 144px)); }
.post-head .a-wrap { display: grid; gap: 22px; }
.post-head__title { max-width: 16em; }
.post--plain { padding-top: clamp(48px, 5vw, 88px); }

.post__grid { row-gap: 40px; }
.post__meta { display: grid; gap: 28px; align-content: start; justify-items: start; }
.post__meta dl { display: grid; width: 100%; border-top: 1px solid var(--a-rule); }
.post__meta dl > div { display: flex; justify-content: space-between; gap: 16px; padding: 14px 0; border-bottom: 1px solid var(--a-rule); }
.post__meta dd { font-size: var(--a-fs-small); text-align: right; }
.post__main { display: grid; gap: 36px; align-content: start; }
.post__lead { max-width: 30em; }
.post__body { font-size: 1.125rem; line-height: 1.7; }
.post__body :deep(img) { height: auto; margin-block: 1.6em; }
.post__body > :deep(p:first-child:not(.lead)::first-letter) {
    float: left; margin: .06em .12em 0 0;
    font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: 3.7em; line-height: .8; color: var(--a-accent);
}
@media (max-width: 899px) {
    /* Phones: the hero already carries category · date, so the article starts right away */
    .post__meta { order: 2; padding-top: 8px; }
}
@media (min-width: 900px) {
    .post__meta { grid-column: 1 / span 3; position: sticky; top: calc(var(--a-header-h) + 32px); align-self: start; }
    .post__main { grid-column: 5 / span 7; }
}

.post-related__head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 20px 40px; margin-bottom: clamp(40px, 5vw, 80px); }
.post-related__grid { display: grid; gap: 64px var(--a-gap); }
@media (min-width: 640px) { .post-related__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 1024px) { .post-related__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
</style>
