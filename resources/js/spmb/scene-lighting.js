// Procedural studio softbox environment (PMREM) and lights with zero external HDR payload.
export function createStudioLighting(THREE, renderer, scene) {
    const pmrem = new THREE.PMREMGenerator(renderer);
    pmrem.compileEquirectangularShader();

    const studio = new THREE.Scene();
    studio.background = new THREE.Color(0x051613);

    const panels = [];
    const addPanel = (color, intensity, size, position, lookAt) => {
        const geometry = new THREE.PlaneGeometry(size[0], size[1]);
        const material = new THREE.MeshBasicMaterial({
            color: new THREE.Color(color).multiplyScalar(intensity),
            side: THREE.DoubleSide,
        });
        const mesh = new THREE.Mesh(geometry, material);
        mesh.position.set(position[0], position[1], position[2]);
        mesh.lookAt(lookAt[0], lookAt[1], lookAt[2]);
        studio.add(mesh);
        panels.push({ geometry, material });
    };

    // Warm sun-gold key softbox, cool botanical rim, and warm limestone floor bounce.
    addPanel(0xffdfa0, 3.2, [9, 6], [5.5, 4.8, 5.2], [0, 0, 0]);
    addPanel(0x5eead4, 1.9, [8, 6], [-6.2, 2.4, -3.5], [0, 0, 0]);
    addPanel(0xfffcf6, 1.4, [10, 10], [0, -5.5, 1.5], [0, 0, 0]);
    addPanel(0x38bdf8, 1.6, [6, 5], [-3.2, 5.4, 3.8], [0, 0, 0]);

    const envTarget = pmrem.fromScene(studio, 0.045);
    scene.environment = envTarget.texture;

    panels.forEach(({ geometry, material }) => {
        geometry.dispose();
        material.dispose();
    });
    pmrem.dispose();

    const ambient = new THREE.HemisphereLight(0xfffcf6, 0x07241e, 0.72);
    const keyLight = new THREE.DirectionalLight(0xffe6b3, 2.1);
    keyLight.position.set(4.5, 5.5, 5.0);

    const rimLight = new THREE.DirectionalLight(0x38bdf8, 1.15);
    rimLight.position.set(-4.8, -1.8, -3.4);

    const coreLight = new THREE.PointLight(0xffb20b, 2.6, 8.5, 1.6);
    coreLight.position.set(0, 0, 0.45);

    scene.add(ambient, keyLight, rimLight, coreLight);

    const palette = {
        overview: new THREE.Color(0xffb20b),
        tk: new THREE.Color(0xf97316),
        sd: new THREE.Color(0x38bdf8),
        brochure: new THREE.Color(0xa9e5c5),
        holistic: new THREE.Color(0xf8c56d),
        assurance: new THREE.Color(0xffd166),
    };

    return {
        update(mode, dt) {
            const target = palette[mode] || palette.overview;
            coreLight.color.lerp(target, 1 - Math.exp(-4.5 * dt));
        },
        dispose() {
            scene.environment = null;
            envTarget.dispose();
            scene.remove(ambient, keyLight, rimLight, coreLight);
        },
    };
}
