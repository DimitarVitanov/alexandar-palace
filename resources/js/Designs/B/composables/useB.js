// Design B helpers shared by the layout, components and pages:
// common labels (all 5 locales), navigation, room formatting and booking links.
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { effectivePrice } from '@/utils/roomPrice';

export const LOCALES = [
    { code: 'en', name: 'English' },
    { code: 'mk', name: 'Македонски' },
    { code: 'sr', name: 'Srpski' },
    { code: 'tr', name: 'Türkçe' },
    { code: 'sq', name: 'Shqip' },
];

// Room amenity keys → labels (texts from classic Rooms/Show.vue)
export const AMENITIES = {
    'wifi': { en: 'Wi-Fi Internet', mk: 'Wi-Fi Интернет', sr: 'Wi-Fi Internet', tr: 'Wi-Fi İnternet', sq: 'Internet Wi-Fi' },
    'lan': { en: 'LAN Connection', mk: 'LAN Конекција', sr: 'LAN Konekcija', tr: 'LAN Bağlantısı', sq: 'Lidhje LAN' },
    'parking': { en: 'Free Parking', mk: 'Бесплатен Паркинг', sr: 'Besplatan Parking', tr: 'Ücretsiz Otopark', sq: 'Parking Falas' },
    'smart-tv': { en: 'Smart TV', mk: 'Smart TV', sr: 'Smart TV', tr: 'Akıllı TV', sq: 'TV Smart' },
    'mini-bar': { en: 'Mini Bar', mk: 'Мини Бар', sr: 'Mini Bar', tr: 'Mini Bar', sq: 'Mini Bar' },
    'telephone': { en: 'Telephone', mk: 'Телефон', sr: 'Telefon', tr: 'Telefon', sq: 'Telefon' },
    'spa': { en: 'Spa Access', mk: 'Пристап до Спа', sr: 'Pristup Spa Centru', tr: 'Spa Erişimi', sq: 'Qasje në Spa' },
    'pool': { en: 'Swimming Pool', mk: 'Базен', sr: 'Bazen', tr: 'Yüzme Havuzu', sq: 'Pishinë' },
    'laundry': { en: 'Laundry Service', mk: 'Перење', sr: 'Usluga Pranja Veša', tr: 'Çamaşır Hizmeti', sq: 'Shërbim Larje Rrobash' },
    'fitness': { en: 'Fitness Center', mk: 'Фитнес Центар', sr: 'Fitnes Centar', tr: 'Fitness Merkezi', sq: 'Qendër Fitnesi' },
    'turkish-bath': { en: 'Turkish Bath', mk: 'Турско Бањо', sr: 'Tursko Kupatilo', tr: 'Türk Hamamı', sq: 'Banjë Turke' },
    'swedish-sauna': { en: 'Swedish Sauna', mk: 'Шведска Сауна', sr: 'Švedska Sauna', tr: 'İsveç Saunası', sq: 'Saunë Suedeze' },
    'infrared-sauna': { en: 'Infrared Sauna', mk: 'Инфрацрвена Сауна', sr: 'Infracrvena Sauna', tr: 'Kızılötesi Sauna', sq: 'Saunë Infra të Kuqe' },
    'steam-room': { en: 'Steam Room', mk: 'Парна Соба', sr: 'Parno Kupatilo', tr: 'Buhar Odası', sq: 'Dhomë Avulli' },
    'massage': { en: 'Massage Services', mk: 'Масажа', sr: 'Usluge Masaže', tr: 'Masaj Hizmetleri', sq: 'Shërbime Masazhi' },
    'dry-cleaning': { en: 'Dry Cleaning', mk: 'Хемиско Чистење', sr: 'Hemijsko Čišćenje', tr: 'Kuru Temizleme', sq: 'Pastrim Kimik' },
    'jacuzzi': { en: 'Jacuzzi', mk: 'Џакузи', sr: 'Džakuzi', tr: 'Jakuzi', sq: 'Jakuzi' },
    'vip-service': { en: 'VIP Service', mk: 'ВИП Услуга', sr: 'VIP Usluga', tr: 'VIP Hizmet', sq: 'Shërbim VIP' },
    'airport-transfer': { en: 'Airport Transfer', mk: 'Аеродромски Трансфер', sr: 'Transfer sa Aerodroma', tr: 'Havalimanı Transferi', sq: 'Transferi nga Aeroporti' },
    'private-dining': { en: 'Private Dining', mk: 'Приватна Трпезарија', sr: 'Privatna Trpezarija', tr: 'Özel Yemek', sq: 'Darkim Privat' },
};

// Two-digit index: 1 → "01"
export const pad = (n) => String(n).padStart(2, '0');

// Theme asset URL (public/assets/paradise)
export const asset = (path) => (path ? `/assets/paradise/${String(path).replace(/^\/?assets\/paradise\//, '').replace(/^\//, '')}` : '');

// Strip tags but keep <br> as a line break marker ("\n")
export const plain = (html) => String(html || '').replace(/<br\s*\/?>/gi, '\n').replace(/<[^>]+>/g, '').replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').trim();

// Longest word of a text (characters): display type uses it to cap its size, so a long word
// ("ИСПЛАНИРАЈТЕ") never breaks or overflows on a phone
export const longestWord = (text, min = 6) => Math.max(min, ...plain(text).split(/\s+/).map((w) => w.length));

export const formatPrice = (price) => {
    const num = Number(price);
    return Number.isInteger(num) ? String(num) : num.toFixed(2);
};

export function useB() {
    const page = usePage();
    const { t } = useI18n();
    const { locale, ml } = useLocale();
    const site = useSite();
    const { onlineBooking, comingSoon } = useOnlineBooking();

    // Labels added by design B (everything else comes from t() keys / CMS)
    const L = computed(() => ({
        menu: ml({ en: 'Menu', mk: 'Мени', sr: 'Meni', tr: 'Menü', sq: 'Menu' }),
        close: ml({ en: 'Close', mk: 'Затвори', sr: 'Zatvori', tr: 'Kapat', sq: 'Mbyll' }),
        book: ml({ en: 'Book', mk: 'Резервирај', sr: 'Rezerviši', tr: 'Rezervasyon', sq: 'Rezervo' }),
        bookNow: t('nav.book_now'),
        call: ml({ en: 'Call', mk: 'Јавете се', sr: 'Pozovite', tr: 'Arayın', sq: 'Telefononi' }),
        enquire: ml({ en: 'Enquire', mk: 'Прашајте', sr: 'Upit', tr: 'Bilgi Alın', sq: 'Pyetni' }),
        skip: ml({ en: 'Skip to content', mk: 'Прескокни до содржината', sr: 'Preskoči na sadržaj', tr: 'İçeriğe geç', sq: 'Kalo te përmbajtja' }),
        language: ml({ en: 'Language', mk: 'Јазик', sr: 'Jezik', tr: 'Dil', sq: 'Gjuha' }),
        follow: ml({ en: 'Follow Us', mk: 'Следете нè', sr: 'Pratite nas', tr: 'Bizi Takip Edin', sq: 'Na Ndiqni' }),
        city: ml({ en: 'Skopje', mk: 'Скопје', sr: 'Skoplje', tr: 'Üsküp', sq: 'Shkup' }),
        localTime: ml({ en: 'Local time', mk: 'Локално време', sr: 'Lokalno vreme', tr: 'Yerel saat', sq: 'Ora lokale' }),
        scroll: ml({ en: 'Scroll', mk: 'Скролај', sr: 'Skrolujte', tr: 'Kaydırın', sq: 'Lëvizni' }),
        reception: ml({ en: 'Reception', mk: 'Рецепција', sr: 'Recepcija', tr: 'Resepsiyon', sq: 'Recepsioni' }),
        from: ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }),
        night: ml({ en: 'night', mk: 'ноќ', sr: 'noć', tr: 'gece', sq: 'natë' }),
        perNight: ml({ en: '/ night', mk: '/ ноќ', sr: '/ noć', tr: '/ gece', sq: '/ natë' }),
        guests: ml({ en: 'Guests', mk: 'Гости', sr: 'Gosti', tr: 'Misafirler', sq: 'Mysafirë' }),
        guest: ml({ en: 'guest', mk: 'гост', sr: 'gost', tr: 'misafir', sq: 'mysafir' }),
        guestsLower: ml({ en: 'guests', mk: 'гости', sr: 'gosti', tr: 'misafir', sq: 'mysafirë' }),
        size: ml({ en: 'Size', mk: 'Површина', sr: 'Veličina', tr: 'Boyut', sq: 'Madhësia' }),
        bed: ml({ en: 'Bed', mk: 'Кревет', sr: 'Krevet', tr: 'Yatak', sq: 'Shtrat' }),
        view: ml({ en: 'View', mk: 'Поглед', sr: 'Pogled', tr: 'Manzara', sq: 'Pamja' }),
        bedrooms: ml({ en: 'Bedrooms', mk: 'Спални', sr: 'Spavaće sobe', tr: 'Yatak Odası', sq: 'Dhoma gjumi' }),
        bathrooms: ml({ en: 'Bathrooms', mk: 'Бањи', sr: 'Kupatila', tr: 'Banyo', sq: 'Banjo' }),
        details: ml({ en: 'Details', mk: 'Детали', sr: 'Detalji', tr: 'Detaylar', sq: 'Detaje' }),
        readMore: t('home.read_more'),
        previous: ml({ en: 'Previous', mk: 'Претходно', sr: 'Prethodno', tr: 'Önceki', sq: 'Para' }),
        next: ml({ en: 'Next', mk: 'Следно', sr: 'Sledeće', tr: 'Sonraki', sq: 'Tjetër' }),
        backToTop: ml({ en: 'Back to top', mk: 'Назад горе', sr: 'Nazad na vrh', tr: 'Başa dön', sq: 'Kthehu lart' }),
        dates: ml({ en: 'Dates', mk: 'Датуми', sr: 'Datumi', tr: 'Tarihler', sq: 'Datat' }),
        addDates: ml({ en: 'Add dates', mk: 'Изберете датуми', sr: 'Izaberite datume', tr: 'Tarih seçin', sq: 'Zgjidhni datat' }),
        done: ml({ en: 'Done', mk: 'Готово', sr: 'Gotovo', tr: 'Tamam', sq: 'Gati' }),
        increase: ml({ en: 'Increase', mk: 'Зголеми', sr: 'Povećaj', tr: 'Artır', sq: 'Rrit' }),
        decrease: ml({ en: 'Decrease', mk: 'Намали', sr: 'Smanji', tr: 'Azalt', sq: 'Ul' }),
        explore: t('footer.explore'),
        openGallery: ml({ en: 'Open gallery', mk: 'Отвори галерија', sr: 'Otvori galeriju', tr: 'Galeriyi aç', sq: 'Hap galerinë' }),
        photo: ml({ en: 'Photo', mk: 'Фотографија', sr: 'Fotografija', tr: 'Fotoğraf', sq: 'Foto' }),
        quickLinks: ml({ en: 'Quick links', mk: 'Брзи врски', sr: 'Brze veze', tr: 'Hızlı bağlantılar', sq: 'Lidhje të shpejta' }),
        photos: ml({ en: 'photos', mk: 'фотографии', sr: 'fotografija', tr: 'fotoğraf', sq: 'foto' }),
        checkIn: ml({ en: 'Check-in', mk: 'Пријавување', sr: 'Prijava', tr: 'Giriş', sq: 'Check-in' }),
        checkOut: ml({ en: 'Check-out', mk: 'Одјавување', sr: 'Odjava', tr: 'Çıkış', sq: 'Check-out' }),
        address: t('contact.address'),
        directions: ml({ en: 'Get directions', mk: 'Насоки до хотелот', sr: 'Uputstva do hotela', tr: 'Yol tarifi al', sq: 'Merrni udhëzime' }),
        subscribed: ml({ en: 'Successfully subscribed!', mk: 'Успешно се претплативте!', sr: 'Uspešno ste se pretplatili!', tr: 'Başarıyla abone oldunuz!', sq: 'U regjistruat me sukses!' }),
    }));

    const nav = computed(() => [
        { label: t('nav.home'), href: '/', image: 'img/library/hotel-twilight.webp' },
        { label: t('nav.about'), href: '/about', image: 'img/library/suite-presidential-lounge.webp' },
        { label: t('nav.rooms'), href: '/rooms', image: 'img/library/bedroom-lamp.webp' },
        { label: t('nav.restaurant'), href: '/restaurant', image: 'img/restaurant/restaurant_hero.webp' },
        { label: t('nav.tennis_restaurant'), href: '/tennis-restaurant', image: 'img/library/terrace-cocktail.webp' },
        { label: t('nav.congress'), href: '/congress-center', image: 'img/library/congress-hall.webp' },
        { label: t('nav.celebrations'), href: '/celebrations', image: 'img/celebrations/celebrations-banner.webp' },
        { label: t('nav.activities'), href: '/activities', image: 'img/activities/teniszaweb.webp' },
        { label: t('home.activities_spa'), href: '/amenities', image: 'img/library/spa-pool-cascade.webp' },
        { label: t('nav.gallery'), href: '/gallery', image: 'img/library/suite-presidential-salon.webp' },
        { label: t('nav.contact'), href: '/contacts', image: 'img/about-us-modified.webp' },
    ]);

    // Current path (without query) for aria-current
    const path = computed(() => (page.url || '/').split('?')[0].split('#')[0] || '/');
    const isCurrent = (href) => (href === '/' ? path.value === '/' : path.value === href || path.value.startsWith(`${href}/`));

    // Primary call-to-action: online booking, or an enquiry while it is off
    const bookCta = computed(() => (onlineBooking.value
        ? { href: '/booking', label: t('nav.book_now'), short: L.value.book }
        : { href: '/contacts', label: L.value.enquire, short: L.value.enquire }));

    // Room helpers
    const roomPrice = (room) => {
        const price = effectivePrice(room);
        return price > 0 ? `€${formatPrice(price)}` : '';
    };
    const roomSpecs = (room) => {
        const specs = [];
        if (room?.square_meters) specs.push({ icon: 'area', text: `${room.square_meters} m²`, label: L.value.size });
        if (room?.max_guests) specs.push({ icon: 'guests', text: `${room.max_guests} ${room.max_guests === 1 ? L.value.guest : L.value.guestsLower}`, label: L.value.guests });
        if (room?.bed_type) specs.push({ icon: 'bed', text: room.bed_type, label: L.value.bed });
        return specs;
    };

    const amenityLabel = (key) => (AMENITIES[key] ? ml(AMENITIES[key]) : String(key).replace(/-/g, ' '));

    return { t, ml, locale, site, page, onlineBooking, comingSoon, L, nav, path, isCurrent, bookCta, roomPrice, roomSpecs, amenityLabel };
}
