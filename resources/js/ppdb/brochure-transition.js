import { snapshotPpdb } from './brochure-snapshot.js';

// The two color channels encode the inverse rotation at each sample. The edge
// barely turns while pixels beside the fingertip wind around it.
function makeTwistField(width, height, x, y) {
    const canvas = document.createElement('canvas');
    const resolution = 128 / Math.max(width, height);
    canvas.width = Math.max(2, Math.round(width * resolution));
    canvas.height = Math.max(2, Math.round(height * resolution));
    const context = canvas.getContext('2d');
    if (!context) return null;

    const field = context.createImageData(canvas.width, canvas.height);
    const radius = Math.hypot(Math.max(x, width - x), Math.max(y, height - y));
    const strength = radius * 1.7;
    for (let row = 0; row < canvas.height; row++) {
        for (let column = 0; column < canvas.width; column++) {
            const dx = (column + .5) * width / canvas.width - x;
            const dy = (row + .5) * height / canvas.height - y;
            const distance = Math.min(1, Math.hypot(dx, dy) / radius);
            const angle = -2.8 * (1 - distance) ** 1.4;
            const cos = Math.cos(angle);
            const sin = Math.sin(angle);
            const index = (row * canvas.width + column) * 4;
            field.data[index] = 255 * (.5 + (dx * cos - dy * sin - dx) / strength);
            field.data[index + 1] = 255 * (.5 + (dx * sin + dy * cos - dy) / strength);
            field.data[index + 3] = 255;
        }
    }
    context.putImageData(field, 0, 0);
    return { url: canvas.toDataURL(), strength };
}

export function twistPpdbSnapshot({ x, y, root, gsap, renderScene, show, complete }) {
    const width = window.innerWidth;
    const height = window.innerHeight;
    const field = makeTwistField(width, height, x, y);
    if (!field) return null;

    const frame = snapshotPpdb(root, renderScene);
    const filter = root.querySelector('#ppdb-cloth-twist');
    const image = filter.querySelector('feImage');
    const displacement = filter.querySelector('feDisplacementMap');
    for (const node of [filter, image]) {
        node.setAttribute('width', width);
        node.setAttribute('height', height);
    }
    image.setAttribute('href', field.url);
    displacement.setAttribute('scale', '0');
    frame.style.transformOrigin = `${x}px ${y}px`;
    document.body.append(frame);
    show();

    const duration = 840;
    const fold = frame.animate([
        { transform: 'none', opacity: 1, easing: 'ease-in' },
        { transform: 'rotate(8deg) scale(.88)', opacity: 1, offset: .45, easing: 'ease-in-out' },
        { transform: 'rotate(58deg) scale(.32)', opacity: .96, offset: .79, easing: 'ease-in' },
        { transform: 'rotate(105deg) scale(.006)', opacity: 0 },
    ], { duration, fill: 'both' });
    let tween;
    let animationFrame = 0;
    if (gsap) {
        tween = gsap.to(displacement, { attr: { scale: field.strength }, duration: .71, ease: 'sine.inOut' });
    } else {
        function update() {
            const progress = Math.min(1, Number(fold.currentTime) / 710);
            displacement.setAttribute('scale', field.strength * (.5 - .5 * Math.cos(Math.PI * progress)));
            if (progress < 1) animationFrame = requestAnimationFrame(update);
        }
        animationFrame = requestAnimationFrame(update);
    }
    fold.onfinish = complete;

    return () => {
        fold.onfinish = null;
        fold.cancel();
        tween?.kill();
        cancelAnimationFrame(animationFrame);
        frame.remove();
        image.removeAttribute('href');
        displacement.setAttribute('scale', '0');
    };
}
