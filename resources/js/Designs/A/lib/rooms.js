// Room helpers for Design A: prices, localized facts (size · guests · bed) and amenity icons.
import { useLocale } from '@/composables/useLocale';
import { effectivePrice } from '@/utils/roomPrice';

export { effectivePrice };

// 80 → "80", 82.5 → "82.50"
export function formatPrice(price) {
    const num = Number(price);
    return Number.isInteger(num) ? String(num) : num.toFixed(2);
}

const BEDS = {
    single: { en: 'Single bed', mk: 'Единечен кревет', sr: 'Krevet za jednu osobu', tr: 'Tek kişilik yatak', sq: 'Shtrat teke' },
    double: { en: 'Double bed', mk: 'Брачен кревет', sr: 'Bračni krevet', tr: 'Çift kişilik yatak', sq: 'Shtrat dopio' },
    twin: { en: 'Twin beds', mk: 'Два одделни кревети', sr: 'Dva odvojena kreveta', tr: 'İki ayrı yatak', sq: 'Dy shtretër të veçantë' },
    king: { en: 'King-size bed', mk: 'Кинг сајз кревет', sr: 'King size krevet', tr: 'King size yatak', sq: 'Shtrat king-size' },
    queen: { en: 'Queen-size bed', mk: 'Квин сајз кревет', sr: 'Queen size krevet', tr: 'Queen size yatak', sq: 'Shtrat queen-size' },
};

// Amenity keys used by the rooms admin → Design A icon name + label
export const AMENITIES = {
    wifi: { icon: 'wifi', label: { en: 'Wi-Fi internet', mk: 'Wi-Fi интернет', sr: 'Wi-Fi internet', tr: 'Wi-Fi internet', sq: 'Internet Wi-Fi' } },
    lan: { icon: 'lan', label: { en: 'LAN connection', mk: 'LAN конекција', sr: 'LAN konekcija', tr: 'LAN bağlantısı', sq: 'Lidhje LAN' } },
    parking: { icon: 'parking', label: { en: 'Free parking', mk: 'Бесплатен паркинг', sr: 'Besplatan parking', tr: 'Ücretsiz otopark', sq: 'Parking falas' } },
    'smart-tv': { icon: 'tv', label: { en: 'Smart TV', mk: 'Smart TV', sr: 'Smart TV', tr: 'Akıllı TV', sq: 'TV Smart' } },
    'mini-bar': { icon: 'minibar', label: { en: 'Mini bar', mk: 'Мини бар', sr: 'Mini bar', tr: 'Mini bar', sq: 'Mini bar' } },
    telephone: { icon: 'phone', label: { en: 'Telephone', mk: 'Телефон', sr: 'Telefon', tr: 'Telefon', sq: 'Telefon' } },
    spa: { icon: 'spa', label: { en: 'Spa access', mk: 'Пристап до спа', sr: 'Pristup spa centru', tr: 'Spa erişimi', sq: 'Qasje në spa' } },
    pool: { icon: 'pool', label: { en: 'Swimming pool', mk: 'Базен', sr: 'Bazen', tr: 'Yüzme havuzu', sq: 'Pishinë' } },
    laundry: { icon: 'laundry', label: { en: 'Laundry service', mk: 'Перење алишта', sr: 'Pranje veša', tr: 'Çamaşır hizmeti', sq: 'Shërbim lavanderie' } },
    fitness: { icon: 'fitness', label: { en: 'Fitness center', mk: 'Фитнес центар', sr: 'Fitnes centar', tr: 'Fitness merkezi', sq: 'Qendër fitnesi' } },
    'turkish-bath': { icon: 'steam', label: { en: 'Turkish bath', mk: 'Турска бања', sr: 'Tursko kupatilo', tr: 'Türk hamamı', sq: 'Banjë turke' } },
    'swedish-sauna': { icon: 'steam', label: { en: 'Swedish sauna', mk: 'Шведска сауна', sr: 'Švedska sauna', tr: 'İsveç saunası', sq: 'Saunë suedeze' } },
    'infrared-sauna': { icon: 'steam', label: { en: 'Infrared sauna', mk: 'Инфрацрвена сауна', sr: 'Infracrvena sauna', tr: 'Kızılötesi sauna', sq: 'Saunë me rreze infra të kuqe' } },
    'steam-room': { icon: 'steam', label: { en: 'Steam room', mk: 'Парна соба', sr: 'Parno kupatilo', tr: 'Buhar odası', sq: 'Dhomë me avull' } },
    massage: { icon: 'massage', label: { en: 'Massage', mk: 'Масажа', sr: 'Masaža', tr: 'Masaj', sq: 'Masazh' } },
    'dry-cleaning': { icon: 'laundry', label: { en: 'Dry cleaning', mk: 'Хемиско чистење', sr: 'Hemijsko čišćenje', tr: 'Kuru temizleme', sq: 'Pastrim kimik' } },
    jacuzzi: { icon: 'bath', label: { en: 'Jacuzzi', mk: 'Џакузи', sr: 'Džakuzi', tr: 'Jakuzi', sq: 'Xhakuzi' } },
    'vip-service': { icon: 'vip', label: { en: 'VIP service', mk: 'ВИП услуга', sr: 'VIP usluga', tr: 'VIP hizmet', sq: 'Shërbim VIP' } },
    'airport-transfer': { icon: 'car', label: { en: 'Airport transfer', mk: 'Аеродромски трансфер', sr: 'Transfer sa aerodroma', tr: 'Havalimanı transferi', sq: 'Transfertë nga aeroporti' } },
    'private-dining': { icon: 'dining', label: { en: 'Private dining', mk: 'Приватна трпезарија', sr: 'Privatna trpezarija', tr: 'Özel yemek', sq: 'Darkë private' } },
};

export function useRoomText() {
    const { ml, locale } = useLocale();

    const guests = (n) => {
        const count = Number(n) || 0;
        switch (locale.value) {
            case 'mk': return `${count} ${count === 1 ? 'гостин' : 'гости'}`;
            case 'sr': return `${count} ${count === 1 ? 'gost' : count < 5 ? 'gosta' : 'gostiju'}`;
            case 'tr': return `${count} misafir`;
            case 'sq': return `${count} ${count === 1 ? 'mysafir' : 'mysafirë'}`;
            default: return `${count} ${count === 1 ? 'guest' : 'guests'}`;
        }
    };

    const bed = (room) => {
        const raw = (room?.bed_type || '').trim();
        const known = BEDS[raw.toLowerCase()];
        return known ? ml(known) : raw;
    };

    const size = (room) => (room?.square_meters ? `${room.square_meters} m²` : '');

    const isSuite = (room) => /suite|apartman/i.test(`${room?.slug || ''} ${room?.name || ''}`);

    const kind = (room) => (isSuite(room)
        ? ml({ en: 'Suite', mk: 'Апартман', sr: 'Apartman', tr: 'Süit', sq: 'Suitë' })
        : ml({ en: 'Room', mk: 'Соба', sr: 'Soba', tr: 'Oda', sq: 'Dhomë' }));

    // "22 m² · 1 guest · Single bed"
    const facts = (room) => [size(room), room?.max_guests ? guests(room.max_guests) : '', bed(room)].filter(Boolean);

    const price = (room) => formatPrice(effectivePrice(room));

    const amenity = (key) => {
        const a = AMENITIES[key];
        return a ? { key, icon: a.icon, label: ml(a.label) } : { key, icon: 'check', label: key };
    };

    // Short description may be a plain string or a { en, mk, … } object
    const short = (room) => {
        const d = room?.short_description;
        if (!d) return '';
        return typeof d === 'object' ? (d[locale.value] || d.en || '') : d;
    };

    return { guests, bed, size, isSuite, kind, facts, price, amenity, short };
}
