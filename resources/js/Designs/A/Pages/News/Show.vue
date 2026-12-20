<script setup>
// Design A · news article. Same props as classic News/Show (NewsController@show: news, related, seo).
// The hero is the article's own photo (preloaded by the server); when that photo is a placeholder
// file, a library photo is shown instead and the preload is ignored (PageHero :preloaded="false").
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import NewsCard from '@/Designs/A/Components/NewsCard.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { useCopy } from '@/Designs/A/lib/copy';
import { useNews } from '@/Designs/A/lib/news';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    news: { type: Object, required: true },
    related: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();
const copy = useCopy();
const n = useNews();

const newsTitle = computed(() => ml({ en: 'News & events', mk: 'Новости и настани', sr: 'Vesti i događaji', tr: 'Haberler ve etkinlikler', sq: 'Lajme dhe evente' }));
const heroLabel = computed(() => n.category(props.news) || newsTitle.value);
// long article titles are shortened in the breadcrumb (the full title is the H1 right below)
const crumbTitle = computed(() => { const t = props.news?.title || ''; return t.length > 42 ? `${t.slice(0, 40).trim()}…` : t; });
const shareUrl = computed(() => props.seo?.canonical || (typeof window !== 'undefined' ? window.location.href.split('?')[0] : ''));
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
    >
        <PageHero
            :image="n.photo(news)"
            :preloaded="n.hasOwnPhoto(news)"
            :alt="n.photoAlt(news)"
            :label="heroLabel"
            :title="news.title"
            :text="news.excerpt || ''"
            :crumbs="[{ label: newsTitle, href: '/news' }, { label: crumbTitle }]"
            :overlap="false"
        />

        <article class="a-section a-bg-white a-article" aria-labelledby="a-article-title">
            <div class="a-container a-container--narrow">
                <h2 id="a-article-title" class="a-sr-only">{{ news.title }}</h2>
                <header class="a-article__meta">
                    <time v-if="news.published_at" :datetime="n.isoDate(news)"><Icon name="calendar" :size="16" :stroke="1.3" />{{ n.date(news) }}</time>
                    <div v-if="shareUrl" class="a-article__share">
                        <span>{{ ml({ en: 'Share', mk: 'Споделете', sr: 'Podelite', tr: 'Paylaşın', sq: 'Shpërndajeni' }) }}</span>
                        <a :href="`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareUrl)}`" target="_blank" rel="noopener" aria-label="Facebook"><Icon name="facebook" :size="18" :stroke="1.3" /></a>
                        <a :href="`mailto:?subject=${encodeURIComponent(news.title || '')}&body=${encodeURIComponent(shareUrl)}`" :aria-label="copy.email"><Icon name="mail" :size="18" :stroke="1.3" /></a>
                    </div>
                </header>
                <div class="a-prose a-article__body" v-html="news.content"></div>
                <footer class="a-article__foot">
                    <Button href="/news" variant="link" icon="arrow-left">{{ ml({ en: 'All news', mk: 'Сите новости', sr: 'Sve vesti', tr: 'Tüm haberler', sq: 'Të gjitha lajmet' }) }}</Button>
                </footer>
            </div>
        </article>

        <section v-if="related.length" class="a-section a-bg-ivory" aria-labelledby="a-related-news-title">
            <div class="a-container">
                <SectionHeading align="split" :label="ml({ en: 'Keep reading', mk: 'Прочитајте уште', sr: 'Čitajte dalje', tr: 'Okumaya devam edin', sq: 'Vazhdoni leximin' })">
                    <template #title><span id="a-related-news-title">{{ ml({ en: 'Related news', mk: 'Слични новости', sr: 'Slične vesti', tr: 'İlgili haberler', sq: 'Lajme të ngjashme' }) }}</span></template>
                    <template #actions><Button href="/news" variant="link" arrow>{{ ml({ en: 'All news', mk: 'Сите новости', sr: 'Sve vesti', tr: 'Tüm haberler', sq: 'Të gjitha lajmet' }) }}</Button></template>
                </SectionHeading>
                <div class="a-grid-3" :class="`a-news-grid--${related.length}`">
                    <div v-for="(post, i) in related" :key="post.id" v-reveal="i">
                        <NewsCard :post="post" />
                    </div>
                </div>
            </div>
        </section>

        <CtaBand
            :label="copy.reservations"
            :title="ml({ en: 'Stay with us in Skopje', mk: 'Престојте кај нас во Скопје', sr: 'Odsednite kod nas u Skoplju', tr: 'Üsküp’te bizde konaklayın', sq: 'Qëndroni te ne në Shkup' })"
            :text="ml({ en: 'Our reception is open 24/7 and happy to help with rooms, dining and events.', mk: 'Нашата рецепција е отворена 24/7 и со задоволство ќе ви помогне за соби, ресторани и настани.', sr: 'Naša recepcija radi 24/7 i rado će vam pomoći oko soba, restorana i događaja.', tr: 'Resepsiyonumuz 7/24 açıktır; odalar, restoranlar ve etkinlikler için memnuniyetle yardımcı olur.', sq: 'Recepsioni ynë është i hapur 24/7 dhe ju ndihmon me kënaqësi për dhoma, restorante dhe evente.' })"
        >
            <Button href="/rooms" variant="gold" arrow>{{ t('home.view_all_rooms') }}</Button>
            <Button v-if="site.contact?.phone" :href="site.contact.phone_href" variant="light" icon="phone">{{ site.contact.phone }}</Button>
        </CtaBand>
    </Layout>
</template>

<style>
/* News/Show (Design A) */
.a-article__meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px 24px;
    padding-bottom: 22px;
    margin-bottom: clamp(32px, 4vw, 48px);
    border-bottom: 1px solid var(--a-line);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--a-muted);
}
.a-article__meta time { display: inline-flex; align-items: center; gap: 10px; }
.a-article__meta .a-icon { color: var(--a-gold); }
.a-article__body { font-size: 1.0625rem; }
.a-article__body > p:first-child::first-letter {
    float: left;
    margin: 0.06em 0.12em 0 0;
    font-family: var(--a-serif);
    font-size: 3.6em;
    line-height: 0.82;
    color: var(--a-gold-ink);
}
.a-article__body :is(h2, h3) { margin-top: 1.6em; }
.a-article__body h2 { font-size: var(--a-fs-h3); line-height: 1.2; }
.a-article__body h3 { font-size: var(--a-fs-h4); line-height: 1.3; }
.a-article__body img { height: auto; margin-block: 8px; }
.a-article__body blockquote {
    margin: 1.6em 0;
    padding: 4px 0 4px 28px;
    border-left: 2px solid var(--a-gold);
    font-family: var(--a-serif);
    font-size: var(--a-fs-h4);
    line-height: 1.5;
    color: var(--a-navy);
}
.a-article__foot {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-top: clamp(48px, 6vw, 72px);
    padding-top: 28px;
    border-top: 1px solid var(--a-line);
}
.a-article__share {
    display: flex;
    align-items: center;
    gap: 10px;
}
.a-article__share span {
    margin-right: 6px;
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--a-muted);
}
.a-article__share a {
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    border: 1px solid var(--a-line-strong);
    border-radius: 50%;
    color: var(--a-navy);
    transition: border-color 0.3s, color 0.3s;
}
.a-article__share a:hover { border-color: var(--a-gold); color: var(--a-gold-ink); }
</style>
