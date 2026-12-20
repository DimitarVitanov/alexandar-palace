// v-reveal: adds `is-in` once an element scrolls into view (one shared IntersectionObserver).
// What it animates is decided by the element's classes in b.css:
//   class="b-reveal"  fade + rise        class="b-stagger"  children one after another
//   class="b-clip"    curtain (clip-path) reveal for images
//   class="b-chapter" / "b-frame--zoom"   fallback zoom where scroll-driven animations are missing
// Optional delay: v-reveal="{ delay: 200 }". Reduced motion: shown at once.
// Usage in <script setup>: import { vReveal } from '../reveal'; (then v-reveal in the template)

let observer = null;

const getObserver = () => {
    if (observer || typeof window === 'undefined' || !('IntersectionObserver' in window)) return observer;
    observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                entry.target.classList.add('is-in');
                observer.unobserve(entry.target);
            }
        },
        { rootMargin: '0px 0px -10% 0px', threshold: 0.01 },
    );
    return observer;
};

const reducedMotion = () => typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

export const vReveal = {
    mounted(el, binding) {
        const delay = binding.value?.delay;
        if (delay) el.style.setProperty('--b-delay', `${delay}ms`);
        const io = getObserver();
        if (!io || reducedMotion()) {
            el.classList.add('is-in');
            return;
        }
        el.classList.add('b-will-reveal');
        io.observe(el);
    },
    unmounted(el) {
        observer?.unobserve(el);
    },
};
