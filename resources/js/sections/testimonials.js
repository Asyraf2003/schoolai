import { mountTestimonialsWall } from './testimonials-wall.js';

export function mountTestimonials(root) {
    if (!root) return { suspend() {}, resume() {}, dispose() {} };

    const lifecycle = new AbortController();
    const { signal } = lifecycle;
    for (const button of root.querySelectorAll('[data-testimonial-translate]')) {
        button.parentElement.setAttribute('data-testimonial-translate-ready', '');
        button.hidden = false;
    }
    const wall = mountTestimonialsWall(root, signal);
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    let touchCard;
    let activeCard;
    let timer;

    function clear() {
        clearTimeout(timer);
        activeCard?.removeAttribute('data-testimonial-lit');
        activeCard = null;
        touchCard = null;
    }

    root.addEventListener('pointerdown', event => {
        touchCard = event.pointerType === 'touch' ? event.target.closest('[data-testimonial-card]') : null;
    }, { signal });
    root.addEventListener('pointercancel', () => { touchCard = null; }, { signal });
    root.addEventListener('keydown', () => { touchCard = null; }, { signal });

    root.addEventListener('click', event => {
        const translate = event.target.closest('[data-testimonial-translate]');
        if (translate && !translate.hidden) {
            const pointerActivation = event.detail > 0 || event.pointerType === 'touch'
                || (touchCard && touchCard === translate.closest('[data-testimonial-card]'));
            clear();
            const excerpt = translate.parentElement;
            const quote = excerpt.querySelector('[data-testimonial-quote]');
            quote.lang = document.documentElement.lang;
            quote.dir = document.documentElement.dir;
            quote.firstElementChild.textContent = translate.dataset.testimonialTranslate;
            // Pointer activation must not leave the motion controller focus-paused.
            // Keyboard and assistive activation retain a readable focus target.
            if (pointerActivation && document.activeElement === translate) translate.blur();
            excerpt.setAttribute('data-testimonial-translated', '');
            excerpt.removeAttribute('data-testimonial-translate-ready');
            translate.hidden = true;
            wall.resize();
            if (!pointerActivation) {
                quote.tabIndex = -1;
                quote.focus({ preventScroll: true });
            }
            return;
        }

        const card = event.target.closest('[data-testimonial-card]');
        const link = event.target.closest('[data-testimonial-link]');
        // WebKit can label the click following a touch pointer as mouse.
        const touch = event.pointerType === 'touch' || touchCard === card;
        touchCard = null;

        if (!card || !touch || !event.detail || event.defaultPrevented || event.button !== 0
            || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey || motion.matches) {
            if (card) clear();
            return;
        }

        if (link) event.preventDefault();
        if (activeCard === card) return;
        clear();
        activeCard = card;
        card.setAttribute('data-testimonial-lit', '');
        timer = setTimeout(() => {
            clear();
            if (link?.isConnected) window.location.assign(link.href);
        }, 700);
    }, { signal });

    document.addEventListener('visibilitychange', () => { if (document.hidden) clear(); }, { signal });
    motion.addEventListener('change', clear, { signal });

    return {
        suspend() {
            clear();
            const active = document.activeElement;
            if (active?.blur && root.contains?.(active)) active.blur();
            wall.suspend();
        },
        resume() {
            clear();
            wall.resume();
        },
        dispose() { clear(); lifecycle.abort(); },
    };
}
