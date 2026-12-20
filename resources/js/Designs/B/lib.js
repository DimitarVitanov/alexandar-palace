// Design B helpers: shared texts (all 5 locales), navigation, room formatting.
// Use `useB()` in any design B component or page; see README.md.
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { effectivePrice } from '@/utils/roomPrice';

// '/assets/paradise/<path>' for theme paths; absolute URLs and root paths pass through
export const asset = (path) => {
    if (!path) return '';
    if (/^(https?:)?\/\//.test(path) || path.startsWith('/')) return path;
    return `/assets/paradise/${path}`;
};

export const LOCALES = [
    { code: 'en', short: 'EN', name: 'English' },
    { code: 'mk', short: 'MK', name: 'Македонски' },
    { code: 'sr', short: 'SR', name: 'Srpski' },
    { code: 'tr', short: 'TR', name: 'Türkçe' },
    { code: 'sq', short: 'SQ', name: 'Shqip' },
];

// 80 → "80", 80.5 → "80.50"
export const formatPrice = (value) => {
    const n = Number(value) || 0;
    return Number.isInteger(n) ? String(n) : n.toFixed(2);
};

export function useB() {
    const { t } = useI18n();
    const { locale, ml } = useLocale();
    const site = useSite();
    const page = usePage();
    const { onlineBooking, comingSoon } = useOnlineBooking();

    const siteName = computed(() => site.value.site_name || 'Alexandar Palace');

    // Texts used across the design (new copy, so every locale is given here)
    const s = computed(() => ({
        menu: ml({ en: 'Menu', mk: 'Мени', sr: 'Meni', tr: 'Menü', sq: 'Menu' }),
        close: ml({ en: 'Close', mk: 'Затвори', sr: 'Zatvori', tr: 'Kapat', sq: 'Mbyll' }),
        home: ml({ en: 'Home', mk: 'Почетна', sr: 'Početna', tr: 'Ana Sayfa', sq: 'Ballina' }),
        skip: ml({ en: 'Skip to content', mk: 'Прескокни до содржината', sr: 'Preskoči na sadržaj', tr: 'İçeriğe geç', sq: 'Kalo te përmbajtja' }),
        book: ml({ en: 'Book', mk: 'Резервирај', sr: 'Rezerviši', tr: 'Rezervasyon', sq: 'Rezervo' }),
        enquire: ml({ en: 'Enquire', mk: 'Барање', sr: 'Upit', tr: 'Bilgi Al', sq: 'Pyetni' }),
        bookStay: ml({ en: 'Book your stay', mk: 'Резервирајте престој', sr: 'Rezervišite boravak', tr: 'Konaklamanızı ayırtın', sq: 'Rezervoni qëndrimin' }),
        sendEnquiry: ml({ en: 'Send an enquiry', mk: 'Испратете барање', sr: 'Pošaljite upit', tr: 'Talep gönderin', sq: 'Dërgoni një kërkesë' }),
        bookRoom: ml({ en: 'Book this room', mk: 'Резервирајте ја собата', sr: 'Rezervišite ovu sobu', tr: 'Bu odayı ayırtın', sq: 'Rezervoni këtë dhomë' }),
        discover: ml({ en: 'Discover', mk: 'Откријте', sr: 'Otkrijte', tr: 'Keşfedin', sq: 'Zbuloni' }),
        viewAll: ml({ en: 'View all', mk: 'Види ги сите', sr: 'Pogledajte sve', tr: 'Tümünü görün', sq: 'Shikoni të gjitha' }),
        scroll: ml({ en: 'Scroll', mk: 'Надолу', sr: 'Dole', tr: 'Aşağı', sq: 'Poshtë' }),
        scrollLabel: ml({ en: 'Scroll to the next section', mk: 'Скролајте до следниот дел', sr: 'Pomerite do sledećeg dela', tr: 'Sonraki bölüme kaydırın', sq: 'Lëvizni te pjesa tjetër' }),
        prev: ml({ en: 'Previous', mk: 'Претходна', sr: 'Prethodna', tr: 'Önceki', sq: 'E mëparshme' }),
        next: ml({ en: 'Next', mk: 'Следна', sr: 'Sledeća', tr: 'Sonraki', sq: 'Tjetra' }),
        from: ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }),
        night: ml({ en: 'night', mk: 'ноќ', sr: 'noć', tr: 'gece', sq: 'natë' }),
        hotelSkopje: ml({ en: 'Hotel · Skopje', mk: 'Хотел · Скопје', sr: 'Hotel · Skoplje', tr: 'Otel · Üsküp', sq: 'Hotel · Shkup' }),
        address: t('contact.address'),
        phone: t('contact.phone'),
        email: t('contact.email_label'),
        reception: ml({ en: 'Reception', mk: 'Рецепција', sr: 'Recepcija', tr: 'Resepsiyon', sq: 'Recepsioni' }),
        reception247: ml({ en: 'Reception 24/7', mk: 'Рецепција 24/7', sr: 'Recepcija 24/7', tr: 'Resepsiyon 7/24', sq: 'Recepsioni 24/7' }),
        checkIn: ml({ en: 'Check-in', mk: 'Пријавување', sr: 'Prijava', tr: 'Giriş', sq: 'Check-in' }),
        checkOut: ml({ en: 'Check-out', mk: 'Одјавување', sr: 'Odjava', tr: 'Çıkış', sq: 'Check-out' }),
        parking: ml({ en: 'Parking', mk: 'Паркинг', sr: 'Parking', tr: 'Otopark', sq: 'Parkim' }),
        parkingValue: ml({ en: 'Free, private', mk: 'Бесплатен, приватен', sr: 'Besplatan, privatni', tr: 'Ücretsiz, özel', sq: 'Falas, privat' }),
        fromTime: (time) => ml({ en: `From ${time}`, mk: `Од ${time}`, sr: `Od ${time}`, tr: `${time} itibarıyla`, sq: `Nga ${time}` }),
        untilTime: (time) => ml({ en: `Until ${time}`, mk: `До ${time}`, sr: `Do ${time}`, tr: `${time}'e kadar`, sq: `Deri ${time}` }),
        follow: ml({ en: 'Follow', mk: 'Следете нè', sr: 'Pratite nas', tr: 'Takip edin', sq: 'Na ndiqni' }),
        languages: ml({ en: 'Language', mk: 'Јазик', sr: 'Jezik', tr: 'Dil', sq: 'Gjuha' }),
        directions: ml({ en: 'Get directions', mk: 'Насоки до хотелот', sr: 'Uputstva do hotela', tr: 'Yol tarifi alın', sq: 'Merrni udhëzimet' }),
        adults: ml({ en: 'Adults', mk: 'Возрасни', sr: 'Odrasli', tr: 'Yetişkinler', sq: 'Të rritur' }),
        children: ml({ en: 'Children', mk: 'Деца', sr: 'Deca', tr: 'Çocuklar', sq: 'Fëmijë' }),
        search: ml({ en: 'Check availability', mk: 'Проверете достапност', sr: 'Proverite dostupnost', tr: 'Müsaitliği kontrol edin', sq: 'Kontrolloni disponueshmërinë' }),
        call: ml({ en: 'Call', mk: 'Јавете се', sr: 'Pozovite', tr: 'Arayın', sq: 'Telefononi' }),
        newsletterThanks: ml({ en: 'Thank you. You are on the list.', mk: 'Ви благодариме. Успешно се претплативте.', sr: 'Hvala. Uspešno ste se pretplatili.', tr: 'Teşekkürler. Aboneliğiniz tamamlandı.', sq: 'Faleminderit. U regjistruat me sukses.' }),
        gallery: t('nav.gallery'),
        photo: ml({ en: 'Photo', mk: 'Фотографија', sr: 'Fotografija', tr: 'Fotoğraf', sq: 'Foto' }),
        openPhoto: ml({ en: 'Open photo', mk: 'Отвори ја фотографијата', sr: 'Otvori fotografiju', tr: 'Fotoğrafı aç', sq: 'Hap foton' }),
    }));

    // Main navigation (menu overlay + footer). `image` is the menu's background photo.
    const nav = computed(() => [
        { href: '/rooms', label: t('nav.rooms'), image: 'img/library/suite-presidential-lounge.webp' },
        { href: '/amenities', label: ml({ en: 'Spa & Wellness', mk: 'Спа и велнес', sr: 'Spa i velnes', tr: 'Spa ve Wellness', sq: 'Spa dhe mirëqenie' }), image: 'img/library/spa-pool-lights.webp' },
        { href: '/restaurant', label: ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restoranti' }), image: 'img/library/terrace-cocktail.webp', position: '50% 62%' },
        { href: '/tennis-restaurant', label: t('nav.tennis_restaurant'), image: 'img/activities/teniszaweb.webp', position: '50% 60%' },
        { href: '/congress-center', label: t('nav.congress'), image: 'img/library/congress-hall.webp' },
        { href: '/celebrations', label: t('nav.celebrations'), image: 'img/celebrations/celebrations-banner.webp' },
        { href: '/activities', label: t('nav.activities'), image: 'img/library/sport-tennis-racket.webp' },
        { href: '/gallery', label: t('nav.gallery'), image: 'img/library/spa-pool-wide.webp' },
        { href: '/about', label: t('nav.about'), image: 'img/about-us-modified.webp' },
        { href: '/contacts', label: t('nav.contact'), image: 'img/library/hotel-twilight.webp' },
    ]);

    // Where "Book" goes: the reservation form, or the contact page while online booking is off
    const bookHref = computed(() => (onlineBooking.value ? '/booking' : '/contacts'));
    const bookLabel = computed(() => (onlineBooking.value ? s.value.book : s.value.enquire));

    const isCurrent = (href) => {
        const path = (page.url || '/').split('?')[0];
        return href === '/' ? path === '/' : path === href || path.startsWith(`${href}/`);
    };

    // 1 guest / 2 guests in each language
    const guests = (n) => {
        const count = Number(n) || 0;
        const sr = count % 10 === 1 && count % 100 !== 11 ? 'gost' : [2, 3, 4].includes(count % 10) && ![12, 13, 14].includes(count % 100) ? 'gosta' : 'gostiju';
        return ml({
            en: `${count} ${count === 1 ? 'guest' : 'guests'}`,
            mk: `${count} ${count === 1 ? 'гостин' : 'гости'}`,
            sr: `${count} ${sr}`,
            tr: `${count} misafir`,
            sq: `${count} ${count === 1 ? 'mysafir' : 'mysafirë'}`,
        });
    };

    const price = (room) => formatPrice(effectivePrice(room));
    // "28 m² · 2 guests"
    const roomMeta = (room) => [room?.square_meters ? `${room.square_meters}\u00a0m²` : null, room?.max_guests ? guests(room.max_guests) : null].filter(Boolean).join(' · ');
    // Short description may be a plain string or a { en, mk, … } map
    const roomShort = (room) => {
        const d = room?.short_description;
        if (!d) return '';
        return typeof d === 'object' ? d[locale.value] || d.en || '' : d;
    };

    return { t, ml, locale, site, siteName, onlineBooking, comingSoon, s, nav, bookHref, bookLabel, isCurrent, guests, price, roomMeta, roomShort };
}
