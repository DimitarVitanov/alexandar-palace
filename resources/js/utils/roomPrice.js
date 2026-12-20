// Nightly rate a booking is actually charged. Mirrors
// App\Models\Room::getEffectivePricePerNightAttribute (keep them in sync).
export function effectivePrice(room) {
    const price = Number(room?.price_per_night) || 0;
    const discounted = room?.discounted_price == null ? null : Number(room.discounted_price);
    return discounted !== null && discounted > 0 && discounted < price ? discounted : price;
}
