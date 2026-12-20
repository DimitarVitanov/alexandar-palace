<script setup>
// Home: full-height horizontal slider of the room types (photo, name, m² · guests, "From €").
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import Rail from './Rail.vue';
import Button from './Button.vue';
import RoomMeta from './RoomMeta.vue';
import { vReveal } from '../reveal';
import { useB } from '../lib';

defineProps({
    rooms: { type: Array, default: () => [] },
    label: { type: String, default: '' },
    title: { type: String, required: true },
});

const { s, price } = useB();
const img = (room) => responsiveImage(room.featured_image, '(min-width: 1280px) 56vw, (min-width: 768px) 62vw, 84vw');
</script>

<template>
    <section v-if="rooms.length" class="b-section b-roomslider" aria-labelledby="b-roomslider-title">
        <div class="b-container">
            <div v-reveal class="b-roomslider__head b-reveal">
                <div>
                    <p v-if="label" class="b-label">{{ label }}</p>
                    <h2 id="b-roomslider-title" class="b-h2">{{ title }}</h2>
                </div>
                <Button href="/rooms" variant="link">{{ s.viewAll }}</Button>
            </div>
        </div>
        <Rail :label="title">
            <li v-for="room in rooms" :key="room.id" class="b-slide">
                <Link :href="`/rooms/${room.slug}`" class="b-slide__link">
                    <img v-defer v-bind="img(room)" :alt="room.name" class="b-slide__img" width="1600" height="1067" loading="lazy" decoding="async">
                    <div class="b-slide__body">
                        <div>
                            <p class="b-label"><RoomMeta :room="room" /></p>
                            <h3 class="b-slide__name">{{ room.name }}</h3>
                            <p class="b-slide__price">{{ s.from }} <strong>€{{ price(room) }}</strong> / {{ s.night }}</p>
                        </div>
                        <span class="b-link b-slide__more" aria-hidden="true">{{ s.discover }}</span>
                    </div>
                </Link>
            </li>
        </Rail>
    </section>
</template>
