// Scroll reveals for Design A: one shared IntersectionObserver, CSS does the animation
// (see "Motion" in resources/css/designs/a.css). With prefers-reduced-motion everything is
// shown at once.
//
//   <div v-reveal>…</div>            fade up
//   <div v-reveal="120">…</div>      fade up, 120ms delay
//   <figure v-reveal:clip>…</figure> image frame: clip-path inset(6%) → inset(0), image settles
//   <ul v-reveal:stagger>…</ul>      children fade up one after another (uses --i on each child)
//
// Register locally:  import { vReveal } from '../lib/motion';  (script setup picks up `vReveal`)

export const prefersReducedMotion = () =>
    typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

let io = null;
const callbacks = new WeakMap();

function observer() {
    if (!io) {
        io = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (!entry.isIntersecting) continue;
                    const done = callbacks.get(entry.target);
                    io.unobserve(entry.target);
                    callbacks.delete(entry.target);
                    done?.();
                }
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.01 },
        );
    }
    return io;
}

// Calls `done` once `el` scrolls into view. Returns a cleanup function.
export function whenVisible(el, done) {
    if (typeof window === 'undefined' || !('IntersectionObserver' in window) || prefersReducedMotion()) {
        done();
        return () => {};
    }
    callbacks.set(el, done);
    observer().observe(el);
    return () => {
        io?.unobserve(el);
        callbacks.delete(el);
    };
}

export const vReveal = {
    mounted(el, binding) {
        const kind = binding.arg || 'up';
        el.classList.add('a-rv', `a-rv--${kind}`);
        if (typeof binding.value === 'number') el.style.setProperty('--d', `${binding.value}ms`);
        if (kind === 'stagger') {
            Array.from(el.children).forEach((child, i) => child.style.setProperty('--i', i));
        }
        el._aRevealStop = whenVisible(el, () => el.classList.add('is-in'));
    },
    unmounted(el) {
        el._aRevealStop?.();
    },
};
