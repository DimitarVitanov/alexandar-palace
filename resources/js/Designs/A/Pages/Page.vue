<script setup>
// Design A · generic CMS page. Same props as classic Page (PageController@show: page, sections, seo).
// The page's HTML content, then its sections: sections with a (real) photo alternate photo/text,
// the others are text blocks.
import { computed } from 'vue';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Button from '@/Designs/A/Components/Button.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { PHOTOS } from '@/Designs/A/lib/photos';
import { img } from '@/Designs/A/lib/media';
import { isUsablePhoto } from '@/Designs/A/lib/placeholders';
import { useCopy } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    page: { type: Object, default: () => ({}) },
    sections: { type: [Object, Array], default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const { ml } = useLocale();
const site = useSite();
const copy = useCopy();

// config/designs.php → heroes.a.Page
const HERO = 'img/library/suite-presidential-salon.webp';

const text = (value) => (value && typeof value === 'object' ? ml(value) : value || '');
const title = computed(() => text(props.page?.title) || 'Aleksandar Palace');
const content = computed(() => text(props.page?.content));

const blocks = computed(() => Object.values(props.sections || {})
    .filter((s) => s && s.is_active !== false && (text(s.title) || text(s.content) || isUsablePhoto(s.image)))
    .sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0))
    .map((s, i) => ({
        id: s.id ?? i,
        title: text(s.title),
        subtitle: text(s.subtitle),
        content: text(s.content),
        image: isUsablePhoto(s.image) ? s.image : '',
    })));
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
        :no-index="!!page?.noindex"
    >
        <PageHero
            :image="HERO"
            position="50% 55%"
            :alt="ml(PHOTOS.presidentialSalon.alt)"
            label="Aleksandar Palace"
            :title="title"
            :crumbs="[{ label: title }]"
            :overlap="false"
        />

        <section v-if="content" class="a-section a-bg-white" :aria-label="title">
            <div class="a-container a-container--narrow">
                <div class="a-prose a-cms" v-reveal v-html="content"></div>
            </div>
        </section>

        <section
            v-for="(block, i) in blocks"
            :key="block.id"
            class="a-section"
            :class="(i + (content ? 1 : 0)) % 2 ? 'a-bg-white' : 'a-bg-ivory'"
            :aria-labelledby="block.title ? `a-cms-${block.id}` : null"
        >
            <div class="a-container" :class="{ 'a-container--narrow': !block.image }">
                <div v-if="block.image" class="a-split a-split--even a-cms-split" :class="{ 'a-cms-split--flip': i % 2 }">
                    <div class="a-cms-split__media" v-reveal>
                        <img v-defer v-bind="img(block.image, '(min-width: 1024px) 50vw, 100vw')" :alt="block.title || title" loading="lazy" decoding="async">
                    </div>
                    <div v-reveal="1">
                        <p v-if="block.subtitle" class="a-label">{{ block.subtitle }}</p>
                        <h2 v-if="block.title" :id="`a-cms-${block.id}`" class="a-h2">{{ block.title }}</h2>
                        <div v-if="block.content" class="a-prose a-cms" style="margin-top: 28px" v-html="block.content"></div>
                    </div>
                </div>
                <div v-else class="a-cms-text" v-reveal>
                    <p v-if="block.subtitle" class="a-label">{{ block.subtitle }}</p>
                    <h2 v-if="block.title" :id="`a-cms-${block.id}`" class="a-h2">{{ block.title }}</h2>
                    <div v-if="block.content" class="a-prose a-cms" style="margin-top: 28px" v-html="block.content"></div>
                </div>
            </div>
        </section>

        <CtaBand
            :label="copy.contactUs"
            :title="ml({ en: 'Questions? We are here to help', mk: 'Прашања? Тука сме да помогнеме', sr: 'Pitanja? Tu smo da pomognemo', tr: 'Sorularınız mı var? Yardıma hazırız', sq: 'Pyetje? Jemi këtu për t’ju ndihmuar' })"
            :text="ml({ en: 'Our reception is open 24/7. Call us or send a message and we will reply as soon as possible.', mk: 'Нашата рецепција е отворена 24/7. Јавете ни се или испратете порака и ќе ви одговориме што е можно поскоро.', sr: 'Naša recepcija radi 24/7. Pozovite nas ili pošaljite poruku i odgovorićemo u najkraćem roku.', tr: 'Resepsiyonumuz 7/24 açıktır. Bizi arayın ya da mesaj gönderin, en kısa sürede yanıt verelim.', sq: 'Recepsioni ynë është i hapur 24/7. Na telefononi ose dërgoni një mesazh dhe do t’ju përgjigjemi sa më shpejt.' })"
        >
            <Button href="/contacts" variant="gold" arrow>{{ copy.sendEnquiry }}</Button>
            <Button v-if="site.contact?.phone" :href="site.contact.phone_href" variant="light" icon="phone">{{ site.contact.phone }}</Button>
        </CtaBand>
    </Layout>
</template>

<style>
/* Page (Design A) — CMS content */
.a-cms h2 { font-size: var(--a-fs-h3); line-height: 1.2; margin-top: 1.8em !important; }
.a-cms h3 { font-size: var(--a-fs-h4); line-height: 1.3; margin-top: 1.6em !important; }
.a-cms h2 + *,
.a-cms h3 + * { margin-top: 0.7em !important; }
.a-cms ol { padding-left: 1.3em; }
.a-cms li + li { margin-top: 0.4em; }
.a-cms img { height: auto; }
.a-cms table { width: 100%; border-collapse: collapse; font-size: 0.9375rem; }
.a-cms :is(th, td) { padding: 12px 10px; border-bottom: 1px solid var(--a-line); text-align: left; }
.a-cms th { color: var(--a-navy); font-weight: 600; }
.a-cms-text { text-align: left; }
.a-cms-split__media {
    position: relative;
    aspect-ratio: 4 / 3;
    overflow: hidden;
    background: var(--a-ivory-deep);
}
.a-cms-split__media img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
@media (min-width: 1024px) {
    .a-cms-split--flip > :first-child { order: 2; }
}
</style>
