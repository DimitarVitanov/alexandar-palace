<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Layout from '../../Layout.vue';
import { useB } from '../../composables/useB';
import PageHero from '../../Components/PageHero.vue';
import NewsCard from '../../Components/NewsCard.vue';
import Btn from '../../Components/Btn.vue';
import Icon from '../../Components/Icon.vue';
import SunMark from '../../Components/SunMark.vue';

const props = defineProps({
    news: { type: Object, default: () => ({ data: [] }) },
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, site, L } = useB();

const posts = computed(() => props.news?.data || []);
const page = computed(() => Number(props.news?.current_page) || 1);
const lastPage = computed(() => Number(props.news?.last_page) || 1);
// Lead story on the first page, the rest in the grid
const lead = computed(() => (page.value === 1 ? posts.value[0] : null));
const rest = computed(() => (lead.value ? posts.value.slice(1) : posts.value));
const offset = computed(() => (page.value - 1) * (Number(props.news?.per_page) || 9));

// Paginator links → relative URLs (numbers only; prev/next get their own buttons)
const rel = (url) => {
    if (!url) return null;
    try {
        const u = new URL(url, 'http://x');
        return `${u.pathname}${u.search}`;
    } catch {
        return url;
    }
};
const pages = computed(() => (props.news?.links || []).filter((l) => /^\d+$/.test(String(l.label).trim()) || l.label === '...').map((l) => ({ label: String(l.label).trim(), href: rel(l.url), active: !!l.active })));
const prev = computed(() => rel(props.news?.prev_page_url));
const next = computed(() => rel(props.news?.next_page_url));

const T = computed(() => ({
    empty: ml({ en: 'No news found.', mk: 'Не се пронајдени новости.', sr: 'Nema pronađenih vesti.', tr: 'Haber bulunamadı.', sq: 'Nuk u gjetën lajme.' }),
    pagination: ml({ en: 'Pagination', mk: 'Страници', sr: 'Stranice', tr: 'Sayfalar', sq: 'Faqet' }),
    articles: ml({ en: 'articles', mk: 'објави', sr: 'objava', tr: 'yazı', sq: 'artikuj' }),
    page: ml({ en: 'Page', mk: 'Страница', sr: 'Strana', tr: 'Sayfa', sq: 'Faqja' }),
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
        :alternateUrls="seo?.alternateUrls"
    >
        <PageHero
            image="img/library/suite-presidential-office.webp"
            :alt="site.site_name || 'Hotel Aleksandar Palace'"
            :title="t('home.news_title')"
            :eyebrow="site.site_name || ''"
            :lead="ml({ en: 'Events, offers and updates from the hotel.', mk: 'Настани, понуди и новости од хотелот.', sr: 'Događaji, ponude i novosti iz hotela.', tr: 'Otelden etkinlikler, teklifler ve haberler.', sq: 'Evente, oferta dhe të reja nga hoteli.' })"
            size="short"
            pos="50% 50%"
        />

        <section class="b-section b-section--after-hero b-tone-night b-nl">
            <div class="b-wrap">
                <p v-if="lastPage > 1" class="b-head__top b-kicker b-nl__top">{{ T.page }} {{ page }} / {{ lastPage }}</p>

                <NewsCard v-if="lead" :post="lead" feature title-tag="h2" :index="1" class="b-nl__lead" />

                <div v-if="rest.length" class="b-news-grid">
                    <NewsCard v-for="(post, i) in rest" :key="post.id" :post="post" title-tag="h2" :index="offset + i + (lead ? 2 : 1)" :delay="i % 3" />
                </div>

                <div v-if="!posts.length" class="b-nl__empty">
                    <SunMark class="b-nl__sun b-sun-spin" />
                    <p class="b-h3">{{ T.empty }}</p>
                    <Btn href="/" variant="ghost" :label="t('nav.home')" />
                </div>

                <nav v-if="lastPage > 1" class="b-nl__pager" :aria-label="T.pagination">
                    <Link v-if="prev" :href="prev" class="b-icon-btn" :aria-label="L.previous"><Icon name="arrow-left" /></Link>
                    <span v-else class="b-icon-btn is-off" aria-hidden="true"><Icon name="arrow-left" /></span>
                    <ol>
                        <li v-for="(p, i) in pages" :key="i">
                            <Link v-if="p.href && !p.active" :href="p.href" class="b-nl__page">{{ p.label }}</Link>
                            <span v-else class="b-nl__page" :class="{ 'is-active': p.active }" :aria-current="p.active ? 'page' : undefined">{{ p.label }}</span>
                        </li>
                    </ol>
                    <Link v-if="next" :href="next" class="b-icon-btn" :aria-label="L.next"><Icon name="arrow-right" /></Link>
                    <span v-else class="b-icon-btn is-off" aria-hidden="true"><Icon name="arrow-right" /></span>
                </nav>
            </div>
        </section>
    </Layout>
</template>

<style>
.b-nl__top { margin-bottom: clamp(28px, 4vw, 48px); }
.b-nl__lead { padding-bottom: clamp(48px, 6vw, 88px); margin-bottom: clamp(48px, 6vw, 88px); border-bottom: 1px solid var(--b-line); }
.b-nl__empty { display: grid; justify-items: center; gap: 22px; padding: clamp(40px, 7vw, 96px) 0; text-align: center; }
.b-nl__sun { width: 72px; color: var(--b-sun); }
.b-nl__pager { display: flex; align-items: center; justify-content: center; gap: 12px; margin-top: clamp(64px, 8vw, 120px); }
.b-nl__pager ol { display: flex; gap: 4px; }
.b-nl__page {
    display: grid;
    place-items: center;
    min-width: 48px;
    height: 48px;
    padding: 0 10px;
    border-radius: var(--b-r-pill);
    font-family: var(--b-font-mono);
    font-size: 0.875rem;
    font-variant-numeric: tabular-nums;
    transition: background-color var(--b-dur-fast) var(--b-ease), color var(--b-dur-fast) var(--b-ease);
}
.b-nl__page.is-active { background: var(--b-sun); color: var(--b-night); font-weight: 600; }
@media (hover: hover) { a.b-nl__page:hover { background: var(--b-concrete); } }
.b-icon-btn.is-off { opacity: 0.3; }
</style>
