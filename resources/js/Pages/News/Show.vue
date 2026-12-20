<script setup>
import { Link } from '@inertiajs/vue3';
import { useHero } from '@/composables/useResponsiveImage';
import { useI18n } from 'vue-i18n';
import Layout from '@/Components/Frontend/Layout.vue';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    news: Object,
    related: Array,
    seo: Object,
});

// Hero image preloaded by the server (see App\Support\HeroImage)
const heroImg = useHero();

const { t } = useI18n();
const { ml } = useLocale();
const asset = (path) => `/assets/paradise/${path}`;
</script>

<template>
    <Layout
        :title="seo.title"
        :description="seo.description"
        :keywords="seo.keywords"
        :image="seo.image"
        :canonical="seo.canonical"
        :schema="seo.schema"
        :alternateUrls="seo.alternateUrls"
        :ogType="seo.ogType"
        :publishedTime="seo.publishedTime"
        :modifiedTime="seo.modifiedTime"
        :section="seo.section"
        :tags="seo.tags"
    >
        <div class="hero medium-height jarallax">
            <img class="jarallax-img" v-bind="heroImg(asset(news.featured_image))" :alt="news.title">
            <div class="wrapper opacity-mask d-flex align-items-center justify-content-center text-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
                <div class="container">
                    <div class="title white">
                        <small>{{ news.category }}</small>
                        <h1>{{ news.title }}</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container margin_120_95">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="intro">
                        <div v-html="news.content"></div>
                    </div>
                </div>
            </div>

            <div v-if="related.length" class="row mt-5">
                <div class="col-12">
                    <h3>{{ ml({ en: 'Related News', mk: 'Слични новости', sr: 'Сличне вести', tr: 'İlgili Haberler', sq: 'Lajme të Ngjashme' }) }}</h3>
                </div>
                <div v-for="post in related" :key="post.id" class="item col-xl-4 col-lg-6">
                    <Link :href="`/news/${post.slug}`" class="box_contents">
                        <figure><img v-defer loading="lazy" decoding="async" :src="asset(post.featured_image)" alt="" class="img-fluid"><em>{{ post.published_at }}</em></figure>
                        <div class="wrapper">
                            <small>{{ post.category }}<span></span></small>
                            <h2>{{ post.title }}</h2>
                            <em>{{ t('home.read_more') }}</em>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </Layout>
</template>
