<script setup>
import { computed } from 'vue';
import Layout from '../Layout.vue';
import { useB, longestWord } from '../composables/useB';
import PageHero from '../Components/PageHero.vue';
import { vReveal } from '../directives';
import SectionHead from '../Components/SectionHead.vue';
import RevealText from '../Components/RevealText.vue';
import Frame from '../Components/Frame.vue';
import VenueGallery from '../Components/VenueGallery.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';

const props = defineProps({
    galleryImages: { type: Array, default: () => [] },
    dishes: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, site, L } = useB();

// Display copy written for this design (the CMS keys stay for the smaller texts)
const C = computed(() => ({
    lead: ml({
        en: 'Coffee, drinks and food on the terrace by the tennis courts.',
        mk: 'Кафе, пијалоци и храна на терасата покрај тениските терени.',
        sr: 'Kafa, pića i hrana na terasi pored teniskih terena.',
        tr: 'Tenis kortlarının yanındaki terasta kahve, içecek ve yemek.',
        sq: 'Kafe, pije dhe ushqim në tarracën pranë fushave të tenisit.',
    }),
    statement: ml({ en: 'From the first coffee to the last match.', mk: 'Од првото кафе до последниот меч.', sr: 'Od prve kafe do poslednjeg meča.', tr: 'İlk kahveden son maça kadar.', sq: 'Nga kafeja e parë te ndeshja e fundit.' }),
    intro: ml({
        en: 'Coffee, cakes and snacks during the day; cocktails, juices and wine in the evening, with a view of the courts.',
        mk: 'Кафе, колачи и грицки преку ден; коктели, сокови и вино навечер, со поглед кон тениските терени.',
        sr: 'Kafa, kolači i grickalice tokom dana; kokteli, sokovi i vino uveče, sa pogledom na teniske terene.',
        tr: 'Gün boyunca kahve, pasta ve atıştırmalıklar; akşamları kokteyller, meyve suları ve şarap, kort manzarasıyla.',
        sq: 'Kafe, ëmbëlsira dhe ushqime të lehta gjatë ditës; kokteje, lëngje dhe verë në mbrëmje, me pamje nga fushat e tenisit.',
    }),
    events: ml({ en: 'Birthdays and family parties', mk: 'Родендени и семејни забави', sr: 'Rođendani i porodične proslave', tr: 'Doğum günleri ve aile kutlamaları', sq: 'Ditëlindje dhe festa familjare' }),
    eventsText: ml({
        en: 'We host birthdays, family gatherings, private and corporate events. Tell us the date and the number of guests.',
        mk: 'Организираме родендени, семејни собири, приватни и корпоративни настани. Кажете ни го датумот и бројот на гости.',
        sr: 'Organizujemo rođendane, porodična okupljanja, privatne i korporativne događaje. Recite nam datum i broj gostiju.',
        tr: 'Doğum günleri, aile buluşmaları, özel ve kurumsal etkinlikler düzenliyoruz. Bize tarihi ve misafir sayısını söyleyin.',
        sq: 'Organizojmë ditëlindje, takime familjare, evente private dhe korporative. Na tregoni datën dhe numrin e të ftuarve.',
    }),
    gallery: ml({ en: 'From the kitchen', mk: 'Од кујната', sr: 'Iz kuhinje', tr: 'Mutfaktan', sq: 'Nga kuzhina' }),
    close: ml({ en: 'See you on the terrace.', mk: 'Се гледаме на терасата.', sr: 'Vidimo se na terasi.', tr: 'Terasta görüşmek üzere.', sq: 'Shihemi në tarracë.' }),
    orCall: ml({ en: 'or call', mk: 'или јавете се на', sr: 'ili pozovite', tr: 'veya arayın', sq: 'ose telefononi' }),
}));

const tr = (key) => t(`tennisRestaurant.${key}`);

const features = computed(() => [
    { title: tr('great_coffee'), text: tr('coffee_desc'), glyph: '<path d="M4 9.5h12.5v4.5a6 6 0 0 1-6 6h-.5a6 6 0 0 1-6-6V9.5z"/><path d="M16.5 11.2h1.3a2.6 2.6 0 0 1 0 5.2h-1.6"/><path d="M8.2 3.6c-.9 1.1.9 2 0 3.2M12.2 3.6c-.9 1.1.9 2 0 3.2"/>' },
    { title: tr('fresh_drinks'), text: tr('drinks_desc'), glyph: '<path d="M5.5 6.5h13l-1.8 13.5H7.3z"/><path d="M6.2 11h11.6"/><path d="M13.5 6.5l3-4.5h2.5"/><circle cx="17.6" cy="6.6" r="2.4"/>' },
    { title: tr('birthdays_events'), text: tr('events_desc'), glyph: '<path d="M12 2.8a6.2 6.2 0 0 1 6.2 6.2c0 4.1-3.6 7.3-6.2 7.3S5.8 13.1 5.8 9A6.2 6.2 0 0 1 12 2.8z"/><path d="M11.1 16.3l-.6 1.4h3l-.6-1.4M12 17.7c0 1.6-2.2 1.9-2.2 3.5"/><path d="M9.2 7.2a3 3 0 0 1 2-1.9"/>' },
]);
const gallery = computed(() => props.galleryImages.map((file, i) => ({ src: `img/tennis-restaurant/${file}`, alt: `${tr('gallery_title')} — ${L.value.photo} ${i + 1}` })));
</script>

<template>
    <Layout
        :title="seo?.title || tr('page_title')"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
        :hideBookingSection="true"
    >
        <PageHero
            image="img/activities/teniszaweb.webp"
            :alt="tr('page_title')"
            pos="50% 40%"
            pos-mobile="50% 40%"
            :eyebrow="site.site_name || ''"
            :title="tr('hero_title')"
            :lead="C.lead"
        >
            <div class="b-hero__actions">
                <Btn href="/contacts" size="lg" :label="tr('plan_event')" />
                <a v-if="site.contact?.phone_href" :href="site.contact.phone_href" class="b-textlink">{{ C.orCall }}&nbsp;<span>{{ site.contact.phone }}</span></a>
            </div>
        </PageHero>

        <!-- ============ INTRO ============ -->
        <section class="b-section b-tone-bone b-tr-intro">
            <div class="b-wrap b-grid">
                <div class="b-tr-intro__text">
                    <RevealText tag="h2" class="b-h2 b-tr-intro__title" :text="C.statement" />
                    <p v-reveal class="b-tr-intro__lead">{{ C.intro }}</p>
                    <dl class="b-tr-hours">
                        <div v-if="site.hours?.tennis_restaurant"><dt>{{ t('nav.tennis_restaurant') }}</dt><dd class="b-num">{{ site.hours.tennis_restaurant }}</dd></div>
                        <div v-if="site.hours?.sport_courts"><dt>{{ t('activities.tennis_club') }}</dt><dd class="b-num">{{ site.hours.sport_courts }}</dd></div>
                    </dl>
                </div>
                <div class="b-tr-intro__media">
                    <div class="b-tr-intro__big">
                        <Frame src="img/tennis-restaurant/5C8B3760-FC2B-4EAD-B731-9663CD55A9D9-2048x2048.webp" :alt="tr('great_coffee')" ratio="4 / 5" pos="50% 40%" sizes="(min-width: 1024px) 40vw, 86vw" reveal />
                    </div>
                    <div class="b-tr-intro__small">
                        <Frame src="img/library/terrace-cocktail.webp" :alt="tr('fresh_drinks')" ratio="3 / 4" pos="30% 55%" sizes="(min-width: 1024px) 18vw, 44vw" reveal :delay="2" />
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ COFFEE, DRINKS, EVENTS ============ -->
        <section class="b-section b-tone-night">
            <div class="b-wrap">
                <SectionHead :title="ml({ en: 'Coffee, drinks & celebrations', mk: 'Кафе, пијалоци и прослави', sr: 'Kafa, pića i proslave', tr: 'Kahve, içecekler ve kutlamalar', sq: 'Kafe, pije dhe festime' })" />
                <ol class="b-tr-feat">
                    <li v-for="(f, i) in features" :key="i" v-reveal class="b-tr-feat__card" :style="{ '--d': i }">
                        <span class="b-tr-feat__glyph"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" v-html="f.glyph"></svg></span>
                        <h3 class="b-tr-feat__title">{{ f.title }}</h3>
                        <p class="b-tr-feat__text">{{ f.text }}</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ============ BIRTHDAYS & EVENTS ============ -->
        <section class="b-section b-tone-bone b-tr-events" aria-labelledby="b-tr-events-title">
            <div class="b-wrap b-grid">
                <div class="b-tr-events__media">
                    <Frame src="img/tennis-restaurant/IMG_8753-prp6uzwtgs0wq8y7xcdjftwjbwyvk1dwtmjwmw6bns.webp" :alt="tr('birthdays_events')" ratio="1 / 1" sizes="400px" reveal />
                </div>
                <div class="b-tr-events__body">
                    <RevealText id="b-tr-events-title" tag="h2" class="b-h2" :text="C.events" />
                    <p v-reveal class="b-tr-events__text">{{ C.eventsText }}</p>
                    <div><Btn href="/contacts" size="lg" :label="tr('plan_event')" /></div>
                </div>
            </div>
        </section>

        <!-- ============ GALLERY (small photos, shown small) ============ -->
        <section v-if="gallery.length" class="b-section b-tone-bone" style="padding-top: 0">
            <div class="b-wrap">
                <SectionHead :title="C.gallery" />
                <VenueGallery :images="gallery" :cols="5" ratio="4 / 5" :label="C.gallery" sizes="(min-width: 1024px) 20vw, 50vw" />
            </div>
        </section>

        <!-- ============ CTA ============ -->
        <section class="b-cta b-tone-sun" aria-labelledby="b-tr-cta">
            <div class="b-wrap b-cta__inner">
                <h2 id="b-tr-cta" v-reveal class="b-cta__title" :style="{ '--word': longestWord(C.close) }">{{ C.close }}</h2>
                <div class="b-cta__side">
                    <div class="b-cta__actions">
                        <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" icon="phone" size="lg" :label="site.contact.phone" :aria-label="`${L.call}: ${site.contact.phone}`" />
                        <Btn href="/contacts" variant="ghost" size="lg" :label="tr('get_in_touch')" />
                    </div>
                    <p v-if="site.hours?.tennis_restaurant" class="b-cta__facts">{{ t('nav.tennis_restaurant') }} · {{ site.hours.tennis_restaurant }}</p>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Tennis Court Restaurant — page layout */
/* Intro */
.b-tr-intro .b-grid { row-gap: clamp(56px, 8vw, 96px); align-items: center; }
.b-tr-intro__text { display: grid; gap: clamp(20px, 2.6vw, 34px); align-content: start; }
.b-tr-intro__title { max-width: 14ch; }
.b-tr-intro__lead { max-width: 46ch; font-size: var(--b-fs-lead); line-height: 1.5; color: var(--b-fg-soft); }
.b-tr-intro__media { position: relative; padding: 0 0 clamp(56px, 10vw, 96px) 0; }
.b-tr-intro__big { width: 82%; margin-left: auto; }
.b-tr-intro__small { position: absolute; left: 0; bottom: 0; width: 44%; z-index: 1; }
.b-tr-intro__small .b-frame { outline: clamp(5px, 0.7vw, 10px) solid var(--b-bone); }
@media (min-width: 1024px) {
    .b-tr-intro__text { grid-column: 1 / span 6; }
    .b-tr-intro__media { grid-column: 8 / -1; }
}

/* Features */
.b-tr-feat { display: grid; gap: var(--b-gap); }
@media (min-width: 900px) {
    .b-tr-feat { grid-template-columns: repeat(3, minmax(0, 1fr)); grid-template-rows: auto minmax(clamp(90px, 11vw, 170px), 1fr) auto; row-gap: 0; }
    .b-tr-feat > .b-tr-feat__card { grid-row: span 3; grid-template-rows: subgrid; min-height: 0; row-gap: 18px; }
}
.b-tr-feat__card {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: grid;
    grid-template-rows: auto 1fr auto;
    gap: 18px;
    min-height: clamp(300px, 30vw, 440px);
    padding: clamp(22px, 2.6vw, 36px);
    border-radius: var(--b-r-sm);
    background: var(--b-concrete);
    transition: color var(--b-dur) var(--b-ease);
}
.b-tr-feat__card::before { content: ''; position: absolute; inset: 0; z-index: -1; background: var(--b-sun); transform: translateY(101%); transition: transform var(--b-dur-slow) var(--b-ease); }
.b-tr-feat__glyph { display: grid; place-items: center; width: clamp(52px, 4.4vw, 64px); aspect-ratio: 1; border-radius: 50%; border: 1px solid var(--b-line-strong); color: var(--b-sun); transition: background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease), transform var(--b-dur) var(--b-ease); }
.b-tr-feat__glyph svg { width: 48%; height: 48%; }
.b-tr-feat__title { align-self: end; font-size: clamp(1.35rem, 2.2vw, 2.1rem); font-weight: 500; letter-spacing: -0.035em; line-height: 1.04; }
.b-tr-feat__text { color: var(--b-fg-soft); max-width: 40ch; transition: color var(--b-dur) var(--b-ease); }
@media (hover: hover) {
    .b-tr-feat__card:hover { color: var(--b-night); }
    .b-tr-feat__card:hover::before { transform: none; }
    .b-tr-feat__card:hover .b-tr-feat__glyph { background: var(--b-night); color: var(--b-sun); transform: rotate(-10deg); }
    .b-tr-feat__card:hover .b-tr-feat__text { color: var(--b-night); }
}

/* Events */
.b-tr-events .b-grid { row-gap: clamp(40px, 6vw, 72px); align-items: center; }
.b-tr-events__media { position: relative; max-width: 400px; }
.b-tr-events__badge { position: absolute; top: clamp(14px, 2vw, 28px); right: clamp(14px, 2vw, 28px); width: clamp(72px, 7vw, 110px); }
.b-tr-events__badge svg { width: 42%; height: 42%; }
.b-tr-events__body { display: grid; gap: clamp(20px, 2.4vw, 30px); align-content: start; }
.b-tr-events__text { max-width: 50ch; font-size: var(--b-fs-lead); line-height: 1.5; color: var(--b-fg-soft); }
.b-tr-events__list { display: grid; border-top: 1px solid var(--b-line); }
@media (min-width: 640px) { .b-tr-events__list { grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 24px; } }
.b-tr-events__list li { display: flex; align-items: center; gap: 12px; padding: 14px 0; border-bottom: 1px solid var(--b-line); font-family: var(--b-font-display); font-size: clamp(0.98rem, 1.2vw, 1.12rem); font-weight: 500; letter-spacing: -0.02em; }
.b-tr-events__check { display: grid; place-items: center; flex: none; width: 30px; height: 30px; border-radius: 50%; background: var(--b-night); color: var(--b-sun); }
.b-tr-events__check svg { width: 15px; height: 15px; }
@media (min-width: 1024px) {
    .b-tr-events__media { grid-column: 1 / span 5; }
    .b-tr-events__body { grid-column: 7 / -1; }
}

.b-tr-hours { max-width: 440px; border-top: 1px solid var(--b-line); }
.b-tr-hours > div { display: flex; justify-content: space-between; gap: 16px; padding: 14px 0; border-bottom: 1px solid var(--b-line); }
.b-tr-hours dt { color: var(--b-fg-muted); font-size: 0.9375rem; }
.b-tr-hours dd { font-size: 1.0625rem; white-space: nowrap; }
</style>
