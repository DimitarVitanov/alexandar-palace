<script setup>
// Vue version of the theme's jQuery "nice-select" dropdown: same markup and
// CSS classes (styles live in vendors.min.css), without jQuery, plus keyboard
// and screen-reader support.
import { computed, onBeforeUnmount, ref, watch } from 'vue';

const props = defineProps({
    modelValue: { type: [String, Number], default: '' },
    // [{ value, label, disabled? }]
    options: { type: Array, required: true },
    placeholder: { type: String, default: '' },
    labelledby: { type: String, default: undefined },
    wide: { type: Boolean, default: true },
});
const emit = defineEmits(['update:modelValue', 'change']);

const root = ref(null);
const open = ref(false);
const focused = ref(-1);

const selectedIndex = computed(() => props.options.findIndex((o) => String(o.value) === String(props.modelValue)));
const current = computed(() => props.options[selectedIndex.value]?.label ?? props.placeholder);

const close = () => {
    open.value = false;
};
const onDocumentClick = (e) => {
    if (root.value && !root.value.contains(e.target)) close();
};
watch(open, (isOpen) => {
    if (isOpen) {
        focused.value = selectedIndex.value >= 0 ? selectedIndex.value : 0;
        document.addEventListener('click', onDocumentClick);
    } else {
        document.removeEventListener('click', onDocumentClick);
    }
});
onBeforeUnmount(() => document.removeEventListener('click', onDocumentClick));

const choose = (index) => {
    const option = props.options[index];
    if (!option || option.disabled) return;
    emit('update:modelValue', option.value);
    emit('change', option.value);
    close();
    root.value?.focus();
};

const move = (step) => {
    const count = props.options.length;
    if (!count) return;
    let i = focused.value;
    for (let n = 0; n < count; n++) {
        i = (i + step + count) % count;
        if (!props.options[i].disabled) break;
    }
    focused.value = i;
};

const onKeydown = (e) => {
    switch (e.key) {
        case 'Enter':
        case ' ':
            e.preventDefault();
            open.value ? choose(focused.value) : (open.value = true);
            break;
        case 'ArrowDown':
            e.preventDefault();
            open.value ? move(1) : (open.value = true);
            break;
        case 'ArrowUp':
            e.preventDefault();
            open.value ? move(-1) : (open.value = true);
            break;
        case 'Escape':
        case 'Tab':
            close();
            break;
    }
};
</script>

<template>
    <div
        ref="root"
        class="nice-select"
        :class="{ open, wide }"
        tabindex="0"
        role="combobox"
        aria-haspopup="listbox"
        :aria-expanded="open ? 'true' : 'false'"
        :aria-labelledby="labelledby"
        @click="open = !open"
        @keydown="onKeydown"
    >
        <span class="current">{{ current }}</span>
        <ul class="list" role="listbox">
            <li
                v-for="(option, i) in options"
                :key="option.value"
                class="option"
                role="option"
                :aria-selected="i === selectedIndex ? 'true' : 'false'"
                :class="{ selected: i === selectedIndex, focus: i === focused, disabled: option.disabled }"
                @click.stop="choose(i)"
            >{{ option.label }}</li>
        </ul>
    </div>
</template>
