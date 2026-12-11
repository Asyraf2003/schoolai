// Single page-level Three.js WebGL director with capability ladder, RTL framing, & full disposal.
import { THREE } from './three-subset.js';
import { createStudioLighting } from './scene-lighting.js';
import { createAstrolabeSculpture } from './scene-sculpture.js';
import { mountSceneInput } from './scene-input.js';

export function mountPpdbScene({ root, stage, canvas, hitZone, initialState, onSelectMode, onSelectDimension }) {
    if (!root || !stage || !canvas) return null;

    let gl;
    try {
        gl = canvas.getContext('webgl2', { alpha: true, antialias: true, powerPreference: 'default' })
            || canvas.getContext('webgl', { alpha: true, antialias: true });
    } catch {
        gl = null;
    }
    if (!gl) {
        root.dataset.sceneState = 'fallback';
        return null;
    }

    const coarse = window.matchMedia('(pointer: coarse)').matches;
    const lowCores = (navigator.hardwareConcurrency || 4) <= 4;
    const tier = coarse || lowCores ? 2 : 3;
    const maxDpr = tier === 2 ? 1.5 : 2;

    const renderer = new THREE.WebGLRenderer({ canvas, context: gl, alpha: true, antialias: true });
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 40);
    camera.position.set(0, 0, 6.4);

    const lighting = createStudioLighting(THREE, renderer, scene);
    const sculpture = createAstrolabeSculpture(THREE, {
        moteCount: tier === 2 ? 110 : 220,
        highDetail: tier === 3,
    });
    scene.add(sculpture.root);

    const lifecycle = new AbortController();
    const { signal } = lifecycle;
    let state = { mode: 'overview', dimension: 'spiritual', scrollProgress: 0, ...initialState };
    let bounds = { width: 1, height: 1, desktop: false, rtl: false, hitCenterY: 0 };
    let suspended = document.hidden;
    let modalSuspended = false;
    let contextLost = false;
    let disposed = false;
    let frame = 0;
    let lastTime = performance.now();
    let paintedOnce = false;

    const input = mountSceneInput({
        stage, hitZone, camera,
        raycaster: new THREE.Raycaster(),
        pointerNdc: new THREE.Vector2(),
        sculpture,
        getBounds: () => bounds,
        getState: () => state,
        onSelectMode,
        onSelectDimension,
        signal,
    });

    function measure() {
        const box = stage.getBoundingClientRect();
        const width = Math.max(1, box.width);
        const height = Math.max(1, box.height);
        const hitBox = hitZone?.getBoundingClientRect();
        bounds = {
            width, height,
            desktop: width >= 1024,
            rtl: document.documentElement.dir === 'rtl',
            hitCenterY: hitBox ? ((box.height * 0.5 - (hitBox.top + hitBox.height * 0.46)) / box.height) * 2.4 : 0,
        };
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxDpr));
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    }

    function schedule() {
        if (!frame && !disposed && !suspended && !modalSuspended && !contextLost) {
            frame = requestAnimationFrame(renderFrame);
        }
    }
    function stopLoop() { cancelAnimationFrame(frame); frame = 0; }

    function renderFrame(now) {
        frame = 0;
        if (disposed || suspended || modalSuspended || contextLost) return;
        const dt = Math.min(0.05, Math.max(0.001, (now - lastTime) / 1000));
        lastTime = now;
        const time = now * 0.001;
        const damp = 1 - Math.exp(-5 * dt);

        input.step(dt);

        const sign = bounds.rtl ? -1 : 1;
        const targetX = bounds.desktop ? sign * (1.28 - state.scrollProgress * 0.25) : 0;
        const targetY = bounds.desktop
            ? -0.05 + Math.sin(state.scrollProgress * Math.PI) * 0.18
            : THREE.MathUtils.lerp(THREE.MathUtils.clamp(bounds.hitCenterY, -0.65, 0.65), 0.35, Math.min(1, state.scrollProgress * 2.4));
        const targetZ = bounds.desktop ? 6.15 : 6.95;

        sculpture.root.position.x = THREE.MathUtils.lerp(sculpture.root.position.x, targetX, damp);
        sculpture.root.position.y = THREE.MathUtils.lerp(sculpture.root.position.y, targetY, damp);
        camera.position.z = THREE.MathUtils.lerp(camera.position.z, targetZ, damp);

        const targetRotY = input.drag.angleY + input.pointer.x * 0.28 + state.scrollProgress * 1.15
            + (state.mode === 'brochure' ? sign * .38 : 0);
        const targetRotX = input.drag.angleX + input.pointer.y * 0.18;
        sculpture.root.rotation.y = THREE.MathUtils.lerp(sculpture.root.rotation.y, targetRotY, damp);
        sculpture.root.rotation.x = THREE.MathUtils.lerp(sculpture.root.rotation.x, targetRotX, damp);

        lighting.update(state.mode, dt);
        sculpture.update({ time, dt, mode: state.mode, dimension: state.dimension, dragVelocity: input.drag.velocity });
        renderer.render(scene, camera);

        if (!paintedOnce) {
            paintedOnce = true;
            root.dataset.webglReady = 'true';
            root.dataset.sceneState = 'active';
            root.dataset.sceneTier = String(tier);
        }
        schedule();
    }

    canvas.addEventListener('webglcontextlost', event => {
        event.preventDefault();
        contextLost = true;
        stopLoop();
        delete root.dataset.webglReady;
        root.dataset.sceneState = 'fallback';
    }, { signal });

    canvas.addEventListener('webglcontextrestored', () => {
        contextLost = false;
        paintedOnce = false;
        measure();
        lastTime = performance.now();
        schedule();
    }, { signal });

    document.addEventListener('visibilitychange', () => {
        suspended = document.hidden;
        if (suspended) stopLoop();
        else { lastTime = performance.now(); schedule(); }
    }, { signal });

    const resizeObserver = typeof ResizeObserver === 'function' ? new ResizeObserver(() => measure()) : null;
    resizeObserver?.observe(stage);
    window.addEventListener('resize', measure, { signal, passive: true });

    measure();
    schedule();

    return {
        renderSnapshot() { if (paintedOnce && !contextLost) renderer.render(scene, camera); },
        setState(nextState) { state = { ...state, ...nextState }; },
        setModalSuspended(open) {
            modalSuspended = open;
            if (open) stopLoop();
            else { lastTime = performance.now(); schedule(); }
        },
        suspend() { suspended = true; stopLoop(); },
        resume() { suspended = document.hidden; lastTime = performance.now(); measure(); schedule(); },
        dispose() {
            if (disposed) return;
            disposed = true;
            stopLoop();
            lifecycle.abort();
            resizeObserver?.disconnect();
            sculpture.dispose();
            lighting.dispose();
            renderer.dispose();
            delete root.dataset.webglReady;
        },
    };
}
