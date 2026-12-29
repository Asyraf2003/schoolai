// Subtle Web Audio tactile click feedback for interactive landing controls.
const INTERACTIVE_SELECTOR = 'a[href], button:not(:disabled), summary, [role="button"], input:not(:disabled), select:not(:disabled), textarea:not(:disabled), label[for]';

export function isInteractiveClickTarget(target) {
    if (!target || typeof target.closest !== 'function') return false;
    const control = target.closest(INTERACTIVE_SELECTOR);
    if (!control) return false;
    return control.getAttribute?.('aria-disabled') !== 'true' && !control.disabled;
}

function playTactileClick(context) {
    const now = context.currentTime;
    const duration = 0.036;
    const master = context.createGain();
    master.gain.setValueAtTime(0.0001, now);
    master.gain.exponentialRampToValueAtTime(0.95, now + 0.0015);
    master.gain.exponentialRampToValueAtTime(0.55, now + 0.009);
    master.gain.exponentialRampToValueAtTime(0.0001, now + duration);
    master.connect(context.destination);

    const osc = context.createOscillator();
    osc.type = 'triangle';
    osc.frequency.setValueAtTime(920, now);
    osc.frequency.exponentialRampToValueAtTime(240, now + 0.022);
    osc.connect(master);
    osc.start(now);
    osc.stop(now + duration);
    osc.onended = () => {
        try { osc.disconnect(); master.disconnect(); } catch { /* Already disconnected. */ }
    };
}

export function mountClickSound(root = document) {
    const AudioCtx = typeof window !== 'undefined'
        ? (window.AudioContext || window.webkitAudioContext)
        : null;
    if (!AudioCtx || !root) return { suspend() {}, resume() {}, dispose() {} };

    let context = null;
    let suspended = false;
    let disposed = false;

    function ensureContext() {
        if (disposed || suspended) return null;
        if (!context) {
            try { context = new AudioCtx(); } catch { return null; }
        }
        return context;
    }

    function trigger() {
        if (disposed || suspended || document.hidden) return;
        const ctx = ensureContext();
        if (!ctx) return;
        if (ctx.state === 'suspended') {
            ctx.resume().then(() => {
                if (!disposed && !suspended && ctx.state === 'running') playTactileClick(ctx);
            }).catch(() => {});
            return;
        }
        if (ctx.state === 'running') playTactileClick(ctx);
    }

    const onClick = event => {
        if (event.defaultPrevented && !isInteractiveClickTarget(event.target)) return;
        if (!isInteractiveClickTarget(event.target)) return;
        trigger();
    };

    root.addEventListener('click', onClick, true);

    return {
        suspend() {
            suspended = true;
            if (context && context.state === 'running') context.suspend().catch(() => {});
        },
        resume() { suspended = false; },
        dispose() {
            disposed = true;
            root.removeEventListener('click', onClick, true);
            if (context) {
                const closing = context;
                context = null;
                closing.close().catch(() => {});
            }
        },
    };
}
