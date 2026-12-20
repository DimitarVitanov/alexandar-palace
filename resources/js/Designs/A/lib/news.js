// News helpers for Design A (News/Index, News/Show, NewsCard).
//   const n = useNews();
//   n.photo(post)      → image path: the post's own photo, or a library photo when it is a placeholder
//   n.category(post)   → localized category label ("Event" → "Настан")
//   n.date(post)       → "24 December 2024" / "24 декември 2024"
import { useLocale } from '@/composables/useLocale';
import { PHOTOS } from './photos';
import { isUsablePhoto, cmsPhoto } from './placeholders';
import { formatDate } from './copy';

// News categories are stored as plain English words
const CATEGORIES = {
    news: { en: 'News', mk: 'Новости', sr: 'Vesti', tr: 'Haberler', sq: 'Lajme' },
    event: { en: 'Event', mk: 'Настан', sr: 'Događaj', tr: 'Etkinlik', sq: 'Event' },
    events: { en: 'Events', mk: 'Настани', sr: 'Događaji', tr: 'Etkinlikler', sq: 'Evente' },
    travel: { en: 'Travel', mk: 'Патување', sr: 'Putovanja', tr: 'Seyahat', sq: 'Udhëtime' },
    restaurant: { en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restorant' },
    offers: { en: 'Offers', mk: 'Понуди', sr: 'Ponude', tr: 'Teklifler', sq: 'Oferta' },
    offer: { en: 'Offer', mk: 'Понуда', sr: 'Ponuda', tr: 'Teklif', sq: 'Ofertë' },
    spa: { en: 'Spa', mk: 'Спа', sr: 'Spa', tr: 'Spa', sq: 'Spa' },
    sport: { en: 'Sport', mk: 'Спорт', sr: 'Sport', tr: 'Spor', sq: 'Sport' },
    congress: { en: 'Congress', mk: 'Конгреси', sr: 'Kongresi', tr: 'Kongre', sq: 'Kongrese' },
    celebrations: { en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' },
};

// Library photo for a post whose own image is a placeholder (by category, else by id)
const BY_CATEGORY = { restaurant: 'terrace', event: 'banquet', events: 'banquet', celebrations: 'banquet', travel: 'exteriorDay', spa: 'spaLights', sport: 'tennisCourts', congress: 'congress' };
const ROTATION = ['twilight', 'presidentialLounge', 'spaRelax', 'executiveLounge', 'bedroomWindow', 'presidentialSalon'];

export function useNews() {
    const { ml, locale } = useLocale();
    const key = (post) => String(post?.category || '').trim().toLowerCase();
    return {
        hasOwnPhoto: (post) => isUsablePhoto(post?.featured_image),
        photo: (post) => cmsPhoto(post?.featured_image, BY_CATEGORY[key(post)] || ROTATION[(Number(post?.id) || 0) % ROTATION.length]),
        photoAlt: (post) => {
            if (isUsablePhoto(post?.featured_image)) return post?.title || '';
            const fallback = BY_CATEGORY[key(post)] || ROTATION[(Number(post?.id) || 0) % ROTATION.length];
            return ml(PHOTOS[fallback]?.alt) || post?.title || '';
        },
        category: (post) => (CATEGORIES[key(post)] ? ml(CATEGORIES[key(post)]) : post?.category || ''),
        date: (post) => (post?.published_at ? formatDate(String(post.published_at).slice(0, 10), locale.value, 'long') : ''),
        isoDate: (post) => (post?.published_at ? String(post.published_at).slice(0, 10) : ''),
    };
}
