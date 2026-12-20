<script setup>
// About · full-screen hero (the Presidential lounge), the hotel's story with its key numbers, the
// building by day, a slider through the hotel, Skopje close by, practical answers (FAQ, same as
// classic) and a closing call. CMS sections (history, local_amenities, faq) replace the defaults
// when they have content.
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import Chapter from '../Components/Chapter.vue';
import Rail from '../Components/Rail.vue';
import Frame from '../Components/Frame.vue';
import ClosingCall from '../Components/ClosingCall.vue';
import StayPlanner from '../Components/StayPlanner.vue';
import Button from '../Components/Button.vue';
import { useHero, responsiveImage } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';

const props = defineProps({
    page: Object,
    sections: { type: [Object, Array], default: () => ({}) },
    testimonials: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
});

const heroImg = useHero();
const { t, ml, locale, s, site, siteName, onlineBooking } = useB();

const section = (key) => (Array.isArray(props.sections) ? null : props.sections?.[key]) || null;
const history = computed(() => section('history'));
const local = computed(() => section('local_amenities'));
const faqSection = computed(() => section('faq'));

const num = (n) => (locale.value === 'en' ? n.toLocaleString('en-US') : n.toLocaleString('de-DE'));

const copy = computed(() => ({
    heroTitle: ml({ en: 'About the hotel', mk: 'За хотелот', sr: 'O hotelu', tr: 'Otel hakkında', sq: 'Rreth hotelit' }),
    heroText: ml({
        en: 'Beside Skopje’s city park, about 3 km from the centre.',
        mk: 'Покрај Градскиот парк во Скопје, околу 3 km од центарот.',
        sr: 'Pored Gradskog parka u Skoplju, oko 3 km od centra.',
        tr: 'Üsküp Şehir Parkı’nın yanında, merkeze yaklaşık 3 km.',
        sq: 'Pranë Parkut të Qytetit në Shkup, rreth 3 km nga qendra.',
    }),
    heroAlt: ml({ en: 'The lounge of the Presidential Suite, with a crystal chandelier', mk: 'Дневниот простор на Претседателскиот апартман со кристален лустер', sr: 'Salon Predsedničkog apartmana sa kristalnim lusterom', tr: 'Kristal avizeli Başkanlık Süiti salonu', sq: 'Salloni i Suitës Presidenciale me llambadar kristali' }),
    storyLabel: ml({ en: 'Our story', mk: 'Нашата приказна', sr: 'Naša priča', tr: 'Hikâyemiz', sq: 'Historia jonë' }),
    statement: [
        ml({ en: 'Hospitality by the river,', mk: 'Гостопримство покрај реката,', sr: 'Gostoprimstvo pored reke,', tr: 'Nehir kıyısında misafirperverlik,', sq: 'Mikpritje pranë lumit,' }),
        ml({ en: 'minutes from the city', mk: 'на неколку минути од градот', sr: 'na nekoliko minuta od grada', tr: 'şehre birkaç dakika uzaklıkta', sq: 'disa minuta nga qyteti' }),
    ],
    story: [
        ml({
            en: 'Alexandar Palace stands on the right bank of the Vardar, next to the city park and about 3 km from the centre of Skopje: close to the city’s landmarks, in calm and green surroundings.',
            mk: 'Александар Палас се наоѓа на десниот брег на Вардар, веднаш до Градскиот парк и на околу 3 km од центарот на Скопје: блиску до знаменитостите на градот, во мирна и зелена околина.',
            sr: 'Alexandar Palace se nalazi na desnoj obali Vardara, odmah pored Gradskog parka i oko 3 km od centra Skoplja: blizu znamenitosti grada, u mirnom i zelenom okruženju.',
            tr: 'Alexandar Palace, Vardar’ın sağ kıyısında, Şehir Parkı’nın hemen yanında ve Üsküp merkezine yaklaşık 3 km mesafededir: şehrin simgelerine yakın, sakin ve yeşil bir çevrede.',
            sq: 'Alexandar Palace ndodhet në bregun e djathtë të Vardarit, pranë Parkut të Qytetit dhe rreth 3 km nga qendra e Shkupit: afër pikave të njohura të qytetit, në një mjedis të qetë dhe të gjelbër.',
        }),
        ml({
            en: 'Under one roof: rooms and suites, a restaurant and a terrace by the tennis courts, a spa with an indoor pool, a congress centre and a banquet hall, for one night, a conference or a wedding.',
            mk: 'Под еден покрив: соби и апартмани, ресторан и тераса покрај тениските терени, спа центар со затворен базен, конгресен центар и банкетна сала, за едно ноќевање, конференција или свадба.',
            sr: 'Pod jednim krovom: sobe i apartmani, restoran i terasa pored teniskih terena, spa centar sa zatvorenim bazenom, kongresni centar i banket sala, za jedno noćenje, konferenciju ili venčanje.',
            tr: 'Tek çatı altında: odalar ve süitler, tenis kortlarının yanında restoran ve teras, kapalı havuzlu spa, kongre merkezi ve balo salonu; tek bir gece, bir konferans ya da bir düğün için.',
            sq: 'Nën një çati: dhoma dhe suita, restorant dhe tarracë pranë fushave të tenisit, spa me pishinë të mbyllur, qendër kongresesh dhe sallë banketesh, për një natë, një konferencë apo një dasmë.',
        }),
    ],
    settingAlt: ml({ en: 'Hotel Alexandar Palace by day, with lawns and mountains behind', mk: 'Хотел Александар Палас преку ден, со тревници и планини во позадина', sr: 'Hotel Alexandar Palace danju, sa travnjacima i planinama u pozadini', tr: 'Gündüz Alexandar Palace Otel, çimenler ve arkada dağlar', sq: 'Hotel Alexandar Palace gjatë ditës, me lëndina dhe male në sfond' }),
    settingLabel: ml({ en: 'The setting', mk: 'Локацијата', sr: 'Lokacija', tr: 'Konum', sq: 'Vendndodhja' }),
    settingTitle: ml({ en: 'On the banks of the Vardar', mk: 'На брегот на Вардар', sr: 'Na obali Vardara', tr: 'Vardar kıyısında', sq: 'Në bregun e Vardarit' }),
    settingText: ml({
        en: 'Green lawns, the city park next door and the mountains on the horizon.',
        mk: 'Зелени тревници, Градскиот парк веднаш до хотелот и планините на хоризонтот.',
        sr: 'Zeleni travnjaci, Gradski park odmah pored hotela i planine na horizontu.',
        tr: 'Yeşil çimenler, hemen yanı başında Şehir Parkı ve ufukta dağlar.',
        sq: 'Lëndina të gjelbra, Parku i Qytetit aty pranë dhe malet në horizont.',
    }),
    gettingHere: ml({ en: 'Getting here', mk: 'Како да стигнете', sr: 'Kako do nas', tr: 'Ulaşım', sq: 'Si të vini' }),
    hotelLabel: ml({ en: 'Under one roof', mk: 'Под еден покрив', sr: 'Pod jednim krovom', tr: 'Tek çatı altında', sq: 'Nën një çati' }),
    hotelTitle: ml({ en: 'Explore the hotel', mk: 'Запознајте го хотелот', sr: 'Upoznajte hotel', tr: 'Oteli keşfedin', sq: 'Njihuni me hotelin' }),
    localLabel: ml({ en: 'Around the hotel', mk: 'Во околината', sr: 'U okolini', tr: 'Otelin çevresinde', sq: 'Rreth hotelit' }),
    localTitle: ml({ en: 'Discover Skopje', mk: 'Откријте го Скопје', sr: 'Otkrijte Skoplje', tr: 'Üsküp’ü keşfedin', sq: 'Zbuloni Shkupin' }),
    localText: ml({
        en: 'The centre is about 3 km away, and Matka Canyon and Mount Vodno are a short trip from the hotel.',
        mk: 'Центарот е на околу 3 km, а кањонот Матка и Водно се на краток пат од хотелот.',
        sr: 'Centar je na oko 3 km, a kanjon Matka i Vodno su na kratkom putu od hotela.',
        tr: 'Merkez yaklaşık 3 km uzaklıkta; Matka Kanyonu ve Vodno Dağı otelden kısa bir yolculuk mesafesinde.',
        sq: 'Qendra është rreth 3 km larg, ndërsa kanioni i Matkës dhe mali Vodno janë një udhëtim i shkurtër nga hoteli.',
    }),
    faqLabel: ml({ en: 'Good to know', mk: 'Корисно да знаете', sr: 'Dobro je znati', tr: 'Bilmeniz gerekenler', sq: 'Mirë të dini' }),
    faqTitle: ml({ en: 'Questions & answers', mk: 'Прашања и одговори', sr: 'Pitanja i odgovori', tr: 'Sorular ve yanıtlar', sq: 'Pyetje dhe përgjigje' }),
    faqText: ml({
        en: 'Can’t find your question? Our reception is happy to help, day and night.',
        mk: 'Не го најдовте вашето прашање? Нашата рецепција со задоволство ќе ви помогне, дење и ноќе.',
        sr: 'Ne pronalazite svoje pitanje? Naša recepcija rado će vam pomoći, danju i noću.',
        tr: 'Sorunuzu bulamadınız mı? Resepsiyonumuz gece gündüz yardımcı olmaktan memnuniyet duyar.',
        sq: 'Nuk e gjeni pyetjen tuaj? Recepsioni ynë ju ndihmon me kënaqësi, ditë e natë.',
    }),
    contactUs: ml({ en: 'Contact us', mk: 'Контактирајте нè', sr: 'Kontaktirajte nas', tr: 'Bize ulaşın', sq: 'Na kontaktoni' }),
    closingTitle: ml({ en: 'Plan your stay', mk: 'Планирајте го престојот', sr: 'Isplanirajte boravak', tr: 'Konaklamanızı planlayın', sq: 'Planifikoni qëndrimin' }),
    closingText: ml({
        en: 'Our reservations team will help you choose the right room and arrange the details of your stay.',
        mk: 'Нашиот тим за резервации ќе ви помогне да ја изберете вистинската соба и да ги средите деталите на престојот.',
        sr: 'Naš tim za rezervacije pomoći će vam da izaberete pravu sobu i dogovorite detalje boravka.',
        tr: 'Rezervasyon ekibimiz doğru odayı seçmenize ve konaklamanızın ayrıntılarını düzenlemenize yardımcı olur.',
        sq: 'Ekipi ynë i rezervimeve do t’ju ndihmojë të zgjidhni dhomën e duhur dhe të rregulloni detajet e qëndrimit.',
    }),
    closingAlt: ml({ en: 'The living room of the Presidential Suite, with cream sofas and a dining table', mk: 'Дневната соба на Претседателскиот апартман со крем фотелји и трпезариска маса', sr: 'Dnevna soba Predsedničkog apartmana sa krem sofama i trpezarijskim stolom', tr: 'Krem kanepeler ve yemek masasıyla Başkanlık Süiti oturma odası', sq: 'Dhoma e ndenjes së Suitës Presidenciale, me divane krem dhe tryezë ngrënieje' }),
}));

const facts = computed(() => [
    { value: '3', unit: 'km', label: ml({ en: 'To the city centre', mk: 'До центарот на градот', sr: 'Do centra grada', tr: 'Şehir merkezine', sq: 'Deri në qendër të qytetit' }) },
    { value: num(1500), label: ml({ en: 'Guests in the congress centre', mk: 'Гости во конгресниот центар', sr: 'Gostiju u kongresnom centru', tr: 'Kongre merkezinde misafir', sq: 'Të ftuar në qendrën e kongreseve' }) },
    { value: '750', label: ml({ en: 'Guests at a banquet', mk: 'Гости на банкет', sr: 'Gostiju na banketu', tr: 'Ziyafette misafir', sq: 'Të ftuar në banket' }) },
    { value: '24/7', label: s.value.reception },
]);

// Through the hotel (Rail of large slides)
const slides = computed(() => [
    { href: '/rooms', image: 'img/library/bedroom-window.webp', label: ml({ en: 'Stay', mk: 'Престој', sr: 'Boravak', tr: 'Konaklama', sq: 'Qëndrimi' }), title: t('nav.rooms'), alt: ml({ en: 'A bedroom with a tufted headboard by the window', mk: 'Спална соба со тапацирано узглавје покрај прозорецот', sr: 'Spavaća soba sa tapaciranim uzglavljem pored prozora', tr: 'Pencere kenarında kapitone başlıklı bir yatak odası', sq: 'Dhomë gjumi me kokë shtrati të veshur pranë dritares' }) },
    { href: '/amenities', image: 'img/library/spa-loungers.webp', label: ml({ en: 'Unwind', mk: 'Опуштање', sr: 'Opuštanje', tr: 'Rahatlama', sq: 'Çlodhje' }), title: ml({ en: 'Spa & Wellness', mk: 'Спа и велнес', sr: 'Spa i velnes', tr: 'Spa ve Wellness', sq: 'Spa dhe mirëqenie' }), alt: ml({ en: 'Loungers in the spa relaxation room', mk: 'Лежалки во просторот за релаксација во спа центарот', sr: 'Ležaljke u prostoru za relaksaciju u spa centru', tr: 'Spa dinlenme alanındaki şezlonglar', sq: 'Shezlongë në dhomën e relaksit të spa-së' }) },
    { href: '/restaurant', image: 'img/library/terrace-cocktail.webp', position: '50% 62%', label: ml({ en: 'Dine', mk: 'Гастрономија', sr: 'Gastronomija', tr: 'Lezzet', sq: 'Gastronomi' }), title: ml({ en: 'Restaurant & Terrace', mk: 'Ресторан и тераса', sr: 'Restoran i terasa', tr: 'Restoran ve Teras', sq: 'Restoranti dhe tarraca' }), alt: ml({ en: 'A cocktail on a marble table on the terrace restaurant', mk: 'Коктел на мермерна маса во ресторанот со тераса', sr: 'Koktel na mermernom stolu u restoranu sa terasom', tr: 'Teras restoranında mermer masada bir kokteyl', sq: 'Një koktej mbi tryezë mermeri në restorantin me tarracë' }) },
    { href: '/congress-center', image: 'img/library/congress-hall.webp', label: ml({ en: 'Meet', mk: 'Средби', sr: 'Sastanci', tr: 'Toplantı', sq: 'Takime' }), title: t('nav.congress'), alt: ml({ en: 'The congress hall set with rows of chairs', mk: 'Конгресната сала со редови столици', sr: 'Kongresna sala sa redovima stolica', tr: 'Sıra sıra sandalyelerle kongre salonu', sq: 'Salla e kongreseve me rreshta karrigesh' }) },
    { href: '/celebrations', image: 'img/celebrations/celebrations-banner.webp', label: ml({ en: 'Celebrate', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlama', sq: 'Festime' }), title: t('nav.celebrations'), alt: ml({ en: 'The banquet hall set for a wedding', mk: 'Банкетната сала подготвена за свадба', sr: 'Banket sala postavljena za venčanje', tr: 'Düğün için hazırlanmış balo salonu', sq: 'Salla e banketeve e shtruar për një dasmë' }) },
    { href: '/activities', image: 'img/activities/teniszaweb.webp', position: '50% 62%', label: ml({ en: 'Play', mk: 'Рекреација', sr: 'Rekreacija', tr: 'Rekreasyon', sq: 'Rekreacion' }), title: t('nav.activities'), alt: ml({ en: 'Tennis court with the mountains behind', mk: 'Тениски терен со планините во позадина', sr: 'Teniski teren sa planinama u pozadini', tr: 'Arkasında dağlar olan tenis kortu', sq: 'Fushë tenisi me malet në sfond' }) },
]);
const slideImg = (path) => responsiveImage(path, '(min-width: 1280px) 56vw, (min-width: 768px) 62vw, 84vw');

// Skopje close by: CMS items when set, otherwise these
const mapLink = (name, destination) => ({ name, url: `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(destination)}` });
const localDefaults = computed(() => [
    {
        label: ml({ en: 'Taste', mk: 'Вкус', sr: 'Ukus', tr: 'Lezzet', sq: 'Shije' }),
        title: ml({ en: 'Local cuisine', mk: 'Локална кујна', sr: 'Lokalna kuhinja', tr: 'Yerel mutfak', sq: 'Kuzhina vendase' }),
        description: ml({
            en: 'Traditional taverns and modern restaurants: try tavče gravče, grilled meats and homemade desserts.',
            mk: 'Традиционални кафеани и модерни ресторани: пробајте тавче гравче, скара и домашни десерти.',
            sr: 'Tradicionalne kafane i moderni restorani: probajte tavče gravče, roštilj i domaće deserte.',
            tr: 'Geleneksel meyhaneler ve modern restoranlar: tavče gravče, ızgara etler ve ev yapımı tatlıları deneyin.',
            sq: 'Taverna tradicionale dhe restorante moderne: provoni tavče gravče, mish në skarë dhe ëmbëlsira shtëpiake.',
        }),
        links: [
            mapLink('Skopski Merak', 'Restaurant Skopski Merak,Debarca St 51, 1000, Skopje 1000, North Macedonia'),
            mapLink('Pelister', 'Pelister,Boulevard Macedonia, Skopje 1000, North Macedonia'),
            mapLink('Vodenica Mulino', 'Vodenica Mulino,Mitropolit Teodosij Gologanov 69, Skopje 1000, North Macedonia'),
        ],
    },
    {
        label: ml({ en: 'Outdoors', mk: 'Природа', sr: 'Priroda', tr: 'Doğa', sq: 'Natyra' }),
        title: ml({ en: 'Matka & Vodno', mk: 'Матка и Водно', sr: 'Matka i Vodno', tr: 'Matka ve Vodno', sq: 'Matka dhe Vodno' }),
        description: ml({
            en: 'Kayak or take a boat through Matka Canyon, or ride the cable car up Mount Vodno for a view over the city.',
            mk: 'Со кајак или брод низ кањонот Матка, или со жичница на Водно, за поглед врз целиот град.',
            sr: 'Kajakom ili brodom kroz kanjon Matka, ili žičarom na Vodno, za pogled na ceo grad.',
            tr: 'Matka Kanyonu’nda kano ya da tekneyle gezin veya şehir manzarası için teleferikle Vodno Dağı’na çıkın.',
            sq: 'Me kajak ose varkë nëpër kanionin e Matkës, ose me teleferik në malin Vodno për pamje mbi qytetin.',
        }),
        links: [],
    },
    {
        label: ml({ en: 'Culture', mk: 'Култура', sr: 'Kultura', tr: 'Kültür', sq: 'Kultura' }),
        title: ml({ en: 'Art & history', mk: 'Уметност и историја', sr: 'Umetnost i istorija', tr: 'Sanat ve tarih', sq: 'Art dhe histori' }),
        description: ml({
            en: 'The Old Bazaar, Kale Fortress and the Museum of Contemporary Art.',
            mk: 'Старата чаршија, тврдината Кале и Музејот на современа уметност.',
            sr: 'Stara čaršija, tvrđava Kale i Muzej savremene umetnosti.',
            tr: 'Eski Çarşı, Kale ve Çağdaş Sanatlar Müzesi.',
            sq: 'Çarshia e Vjetër, Kalaja dhe Muzeu i Artit Bashkëkohor.',
        }),
        links: [mapLink('Museum of Contemporary Art', 'Museum of Contemporary Art Skopje,Samoilova 17, Skopje 1000, North Macedonia')],
    },
]);
const localItems = computed(() => {
    const items = local.value?.data?.items;
    return Array.isArray(items) && items.length ? items : localDefaults.value;
});
const localImages = computed(() => {
    const images = local.value?.data?.images;
    return Array.isArray(images) && images.length ? images : ['img/about/restaurants.webp', 'img/about/nature.webp', 'img/about/culture.webp'];
});

// FAQ: CMS items when set, otherwise the same answers as classic
const faqData = {
    en: [
        { question: 'Cancellation Policy', answer: 'Free cancellation is available up to 48 hours before check-in. Cancellations made within 48 hours of arrival may be subject to a charge equivalent to one night\'s stay. No-shows will be charged the full reservation amount.' },
        { question: 'Payment Methods', answer: 'We accept all major credit cards (Visa, MasterCard, American Express), bank transfers, and cash payments. A valid credit card is required at check-in for incidentals. Full payment can be made upon arrival or departure.' },
        { question: 'Check In / Out Times', answer: 'Check-in time is from 14:00 (2:00 PM). Check-out time is until 11:00 (11:00 AM). Early check-in and late check-out may be available upon request, subject to availability and additional charges.' },
        { question: 'Accessibility', answer: 'Our hotel is fully accessible for guests with disabilities. We offer accessible rooms, ramps, elevators, and accessible parking spaces. Please contact us in advance to arrange any special requirements.' },
    ],
    mk: [
        { question: 'Политика за откажување', answer: 'Бесплатно откажување е достапно до 48 часа пред пријавување. Откажувањата направени во рок од 48 часа од пристигнувањето може да бидат наплатени еквивалентно на една ноќевање.' },
        { question: 'Начини на плаќање', answer: 'Прифаќаме сите главни кредитни картички (Visa, MasterCard, American Express), банкарски трансфери и готовински плаќања. Валидна кредитна картичка е потребна при пријавување.' },
        { question: 'Време на пријавување / одјавување', answer: 'Времето за пријавување е од 14:00 часот. Времето за одјавување е до 11:00 часот. Рано пријавување и доцно одјавување може да бидат достапни на барање.' },
        { question: 'Пристапност', answer: 'Нашиот хотел е целосно пристапен за гости со попреченост. Нудиме пристапни соби, рампи, лифтови и пристапни паркинг места. Контактирајте нè однапред за посебни барања.' },
    ],
    sr: [
        { question: 'Politika otkazivanja', answer: 'Besplatno otkazivanje je moguće do 48 sati pre prijave. Otkazivanja izvršena u roku od 48 sati pre dolaska mogu biti naplaćena u iznosu jedne noćenja. Nedolazak bez otkazivanja naplaćuje se u punom iznosu rezervacije.' },
        { question: 'Načini plaćanja', answer: 'Prihvatamo sve glavne kreditne kartice (Visa, MasterCard, American Express), bankovne transfere i gotovinska plaćanja. Važeća kreditna kartica je potrebna prilikom prijave za dodatne troškove. Puno plaćanje se može izvršiti po dolasku ili odlasku.' },
        { question: 'Vreme prijave / odjave', answer: 'Prijava je moguća od 14:00 časova. Odjava je do 11:00 časova. Ranija prijava i kasnija odjava mogu biti dostupne na zahtev, u zavisnosti od raspoloživosti i uz dodatnu naplatu.' },
        { question: 'Pristupačnost', answer: 'Naš hotel je u potpunosti pristupačan gostima sa invaliditetom. Nudimo pristupačne sobe, rampe, liftove i pristupačna parking mesta. Kontaktirajte nas unapred kako biste dogovorili posebne zahteve.' },
    ],
    tr: [
        { question: 'İptal Politikası', answer: 'Giriş yapmadan 48 saat öncesine kadar ücretsiz iptal mümkündür. Varıştan 48 saat içinde yapılan iptallerde bir gecelik konaklama ücreti tahsil edilebilir. Gelmeyen misafirlerden rezervasyonun tam tutarı tahsil edilir.' },
        { question: 'Ödeme Yöntemleri', answer: 'Tüm büyük kredi kartlarını (Visa, MasterCard, American Express), banka havalelerini ve nakit ödemeleri kabul ediyoruz. Giriş sırasında ek masraflar için geçerli bir kredi kartı gereklidir. Tam ödeme varışta veya ayrılışta yapılabilir.' },
        { question: 'Giriş / Çıkış Saatleri', answer: 'Giriş saati 14:00\'ten itibarendir. Çıkış saati 11:00\'e kadardır. Erken giriş ve geç çıkış, müsaitlik durumuna ve ek ücrete tabi olarak talep üzerine sağlanabilir.' },
        { question: 'Erişilebilirlik', answer: 'Otelimiz engelli misafirler için tamamen erişilebilirdir. Erişilebilir odalar, rampalar, asansörler ve erişilebilir otopark alanları sunuyoruz. Özel gereksinimlerinizi düzenlemek için lütfen önceden bizimle iletişime geçin.' },
    ],
    sq: [
        { question: 'Politika e anulimit', answer: 'Anulimi falas është i mundur deri në 48 orë para check-in. Anulimet e bëra brenda 48 orëve nga mbërritja mund t\'i nënshtrohen një pagese ekuivalente me një natë qëndrimi. Mospërdorimi pa anulim do të faturohet me shumën e plotë të rezervimit.' },
        { question: 'Mënyrat e pagesës', answer: 'Pranojmë të gjitha kartat kryesore të kreditit (Visa, MasterCard, American Express), transfertat bankare dhe pagesat në para të gatshme. Një kartë krediti e vlefshme kërkohet gjatë check-in për shpenzime shtesë. Pagesa e plotë mund të bëhet në mbërritje ose nisje.' },
        { question: 'Orari i check-in / check-out', answer: 'Check-in është nga ora 14:00. Check-out është deri në orën 11:00. Check-in i hershëm dhe check-out i vonuar mund të jenë të disponueshëm sipas kërkesës, në varësi të disponueshmërisë dhe pagesave shtesë.' },
        { question: 'Aksesueshmëria', answer: 'Hoteli ynë është plotësisht i aksesueshëm për mysafirët me aftësi të kufizuara. Ofrojmë dhoma të aksesueshme, rampa, ashensorë dhe vende parkimi të aksesueshme. Ju lutemi na kontaktoni paraprakisht për të organizuar çdo kërkesë të veçantë.' },
    ],
};
const faqList = computed(() => {
    const items = faqSection.value?.data?.items;
    return Array.isArray(items) && items.length ? items : faqData[locale.value] || faqData.en;
});
const openFaq = ref(0);
const toggleFaq = (i) => { openFaq.value = openFaq.value === i ? null : i; };

const stayFacts = computed(() => [
    { label: s.value.checkIn, value: s.value.fromTime(site.value.hotel?.checkin_time || '14:00') },
    { label: s.value.checkOut, value: s.value.untilTime(site.value.hotel?.checkout_time || '11:00') },
    { label: s.value.reception, value: '24/7' },
    { label: s.value.parking, value: s.value.parkingValue },
]);
</script>

<template>
    <Layout
        :title="seo?.title || copy.heroTitle" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
    >
        <PageHero :image="heroImg(asset('img/library/suite-presidential-lounge.webp'))" :alt="copy.heroAlt"
                  :label="s.hotelSkopje" :title="copy.heroTitle" :text="copy.heroText"
                  position="50% 50%" mobile-position="30% 50%" />

        <!-- Story + numbers -->
        <section class="b-section" aria-labelledby="b-about-story">
            <div class="b-container">
                <div class="b-about-story">
                    <div v-reveal class="b-stagger">
                        <p class="b-label">{{ copy.storyLabel }}</p>
                        <h2 id="b-about-story" class="b-intro__statement b-about-story__title">
                            <span v-for="line in copy.statement" :key="line">{{ line }}</span>
                        </h2>
                        <span class="b-rule" aria-hidden="true"></span>
                    </div>
                    <div v-reveal="{ delay: 150 }" class="b-reveal">
                        <div v-if="history?.content" class="b-prose b-about-story__prose" v-html="history.content"></div>
                        <div v-else class="b-prose b-about-story__prose">
                            <p v-for="(p, i) in copy.story" :key="i" :class="{ 'b-about-story__first': i === 0 }">{{ p }}</p>
                        </div>
                    </div>
                </div>
                <dl v-reveal class="b-facts b-facts--4 b-facts--num b-stagger">
                    <div v-for="fact in facts" :key="fact.label">
                        <dt>{{ fact.label }}</dt>
                        <dd>{{ fact.value }}<span v-if="fact.unit" class="b-unit">{{ fact.unit }}</span></dd>
                    </div>
                </dl>
            </div>
        </section>

        <Chapter image="img/about-us-modified.webp" :alt="copy.settingAlt" :label="copy.settingLabel" :title="copy.settingTitle"
                 :text="copy.settingText" align="left" :links="[{ href: '/contacts', label: copy.gettingHere }]"
                 position="50% 50%" mobile-position="52% 50%" />

        <!-- Through the hotel -->
        <section class="b-section" aria-labelledby="b-about-hotel">
            <div class="b-container">
                <div v-reveal class="b-roomslider__head b-reveal">
                    <div>
                        <p class="b-label">{{ copy.hotelLabel }}</p>
                        <h2 id="b-about-hotel" class="b-h2">{{ copy.hotelTitle }}</h2>
                    </div>
                </div>
            </div>
            <Rail :label="copy.hotelTitle">
                <li v-for="slide in slides" :key="slide.href" class="b-slide">
                    <Link :href="slide.href" class="b-slide__link">
                        <img v-defer v-bind="slideImg(slide.image)" :alt="slide.alt" class="b-slide__img" :style="slide.position ? { objectPosition: slide.position } : undefined" width="1600" height="1067" loading="lazy" decoding="async">
                        <div class="b-slide__body">
                            <div>
                                <p class="b-label">{{ slide.label }}</p>
                                <h3 class="b-slide__name">{{ slide.title }}</h3>
                            </div>
                            <span class="b-link b-slide__more" aria-hidden="true">{{ s.discover }}</span>
                        </div>
                    </Link>
                </li>
            </Rail>
        </section>

        <!-- Skopje close by -->
        <section class="b-section b-section--coal" aria-labelledby="b-about-local">
            <div class="b-container">
                <SectionTitle id="b-about-local" :label="copy.localLabel" :title="copy.localTitle" :text="copy.localText" />
                <div class="b-cards b-about-local">
                    <article v-for="(item, i) in localItems" :key="item.title" v-reveal="{ delay: i * 120 }" class="b-reveal b-about-local__item">
                        <Frame v-if="localImages[i]" :src="localImages[i]" :alt="item.title" ratio="4 / 5" width="1000" height="625" zoom />
                        <div class="b-about-local__body">
                            <p v-if="item.label" class="b-label">{{ item.label }}</p>
                            <h3 class="b-h3">{{ item.title }}</h3>
                            <p class="b-text">{{ item.description }}</p>
                            <p v-if="item.links?.length" class="b-about-local__links">
                                <a v-for="link in item.links" :key="link.url" :href="link.url" target="_blank" rel="noopener" class="b-underline">{{ link.name }}</a>
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Good to know -->
        <section class="b-section" aria-labelledby="b-about-faq">
            <div class="b-container b-contact">
                <div>
                    <SectionTitle id="b-about-faq" :label="copy.faqLabel" :title="copy.faqTitle" :text="copy.faqText" />
                    <dl v-reveal class="b-specs b-stagger" style="margin-top: 36px">
                        <div v-for="fact in stayFacts" :key="fact.label"><dt>{{ fact.label }}</dt><dd>{{ fact.value }}</dd></div>
                    </dl>
                    <div class="b-actions" style="margin-top: 32px">
                        <Button href="/contacts" variant="link">{{ copy.contactUs }}</Button>
                    </div>
                </div>
                <div v-reveal="{ delay: 150 }" class="b-faq b-reveal">
                    <div v-for="(item, i) in faqList" :key="item.question" class="b-faq__item" :class="{ 'is-open': openFaq === i }">
                        <h3 class="b-faq__q">
                            <button :id="`b-faq-btn-${i}`" type="button" :aria-expanded="openFaq === i ? 'true' : 'false'" :aria-controls="`b-faq-panel-${i}`" @click="toggleFaq(i)">
                                <span>{{ item.question }}</span>
                                <span class="b-faq__icon" aria-hidden="true"></span>
                            </button>
                        </h3>
                        <div :id="`b-faq-panel-${i}`" class="b-faq__panel" role="region" :aria-labelledby="`b-faq-btn-${i}`" :inert="openFaq !== i">
                            <div><p>{{ item.answer }}</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <ClosingCall class="b-about-closing" image="img/library/suite-presidential-living.webp" :alt="copy.closingAlt" :label="siteName"
                     :title="copy.closingTitle" :text="copy.closingText" position="50% 55%">
            <template v-if="onlineBooking" #planner><StayPlanner id-prefix="about-plan" /></template>
            <div class="b-actions b-actions--center">
                <Button v-if="onlineBooking" href="/booking" variant="link">{{ s.bookStay }}</Button>
                <Button v-else href="/contacts" variant="sand">{{ s.sendEnquiry }}</Button>
                <Button href="/rooms" variant="link">{{ t('nav.rooms') }}</Button>
            </div>
        </ClosingCall>
    </Layout>
</template>

<style>
/* About (page-specific) */
.b-site .b-about-story {
    display: grid;
    gap: 40px;
    margin-bottom: clamp(64px, 8vw, 120px);
}
.b-site .b-about-story__title {
    margin-top: 24px;
}
.b-site .b-about-story .b-rule {
    margin: 36px 0 0;
}
.b-site .b-about-story__prose {
    font-size: var(--b-fs-lead);
    line-height: 1.8;
}
.b-site .b-about-story__first {
    color: var(--b-ink);
}
@media (min-width: 1024px) {
    .b-site .b-about-story {
        grid-template-columns: minmax(0, 6fr) minmax(0, 5fr);
        gap: clamp(64px, 8vw, 140px);
        align-items: end;
    }
}

/* Skopje close by */
.b-site .b-about-local {
    margin-top: clamp(48px, 6vw, 88px);
}
.b-site .b-about-local__item .b-frame {
    max-width: 520px;
}
.b-site .b-about-local__body {
    padding-top: 26px;
}
.b-site .b-about-local__body .b-label {
    margin-bottom: 12px;
}
.b-site .b-about-local__body .b-h3 {
    margin-bottom: 12px;
}
.b-site .b-about-local__links {
    display: flex;
    flex-wrap: wrap;
    gap: 6px 22px;
    margin-top: 16px;
    font-size: 14px;
    letter-spacing: 0.04em;
    color: var(--b-ink);
}

/* Closing: the living room is bright, so a deeper shade behind the centred text */
.b-site .b-about-closing .b-chapter__shade {
    background:
        radial-gradient(ellipse 62% 56% at 50% 54%, rgba(12, 11, 10, 0.74) 0%, rgba(12, 11, 10, 0.42) 100%),
        linear-gradient(180deg, rgba(12, 11, 10, 0.6) 0%, rgba(12, 11, 10, 0) 30%, rgba(12, 11, 10, 0) 70%, rgba(12, 11, 10, 0.75) 100%);
}

/* FAQ accordion */
.b-site .b-faq {
    border-top: 1px solid var(--b-line);
}
.b-site .b-faq__item {
    border-bottom: 1px solid var(--b-line);
}
.b-site .b-faq__q button {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    width: 100%;
    min-height: 76px;
    padding: 18px 0;
    text-align: left;
    font-size: clamp(15px, 1.25vw, 17px);
    font-weight: 400;
    line-height: 1.4;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    transition: color var(--b-t1) var(--b-ease);
}
.b-site .b-faq__q button:hover {
    color: var(--b-sand);
}
.b-site .b-faq__icon {
    position: relative;
    flex: none;
    width: 16px;
    height: 16px;
}
.b-site .b-faq__icon::before,
.b-site .b-faq__icon::after {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    width: 100%;
    height: 1px;
    background: var(--b-sand);
    transition: transform var(--b-t2) var(--b-ease);
}
.b-site .b-faq__icon::after {
    transform: rotate(90deg);
}
.b-site .b-faq__item.is-open .b-faq__icon::after {
    transform: rotate(0deg);
}
.b-site .b-faq__panel {
    display: grid;
    grid-template-rows: 0fr;
    transition: grid-template-rows var(--b-t2) var(--b-ease);
}
.b-site .b-faq__item.is-open .b-faq__panel {
    grid-template-rows: 1fr;
}
.b-site .b-faq__panel > div {
    overflow: hidden;
}
.b-site .b-faq__panel p {
    max-width: 620px;
    padding: 0 0 28px;
    color: var(--b-ink-2);
    opacity: 0;
    transition: opacity var(--b-t2) var(--b-ease);
}
.b-site .b-faq__item.is-open .b-faq__panel p {
    opacity: 1;
}
</style>
