// Short UI texts shared by Design A components and pages, in all five languages.
// Page-specific copy stays in the page (ml({ en, mk, sr, tr, sq })).
import { computed } from 'vue';
import { useLocale } from '@/composables/useLocale';

export const LOCALES = [
    { code: 'en', label: 'English', short: 'EN' },
    { code: 'mk', label: 'Македонски', short: 'МК' },
    { code: 'sr', label: 'Srpski', short: 'SR' },
    { code: 'tr', label: 'Türkçe', short: 'TR' },
    { code: 'sq', label: 'Shqip', short: 'SQ' },
];

export function useCopy() {
    const { ml } = useLocale();
    return computed(() => ({
        bookNow: ml({ en: 'Book now', mk: 'Резервирај', sr: 'Rezervišite', tr: 'Rezervasyon', sq: 'Rezervo tani' }),
        enquire: ml({ en: 'Enquire', mk: 'Резервации', sr: 'Upit', tr: 'Bilgi alın', sq: 'Kërkesë' }),
        sendEnquiry: ml({ en: 'Send an enquiry', mk: 'Испратете барање', sr: 'Pošaljite upit', tr: 'Talep gönderin', sq: 'Dërgoni kërkesë' }),
        callUs: ml({ en: 'Call us', mk: 'Јавете ни се', sr: 'Pozovite nas', tr: 'Bizi arayın', sq: 'Na telefononi' }),
        emailUs: ml({ en: 'Email us', mk: 'Пишете ни', sr: 'Pišite nam', tr: 'E-posta gönderin', sq: 'Na shkruani' }),
        reservations: ml({ en: 'Reservations', mk: 'Резервации', sr: 'Rezervacije', tr: 'Rezervasyon', sq: 'Rezervime' }),
        menu: ml({ en: 'Menu', mk: 'Мени', sr: 'Meni', tr: 'Menü', sq: 'Menu' }),
        close: ml({ en: 'Close', mk: 'Затвори', sr: 'Zatvori', tr: 'Kapat', sq: 'Mbyll' }),
        previous: ml({ en: 'Previous', mk: 'Претходна', sr: 'Prethodna', tr: 'Önceki', sq: 'E mëparshme' }),
        next: ml({ en: 'Next', mk: 'Следна', sr: 'Sledeća', tr: 'Sonraki', sq: 'Tjetra' }),
        language: ml({ en: 'Language', mk: 'Јазик', sr: 'Jezik', tr: 'Dil', sq: 'Gjuha' }),
        from: ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }),
        night: ml({ en: 'night', mk: 'ноќ', sr: 'noć', tr: 'gece', sq: 'natë' }),
        viewDetails: ml({ en: 'View details', mk: 'Детали', sr: 'Detalji', tr: 'Detaylar', sq: 'Detajet' }),
        discover: ml({ en: 'Discover', mk: 'Откријте', sr: 'Otkrijte', tr: 'Keşfedin', sq: 'Zbuloni' }),
        home: ml({ en: 'Home', mk: 'Дома', sr: 'Početna', tr: 'Ana sayfa', sq: 'Kreu' }),
        address: ml({ en: 'Address', mk: 'Адреса', sr: 'Adresa', tr: 'Adres', sq: 'Adresa' }),
        phone: ml({ en: 'Phone', mk: 'Телефон', sr: 'Telefon', tr: 'Telefon', sq: 'Telefoni' }),
        email: ml({ en: 'Email', mk: 'Е-пошта', sr: 'E-pošta', tr: 'E-posta', sq: 'Email' }),
        followUs: ml({ en: 'Follow us', mk: 'Следете нè', sr: 'Pratite nas', tr: 'Bizi takip edin', sq: 'Na ndiqni' }),
        checkIn: ml({ en: 'Check-in', mk: 'Пријавување', sr: 'Prijava', tr: 'Giriş', sq: 'Check-in' }),
        checkOut: ml({ en: 'Check-out', mk: 'Одјавување', sr: 'Odjava', tr: 'Çıkış', sq: 'Check-out' }),
        checkInFrom: ml({ en: 'from', mk: 'од', sr: 'od', tr: 'itibaren', sq: 'nga' }),
        checkOutUntil: ml({ en: 'until', mk: 'до', sr: 'do', tr: 'kadar', sq: 'deri në' }),
        directions: ml({ en: 'Get directions', mk: 'Насоки до хотелот', sr: 'Uputstva za dolazak', tr: 'Yol tarifi alın', sq: 'Merrni udhëzimet' }),
        contactUs: ml({ en: 'Contact us', mk: 'Контактирајте нè', sr: 'Kontaktirajte nas', tr: 'Bize ulaşın', sq: 'Na kontaktoni' }),
        reception247: ml({ en: 'Reception open 24/7', mk: 'Рецепцијата е отворена 24/7', sr: 'Recepcija radi 24/7', tr: 'Resepsiyon 7/24 açık', sq: 'Recepsioni i hapur 24/7' }),
    }));
}

// "1,500" in English, "1.500" elsewhere
export function formatNumber(value, locale) {
    return Number(value).toLocaleString(locale === 'en' ? 'en-GB' : 'de-DE');
}

// Dates without relying on the browser's locale data (Chrome lacks some, e.g. Macedonian).
// style 'short' → "Fri 12 Feb" / "пет 12 фев"; 'long' → "12 February 2027" / "12 февруари 2027"
const DATE_NAMES = {
    en: { d: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'], m: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'], M: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] },
    mk: { d: ['нед', 'пон', 'вто', 'сре', 'чет', 'пет', 'саб'], m: ['јан', 'фев', 'мар', 'апр', 'мај', 'јун', 'јул', 'авг', 'сеп', 'окт', 'ное', 'дек'], M: ['јануари', 'февруари', 'март', 'април', 'мај', 'јуни', 'јули', 'август', 'септември', 'октомври', 'ноември', 'декември'] },
    sr: { d: ['ned', 'pon', 'uto', 'sre', 'čet', 'pet', 'sub'], m: ['jan', 'feb', 'mar', 'apr', 'maj', 'jun', 'jul', 'avg', 'sep', 'okt', 'nov', 'dec'], M: ['januar', 'februar', 'mart', 'april', 'maj', 'jun', 'jul', 'avgust', 'septembar', 'oktobar', 'novembar', 'decembar'] },
    tr: { d: ['Paz', 'Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt'], m: ['Oca', 'Şub', 'Mar', 'Nis', 'May', 'Haz', 'Tem', 'Ağu', 'Eyl', 'Eki', 'Kas', 'Ara'], M: ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'] },
    sq: { d: ['Die', 'Hën', 'Mar', 'Mër', 'Enj', 'Pre', 'Sht'], m: ['jan', 'shk', 'mar', 'pri', 'maj', 'qer', 'korr', 'gush', 'sht', 'tet', 'nën', 'dhj'], M: ['janar', 'shkurt', 'mars', 'prill', 'maj', 'qershor', 'korrik', 'gusht', 'shtator', 'tetor', 'nëntor', 'dhjetor'] },
};
export function formatDate(value, locale, style = 'short') {
    if (!value) return '';
    const d = new Date(`${value}T00:00:00`);
    if (Number.isNaN(d.getTime())) return value;
    const n = DATE_NAMES[locale] || DATE_NAMES.en;
    if (style === 'long') return `${d.getDate()} ${n.M[d.getMonth()]} ${d.getFullYear()}`;
    return `${n.d[d.getDay()]} ${d.getDate()} ${n.m[d.getMonth()]}`;
}
