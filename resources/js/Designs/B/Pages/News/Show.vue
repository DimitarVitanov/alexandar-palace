<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useHero } from '@/composables/useResponsiveImage';
import Layout from '../../Layout.vue';
import { useB, asset, plain } from '../../composables/useB';
import { formatDate, isoDate } from '../../composables/dates';
import SectionHead from '../../Components/SectionHead.vue';
import NewsCard from '../../Components/NewsCard.vue';
import Btn from '../../Components/Btn.vue';
import Icon from '../../Components/Icon.vue';

const props = defineProps({
    news: { type: Object, required: true },
    related: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, locale, L } = useB();

// Hero image = the post's photo, preloaded by the server (App\Support\HeroImage)
const heroImg = useHero();
const heroSrc = computed(() => {
    const p = String(props.news.featured_image || '');
    if (!p) return asset('img/contact_hero.webp');
    return /^(https?:)?\/\//.test(p) ? p : asset(p);
});

const text = (value) => (value && typeof value === 'object' ? value[locale.value] || value.en || '' : value || '');
const title = computed(() => text(props.news.title));
const excerpt = computed(() => text(props.news.excerpt));
const content = computed(() => text(props.news.content));
const date = computed(() => formatDate(props.news.published_at, locale.value));
const minutes = computed(() => Math.max(1, Math.round(plain(content.value).split(/\s+/).filter(Boolean).length / 200)));
// Long headlines step down so they stay within ~4 lines on phones
const titleSize = computed(() => (title.value.length > 70 ? 'is-long' : title.value.length > 40 ? 'is-mid' : ''));

const T = computed(() => ({
    published: ml({ en: 'Published', mk: 'Објавено', sr: 'Objavljeno', tr: 'Yayınlandı', sq: 'Publikuar' }),
    category: ml({ en: 'Category', mk: 'Категорија', sr: 'Kategorija', tr: 'Kategori', sq: 'Kategoria' }),
    reading: ml({ en: 'Reading time', mk: 'Време за читање', sr: 'Vreme čitanja', tr: 'Okuma süresi', sq: 'Koha e leximit' }),
    min: ml({ en: 'min', mk: 'мин.', sr: 'min', tr: 'dk', sq: 'min' }),
    related: ml({ en: 'Related News', mk: 'Слични новости', sr: 'Slične vesti', tr: 'İlgili Haberler', sq: 'Lajme të Ngjashme' }),
    share: ml({ en: 'Share', mk: 'Сподели', sr: 'Podeli', tr: 'Paylaş', sq: 'Ndaj' }),
    copied: ml({ en: 'Link copied', mk: 'Линкот е копиран', sr: 'Link je kopiran', tr: 'Bağlantı kopyalandı', sq: 'Lidhja u kopjua' }),
}));

// Share: native share sheet on phones, copy the link elsewhere
const copied = ref(false);
const share = async () => {
    const url = window.location.href.split('#')[0];
    if (navigator.share) {
        try { await navigator.share({ title: title.value, url }); } catch { /* dismissed */ }
        return;
    }
    try {
        await navigator.clipboard.writeText(url);
        copied.value = true;
        setTimeout(() => { copied.value = false; }, 2600);
    } catch { /* clipboard unavailable */ }
};
</script>

<template>
    <Layout
        :title="seo?.title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
        :ogType="seo?.ogType || 'article'"
        :publishedTime="seo?.publishedTime"
        :modifiedTime="seo?.modifiedTime"
        :section="seo?.section"
        :tags="seo?.tags"
    >
        <!-- Hero: the post photo, category and headline -->
        <section class="b-phero b-nshero" aria-labelledby="b-ns-title">
            <div class="b-phero__media" style="--pos: 50% 50%">
                <img v-bind="heroImg(heroSrc)" :alt="title">
            </div>
            <div class="b-phero__top b-wrap b-label">
                <span><Link href="/news" class="b-link">← {{ t('home.news_title') }}</Link></span>
                <span><time v-if="date" :datetime="isoDate(news.published_at)">{{ date }}</time></span>
            </div>
            <div class="b-wrap b-nshero__body">
                <p v-if="news.category" class="b-phero__eyebrow b-label"><span class="b-dot"></span>{{ news.category }}</p>
                <h1 id="b-ns-title" class="b-nshero__title" :class="titleSize">{{ title }}</h1>
            </div>
        </section>

        <!-- Article -->
        <article class="b-section b-tone-night b-ns">
            <div class="b-wrap b-grid">
                <aside class="b-ns__aside">
                    <dl class="b-ns__facts">
                        <div v-if="date"><dt class="b-label">{{ T.published }}</dt><dd><time :datetime="isoDate(news.published_at)">{{ date }}</time></dd></div>
                        <div v-if="news.category"><dt class="b-label">{{ T.category }}</dt><dd>{{ news.category }}</dd></div>
                        <div><dt class="b-label">{{ T.reading }}</dt><dd class="b-num">{{ minutes }} {{ T.min }}</dd></div>
                    </dl>
                    <div class="b-ns__actions">
                        <button type="button" class="b-more" @click="share">{{ copied ? T.copied : T.share }} <Icon :name="copied ? 'check' : 'arrow-up-right'" class="b-more__icon" /></button>
                        <span class="b-sr" aria-live="polite">{{ copied ? T.copied : '' }}</span>
                    </div>
                </aside>
                <div class="b-ns__main">
                    <p v-if="excerpt" class="b-ns__lead">{{ excerpt }}</p>
                    <div class="b-prose b-ns__prose" v-html="content"></div>
                    <div class="b-ns__end">
                        <Btn href="/news" variant="ghost" :label="t('home.view_all_news')" />
                    </div>
                </div>
            </div>
        </article>

        <!-- Related -->
        <section v-if="related?.length" class="b-section b-tone-bone">
            <div class="b-wrap">
                <SectionHead index="02" :eyebrow="t('home.news_title')" :title="T.related">
                    <template #aside><Btn href="/news" variant="ghost" :label="t('home.view_all_news')" /></template>
                </SectionHead>
                <div class="b-news-grid">
                    <NewsCard v-for="(post, i) in related" :key="post.id" :post="post" :index="i + 1" :delay="i % 3" />
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
.b-nshero { min-height: max(540px, 84svh); }
.b-nshero__body { padding-bottom: clamp(28px, 4vw, 56px); }
.b-nshero__title {
    max-width: 20ch;
    font-family: var(--b-font-display);
    font-size: clamp(2rem, 6vw, 6.2rem);
    font-weight: 700;
    line-height: 0.95;
    letter-spacing: -0.045em;
    text-transform: uppercase;
    text-wrap: balance;
    text-shadow: 0 1px 30px rgba(0, 0, 0, 0.3);
    animation: b-rise-soft 1s var(--b-ease-out) 300ms both;
}
.b-nshero__title.is-mid { font-size: clamp(1.8rem, 5vw, 5rem); max-width: 22ch; }
.b-nshero__title.is-long { font-size: clamp(1.6rem, 4vw, 4rem); max-width: 26ch; }
:lang(mk) .b-nshero__title { line-height: 1; }

.b-ns { padding-top: clamp(56px, 8vw, 120px); }
.b-ns .b-grid { row-gap: clamp(32px, 5vw, 56px); }
.b-ns__aside { display: grid; gap: 24px; align-content: start; }
.b-ns__facts { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); border-top: 1px solid var(--b-line); }
.b-ns__facts > div { display: grid; gap: 6px; padding: 14px 12px 14px 0; border-bottom: 1px solid var(--b-line); }
.b-ns__facts dt { color: var(--b-fg-muted); }
.b-ns__facts dd { font-size: 0.9375rem; font-weight: 500; }
.b-ns__actions .b-more { color: var(--b-fg); }
@media (min-width: 1024px) {
    .b-ns__aside { grid-column: 1 / span 3; position: sticky; top: calc(var(--b-header-h) + 32px); align-self: start; }
    .b-ns__facts { grid-template-columns: 1fr; }
    .b-ns__main { grid-column: 5 / span 7; }
}
.b-ns__lead {
    max-width: 30ch;
    margin-bottom: clamp(28px, 3.6vw, 48px);
    font-family: var(--b-font-display);
    font-size: clamp(1.35rem, 2.4vw, 2.2rem);
    font-weight: 400;
    line-height: 1.22;
    letter-spacing: -0.03em;
    color: var(--b-fg);
}
.b-ns__prose { font-size: clamp(1.0625rem, 1.15vw, 1.1875rem); line-height: 1.7; }
.b-ns__prose img { width: 100%; height: auto; margin-block: 1.5em; border-radius: var(--b-r); }
.b-ns__prose blockquote { margin: 1.6em 0; padding-left: 1.2em; border-left: 3px solid var(--b-sun); font-family: var(--b-font-display); font-size: 1.3em; line-height: 1.3; color: var(--b-fg); }
.b-ns__end { margin-top: clamp(40px, 5vw, 72px); padding-top: 24px; border-top: 1px solid var(--b-line); }

</style>
