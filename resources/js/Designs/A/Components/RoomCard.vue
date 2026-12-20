<script setup>
// Room card: 4:5 photo, serif name, spec line (m² · bed · guests), "From €X / night" when the
// room has a price, and one text link (stretched over the whole card). The photo shares a
// view-transition-name with the room page hero, so the card morphs into it.
//
// <RoomCard :room="room" />            props: room, href (default /rooms/<slug>), headingLevel ('h3'),
//                                      sizes, index (shows "01" above the name when set)
import { computed } from 'vue';
import { useLocale } from '@/composables/useLocale';
import ALink from './ALink.vue';
import Icon from './Icon.vue';
import ImageFrame from './ImageFrame.vue';
import { fromPrice, roomSpecs } from '../lib/rooms';
import { warmImage } from '../lib/media';
import { indexLabel } from '../lib/format';
import { S } from '../lib/strings';

const props = defineProps({
    room: { type: Object, required: true },
    href: { type: String, default: '' },
    headingLevel: { type: String, default: 'h3' },
    sizes: { type: String, default: '(min-width: 900px) 30vw, 80vw' },
    index: { type: Number, default: 0 },
    reveal: { type: [String, Boolean], default: 'clip' },
});

const { ml } = useLocale();
const link = computed(() => props.href || `/rooms/${props.room.slug}`);
const specs = computed(() => roomSpecs(props.room, ml));
const price = computed(() => fromPrice(props.room, ml));
const warm = () => warmImage(props.room.featured_image, '100vw');
</script>

<template>
    <article class="a-room-card">
        <ImageFrame
            class="a-room-card__media"
            :src="room.featured_image"
            :alt="room.name"
            ratio="4/5"
            :sizes="sizes"
            :reveal="reveal"
            :vt="room.slug ? `room-${room.slug}` : ''"
        />
        <div class="a-room-card__body">
            <p v-if="index" class="a-index">{{ indexLabel(index) }}</p>
            <component :is="headingLevel" class="a-room-card__name">{{ room.name }}</component>
            <ul v-if="specs.length" class="a-specs a-label">
                <li v-for="spec in specs" :key="spec">{{ spec }}</li>
            </ul>
            <p v-if="price" class="a-room-card__price">{{ price }}</p>
            <ALink :href="link" class="a-link a-room-card__link" prefetch view-transition @pointerenter="warm" @focus="warm">
                <span>{{ ml(S.discoverRoom) }}<span class="a-sr"> — {{ room.name }}</span></span>
                <Icon name="arrow" />
            </ALink>
        </div>
    </article>
</template>
