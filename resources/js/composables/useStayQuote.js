// Price of a stay for the admin booking forms, as the server charges it: nights that have
// their own price (Admin -> Room prices) are included.
//
//   const quote = useStayQuote(() => ({ roomId, checkIn, checkOut, roomsCount }));
//   quote.value -> { nights, rooms_count, total_price, rate_min, rate_max, nightly_rates } | null
import { ref, watch } from 'vue';

export function useStayQuote(stay) {
    const quote = ref(null);
    let request = 0;

    const load = async () => {
        const { roomId, checkIn, checkOut, roomsCount } = stay();
        const current = ++request;

        if (!roomId || !checkIn || !checkOut || checkOut <= checkIn) {
            quote.value = null;
            return;
        }

        try {
            const params = new URLSearchParams({ check_in: checkIn, check_out: checkOut, rooms_count: Math.max(1, Number(roomsCount) || 1) });
            const response = await fetch(`/admin/bookings/quote/${roomId}?${params}`, { headers: { Accept: 'application/json' } });
            const data = response.ok ? await response.json() : null;

            // A newer request has started: ignore this answer
            if (current === request) quote.value = data;
        } catch {
            if (current === request) quote.value = null;
        }
    };

    watch(() => JSON.stringify(stay()), load, { immediate: true });

    return quote;
}
