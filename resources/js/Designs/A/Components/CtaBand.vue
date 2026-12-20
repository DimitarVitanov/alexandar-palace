<script setup>
// Navy call-to-action band framed by gold hairlines: label, serif title, a line and buttons.
//   <CtaBand label="Reservations" title="Need help choosing?" text="…">
//       <Button href="/contacts" variant="gold">…</Button>
//   </CtaBand>
defineProps({
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    as: { type: String, default: 'h2' },
});
</script>

<template>
    <section class="a-cta">
        <div class="a-container">
            <div class="a-cta__frame">
                <p v-if="label" class="a-label a-label--light a-label--ruled">{{ label }}</p>
                <component :is="as" class="a-cta__title">{{ title }}</component>
                <p v-if="text" class="a-cta__text">{{ text }}</p>
                <div v-if="$slots.default" class="a-cta__actions"><slot /></div>
            </div>
        </div>
    </section>
</template>
