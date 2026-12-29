import { mountCursor } from './sections/cursor.js';
import { mountHeader } from './sections/header.js';
import { mountFooterHover } from './sections/footer-hover.js';
import { mountSpmbUi } from './spmb/ui-controller.js';
import { mountSpmbBrochure } from './spmb/brochure.js';

const main = document.querySelector('[data-spmb-page]');
const hero = document.querySelector('[data-spmb-hero]');
const footer = document.querySelector('[data-footer-v2]');
const cursor = mountCursor();
const footerHover = mountFooterHover(footer);

let scene = null;
let aborted = false;
let menuOpen = false;
let brochureOpen = false;

function syncSceneSuspension() {
    scene?.setModalSuspended(menuOpen || brochureOpen);
}

const header = mountHeader(document.querySelector('[data-header]'), {
    requestAudio: () => {},
    heroBoundary: () => hero?.getBoundingClientRect().bottom ?? -1,
    modalChanged(open) {
        if (!main) return;
        menuOpen = open;
        main.inert = open;
        if (open) main.setAttribute('aria-hidden', 'true');
        else main.removeAttribute('aria-hidden');
        syncSceneSuspension();
    },
});

const brochure = mountSpmbBrochure(main, {
    footer,
    renderScene: () => scene?.renderSnapshot(),
    onOpenChange(open) {
        brochureOpen = open;
        syncSceneSuspension();
    },
});

const ui = mountSpmbUi(main, {
    onStateChange(nextState) {
        scene?.setState(nextState);
    },
});

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function bootDeferredScene() {
    if (aborted || !main || reducedMotion.matches) {
        if (main && reducedMotion.matches) main.dataset.sceneState = 'reduced-motion';
        return;
    }
    main.dataset.sceneState = 'loading';
    import('./spmb/scene-controller.js')
        .then(({ mountSpmbScene }) => {
            if (aborted || reducedMotion.matches) return;
            scene = mountSpmbScene({
                root: main,
                stage: main.querySelector('[data-spmb-stage]'),
                canvas: main.querySelector('[data-spmb-canvas]'),
                hitZone: main.querySelector('[data-spmb-stage-hit]'),
                initialState: ui.snapshot(),
                onSelectMode: mode => ui.selectMode(mode, true),
                onSelectDimension: key => ui.selectDimension(key, true),
            });
            syncSceneSuspension();
        })
        .catch(() => {
            if (main) main.dataset.sceneState = 'fallback';
        });
}

if (typeof window.requestIdleCallback === 'function') {
    window.requestIdleCallback(bootDeferredScene, { timeout: 900 });
} else {
    requestAnimationFrame(() => setTimeout(bootDeferredScene, 40));
}

reducedMotion.addEventListener?.('change', event => {
    if (event.matches) {
        scene?.dispose();
        scene = null;
        if (main) main.dataset.sceneState = 'reduced-motion';
    } else if (!scene) {
        bootDeferredScene();
    }
});

window.addEventListener('pagehide', event => {
    ui.suspend();
    footerHover.suspend();
    scene?.suspend();
    if (!event.persisted) {
        aborted = true;
        brochure.dispose();
        scene?.dispose();
        ui.dispose();
        footerHover.dispose();
        header.dispose();
        cursor.dispose();
    }
});

window.addEventListener('pageshow', event => {
    if (event.persisted) {
        ui.resume();
        footerHover.resume();
        scene?.resume();
    }
});
