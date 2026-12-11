// Touch (pan-y safe) drag inertia, fine-pointer parallax, and tap raycast adapter for PPDB 3D stage.
const MODES = ['overview', 'tk', 'sd'];

export function mountSceneInput({ stage, hitZone, camera, raycaster, pointerNdc, sculpture, getBounds, getState, onSelectMode, onSelectDimension, signal }) {
    const pointer = { x: 0, y: 0 };
    const drag = { active: false, startY: 0, lastX: 0, travel: 0, angleY: 0, angleX: 0.12, velocity: 0 };

    if (hitZone) {
        hitZone.addEventListener('pointerdown', event => {
            drag.active = true;
            drag.lastX = event.clientX;
            drag.startY = event.clientY;
            drag.travel = 0;
        }, { signal, passive: true });

        window.addEventListener('pointermove', event => {
            const bounds = getBounds();
            pointer.x = (event.clientX / Math.max(1, bounds.width)) * 2 - 1;
            pointer.y = -((event.clientY / Math.max(1, bounds.height)) * 2 - 1);
            if (!drag.active) return;
            const dx = event.clientX - drag.lastX;
            drag.lastX = event.clientX;
            drag.travel += Math.abs(dx) + Math.abs(event.clientY - drag.startY) * 0.2;
            drag.angleY += dx * 0.0085;
            drag.velocity = dx * 0.42;
        }, { signal, passive: true });

        window.addEventListener('pointerup', event => {
            if (!drag.active) return;
            drag.active = false;
            if (drag.travel >= 9) return;
            const rect = stage.getBoundingClientRect();
            pointerNdc.set(
                ((event.clientX - rect.left) / Math.max(1, rect.width)) * 2 - 1,
                -((event.clientY - rect.top) / Math.max(1, rect.height)) * 2 + 1,
            );
            raycaster.setFromCamera(pointerNdc, camera);
            const hit = raycaster.intersectObjects(sculpture.pickables, false)[0]?.object;
            sculpture.triggerPulse();
            if (hit?.userData?.dimensionKey) onSelectDimension?.(hit.userData.dimensionKey);
            else if (hit?.userData?.action === 'mode-tk') onSelectMode?.('tk');
            else if (hit?.userData?.action === 'mode-sd') onSelectMode?.('sd');
            else {
                const current = getState().mode;
                onSelectMode?.(MODES[(MODES.indexOf(current) + 1) % MODES.length]);
            }
        }, { signal, passive: true });

        window.addEventListener('pointercancel', () => { drag.active = false; }, { signal, passive: true });
    }

    return {
        pointer,
        drag,
        step(dt) {
            if (!drag.active) {
                drag.angleY += drag.velocity * dt;
                drag.velocity *= Math.exp(-3.4 * dt);
            }
        },
    };
}
