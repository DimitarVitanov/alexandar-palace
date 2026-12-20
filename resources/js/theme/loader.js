// Loads the theme's vendor scripts (public/assets/paradise/js) on demand, once.

const scripts = new Map();

export function loadVendor(file) {
    if (!scripts.has(file)) {
        scripts.set(
            file,
            new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = `/assets/paradise/js/${file}`;
                script.async = true;
                script.onload = resolve;
                script.onerror = () => {
                    scripts.delete(file);
                    reject(new Error(`Failed to load ${file}`));
                };
                document.head.appendChild(script);
            }),
        );
    }
    return scripts.get(file);
}

// jQuery-based plugins (Owl Carousel, the day menu script) need jQuery first.
export const loadJQuery = () => loadVendor('jquery-3.7.1.min.js');

export const loadEasepick = () => loadVendor('easepick.js').then(() => window.easepick);

// Resolves when the hero image has been painted (the browser reports a Largest
// Contentful Paint for an image), with a timeout for pages without one and for
// browsers without the API (Safari).
let heroPainted = null;
function whenHeroPainted() {
    if (!heroPainted) {
        heroPainted = new Promise((resolve) => {
            const supported = window.PerformanceObserver?.supportedEntryTypes?.includes('largest-contentful-paint');
            if (!supported) return setTimeout(resolve, 300);
            const timer = setTimeout(done, 2000);
            const observer = new PerformanceObserver((list) => {
                if (list.getEntries().some((entry) => entry.url)) done();
            });
            function done() {
                clearTimeout(timer);
                observer.disconnect();
                resolve();
            }
            observer.observe({ type: 'largest-contentful-paint', buffered: true });
        });
    }
    return heroPainted;
}

// Resolves once the page has loaded, the hero has been painted and the browser
// is idle, so below-the-fold images and non-essential scripts never compete
// with the first screen.
export function afterLoad() {
    return new Promise((resolve) => {
        const idle = () => ('requestIdleCallback' in window ? window.requestIdleCallback(() => resolve(), { timeout: 1500 }) : setTimeout(resolve, 200));
        const ready = () => whenHeroPainted().then(idle);
        if (document.readyState === 'complete') ready();
        else window.addEventListener('load', ready, { once: true });
    });
}

// Resolves when `el` comes within `margin` of the viewport.
export function whenNear(el, margin = '300px') {
    return new Promise((resolve) => {
        if (!('IntersectionObserver' in window)) return resolve();
        const io = new IntersectionObserver((entries) => {
            if (entries.some((e) => e.isIntersecting)) {
                io.disconnect();
                resolve();
            }
        }, { rootMargin: margin });
        io.observe(el);
    });
}

// The date picker's month arrows are icon-only buttons; name them for screen readers
export function labelEasepick(picker) {
    picker.on('view', (e) => {
        const root = e.detail?.target;
        root?.querySelectorAll?.('.previous-button').forEach((b) => b.setAttribute('aria-label', 'Previous month'));
        root?.querySelectorAll?.('.next-button').forEach((b) => b.setAttribute('aria-label', 'Next month'));
    });
}
