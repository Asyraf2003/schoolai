// Freeze the visible PPDB surfaces in viewport coordinates. Only the canvas
// needs a pixel copy. DOM content retains the loaded fonts and decoded assets.
export function snapshotPpdb(root, renderScene) {
    const frame = document.createElement('div');
    frame.className = 'ppdb-snapshot';
    frame.inert = true;
    frame.setAttribute('aria-hidden', 'true');
    const bounds = { width: window.innerWidth, height: window.innerHeight };
    const main = root.cloneNode(false);
    main.removeAttribute('id');
    main.removeAttribute('data-ppdb-page');
    main.classList.add('ppdb-snapshot__main');
    frame.append(main);

    function freeze(source, parent) {
        if (!source) return null;
        const box = source.getBoundingClientRect();
        if (box.bottom <= 0 || box.top >= bounds.height) return null;
        const copy = source.cloneNode(true);
        copy.removeAttribute('id');
        copy.querySelectorAll('[id]').forEach(node => node.removeAttribute('id'));
        Object.assign(copy.style, {
            position: 'absolute', inset: 'auto', margin: '0',
            left: `${box.left}px`, top: `${box.top}px`,
            width: `${box.width}px`, height: `${box.height}px`,
        });
        parent.append(copy);
        return copy;
    }

    const stage = root.querySelector('[data-ppdb-stage]');
    const stageCopy = freeze(stage, main);
    const source = stage?.querySelector('canvas');
    if (stageCopy && source && root.dataset.webglReady === 'true') {
        const copy = stageCopy.querySelector('canvas');
        const ratio = Math.min(1, 1280 / Math.max(source.width, source.height));
        copy.width = Math.max(1, Math.round(source.width * ratio));
        copy.height = Math.max(1, Math.round(source.height * ratio));
        try {
            renderScene?.();
            copy.getContext('2d').drawImage(source, 0, 0, copy.width, copy.height);
        } catch {
            delete main.dataset.webglReady;
        }
    }
    freeze(root.querySelector('.ppdb__flow'), main);
    freeze(document.querySelector('[data-footer-v2]'), frame);
    const header = freeze(document.querySelector('[data-header]'), frame);
    header?.querySelector('[data-ppdb-brochure-back]')?.remove();
    return frame;
}
