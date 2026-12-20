<script setup>
// Design A · Menu of the day (/restaurant-menu). Same props and data as classic MenuOfTheDay
// (RestaurantController@menuOfTheDay: sections = active menu categories with their items,
// phone = the contact phone setting), with classic's sample menu when there are none.
// Not linked from the navigation and always noindex, like classic.
import { computed } from 'vue';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { PHOTOS } from '@/Designs/A/lib/photos';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    sections: { type: Array, default: () => [] },
    phone: { type: String, default: '' },
    seo: { type: Object, default: () => ({}) },
});

const site = useSite();
const { locale, ml } = useLocale();

// config/designs.php → heroes.a.MenuOfTheDay
const HERO = PHOTOS.terrace.path;

// Classic's sample menu, shown while no menu categories are active
const demoSectionsData = {
    en: [
        { title: 'Starters', subtitle: 'A dish of your choice from the list below', items: [{ name: 'Marinated Shrimp', description: 'Fresh Shrimp, Olive Oil, Tomato Sauce' }, { name: 'Avocado & Mango', description: 'Avocado, Mango, Tomatoes' }, { name: 'Cream of Asparagus', description: 'Asparagus, Potato, Celery, Onion' }] },
        { title: 'Main Dishes', subtitle: 'A dish of your choice from the list below', items: [{ name: 'Prime Rib', description: 'Rib, Rosemary, Black pepper' }, { name: 'Sriracha Beef', description: 'Beef, Sriracha, Spring onion' }, { name: 'Soft shell crab', description: 'Crab, Potato, Salad' }, { name: 'Chicken with Garlic', description: 'Chicken, Cherry tomatoes, Olive oil' }, { name: 'Turkey Chili', description: 'Turkey, Oregano, Tomato paste' }] },
        { title: 'Desserts', subtitle: 'A dish of your choice from the list below', items: [{ name: 'Chocolate Cupcakes', description: 'Chocolate, Eggs, Vanilla' }, { name: 'Summer Berry', description: 'Raspberries, Blackberries' }, { name: 'Coconut Tart', description: 'Blueberries, Graham cracker crumbs' }] },
        { title: 'Drinks', subtitle: 'A dish of your choice from the list below', items: [{ name: 'Glass Red Wine', description: 'Vranec — Macedonia' }, { name: 'Glass White Wine', description: 'Smederevka — Macedonia' }, { name: 'Bottle of Beer', description: 'Local craft beer' }] },
    ],
    mk: [
        { title: 'Предјадења', subtitle: 'Јадење по ваш избор од листата подолу', items: [{ name: 'Мариниран Шкампи', description: 'Свежи шкампи, маслиново масло, сос од домати' }, { name: 'Авокадо и Манго', description: 'Авокадо, манго, домати' }, { name: 'Крем од Аспарагус', description: 'Аспарагус, компир, целер, кромид' }] },
        { title: 'Главни јадења', subtitle: 'Јадење по ваш избор од листата подолу', items: [{ name: 'Говедско Ребро', description: 'Ребро, рузмарин, црн пипер' }, { name: 'Шрирача Говедско', description: 'Говедско месо, шрирача, кромид на пролет' }, { name: 'Мек рак', description: 'Рак, компир, салата' }, { name: 'Пилешко со Лук', description: 'Пилешко, чери домати, маслиново масло' }, { name: 'Чили од Мисирка', description: 'Мисирка, оригано, доматна паста' }] },
        { title: 'Десерти', subtitle: 'Јадење по ваш избор од листата подолу', items: [{ name: 'Чоколадни Мафини', description: 'Чоколадо, јајца, ванила' }, { name: 'Летни Бобинки', description: 'Малини, капини' }, { name: 'Кокосова Торта', description: 'Боровинки, дробени бисквити' }] },
        { title: 'Пијалаци', subtitle: 'Јадење по ваш избор од листата подолу', items: [{ name: 'Чаша Црвено Вино', description: 'Вранец — Македонија' }, { name: 'Чаша Бело Вино', description: 'Смедеревка — Македонија' }, { name: 'Шише Пиво', description: 'Локално занаетчиско пиво' }] },
    ],
    sr: [
        { title: 'Predjela', subtitle: 'Jelo po vašem izboru sa liste ispod', items: [{ name: 'Marinirane Škampe', description: 'Sveže škampe, maslinovo ulje, sos od paradajza' }, { name: 'Avokado i Mango', description: 'Avokado, mango, paradajz' }, { name: 'Krem od Šparoge', description: 'Šparoga, krompir, celer, crni luk' }] },
        { title: 'Glavna Jela', subtitle: 'Jelo po vašem izboru sa liste ispod', items: [{ name: 'Goveđe Rebro', description: 'Rebro, ruzmarin, crni biber' }, { name: 'Šriraća Govedina', description: 'Govedina, šriraća, mladi luk' }, { name: 'Meka Rakovica', description: 'Rakovica, krompir, salata' }, { name: 'Piletina sa Belim Lukom', description: 'Piletina, čeri paradajz, maslinovo ulje' }, { name: 'Ćureći Čili', description: 'Ćuretina, origano, pasta od paradajza' }] },
        { title: 'Deserti', subtitle: 'Jelo po vašem izboru sa liste ispod', items: [{ name: 'Čokoladni Mafini', description: 'Čokolada, jaja, vanila' }, { name: 'Letnje Bobičasto Voće', description: 'Maline, kupine' }, { name: 'Kokosova Torta', description: 'Borovnice, mrvice keksa' }] },
        { title: 'Pića', subtitle: 'Jelo po vašem izboru sa liste ispod', items: [{ name: 'Čaša Crnog Vina', description: 'Vranac — Makedonija' }, { name: 'Čaša Belog Vina', description: 'Smederevka — Makedonija' }, { name: 'Flaša Piva', description: 'Lokalno zanatsko pivo' }] },
    ],
    tr: [
        { title: 'Başlangıçlar', subtitle: 'Aşağıdaki listeden seçeceğiniz bir yemek', items: [{ name: 'Marine Karides', description: 'Taze karides, zeytinyağı, domates sosu' }, { name: 'Avokado ve Mango', description: 'Avokado, mango, domates' }, { name: 'Kuşkonmaz Kreması', description: 'Kuşkonmaz, patates, kereviz, soğan' }] },
        { title: 'Ana Yemekler', subtitle: 'Aşağıdaki listeden seçeceğiniz bir yemek', items: [{ name: 'Prime Rib', description: 'Kaburga, biberiye, karabiber' }, { name: 'Sriracha Biftek', description: 'Dana eti, sriracha, taze soğan' }, { name: 'Yumuşak Kabuklu Yengeç', description: 'Yengeç, patates, salata' }, { name: 'Sarımsaklı Tavuk', description: 'Tavuk, kiraz domates, zeytinyağı' }, { name: 'Hindi Chili', description: 'Hindi eti, kekik, domates salçası' }] },
        { title: 'Tatlılar', subtitle: 'Aşağıdaki listeden seçeceğiniz bir yemek', items: [{ name: 'Çikolatalı Kek', description: 'Çikolata, yumurta, vanilya' }, { name: 'Yaz Meyveleri', description: 'Ahududu, böğürtlen' }, { name: 'Hindistan Cevizli Turta', description: 'Yaban mersini, bisküvi kırıntıları' }] },
        { title: 'İçecekler', subtitle: 'Aşağıdaki listeden seçeceğiniz bir yemek', items: [{ name: 'Bir Kadeh Kırmızı Şarap', description: 'Vranec — Makedonya' }, { name: 'Bir Kadeh Beyaz Şarap', description: 'Smederevka — Makedonya' }, { name: 'Şişe Bira', description: 'Yerel el yapımı bira' }] },
    ],
    sq: [
        { title: 'Antipasta', subtitle: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë', items: [{ name: 'Karkaleca të Marinuar', description: 'Karkaleca të freskët, vaj ulliri, salcë domatesh' }, { name: 'Avokado dhe Mango', description: 'Avokado, mango, domate' }, { name: 'Krem Sperzhelle', description: 'Sperzhelle, patate, selino, qepë' }] },
        { title: 'Pjata Kryesore', subtitle: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë', items: [{ name: 'Brinjë Viçi', description: 'Brinjë, trumzë, piper i zi' }, { name: 'Viç me Sriracha', description: 'Mish viçi, sriracha, qepë e re' }, { name: 'Gaforre e Butë', description: 'Gaforre, patate, sallatë' }, { name: 'Pulë me Hudhër', description: 'Pulë, domate qershie, vaj ulliri' }, { name: 'Chili Gjeldeti', description: 'Gjeldeti, borzilok origan, pastë domatesh' }] },
        { title: 'Ëmbëlsira', subtitle: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë', items: [{ name: 'Kek Çokollate', description: 'Çokollatë, vezë, vanilje' }, { name: 'Fruta Vere', description: 'Mjedra, manaferra' }, { name: 'Tortë Kokosi', description: 'Boronica, thërrime biskotash' }] },
        { title: 'Pije', subtitle: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë', items: [{ name: 'Gotë Verë të Kuqe', description: 'Vranec — Maqedoni' }, { name: 'Gotë Verë të Bardhë', description: 'Smederevka — Maqedoni' }, { name: 'Shishe Birrë', description: 'Birrë lokale artizanale' }] },
    ],
};

const menuSections = computed(() => (props.sections.length ? props.sections : (demoSectionsData[locale.value] || demoSectionsData.en)));
// With an odd number of courses the reservation note fills the last cell of the two-column card
const reserveInGrid = computed(() => menuSections.value.length % 2 === 1);
const formatPrice = (price) => (price ? `${Number(price).toFixed(0)} MKD` : '');
const fallbackSubtitle = computed(() => ml({ en: 'A dish of your choice from the list below', mk: 'Јадење по ваш избор од листата подолу', sr: 'Jelo po vašem izboru sa liste ispod', tr: 'Aşağıdaki listeden seçeceğiniz bir yemek', sq: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë' }));

const call = computed(() => {
    if (props.phone) return { number: props.phone, href: `tel:${props.phone.replace(/[^\d+]/g, '')}` };
    if (site.value.contact?.phone) return { number: site.value.contact.phone, href: site.value.contact.phone_href };
    return null;
});

const title = computed(() => ml({ en: 'Menu of the day', mk: 'Мени на денот', sr: 'Meni dana', tr: 'Günün menüsü', sq: 'Menyja e ditës' }));
const restaurant = computed(() => ml({ en: 'Restaurant À La Carte', mk: 'Ресторан À La Carte', sr: 'Restoran À La Carte', tr: 'À La Carte Restoran', sq: 'Restorant À La Carte' }));
</script>

<template>
    <Layout
        :title="seo?.title || ml({ en: 'Menu of the Day', mk: 'Мени на Денот', sr: 'Meni Dana', tr: 'Günün Menüsü', sq: 'Menyja e Ditës' })"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :alternate-urls="seo?.alternateUrls"
        no-index
    >
        <PageHero
            :image="HERO"
            position="50% 34%"
            :alt="ml(PHOTOS.terrace.alt)"
            :label="ml({ en: 'The chef’s selection', mk: 'Изборот на шефот', sr: 'Izbor šefa kuhinje', tr: 'Şefin seçimi', sq: 'Zgjedhja e shefit' })"
            :title="title"
            :text="ml({ en: 'Fresh selections prepared by our chef every day.', mk: 'Свежи јадења што нашиот шеф ги подготвува секој ден.', sr: 'Sveži izbori koje naš šef priprema svakog dana.', tr: 'Şefimizin her gün hazırladığı taze seçimler.', sq: 'Përzgjedhje të freskëta që shefi ynë i përgatit çdo ditë.' })"
            :crumbs="[{ label: restaurant, href: '/restaurant' }, { label: title }]"
        />

        <section class="a-section a-bg-ivory a-motd" :aria-label="title">
            <div class="a-container">
                <div class="a-motd__card" v-reveal>
                    <div class="a-motd__frame">
                        <header class="a-motd__head">
                            <p class="a-motd__kicker">Aleksandar Palace</p>
                            <p class="a-motd__title">{{ title }}</p>
                            <span class="a-motd__ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                        </header>

                        <div class="a-motd__grid">
                            <section v-for="(section, s) in menuSections" :key="section.title + s" class="a-motd__section" :aria-labelledby="`a-motd-s${s}`">
                                <h2 :id="`a-motd-s${s}`" class="a-motd__section-title">{{ section.title }}</h2>
                                <p class="a-motd__section-sub">{{ section.subtitle || fallbackSubtitle }}</p>
                                <ul class="a-motd__items">
                                    <li v-for="item in section.items" :key="item.name" class="a-motd__item">
                                        <div class="a-motd__row">
                                            <h3 class="a-motd__name">{{ item.name }}</h3>
                                            <template v-if="item.price">
                                                <span class="a-motd__dots" aria-hidden="true"></span>
                                                <span class="a-motd__price">{{ formatPrice(item.price) }}</span>
                                            </template>
                                        </div>
                                        <p v-if="item.description" class="a-motd__desc">{{ item.description }}</p>
                                    </li>
                                </ul>
                            </section>
                            <div v-if="reserveInGrid" class="a-motd__reserve-cell">
                                <h2 class="a-motd__reserve">{{ ml({ en: 'Reserve a table', mk: 'Резервирајте маса', sr: 'Rezervišite sto', tr: 'Masa ayırtın', sq: 'Rezervoni një tavolinë' }) }}</h2>
                                <p class="a-motd__note">{{ ml({ en: 'Join us for the menu of the day at Aleksandar Palace. Our team will be glad to arrange your table.', mk: 'Придружете ни се за менито на денот во Александар Палас. Нашиот тим со задоволство ќе ви ја резервира масата.', sr: 'Pridružite nam se za meni dana u hotelu Aleksandar Palace. Naš tim će vam rado rezervisati sto.', tr: 'Günün menüsü için Aleksandar Palace’a bekleriz. Ekibimiz masanızı memnuniyetle ayarlar.', sq: 'Bashkohuni me ne për menynë e ditës në Aleksandar Palace. Ekipi ynë do t’jua rezervojë tavolinën me kënaqësi.' }) }}</p>
                                <a v-if="call" :href="call.href" class="a-motd__phone"><Icon name="phone" :size="22" :stroke="1.3" />{{ call.number }}</a>
                            </div>
                        </div>

                        <footer v-if="!reserveInGrid" class="a-motd__foot">
                            <span class="a-motd__ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                            <h2 class="a-motd__reserve">{{ ml({ en: 'Reserve a table', mk: 'Резервирајте маса', sr: 'Rezervišite sto', tr: 'Masa ayırtın', sq: 'Rezervoni një tavolinë' }) }}</h2>
                            <p class="a-motd__note">{{ ml({ en: 'Join us for the menu of the day at Aleksandar Palace. Our team will be glad to arrange your table.', mk: 'Придружете ни се за менито на денот во Александар Палас. Нашиот тим со задоволство ќе ви ја резервира масата.', sr: 'Pridružite nam se za meni dana u hotelu Aleksandar Palace. Naš tim će vam rado rezervisati sto.', tr: 'Günün menüsü için Aleksandar Palace’a bekleriz. Ekibimiz masanızı memnuniyetle ayarlar.', sq: 'Bashkohuni me ne për menynë e ditës në Aleksandar Palace. Ekipi ynë do t’jua rezervojë tavolinën me kënaqësi.' }) }}</p>
                            <a v-if="call" :href="call.href" class="a-motd__phone"><Icon name="phone" :size="22" :stroke="1.3" />{{ call.number }}</a>
                        </footer>
                    </div>
                </div>
                <p class="a-center" style="margin-top: 48px">
                    <Button href="/restaurant" variant="outline" icon="arrow-left">{{ restaurant }}</Button>
                </p>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Menu of the day · a printed-menu card on ivory */
.a-motd__reserve-cell {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: clamp(36px, 4vw, 56px) 24px;
    background: var(--a-ivory);
    text-align: center;
}
.a-motd__reserve-cell::before {
    content: '';
    position: absolute;
    inset: 10px;
    border: 1px solid rgba(179, 147, 97, 0.35);
    pointer-events: none;
}
.a-motd__card {
    max-width: 1100px;
    margin: calc(-1 * var(--a-overlap)) auto 0;
    padding: clamp(12px, 1.6vw, 18px);
    background: #fff;
    box-shadow: var(--a-shadow-card);
    position: relative;
    z-index: 2;
}
.a-section.a-motd { padding-top: 0; }
.a-motd__frame {
    position: relative;
    padding: clamp(40px, 6vw, 88px) clamp(20px, 5vw, 80px);
    border: 1px solid rgba(179, 147, 97, 0.6);
}
.a-motd__frame::before {
    content: '';
    position: absolute;
    inset: 6px;
    border: 1px solid rgba(179, 147, 97, 0.22);
    pointer-events: none;
}
.a-motd__head,
.a-motd__foot { text-align: center; }
.a-motd__kicker {
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.32em;
    text-transform: uppercase;
    color: var(--a-gold-ink);
}
.a-motd__title {
    margin-top: 12px !important;
    font-family: var(--a-serif);
    font-style: italic;
    font-size: clamp(2.25rem, 1.8rem + 2vw, 3.5rem);
    line-height: 1.05;
    color: var(--a-navy);
}
.a-motd__ornament {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin: 28px auto;
    color: var(--a-gold);
}
.a-motd__ornament span { width: 64px; height: 1px; background: currentColor; }
.a-motd__ornament i { width: 7px; height: 7px; border: 1px solid currentColor; transform: rotate(45deg); }
.a-motd__grid {
    display: grid;
    gap: clamp(48px, 5vw, 64px) clamp(48px, 6vw, 96px);
    margin-top: clamp(16px, 2vw, 28px);
}
@media (min-width: 900px) { .a-motd__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.a-motd__section-title {
    font-size: clamp(1.75rem, 1.5rem + 0.9vw, 2.25rem);
    line-height: 1.15;
    text-align: center;
}
.a-motd__section-sub {
    margin-top: 10px !important;
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    text-align: center;
    color: var(--a-gold-ink);
}
.a-motd__items {
    display: grid;
    gap: 22px;
    margin: 30px 0 0;
    padding: 26px 0 0;
    list-style: none;
    border-top: 1px solid var(--a-line);
}
.a-motd__row {
    display: flex;
    align-items: baseline;
    gap: 12px;
}
.a-motd__name {
    font-size: clamp(1.125rem, 1.06rem + 0.3vw, 1.3125rem);
    line-height: 1.3;
}
.a-motd__dots {
    flex: 1;
    min-width: 24px;
    border-bottom: 1px dotted var(--a-line-strong);
    transform: translateY(-5px);
}
.a-motd__price {
    font-family: var(--a-serif);
    font-size: 1.0625rem;
    white-space: nowrap;
    color: var(--a-gold-ink);
}
.a-motd__desc {
    margin-top: 4px !important;
    font-size: 0.9375rem;
    color: var(--a-muted);
}
.a-motd__foot { margin-top: clamp(48px, 5vw, 72px); }
.a-motd__reserve { font-size: var(--a-fs-h3); }
.a-motd__note {
    max-width: 520px;
    margin: 14px auto 0 !important;
    color: var(--a-muted);
}
.a-motd__phone {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    margin-top: 24px;
    font-family: var(--a-serif);
    font-size: clamp(1.375rem, 1.2rem + 0.7vw, 1.75rem);
    color: var(--a-navy);
    transition: color 0.3s;
}
.a-motd__phone .a-icon { color: var(--a-gold); }
.a-motd__phone:hover { color: var(--a-gold-ink); }
</style>
