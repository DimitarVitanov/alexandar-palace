<script setup>
// News & Events: the latest post as the lead story, the rest as a three-column journal, and the
// paginator's pages (NewsController paginates by 9; classic had no page links).
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../../Layout.vue';
import PageHero from '../../Components/PageHero.vue';
import ALink from '../../Components/ALink.vue';
import Icon from '../../Components/Icon.vue';
import NewsCard from '../../Components/NewsCard.vue';
import TextLink from '../../Components/TextLink.vue';
import { indexLabel } from '../../lib/format';
import { vReveal } from '../../lib/motion';
import { S } from '../../lib/strings';

const props = defineProps({
    news: { type: Object, default: () => ({ data: [] }) },
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();

const posts = computed(() => (Array.isArray(props.news?.data) ? props.news.data.filter(Boolean) : []));
const current = computed(() => Number(props.news?.current_page || 1));
const last = computed(() => Number(props.news?.last_page || 1));
const total = computed(() => Number(props.news?.total || posts.value.length));

// The lead story only on the first page
const lead = computed(() => (current.value === 1 ? posts.value[0] : null));
const rest = computed(() => (lead.value ? posts.value.slice(1) : posts.value));

const pageHref = (n) => (n <= 1 ? '/news' : `/news?page=${n}`);
const pages = computed(() => Array.from({ length: last.value }, (_, i) => i + 1));

const L = computed(() => ({
    empty: ml({ en: 'No news found.', mk: 'Не се пронајдени новости.', sr: 'Нема пронађених вести.', tr: 'Haber bulunamadı.', sq: 'Nuk u gjetën lajme.' }),
    latest: ml({ en: 'Latest', mk: 'Најново', sr: 'Najnovije', tr: 'En yeni', sq: 'Më të rejat' }),
    stories: ml({ en: 'stories', mk: 'објави', sr: 'objava', tr: 'yazı', sq: 'artikuj' }),
    pages: ml({ en: 'Pages', mk: 'Страници', sr: 'Stranice', tr: 'Sayfalar', sq: 'Faqet' }),
    page: ml({ en: 'Page', mk: 'Страница', sr: 'Stranica', tr: 'Sayfa', sq: 'Faqja' }),
    more: ml({ en: 'More stories', mk: 'Повеќе објави', sr: 'Još objava', tr: 'Diğer yazılar', sq: 'Më shumë artikuj' }),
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
    >
        <PageHero
            src="img/contact_hero.webp"
            alt="Hotel Aleksandar Palace"
            :label="site.site_name || 'Alexandar Palace'"
            :title="t('home.news_title')"
            size="medium"
            position="50% 60%"
        >
            <template v-if="total" #aside>
                <p class="news-count"><span class="a-num">{{ indexLabel(total) }}</span><span class="a-label">{{ L.stories }}</span></p>
            </template>
        </PageHero>

        <!-- Lead story -->
        <section v-if="lead" class="a-section a-tone-paper news-lead" aria-labelledby="news-lead-label">
            <div class="a-wrap">
                <h2 id="news-lead-label" v-reveal class="a-label news-kicker">{{ L.latest }}</h2>
                <NewsCard :post="lead" feature heading="h3" sizes="(min-width: 900px) 58vw, 100vw" />
            </div>
        </section>

        <!-- Journal -->
        <section v-if="rest.length" class="a-section a-tone-paper news-list" :class="{ 'a-section--flush-top': lead }" aria-labelledby="news-more-label">
            <div class="a-wrap">
                <h2 id="news-more-label" v-reveal class="a-label news-kicker news-kicker--rule">{{ lead ? L.more : t('home.news_title') }}</h2>
                <ul class="news-grid">
                    <li v-for="post in rest" :key="post.id">
                        <NewsCard :post="post" />
                    </li>
                </ul>
            </div>
        </section>

        <!-- Pages -->
        <nav v-if="last > 1" class="a-section a-section--tight a-tone-paper news-pages" :aria-label="L.pages">
            <div class="a-wrap news-pages__bar">
                <ALink v-if="current > 1" :href="pageHref(current - 1)" class="a-round-btn" :aria-label="ml(S.previous)"><Icon name="arrow-left" /></ALink>
                <span v-else class="a-round-btn is-off" aria-hidden="true"><Icon name="arrow-left" /></span>
                <ol class="news-pages__list">
                    <li v-for="n in pages" :key="n">
                        <ALink :href="pageHref(n)" class="news-pages__n a-num" :aria-current="n === current ? 'page' : null" :aria-label="`${L.page} ${n}`">{{ indexLabel(n) }}</ALink>
                    </li>
                </ol>
                <ALink v-if="current < last" :href="pageHref(current + 1)" class="a-round-btn" :aria-label="ml(S.next)"><Icon name="arrow" /></ALink>
                <span v-else class="a-round-btn is-off" aria-hidden="true"><Icon name="arrow" /></span>
            </div>
        </nav>

        <!-- Empty -->
        <section v-if="!posts.length" class="a-section a-tone-paper news-empty">
            <div class="a-wrap news-empty__inner">
                <p class="a-lead">{{ L.empty }}</p>
                <TextLink href="/">{{ t('nav.home') }}</TextLink>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
.news-count { display: grid; justify-items: inherit; gap: 6px; }
.news-count .a-num { font-size: clamp(3rem, 2rem + 3vw, 5.5rem); line-height: .8; }
.news-count .a-label { color: rgba(245, 241, 234, .82); }

.news-kicker { margin-bottom: clamp(28px, 3vw, 48px); }
.news-kicker--rule { padding-top: 22px; border-top: 1px solid var(--a-rule); }
.news-lead + .news-list { padding-top: 0; }

.news-grid { display: grid; gap: 72px var(--a-gap); }
@media (min-width: 640px) { .news-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 1024px) {
    .news-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .news-grid > li:nth-child(3n + 2) { margin-top: clamp(40px, 5vw, 96px); }
}

.news-pages { padding-top: 0; }
.news-pages__bar { display: flex; align-items: center; justify-content: center; gap: 20px; padding-top: 32px; border-top: 1px solid var(--a-rule); }
.news-pages__list { display: flex; flex-wrap: wrap; justify-content: center; gap: 4px 8px; }
.news-pages__n { display: grid; place-items: center; min-width: 44px; height: 44px; font-size: 1.25rem; color: var(--a-fg-muted); transition: color .3s; }
.news-pages__n:hover { color: var(--a-fg); }
.news-pages__n[aria-current='page'] { color: var(--a-fg); text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: .3em; }
.a-round-btn.is-off { opacity: .3; }

.news-empty__inner { display: grid; gap: 24px; justify-items: start; }
</style>
