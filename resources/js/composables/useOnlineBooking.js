import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

/**
 * Whether online room reservations are open (config/booking.php, ONLINE_BOOKING),
 * plus the "coming soon" texts shown in place of the booking forms while they are not.
 */
export function useOnlineBooking() {
    const page = usePage();
    const { ml } = useLocale();

    const onlineBooking = computed(() => Boolean(page.props.onlineBooking));

    const comingSoon = computed(() => ({
        title: ml({ en: 'Online reservations coming soon', mk: 'Онлајн резервации наскоро', sr: 'Online rezervacije uskoro', tr: 'Online rezervasyon çok yakında', sq: 'Rezervimet online së shpejti' }),
        text: ml({ en: 'Until then, call us or send us an email and our team will arrange your stay.', mk: 'Дотогаш, јавете ни се или пишете ни и нашиот тим ќе го организира вашиот престој.', sr: 'Do tada nas pozovite ili nam pišite i naš tim će organizovati vaš boravak.', tr: 'O zamana kadar bizi arayın veya e-posta gönderin, ekibimiz konaklamanızı ayarlasın.', sq: 'Deri atëherë, na telefononi ose na shkruani dhe ekipi ynë do ta organizojë qëndrimin tuaj.' }),
        contact: ml({ en: 'Contact Us', mk: 'Контактирајте нè', sr: 'Kontaktirajte nas', tr: 'Bize Ulaşın', sq: 'Na Kontaktoni' }),
        phoneLabel: ml({ en: 'Info and Bookings', mk: 'Информации и резервации', sr: 'Informacije i rezervacije', tr: 'Bilgi ve Rezervasyon', sq: 'Informacione dhe Rezervime' }),
    }));

    return { onlineBooking, comingSoon };
}
