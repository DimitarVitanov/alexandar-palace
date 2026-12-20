// Design B directives. Import what you use in a page/component:
//   import { vReveal, vCount } from '@/Designs/B/directives';
//
// v-reveal              rise + fade when the element scrolls into view
// v-reveal="'clip'"     clip-path wipe from the bottom (images, frames)
// v-reveal="'clip-x'"   clip-path wipe from the left
// v-reveal="'fade'" | "'scale'" | "'words'" (RevealText.vue uses 'words')
// Stagger siblings with style="--d: 1" (each step = 90ms).
//
// v-count="1500"        counts up from 0 when visible (keeps the final text without JS)
//
// Both do nothing for prefers-reduced-motion. Never use them on above-the-fold hero content.

const reduced = () => typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

let revealObserver = null;
const revealIO = () => {
    if (!revealObserver) {
        revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-in');
                revealObserver.unobserve(entry.target);
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
    }
    return revealObserver;
};

export const vReveal = {
    beforeMount(el, binding) {
        if (typeof window === 'undefined' || !('IntersectionObserver' in window) || reduced()) return;
        el.classList.add('b-rv');
        if (binding.value) el.classList.add(`b-rv--${binding.value}`);
    },
    mounted(el) {
        if (!el.classList.contains('b-rv')) return;
        revealIO().observe(el);
    },
    unmounted(el) {
        revealObserver?.unobserve(el);
    },
};

const easeOut = (x) => 1 - Math.pow(1 - x, 4);

export const vCount = {
    mounted(el, binding) {
        const target = Number(binding.value);
        if (!Number.isFinite(target) || target <= 0 || reduced() || !('IntersectionObserver' in window)) return;
        const final = el.textContent;
        const digits = String(Math.round(target)).length;
        el.textContent = '0';
        const io = new IntersectionObserver((entries) => {
            if (!entries.some((e) => e.isIntersecting)) return;
            io.disconnect();
            const start = performance.now();
            const duration = Math.min(1800, 700 + digits * 260);
            const tick = (now) => {
                const p = Math.min(1, (now - start) / duration);
                el.textContent = String(Math.round(easeOut(p) * target));
                if (p < 1) requestAnimationFrame(tick);
                else el.textContent = final;
            };
            requestAnimationFrame(tick);
        }, { threshold: 0.4 });
        io.observe(el);
        el._bCount = io;
    },
    unmounted(el) {
        el._bCount?.disconnect();
    },
};
