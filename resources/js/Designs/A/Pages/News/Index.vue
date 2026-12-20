<script setup>
// Design A · News & events. Same props as classic News/Index (NewsController@index: `news` is a
// paginator, 9 per page). Page 1 opens with the latest article as a wide feature card.
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import NewsCard from '@/Designs/A/Components/NewsCard.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { PHOTOS } from '@/Designs/A/lib/photos';
import { useCopy } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    news: { type: Object, default: () => ({ data: [] }) },
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();
const copy = useCopy();

// config/designs.php → heroes.a['News/Index']
const HERO = 'img/library/suite-presidential-study.webp';

const posts = computed(() => props.news?.data || []);
const firstPage = computed(() => (props.news?.current_page || 1) === 1);
const featured = computed(() => (firstPage.value && posts.value.length ? posts.value[0] : null));
const rest = computed(() => (featured.value ? posts.value.slice(1) : posts.value));

// Numbered pages from the paginator's links (drop the « » entries, they have no number)
const pages = computed(() => (props.news?.links || []).filter((l) => /^\d+$/.test(String(l.label).trim())));
const pageHref = (url) => {
    if (!url) return '';
    try {
        const u = new URL(url, 'http://x');
        return `${u.pathname}${u.search}`;
    } catch {
        return url;
    }
};
const title = computed(() => ml({ en: 'News & events', mk: 'Новости и настани', sr: 'Vesti i događaji', tr: 'Haberler ve etkinlikler', sq: 'Lajme dhe evente' }));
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
            :image="HERO"
            position="50% 55%"
            :alt="ml(PHOTOS.presidentialStudy.alt)"
            :label="ml({ en: 'From the hotel', mk: 'Од хотелот', sr: 'Iz hotela', tr: 'Otelden', sq: 'Nga hoteli' })"
            :title="title"
            :text="ml({ en: 'News, events and announcements from Aleksandar Palace.', mk: 'Новости, настани и соопштенија од Александар Палас.', sr: 'Vesti, događaji i obaveštenja iz hotela Aleksandar Palace.', tr: 'Aleksandar Palace’tan haberler, etkinlikler ve duyurular.', sq: 'Lajme, evente dhe njoftime nga Aleksandar Palace.' })"
            :crumbs="[{ label: title }]"
            :overlap="false"
        />

        <section class="a-section a-bg-ivory" aria-labelledby="a-news-title">
            <div class="a-container">
                <h2 id="a-news-title" class="a-sr-only">{{ title }}</h2>

                <template v-if="posts.length">
                    <div v-if="featured" class="a-newsidx__feature" v-reveal>
                        <p class="a-label">{{ ml({ en: 'Latest', mk: 'Најново', sr: 'Najnovije', tr: 'En yeni', sq: 'Më të fundit' }) }}</p>
                        <NewsCard :post="featured" layout="feature" as="h3" />
                    </div>

                    <div v-if="rest.length" class="a-grid-3 a-newsidx__grid" :class="`a-news-grid--${rest.length}`">
                        <div v-for="(post, i) in rest" :key="post.id" v-reveal="i % 3">
                            <NewsCard :post="post" />
                        </div>
                    </div>

                    <nav v-if="(news?.last_page || 1) > 1" class="a-newsidx__pages" :aria-label="ml({ en: 'Pages', mk: 'Страници', sr: 'Stranice', tr: 'Sayfalar', sq: 'Faqet' })">
                        <Link v-if="news.prev_page_url" :href="pageHref(news.prev_page_url)" class="a-newsidx__step">
                            <Icon name="arrow-left" :size="18" :stroke="1.3" /><span>{{ copy.previous }}</span>
                        </Link>
                        <span v-else class="a-newsidx__step is-disabled" aria-hidden="true"><Icon name="arrow-left" :size="18" :stroke="1.3" /><span>{{ copy.previous }}</span></span>
                        <ol>
                            <li v-for="p in pages" :key="p.label">
                                <span v-if="p.active" class="is-current" aria-current="page">{{ p.label }}</span>
                                <Link v-else :href="pageHref(p.url)">{{ p.label }}</Link>
                            </li>
                        </ol>
                        <Link v-if="news.next_page_url" :href="pageHref(news.next_page_url)" class="a-newsidx__step">
                            <span>{{ copy.next }}</span><Icon name="arrow-right" :size="18" :stroke="1.3" />
                        </Link>
                        <span v-else class="a-newsidx__step is-disabled" aria-hidden="true"><span>{{ copy.next }}</span><Icon name="arrow-right" :size="18" :stroke="1.3" /></span>
                    </nav>
                </template>

                <div v-else class="a-panel a-panel--center a-newsidx__empty">
                    <span class="a-success-mark" aria-hidden="true"><Icon name="calendar" :size="32" :stroke="1.2" /></span>
                    <p class="a-label a-label--ruled">{{ title }}</p>
                    <h3 class="a-panel__title">{{ ml({ en: 'No news at the moment', mk: 'Моментално нема новости', sr: 'Trenutno nema vesti', tr: 'Şu anda haber yok', sq: 'Për momentin nuk ka lajme' }) }}</h3>
                    <p class="a-panel__text">{{ ml({ en: 'New stories and events will appear here. In the meantime, follow us on Instagram and Facebook.', mk: 'Новите приказни и настани ќе се појават тука. Дотогаш, следете нè на Instagram и Facebook.', sr: 'Nove priče i događaji pojaviće se ovde. U međuvremenu, pratite nas na Instagramu i Facebooku.', tr: 'Yeni haberler ve etkinlikler burada yer alacak. Bu arada bizi Instagram ve Facebook’ta takip edin.', sq: 'Historitë dhe eventet e reja do të shfaqen këtu. Ndërkohë, na ndiqni në Instagram dhe Facebook.' }) }}</p>
                    <div class="a-actions" style="margin-top: 32px">
                        <Button v-if="site.social?.instagram" :href="site.social.instagram" variant="gold" icon="instagram" external>Instagram</Button>
                        <Button v-if="site.social?.facebook" :href="site.social.facebook" variant="outline" icon="facebook" external>Facebook</Button>
                    </div>
                </div>
            </div>
        </section>

        <CtaBand
            :label="copy.reservations"
            :title="ml({ en: 'Plan your visit', mk: 'Испланирајте ја вашата посета', sr: 'Isplanirajte svoju posetu', tr: 'Ziyaretinizi planlayın', sq: 'Planifikoni vizitën tuaj' })"
            :text="ml({ en: 'Rooms and suites, dining, the spa and our event halls, beside the city park in Skopje.', mk: 'Соби и апартмани, ресторани, спа и сали за настани, до градскиот парк во Скопје.', sr: 'Sobe i apartmani, restorani, spa i sale za događaje, pored gradskog parka u Skoplju.', tr: 'Üsküp’te şehir parkının yanında odalar ve süitler, restoranlar, spa ve etkinlik salonları.', sq: 'Dhoma dhe suita, restorante, spa dhe salla eventesh, pranë parkut të qytetit në Shkup.' })"
        >
            <Button href="/rooms" variant="gold" arrow>{{ t('home.view_all_rooms') }}</Button>
            <Button href="/contacts" variant="light">{{ copy.contactUs }}</Button>
        </CtaBand>
    </Layout>
</template>

<style>
/* News/Index (Design A) */
.a-newsidx__feature .a-label { margin-bottom: 24px; }
.a-newsidx__feature + .a-newsidx__grid { margin-top: clamp(48px, 6vw, 80px); }
.a-newsidx__pages {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 24px;
    margin-top: clamp(56px, 6vw, 80px);
    padding-top: 32px;
    border-top: 1px solid var(--a-sand);
}
.a-newsidx__pages ol {
    display: flex;
    gap: 6px;
    margin: 0;
    padding: 0;
    list-style: none;
}
.a-newsidx__pages ol :is(a, span) {
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    border: 1px solid transparent;
    border-radius: 50%;
    font-family: var(--a-serif);
    font-size: 1.125rem;
    color: var(--a-navy);
    transition: border-color 0.3s, background 0.3s, color 0.3s;
}
.a-newsidx__pages ol a:hover { border-color: var(--a-gold); }
.a-newsidx__pages ol .is-current { background: var(--a-navy); color: #fff; }
.a-newsidx__step {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--a-navy);
}
.a-newsidx__step.is-disabled { opacity: 0.3; }
.a-newsidx__step:not(.is-disabled):hover { color: var(--a-gold-ink); }
@media (max-width: 639px) {
    .a-newsidx__step span { display: none; }
}
.a-newsidx__empty .a-success-mark { animation: none; }
</style>
