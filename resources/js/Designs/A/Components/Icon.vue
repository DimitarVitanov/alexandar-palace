<script setup>
// Thin line icons (24-unit grid, drawn with currentColor). Strokes do not scale with size
// (vector-effect), so a 44px facility icon and a 16px UI icon both keep a fine hairline:
// pass `stroke` in CSS pixels. Decorative by default (aria-hidden); pass `title` to label one.
//
//   <Icon name="pool" :size="44" />            facility icon (stroke 1.2px)
//   <Icon name="arrow-right" :size="18" :stroke="1.4" />
import { computed } from 'vue';

const props = defineProps({
    name: { type: String, required: true },
    size: { type: [Number, String], default: 24 },
    stroke: { type: [Number, String], default: 1.25 },
    title: { type: String, default: '' },
});

// Each icon: list of SVG elements [tag, attrs]
const P = (d) => ['path', { d }];
const ICONS = {
    // Facilities
    pool: [P('M19 5a2 2 0 0 0-2 2v11'), P('M9 5a2 2 0 0 0-2 2v11'), P('M7 9h10'), P('M7 13h10'), P('M2 18.5c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1'), P('M2 22c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1')],
    spa: [P('M12 4.5c2.6 3.2 2.6 8.3 0 11.5-2.6-3.2-2.6-8.3 0-11.5z'), P('M12 16c-1.6-3.6-5-6-9-6 0 3.6 3.6 6 9 6z'), P('M12 16c1.6-3.6 5-6 9-6 0 3.6-3.6 6-9 6z'), P('M5 19.5h14')],
    fitness: [['rect', { x: 4, y: 7, width: 3, height: 10, rx: 0.6 }], ['rect', { x: 17, y: 7, width: 3, height: 10, rx: 0.6 }], P('M2 10v4'), P('M22 10v4'), P('M7 12h10')],
    tennis: [['ellipse', { cx: 10, cy: 10, rx: 6, ry: 7.5, transform: 'rotate(-45 10 10)' }], P('M7 7l6 6'), P('M5.2 10.2 9.8 14.8'), P('M10.2 5.2l4.6 4.6'), P('M15.3 15.3 21 21'), ['circle', { cx: 19.5, cy: 5, r: 2 }]],
    restaurant: [P('M4 2.5v6.5a2 2 0 0 0 2 2h3a2 2 0 0 0 2-2V2.5'), P('M7.5 2.5v19'), P('M20 15V2.5a4.5 4.5 0 0 0-4.5 4.5v6a2 2 0 0 0 2 2H20zm0 0v6.5')],
    congress: [P('M2 3h20'), P('M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3'), P('m7 21 5-5 5 5'), P('M7 12l3-3 2.5 2L17 7')],
    parking: [['rect', { x: 3, y: 3, width: 18, height: 18, rx: 2 }], P('M9.5 17V7h3.5a3 3 0 0 1 0 6H9.5')],
    reception: [P('M3 19h18'), P('M4 16.5h16'), P('M5 16.5a7 7 0 0 1 14 0'), P('M12 9.5V7'), P('M10.5 7h3')],
    wifi: [P('M2 8.8a15 15 0 0 1 20 0'), P('M5 12.9a10 10 0 0 1 14 0'), P('M8.5 16.4a5 5 0 0 1 7 0'), ['circle', { cx: 12, cy: 20, r: 0.6 }]],
    dining: [P('M3 17.5h18'), P('M5 17.5a7 7 0 0 1 14 0'), P('M12 10.5V8.5'), P('M10.5 8.5h3'), P('M2 20.5h20')],
    cocktail: [P('M4 4h16l-8 9z'), P('M12 13v7'), P('M8 20.5h8'), P('M15 4l2.5-2')],
    rings: [['circle', { cx: 9, cy: 14.5, r: 6 }], ['circle', { cx: 15, cy: 14.5, r: 6 }], P('M10.5 5 12 3.2 13.5 5 12 7z')],
    // Leisure & guest services (wave 2)
    heart: [P('M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7z'), P('M3.5 12h5.5l1-2 2 4.5 2-7 1.5 4.5H20.5')],
    leaf: [P('M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z'), P('M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12')],
    capsule: [P('m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7z'), P('m8.5 8.5 7 7')],
    cup: [P('M17 8h1a4 4 0 1 1 0 8h-1'), P('M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4z'), P('M6 2v2'), P('M10 2v2'), P('M14 2v2')],
    key: [['circle', { cx: 7.5, cy: 15.5, r: 5.5 }], P('m21 2-9.6 9.6'), P('m15.5 7.5 3 3L22 7l-3-3')],
    ball: [['circle', { cx: 12, cy: 12, r: 10 }], P('M19.1 5.1C15.2 9.1 10 10.4 2.3 10.9'), P('M21.8 12.8c-6.6-1.4-12.1 1-16.4 6.3'), P('M8.6 2.8c4.4 6 6 9.4 8 17.7')],
    football: [['circle', { cx: 12, cy: 12, r: 10 }], P('M12 7.5l4 2.9-1.5 4.6h-5L8 10.4z'), P('M12 7.5V2'), P('M16 10.4l5.2-1.8'), P('M14.5 15l3.2 4.4'), P('M9.5 15l-3.2 4.4'), P('M8 10.4 2.8 8.6')],
    sunrise: [P('M12 2v7'), P('m4.9 10.9 1.4 1.4'), P('M2 18h2'), P('M20 18h2'), P('m19.1 10.9-1.4 1.4'), P('M22 22H2'), P('m8 6 4-4 4 4'), P('M16 18a4 4 0 0 0-8 0')],
    bell: [P('M3 20a1 1 0 0 1-1-1v-1a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v1a1 1 0 0 1-1 1z'), P('M20 16a8 8 0 1 0-16 0'), P('M12 4v4'), P('M10 4h4')],
    snow: [P('M12 2v20'), P('M3.3 7l17.4 10'), P('M20.7 7 3.3 17'), P('m9 3.5 3 2 3-2'), P('m9 20.5 3-2 3 2'), P('M3.6 10.6 6.2 12 3.6 13.4'), P('M20.4 10.6 17.8 12l2.6 1.4')],
    safe: [['rect', { x: 3, y: 3, width: 18, height: 17, rx: 2 }], ['circle', { cx: 12, cy: 11.5, r: 3.5 }], P('M12 8V6.5'), P('M15.5 11.5H17'), P('M12 15v1.5'), P('M8.5 11.5H7'), P('M6 20v1.5'), P('M18 20v1.5')],
    shield: [P('M20 13c0 5-3.5 7.5-7.7 9a1 1 0 0 1-.6 0C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.2-2.7a1.2 1.2 0 0 1 1.6 0C14.5 3.8 17 5 19 5a1 1 0 0 1 1 1z'), P('m9 12 2 2 4-4')],
    flower: [['circle', { cx: 12, cy: 12, r: 3 }], P('M12 9a3 3 0 1 1 3-3c0 1.3-.8 2.3-1.8 2.8'), P('M15 12a3 3 0 1 1 3 3c-1.3 0-2.3-.8-2.8-1.8'), P('M12 15a3 3 0 1 1-3 3c0-1.3.8-2.3 1.8-2.8'), P('M9 12a3 3 0 1 1-3-3c1.3 0 2.3.8 2.8 1.8')],
    mic: [P('M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z'), P('M19 10v2a7 7 0 0 1-14 0v-2'), P('M12 19v3')],
    // Room amenities
    tv: [['rect', { x: 2, y: 7, width: 20, height: 14, rx: 1.5 }], P('m16.5 2.5-4.5 4.5-4.5-4.5')],
    minibar: [P('M8 22h8'), P('M7 10h10'), P('M12 15v7'), P('M12 15a5 5 0 0 0 5-5c0-2-.5-4-2-8H9c-1.5 4-2 6-2 8a5 5 0 0 0 5 5Z')],
    laundry: [P('M20.4 3.5 16 2a4 4 0 0 1-8 0L3.6 3.5a2 2 0 0 0-1.3 2.2l.6 3.5a1 1 0 0 0 1 .8H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.1a1 1 0 0 0 1-.8l.6-3.5a2 2 0 0 0-1.3-2.2z')],
    bath: [P('M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5C4.7 3 4 3.7 4 4.5V17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5'), P('M2 12h20'), P('M7 19v2'), P('M17 19v2'), ['circle', { cx: 13, cy: 8, r: 1 }], ['circle', { cx: 17, cy: 6.5, r: 1.3 }]],
    steam: [P('M8 20c-1.6-1.8 1.6-3.7 0-5.5s1.6-3.7 0-5.5 1.6-3.7 0-5.5'), P('M12 20c-1.6-1.8 1.6-3.7 0-5.5s1.6-3.7 0-5.5 1.6-3.7 0-5.5'), P('M16 20c-1.6-1.8 1.6-3.7 0-5.5s1.6-3.7 0-5.5 1.6-3.7 0-5.5')],
    massage: [['ellipse', { cx: 12, cy: 18, rx: 8, ry: 2.6 }], ['ellipse', { cx: 12, cy: 12.6, rx: 6, ry: 2.2 }], ['ellipse', { cx: 12, cy: 8, rx: 4, ry: 1.7 }], P('M12 6.3c0-1.8 1-3 3-3.6')],
    vip: [P('M3 7l4.5 4L12 4l4.5 7L21 7l-2 11H5z'), P('M5 21h14')],
    car: [P('M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2'), ['circle', { cx: 7, cy: 17, r: 2 }], P('M9 17h6'), ['circle', { cx: 17, cy: 17, r: 2 }]],
    lan: [['rect', { x: 9, y: 2, width: 6, height: 6, rx: 0.5 }], ['rect', { x: 2, y: 16, width: 6, height: 6, rx: 0.5 }], ['rect', { x: 16, y: 16, width: 6, height: 6, rx: 0.5 }], P('M5 16v-3.5h14V16'), P('M12 8v4.5')],
    bed: [P('M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8'), P('M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4'), P('M12 4v6'), P('M2 17h20')],
    area: [P('M8 3H5a2 2 0 0 0-2 2v3'), P('M21 8V5a2 2 0 0 0-2-2h-3'), P('M3 16v3a2 2 0 0 0 2 2h3'), P('M16 21h3a2 2 0 0 0 2-2v-3')],
    guests: [P('M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2'), ['circle', { cx: 9, cy: 7, r: 4 }], P('M22 21v-2a4 4 0 0 0-3-3.9'), P('M16 3.1a4 4 0 0 1 0 7.8')],
    // UI
    phone: [P('M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z')],
    mail: [['rect', { x: 2, y: 4, width: 20, height: 16, rx: 2 }], P('m22 7-9 5.7a2 2 0 0 1-2 0L2 7')],
    pin: [P('M20 10c0 5-5.5 10.2-7.4 11.8a1 1 0 0 1-1.2 0C9.5 20.2 4 15 4 10a8 8 0 0 1 16 0'), ['circle', { cx: 12, cy: 10, r: 3 }]],
    clock: [['circle', { cx: 12, cy: 12, r: 10 }], P('M12 6v6l4 2')],
    calendar: [['rect', { x: 3, y: 4, width: 18, height: 18, rx: 2 }], P('M16 2v4'), P('M8 2v4'), P('M3 10h18')],
    user: [P('M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2'), ['circle', { cx: 12, cy: 7, r: 4 }]],
    globe: [['circle', { cx: 12, cy: 12, r: 10 }], P('M2 12h20'), P('M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z')],
    'arrow-right': [P('M3 12h18'), P('m15 6 6 6-6 6')],
    'arrow-left': [P('M21 12H3'), P('m9 6-6 6 6 6')],
    'arrow-up-right': [P('M7 17 17 7'), P('M8 7h9v9')],
    'chevron-down': [P('m6 9 6 6 6-6')],
    'chevron-right': [P('m9 6 6 6-6 6')],
    close: [P('M18 6 6 18'), P('m6 6 12 12')],
    plus: [P('M5 12h14'), P('M12 5v14')],
    minus: [P('M5 12h14')],
    check: [P('M20 6 9 17l-5-5')],
    expand: [P('M15 3h6v6'), P('M9 21H3v-6'), P('M21 3l-7 7'), P('M3 21l7-7')],
    instagram: [['rect', { x: 2.5, y: 2.5, width: 19, height: 19, rx: 5 }], ['circle', { cx: 12, cy: 12, r: 4.2 }], ['circle', { cx: 17.4, cy: 6.6, r: 0.5 }]],
    facebook: [P('M17.5 2.5h-3a5 5 0 0 0-5 5v3h-3v4h3v8h4v-8h3l1-4h-4v-3a1 1 0 0 1 1-1h3z')],
};

const shapes = computed(() => ICONS[props.name] || []);
</script>

<template>
    <svg
        class="a-icon"
        :width="size"
        :height="size"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        :stroke-width="stroke"
        stroke-linecap="round"
        stroke-linejoin="round"
        :aria-hidden="title ? undefined : 'true'"
        :role="title ? 'img' : undefined"
        focusable="false"
    >
        <title v-if="title">{{ title }}</title>
        <component :is="tag" v-for="([tag, attrs], i) in shapes" :key="i" v-bind="attrs" vector-effect="non-scaling-stroke" />
    </svg>
</template>
