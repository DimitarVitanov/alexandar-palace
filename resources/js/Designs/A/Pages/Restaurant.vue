<script setup>
// Design A · Restaurant À La Carte. Same props as classic Restaurant (RestaurantController@index).
// Like classic, the à la carte menu (menuCategories) stays hidden until the real dishes,
// photos and prices are in. There are no photos of the restaurant itself: the page is
// type-led, with the terrace photo as the hero (config/designs.php → heroes.a.Restaurant).
import { computed } from 'vue';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import KeyFacts from '@/Designs/A/Components/KeyFacts.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import IconFeature from '@/Designs/A/Components/IconFeature.vue';
import ParallaxBanner from '@/Designs/A/Components/ParallaxBanner.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { PHOTOS } from '@/Designs/A/lib/photos';
import { img } from '@/Designs/A/lib/media';
import { useCopy } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    page: Object,
    sections: [Object, Array],
    menuCategories: Array,
    seo: { type: Object, default: () => ({}) },
});

const { ml } = useLocale();
const site = useSite();
const copy = useCopy();

const HERO = PHOTOS.terrace.path;
const hours = computed(() => site.value.hours || {});
const breakfast = computed(() => hours.value.breakfast || '06:30 – 10:00');
const kitchen = computed(() => hours.value.kitchen_closes || '23:00');
const phones = computed(() => site.value.contact?.restaurant_phones || []);
const firstPhone = computed(() => phones.value[0] || (site.value.contact?.phone ? { number: site.value.contact.phone, href: site.value.contact.phone_href } : null));

const title = computed(() => ml({ en: 'Restaurant À La Carte', mk: 'Ресторан À La Carte', sr: 'Restoran À La Carte', tr: 'À La Carte Restoran', sq: 'Restorant À La Carte' }));

const facts = computed(() => [
    { icon: 'clock', label: ml({ en: 'Breakfast', mk: 'Појадок', sr: 'Doručak', tr: 'Kahvaltı', sq: 'Mëngjesi' }), value: breakfast.value },
    { icon: 'restaurant', label: ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restoranti' }), value: hours.value.restaurant || '07:00 – 23:00' },
    { icon: 'dining', label: ml({ en: 'Kitchen', mk: 'Кујна', sr: 'Kuhinja', tr: 'Mutfak', sq: 'Kuzhina' }), value: ml({ en: `Until ${kitchen.value}`, mk: `До ${kitchen.value}`, sr: `Do ${kitchen.value}`, tr: `${kitchen.value}’e kadar`, sq: `Deri në ${kitchen.value}` }) },
    firstPhone.value && { icon: 'phone', label: copy.value.reservations, value: firstPhone.value.number },
].filter(Boolean));

// The day at the restaurant (type-led "carte")
const moments = computed(() => [
    {
        name: ml({ en: 'Breakfast', mk: 'Појадок', sr: 'Doručak', tr: 'Kahvaltı', sq: 'Mëngjesi' }),
        time: breakfast.value,
        text: ml({ en: 'A relaxed start to the day', mk: 'Опуштен почеток на денот', sr: 'Opušten početak dana', tr: 'Güne rahat bir başlangıç', sq: 'Një fillim i qetë i ditës' }),
    },
    {
        name: ml({ en: 'Lunch', mk: 'Ручек', sr: 'Ručak', tr: 'Öğle yemeği', sq: 'Dreka' }),
        time: 'À la carte',
        text: ml({ en: 'Business lunches and lighter dishes', mk: 'Деловни ручеци и полесни јадења', sr: 'Poslovni ručkovi i lakša jela', tr: 'İş yemekleri ve hafif tabaklar', sq: 'Dreka pune dhe pjata më të lehta' }),
    },
    {
        name: ml({ en: 'Dinner', mk: 'Вечера', sr: 'Večera', tr: 'Akşam yemeği', sq: 'Darka' }),
        time: ml({ en: `Until ${kitchen.value}`, mk: `До ${kitchen.value}`, sr: `Do ${kitchen.value}`, tr: `${kitchen.value}’e kadar`, sq: `Deri në ${kitchen.value}` }),
        text: ml({ en: 'A quiet dinner from the à la carte menu', mk: 'Мирна вечера од а ла карт менито', sr: 'Mirna večera sa à la carte menija', tr: 'À la carte menüden sakin bir akşam yemeği', sq: 'Një darkë e qetë nga menuja à la carte' }),
    },
]);

const features = computed(() => [
    { icon: 'clock', title: ml({ en: 'Breakfast', mk: 'Појадок', sr: 'Doručak', tr: 'Kahvaltı', sq: 'Mëngjesi' }), text: ml({ en: `Served every morning, ${breakfast.value}`, mk: `Секое утро, ${breakfast.value}`, sr: `Svakog jutra, ${breakfast.value}`, tr: `Her sabah, ${breakfast.value}`, sq: `Çdo mëngjes, ${breakfast.value}` }) },
    { icon: 'restaurant', title: 'À la carte', text: ml({ en: 'Macedonian recipes and contemporary dishes for lunch and dinner', mk: 'Македонски рецепти и современи јадења за ручек и вечера', sr: 'Makedonski recepti i savremena jela za ručak i večeru', tr: 'Öğle ve akşam yemeği için Makedon tarifleri ve çağdaş tabaklar', sq: 'Receta maqedonase dhe pjata bashkëkohore për drekë dhe darkë' }) },
    { icon: 'cocktail', title: ml({ en: 'The bar', mk: 'Барот', sr: 'Bar', tr: 'Bar', sq: 'Bari' }), text: ml({ en: 'A selection of fine wines and cocktails to end the day', mk: 'Избрани вина и коктели за крај на денот', sr: 'Izbor finih vina i koktela za kraj dana', tr: 'Günü tamamlamak için seçkin şaraplar ve kokteyller', sq: 'Një përzgjedhje verërash dhe koktejesh për fundin e ditës' }) },
    { icon: 'rings', title: ml({ en: 'Events & banquets', mk: 'Настани и банкети', sr: 'Događaji i banketi', tr: 'Etkinlikler ve ziyafetler', sq: 'Evente dhe banketa' }), text: ml({ en: 'Menus for weddings, celebrations and congress guests', mk: 'Менија за свадби, прослави и гости на конгреси', sr: 'Meniji za venčanja, proslave i goste kongresa', tr: 'Düğünler, kutlamalar ve kongre misafirleri için menüler', sq: 'Menu për dasma, festime dhe të ftuar në kongrese' }) },
]);

const TENNIS_IMG = 'img/tennis-restaurant/5C8B3760-FC2B-4EAD-B731-9663CD55A9D9-2048x2048.webp';
const tennisAlt = computed(() => ml({ en: 'An iced coffee on the terrace of the Tennis Court Restaurant', mk: 'Ладно кафе на терасата на Ресторанот на Тениско', sr: 'Ledena kafa na terasi restorana kod teniskih terena', tr: 'Tenis Kortu Restoranı’nın terasında buzlu kahve', sq: 'Kafe e ftohtë në tarracën e restorantit te fushat e tenisit' }));
const banquetImage = computed(() => ({ ...img('img/library/banquet-tables-wide.webp', '100vw'), alt: ml({ en: 'The banquet hall set with round tables and candelabras', mk: 'Банкетната сала со тркалезни маси и свеќници', sr: 'Banket sala sa okruglim stolovima i svećnjacima', tr: 'Yuvarlak masalar ve şamdanlarla hazırlanmış ziyafet salonu', sq: 'Salla e banketeve me tavolina të rrumbullakëta dhe shandanë' }) }));
</script>

<template>
    <Layout
        :title="seo?.title || title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
    >
        <PageHero
            :image="HERO"
            position="50% 52%"
            :alt="ml(PHOTOS.terrace.alt)"
            :label="ml({ en: 'Dining', mk: 'Гастрономија', sr: 'Gastronomija', tr: 'Yeme-içme', sq: 'Gastronomi' })"
            :title="title"
            :text="ml({ en: 'Macedonian flavors and contemporary cuisine, from an early breakfast to a late dinner.', mk: 'Македонски вкусови и современа кујна, од ран појадок до доцна вечера.', sr: 'Makedonski ukusi i savremena kuhinja, od ranog doručka do kasne večere.', tr: 'Erken kahvaltıdan geç akşam yemeğine kadar Makedon lezzetleri ve çağdaş mutfak.', sq: 'Shije maqedonase dhe kuzhinë bashkëkohore, nga mëngjesi i hershëm deri te darka e vonë.' })"
            :crumbs="[{ label: title }]"
        />

        <KeyFacts :items="facts" :label="ml({ en: 'Opening hours', mk: 'Работно време', sr: 'Radno vreme', tr: 'Çalışma saatleri', sq: 'Orari' })">
            <Button v-if="firstPhone" :href="firstPhone.href" variant="gold" size="sm" icon="phone">{{ ml({ en: 'Reserve a table', mk: 'Резервирајте маса', sr: 'Rezervišite sto', tr: 'Masa ayırtın', sq: 'Rezervoni tavolinë' }) }}</Button>
            <Button v-else href="/contacts" variant="gold" size="sm">{{ copy.contactUs }}</Button>
        </KeyFacts>

        <!-- À la carte -->
        <section class="a-section a-section--after-overlap a-bg-white" aria-labelledby="a-resto-intro-title">
            <div class="a-container">
                <div class="a-split a-resto-intro">
                    <div v-reveal>
                        <p class="a-label">À la carte</p>
                        <h2 id="a-resto-intro-title" class="a-h2">{{ ml({ en: 'Macedonian flavors, contemporary cuisine', mk: 'Македонски вкусови, современа кујна', sr: 'Makedonski ukusi, savremena kuhinja', tr: 'Makedon lezzetleri, çağdaş mutfak', sq: 'Shije maqedonase, kuzhinë bashkëkohore' }) }}</h2>
                        <span class="a-rule a-rule--gold a-resto-intro__rule" aria-hidden="true"></span>
                        <p class="a-lead">{{ ml({ en: 'Our à la carte restaurant brings together traditional Macedonian recipes and contemporary cuisine.', mk: 'Нашиот а ла карт ресторан ги спојува традиционалните македонски рецепти и современата кујна.', sr: 'Naš à la carte restoran spaja tradicionalne makedonske recepte i savremenu kuhinju.', tr: 'À la carte restoranımız geleneksel Makedon tariflerini çağdaş mutfakla buluşturur.', sq: 'Restoranti ynë à la carte bashkon recetat tradicionale maqedonase me kuzhinën bashkëkohore.' }) }}</p>
                        <p class="a-text" style="margin-top: 18px">{{ ml({
                            en: `Start the day with breakfast, meet for a business lunch or end it with a quiet dinner: the kitchen is open until ${kitchen}.`,
                            mk: `Започнете го денот со појадок, закажете деловен ручек или завршете го со мирна вечера: кујната работи до ${kitchen}.`,
                            sr: `Započnite dan doručkom, dogovorite poslovni ručak ili ga završite mirnom večerom: kuhinja radi do ${kitchen}.`,
                            tr: `Güne kahvaltıyla başlayın, iş yemeğinde buluşun ya da günü sakin bir akşam yemeğiyle kapatın: mutfak ${kitchen}’e kadar açık.`,
                            sq: `Filloni ditën me mëngjes, takohuni për një drekë pune ose përfundojeni me një darkë të qetë: kuzhina punon deri në ${kitchen}.`,
                        }) }}</p>
                        <div v-if="phones.length" class="a-resto-phones">
                            <p class="a-resto-phones__label">{{ copy.reservations }}</p>
                            <a v-for="p in phones" :key="p.href" :href="p.href" class="a-resto-phones__link"><Icon name="phone" :size="20" :stroke="1.3" />{{ p.number }}</a>
                        </div>
                    </div>

                    <aside class="a-carte" v-reveal="2" :aria-label="ml({ en: 'The day at the restaurant', mk: 'Денот во ресторанот', sr: 'Dan u restoranu', tr: 'Restoranda bir gün', sq: 'Dita në restorant' })">
                        <div class="a-carte__frame">
                            <p class="a-carte__kicker">Aleksandar Palace</p>
                            <p class="a-carte__title">À la carte</p>
                            <span class="a-carte__ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                            <ul class="a-carte__list">
                                <li v-for="m in moments" :key="m.name">
                                    <div class="a-carte__row">
                                        <span class="a-carte__name">{{ m.name }}</span>
                                        <span class="a-carte__dots" aria-hidden="true"></span>
                                        <span class="a-carte__time">{{ m.time }}</span>
                                    </div>
                                    <p class="a-carte__text">{{ m.text }}</p>
                                </li>
                            </ul>
                            <span class="a-carte__ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                            <p class="a-carte__sign">{{ ml({ en: 'Bon appétit', mk: 'Пријатно', sr: 'Prijatno', tr: 'Afiyet olsun', sq: 'Ju bëftë mirë' }) }}</p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <!-- Dining at the hotel -->
        <section class="a-section a-bg-ivory" aria-labelledby="a-resto-dining-title">
            <div class="a-container">
                <SectionHeading align="center" :label="ml({ en: 'Dining at the hotel', mk: 'Гастрономија во хотелот', sr: 'Gastronomija u hotelu', tr: 'Otelde yeme-içme', sq: 'Gastronomia në hotel' })">
                    <template #title><span id="a-resto-dining-title">{{ ml({ en: 'From the first coffee to the last glass', mk: 'Од првото кафе до последната чаша', sr: 'Od prve kafe do poslednje čaše', tr: 'İlk kahveden son kadehe', sq: 'Nga kafeja e parë te gota e fundit' }) }}</span></template>
                </SectionHeading>
                <ul class="a-facilities">
                    <li v-for="(f, i) in features" :key="f.icon" v-reveal="i">
                        <IconFeature :icon="f.icon" :title="f.title" :text="f.text" />
                    </li>
                </ul>
            </div>
        </section>

        <!-- Banquets -->
        <ParallaxBanner
            :image="banquetImage"
            position="50% 55%"
            :label="ml({ en: 'Private dining', mk: 'Приватни прослави', sr: 'Privatne proslave', tr: 'Özel davetler', sq: 'Darka private' })"
            :title="ml({ en: 'Menus for weddings and banquets', mk: 'Менија за свадби и банкети', sr: 'Meniji za venčanja i bankete', tr: 'Düğün ve ziyafet menüleri', sq: 'Menu për dasma dhe banketa' })"
            :text="ml({ en: 'From a family lunch to a wedding for 750 guests, our kitchen prepares the menu with you.', mk: 'Од семеен ручек до свадба за 750 гости, нашата кујна го подготвува менито заедно со вас.', sr: 'Od porodičnog ručka do venčanja za 750 gostiju, naša kuhinja priprema meni zajedno sa vama.', tr: 'Bir aile öğle yemeğinden 750 kişilik bir düğüne kadar mutfağımız menüyü sizinle birlikte hazırlar.', sq: 'Nga një drekë familjare deri te një dasmë për 750 të ftuar, kuzhina jonë e përgatit menunë së bashku me ju.' })"
        >
            <Button href="/celebrations" variant="gold" arrow>{{ ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' }) }}</Button>
            <Button href="/congress-center" variant="light">{{ ml({ en: 'Congress Center', mk: 'Конгресен центар', sr: 'Kongresni centar', tr: 'Kongre Merkezi', sq: 'Qendra e Kongreseve' }) }}</Button>
        </ParallaxBanner>

        <!-- The terrace -->
        <section class="a-section a-bg-white" aria-labelledby="a-resto-terrace-title">
            <div class="a-container">
                <div class="a-split a-split--even a-resto-terrace">
                    <div class="a-resto-terrace__media" v-reveal>
                        <div class="a-resto-terrace__img a-zoom">
                            <img v-defer :src="img(TENNIS_IMG).src" :alt="tennisAlt" width="2048" height="2048" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="a-resto-terrace__text" v-reveal="2">
                        <p class="a-label">{{ ml({ en: 'The terrace', mk: 'Терасата', sr: 'Terasa', tr: 'Teras', sq: 'Tarraca' }) }}</p>
                        <h2 id="a-resto-terrace-title" class="a-h2">{{ ml({ en: 'Tennis Court Restaurant', mk: 'Ресторан на Тениско', sr: 'Restoran kod teniskih terena', tr: 'Tenis Kortu Restoranı', sq: 'Restoranti te fushat e tenisit' }) }}</h2>
                        <span class="a-rule a-rule--gold a-resto-intro__rule" aria-hidden="true"></span>
                        <p class="a-lead">{{ ml({ en: 'Coffee and cakes during the day, fresh drinks after a match and relaxed meals on the terrace beside the hotel’s tennis courts.', mk: 'Кафе и колачи преку ден, свежи пијалаци по натпреварот и опуштени оброци на терасата покрај хотелските тениски терени.', sr: 'Kafa i kolači tokom dana, osvežavajuća pića posle meča i opušteni obroci na terasi pored hotelskih teniskih terena.', tr: 'Gün boyu kahve ve pasta, maç sonrası ferahlatıcı içecekler ve otelin tenis kortlarının yanındaki terasta keyifli yemekler.', sq: 'Kafe dhe ëmbëlsira gjatë ditës, pije freskuese pas ndeshjes dhe vakte të qeta në tarracën pranë fushave të tenisit të hotelit.' }) }}</p>
                        <p v-if="hours.tennis_restaurant" class="a-resto-terrace__hours"><Icon name="clock" :size="18" :stroke="1.3" />{{ ml({ en: 'Opening hours', mk: 'Работно време', sr: 'Radno vreme', tr: 'Çalışma saatleri', sq: 'Orari' }) }} <strong>{{ hours.tennis_restaurant }}</strong></p>
                        <div class="a-actions" style="margin-top: 36px">
                            <Button href="/tennis-restaurant" variant="outline" arrow>{{ copy.discover }}</Button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <CtaBand
            :label="copy.reservations"
            :title="ml({ en: 'Reserve a table', mk: 'Резервирајте маса', sr: 'Rezervišite sto', tr: 'Masa ayırtın', sq: 'Rezervoni një tavolinë' })"
            :text="ml({ en: 'Call the restaurant and our team will be glad to arrange your table.', mk: 'Јавете се во ресторанот и нашиот тим со задоволство ќе ви ја подготви масата.', sr: 'Pozovite restoran i naš tim će vam rado pripremiti sto.', tr: 'Restoranı arayın, ekibimiz masanızı memnuniyetle hazırlasın.', sq: 'Telefononi restorantin dhe ekipi ynë do t’jua përgatisë me kënaqësi tavolinën.' })"
        >
            <Button v-for="(p, i) in phones" :key="p.href" :href="p.href" :variant="i === 0 ? 'gold' : 'light'" icon="phone">{{ p.number }}</Button>
            <Button v-if="!phones.length" href="/contacts" variant="gold" arrow>{{ copy.contactUs }}</Button>
        </CtaBand>
    </Layout>
</template>

<style>
/* Restaurant · intro */
.a-resto-intro { align-items: center; }
.a-resto-intro__rule { margin: 30px 0; }
.a-resto-phones {
    display: grid;
    gap: 6px;
    margin-top: 40px !important;
    padding-top: 28px;
    border-top: 1px solid var(--a-line);
}
.a-resto-phones__label {
    margin-bottom: 8px !important;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--a-gold-ink);
}
.a-resto-phones__link {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    width: fit-content;
    font-family: var(--a-serif);
    font-size: clamp(1.375rem, 1.2rem + 0.7vw, 1.75rem);
    color: var(--a-navy);
    transition: color 0.3s;
}
.a-resto-phones__link .a-icon { color: var(--a-gold); }
.a-resto-phones__link:hover { color: var(--a-gold-ink); }

/* Restaurant · the "carte": a printed-menu card with a double gold frame */
.a-carte {
    position: relative;
    padding: clamp(14px, 1.6vw, 18px);
    background: var(--a-ivory);
    box-shadow: var(--a-shadow-card);
}
.a-carte__frame {
    position: relative;
    padding: clamp(40px, 5vw, 72px) clamp(24px, 4.5vw, 64px);
    border: 1px solid rgba(179, 147, 97, 0.6);
    text-align: center;
}
.a-carte__frame::before {
    content: '';
    position: absolute;
    inset: 6px;
    border: 1px solid rgba(179, 147, 97, 0.25);
    pointer-events: none;
}
.a-carte__kicker {
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.32em;
    text-transform: uppercase;
    color: var(--a-gold-ink);
}
.a-carte__title {
    margin-top: 10px !important;
    font-family: var(--a-serif);
    font-style: italic;
    font-size: clamp(2.5rem, 2rem + 2vw, 3.75rem);
    line-height: 1.05;
    color: var(--a-navy);
}
.a-carte__ornament {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin: 28px auto;
    color: var(--a-gold);
}
.a-carte__ornament span { width: 56px; height: 1px; background: currentColor; }
.a-carte__ornament i {
    width: 7px;
    height: 7px;
    border: 1px solid currentColor;
    transform: rotate(45deg);
}
.a-carte__list {
    display: grid;
    gap: 28px;
    margin: 0;
    padding: 0;
    list-style: none;
    text-align: left;
}
.a-carte__row {
    display: flex;
    align-items: baseline;
    gap: 12px;
}
.a-carte__name {
    font-family: var(--a-serif);
    font-size: clamp(1.25rem, 1.12rem + 0.5vw, 1.5rem);
    color: var(--a-navy);
}
.a-carte__dots {
    flex: 1;
    min-width: 24px;
    border-bottom: 1px dotted var(--a-line-strong);
    transform: translateY(-5px);
}
.a-carte__time {
    font-size: 0.8125rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    white-space: nowrap;
    color: var(--a-gold-ink);
}
.a-carte__text {
    margin-top: 4px !important;
    font-size: 0.9375rem;
    color: var(--a-muted);
}
.a-carte__sign {
    font-family: var(--a-serif);
    font-style: italic;
    font-size: clamp(1.375rem, 1.2rem + 0.7vw, 1.75rem);
    color: var(--a-navy);
}

/* Restaurant · the terrace (square photo beside the text) */
.a-resto-terrace__media { position: relative; padding: 0 0 26px 26px; }
.a-resto-terrace__media::before {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 62%;
    height: 62%;
    border: 1px solid var(--a-gold);
}
.a-resto-terrace__img {
    position: relative;
    aspect-ratio: 1;
    background: var(--a-ivory-deep);
    box-shadow: var(--a-shadow-soft);
}
.a-resto-terrace__img img { width: 100%; height: 100%; object-fit: cover; }
.a-resto-terrace__media:hover .a-zoom img { transform: scale(1.04); }
.a-resto-terrace__hours {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 28px !important;
    padding-top: 22px;
    border-top: 1px solid var(--a-line);
    font-size: 0.8125rem;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--a-gold-ink);
}
.a-resto-terrace__hours strong {
    margin-left: auto;
    font-family: var(--a-serif);
    font-size: 1.25rem;
    font-weight: 400;
    letter-spacing: 0;
    text-transform: none;
    color: var(--a-navy);
}
@media (min-width: 1024px) {
    .a-resto-terrace__text { max-width: 500px; }
}
</style>
