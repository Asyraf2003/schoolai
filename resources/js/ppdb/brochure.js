const OUTLINE_DURATION = 210;

function createWall(wall) {
    const portrait = window.matchMedia('(orientation: portrait)').matches;
    const columns = portrait ? 5 : 8;
    const rows = portrait ? 13 : 8;
    const width = 100 / columns;
    const height = 100 / rows;
    const pileWidth = columns * 3;
    const total = rows * columns + Math.floor(rows / 2);
    const bricks = document.createDocumentFragment();
    wall.style.setProperty('--brick-width', `${width}%`);
    wall.style.setProperty('--brick-height', `${height}%`);

    let index = 0;
    for (let row = 0; row < rows; row++) {
        const stagger = row % 2;
        for (let column = 0; column < columns + stagger; column++) {
            const brick = document.createElement('span');
            const x = (column - stagger * .5) * width;
            const y = row * height;
            const pileIndex = (index * 7) % pileWidth;
            const layer = Math.floor((total - index - 1) / pileWidth);
            const destinationX = (pileIndex + .5 + (layer % 2) * .2) * 100 / pileWidth;
            const destinationY = 99.3 - layer * 1.1;
            brick.className = 'ppdb-brick';
            brick.style.setProperty('--brick-x', `${x}%`);
            brick.style.setProperty('--brick-y', `${y}%`);
            brick.style.setProperty('--brick-pile-x', `${destinationX}%`);
            brick.style.setProperty('--brick-pile-y', `${destinationY}%`);
            brick.style.setProperty('--brick-drift', `${destinationX - x - width / 2}vw`);
            brick.style.setProperty('--brick-drop', destinationY - y - height / 2);
            brick.style.setProperty('--brick-turn', `${(index * 17) % 31 - 15}deg`);
            brick.style.setProperty('--brick-delay', `${(rows - 1 - row) * 17 + (column % 3) * 23}ms`);
            bricks.append(brick);
            index++;
        }
    }
    wall.replaceChildren(bricks);
}

export function mountPpdbBrochure(root, { footer, onOpenChange }) {
    const viewer = root?.querySelector('[data-ppdb-brochure]');
    const trigger = root?.querySelector('[data-ppdb-brochure-trigger]');
    if (!viewer || !trigger) return { dispose() {} };

    const hero = trigger.closest('[data-ppdb-hero]');
    const back = viewer.querySelector('[data-ppdb-brochure-back]');
    const reader = viewer.querySelector('[data-ppdb-brochure-reader]');
    const template = viewer.querySelector('[data-ppdb-brochure-template]');
    const wall = viewer.querySelector('[data-ppdb-bricks]');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const documentRoot = document.documentElement;
    const lifecycle = new AbortController();
    const { signal } = lifecycle;
    let timer = 0;
    let image;

    function loadImage() {
        if (image && viewer.dataset.imageState !== 'error') return;
        image?.remove();
        image = template.content.firstElementChild.cloneNode(true);
        viewer.dataset.imageState = 'loading';
        image.addEventListener('load', () => { viewer.dataset.imageState = 'ready'; }, { signal, once: true });
        image.addEventListener('error', () => { viewer.dataset.imageState = 'error'; }, { signal, once: true });
        reader.prepend(image);
    }

    function reveal() {
        viewer.dataset.phase = 'open';
        if (!documentRoot.hasAttribute('data-landing-menu-open')) back.focus({ preventScroll: true });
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
            createWall(wall);
            viewer.dataset.phase = 'outline';
            timer = window.setTimeout(reveal, OUTLINE_DURATION);
        }
    }

    function close(restoreFocus) {
        if (viewer.hidden) return;
        window.clearTimeout(timer);
        viewer.hidden = true;
        delete viewer.dataset.phase;
        wall.replaceChildren();
        documentRoot.removeAttribute('data-ppdb-brochure-open');
        hero.inert = false;
        if (footer) footer.inert = false;
        onOpenChange(false);
        if (restoreFocus) trigger.focus({ preventScroll: true });
    }

    trigger.addEventListener('click', open, { signal });
    back.addEventListener('click', () => close(true), { signal });
    wall.addEventListener('animationend', event => {
        if (event.animationName === 'ppdb-brick-drop') event.target.setAttribute('data-settled', '');
    }, { signal });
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
