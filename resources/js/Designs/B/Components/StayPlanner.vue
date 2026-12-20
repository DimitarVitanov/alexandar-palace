<script setup>
// Availability search (only when online booking is on): dates + guests → /rooms?check_in=…
// (the same query the classic home search sends). Native date inputs, no date library.
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import Field from './Field.vue';
import Stepper from './Stepper.vue';
import Button from './Button.vue';
import { useB } from '../lib';

const props = defineProps({
    checkIn: { type: String, default: '' },
    checkOut: { type: String, default: '' },
    adults: { type: Number, default: 1 },
    children: { type: Number, default: 0 },
    idPrefix: { type: String, default: 'plan' },
});

const { s } = useB();
const iso = (d) => new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
const today = iso(new Date());
const inDate = ref(props.checkIn);
const outDate = ref(props.checkOut);
const adultsCount = ref(props.adults || 1);
const childrenCount = ref(props.children || 0);
const minOut = computed(() => {
    if (!inDate.value) return today;
    const d = new Date(`${inDate.value}T00:00:00`);
    d.setDate(d.getDate() + 1);
    return iso(d);
});
const onIn = () => {
    if (outDate.value && outDate.value < minOut.value) outDate.value = minOut.value;
};

const submit = () => {
    const query = { adults: adultsCount.value, children: childrenCount.value };
    if (inDate.value && outDate.value) Object.assign(query, { check_in: inDate.value, check_out: outDate.value });
    router.get('/rooms', query);
};
</script>

<template>
    <form class="b-planner" @submit.prevent="submit">
        <Field :id="`${idPrefix}-in`" :label="s.checkIn">
            <input :id="`${idPrefix}-in`" v-model="inDate" type="date" class="b-input" :min="today" @change="onIn">
        </Field>
        <Field :id="`${idPrefix}-out`" :label="s.checkOut">
            <input :id="`${idPrefix}-out`" v-model="outDate" type="date" class="b-input" :min="minOut">
        </Field>
        <Stepper :id="`${idPrefix}-adults`" v-model="adultsCount" :min="1" :max="10" :label="s.adults" />
        <Stepper :id="`${idPrefix}-children`" v-model="childrenCount" :min="0" :max="10" :label="s.children" />
        <Button type="submit" variant="sand">{{ s.search }}</Button>
    </form>
</template>
