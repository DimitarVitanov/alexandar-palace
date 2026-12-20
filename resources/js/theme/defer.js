// v-defer: keeps a below-the-fold <img> from downloading until the page has
// loaded, so it never competes with the hero image for bandwidth. After that,
// native loading="lazy" decides when it actually loads. Use only on images
// inside a box with a fixed size or aspect ratio (no layout shift).

import { afterLoad } from './loader';

const ATTRS = ['srcset', 'src'];
const pending = new Set();
let released = typeof document !== 'undefined' && document.readyState === 'complete';

function hold(el) {
    if (released) return;
    for (const attr of ATTRS) {
        const value = el.getAttribute(attr);
        if (value !== null) {
            el.dataset[`defer${attr}`] = value;
            el.removeAttribute(attr);
        }
    }
    pending.add(el);
}

function release(el) {
    for (const attr of ATTRS) {
        const value = el.dataset[`defer${attr}`];
        if (value !== undefined) {
            el.setAttribute(attr, value);
            delete el.dataset[`defer${attr}`];
        }
    }
}

if (!released && typeof window !== 'undefined') {
    afterLoad().then(() => {
        released = true;
        pending.forEach(release);
        pending.clear();
    });
}

export const vDefer = {
    beforeMount: hold,
    updated(el) {
        if (!released) hold(el);
    },
    unmounted(el) {
        pending.delete(el);
    },
};
