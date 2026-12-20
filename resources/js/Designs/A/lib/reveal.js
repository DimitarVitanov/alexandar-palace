// v-reveal: fades an element up when it scrolls into view (one shared IntersectionObserver).
//
//   import { vReveal } from '@/Designs/A/lib/reveal';
//   <div v-reveal>…</div>          fade up
//   <div v-reveal="2">…</div>      fade up after 2 steps (2 × 90ms), for staggered rows
//
// Uses data attributes (not classes) so Vue's own :class updates never remove them.
// Never put it on the hero / above-the-fold LCP content. Reduced motion: shown at once (CSS).

let observer = null;

function getObserver() {
    if (!observer) {
        observer = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        entry.target.setAttribute('data-a-in', '');
                        observer.unobserve(entry.target);
                    }
                }
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.06 },
        );
    }
    return observer;
}

export const vReveal = {
    beforeMount(el, binding) {
        if (typeof window === 'undefined') return;
        el.setAttribute('data-a-reveal', '');
        const step = Number(binding.value) || 0;
        if (step) el.style.setProperty('--a-reveal-delay', `${step * 90}ms`);
    },
    mounted(el) {
        if (typeof window === 'undefined') return;
        if (!('IntersectionObserver' in window)) {
            el.setAttribute('data-a-in', '');
            return;
        }
        getObserver().observe(el);
    },
    unmounted(el) {
        observer?.unobserve(el);
    },
};
