import { loadGsapLibrary } from '../sections/gsap-loader.js';

export function mountPpdbBrochure(root, { footer, onOpenChange }) {
    const viewer = root?.querySelector('[data-ppdb-brochure]');
    const trigger = root?.querySelector('[data-ppdb-brochure-trigger]');
    if (!viewer || !trigger) return { dispose() {} };

    const hero = trigger.closest('[data-ppdb-hero]');
    const back = document.querySelector('[data-ppdb-brochure-back]');
    const reader = viewer.querySelector('[data-ppdb-brochure-reader]');
    const template = viewer.querySelector('[data-ppdb-brochure-template]');
    const sweep = viewer.querySelector('[data-ppdb-brochure-sweep]');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const documentRoot = document.documentElement;
    const lifecycle = new AbortController();
    const { signal } = lifecycle;
    let gsap;
    let tween;
    let image;

    function loadImage() {
        if (image && viewer.dataset.imageState !== 'error') return;
        image?.remove();
        image = template.content.firstElementChild.cloneNode(true);
        viewer.dataset.imageState = 'loading';
        image.addEventListener('load', () => {
            viewer.dataset.imageState = 'ready';
            if (viewer.dataset.phase === 'open') animateImage();
        }, { signal, once: true });
        image.addEventListener('error', () => { viewer.dataset.imageState = 'error'; }, { signal, once: true });
        reader.prepend(image);
    }

    function prepareMotion() {
        if (!motion.matches && !gsap) {
            loadGsapLibrary('gsap', signal).then(library => { gsap = library; }).catch(() => {});
        }
    }

    function animateImage() {
        if (motion.matches || viewer.dataset.imageState !== 'ready') return;
        if (!gsap) {
            viewer.dataset.entrance = 'css';
            return;
        }
        viewer.dataset.entrance = 'gsap';
        tween = gsap.fromTo(image,
            { transformPerspective: 980, rotationX: -24, y: -20, scale: .94, opacity: 0 },
            { rotationX: 0, y: 0, scale: 1, opacity: 1, duration: .46, ease: 'power3.out',
                clearProps: 'transform,opacity', onComplete: () => { tween = undefined; } },
        );
    }

    function reveal() {
        viewer.dataset.phase = 'open';
        animateImage();
        if (!documentRoot.hasAttribute('data-landing-menu-open')) {
            const target = back?.getClientRects().length ? back : reader;
            target.focus({ preventScroll: true });
        }
    }

    function open(event) {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        if (!viewer.hidden) return;
        viewer.hidden = false;
        documentRoot.setAttribute('data-ppdb-brochure-open', '');
        hero.inert = true;
        if (footer) footer.inert = true;
        reader.scrollTop = 0;
        onOpenChange(true);
        loadImage();

        if (motion.matches) {
            reveal();
        } else {
            prepareMotion();
            viewer.dataset.phase = 'outline';
        }
    }

    function close(restoreFocus) {
        if (viewer.hidden) return;
        stopMotion();
        viewer.hidden = true;
        delete viewer.dataset.phase;
        documentRoot.removeAttribute('data-ppdb-brochure-open');
        hero.inert = false;
        if (footer) footer.inert = false;
        onOpenChange(false);
        if (restoreFocus) trigger.focus({ preventScroll: true });
    }

    function stopMotion() {
        if (tween) {
            tween.kill();
            gsap.set(image, { clearProps: 'transform,opacity' });
            tween = undefined;
        }
        delete viewer.dataset.entrance;
    }

    function finishWithoutMotion() {
        stopMotion();
        if (viewer.dataset.phase === 'outline') {
            viewer.dataset.phase = 'open';
            (back?.getClientRects().length ? back : reader).focus({ preventScroll: true });
        }
    }

    trigger.addEventListener('pointerenter', prepareMotion, { signal, once: true });
    trigger.addEventListener('focusin', prepareMotion, { signal, once: true });
    trigger.addEventListener('click', open, { signal });
    sweep.addEventListener('animationend', () => {
        if (viewer.dataset.phase === 'outline') reveal();
    }, { signal });
    back?.addEventListener('click', () => close(true), { signal });
    reader.addEventListener('click', event => {
        if (event.target === reader && !back?.getClientRects().length) close(true);
    }, { signal });
    motion.addEventListener('change', finishWithoutMotion, { signal });
    window.addEventListener('pagehide', finishWithoutMotion, { signal });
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
