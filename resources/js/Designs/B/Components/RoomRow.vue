<script setup>
// Rooms list row: a half-bleed photo (64vw, touching the screen edge) beside the name, m² · guests,
// short text, price and actions. `flip` puts the photo on the right. Phones: photo full width, text below.
// Place it directly in a section (not inside .b-container).
import { Link } from '@inertiajs/vue3';
import Frame from './Frame.vue';
import Button from './Button.vue';
import RoomMeta from './RoomMeta.vue';
import { vReveal } from '../reveal';
import { useB } from '../lib';

defineProps({
    room: { type: Object, required: true },
    href: { type: String, required: true }, // room page
    bookHref: { type: String, default: '' }, // reservation (hidden when empty)
    flip: { type: Boolean, default: false },
});
const { s, roomShort, price } = useB();
</script>

<template>
    <article class="b-roomrow" :class="{ 'b-roomrow--flip': flip }">
        <Link :href="href" class="b-roomrow__media" tabindex="-1" aria-hidden="true">
            <Frame :src="room.featured_image" :alt="room.name" sizes="(min-width: 1024px) 64vw, 100vw" zoom reveal />
        </Link>
        <div v-reveal class="b-roomrow__body b-stagger">
            <p class="b-label"><RoomMeta :room="room" /></p>
            <h2 class="b-h2"><Link :href="href">{{ room.name }}</Link></h2>
            <span class="b-rule" aria-hidden="true"></span>
            <p v-if="roomShort(room)" class="b-text">{{ roomShort(room) }}</p>
            <p class="b-roomrow__price">{{ s.from }} <strong>€{{ price(room) }}</strong> / {{ s.night }}</p>
            <div class="b-actions">
                <Button :href="href">{{ s.discover }}</Button>
                <Button v-if="bookHref" :href="bookHref" variant="link" native>{{ s.book }}</Button>
            </div>
        </div>
    </article>
</template>
