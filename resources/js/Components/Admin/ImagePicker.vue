<script setup>
import { computed, ref, watch } from 'vue';
import { assetUrl, uploadImage } from './media.js';

/**
 * Image field: preview + upload + manual path + remove.
 * v-model is the stored path relative to /assets/paradise (e.g. "uploads/2026/12/lobby-a1b2c3.webp").
 */
const props = defineProps({
    modelValue: { type: [String, null], default: '' },
    label: { type: String, default: '' },
    help: { type: String, default: '' },
    required: { type: Boolean, default: false },
    placeholder: { type: String, default: 'img/example.jpg' },
    aspect: { type: String, default: 'video' }, // video | square | wide | round
    error: { type: String, default: '' },
    endpoint: { type: String, default: '/admin/media/upload' },
    fallbackUrl: { type: String, default: '' }, // preview shown (dimmed) when empty, e.g. the default OG image
});

const emit = defineEmits(['update:modelValue', 'uploaded']);

const fileInput = ref(null);
const uploading = ref(false);
const uploadError = ref('');
const broken = ref(false);
const dragging = ref(false);
const showManual = ref(false);

const path = computed(() => props.modelValue || '');
const previewUrl = computed(() => assetUrl(path.value));

watch(path, () => {
    broken.value = false;
});

const aspectClass = computed(
    () =>
        ({
            square: 'aspect-square',
            wide: 'aspect-[1200/630]',
            round: 'aspect-square rounded-full',
            video: 'aspect-video',
        })[props.aspect] || 'aspect-video',
);

// Avatars fill their circle; everything else shows the whole image at natural
// size (scaled down only), so logos aren't blown up and photos aren't cropped
const fitClass = computed(() =>
    props.aspect === 'round'
        ? 'absolute inset-0 w-full h-full object-cover'
        : 'absolute inset-0 m-auto max-w-full max-h-full object-contain',
);

const pick = () => fileInput.value?.click();

const handleFiles = async (files) => {
    const file = files?.[0];
    if (!file) return;

    uploadError.value = '';
    if (!file.type.startsWith('image/')) {
        uploadError.value = 'Please choose an image file (JPG, PNG, WebP, GIF or AVIF).';
        return;
    }

    uploading.value = true;
    try {
        const result = await uploadImage(file, props.endpoint);
        emit('update:modelValue', result.path);
        emit('uploaded', result);
    } catch (error) {
        uploadError.value = error.message || 'Upload failed.';
    } finally {
        uploading.value = false;
        if (fileInput.value) fileInput.value.value = '';
    }
};

const onDrop = (event) => {
    dragging.value = false;
    handleFiles(event.dataTransfer?.files);
};

const remove = () => {
    emit('update:modelValue', '');
    uploadError.value = '';
};
</script>

<template>
    <div class="mb-4 image-picker">
        <label v-if="label" class="block text-sm font-medium text-slate-700 mb-1.5">
            {{ label }}<span v-if="required" class="text-red-500"> *</span>
        </label>

        <div
            :class="[
                'relative w-full overflow-hidden border-2 border-dashed transition-colors bg-slate-50',
                aspectClass,
                aspect === 'round' ? 'max-w-[8rem] mx-auto' : 'rounded-lg max-w-xl',
                dragging ? 'border-amber-400 bg-amber-50' : 'border-slate-200',
            ]"
            @dragover.prevent="dragging = true"
            @dragleave.prevent="dragging = false"
            @drop.prevent="onDrop"
        >
            <img
                v-if="path && !broken"
                :src="previewUrl"
                alt=""
                :class="fitClass"
                @error="broken = true"
            />
            <img
                v-else-if="!path && fallbackUrl"
                :src="fallbackUrl"
                alt=""
                :class="[fitClass, 'opacity-40']"
            />
            <div
                v-if="!path || broken"
                class="absolute inset-0 flex flex-col items-center justify-center text-center text-slate-400 p-3"
            >
                <i :class="['bi text-3xl mb-1', broken ? 'bi-exclamation-triangle text-amber-500' : 'bi-image']"></i>
                <span class="text-xs">
                    {{ broken ? 'Image not found at this path' : fallbackUrl ? 'Using the default image' : 'Drop an image here or click Upload' }}
                </span>
            </div>
            <div v-if="uploading" class="absolute inset-0 bg-white/70 flex items-center justify-center">
                <span class="text-sm text-slate-600"><i class="bi bi-arrow-repeat animate-spin inline-block"></i> Uploading…</span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 mt-2">
            <button
                type="button"
                @click="pick"
                :disabled="uploading"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-800 text-white hover:bg-slate-700 disabled:opacity-50"
            >
                <i class="bi bi-upload"></i> {{ path ? 'Replace' : 'Upload' }}
            </button>
            <button
                v-if="path"
                type="button"
                @click="remove"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 text-slate-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200"
            >
                <i class="bi bi-trash"></i> Remove
            </button>
            <button
                type="button"
                @click="showManual = !showManual"
                class="inline-flex items-center gap-1.5 px-2 py-1.5 text-xs text-slate-500 hover:text-slate-800"
            >
                <i class="bi bi-input-cursor-text"></i> {{ showManual ? 'Hide path' : 'Enter path' }}
            </button>
            <input ref="fileInput" type="file" accept="image/jpeg,image/png,image/webp,image/gif,image/avif" class="hidden" @change="handleFiles($event.target.files)" />
        </div>

        <div v-if="showManual" class="mt-2">
            <input
                type="text"
                :value="path"
                @input="emit('update:modelValue', $event.target.value)"
                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                :placeholder="placeholder"
            />
            <p class="text-xs text-slate-500 mt-1">Path relative to /assets/paradise/ (or a full https:// URL).</p>
        </div>
        <p v-else-if="path" class="text-xs text-slate-400 mt-1 font-mono truncate" :title="path">{{ path }}</p>

        <p v-if="help" class="text-xs text-slate-500 mt-1">{{ help }}</p>
        <p v-if="uploadError || error" class="text-xs text-red-600 mt-1">{{ uploadError || error }}</p>
    </div>
</template>
