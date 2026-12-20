import { ref } from 'vue';

// Shared "currently edited language" so every LocaleInput on a page switches together.
export const activeLocale = ref('en');
