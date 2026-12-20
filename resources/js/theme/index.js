// Public theme behaviour (Paradise template), replacing the old 596 KB
// common_scripts.js bundle. Small, always-needed parts run right away; each
// heavier plugin is loaded only on pages that use it, after the page loads.

import { nextTick } from 'vue';
import { afterLoad, loadJQuery, loadVendor, whenNear } from './loader';

const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

let observers = [];
let cleanups = [];

function observe(elements, callback, options) {
    if (!elements.length || !('IntersectionObserver' in window)) return;
    const io = new IntersectionObserver((entries) => entries.forEach((e) => callback(e, io)), options);
    elements.forEach((el) => io.observe(el));
    observers.push(io);
}

// Hero text slides in once the page is shown
function heroAnimation() {
    setTimeout(() => document.querySelector('.animate_hero')?.classList.add('is-transitioned'), 100);
}

function opacityMasks() {
    $$('.opacity-mask[data-opacity-mask]').forEach((el) => {
        el.style.backgroundColor = el.getAttribute('data-opacity-mask');
    });
}

// `data-background` images are applied after the page has loaded, when they approach the viewport
async function dataBackgrounds() {
    await afterLoad();
    observe($$('[data-background]'), (entry, io) => {
        if (!entry.isIntersecting) return;
        entry.target.style.backgroundImage = entry.target.getAttribute('data-background');
        io.unobserve(entry.target);
    }, { rootMargin: '400px' });
}

// Reveal-on-scroll animations ([data-cue]); the elements stay hidden until this runs
async function scrollCues() {
    if (!document.querySelector('[data-cue], [data-cues]')) return;
    await loadVendor('scrollCue.min.js');
    if (!window._scrollCueInitialized) {
        window.scrollCue.init({ percentage: 0.85 });
        window._scrollCueInitialized = true;
    }
    window.scrollCue.update();
}

// Parallax heroes and video backgrounds (Jarallax)
async function parallax() {
    const elements = $$('[data-jarallax], [data-jarallax-video]');
    if (!elements.length) return;
    await afterLoad();
    await loadVendor('jarallax.min.js');
    if (elements.some((el) => el.hasAttribute('data-jarallax-video'))) {
        await loadVendor('jarallax-video.min.js');
    }
    const live = elements.filter((el) => el.isConnected);
    if (live.length) window.jarallax(live, { speed: 0.2 });
}

// Image zoom + overlay fade when a pinned image reaches mid-screen (was GSAP ScrollTrigger)
function pinnedImages() {
    if (!('IntersectionObserver' in window)) {
        $$('.pinned-image').forEach((el) => el.classList.add('is-active'));
        return;
    }
    observe($$('.pinned-image'), (entry, io) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-active');
        io.unobserve(entry.target);
    }, { rootMargin: '0px 0px -50% 0px' });
}

// Background videos only download when they are about to be seen, and pause off-screen
function sectionVideos() {
    const section = document.getElementById('section_video');
    if (!section) return;
    const visible = () => $$('video', section).find((v) => getComputedStyle(v).display !== 'none');

    observe([section], (entry) => {
        const video = visible();
        if (!video) return;
        if (entry.isIntersecting) {
            if (!video.dataset.loaded) {
                video.dataset.loaded = '1';
                video.muted = true;
                video.preload = 'auto';
                video.load();
            }
            video.play().catch(() => {});
        } else {
            video.pause();
        }
    }, { rootMargin: '200px' });
}

// Owl carousels (room gallery, testimonials) need jQuery
async function carousels() {
    if (!document.querySelector('.owl-carousel')) return;
    await afterLoad();
    await loadJQuery();
    await loadVendor('owl.carousel.min.js');
    const $ = window.jQuery;

    // Owl adds its arrow/dot buttons during init; give them accessible names
    $('.owl-carousel').on('initialized.owl.carousel refreshed.owl.carousel', () => setTimeout(labelOwlButtons, 0));

    $('.owl-carousel.kenburns').owlCarousel({
        items: 1, loop: true, nav: false, dots: true, autoplay: true, autoplayTimeout: 5000, animateOut: 'fadeOut', animateIn: 'fadeIn',
    });
    $('.carousel_testimonials').owlCarousel({
        items: 1, loop: true, autoplay: false, animateIn: 'flipInX', margin: 40, stagePadding: 30, smartSpeed: 300, autoHeight: true, dots: true,
        responsiveClass: true, responsive: { 600: { items: 1 }, 1000: { items: 1, nav: false } },
    });
    $('.carousel_item_centered').owlCarousel({
        loop: true, margin: 5, nav: true, dots: false, center: true,
        navText: ["<i class='bi bi-arrow-left-short' aria-hidden='true'></i>", "<i class='bi bi-arrow-right-short' aria-hidden='true'></i>"],
        responsive: { 0: { items: 1 }, 600: { items: 2 }, 1000: { items: 2 } },
    });
    cleanups.push(() => $('.owl-carousel').trigger('destroy.owl.carousel'));
}

function labelOwlButtons() {
    $$('.owl-prev').forEach((b) => { b.setAttribute('aria-label', 'Previous'); b.removeAttribute('role'); });
    $$('.owl-next').forEach((b) => { b.setAttribute('aria-label', 'Next'); b.removeAttribute('role'); });
    $$('.owl-dot').forEach((b, i) => b.setAttribute('aria-label', `Slide ${i + 1}`));
}

// Image lightbox ([data-fslightbox]) and Bootstrap tabs/collapse ([data-bs-toggle])
async function lightboxAndBootstrap() {
    const needsLightbox = !!document.querySelector('[data-fslightbox]');
    const needsBootstrap = !!document.querySelector('[data-bs-toggle]');
    if (!needsLightbox && !needsBootstrap) return;
    await afterLoad();
    if (needsLightbox) {
        await loadVendor('fslightbox.js');
        window.refreshFsLightbox?.();
    }
    if (needsBootstrap) await loadVendor('bootstrap.bundle.min.js');
}

// "Back to top" button with scroll progress ring
function progressWrap() {
    const wrap = document.querySelector('.progress-wrap');
    const path = wrap?.querySelector('path');
    if (!path || window._progressWrapInitialized) return;
    window._progressWrapInitialized = true;

    const length = path.getTotalLength();
    path.style.transition = 'none';
    path.style.strokeDasharray = `${length} ${length}`;
    path.style.strokeDashoffset = length;
    path.getBoundingClientRect();
    path.style.transition = 'stroke-dashoffset 10ms linear';

    let ticking = false;
    const update = () => {
        ticking = false;
        const height = document.documentElement.scrollHeight - window.innerHeight;
        path.style.strokeDashoffset = length - (window.scrollY * length) / (height || 1);
        wrap.classList.toggle('active-progress', window.scrollY > 50);
    };
    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    }, { passive: true });
    wrap.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

export function initTheme() {
    nextTick(() => {
        heroAnimation();
        opacityMasks();
        dataBackgrounds();
        pinnedImages();
        sectionVideos();
        progressWrap();
        scrollCues();
        parallax();
        carousels();
        lightboxAndBootstrap();
    });
}

export function destroyTheme() {
    observers.forEach((io) => io.disconnect());
    observers = [];
    cleanups.forEach((fn) => fn());
    cleanups = [];
    document.querySelector('.animate_hero')?.classList.remove('is-transitioned');
    if (window.jarallax) {
        $$('[data-jarallax], [data-jarallax-video]').forEach((el) => el.jarallax && window.jarallax(el, 'destroy'));
    }
}

export { whenNear };
