<script setup>
// Design A · About. Same props as classic About (AboutController@index). CMS sections
// (local_amenities, facilities, faq: data.items) win over the built-in texts, like classic.
// Testimonials stay hidden, as in classic.
import { ref, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import KeyFacts from '@/Designs/A/Components/KeyFacts.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import ImageCard from '@/Designs/A/Components/ImageCard.vue';
import IconFeature from '@/Designs/A/Components/IconFeature.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { usePhotos } from '@/Designs/A/lib/photos';
import { img } from '@/Designs/A/lib/media';
import { useCopy, formatNumber } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    page: Object,
    sections: { type: [Object, Array], default: () => ({}) },
    testimonials: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml, locale } = useLocale();
const site = useSite();
const photo = usePhotos();
const copy = useCopy();
const num = (n) => formatNumber(n, locale.value);

// config/designs.php → heroes.a.About
const HERO = 'img/about-us-modified.webp';
const section = (key) => (props.sections && !Array.isArray(props.sections) ? props.sections[key] : null) || null;
const hotel = computed(() => site.value.hotel || {});

const facts = computed(() => [
    { icon: 'pin', label: ml({ en: 'Location', mk: 'Локација', sr: 'Lokacija', tr: 'Konum', sq: 'Vendndodhja' }), value: ml({ en: 'On the Vardar', mk: 'На Вардар', sr: 'Na Vardaru', tr: 'Vardar kıyısında', sq: 'Buzë Vardarit' }) },
    { icon: 'car', label: ml({ en: 'City center', mk: 'Центар на градот', sr: 'Centar grada', tr: 'Şehir merkezi', sq: 'Qendra e qytetit' }), value: ml({ en: 'About 3 km', mk: 'Околу 3 км', sr: 'Oko 3 km', tr: 'Yaklaşık 3 km', sq: 'Rreth 3 km' }) },
    { icon: 'clock', label: ml({ en: 'Check-in / out', mk: 'Пријава / одјава', sr: 'Prijava / odjava', tr: 'Giriş / çıkış', sq: 'Check-in / out' }), value: `${hotel.value.checkin_time || '14:00'} / ${hotel.value.checkout_time || '11:00'}` },
    { icon: 'reception', label: ml({ en: 'Reception', mk: 'Рецепција', sr: 'Recepcija', tr: 'Resepsiyon', sq: 'Recepsioni' }), value: ml({ en: 'Open 24/7', mk: 'Отворена 24/7', sr: 'Otvorena 24/7', tr: '7/24 açık', sq: 'E hapur 24/7' }) },
]);

const glance = computed(() => [
    {
        key: 'presidentialLiving', href: '/rooms', position: '38% 50%',
        label: ml({ en: 'Stay', mk: 'Престој', sr: 'Boravak', tr: 'Konaklama', sq: 'Qëndrimi' }),
        title: ml({ en: 'Rooms & suites', mk: 'Соби и апартмани', sr: 'Sobe i apartmani', tr: 'Odalar ve süitler', sq: 'Dhoma dhe suita' }),
        text: ml({ en: 'From single rooms to the Presidential Suite', mk: 'Од еднокреветни соби до Претседателскиот апартман', sr: 'Od jednokrevetnih soba do Predsedničkog apartmana', tr: 'Tek kişilik odalardan Başkanlık Süiti’ne', sq: 'Nga dhomat teke te Suita Presidenciale' }),
    },
    {
        key: 'spaCascade', href: '/amenities', position: '50% 55%',
        label: ml({ en: 'Wellness', mk: 'Велнес', sr: 'Velnes', tr: 'Wellness', sq: 'Mirëqenie' }),
        title: ml({ en: 'Spa & indoor pool', mk: 'Спа и внатрешен базен', sr: 'Spa i unutrašnji bazen', tr: 'Spa ve kapalı havuz', sq: 'Spa dhe pishinë e brendshme' }),
        text: ml({ en: 'Sauna, hammam, massage and fitness', mk: 'Сауна, хамам, масажа и фитнес', sr: 'Sauna, hamam, masaža i fitnes', tr: 'Sauna, hamam, masaj ve fitness', sq: 'Saunë, hamam, masazh dhe fitnes' }),
    },
    {
        key: 'terrace', href: '/restaurant', position: '50% 62%',
        label: ml({ en: 'Dining', mk: 'Ресторани', sr: 'Restorani', tr: 'Yeme-içme', sq: 'Gastronomi' }),
        title: ml({ en: 'Restaurant & terrace', mk: 'Ресторан и тераса', sr: 'Restoran i terasa', tr: 'Restoran ve teras', sq: 'Restorant dhe tarracë' }),
        text: ml({ en: 'À la carte and the tennis-court terrace', mk: 'А ла карт и терасата кај тениските терени', sr: 'À la carte i terasa kod teniskih terena', tr: 'À la carte ve tenis kortu terası', sq: 'À la carte dhe tarraca pranë fushave të tenisit' }),
    },
    {
        key: 'congress', href: '/congress-center', position: '50% 50%',
        label: ml({ en: 'Events', mk: 'Настани', sr: 'Događaji', tr: 'Etkinlikler', sq: 'Evente' }),
        title: ml({ en: 'Congress & celebrations', mk: 'Конгреси и прослави', sr: 'Kongresi i proslave', tr: 'Kongre ve kutlamalar', sq: 'Kongrese dhe festime' }),
        text: ml({ en: `Up to ${num(1500)} guests for congresses, 750 for banquets`, mk: `До ${num(1500)} гости на конгреси, 750 на банкети`, sr: `Do ${num(1500)} gostiju na kongresima, 750 na banketima`, tr: `Kongrelerde ${num(1500)}, ziyafetlerde 750 kişiye kadar`, sq: `Deri në ${num(1500)} të ftuar në kongrese, 750 në banketa` }),
    },
]);

// Main facilities (classic texts; CMS facilities.data.items wins)
const FACILITIES = {
    en: [
        { icon: 'parking', title: 'Private parking', description: 'Free private parking for all hotel guests, convenient and secure.' },
        { icon: 'wifi', title: 'High-speed Wi-Fi', description: 'Free high-speed Wi-Fi throughout the hotel and in all rooms.' },
        { icon: 'cocktail', title: 'Bar & restaurant', description: 'Dinner at the restaurant and fine wines and cocktails at the bar.' },
        { icon: 'pool', title: 'Swimming pool', description: 'An indoor pool for a refreshing swim at any time of year.' },
    ],
    mk: [
        { icon: 'parking', title: 'Приватен паркинг', description: 'Бесплатен приватен паркинг за сите гости на хотелот, удобен и безбеден.' },
        { icon: 'wifi', title: 'Брз Wi-Fi', description: 'Бесплатен брз Wi-Fi низ целиот хотел и во сите соби.' },
        { icon: 'cocktail', title: 'Бар и ресторан', description: 'Вечера во ресторанот и избрани вина и коктели во барот.' },
        { icon: 'pool', title: 'Базен', description: 'Внатрешен базен за освежително пливање во секое годишно време.' },
    ],
    sr: [
        { icon: 'parking', title: 'Privatni parking', description: 'Besplatan privatni parking za sve goste hotela, udoban i bezbedan.' },
        { icon: 'wifi', title: 'Brzi Wi-Fi', description: 'Besplatan brzi Wi-Fi u celom hotelu i u svim sobama.' },
        { icon: 'cocktail', title: 'Bar i restoran', description: 'Večera u restoranu i odabrana vina i kokteli u baru.' },
        { icon: 'pool', title: 'Bazen', description: 'Unutrašnji bazen za osvežavajuće plivanje u svako doba godine.' },
    ],
    tr: [
        { icon: 'parking', title: 'Özel otopark', description: 'Tüm otel misafirleri için ücretsiz, rahat ve güvenli özel otopark.' },
        { icon: 'wifi', title: 'Yüksek hızlı Wi-Fi', description: 'Otelin her yerinde ve tüm odalarda ücretsiz yüksek hızlı Wi-Fi.' },
        { icon: 'cocktail', title: 'Bar ve restoran', description: 'Restoranda akşam yemeği, barda seçkin şaraplar ve kokteyller.' },
        { icon: 'pool', title: 'Yüzme havuzu', description: 'Yılın her mevsimi ferahlatıcı bir yüzme için kapalı havuz.' },
    ],
    sq: [
        { icon: 'parking', title: 'Parking privat', description: 'Parking privat falas për të gjithë mysafirët e hotelit, i rehatshëm dhe i sigurt.' },
        { icon: 'wifi', title: 'Wi-Fi i shpejtë', description: 'Wi-Fi i shpejtë falas në të gjithë hotelin dhe në të gjitha dhomat.' },
        { icon: 'cocktail', title: 'Bar dhe restorant', description: 'Darkë në restorant dhe verëra e kokteje të zgjedhura në bar.' },
        { icon: 'pool', title: 'Pishinë', description: 'Pishinë e brendshme për një not freskues në çdo stinë të vitit.' },
    ],
};
const iconFor = (name = '') => {
    const n = String(name).toLowerCase();
    if (n.includes('park')) return 'parking';
    if (n.includes('wifi') || n.includes('wi-fi')) return 'wifi';
    if (n.includes('pool') || n.includes('swim')) return 'pool';
    if (n.includes('spa')) return 'spa';
    if (n.includes('fitness') || n.includes('gym')) return 'fitness';
    if (n.includes('cocktail') || n.includes('bar') || n.includes('restaurant')) return 'cocktail';
    return 'check';
};
const facilities = computed(() => {
    const items = section('facilities')?.data?.items;
    if (Array.isArray(items) && items.length) return items.map((f) => ({ icon: iconFor(f.icon || f.title), title: f.title, description: f.description }));
    return FACILITIES[locale.value] || FACILITIES.en;
});

// Around the hotel (classic "Local amenities"; CMS local_amenities.data wins)
const MAPS = {
    merak: { name: 'Skopski Merak', url: 'https://www.google.com/maps/dir/?api=1&destination=Restaurant%20Skopski%20Merak%2CDebarca%20St%2051%2C%201000%2C%20Skopje%201000%2C%20North%20Macedonia' },
    pelister: { name: 'Pelister', url: 'https://www.google.com/maps/dir/?api=1&destination=Pelister%2CBoulevard%20Macedonia%2C%20Skopje%201000%2C%20North%20Macedonia' },
    mulino: { name: 'Vodenica Mulino', url: 'https://www.google.com/maps/dir/?api=1&destination=Vodenica%20Mulino%2CMitropolit%20Teodosij%20Gologanov%2069%2C%20Skopje%201000%2C%20North%20Macedonia' },
    moca: { name: 'Museum of Contemporary Art', url: 'https://www.google.com/maps/dir/?api=1&destination=Museum%20of%20Contemporary%20Art%20Skopje%2CSamoilova%2017%2C%20Skopje%201000%2C%20North%20Macedonia' },
};
const AROUND = computed(() => [
    {
        title: ml({ en: 'Local restaurants', mk: 'Локални ресторани', sr: 'Lokalni restorani', tr: 'Yerel restoranlar', sq: 'Restorante lokale' }),
        description: ml({
            en: 'Taste Skopje’s traditional cuisine, from tavče gravče to grilled meats and homemade desserts, in taverns and restaurants across the city.',
            mk: 'Вкусете ја традиционалната скопска кујна, од тавче гравче до скара и домашни десерти, во кафеани и ресторани низ целиот град.',
            sr: 'Probajte tradicionalnu skopsku kuhinju, od tavče gravče do roštilja i domaćih deserta, u kafanama i restoranima širom grada.',
            tr: 'Tavče gravče’den ızgara etlere ve ev yapımı tatlılara kadar Üsküp’ün geleneksel mutfağını şehrin dört bir yanındaki lokanta ve restoranlarda tadın.',
            sq: 'Shijoni kuzhinën tradicionale të Shkupit, nga tavçe gravçe te mishi në skarë dhe ëmbëlsirat shtëpiake, në taverna dhe restorante në të gjithë qytetin.',
        }),
        links: [MAPS.merak, MAPS.pelister, MAPS.mulino],
    },
    {
        title: ml({ en: 'Nature', mk: 'Природа', sr: 'Priroda', tr: 'Doğa', sq: 'Natyra' }),
        description: ml({
            en: 'Hike, kayak or take a boat between the limestone cliffs of Matka Canyon, or walk or ride the cable car up Mount Vodno for a view over the city.',
            mk: 'Пешачете, возете кајак или пловете со брод меѓу варовничките карпи на кањонот Матка, или искачете се пеш или со жичница на Водно за поглед врз градот.',
            sr: 'Pešačite, veslajte kajakom ili plovite brodom između krečnjačkih litica kanjona Matka, ili se popnite peške ili žičarom na Vodno radi pogleda na grad.',
            tr: 'Matka Kanyonu’nun kireçtaşı kayalıkları arasında yürüyüş, kano ya da tekne turu yapın; şehir manzarası için Vodno Dağı’na yürüyerek veya teleferikle çıkın.',
            sq: 'Ecni, bëni kajak ose lundroni me varkë mes shkëmbinjve gëlqerorë të Kanionit të Matkës, ose ngjituni në këmbë a me teleferik në malin Vodno për një pamje mbi qytetin.',
        }),
        links: [],
    },
    {
        title: ml({ en: 'Art & culture', mk: 'Уметност и култура', sr: 'Umetnost i kultura', tr: 'Sanat ve kültür', sq: 'Art dhe kulturë' }),
        description: ml({
            en: 'Wander through the Old Bazaar, explore Kale Fortress and visit the Museum of Contemporary Art and the city’s galleries.',
            mk: 'Прошетајте низ Старата чаршија, истражете ја тврдината Кале и посетете го Музејот на современата уметност и галериите во градот.',
            sr: 'Prošetajte Starom čaršijom, istražite tvrđavu Kale i posetite Muzej savremene umetnosti i gradske galerije.',
            tr: 'Eski Çarşı’da gezinin, Kale Kalesi’ni keşfedin, Çağdaş Sanat Müzesi’ni ve şehrin galerilerini ziyaret edin.',
            sq: 'Shëtisni nëpër Çarshinë e Vjetër, eksploroni Kalanë dhe vizitoni Muzeun e Artit Bashkëkohor dhe galeritë e qytetit.',
        }),
        links: [MAPS.moca],
    },
]);
const AROUND_IMAGES = ['img/about/restaurants.webp', 'img/about/nature.webp', 'img/about/culture.webp'];
const around = computed(() => {
    const cms = section('local_amenities')?.data;
    const items = Array.isArray(cms?.items) && cms.items.length ? cms.items : AROUND.value;
    const images = Array.isArray(cms?.images) && cms.images.length ? cms.images : AROUND_IMAGES;
    return items.map((item, i) => ({ ...item, image: images[i] || null }));
});

// FAQ (classic texts; CMS faq.data.items wins)
const FAQ = {
    en: [
        { question: 'Cancellation policy', answer: 'Free cancellation is available up to 48 hours before check-in. Cancellations made within 48 hours of arrival may be subject to a charge equivalent to one night’s stay. No-shows will be charged the full reservation amount.' },
        { question: 'Payment methods', answer: 'We accept all major credit cards (Visa, MasterCard, American Express), bank transfers and cash payments. A valid credit card is required at check-in for incidentals. Full payment can be made upon arrival or departure.' },
        { question: 'Check-in and check-out times', answer: 'Check-in is from 14:00 (2:00 PM) and check-out is until 11:00 (11:00 AM). Early check-in and late check-out may be available on request, subject to availability and additional charges.' },
        { question: 'Accessibility', answer: 'Our hotel is fully accessible for guests with disabilities. We offer accessible rooms, ramps, elevators and accessible parking spaces. Please contact us in advance to arrange any special requirements.' },
    ],
    mk: [
        { question: 'Политика за откажување', answer: 'Бесплатно откажување е можно до 48 часа пред пријавувањето. Откажувањата направени во рок од 48 часа пред пристигнувањето може да бидат наплатени во износ на едно ноќевање.' },
        { question: 'Начини на плаќање', answer: 'Прифаќаме ги сите поголеми кредитни картички (Visa, MasterCard, American Express), банкарски трансфери и плаќање во готово. При пријавувањето е потребна валидна кредитна картичка.' },
        { question: 'Време на пријавување и одјавување', answer: 'Пријавувањето е од 14:00 часот, а одјавувањето до 11:00 часот. Рано пријавување и доцно одјавување може да бидат достапни на барање.' },
        { question: 'Пристапност', answer: 'Нашиот хотел е целосно пристапен за гости со попреченост. Нудиме пристапни соби, рампи, лифтови и пристапни паркинг места. Контактирајте нè однапред за посебни барања.' },
    ],
    sr: [
        { question: 'Politika otkazivanja', answer: 'Besplatno otkazivanje je moguće do 48 sati pre prijave. Otkazivanja izvršena u roku od 48 sati pre dolaska mogu biti naplaćena u iznosu jednog noćenja. Nedolazak bez otkazivanja naplaćuje se u punom iznosu rezervacije.' },
        { question: 'Načini plaćanja', answer: 'Prihvatamo sve glavne kreditne kartice (Visa, MasterCard, American Express), bankovne transfere i gotovinska plaćanja. Važeća kreditna kartica je potrebna prilikom prijave za dodatne troškove. Puno plaćanje se može izvršiti po dolasku ili odlasku.' },
        { question: 'Vreme prijave i odjave', answer: 'Prijava je moguća od 14:00 časova, a odjava do 11:00 časova. Ranija prijava i kasnija odjava mogu biti dostupne na zahtev, u zavisnosti od raspoloživosti i uz dodatnu naplatu.' },
        { question: 'Pristupačnost', answer: 'Naš hotel je u potpunosti pristupačan gostima sa invaliditetom. Nudimo pristupačne sobe, rampe, liftove i pristupačna parking mesta. Kontaktirajte nas unapred kako biste dogovorili posebne zahteve.' },
    ],
    tr: [
        { question: 'İptal politikası', answer: 'Girişten 48 saat öncesine kadar ücretsiz iptal mümkündür. Varıştan önceki 48 saat içinde yapılan iptallerde bir gecelik konaklama ücreti tahsil edilebilir. Gelmeyen misafirlerden rezervasyonun tam tutarı tahsil edilir.' },
        { question: 'Ödeme yöntemleri', answer: 'Tüm büyük kredi kartlarını (Visa, MasterCard, American Express), banka havalelerini ve nakit ödemeleri kabul ediyoruz. Giriş sırasında ek harcamalar için geçerli bir kredi kartı gereklidir. Ödemenin tamamı varışta veya ayrılışta yapılabilir.' },
        { question: 'Giriş ve çıkış saatleri', answer: 'Giriş 14:00’ten itibaren, çıkış 11:00’e kadardır. Erken giriş ve geç çıkış, müsaitliğe bağlı olarak ve ek ücret karşılığında talep üzerine sağlanabilir.' },
        { question: 'Erişilebilirlik', answer: 'Otelimiz engelli misafirler için tamamen erişilebilirdir. Erişilebilir odalar, rampalar, asansörler ve erişilebilir otopark alanları sunuyoruz. Özel ihtiyaçlarınız için lütfen önceden bizimle iletişime geçin.' },
    ],
    sq: [
        { question: 'Politika e anulimit', answer: 'Anulimi falas është i mundur deri në 48 orë para check-in. Anulimet brenda 48 orëve para mbërritjes mund të tarifohen me vlerën e një nate qëndrimi. Mosparaqitja tarifohet me shumën e plotë të rezervimit.' },
        { question: 'Mënyrat e pagesës', answer: 'Pranojmë të gjitha kartat kryesore të kreditit (Visa, MasterCard, American Express), transfertat bankare dhe pagesat në para në dorë. Gjatë check-in kërkohet një kartë krediti e vlefshme për shpenzime shtesë. Pagesa e plotë mund të bëhet në mbërritje ose në largim.' },
        { question: 'Orari i check-in dhe check-out', answer: 'Check-in është nga ora 14:00 dhe check-out deri në orën 11:00. Check-in i hershëm dhe check-out i vonë mund të ofrohen sipas kërkesës, në varësi të disponueshmërisë dhe me pagesë shtesë.' },
        { question: 'Aksesueshmëria', answer: 'Hoteli ynë është plotësisht i aksesueshëm për mysafirët me aftësi të kufizuara. Ofrojmë dhoma të aksesueshme, rampa, ashensorë dhe vende parkimi të aksesueshme. Ju lutemi na kontaktoni paraprakisht për çdo kërkesë të veçantë.' },
    ],
};
const faq = computed(() => {
    const items = section('faq')?.data?.items;
    return Array.isArray(items) && items.length ? items : (FAQ[locale.value] || FAQ.en);
});
const openFaq = ref(0);
const toggleFaq = (i) => { openFaq.value = openFaq.value === i ? null : i; };
</script>

<template>
    <Layout
        :title="seo?.title || ml({ en: 'About Aleksandar Palace', mk: 'За Александар Палас', sr: 'O hotelu Aleksandar Palace', tr: 'Aleksandar Palace Hakkında', sq: 'Rreth Aleksandar Palace' })"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
    >
        <div class="a-about-hero">
            <PageHero
                :image="HERO"
                position="50% 100%"
                :alt="ml({ en: 'Hotel Aleksandar Palace by day', mk: 'Хотел Александар Палас преку ден', sr: 'Hotel Aleksandar Palace danju', tr: 'Gündüz Hotel Aleksandar Palace', sq: 'Hotel Aleksandar Palace gjatë ditës' })"
                :label="ml({ en: 'About the hotel', mk: 'За хотелот', sr: 'O hotelu', tr: 'Otel hakkında', sq: 'Rreth hotelit' })"
                :title="ml({ en: 'Between the river and the park', mk: 'Меѓу реката и паркот', sr: 'Između reke i parka', tr: 'Nehir ile park arasında', sq: 'Mes lumit dhe parkut' })"
                :text="ml({ en: 'Rooms and suites, a spa, restaurants and event halls on the right bank of the Vardar in Skopje.', mk: 'Соби и апартмани, спа, ресторани и сали за настани на десниот брег на Вардар во Скопје.', sr: 'Sobe i apartmani, spa, restorani i sale za događaje na desnoj obali Vardara u Skoplju.', tr: 'Üsküp’te Vardar’ın sağ kıyısında odalar ve süitler, spa, restoranlar ve etkinlik salonları.', sq: 'Dhoma dhe suita, spa, restorante dhe salla për evente në bregun e djathtë të Vardarit në Shkup.' })"
                :crumbs="[{ label: t('nav.about') }]"
            />
        </div>

        <KeyFacts :items="facts" :label="ml({ en: 'The hotel at a glance', mk: 'Хотелот накратко', sr: 'Hotel ukratko', tr: 'Bir bakışta otel', sq: 'Hoteli me një vështrim' })">
            <Button href="/rooms" variant="gold" size="sm" arrow>{{ ml({ en: 'View rooms', mk: 'Погледнете ги собите', sr: 'Pogledajte sobe', tr: 'Odaları görün', sq: 'Shikoni dhomat' }) }}</Button>
        </KeyFacts>

        <!-- Our hotel -->
        <section class="a-section a-section--after-overlap a-bg-ivory" aria-labelledby="a-about-story-title">
            <div class="a-container">
                <div class="a-split a-about-story">
                    <div class="a-about-story__text" v-reveal>
                        <p class="a-label">{{ ml({ en: 'Our hotel', mk: 'Нашиот хотел', sr: 'Naš hotel', tr: 'Otelimiz', sq: 'Hoteli ynë' }) }}</p>
                        <h2 id="a-about-story-title" class="a-h2">{{ ml({ en: 'A calm address close to the city', mk: 'Мирна адреса блиску до градот', sr: 'Mirna adresa blizu grada', tr: 'Şehre yakın, sakin bir adres', sq: 'Një adresë e qetë pranë qytetit' }) }}</h2>
                        <span class="a-rule a-rule--gold a-about-story__rule" aria-hidden="true"></span>
                        <p class="a-lead">{{ ml({
                            en: 'Aleksandar Palace stands on the right bank of the Vardar, next to the city park and about 3 km from the center of Skopje, close to the capital’s administrative, cultural and historic landmarks.',
                            mk: 'Александар Палас се наоѓа на десниот брег на Вардар, до градскиот парк и на околу 3 км од центарот на Скопје, во близина на најважните административни, културни и историски знаменитости на главниот град.',
                            sr: 'Aleksandar Palace se nalazi na desnoj obali Vardara, pored gradskog parka i oko 3 km od centra Skoplja, u blizini najvažnijih administrativnih, kulturnih i istorijskih znamenitosti prestonice.',
                            tr: 'Aleksandar Palace, Vardar’ın sağ kıyısında, şehir parkının yanında ve Üsküp merkezine yaklaşık 3 km uzaklıkta; başkentin önemli idari, kültürel ve tarihi yapılarına yakın bir konumdadır.',
                            sq: 'Aleksandar Palace ndodhet në bregun e djathtë të Vardarit, pranë parkut të qytetit dhe rreth 3 km nga qendra e Shkupit, afër pikave më të rëndësishme administrative, kulturore dhe historike të kryeqytetit.',
                        }) }}</p>
                        <p class="a-text">{{ ml({
                            en: `Under one roof you will find elegant rooms and suites up to the Presidential Suite, an à la carte restaurant, the terrace restaurant by the tennis courts, a spa with indoor pool, sauna and hammam, sport courts and a congress center for up to ${num(1500)} guests.`,
                            mk: `Под еден покрив се елегантни соби и апартмани сè до Претседателскиот апартман, а ла карт ресторан, ресторанот на терасата кај тениските терени, спа со внатрешен базен, сауна и хамам, спортски терени и конгресен центар за до ${num(1500)} гости.`,
                            sr: `Pod jednim krovom su elegantne sobe i apartmani sve do Predsedničkog apartmana, à la carte restoran, restoran na terasi kod teniskih terena, spa sa unutrašnjim bazenom, saunom i hamamom, sportski tereni i kongresni centar za do ${num(1500)} gostiju.`,
                            tr: `Tek bir çatı altında Başkanlık Süiti’ne kadar zarif odalar ve süitler, à la carte restoran, tenis kortlarının yanındaki teras restoranı, kapalı havuzlu, saunalı ve hamamlı spa, spor sahaları ve ${num(1500)} kişiye kadar kongre merkezi bulunur.`,
                            sq: `Nën një çati gjeni dhoma dhe suita elegante deri te Suita Presidenciale, restorant à la carte, restorantin në tarracë pranë fushave të tenisit, spa me pishinë të brendshme, saunë dhe hamam, fusha sportive dhe qendër kongresesh për deri në ${num(1500)} të ftuar.`,
                        }) }}</p>
                        <p class="a-text">{{ ml({
                            en: 'Whether you come for a weekend, a business meeting or a wedding, our team looks after you around the clock.',
                            mk: 'Без разлика дали доаѓате за викенд, деловна средба или свадба, нашиот тим е тука за вас деноноќно.',
                            sr: 'Bilo da dolazite na vikend, poslovni sastanak ili venčanje, naš tim je tu za vas 24 sata.',
                            tr: 'İster bir hafta sonu, ister iş toplantısı ya da düğün için gelin, ekibimiz günün her saatinde yanınızda.',
                            sq: 'Qoftë për një fundjavë, një takim pune apo një dasmë, ekipi ynë kujdeset për ju gjatë gjithë kohës.',
                        }) }}</p>
                        <div class="a-actions a-about-story__actions">
                            <Button href="/contacts" variant="outline" arrow>{{ copy.contactUs }}</Button>
                            <Button v-if="site.contact?.map_url" :href="site.contact.map_url" variant="link" external>{{ copy.directions }}</Button>
                        </div>
                    </div>
                    <div class="a-duo a-about-story__media" v-reveal="2">
                        <div class="a-duo__large">
                            <img v-defer v-bind="photo('twilight', '(min-width: 1024px) 44vw, 82vw')" loading="lazy" decoding="async" style="object-position: 46% 50%">
                        </div>
                        <div class="a-duo__small">
                            <img v-defer v-bind="photo('presidentialLiving', '(min-width: 1024px) 25vw, 46vw')" loading="lazy" decoding="async" style="object-position: 30% 50%">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Everything under one roof -->
        <section class="a-section a-bg-white" aria-labelledby="a-about-glance-title">
            <div class="a-container">
                <SectionHeading
                    align="split"
                    :label="ml({ en: 'The hotel', mk: 'Хотелот', sr: 'Hotel', tr: 'Otel', sq: 'Hoteli' })"
                    :text="ml({ en: 'Stay, dine, unwind and meet without leaving the hotel.', mk: 'Престојувајте, вечерајте, одморете се и организирајте средби без да го напуштите хотелот.', sr: 'Boravite, večerajte, opustite se i organizujte sastanke bez napuštanja hotela.', tr: 'Oteli terk etmeden konaklayın, yemek yiyin, dinlenin ve toplantı yapın.', sq: 'Qëndroni, darkoni, çlodhuni dhe takohuni pa dalë nga hoteli.' })"
                >
                    <template #title><span id="a-about-glance-title">{{ ml({ en: 'Everything under one roof', mk: 'Сè под еден покрив', sr: 'Sve pod jednim krovom', tr: 'Her şey tek çatı altında', sq: 'Gjithçka nën një çati' }) }}</span></template>
                </SectionHeading>
                <div class="a-about-glance">
                    <div v-for="(card, i) in glance" :key="card.key" v-reveal="i">
                        <ImageCard
                            :image="photo(card.key, '(min-width: 1100px) 25vw, (min-width: 640px) 45vw, 78vw')"
                            :position="card.position"
                            :label="card.label"
                            :title="card.title"
                            :text="card.text"
                            :href="card.href"
                            :link-label="copy.discover"
                            ratio="3 / 4.3"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- Main facilities -->
        <section class="a-section a-section--tight a-bg-ivory" aria-labelledby="a-about-fac-title">
            <div class="a-container">
                <SectionHeading align="center" :label="ml({ en: 'Main facilities', mk: 'Главни содржини', sr: 'Glavni sadržaji', tr: 'Ana olanaklar', sq: 'Lehtësitë kryesore' })">
                    <template #title><span id="a-about-fac-title">{{ ml({ en: 'The essentials, taken care of', mk: 'Сè што ви треба, обезбедено', sr: 'Sve što vam treba, obezbeđeno', tr: 'İhtiyacınız olan her şey hazır', sq: 'Gjithçka që ju nevojitet, e siguruar' }) }}</span></template>
                </SectionHeading>
                <ul class="a-facilities">
                    <li v-for="(f, i) in facilities" :key="i" v-reveal="i % 4">
                        <IconFeature :icon="f.icon" :title="f.title" :text="f.description" />
                    </li>
                </ul>
            </div>
        </section>

        <!-- Around the hotel -->
        <section class="a-section a-bg-white" aria-labelledby="a-about-around-title">
            <div class="a-container">
                <SectionHeading
                    align="split"
                    :label="ml({ en: 'Around the hotel', mk: 'Околу хотелот', sr: 'Oko hotela', tr: 'Otelin çevresi', sq: 'Rreth hotelit' })"
                    :text="ml({ en: 'Traditional restaurants, the Matka Canyon and the Old Bazaar are all within easy reach of the hotel.', mk: 'Традиционални ресторани, кањонот Матка и Старата чаршија се лесно достапни од хотелот.', sr: 'Tradicionalni restorani, kanjon Matka i Stara čaršija lako su dostupni iz hotela.', tr: 'Geleneksel restoranlar, Matka Kanyonu ve Eski Çarşı otelden kolayca ulaşılabilir.', sq: 'Restorantet tradicionale, Kanioni i Matkës dhe Çarshia e Vjetër janë lehtësisht të arritshme nga hoteli.' })"
                >
                    <template #title><span id="a-about-around-title">{{ ml({ en: 'Discover Skopje', mk: 'Откријте го Скопје', sr: 'Otkrijte Skoplje', tr: 'Üsküp’ü keşfedin', sq: 'Zbuloni Shkupin' }) }}</span></template>
                </SectionHeading>
                <div class="a-about-around">
                    <article v-for="(item, i) in around" :key="i" class="a-about-around__card" v-reveal="i">
                        <div v-if="item.image" class="a-about-around__media a-zoom">
                            <img v-defer v-bind="img(item.image, '(min-width: 1024px) 400px, (min-width: 640px) 50vw, 100vw')" :alt="item.title" loading="lazy" decoding="async">
                        </div>
                        <div class="a-about-around__body">
                            <span class="a-about-around__num" aria-hidden="true">0{{ i + 1 }}</span>
                            <h3 class="a-about-around__title">{{ item.title }}</h3>
                            <p class="a-about-around__text">{{ item.description }}</p>
                            <ul v-if="item.links && item.links.length" class="a-about-around__links">
                                <li v-for="link in item.links" :key="link.url">
                                    <a :href="link.url" target="_blank" rel="noopener"><Icon name="pin" :size="15" :stroke="1.4" />{{ link.name }}</a>
                                </li>
                            </ul>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="a-section a-bg-ivory" aria-labelledby="a-about-faq-title">
            <div class="a-container">
                <div class="a-split a-about-faq">
                    <div class="a-about-faq__intro" v-reveal>
                        <p class="a-label">{{ ml({ en: 'Good to know', mk: 'Корисно да знаете', sr: 'Dobro je znati', tr: 'Bilmeniz gerekenler', sq: 'Mirë të dini' }) }}</p>
                        <h2 id="a-about-faq-title" class="a-h2">{{ ml({ en: 'Frequently asked questions', mk: 'Често поставувани прашања', sr: 'Česta pitanja', tr: 'Sıkça sorulan sorular', sq: 'Pyetje të shpeshta' }) }}</h2>
                        <p class="a-lead" style="margin-top: 24px">{{ ml({ en: 'Can’t find your question? Our reception will be glad to help, day and night.', mk: 'Не го најдовте вашето прашање? Нашата рецепција со задоволство ќе ви помогне, дење и ноќе.', sr: 'Niste pronašli svoje pitanje? Naša recepcija će vam rado pomoći, danju i noću.', tr: 'Sorunuzu bulamadınız mı? Resepsiyonumuz gece gündüz yardımcı olmaktan memnuniyet duyar.', sq: 'Nuk e gjetët pyetjen tuaj? Recepsioni ynë do t’ju ndihmojë me kënaqësi, ditë e natë.' }) }}</p>
                        <div class="a-actions" style="margin-top: 36px">
                            <Button href="/contacts" variant="gold" arrow>{{ copy.contactUs }}</Button>
                            <Button v-if="site.contact?.phone" :href="site.contact.phone_href" variant="link" icon="phone">{{ site.contact.phone }}</Button>
                        </div>
                    </div>
                    <div class="a-faq" v-reveal="1">
                        <div v-for="(item, i) in faq" :key="i" class="a-faq__item" :class="{ 'is-open': openFaq === i }">
                            <h3 class="a-faq__q">
                                <button :id="`a-faq-btn-${i}`" type="button" :aria-expanded="openFaq === i ? 'true' : 'false'" :aria-controls="`a-faq-panel-${i}`" @click="toggleFaq(i)">
                                    <span>{{ item.question }}</span>
                                    <span class="a-faq__icon" aria-hidden="true"><Icon name="plus" :size="18" :stroke="1.3" /></span>
                                </button>
                            </h3>
                            <div :id="`a-faq-panel-${i}`" class="a-faq__panel" role="region" :aria-labelledby="`a-faq-btn-${i}`" :inert="openFaq !== i || undefined">
                                <div class="a-faq__inner"><p>{{ item.answer }}</p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <CtaBand
            :label="copy.reservations"
            :title="ml({ en: 'Plan your stay in Skopje', mk: 'Планирајте го престојот во Скопје', sr: 'Isplanirajte boravak u Skoplju', tr: 'Üsküp’teki konaklamanızı planlayın', sq: 'Planifikoni qëndrimin tuaj në Shkup' })"
            :text="ml({ en: 'Our reception is open 24/7 for reservations and questions.', mk: 'Нашата рецепција е отворена 24/7 за резервации и прашања.', sr: 'Naša recepcija radi 24/7 za rezervacije i pitanja.', tr: 'Resepsiyonumuz rezervasyon ve sorularınız için 7/24 açıktır.', sq: 'Recepsioni ynë është i hapur 24/7 për rezervime dhe pyetje.' })"
        >
            <Button href="/rooms" variant="gold" arrow>{{ ml({ en: 'Rooms & suites', mk: 'Соби и апартмани', sr: 'Sobe i apartmani', tr: 'Odalar ve süitler', sq: 'Dhoma dhe suita' }) }}</Button>
            <Button href="/contacts" variant="light">{{ copy.contactUs }}</Button>
        </CtaBand>
    </Layout>
</template>

<style>
/* About · four cards: a deeper shade so the gold labels read on bright photos */
.a-about-glance .a-image-card__shade {
    background: linear-gradient(0deg, rgba(8, 15, 26, 0.94) 0%, rgba(8, 15, 26, 0.74) 48%, rgba(8, 15, 26, 0.28) 80%, rgba(8, 15, 26, 0.05) 100%);
}
.a-about-glance .a-image-card .a-label { text-shadow: 0 1px 10px rgba(0, 0, 0, 0.45); }

/* About · hero: a soft dark pool behind the text, so the facade sign does not compete with it */
.a-about-hero .a-hero__shade {
    background:
        radial-gradient(ellipse 58% 52% at 50% 46%, rgba(8, 15, 26, 0.46) 0%, rgba(8, 15, 26, 0) 72%),
        linear-gradient(180deg, rgba(8, 15, 26, 0.6) 0%, rgba(8, 15, 26, 0) 24%),
        linear-gradient(0deg, rgba(8, 15, 26, 0.82) 0%, rgba(8, 15, 26, 0.5) 34%, rgba(8, 15, 26, 0) 62%),
        rgba(8, 15, 26, 0.16);
}

/* About · story */
.a-about-story__rule { margin: 30px 0; }
.a-about-story__text .a-text { margin-top: 18px; }
.a-about-story__actions { margin-top: 40px; }

/* About · four tall cards (swipe row on phones) */
.a-about-glance {
    display: flex;
    gap: 16px;
    margin-inline: calc(-1 * var(--a-gutter));
    padding-inline: var(--a-gutter);
    scroll-padding-inline: var(--a-gutter);
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
}
.a-about-glance::-webkit-scrollbar { display: none; }
.a-about-glance > * { flex: 0 0 78%; scroll-snap-align: start; }
@media (min-width: 640px) { .a-about-glance > * { flex-basis: 45%; } }
@media (min-width: 1100px) {
    .a-about-glance {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-inline: 0;
        padding-inline: 0;
        overflow: visible;
        align-items: start;
    }
    .a-about-glance > :nth-child(even) { margin-top: 48px; }
}

/* About · around the hotel */
.a-about-around {
    display: grid;
    gap: 48px 32px;
}
@media (min-width: 640px) { .a-about-around { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 1024px) { .a-about-around { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
.a-about-around__card { display: flex; flex-direction: column; }
.a-about-around__media {
    aspect-ratio: 4 / 3;
    max-width: 1000px;
    background: var(--a-ivory-deep);
}
.a-about-around__media img { width: 100%; height: 100%; object-fit: cover; }
.a-about-around__card:hover .a-zoom img { transform: scale(1.05); }
.a-about-around__body {
    position: relative;
    padding: 30px 4px 0;
}
.a-about-around__num {
    display: block;
    margin-bottom: 14px;
    font-family: var(--a-serif);
    font-size: 0.9375rem;
    letter-spacing: 0.08em;
    color: var(--a-gold-ink);
}
.a-about-around__num::after {
    content: '';
    display: inline-block;
    width: 32px;
    height: 1px;
    margin-left: 14px;
    vertical-align: middle;
    background: var(--a-gold);
}
.a-about-around__title {
    font-size: var(--a-fs-h4);
    line-height: 1.25;
}
.a-about-around__text {
    margin-top: 12px !important;
    font-size: 0.9375rem;
    line-height: 1.7;
    color: var(--a-muted);
}
.a-about-around__links {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 22px;
    margin: 22px 0 0;
    padding: 18px 0 0;
    list-style: none;
    border-top: 1px solid var(--a-line);
}
.a-about-around__links a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--a-navy);
    transition: color 0.3s;
}
.a-about-around__links .a-icon { color: var(--a-gold); }
.a-about-around__links a:hover { color: var(--a-gold-ink); }

/* About · FAQ accordion */
.a-about-faq { align-items: start; }
.a-faq { border-top: 1px solid var(--a-line-strong); }
.a-faq__item { border-bottom: 1px solid var(--a-line-strong); }
.a-faq__q { font-size: inherit; }
.a-faq__q button {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    width: 100%;
    padding: 26px 0;
    border: 0;
    background: none;
    color: var(--a-navy);
    font-family: var(--a-serif);
    font-size: clamp(1.1875rem, 1.1rem + 0.4vw, 1.4375rem);
    line-height: 1.3;
    text-align: left;
    cursor: pointer;
    transition: color 0.3s;
}
.a-faq__q button:hover { color: var(--a-gold-ink); }
.a-faq__icon {
    display: grid;
    place-items: center;
    flex: none;
    width: 40px;
    height: 40px;
    border: 1px solid var(--a-line-strong);
    border-radius: 50%;
    color: var(--a-gold-ink);
    transition: transform 0.5s var(--a-ease), background 0.4s, border-color 0.4s, color 0.4s;
}
.a-faq__item.is-open .a-faq__icon {
    transform: rotate(45deg);
    background: var(--a-navy);
    border-color: var(--a-navy);
    color: #fff;
}
.a-faq__panel {
    display: grid;
    grid-template-rows: 0fr;
    transition: grid-template-rows 0.6s var(--a-ease);
}
.a-faq__item.is-open .a-faq__panel { grid-template-rows: 1fr; }
.a-faq__inner { overflow: hidden; }
.a-faq__inner p {
    max-width: 640px;
    padding: 0 56px 28px 0;
    color: var(--a-muted);
    line-height: 1.8;
    opacity: 0;
    transform: translateY(-6px);
    transition: opacity 0.5s var(--a-ease), transform 0.5s var(--a-ease);
}
.a-faq__item.is-open .a-faq__inner p { opacity: 1; transform: none; transition-delay: 0.12s; }
</style>
