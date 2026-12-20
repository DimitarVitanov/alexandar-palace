<script setup>
// Dates + guests → /rooms?check_in=…&check_out=…&adults=…&children=… (the same search the classic
// home hero form runs; Rooms/Index filters by capacity and availability).
//
// <StaySearch layout="row" />   layout: 'row' (one line from 1100px) | 'stack' (sheet, sidebar)
// Props: initial ({ check_in, check_out, adults, children }), idPrefix (unique ids per instance).
import { reactive, watch } from 'vue';
import { useLocale } from '@/composables/useLocale';
import DateField from './DateField.vue';
import Stepper from './Stepper.vue';
import Icon from './Icon.vue';
import { addDays, todayISO } from '../lib/format';
import { visit } from '../lib/links';
import { S } from '../lib/strings';

const props = defineProps({
    layout: { type: String, default: 'row' },
    idPrefix: { type: String, default: 'stay' },
    initial: { type: Object, default: () => ({}) },
});
const emit = defineEmits(['submit']);

const { ml } = useLocale();

const stay = reactive({
    checkIn: props.initial.check_in || '',
    checkOut: props.initial.check_out || '',
    adults: Math.max(1, Number(props.initial.adults) || 1),
    children: Math.max(0, Number(props.initial.children) || 0),
});

// Departure always after arrival
watch(() => stay.checkIn, (value) => {
    if (value && (!stay.checkOut || stay.checkOut <= value)) stay.checkOut = addDays(value, 1);
});

const submit = () => {
    const params = new URLSearchParams();
    if (stay.checkIn && stay.checkOut) {
        params.set('check_in', stay.checkIn);
        params.set('check_out', stay.checkOut);
    }
    params.set('adults', stay.adults);
    params.set('children', stay.children);
    emit('submit');
    visit(`/rooms?${params.toString()}`);
};
</script>

<template>
    <form class="a-stay" :class="`a-stay--${layout}`" role="search" :aria-label="ml(S.checkAvailability)" @submit.prevent="submit">
        <DateField :id="`${idPrefix}-in`" v-model="stay.checkIn" :label="ml(S.arrival)" :min="todayISO()" />
        <DateField :id="`${idPrefix}-out`" v-model="stay.checkOut" :label="ml(S.departure)" :min="stay.checkIn ? addDays(stay.checkIn, 1) : addDays(todayISO(), 1)" />
        <Stepper :id="`${idPrefix}-adults`" v-model="stay.adults" :label="ml(S.adults)" :min="1" :max="10" />
        <Stepper :id="`${idPrefix}-children`" v-model="stay.children" :label="ml(S.children)" :min="0" :max="10" />
        <div class="a-stay__submit">
            <button type="submit" class="a-btn a-btn--solid a-btn--block">
                {{ ml(S.checkAvailability) }}
                <Icon name="arrow" />
            </button>
        </div>
    </form>
</template>
