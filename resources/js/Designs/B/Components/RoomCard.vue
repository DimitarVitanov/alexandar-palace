<script setup>
// Dark room card: photo with "01" index + sun price chip (only when the room has a price),
// name, mono specs (m² · guests · bed) and a details link. Use inside a Rail or a grid.
//   <RoomCard :room="room" :index="i + 1" />
//   <RoomCard :room="room" :index="2" :href="`/rooms/${room.slug}?${query}`" sizes="(min-width: 1024px) 30vw, 80vw" />
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { useB, pad } from '../composables/useB';
import Icon from './Icon.vue';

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
            <div class="b-room__chips">
                <span class="b-chip b-chip--glass">{{ pad(index) }}</span>
                <span v-if="price" class="b-chip b-chip--sun">{{ L.from }} {{ price }}</span>
            </div>
        </div>
        <div class="b-room__body">
            <component :is="tag" class="b-room__name">{{ room.name }}</component>
            <ul class="b-room__specs b-label">
                <li v-for="spec in roomSpecs(room)" :key="spec.icon"><Icon :name="spec.icon" /><span class="b-sr">{{ spec.label }}: </span>{{ spec.text }}</li>
            </ul>
            <div class="b-room__foot">
                <span v-if="price" class="b-label b-muted">{{ price }} {{ L.perNight }}</span>
                <span v-else></span>
                <span class="b-more">{{ L.details }} <Icon name="arrow-right" class="b-more__icon" /></span>
            </div>
        </div>
    </Link>
</template>
