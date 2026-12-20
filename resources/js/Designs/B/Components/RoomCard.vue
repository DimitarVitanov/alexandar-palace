<script setup>
// Dark room card: photo, name, size · guests and the price (only when the room has one).
// Use inside a Rail or a grid.
//   <RoomCard :room="room" :index="i + 1" />
//   <RoomCard :room="room" :index="2" :href="`/rooms/${room.slug}?${query}`" sizes="(min-width: 1024px) 30vw, 80vw" />
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { useB } from '../composables/useB';

const props = defineProps({
    room: { type: Object, required: true },
    index: { type: Number, default: 1 },
    href: { type: String, default: null },
    sizes: { type: String, default: '(min-width: 1024px) 30vw, 80vw' },
    tag: { type: String, default: 'h3' },
});

const { L, roomPrice, roomSpecs } = useB();
const price = computed(() => roomPrice(props.room));
const image = computed(() => responsiveImage(props.room.featured_image, props.sizes));
</script>

<template>
    <Link :href="href || `/rooms/${room.slug}`" class="b-room">
        <div class="b-room__media">
            <img v-defer loading="lazy" decoding="async" v-bind="image" :alt="room.name" width="600" height="660">
        </div>
        <div class="b-room__body">
            <component :is="tag" class="b-room__name">{{ room.name }}</component>
            <p class="b-room__specs">
                <template v-for="(spec, i) in roomSpecs(room).slice(0, 2)" :key="spec.icon"><span v-if="i" aria-hidden="true"> · </span><span class="b-sr">{{ spec.label }}: </span>{{ spec.text }}</template>
            </p>
            <p v-if="price" class="b-room__price">{{ L.from }} {{ price }} <span>{{ L.perNight }}</span></p>
        </div>
    </Link>
</template>
