<script setup>
// News article · full-screen hero with the post's own photo (preloaded; a library photo when the record
// still points to a theme demo file), a narrow reading column, and related news.
import { computed } from 'vue';
import Layout from '../../Layout.vue';
import PageHero from '../../Components/PageHero.vue';
import SectionTitle from '../../Components/SectionTitle.vue';
import NewsCard from '../../Components/NewsCard.vue';
import Button from '../../Components/Button.vue';
import { useHero, responsiveImage } from '@/composables/useResponsiveImage';
import { vReveal } from '../../reveal';
import { useB, asset } from '../../lib';
import { isPlaceholder, fallbackPhoto, formatDate, isoDate, localized } from '../../media';

const props = defineProps({
    news: { type: Object, required: true },
    related: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const heroImg = useHero();
const { t, ml, locale, siteName } = useB();

const title = computed(() => localized(props.news.title, locale.value));
const excerpt = computed(() => localized(props.news.excerpt, locale.value));
// Drop <img> tags that point to theme demo files
const content = computed(() => String(localized(props.news.content, locale.value) || '')
    .replace(/<img\b[^>]*\bsrc=["']([^"']*)["'][^>]*>/gi, (tag, src) => (isPlaceholder(src) ? '' : tag)));

// The record's photo is the server-preloaded hero; a demo file is replaced by a library photo
const hasPhoto = computed(() => !isPlaceholder(props.news.featured_image));
const hero = computed(() => (hasPhoto.value
    ? heroImg(asset(props.news.featured_image))
    : { ...responsiveImage(fallbackPhoto(props.news.id), '100vw'), fetchpriority: 'high' }));

const date = computed(() => formatDate(props.news.published_at, locale.value));
const label = computed(() => [date.value, props.news.category].filter(Boolean).join(' · '));

const copy = computed(() => ({
    related: ml({ en: 'Related News', mk: 'Слични новости', sr: 'Сличне вести', tr: 'İlgili Haberler', sq: 'Lajme të Ngjashme' }),
    allNews: ml({ en: 'All news', mk: 'Сите новости', sr: 'Sve vesti', tr: 'Tüm haberler', sq: 'Të gjitha lajmet' }),
    published: ml({ en: 'Published', mk: 'Објавено', sr: 'Objavljeno', tr: 'Yayın tarihi', sq: 'Publikuar' }),
    category: ml({ en: 'Category', mk: 'Категорија', sr: 'Kategorija', tr: 'Kategori', sq: 'Kategoria' }),
}));
</script>

<template>
    <Layout
        :title="seo?.title" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
        :og-type="seo?.ogType" :published-time="seo?.publishedTime" :modified-time="seo?.modifiedTime"
        :section="seo?.section" :tags="seo?.tags"
    >
        <PageHero class="b-articlehero" :image="hero" :alt="title" :label="label" :title="title" size="tall" />

        <article class="b-section" aria-labelledby="b-article-body">
            <div class="b-container b-container--narrow">
                <header v-reveal class="b-article__head b-stagger">
                    <dl class="b-article__meta">
                        <div v-if="date"><dt>{{ copy.published }}</dt><dd><time :datetime="isoDate(news.published_at)">{{ date }}</time></dd></div>
                        <div v-if="news.category"><dt>{{ copy.category }}</dt><dd>{{ news.category }}</dd></div>
                        <div><dt class="b-sr">{{ siteName }}</dt><dd><Button href="/news" variant="link">{{ copy.allNews }}</Button></dd></div>
                    </dl>
                    <p v-if="excerpt" id="b-article-body" class="b-article__lead">{{ excerpt }}</p>
                    <h2 v-else id="b-article-body" class="b-sr">{{ title }}</h2>
                    <span class="b-rule" aria-hidden="true"></span>
                </header>
                <div v-reveal class="b-prose b-article__body b-reveal" v-html="content"></div>
                <div class="b-actions" style="margin-top: 56px">
                    <Button href="/news">{{ copy.allNews }}</Button>
                </div>
            </div>
        </article>

        <section v-if="related.length" class="b-section b-section--coal" aria-labelledby="b-news-related">
            <div class="b-container">
                <div class="b-actions" style="justify-content: space-between; align-items: flex-end">
                    <SectionTitle id="b-news-related" :label="t('home.news_title')" :title="copy.related" :rule="false" />
                    <Button href="/news" variant="link">{{ copy.allNews }}</Button>
                </div>
                <div class="b-cards b-newsgrid" :class="{ 'b-newsgrid--2': related.length === 2 }">
                    <div v-for="(post, i) in related.slice(0, 3)" :key="post.id" v-reveal="{ delay: i * 120 }" class="b-reveal">
                        <NewsCard :post="post" />
                    </div>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* ───────────── News article (design B) ───────────── */
.b-site .b-articlehero .b-h1 {
    max-width: 1000px;
    font-size: clamp(26px, 3.3vw, 46px);
    letter-spacing: 0.12em;
    line-height: 1.24;
}
.b-site .b-article__meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px 40px;
    padding-bottom: 22px;
    border-bottom: 1px solid var(--b-line);
}
.b-site .b-article__meta dt:not(.b-sr) {
    font-size: var(--b-fs-label);
    font-weight: 450;
    letter-spacing: 0.26em;
    text-transform: uppercase;
    color: var(--b-ink-3);
}
.b-site .b-article__meta dd {
    margin-top: 4px;
    font-size: 15px;
    letter-spacing: 0.04em;
}
.b-site .b-article__meta > div:last-child {
    margin-left: auto;
}
.b-site .b-article__lead {
    margin-top: clamp(40px, 5vw, 64px);
    font-size: clamp(20px, 1.9vw, 26px);
    font-weight: 300;
    line-height: 1.55;
    color: var(--b-ink);
    text-wrap: pretty;
}
.b-site .b-article__body {
    font-size: 17px;
    line-height: 1.85;
}
.b-site .b-article__body :where(img) {
    width: 100%;
    height: auto;
    margin-block: 1.6em;
}
.b-site .b-article__body :where(h2, h3) {
    margin-top: 2em;
}
</style>
