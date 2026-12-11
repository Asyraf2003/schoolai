import { loadGsapLibrary } from '../sections/gsap-loader.js';
import { consumePpdbPage } from './brochure-transition.js';

export function mountPpdbBrochure(root, { footer, onOpenChange }) {
    const viewer = root?.querySelector('[data-ppdb-brochure]');
    const trigger = root?.querySelector('[data-ppdb-brochure-trigger]');
    if (!viewer || !trigger) return { dispose() {} };

    const hero = trigger.closest('[data-ppdb-hero]');
    const back = document.querySelector('[data-ppdb-brochure-back]');
    const reader = viewer.querySelector('[data-ppdb-brochure-reader]');
    const template = viewer.querySelector('[data-ppdb-brochure-template]');
    const portal = root.querySelector('[data-ppdb-black-hole]');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const documentRoot = document.documentElement;
    const lifecycle = new AbortController();
    const { signal } = lifecycle;
    let gsap;
    let stopTransition;
    let image;

    function loadImage() {
        if (image && viewer.dataset.imageState !== 'error') return;
        image?.remove();
        image = template.content.firstElementChild.cloneNode(true);
        viewer.dataset.imageState = 'loading';
        image.addEventListener('load', () => {
            viewer.dataset.imageState = 'ready';
        }, { signal, once: true });
        image.addEventListener('error', () => { viewer.dataset.imageState = 'error'; }, { signal, once: true });
        reader.prepend(image);
    }

    function prepareMotion() {
        if (!motion.matches && !gsap) {
            loadGsapLibrary('gsap', signal).then(library => { gsap = library; }).catch(() => {});
        }
    }

    function finishTransition() {
        viewer.dataset.phase = 'open';
        documentRoot.removeAttribute('data-ppdb-transition');
        stopTransition?.();
        stopTransition = undefined;
    }

    function reveal() {
        finishTransition();
        if (!documentRoot.hasAttribute('data-landing-menu-open')) {
            const target = back?.getClientRects().length ? back : reader;
            target.focus({ preventScroll: true });
        }
    }

    function open(event) {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        if (!viewer.hidden) return;
        const button = trigger.getBoundingClientRect();
        const x = event.detail ? event.clientX : button.left + button.width / 2;
        const y = event.detail ? event.clientY : button.top + button.height / 2;
        viewer.hidden = false;
        documentRoot.setAttribute('data-ppdb-brochure-open', '');
        hero.inert = true;
        if (footer) footer.inert = true;
        reader.scrollTop = 0;
        onOpenChange(true);
        loadImage();

        if (motion.matches || !portal || (!gsap && !portal.animate)) {
            reveal();
            return;
        }
        prepareMotion();
        viewer.dataset.phase = 'opening';
        documentRoot.setAttribute('data-ppdb-transition', '');
        stopTransition = consumePpdbPage({ root, portal, x, y, gsap, complete: reveal });
    }

    function close(restoreFocus) {
        if (viewer.hidden) return;
        finishTransition();
        viewer.hidden = true;
        delete viewer.dataset.phase;
        documentRoot.removeAttribute('data-ppdb-brochure-open');
        hero.inert = false;
        if (footer) footer.inert = false;
        onOpenChange(false);
        if (restoreFocus) trigger.focus({ preventScroll: true });
    }

    function prepare() {
        prepareMotion();
        loadImage();
    }

    trigger.addEventListener('pointerenter', prepare, { signal, once: true });
    trigger.addEventListener('pointerdown', prepare, { signal, once: true });
    trigger.addEventListener('focusin', prepare, { signal, once: true });
    trigger.addEventListener('click', open, { signal });
    back?.addEventListener('click', () => close(true), { signal });
    reader.addEventListener('click', event => {
        if (event.target === reader && !back?.getClientRects().length) close(true);
    }, { signal });
    function finishOpening() {
        if (viewer.dataset.phase === 'opening') reveal();
    }
    motion.addEventListener('change', finishOpening, { signal });
    window.addEventListener('resize', finishOpening, { signal });
    window.addEventListener('pagehide', finishOpening, { signal });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !event.defaultPrevented && !documentRoot.hasAttribute('data-landing-menu-open')) close(true);
    }, { signal });

    return {
        dispose() {
            close(false);
            lifecycle.abort();
        },
    };
}
