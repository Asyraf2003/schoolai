// Semantic DOM state owner for PPDB modes, 4-dimension ring selector, chapters, and mobile dock.
export function mountPpdbUi(root, { onStateChange } = {}) {
    if (!root) return { selectMode() {}, selectDimension() {}, suspend() {}, resume() {}, dispose() {} };

    const modeButtons = [...root.querySelectorAll('[data-ppdb-mode-btn]')];
    const dimensionButtons = [...root.querySelectorAll('[data-ppdb-dimension-btn]')];
    const dimensionCards = [...root.querySelectorAll('[data-ppdb-dimension-card]')];
    const chapters = [...root.querySelectorAll('[data-ppdb-chapter]')];
    const dock = document.querySelector('[data-ppdb-dock]');
    const heroActions = root.querySelector('[data-ppdb-hero-actions]');
    const finalBanner = root.querySelector('[data-ppdb-final]');
    const lifecycle = new AbortController();
    const { signal } = lifecycle;

    const state = {
        mode: root.dataset.sceneMode || 'overview',
        dimension: root.dataset.sceneDimension || 'spiritual',
        chapter: 'overview',
        scrollProgress: 0,
    };
    let manualMode = false;
    let hoveredMode;
    let focusedMode;
    let scrollFrame = 0;
    let heroVisible = true;
    let finalVisible = false;

    function snapshot() {
        return { ...state, mode: hoveredMode ?? focusedMode ?? state.mode };
    }

    function notify() {
        const next = snapshot();
        root.dataset.sceneMode = next.mode;
        root.dataset.sceneDimension = state.dimension;
        root.dataset.sceneChapter = state.chapter;
        onStateChange?.(next);
    }

    function selectMode(mode, manual = true) {
        if (!mode) return;
        manualMode = manual;
        state.mode = mode;
        modeButtons.forEach(button => {
            button.setAttribute('aria-pressed', String(button.dataset.ppdbModeBtn === mode));
        });
        notify();
    }

    function selectDimension(dimensionKey, activateHolistic = false) {
        if (!dimensionKey) return;
        state.dimension = dimensionKey;
        if (activateHolistic) state.mode = 'holistic';
        dimensionButtons.forEach(button => {
            button.setAttribute('aria-pressed', String(button.dataset.ppdbDimensionBtn === dimensionKey));
        });
        dimensionCards.forEach(card => {
            if (card.dataset.ppdbDimensionCard === dimensionKey) card.dataset.active = 'true';
            else delete card.dataset.active;
        });
        notify();
    }

    modeButtons.forEach(button => {
        button.addEventListener('click', () => selectMode(button.dataset.ppdbModeBtn, true), { signal });
    });

    dimensionButtons.forEach(button => {
        button.addEventListener('click', () => selectDimension(button.dataset.ppdbDimensionBtn, true), { signal });
    });

    root.querySelectorAll('[data-ppdb-hover-mode], [data-ppdb-pathway]').forEach(element => {
        const targetMode = element.dataset.ppdbHoverMode || element.dataset.ppdbPathway;
        element.addEventListener('pointerenter', event => {
            if (event.pointerType !== 'mouse') return;
            hoveredMode = targetMode;
            notify();
        }, { signal, passive: true });
        element.addEventListener('pointerleave', () => {
            if (hoveredMode !== targetMode) return;
            hoveredMode = undefined;
            notify();
        }, { signal, passive: true });
        element.addEventListener('focusin', () => {
            focusedMode = element.matches(':focus-visible') ? targetMode : undefined;
            notify();
        }, { signal });
        element.addEventListener('focusout', () => {
            if (focusedMode !== targetMode) return;
            focusedMode = undefined;
            notify();
        }, { signal });
    });

    const chapterObserver = typeof IntersectionObserver === 'function'
        ? new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const chapter = entry.target.dataset.ppdbChapter;
                state.chapter = chapter;
                if (chapter === 'overview' && !manualMode) selectMode('overview', false);
                else if (chapter === 'holistic') { state.mode = 'holistic'; notify(); }
                else if (chapter === 'assurance') { state.mode = 'assurance'; notify(); }
                else notify();
            });
        }, { rootMargin: '-28% 0px -42% 0px', threshold: 0.05 })
        : null;
    chapters.forEach(section => chapterObserver?.observe(section));

    const syncDock = () => {
        if (!dock) return;
        dock.dataset.visible = String(!heroVisible && !finalVisible);
    };
    const dockObserver = typeof IntersectionObserver === 'function' && dock
        ? new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.target === heroActions) heroVisible = entry.isIntersecting;
                if (entry.target === finalBanner) finalVisible = entry.isIntersecting;
            });
            syncDock();
        }, { threshold: 0.05 })
        : null;
    if (heroActions) dockObserver?.observe(heroActions);
    if (finalBanner) dockObserver?.observe(finalBanner);

    function updateScroll() {
        if (scrollFrame) return;
        scrollFrame = requestAnimationFrame(() => {
            scrollFrame = 0;
            const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
            state.scrollProgress = Math.max(0, Math.min(1, window.scrollY / max));
            onStateChange?.(snapshot());
        });
    }
    window.addEventListener('scroll', updateScroll, { signal, passive: true });
    window.addEventListener('resize', updateScroll, { signal, passive: true });

    return {
        selectMode,
        selectDimension,
        snapshot,
        suspend() { cancelAnimationFrame(scrollFrame); scrollFrame = 0; },
        resume() { updateScroll(); },
        dispose() {
            cancelAnimationFrame(scrollFrame);
            lifecycle.abort();
            chapterObserver?.disconnect();
            dockObserver?.disconnect();
        },
    };
}
