<script setup>
// News · full-screen hero, the latest post as a half-bleed feature (first page), the rest as cards,
// pagination (Laravel paginator, 9 per page), an empty state, and a closing call.
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Layout from '../../Layout.vue';
import PageHero from '../../Components/PageHero.vue';
import SectionTitle from '../../Components/SectionTitle.vue';
import Frame from '../../Components/Frame.vue';
import NewsCard from '../../Components/NewsCard.vue';
import ClosingCall from '../../Components/ClosingCall.vue';
import Button from '../../Components/Button.vue';
import Arrow from '../../Components/Arrow.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../../reveal';
import { useB, asset } from '../../lib';
import { LIBRARY, photoOr, formatDate, isoDate, localized } from '../../media';

const props = defineProps({
    news: { type: Object, default: () => ({ data: [] }) },
    seo: { type: Object, default: () => ({}) },
});

const heroImg = useHero();
const { t, ml, locale, s, siteName, onlineBooking } = useB();

const posts = computed(() => props.news?.data || []);
const firstPage = computed(() => (props.news?.current_page || 1) === 1);
const featured = computed(() => (firstPage.value ? posts.value[0] : null));
const rest = computed(() => (featured.value ? posts.value.slice(1) : posts.value));
const lastPage = computed(() => props.news?.last_page || 1);
const pageLinks = computed(() => (props.news?.links || []).filter((l) => /^\d+$/.test(String(l.label).trim())));
// Same-site relative URLs for Inertia links
const rel = (url) => {
    if (!url) return '';
    try {
        const u = new URL(url, 'http://x');
        return u.pathname + u.search;
    } catch {
        return url;
    }
};

const copy = computed(() => ({
    heroAlt: ml(LIBRARY.find((p) => p.src === 'img/library/suite-presidential-office.webp')?.alt || {}),
    heroText: ml({ en: 'Events, offers and news from the hotel.', mk: 'Настани, понуди и новости од хотелот.', sr: 'Događaji, ponude i novosti iz hotela.', tr: 'Otelden etkinlikler, teklifler ve haberler.', sq: 'Evente, oferta dhe lajme nga hoteli.' }),
    latest: ml({ en: 'Latest', mk: 'Најново', sr: 'Najnovije', tr: 'En yeni', sq: 'Më të rejat' }),
    more: ml({ en: 'More news', mk: 'Повеќе новости', sr: 'Još vesti', tr: 'Diğer haberler', sq: 'Më shumë lajme' }),
    pages: ml({ en: 'Pages', mk: 'Страници', sr: 'Stranice', tr: 'Sayfalar', sq: 'Faqet' }),
    pageOf: (n, total) => ml({ en: `Page ${n} of ${total}`, mk: `Страница ${n} од ${total}`, sr: `Strana ${n} od ${total}`, tr: `Sayfa ${n} / ${total}`, sq: `Faqja ${n} nga ${total}` }),
    emptyTitle: ml({ en: 'No news at the moment', mk: 'Моментално нема новости', sr: 'Trenutno nema vesti', tr: 'Şu anda haber yok', sq: 'Për momentin nuk ka lajme' }),
    emptyMore: ml({ en: 'Events and offers will appear here. In the meantime, our reception is happy to help.', mk: 'Тука ќе се појавуваат настани и понуди. Дотогаш, нашата рецепција е на ваше располагање.', sr: 'Ovde će se pojavljivati događaji i ponude. Do tada, naša recepcija vam stoji na raspolaganju.', tr: 'Etkinlikler ve teklifler burada yer alacak. Bu arada resepsiyonumuz size yardımcı olmaktan memnuniyet duyar.', sq: 'Këtu do të shfaqen evente dhe oferta. Ndërkohë, recepsioni ynë është në dispozicionin tuaj.' }),
    closingTitle: ml({ en: 'Plan your stay', mk: 'Планирајте го престојот', sr: 'Isplanirajte boravak', tr: 'Konaklamanızı planlayın', sq: 'Planifikoni qëndrimin' }),
    closingAlt: ml(LIBRARY.find((p) => p.src === 'img/library/bedroom-window.webp')?.alt || {}),
}));
</script>

<template>
    <Layout
        :title="seo?.title" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
    >
        <PageHero :image="heroImg(asset('img/library/suite-presidential-office.webp'))" :alt="copy.heroAlt" :label="siteName"
                  :title="t('home.news_title')" :text="copy.heroText" position="50% 55%" mobile-position="35% 50%" />

        <template v-if="posts.length">
            <!-- Latest post -->
            <section v-if="featured" class="b-section" aria-labelledby="b-news-latest">
                <article class="b-roomrow b-newsfeature">
                    <Link :href="`/news/${featured.slug}`" class="b-roomrow__media" tabindex="-1" aria-hidden="true">
                        <Frame :src="photoOr(featured.featured_image, featured.id)" alt="" sizes="(min-width: 1024px) 64vw, 100vw" zoom reveal />
                    </Link>
                    <div v-reveal class="b-roomrow__body b-stagger">
                        <p class="b-label">
                            {{ copy.latest }}<template v-if="featured.published_at"> · <time :datetime="isoDate(featured.published_at)">{{ formatDate(featured.published_at, locale) }}</time></template>
                        </p>
                        <h2 id="b-news-latest" class="b-h2"><Link :href="`/news/${featured.slug}`">{{ localized(featured.title, locale) }}</Link></h2>
                        <span class="b-rule" aria-hidden="true"></span>
                        <p v-if="featured.excerpt" class="b-text">{{ localized(featured.excerpt, locale) }}</p>
                        <p v-if="featured.category" class="b-meta" style="margin-top: 14px">{{ featured.category }}</p>
                        <div class="b-actions" style="margin-top: 34px">
                            <Button :href="`/news/${featured.slug}`">{{ t('home.read_more') }}</Button>
                        </div>
                    </div>
                </article>
            </section>

            <!-- Other posts -->
            <section v-if="rest.length" class="b-section" :class="{ 'b-section--top-0': featured }" aria-labelledby="b-news-more">
                <div class="b-container">
                    <SectionTitle id="b-news-more" :label="lastPage > 1 ? copy.pageOf(news.current_page, lastPage) : siteName" :title="featured ? copy.more : t('home.news_title')" :rule="false" />
                    <div class="b-cards b-newsgrid" :class="{ 'b-newsgrid--2': rest.length === 2 || rest.length === 4 }">
                        <div v-for="(post, i) in rest" :key="post.id" v-reveal="{ delay: (i % 3) * 120 }" class="b-reveal">
                            <NewsCard :post="post" />
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pagination -->
            <nav v-if="lastPage > 1" class="b-container b-pager" :aria-label="copy.pages">
                <Link v-if="news.prev_page_url" :href="rel(news.prev_page_url)" class="b-arrow b-arrow--prev" :aria-label="s.prev"><Arrow dir="left" /></Link>
                <span v-else class="b-arrow b-arrow--prev" aria-hidden="true" style="opacity: 0.25"><Arrow dir="left" /></span>
                <ul>
                    <li v-for="link in pageLinks" :key="link.label">
                        <Link v-if="!link.active && link.url" :href="rel(link.url)" class="b-pager__n">{{ link.label }}</Link>
                        <span v-else class="b-pager__n is-current" aria-current="page">{{ link.label }}</span>
                    </li>
                </ul>
                <Link v-if="news.next_page_url" :href="rel(news.next_page_url)" class="b-arrow b-arrow--next" :aria-label="s.next"><Arrow /></Link>
                <span v-else class="b-arrow b-arrow--next" aria-hidden="true" style="opacity: 0.25"><Arrow /></span>
            </nav>
        </template>

        <!-- Empty -->
        <section v-else class="b-section b-center" aria-labelledby="b-news-empty">
            <div class="b-container b-container--narrow">
                <SectionTitle id="b-news-empty" :label="t('home.news_title')" :title="copy.emptyTitle" :text="copy.emptyMore" align="center" />
                <div v-reveal="{ delay: 200 }" class="b-actions b-actions--center b-reveal" style="margin-top: 40px">
                    <Button href="/contacts" variant="sand">{{ t('nav.contact') }}</Button>
                    <Button href="/" variant="link">{{ s.home }}</Button>
                </div>
            </div>
        </section>

        <ClosingCall image="img/library/bedroom-window.webp" :alt="copy.closingAlt" :label="siteName" :title="copy.closingTitle" position="50% 50%">
            <div class="b-actions b-actions--center">
                <Button :href="onlineBooking ? '/booking' : '/contacts'" variant="sand">{{ onlineBooking ? s.bookStay : s.sendEnquiry }}</Button>
                <Button href="/rooms" variant="link">{{ t('nav.rooms') }}</Button>
            </div>
        </ClosingCall>
    </Layout>
</template>

<style>
/* ───────────── News (design B) ───────────── */
.b-site .b-newsfeature .b-h2 a {
    transition: color var(--b-t1) var(--b-ease);
}
.b-site .b-newsfeature .b-h2 a:hover {
    color: var(--b-sand);
}
.b-site .b-pager {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 24px;
    padding-bottom: var(--b-section);
}
.b-site .b-pager ul {
    display: flex;
    gap: 4px;
}
.b-site .b-pager__n {
    display: grid;
    place-items: center;
    min-width: 44px;
    height: 44px;
    font-size: 14px;
    letter-spacing: 0.08em;
    color: var(--b-ink-3);
    border-bottom: 1px solid transparent;
    transition:
        color var(--b-t1) var(--b-ease),
        border-color var(--b-t1) var(--b-ease);
}
.b-site a.b-pager__n:hover,
.b-site .b-pager__n.is-current {
    color: var(--b-ink);
    border-bottom-color: var(--b-sand);
}
</style>
