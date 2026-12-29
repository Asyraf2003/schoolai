// Architectural Rub el Hizb Islamic core, 4 holistic gimbal rings, 6 pathway milestones, & instanced motes.
const DIMENSIONS = ['spiritual', 'intellectual', 'emotional', 'physical'];
const RING_COLORS = [0x22c55e, 0x38bdf8, 0xf97316, 0xffb20b];

function createRoundedSquare(THREE, half, radius) {
    const s = new THREE.Shape();
    const h = half - radius;
    s.moveTo(-h, -half);
    s.lineTo(h, -half); s.quadraticCurveTo(half, -half, half, -h);
    s.lineTo(half, h); s.quadraticCurveTo(half, half, h, half);
    s.lineTo(-h, half); s.quadraticCurveTo(-half, half, -half, h);
    s.lineTo(-half, -h); s.quadraticCurveTo(-half, -half, -h, -half);
    const hole = new THREE.Path();
    const ih = half * 0.58;
    hole.moveTo(-ih, -ih); hole.lineTo(ih, -ih); hole.lineTo(ih, ih); hole.lineTo(-ih, ih); hole.closePath();
    s.holes.push(hole);
    return s;
}

export function createAstrolabeSculpture(THREE, { moteCount = 140, highDetail = true } = {}) {
    const root = new THREE.Group();
    const disposables = [];
    const track = resource => { disposables.push(resource); return resource; };

    const goldMat = track(new THREE.MeshStandardMaterial({
        color: 0xffb20b, metalness: 0.88, roughness: 0.22, envMapIntensity: 1.35,
    }));
    const ivoryMat = track(new THREE.MeshStandardMaterial({
        color: 0xfffcf6, metalness: 0.08, roughness: 0.36, envMapIntensity: 1.05,
    }));
    const emeraldMat = track(new THREE.MeshStandardMaterial({
        color: 0x0e3b33, metalness: 0.48, roughness: 0.28, envMapIntensity: 1.2,
    }));

    // 1. Chamfered 8-pointed Rub el Hizb Islamic star core + inner limestone jewel.
    const coreGroup = new THREE.Group();
    const starGeo = track(new THREE.ExtrudeGeometry(createRoundedSquare(THREE, 0.56, 0.07), {
        depth: 0.14, bevelEnabled: true, bevelThickness: 0.04, bevelSize: 0.035, bevelSegments: highDetail ? 3 : 2,
    }));
    starGeo.center();
    const sqA = new THREE.Mesh(starGeo, goldMat);
    const sqB = new THREE.Mesh(starGeo, goldMat);
    sqB.rotation.z = Math.PI / 4;
    sqB.position.z = 0.02;
    const jewelMat = track(ivoryMat.clone());
    jewelMat.emissive = new THREE.Color(0xffb20b);
    jewelMat.emissiveIntensity = 0.18;
    const jewel = new THREE.Mesh(track(new THREE.OctahedronGeometry(0.28, 0)), jewelMat);
    sqA.userData.action = 'cycle-mode';
    sqB.userData.action = 'cycle-mode';
    jewel.userData.action = 'cycle-mode';
    coreGroup.add(sqA, sqB, jewel);
    root.add(coreGroup);

    // 2. Four Holistic Gimbal Rings (Spiritual, Intellectual, Emotional, Physical).
    const rings = [];
    const beadGeo = track(new THREE.SphereGeometry(0.042, 10, 10));
    const tubular = highDetail ? 72 : 48;
    DIMENSIONS.forEach((key, i) => {
        const radius = 1.08 + i * 0.26;
        const ringMat = track(new THREE.MeshStandardMaterial({
            color: i % 2 === 0 ? 0xffc44d : 0xe9e2d2,
            metalness: 0.78, roughness: 0.27,
            emissive: new THREE.Color(RING_COLORS[i]), emissiveIntensity: 0.06,
        }));
        const ring = new THREE.Mesh(track(new THREE.TorusGeometry(radius, 0.028, 14, tubular)), ringMat);
        ring.userData.dimensionKey = key;

        const beads = new THREE.InstancedMesh(beadGeo, goldMat, 8);
        const dummy = new THREE.Object3D();
        for (let b = 0; b < 8; b++) {
            const angle = (b / 8) * Math.PI * 2;
            dummy.position.set(Math.cos(angle) * radius, Math.sin(angle) * radius, 0);
            dummy.scale.setScalar(b % 2 === 0 ? 1.15 : 0.72);
            dummy.updateMatrix();
            beads.setMatrixAt(b, dummy.matrix);
        }
        ring.add(beads);
        root.add(ring);
        rings.push({ key, mesh: ring, material: ringMat, baseRadius: radius, index: i });
    });

    // 3. Six morphing pathway milestones (TK cradle blocks <-> SDIT 6-grade spire).
    const satGeo = track(new THREE.CylinderGeometry(0.14, 0.17, 0.16, 8));
    const satellites = [];
    for (let i = 0; i < 6; i++) {
        const mat = track((i % 2 === 0 ? ivoryMat : emeraldMat).clone());
        const mesh = new THREE.Mesh(satGeo, mat);
        mesh.userData.action = i < 3 ? 'mode-tk' : 'mode-sd';
        root.add(mesh);
        satellites.push({ mesh, material: mat, index: i, pos: new THREE.Vector3(), scale: 1 });
    }

    // 4. Instanced warm golden dust motes (1 draw call).
    const moteGeo = track(new THREE.OctahedronGeometry(0.024, 0));
    const moteMat = track(new THREE.MeshBasicMaterial({ color: 0xf8c56d, transparent: true, opacity: 0.62 }));
    const motes = new THREE.InstancedMesh(moteGeo, moteMat, moteCount);
    const moteSeeds = Array.from({ length: moteCount }, (_, i) => ({
        r: 1.35 + (i % 17) * 0.11,
        a: (i * 2.39996) % (Math.PI * 2),
        y: ((i % 23) / 11.5 - 1) * 1.9,
        s: 0.55 + (i % 5) * 0.22,
    }));
    root.add(motes);

    const dummy = new THREE.Object3D();
    const targetPos = new THREE.Vector3();
    const tint = new THREE.Color();
    let pulse = 0;

    function targetForSatellite(i, mode, time) {
        const angle = (i / 6) * Math.PI * 2 + time * 0.24;
        if (mode === 'tk') {
            const r = 0.96 + (i % 2) * 0.18;
            return targetPos.set(Math.cos(angle) * r, Math.sin(time * 1.3 + i) * 0.22 - 0.1, Math.sin(angle) * r);
        }
        if (mode === 'sd') {
            const stepY = -1.15 + i * 0.46;
            const spiral = i * 0.85 + time * 0.35;
            return targetPos.set(Math.cos(spiral) * 0.78, stepY, Math.sin(spiral) * 0.78);
        }
        if (mode === 'brochure') {
            const column = i % 2 ? 1 : -1;
            return targetPos.set(column * .67, .76 - Math.floor(i / 2) * .76, .36 - i * .07);
        }
        if (mode === 'assurance') {
            const arc = -1.25 + (i / 5) * 2.5;
            return targetPos.set(Math.sin(arc) * 1.65, Math.cos(arc) * 0.45 + 0.75, -0.35);
        }
        const r = mode === 'holistic' ? 2.25 : 1.72;
        return targetPos.set(Math.cos(angle) * r, Math.sin(angle * 2) * 0.38, Math.sin(angle) * r * 0.72);
    }

    return {
        root,
        pickables: [sqA, sqB, ...rings.map(r => r.mesh), ...satellites.map(s => s.mesh)],
        triggerPulse() { pulse = 1; },
        update({ time, dt, mode, dimension, dragVelocity }) {
            const damp = 1 - Math.exp(-5.5 * dt);
            pulse = Math.max(0, pulse - dt * 2.4);
            const coreScale = 1 + pulse * 0.12 + (mode === 'tk' ? 0.08 : 0);
            coreGroup.scale.setScalar(THREE.MathUtils.lerp(coreGroup.scale.x, coreScale, damp));
            coreGroup.rotation.z = time * 0.18;
            jewel.rotation.y = -time * 0.65;

            rings.forEach(({ key, mesh, material, index }) => {
                const selected = mode === 'holistic' && key === dimension;
                const rx = mode === 'assurance' ? Math.PI * 0.44 + index * 0.06
                    : (mode === 'sd' ? (index % 2 === 0 ? 0.22 : Math.PI / 2 - 0.2) : 0.38 + index * 0.42 + Math.sin(time * 0.3 + index) * 0.18);
                const ry = time * (0.14 + index * 0.04) * (index % 2 === 0 ? 1 : -1);
                mesh.rotation.x = THREE.MathUtils.lerp(mesh.rotation.x, selected ? 0.25 : mode === 'brochure' ? .2 + index * .06 : rx, damp);
                const targetY = mode === 'brochure' ? .16 : ry;
                const deltaY = targetY - mesh.rotation.y;
                mesh.rotation.y += Math.atan2(Math.sin(deltaY), Math.cos(deltaY)) * damp;
                const s = mode === 'holistic' ? (selected ? 1.14 : 1.03) : (mode === 'tk' ? 0.88 : 1);
                mesh.scale.setScalar(THREE.MathUtils.lerp(mesh.scale.x, s, damp));
                material.emissiveIntensity = THREE.MathUtils.lerp(material.emissiveIntensity, selected ? 0.65 : 0.08, damp);
            });

            tint.setHex(mode === 'tk' ? 0xf97316 : mode === 'sd' ? 0x38bdf8 : mode === 'brochure' ? 0xa9e5c5 : 0xffb20b);
            satellites.forEach(sat => {
                const next = targetForSatellite(sat.index, mode, time);
                sat.pos.lerp(next, damp);
                sat.mesh.position.copy(sat.pos);
                sat.mesh.rotation.set(time * 0.4 + sat.index, time * 0.5, 0);
                sat.material.emissive.lerp(tint, damp);
                sat.material.emissiveIntensity = mode === 'tk' || mode === 'sd' ? 0.22 : 0.05;
            });

            const swirl = 1 + Math.min(2.5, Math.abs(dragVelocity) * 0.5);
            for (let i = 0; i < moteCount; i++) {
                const m = moteSeeds[i];
                const a = m.a + time * 0.09 * swirl;
                dummy.position.set(Math.cos(a) * m.r, m.y + Math.sin(time * 0.7 + i) * 0.12, Math.sin(a) * m.r);
                dummy.rotation.set(time * 0.4, a, 0);
                dummy.scale.setScalar(m.s);
                dummy.updateMatrix();
                motes.setMatrixAt(i, dummy.matrix);
            }
            motes.instanceMatrix.needsUpdate = true;
        },
        dispose() {
            motes.dispose();
            rings.forEach(({ mesh }) => mesh.children[0]?.dispose?.());
            disposables.forEach(item => item.dispose?.());
        },
    };
}
