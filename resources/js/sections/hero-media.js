// HTMLMediaElement adapter. Only this boundary calls load/play/pause.
import { canSeekToOffset, isBeforeOffset, seekToOffset, shouldWrapOffset, startOffset } from './hero-offset.js';

export function createHeroMedia(slides, { onEnded, onAudioBlocked, onFailure }) {
    const removers = [];
    const failed = new Set();
    const deadlines = new Map();
    const pendingStarts = new Map();
    let version = 0;
    let disposed = false;
    let appliedPolicy = null;
    const hasBrowser = typeof document !== 'undefined' && typeof window !== 'undefined';
    let pageReady = !hasBrowser;
    let pendingState = null;
    let lastState = null;
    let hydrateTimer = 0;
    const videos = slides.map(slide => slide.querySelector('video'));
    const listen = (target, event, callback, options) => {
        target.addEventListener(event, callback, options);
        removers.push(() => target.removeEventListener(event, callback, options));
    };
    const armHydration = () => {
        if (disposed || pageReady) return;
        const finish = () => {
            hydrateTimer = 0;
            if (disposed) return;
            pageReady = true;
            if (pendingState) { const next = pendingState; pendingState = null; sync(next); }
        };
        if (typeof window.requestIdleCallback === 'function') {
            hydrateTimer = window.setTimeout(() => window.requestIdleCallback(finish, { timeout: 1000 }), 400);
        } else {
            hydrateTimer = window.setTimeout(finish, 400);
        }
    };
    if (hasBrowser) {
        if (document.readyState === 'complete') armHydration();
        else listen(window, 'load', armHydration, { once: true });
    }
    const startPlay = (video, index, state, token) => {
        const muted = !state.audio || state.index !== index;
        if (video.muted !== muted) video.muted = muted;
        video.play()?.catch(() => {
            if (disposed || token !== version) return;
            slides[index].dataset.playing = 'false';
            failed.add(index);
            if (state.audio) onAudioBlocked();
            onFailure(index);
        });
    };
    const flushPendingStart = (video, index, offset) => {
        if (isBeforeOffset(video, offset)) return;
        const pending = pendingStarts.get(index);
        if (!pending) return;
        pendingStarts.delete(index);
        if (disposed || pending.token !== version || !lastState?.canPlay || lastState.index !== index || failed.has(index)) return;
        startPlay(video, index, lastState, pending.token);
    };
    videos.forEach((video, index) => {
        if (!video) return;
        const offset = startOffset(video);
        const fail = () => {
            if (!video.dataset.hydrated) return;
            pendingStarts.delete(index);
            clearTimeout(deadlines.get(index));
            deadlines.delete(index);
            failed.add(index);
            video.pause();
            slides[index].dataset.playing = 'false';
            onFailure(index);
        };
        const syncReadyState = () => {
            if (canSeekToOffset(video, offset) && !video.seeking && (Number(video.currentTime) || 0) < offset - 0.25) {
                seekToOffset(video, offset);
                return;
            }
            flushPendingStart(video, index, offset);
            if (!video.paused && !isBeforeOffset(video, offset) && video.readyState >= 2) {
                slides[index].dataset.playing = 'true';
            }
        };
        listen(video, 'loadedmetadata', () => {
            if (canSeekToOffset(video, offset) && (Number(video.currentTime) || 0) < offset - 0.25) seekToOffset(video, offset);
            syncReadyState();
        });
        listen(video, 'playing', () => {
            clearTimeout(deadlines.get(index)); deadlines.delete(index);
            if (isBeforeOffset(video, offset)) { if (!video.seeking) seekToOffset(video, offset); return; }
            slides[index].dataset.playing = 'true';
        });
        listen(video, 'seeked', syncReadyState);
        listen(video, 'timeupdate', () => {
            if (shouldWrapOffset(video, offset, slides.length === 1)) { seekToOffset(video, offset); return; }
            syncReadyState();
        });
        const waiting = () => {
            if (video.paused || video.readyState >= 3) return;
            slides[index].dataset.playing = 'false';
            if (!deadlines.has(index)) deadlines.set(index, setTimeout(() => {
                deadlines.delete(index);
                if (!video.paused && video.readyState < 3) fail();
            }, 8000));
        };
        listen(video, 'waiting', waiting);
        listen(video, 'stalled', waiting);
        listen(video, 'error', fail);
        video.querySelectorAll('source').forEach(source => listen(source, 'error', fail));
        listen(video, 'ended', () => {
            if (slides.length === 1 && canSeekToOffset(video, offset)) {
                seekToOffset(video, offset);
                if (!disposed && lastState?.canPlay && lastState.index === index && !failed.has(index)) startPlay(video, index, lastState, version);
                return;
            }
            onEnded(index);
        });
    });
    function sync(state) {
        lastState = state;
        const policy = `${state.index}:${state.audio}:${state.canPlay}`;
        const needsResume = state.canPlay && videos[state.index]?.paused && !pendingStarts.has(state.index) && !failed.has(state.index);
        if (disposed || (policy === appliedPolicy && !needsResume)) return;
        appliedPolicy = policy;
        const token = ++version;
        videos.forEach((video, index) => {
            if (!video) return;
            const offset = startOffset(video);
            const active = state.index === index;
            const loop = slides.length === 1;
            if (video.loop !== loop) video.loop = loop;
            if (!active || !state.canPlay || failed.has(index)) {
                pendingStarts.delete(index);
                clearTimeout(deadlines.get(index)); deadlines.delete(index);
                if (!video.muted) video.muted = true;
                video.pause();
                if (!active) { slides[index].dataset.playing = 'false'; try { video.currentTime = offset; } catch {} }
                return;
            }
            if (!video.dataset.hydrated) {
                if (!pageReady) { pendingState = state; appliedPolicy = null; return; }
                video.querySelectorAll('source[data-src]').forEach(source => {
                    source.src = offset > 0 ? `${source.dataset.src}#t=${offset}` : source.dataset.src;
                });
                video.dataset.hydrated = 'true';
                video.preload = 'metadata';
                video.load();
                deadlines.set(index, setTimeout(() => {
                    deadlines.delete(index);
                    if (video.readyState < 3) { failed.add(index); video.pause(); slides[index].dataset.playing = 'false'; onFailure(index); }
                }, 8000));
            }
            if (canSeekToOffset(video, offset) && video.readyState >= 1 && (Number(video.currentTime) || 0) < offset - 0.25) seekToOffset(video, offset);
            if (isBeforeOffset(video, offset)) {
                if (!video.muted) video.muted = true;
                video.pause();
                pendingStarts.set(index, { token });
                return;
            }
            pendingStarts.delete(index);
            startPlay(video, index, state, token);
        });
    }
    return {
        sync,
        activeVideo: index => videos[index] ?? null,
        isVideo: index => Boolean(videos[index]),
        failed: index => failed.has(index),
        retry(index) { failed.delete(index); appliedPolicy = null; },
        dispose() { disposed = true; version++; pendingStarts.clear(); clearTimeout(hydrateTimer); deadlines.forEach(clearTimeout); deadlines.clear(); videos.forEach(video => video?.pause()); removers.forEach(remove => remove()); },
    };
}
