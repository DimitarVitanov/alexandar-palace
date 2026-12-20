// Site navigation for Design A (header menu overlay, footer).
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';

export function useNav() {
    const { t } = useI18n();
    const { ml } = useLocale();

    // Large serif links in the menu overlay; `photo` is a key from lib/photos.js shown on hover
    const primary = computed(() => [
        { href: '/rooms', label: t('nav.rooms'), photo: 'presidentialLiving' },
        { href: '/restaurant', label: ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restoranti' }), photo: 'terrace' },
        { href: '/amenities', label: ml({ en: 'Spa & wellness', mk: 'Спа и велнес', sr: 'Spa i velnes', tr: 'Spa ve wellness', sq: 'Spa dhe mirëqenie' }), photo: 'spaLights' },
        { href: '/congress-center', label: t('nav.congress'), photo: 'congress' },
        { href: '/celebrations', label: t('nav.celebrations'), photo: 'banquet' },
        { href: '/activities', label: ml({ en: 'Sport & activities', mk: 'Спорт и активности', sr: 'Sport i aktivnosti', tr: 'Spor ve aktiviteler', sq: 'Sport dhe aktivitete' }), photo: 'tennisCourts' },
        { href: '/about', label: t('nav.about'), photo: 'twilight' },
    ]);

    const secondary = computed(() => [
        { href: '/', label: t('nav.home') },
        { href: '/tennis-restaurant', label: t('nav.tennis_restaurant') },
        { href: '/gallery', label: t('nav.gallery') },
        { href: '/news', label: t('nav.news') },
        { href: '/contacts', label: t('nav.contact') },
    ]);

    return { primary, secondary };
}
