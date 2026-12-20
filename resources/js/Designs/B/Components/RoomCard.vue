<script setup>
// Portrait room card (related rooms, short lists): photo 4:5, m² · guests, name, "From €".
import { Link } from '@inertiajs/vue3';
import Frame from './Frame.vue';
import RoomMeta from './RoomMeta.vue';
import { useB } from '../lib';

defineProps({
    room: { type: Object, required: true },
    level: { type: Number, default: 3 },
});
const { s, price } = useB();
</script>

<template>
    <Link :href="`/rooms/${room.slug}`" class="b-roomcard">
        <Frame :src="room.featured_image" :alt="room.name" sizes="(min-width: 768px) 32vw, 100vw" position="50% 50%" />
        <div class="b-roomcard__body">
            <p class="b-label"><RoomMeta :room="room" /></p>
            <component :is="`h${level}`" class="b-roomcard__name">{{ room.name }}</component>
            <p class="b-meta">{{ s.from }} €{{ price(room) }} / {{ s.night }}</p>
        </div>
    </Link>
</template>
