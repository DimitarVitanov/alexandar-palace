<script setup>
// Large room card: 4:3 photo (zooms on hover), name, "22 m² · 2 guests · Double bed",
// "From €100 / night" and a View details link with a gold underline. The whole card is
// clickable (stretched link on the title).
//   <RoomCard :room="room" sizes="(min-width: 1024px) 33vw, 85vw" />
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { img } from '../lib/media';
import { useRoomText } from '../lib/rooms';
import { useCopy } from '../lib/copy';
import Icon from './Icon.vue';

const props = defineProps({
    room: { type: Object, required: true },
    href: { type: String, default: '' },
    sizes: { type: String, default: '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 85vw' },
    as: { type: String, default: 'h3' },
});

const r = useRoomText();
const copy = useCopy();
const link = computed(() => props.href || `/rooms/${props.room.slug}`);
const image = computed(() => img(props.room.featured_image, props.sizes));
</script>

<template>
    <article class="a-room-card">
        <div class="a-room-card__media a-zoom">
            <img v-defer v-bind="image" :alt="room.name" width="1200" height="900" loading="lazy" decoding="async">
            <span class="a-room-card__kind">{{ r.kind(room) }}</span>
        </div>
        <div class="a-room-card__body">
            <component :is="as" class="a-room-card__title">
                <Link :href="link" class="a-stretched">{{ room.name }}</Link>
            </component>
            <p class="a-room-card__facts">
                <template v-for="(fact, i) in r.facts(room)" :key="i"><span v-if="i" class="a-dot" aria-hidden="true">·</span>{{ fact }}</template>
            </p>
            <div class="a-room-card__foot">
                <p class="a-price"><span class="a-price__from">{{ copy.from }}</span> <strong>€{{ r.price(room) }}</strong> <span class="a-price__unit">/ {{ copy.night }}</span></p>
                <span class="a-link-arrow" aria-hidden="true">{{ copy.viewDetails }} <Icon name="arrow-right" :size="16" :stroke="1.3" /></span>
            </div>
        </div>
    </article>
</template>
