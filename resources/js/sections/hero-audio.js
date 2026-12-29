// Scroll-linked volume ducking for persistent Hero audio across the landing page.
export const HERO_AUDIO_MAX_VOLUME = 1;
export const HERO_AUDIO_MIN_VOLUME = 0.5;
export const HERO_AUDIO_STEP = 0.02;

export function heroAudioVolumeForRect(heroRect, aboutRect = null) {
    if (!heroRect) return HERO_AUDIO_MAX_VOLUME;
    const startTop = heroRect.top ?? 0;
    const span = aboutRect && Number.isFinite(aboutRect.top)
        ? Math.max(1, aboutRect.top - startTop)
        : Math.max(1, heroRect.height || 1);
    const progress = Math.max(0, Math.min(1, -startTop / span));
    const raw = HERO_AUDIO_MAX_VOLUME - (HERO_AUDIO_MAX_VOLUME - HERO_AUDIO_MIN_VOLUME) * progress;
    return Math.round(raw * 100) / 100;
}

export function stepVolume(current, target, step = HERO_AUDIO_STEP) {
    const safeStep = Math.max(0.005, step);
    const clampedTarget = Math.max(0, Math.min(1, target));
    const delta = clampedTarget - current;
    if (Math.abs(delta) <= safeStep) return Math.round(clampedTarget * 100) / 100;
    const next = current + Math.sign(delta) * safeStep;
    return Math.round(Math.max(0, Math.min(1, next)) * 100) / 100;
}

export function createHeroAudioDucker({ root, targetSection, getVideo }) {
    let active = false;
    let suspended = false;
    let disposed = false;
    let frame = 0;
    let current = HERO_AUDIO_MAX_VOLUME;
    let target = HERO_AUDIO_MAX_VOLUME;

    function applyVolume(value) {
        const video = getVideo();
        if (!video) return;
        try { video.volume = value; } catch { /* iOS Safari keeps volume read-only. */ }
    }

    function measure() {
        target = heroAudioVolumeForRect(
            root?.getBoundingClientRect?.() ?? null,
            targetSection?.getBoundingClientRect?.() ?? null,
        );
    }

    function stop() {
        cancelAnimationFrame(frame);
        frame = 0;
    }

    function tick() {
        frame = 0;
        if (disposed || suspended || !active) return;
        measure();
        current = stepVolume(current, target);
        applyVolume(current);
        if (current !== target) frame = requestAnimationFrame(tick);
    }

    function schedule() {
        if (disposed || suspended || !active || frame) return;
        frame = requestAnimationFrame(tick);
    }

    const onScroll = () => {
        if (!active || suspended || disposed) return;
        schedule();
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });

    return {
        sync(nextActive) {
            const wasActive = active;
            active = Boolean(nextActive);
            if (!active) {
                stop();
                return;
            }
            measure();
            if (!wasActive) {
                current = target;
                applyVolume(current);
                return;
            }
            if (current !== target) schedule();
            else applyVolume(current);
        },
        suspend() { suspended = true; stop(); },
        resume() { suspended = false; if (active) schedule(); },
        dispose() {
            disposed = true;
            stop();
            window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', onScroll);
        },
    };
}
