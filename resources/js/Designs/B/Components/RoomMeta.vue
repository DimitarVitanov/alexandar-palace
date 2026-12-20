<script setup>
// "28 m² · 2 guests" for a room. Keeps "m²" lowercase inside uppercase labels.
import { useB } from '../lib';

defineProps({ room: { type: Object, required: true } });
const { guests } = useB();
</script>

<template>
    <span><template v-if="room.square_meters">{{ room.square_meters }}&nbsp;<span class="b-unit">m²</span><template v-if="room.max_guests"> · </template></template><template v-if="room.max_guests">{{ guests(room.max_guests) }}</template></span>
</template>
