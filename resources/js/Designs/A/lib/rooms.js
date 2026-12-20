// Room data helpers: labels for the values stored on rooms (bed type, view, amenities),
// prices and the spec line shown on cards ("28 m² · Double bed · 2 guests").
import { effectivePrice } from '@/utils/roomPrice';
import { formatPrice } from './format';

const BEDS = {
    single: { en: 'Single bed', mk: 'Единечен кревет', sr: 'Singl krevet', tr: 'Tek kişilik yatak', sq: 'Shtrat tek' },
    double: { en: 'Double bed', mk: 'Брачен кревет', sr: 'Bračni krevet', tr: 'Çift kişilik yatak', sq: 'Shtrat dopio' },
    twin: { en: 'Twin beds', mk: 'Два одделни кревети', sr: 'Dva odvojena kreveta', tr: 'İki ayrı yatak', sq: 'Dy shtretër të veçantë' },
    king: { en: 'King bed', mk: 'Кинг кревет', sr: 'King krevet', tr: 'King yatak', sq: 'Shtrat king' },
    queen: { en: 'Queen bed', mk: 'Квин кревет', sr: 'Queen krevet', tr: 'Queen yatak', sq: 'Shtrat queen' },
};

const VIEWS = {
    'city/garden': { en: 'City & garden view', mk: 'Поглед кон градот и градината', sr: 'Pogled na grad i baštu', tr: 'Şehir ve bahçe manzarası', sq: 'Pamje nga qyteti dhe kopshti' },
    'city view': { en: 'City view', mk: 'Поглед кон градот', sr: 'Pogled na grad', tr: 'Şehir manzarası', sq: 'Pamje nga qyteti' },
    'city panorama': { en: 'City panorama', mk: 'Панорама на градот', sr: 'Panorama grada', tr: 'Şehir panoraması', sq: 'Panoramë e qytetit' },
    'panoramic city view': { en: 'Panoramic city view', mk: 'Панорамски поглед кон градот', sr: 'Panoramski pogled na grad', tr: 'Panoramik şehir manzarası', sq: 'Pamje panoramike e qytetit' },
};

// Same labels as the classic room page
const AMENITIES = {
    wifi: { en: 'Wi-Fi Internet', mk: 'Wi-Fi Интернет', sr: 'Wi-Fi Internet', tr: 'Wi-Fi İnternet', sq: 'Internet Wi-Fi' },
    lan: { en: 'LAN Connection', mk: 'LAN Конекција', sr: 'LAN Konekcija', tr: 'LAN Bağlantısı', sq: 'Lidhje LAN' },
    parking: { en: 'Free Parking', mk: 'Бесплатен Паркинг', sr: 'Besplatan Parking', tr: 'Ücretsiz Otopark', sq: 'Parking Falas' },
    'smart-tv': { en: 'Smart TV', mk: 'Smart TV', sr: 'Smart TV', tr: 'Akıllı TV', sq: 'TV Smart' },
    'mini-bar': { en: 'Mini Bar', mk: 'Мини Бар', sr: 'Mini Bar', tr: 'Mini Bar', sq: 'Mini Bar' },
    telephone: { en: 'Telephone', mk: 'Телефон', sr: 'Telefon', tr: 'Telefon', sq: 'Telefon' },
    spa: { en: 'Spa Access', mk: 'Пристап до Спа', sr: 'Pristup Spa Centru', tr: 'Spa Erişimi', sq: 'Qasje në Spa' },
    pool: { en: 'Swimming Pool', mk: 'Базен', sr: 'Bazen', tr: 'Yüzme Havuzu', sq: 'Pishinë' },
    laundry: { en: 'Laundry Service', mk: 'Перење', sr: 'Usluga Pranja Veša', tr: 'Çamaşır Hizmeti', sq: 'Shërbim Larje Rrobash' },
    fitness: { en: 'Fitness Center', mk: 'Фитнес Центар', sr: 'Fitnes Centar', tr: 'Fitness Merkezi', sq: 'Qendër Fitnesi' },
    'turkish-bath': { en: 'Turkish Bath', mk: 'Турско Бањо', sr: 'Tursko Kupatilo', tr: 'Türk Hamamı', sq: 'Banjë Turke' },
    'swedish-sauna': { en: 'Swedish Sauna', mk: 'Шведска Сауна', sr: 'Švedska Sauna', tr: 'İsveç Saunası', sq: 'Saunë Suedeze' },
    'infrared-sauna': { en: 'Infrared Sauna', mk: 'Инфрацрвена Сауна', sr: 'Infracrvena Sauna', tr: 'Kızılötesi Sauna', sq: 'Saunë Infra të Kuqe' },
    'steam-room': { en: 'Steam Room', mk: 'Парна Соба', sr: 'Parno Kupatilo', tr: 'Buhar Odası', sq: 'Dhomë Avulli' },
    massage: { en: 'Massage Services', mk: 'Масажа', sr: 'Usluge Masaže', tr: 'Masaj Hizmetleri', sq: 'Shërbime Masazhi' },
    'dry-cleaning': { en: 'Dry Cleaning', mk: 'Хемиско Чистење', sr: 'Hemijsko Čišćenje', tr: 'Kuru Temizleme', sq: 'Pastrim Kimik' },
    jacuzzi: { en: 'Jacuzzi', mk: 'Џакузи', sr: 'Džakuzi', tr: 'Jakuzi', sq: 'Jakuzi' },
    'vip-service': { en: 'VIP Service', mk: 'ВИП Услуга', sr: 'VIP Usluga', tr: 'VIP Hizmet', sq: 'Shërbim VIP' },
    'airport-transfer': { en: 'Airport Transfer', mk: 'Аеродромски Трансфер', sr: 'Transfer sa Aerodroma', tr: 'Havalimanı Transferi', sq: 'Transferi nga Aeroporti' },
    'private-dining': { en: 'Private Dining', mk: 'Приватна Трпезарија', sr: 'Privatna Trpezarija', tr: 'Özel Yemek', sq: 'Darkim Privat' },
};

const key = (value) => String(value || '').trim().toLowerCase();

export const bedLabel = (bed, ml) => (BEDS[key(bed)] ? ml(BEDS[key(bed)]) : bed || '');
export const viewLabel = (view, ml) => (VIEWS[key(view)] ? ml(VIEWS[key(view)]) : view || '');
export const amenityLabel = (amenity, ml) => (AMENITIES[amenity] ? ml(AMENITIES[amenity]) : amenity);

export const guestsLabel = (count, ml) => {
    const n = Number(count);
    if (n === 1) return ml({ en: '1 guest', mk: '1 гостин', sr: '1 gost', tr: '1 misafir', sq: '1 mysafir' });
    return ml({ en: `${n} guests`, mk: `${n} гости`, sr: n < 5 ? `${n} gosta` : `${n} gostiju`, tr: `${n} misafir`, sq: `${n} mysafirë` });
};

// ["28 m²", "Double bed", "2 guests"] — only what the room data has
export const roomSpecs = (room, ml) => [
    room?.square_meters ? `${room.square_meters} m²` : null,
    room?.bed_type ? bedLabel(room.bed_type, ml) : null,
    room?.max_guests ? guestsLabel(room.max_guests, ml) : null,
].filter(Boolean);

export const hasPrice = (room) => effectivePrice(room) > 0;

// "From €80 / night" (the classic wording), or '' when the room has no price
export const fromPrice = (room, ml) => {
    if (!hasPrice(room)) return '';
    const p = formatPrice(effectivePrice(room));
    return ml({ en: `From €${p} / night`, mk: `Од €${p} / ноќ`, sr: `Od €${p} / noć`, tr: `Gecelik €${p}'dan itibaren`, sq: `Nga €${p} / natë` });
};

// Short description may be a string or a per-locale object
export const shortDescription = (room, locale) => {
    const d = room?.short_description;
    if (!d) return '';
    return typeof d === 'object' ? d[locale] || d.en || '' : d;
};
