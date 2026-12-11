// Rotate the visible layers at different speeds around one point in the viewport.
export function consumePpdbPage({ root, portal, x, y, gsap, complete }) {
    const stage = root.querySelector('[data-ppdb-stage]');
    const surfaces = [
        ...stage.querySelectorAll('.ppdb__canvas, .ppdb__poster'),
        root.querySelector('.ppdb-hero__copy'),
        ...root.querySelectorAll('[data-ppdb-hero-actions] a'),
        document.querySelector('[data-header]'),
    ].filter(Boolean);
    const animations = [];
    const timeline = gsap?.timeline({ onComplete: complete });
    const diagonal = Math.hypot(window.innerWidth, window.innerHeight);
    portal.style.left = `${x}px`;
    portal.style.top = `${y}px`;

    for (const surface of surfaces) {
        const box = surface.getBoundingClientRect();
        const dx = x - box.left;
        const dy = y - box.top;
        const distance = Math.hypot(dx - box.width / 2, dy - box.height / 2);
        const radius = Math.min(1, distance / diagonal);
        const turn = Math.round(170 - radius * 75);
        const delay = .035 + radius * .085;
        surface.style.transformOrigin = `${dx}px ${dy}px`;
        if (timeline) {
            timeline.to(surface, { rotation: turn * .24, scale: .59, duration: .32, ease: 'power2.in' }, delay)
                .to(surface, { rotation: turn, scale: .012, opacity: 0, duration: .28, ease: 'power1.in' }, delay + .32);
        } else {
            animations.push(surface.animate([
                { transform: 'none', opacity: getComputedStyle(surface).opacity },
                { transform: `rotate(${turn * .24}deg) scale(.59)`, offset: .53 },
                { transform: `rotate(${turn}deg) scale(.012)`, opacity: 0 },
            ], { duration: 600, delay: delay * 1000, easing: 'ease-in', fill: 'both' }));
        }
    }

    if (timeline) {
        timeline.to(stage, { opacity: 0, duration: .5, ease: 'power1.inOut' }, .16)
            .fromTo(portal, { scale: .025, rotation: -40, opacity: 0 }, { scale: 1, rotation: 25, opacity: 1, duration: .22, ease: 'power2.out' }, 0)
            .to(portal, { rotation: 145, duration: .33, ease: 'power1.in' }, .22)
            .to(portal, { rotation: 245, scale: .012, opacity: 0, duration: .19, ease: 'power1.in' }, .55);
    } else {
        animations.push(stage.animate([{ opacity: 1 }, { opacity: 0 }], { delay: 160, duration: 500, fill: 'both' }));
        const collapse = portal.animate([
            { transform: 'rotate(-40deg) scale(.025)', opacity: 0 },
            { transform: 'rotate(25deg) scale(1)', opacity: 1, offset: .3 },
            { transform: 'rotate(145deg) scale(1)', opacity: 1, offset: .74 },
            { transform: 'rotate(245deg) scale(.012)', opacity: 0 },
        ], { duration: 740, fill: 'both' });
        animations.push(collapse);
        collapse.onfinish = complete;
    }

    return () => {
        timeline?.kill();
        for (const animation of animations) {
            animation.onfinish = null;
            animation.cancel();
        }
        if (gsap) gsap.set([...surfaces, stage, portal], { clearProps: 'transform,opacity' });
        surfaces.forEach(surface => surface.style.removeProperty('transform-origin'));
        portal.style.removeProperty('left');
        portal.style.removeProperty('top');
    };
}
