<script setup>
// Generic CMS page (Admin → Pages): title, rich-text content and optional sections.
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import Layout from '../Layout.vue';
import { useB, pad, plain } from '../composables/useB';
import { vReveal } from '../directives';
import PageHero from '../Components/PageHero.vue';
import Frame from '../Components/Frame.vue';
import Icon from '../Components/Icon.vue';

const props = defineProps({
    page: { type: Object, default: () => ({}) },
    sections: { type: [Object, Array], default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const { ml, locale, site, L } = useB();

// Translatable fields arrive localised; older rows may still hold { en, mk, … } maps
const text = (value) => (value && typeof value === 'object' ? value[locale.value] || value.en || Object.values(value)[0] || '' : value || '');
const title = computed(() => text(props.page?.title) || site.value.site_name || '');
const content = computed(() => text(props.page?.content));
const list = computed(() => {
    const source = props.sections && typeof props.sections === 'object' ? Object.values(props.sections) : [];
    return source
        .filter((s) => s && s.is_active !== false && (text(s.title) || text(s.content) || s.image))
        .sort((a, b) => (Number(a.sort_order) || 0) - (Number(b.sort_order) || 0));
});

// Table of contents from the content's headings (long legal/info pages)
const prose = ref(null);
const toc = ref([]);
const slug = (s, i) => `${plain(s).toLowerCase().replace(/[^\p{L}\p{N}]+/gu, '-').replace(/^-|-$/g, '').slice(0, 48) || 'section'}-${i + 1}`;
const buildToc = () => {
    const el = prose.value;
    if (!el) { toc.value = []; return; }
    toc.value = [...el.querySelectorAll('h2, h3')].map((h, i) => {
        if (!h.id) h.id = slug(h.textContent, i);
        return { id: h.id, text: h.textContent.trim(), level: h.tagName === 'H3' ? 3 : 2 };
    }).filter((h) => h.text);
};
onMounted(buildToc);
watch(content, () => nextTick(buildToc));

const T = computed(() => ({
    contents: ml({ en: 'Contents', mk: 'Содржина', sr: 'Sadržaj', tr: 'İçindekiler', sq: 'Përmbajtja' }),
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
        :noIndex="!!page?.noindex"
    >
        <PageHero image="img/contact_hero.webp" :alt="title" :title="title" :eyebrow="site.site_name || ''" size="short" pos="50% 40%" max="12rem" :min-chars="Math.min(12, Math.max(8, Math.ceil(title.length / 2)))" :min-chars-wide="10">
            <template #top>{{ L.city }}</template>
        </PageHero>

        <section class="b-section b-section--after-hero b-tone-night b-pg">
            <div class="b-wrap b-grid">
                <aside class="b-pg__aside" :class="{ 'has-toc': toc.length > 1 }">
                    <nav v-if="toc.length > 1" class="b-pg__toc" :aria-label="T.contents">
                        <p class="b-label b-muted">{{ T.contents }}</p>
                        <ol>
                            <li v-for="(h, i) in toc" :key="h.id" :class="{ 'is-sub': h.level === 3 }">
                                <a :href="`#${h.id}`"><span class="b-index">{{ pad(i + 1) }}</span><span>{{ h.text }}</span></a>
                            </li>
                        </ol>
                    </nav>
                    <p v-else class="b-label b-muted"><span class="b-index">(✺)</span>&nbsp; {{ site.site_name }}</p>
                </aside>
                <div class="b-pg__main">
                    <div v-if="content" ref="prose" class="b-prose b-pg__prose" v-html="content"></div>
                </div>
            </div>
        </section>

        <section v-if="list.length" class="b-section b-tone-bone b-pg-secs">
            <div class="b-wrap">
                <div class="b-features">
                    <article v-for="(section, i) in list" :key="section.id || i" class="b-feature" :class="{ 'b-feature--flip': i % 2, 'b-pg-sec--text': !section.image }">
                        <div v-if="section.image" class="b-feature__media">
                            <Frame :src="section.image" :alt="text(section.title) || title" ratio="4 / 3" sizes="(min-width: 1024px) 58vw, 100vw" reveal parallax round />
                            <span class="b-pg-sec__num" aria-hidden="true">{{ pad(i + 1) }}</span>
                        </div>
                        <div class="b-feature__body">
                            <p v-if="text(section.subtitle)" class="b-label b-muted"><span class="b-index">{{ pad(i + 1) }}</span>&nbsp; {{ text(section.subtitle) }}</p>
                            <h2 v-if="text(section.title)" v-reveal class="b-feature__title">{{ text(section.title) }}</h2>
                            <div v-if="text(section.content)" v-reveal class="b-prose" style="--d: 1" v-html="text(section.content)"></div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
.b-pg .b-grid { row-gap: clamp(32px, 5vw, 56px); }
.b-pg__aside { display: grid; gap: 18px; align-content: start; }
@media (min-width: 1024px) {
    .b-pg__aside { grid-column: 1 / span 3; position: sticky; top: calc(var(--b-header-h) + 32px); align-self: start; }
    .b-pg__main { grid-column: 5 / span 7; }
}
.b-pg__toc { display: grid; gap: 14px; }
.b-pg__toc ol { border-top: 1px solid var(--b-line); }
.b-pg__toc li { border-bottom: 1px solid var(--b-line); }
.b-pg__toc a { display: grid; grid-template-columns: 2rem minmax(0, 1fr); gap: 8px; padding: 10px 0; font-size: 0.9375rem; line-height: 1.35; color: var(--b-fg-soft); transition: color var(--b-dur-fast) var(--b-ease); }
.b-pg__toc li.is-sub a { padding-left: 1rem; font-size: 0.875rem; }
@media (hover: hover) { .b-pg__toc a:hover { color: var(--b-sun); } }
.b-pg__prose { max-width: 68ch; font-size: clamp(1.0625rem, 1.15vw, 1.1875rem); line-height: 1.7; }
.b-pg__prose :is(h2, h3) { scroll-margin-top: calc(var(--b-header-h) + 24px); }
.b-pg__prose h2 { font-size: var(--b-fs-h3); }
.b-pg__prose h3 { font-size: var(--b-fs-h4); }
.b-pg__prose img { width: 100%; height: auto; margin-block: 1.5em; border-radius: var(--b-r); }
.b-pg__prose table { width: 100%; border-collapse: collapse; font-size: 0.9375rem; }
.b-pg__prose th,
.b-pg__prose td { padding: 10px 12px 10px 0; border-bottom: 1px solid var(--b-line); text-align: left; vertical-align: top; }
.b-pg__prose th { font-family: var(--b-font-mono); font-size: var(--b-fs-label); font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; color: var(--b-fg-muted); }

.b-pg-sec__num {
    position: absolute;
    z-index: 2;
    right: clamp(12px, 2vw, 28px);
    bottom: 0;
    translate: 0 42%;
    font-family: var(--b-font-display);
    font-size: clamp(4.5rem, 12vw, 12rem);
    font-weight: 200;
    line-height: 0.8;
    letter-spacing: -0.07em;
    color: var(--b-night);
    pointer-events: none;
}
.b-feature--flip .b-pg-sec__num { right: auto; left: clamp(12px, 2vw, 28px); }
@media (min-width: 1024px) { .b-pg-sec--text { grid-template-columns: minmax(0, 1fr); } .b-pg-sec--text .b-feature__body { max-width: 62ch; } }
</style>
