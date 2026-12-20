// The hotel's photo library (public/assets/paradise/img/library and a few others) with
// descriptive alt texts in all five languages. Reuse these instead of writing new alt texts.
//
//   const photo = usePhotos();
//   <img v-defer loading="lazy" decoding="async" v-bind="photo('spaCascade', '50vw')" width="1600" height="1067">
//
// width/height are the originals' pixel sizes (aspect ratio for layout).
// Never use: img/hero-video-poster.webp (drone shot), img/restaurant/restaurant_hero.webp large,
// img/restaurant/slides/*, banner_bg*. Portrait photos are marked `portrait: true`.
import { useLocale } from '@/composables/useLocale';
import { img, dimensions } from './media';

const L = 'img/library/';

export const PHOTOS = {
    twilight: {
        path: `${L}hotel-twilight.webp`,
        width: 1535,
        height: 1024,
        alt: { en: 'Hotel Aleksandar Palace lit up at twilight', mk: 'Хотел Александар Палас осветлен во самрак', sr: 'Hotel Aleksandar Palace osvetljen u sumrak', tr: 'Alacakaranlıkta ışıl ışıl Hotel Aleksandar Palace', sq: 'Hotel Aleksandar Palace i ndriçuar në muzg' },
    },
    exteriorDay: {
        path: 'img/about-us-modified.webp',
        width: 1672,
        height: 941,
        alt: { en: 'The hotel by day, with its lawn and the mountains behind', mk: 'Хотелот преку ден, со тревникот и планините во позадина', sr: 'Hotel danju, sa travnjakom i planinama u pozadini', tr: 'Gündüz otel, çimenliği ve arkasındaki dağlarla', sq: 'Hoteli gjatë ditës, me lëndinën dhe malet pas tij' },
    },
    presidentialLiving: {
        path: `${L}suite-presidential-living.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Living room of the Presidential Suite with a chandelier and Chesterfield sofas', mk: 'Дневната соба на Претседателскиот апартман со лустер и честерфилд гарнитура', sr: 'Dnevna soba Predsedničkog apartmana sa lusterom i česterfild sofama', tr: 'Avize ve Chesterfield kanepelerle Başkanlık Süiti oturma odası', sq: 'Dhoma e ndenjes së Suitës Presidenciale me llambadar dhe divanë Chesterfield' },
    },
    presidentialLounge: {
        path: `${L}suite-presidential-lounge.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Presidential Suite lounge with a panelled wall and chandelier', mk: 'Салонот на Претседателскиот апартман со обложен ѕид и лустер', sr: 'Salon Predsedničkog apartmana sa obloženim zidom i lusterom', tr: 'Lambri kaplı duvarı ve avizesiyle Başkanlık Süiti salonu', sq: 'Salloni i Suitës Presidenciale me mur të veshur dhe llambadar' },
    },
    presidentialSalon: {
        path: `${L}suite-presidential-salon.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Salon of the Presidential Suite', mk: 'Салон во Претседателскиот апартман', sr: 'Salon Predsedničkog apartmana', tr: 'Başkanlık Süiti salonu', sq: 'Salloni i Suitës Presidenciale' },
    },
    presidentialStudy: {
        path: `${L}suite-presidential-study.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Study in the Presidential Suite', mk: 'Работна соба во Претседателскиот апартман', sr: 'Radna soba u Predsedničkom apartmanu', tr: 'Başkanlık Süiti’nde çalışma odası', sq: 'Studioja në Suitën Presidenciale' },
    },
    presidentialOffice: {
        path: `${L}suite-presidential-office.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Office and dining area of the Presidential Suite', mk: 'Канцеларија и трпезарија во Претседателскиот апартман', sr: 'Kancelarija i trpezarija Predsedničkog apartmana', tr: 'Başkanlık Süiti’nin ofis ve yemek alanı', sq: 'Zyra dhe zona e ngrënies në Suitën Presidenciale' },
    },
    presidentialVanity: {
        path: `${L}suite-presidential-vanity.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Vanity table with a round mirror', mk: 'Тоалетна масичка со тркалезно огледало', sr: 'Toaletni sto sa okruglim ogledalom', tr: 'Yuvarlak aynalı makyaj masası', sq: 'Tavolinë tualeti me pasqyrë të rrumbullakët' },
    },
    executiveLounge: {
        path: `${L}suite-executive-lounge.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Executive Suite lounge with leather sofas and a mirrored wall', mk: 'Салонот на Извршниот апартман со кожни софи и огледален ѕид', sr: 'Salon Izvršnog apartmana sa kožnim sofama i zidom od ogledala', tr: 'Deri kanepeler ve aynalı duvarla Executive Süit salonu', sq: 'Salloni i Suitës Ekzekutive me divanë lëkure dhe mur me pasqyra' },
    },
    bedroomWindow: {
        path: `${L}bedroom-window.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Bedroom with a tufted headboard beside the window', mk: 'Спална соба со тапациран узглавник покрај прозорецот', sr: 'Spavaća soba sa tapaciranim uzglavljem pored prozora', tr: 'Pencere kenarında kapitone başlıklı yatak odası', sq: 'Dhomë gjumi me kokë shtrati të kapitonuar pranë dritares' },
    },
    bedroomLight: {
        path: `${L}bedroom-light.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Bright double bedroom', mk: 'Светла спална соба со брачен кревет', sr: 'Svetla spavaća soba sa bračnim krevetom', tr: 'Aydınlık çift kişilik yatak odası', sq: 'Dhomë gjumi dopio e ndritshme' },
    },
    bedroomLamp: {
        path: `${L}bedroom-lamp.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Double bedroom with pendant lamps', mk: 'Спална соба со висечки ламби', sr: 'Spavaća soba sa visećim lampama', tr: 'Sarkıt lambalı çift kişilik yatak odası', sq: 'Dhomë gjumi dopio me llamba të varura' },
    },
    twinRoom: {
        path: `${L}twin-room.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Twin room with two beds', mk: 'Соба со два одделни кревети', sr: 'Soba sa dva odvojena kreveta', tr: 'İki ayrı yataklı oda', sq: 'Dhomë me dy shtretër të veçantë' },
    },
    headboard: {
        path: `${L}bedroom-headboard-detail.webp`,
        width: 1600,
        height: 2400,
        portrait: true,
        alt: { en: 'Tufted headboard and pendant lamps', mk: 'Тапациран узглавник и висечки ламби', sr: 'Tapacirano uzglavlje i viseće lampe', tr: 'Kapitone başlık ve sarkıt lambalar', sq: 'Kokë shtrati e kapitonuar dhe llamba të varura' },
    },
    spaCascade: {
        path: `${L}spa-pool-cascade.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Indoor pool with a water cascade', mk: 'Внатрешен базен со водопад', sr: 'Unutrašnji bazen sa vodenom kaskadom', tr: 'Su şelaleli kapalı havuz', sq: 'Pishinë e brendshme me kaskadë uji' },
    },
    spaLights: {
        path: `${L}spa-pool-lights.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'The indoor pool in the spa', mk: 'Внатрешниот базен во спа центарот', sr: 'Unutrašnji bazen u spa centru', tr: 'Spa’daki kapalı havuz', sq: 'Pishina e brendshme në spa' },
    },
    spaWide: {
        path: `${L}spa-pool-wide.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'The pool hall of the spa', mk: 'Салата со базенот во спа центарот', sr: 'Hala sa bazenom u spa centru', tr: 'Spa’nın havuz salonu', sq: 'Salla e pishinës në spa' },
    },
    spaLoungers: {
        path: `${L}spa-loungers.webp`,
        width: 2400,
        height: 1350,
        alt: { en: 'Loungers beside the sauna', mk: 'Лежалки покрај сауната', sr: 'Ležaljke pored saune', tr: 'Saunanın yanındaki şezlonglar', sq: 'Shezlongë pranë saunës' },
    },
    spaRelax: {
        path: `${L}spa-relax.webp`,
        width: 2400,
        height: 1600,
        alt: { en: 'Mosaic loungers by the indoor pool', mk: 'Мозаични лежалки покрај внатрешниот базен', sr: 'Mozaičke ležaljke pored unutrašnjeg bazena', tr: 'Kapalı havuz kenarında mozaik şezlonglar', sq: 'Shezlongë me mozaik pranë pishinës së brendshme' },
    },
    congress: {
        path: `${L}congress-hall.webp`,
        width: 1586,
        height: 992,
        alt: { en: 'Congress hall set with rows of chairs', mk: 'Конгресната сала поставена со редови столици', sr: 'Kongresna sala sa redovima stolica', tr: 'Sıra sıra sandalyelerle kurulmuş kongre salonu', sq: 'Salla e kongreseve me rreshta karrigesh' },
    },
    banquet: {
        path: 'img/celebrations/celebrations-banner.webp',
        width: 1536,
        height: 1024,
        alt: { en: 'Banquet hall set for a wedding', mk: 'Банкетната сала подготвена за свадба', sr: 'Banket sala pripremljena za venčanje', tr: 'Düğün için hazırlanmış ziyafet salonu', sq: 'Salla e banketeve e përgatitur për dasmë' },
    },
    terrace: {
        path: `${L}terrace-cocktail.webp`,
        width: 1536,
        height: 2048,
        portrait: true,
        alt: { en: 'A cocktail on a table at the terrace restaurant', mk: 'Коктел на маса во ресторанот на терасата', sr: 'Koktel na stolu u restoranu na terasi', tr: 'Teras restoranında masada bir kokteyl', sq: 'Një koktej në tavolinë në restorantin e tarracës' },
    },
    tennisCourts: {
        path: 'img/activities/teniszaweb.webp',
        width: 1707,
        height: 2560,
        portrait: true,
        alt: { en: 'Tennis courts with the mountains behind', mk: 'Тениски терени со планините во позадина', sr: 'Teniski tereni sa planinama u pozadini', tr: 'Arkasında dağlar olan tenis kortları', sq: 'Fusha tenisi me malet pas' },
    },
    tennisRacket: {
        path: `${L}sport-tennis-racket.webp`,
        width: 1600,
        height: 2400,
        portrait: true,
        alt: { en: 'Tennis racket and ball on the court', mk: 'Тениски рекет и топче на теренот', sr: 'Teniski reket i loptica na terenu', tr: 'Kortta tenis raketi ve top', sq: 'Raketë dhe top tenisi në fushë' },
    },
    basketball: {
        path: `${L}sport-basketball.webp`,
        width: 1600,
        height: 2400,
        portrait: true,
        alt: { en: 'The hotel basketball court', mk: 'Кошаркарскиот терен на хотелот', sr: 'Košarkaški teren hotela', tr: 'Otelin basketbol sahası', sq: 'Fusha e basketbollit e hotelit' },
    },
    football: {
        path: `${L}sport-football.webp`,
        width: 1600,
        height: 2400,
        portrait: true,
        alt: { en: 'The hotel football pitch', mk: 'Фудбалското игралиште на хотелот', sr: 'Fudbalski teren hotela', tr: 'Otelin futbol sahası', sq: 'Fusha e futbollit e hotelit' },
    },
};

// photo(key, sizes) → { src, srcset, sizes, alt, width, height } ready for v-bind on an <img>
export function usePhotos() {
    const { ml } = useLocale();
    return (key, sizes = '100vw') => {
        const p = PHOTOS[key];
        if (!p) return {};
        const size = p.width ? { width: p.width, height: p.height } : dimensions(p.path) || {};
        return { ...img(p.path, sizes), ...size, alt: ml(p.alt) };
    };
}
