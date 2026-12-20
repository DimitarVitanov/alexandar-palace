// Design B · photos for CMS records (gallery items, news, generic pages) and dates.
//
// The original theme shipped demo files (flat grey placeholders). Some CMS rows still point to them,
// so `isPlaceholder()` filters them out and pages fall back to the hotel's photo library (`LIBRARY`).
//   import { isPlaceholder, realPhoto, libraryPhotos, fallbackPhoto, formatDate } from '../media';

// Demo files: img/restaurant/slides/*, banner_bg*, and the theme's numbered *.jpg stand-ins
const PLACEHOLDER = new RegExp(
    [
        'banner_bg',
        '(^|/)img/(restaurant/slides|slides|slides_kenburns|flex_slides|restaurant/large)/',
        '(^|/)img/gallery/\\d+\\.jpg$',
        '(^|/)img/rooms/(\\d+|\\d+_b|opt_\\d+)\\.jpg$',
        '(^|/)img/restaurant/(\\d+|banner_2)\\.jpg$',
        '(^|/)img/(blog-\\d+|blog_in|hero_blog|hero_home_\\d+|hero_hotel|home_\\d+|home_about_\\d+|local_amenities_\\d+|parallax_bg|modal_img|testimonial_\\d+|avatar\\d*|about_1)\\.jpg$',
    ].join('|'),
    'i',
);

export const isPlaceholder = (path) => !path || typeof path !== 'string' || PLACEHOLDER.test(path.split('?')[0]);
export const realPhoto = (path) => (isPlaceholder(path) ? '' : path);

const L = (en, mk, sr, tr, sq) => ({ en, mk, sr, tr, sq });

// The hotel's photo library, in a varied order (good as an "all photos" sequence).
// w/h: original size (portrait photos get tall tiles). cat: gallery category key.
export const LIBRARY = [
    { src: 'img/library/hotel-twilight.webp', w: 1535, h: 1024, cat: 'Hotel', alt: L('The hotel lit at twilight', 'Хотелот осветлен во самрак', 'Hotel osvetljen u sumrak', 'Alacakaranlıkta ışıklandırılmış otel', 'Hoteli i ndriçuar në muzg') },
    { src: 'img/library/suite-presidential-living.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Living room of the Presidential Suite', 'Дневна соба во Претседателскиот апартман', 'Dnevna soba Predsedničkog apartmana', 'Başkanlık Süiti oturma odası', 'Dhoma e ndenjes e Suitës Presidenciale') },
    { src: 'img/library/sport-tennis-racket.webp', w: 1600, h: 2400, cat: 'Sport', alt: L('Tennis racket and ball on the court', 'Тениски рекет и топче на теренот', 'Teniski reket i loptica na terenu', 'Kortta tenis raketi ve topu', 'Raketë dhe top tenisi në fushë') },
    { src: 'img/library/spa-pool-cascade.webp', w: 2400, h: 1600, cat: 'Spa', alt: L('Indoor pool with a water cascade', 'Затворен базен со водопад', 'Zatvoreni bazen sa kaskadom', 'Şelaleli kapalı havuz', 'Pishinë e mbyllur me ujëvarë') },
    { src: 'img/celebrations/celebrations-banner.webp', w: 1536, h: 1024, cat: 'Events', alt: L('Banquet hall set for a wedding', 'Банкетна сала подготвена за свадба', 'Banket sala postavljena za venčanje', 'Düğün için hazırlanmış balo salonu', 'Salla e banketeve e shtruar për dasmë') },
    { src: 'img/library/bedroom-window.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Bedroom with a tufted headboard by the window', 'Спална соба со тапациран узглавник до прозорецот', 'Spavaća soba sa tapaciranim uzglavljem pored prozora', 'Pencere kenarında kapitoneli yatak başlığı olan yatak odası', 'Dhomë gjumi me kokë shtrati të kapitonuar pranë dritares') },
    { src: 'img/library/spa-loungers.webp', w: 2400, h: 1350, cat: 'Spa', alt: L('Wooden loungers in the spa', 'Дрвени лежалки во спа центарот', 'Drvene ležaljke u spa centru', 'Spa\'da ahşap şezlonglar', 'Shezlongë druri në spa') },
    { src: 'img/library/suite-presidential-lounge.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Lounge of the Presidential Suite', 'Салон во Претседателскиот апартман', 'Salon Predsedničkog apartmana', 'Başkanlık Süiti salonu', 'Salloni i Suitës Presidenciale') },
    { src: 'img/library/terrace-cocktail.webp', w: 1536, h: 2048, cat: 'Restaurant', alt: L('A cocktail on the terrace restaurant table', 'Коктел на маса во ресторанот со тераса', 'Koktel na stolu restorana sa terasom', 'Teras restoranında masada bir kokteyl', 'Një koktej në tryezën e restorantit me tarracë') },
    { src: 'img/library/congress-hall.webp', w: 1586, h: 992, cat: 'Events', alt: L('Congress hall set with rows of chairs', 'Конгресна сала со редови столици', 'Kongresna sala sa redovima stolica', 'Sıra sıra sandalyelerle kongre salonu', 'Salla e kongreseve me rreshta karrigesh') },
    { src: 'img/library/spa-pool-wide.webp', w: 2400, h: 1600, cat: 'Spa', alt: L('The indoor pool seen across the water', 'Затворениот базен', 'Zatvoreni bazen', 'Kapalı havuz', 'Pishina e mbyllur') },
    { src: 'img/library/suite-presidential-salon.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Salon with a chandelier in the Presidential Suite', 'Салон со лустер во Претседателскиот апартман', 'Salon sa lusterom u Predsedničkom apartmanu', 'Başkanlık Süiti\'nde avizeli salon', 'Sallon me llambadar në Suitën Presidenciale') },
    { src: 'img/library/sport-basketball.webp', w: 1600, h: 2400, cat: 'Sport', alt: L('Basketball court in the hotel grounds', 'Кошаркарско игралиште во кругот на хотелот', 'Košarkaški teren u krugu hotela', 'Otel arazisinde basketbol sahası', 'Fushë basketbolli në oborrin e hotelit') },
    { src: 'img/library/bedroom-light.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Bright bedroom with sheer curtains', 'Светла спална соба со тенки завеси', 'Svetla spavaća soba sa tankim zavesama', 'Tül perdeli aydınlık yatak odası', 'Dhomë gjumi e ndritshme me perde të holla') },
    { src: 'img/library/spa-relax.webp', w: 2400, h: 1600, cat: 'Spa', alt: L('Mosaic loungers beside the indoor pool', 'Мозаични лежалки покрај затворениот базен', 'Mozaične ležaljke pored zatvorenog bazena', 'Kapalı havuzun yanında mozaik şezlonglar', 'Shezlongë mozaiku pranë pishinës së mbyllur') },
    { src: 'img/about-us-modified.webp', w: 1672, h: 941, cat: 'Hotel', alt: L('The hotel by day, with the mountains behind', 'Хотелот преку ден, со планините во позадина', 'Hotel danju, sa planinama u pozadini', 'Gündüz otel ve arkasında dağlar', 'Hoteli gjatë ditës, me malet pas') },
    { src: 'img/library/suite-executive-lounge.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Leather sofas in the Executive Suite', 'Кожни гарнитури во Извршниот апартман', 'Kožne garniture u Izvršnom apartmanu', 'Executive Süit\'te deri koltuklar', 'Divanë lëkure në Suitën Ekzekutive') },
    { src: 'img/library/sport-football.webp', w: 1600, h: 2400, cat: 'Sport', alt: L('Football pitch with the hotel behind', 'Фудбалски терен со хотелот во позадина', 'Fudbalski teren sa hotelom u pozadini', 'Arkasında otel olan futbol sahası', 'Fushë futbolli me hotelin pas') },
    { src: 'img/library/suite-presidential-study.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Study in the Presidential Suite', 'Работна соба во Претседателскиот апартман', 'Radna soba u Predsedničkom apartmanu', 'Başkanlık Süiti\'nde çalışma odası', 'Dhoma e punës në Suitën Presidenciale') },
    { src: 'img/library/spa-pool-lights.webp', w: 2400, h: 1600, cat: 'Spa', alt: L('The indoor pool under warm wall lights', 'Затворениот базен под топли ѕидни светла', 'Zatvoreni bazen pod toplim zidnim svetlima', 'Sıcak duvar ışıkları altında kapalı havuz', 'Pishina e mbyllur nën dritat e ngrohta të murit') },
    { src: 'img/library/bedroom-headboard-detail.webp', w: 1600, h: 2400, cat: 'Rooms', alt: L('Tufted headboard and pendant lamps', 'Тапациран узглавник и висечки ламби', 'Tapacirano uzglavlje i viseće lampe', 'Kapitoneli yatak başlığı ve sarkıt lambalar', 'Kokë shtrati e kapitonuar dhe llamba të varura') },
    { src: 'img/library/twin-room.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Twin room with two beds', 'Соба со два одделни кревети', 'Soba sa dva odvojena kreveta', 'İki yataklı oda', 'Dhomë me dy shtretër') },
    { src: 'img/library/suite-presidential-office.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Desk and armchairs in the Presidential Suite', 'Работна маса и фотелји во Претседателскиот апартман', 'Radni sto i fotelje u Predsedničkom apartmanu', 'Başkanlık Süiti\'nde çalışma masası ve koltuklar', 'Tavolinë pune dhe kolltukë në Suitën Presidenciale') },
    { src: 'img/library/bedroom-lamp.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Bedroom with a reading lamp', 'Спална соба со ноќна ламба', 'Spavaća soba sa noćnom lampom', 'Okuma lambalı yatak odası', 'Dhomë gjumi me llambë nate') },
    { src: 'img/library/suite-presidential-vanity.webp', w: 2400, h: 1600, cat: 'Rooms', alt: L('Vanity with a round mirror in the Presidential Suite', 'Тоалетна масичка со тркалезно огледало во Претседателскиот апартман', 'Toaletni sto sa okruglim ogledalom u Predsedničkom apartmanu', 'Başkanlık Süiti\'nde yuvarlak aynalı makyaj masası', 'Tavolinë tualeti me pasqyrë të rrumbullakët në Suitën Presidenciale') },
];

// LIBRARY with the alt text in the current language: libraryPhotos(ml)
export const libraryPhotos = (ml) => LIBRARY.map((p) => ({ ...p, alt: ml(p.alt) }));

// A library photo for a record without a real one (stable per record id / index)
const FALLBACKS = [
    'img/library/suite-presidential-salon.webp',
    'img/library/spa-pool-lights.webp',
    'img/library/congress-hall.webp',
    'img/library/bedroom-window.webp',
    'img/library/terrace-cocktail.webp',
    'img/library/suite-executive-lounge.webp',
    'img/library/spa-loungers.webp',
    'img/library/hotel-twilight.webp',
];
export const fallbackPhoto = (seed = 0) => FALLBACKS[Math.abs(Number(seed) || 0) % FALLBACKS.length];
export const photoOr = (path, seed = 0) => realPhoto(path) || fallbackPhoto(seed);

// "11 December 2024" / "11 декември 2024" in the hotel's time zone (so a date never slips a day).
// Month names are spelled out here: browsers often ship without Macedonian or Albanian date data.
const MONTHS = {
    en: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
    mk: ['јануари', 'февруари', 'март', 'април', 'мај', 'јуни', 'јули', 'август', 'септември', 'октомври', 'ноември', 'декември'],
    sr: ['januar', 'februar', 'mart', 'april', 'maj', 'jun', 'jul', 'avgust', 'septembar', 'oktobar', 'novembar', 'decembar'],
    tr: ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'],
    sq: ['janar', 'shkurt', 'mars', 'prill', 'maj', 'qershor', 'korrik', 'gusht', 'shtator', 'tetor', 'nëntor', 'dhjetor'],
};
export const formatDate = (value, locale = 'en') => {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return String(value);
    let d = date.getDate();
    let m = date.getMonth();
    let y = date.getFullYear();
    try {
        const parts = Object.fromEntries(new Intl.DateTimeFormat('en-GB', { day: 'numeric', month: 'numeric', year: 'numeric', timeZone: 'Europe/Skopje' })
            .formatToParts(date).map((part) => [part.type, part.value]));
        d = Number(parts.day);
        m = Number(parts.month) - 1;
        y = Number(parts.year);
    } catch {
        // keep the browser's local date
    }
    const month = (MONTHS[locale] || MONTHS.en)[m];
    return locale === 'sr' ? `${d}. ${month} ${y}.` : `${d} ${month} ${y}`;
};
export const isoDate = (value) => {
    const date = new Date(value);
    return Number.isNaN(date.getTime()) ? undefined : date.toISOString().slice(0, 10);
};

// CMS text that may be a plain string or a { en, mk, … } map
export const localized = (value, locale = 'en') => {
    if (value && typeof value === 'object') return value[locale] || value.en || Object.values(value).find(Boolean) || '';
    return value || '';
};
