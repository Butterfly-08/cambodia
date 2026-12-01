import * as THREE from 'three';

function detectQualityTier() {
    const cores = navigator.hardwareConcurrency || 4;
    const isSmallScreen = window.innerWidth < 768;
    if (isSmallScreen || cores <= 2) return 'low';
    if (cores <= 4) return 'medium';
    return 'high';
}

function supportsWebGL() {
    try {
        const testCanvas = document.createElement('canvas');
        return !!(window.WebGLRenderingContext && (testCanvas.getContext('webgl') || testCanvas.getContext('experimental-webgl')));
    } catch {
        return false;
    }
}

export function mountTempleHero(canvas, templeImageUrl) {
    if (!supportsWebGL()) {
        canvas.style.display = 'none';
        return () => {};
    }

    const quality = detectQualityTier();
    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: quality !== 'low',
        powerPreference: 'low-power',
    });

    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.05;
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, quality === 'high' ? 2 : 1.5));

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, canvas.clientWidth / Math.max(1, canvas.clientHeight), 0.1, 60);
    camera.position.set(0, 2.2, 11.5);

    // Warm sunrise & diya-inspired lighting
    const ambient = new THREE.AmbientLight(0xf6d58e, 0.55);
    scene.add(ambient);

    const sunriseLight = new THREE.DirectionalLight(0xffb86c, 1.45);
    sunriseLight.position.set(4, 6, 6);
    scene.add(sunriseLight);

    const diyaLight = new THREE.PointLight(0xd97724, 2.2, 18);
    diyaLight.position.set(0, 1.4, 3.5);
    scene.add(diyaLight);

    // Stylized stepped Gopuram silhouette & Mandapam base
    const gopuramGroup = new THREE.Group();
    const stoneMaterial = new THREE.MeshStandardMaterial({
        color: 0x3b1814,
        roughness: 0.85,
        metalness: 0.1,
    });
    const goldMaterial = new THREE.MeshStandardMaterial({
        color: 0xc59b27,
        roughness: 0.35,
        metalness: 0.75,
    });

    const geometries = [];
    const tiers = [
        { w: 4.8, h: 1.4, d: 2.2, y: -1.3 },
        { w: 3.9, h: 0.9, d: 1.8, y: -0.15 },
        { w: 3.1, h: 0.8, d: 1.5, y: 0.7 },
        { w: 2.3, h: 0.7, d: 1.2, y: 1.45 },
        { w: 1.5, h: 0.6, d: 0.9, y: 2.1 },
    ];

    tiers.forEach((tier) => {
        const geo = new THREE.BoxGeometry(tier.w, tier.h, tier.d);
        geometries.push(geo);
        const mesh = new THREE.Mesh(geo, stoneMaterial);
        mesh.position.set(0, tier.y, 0);
        gopuramGroup.add(mesh);
    });

    // Kalasam finials
    [-0.45, 0, 0.45].forEach((xOffset) => {
        const coneGeo = new THREE.ConeGeometry(0.11, 0.42, 12);
        geometries.push(coneGeo);
        const finial = new THREE.Mesh(coneGeo, goldMaterial);
        finial.position.set(xOffset, 2.6, 0);
        gopuramGroup.add(finial);
    });

    gopuramGroup.position.set(1.35, -0.3, -1.5);
    scene.add(gopuramGroup);

    // Use the featured temple's saved image as an animated 3D panel.
    let templeTexture = null;
    let imagePanel = null;
    let imageFrameMaterial = null;
    let imagePanelMaterial = null;
    if (templeImageUrl) {
        imageFrameMaterial = new THREE.MeshStandardMaterial({
            color: 0xc59b27,
            roughness: 0.45,
            metalness: 0.35,
        });
        const imageFrame = new THREE.Mesh(
            new THREE.BoxGeometry(6.1, 4.05, 0.12),
            imageFrameMaterial
        );
        imageFrame.position.set(5.1, 0.1, -3.45);
        scene.add(imageFrame);
        geometries.push(imageFrame.geometry);

        imagePanelMaterial = new THREE.MeshBasicMaterial();
        imagePanel = new THREE.Mesh(
            new THREE.PlaneGeometry(5.86, 3.82),
            imagePanelMaterial
        );
        imagePanel.position.set(5.1, 0.1, -3.36);
        scene.add(imagePanel);
        geometries.push(imagePanel.geometry);

        const sourceImage = new Image();
        sourceImage.onload = () => {
            const textureCanvas = document.createElement('canvas');
            textureCanvas.width = 1280;
            textureCanvas.height = 800;
            const context = textureCanvas.getContext('2d');
            if (!context) return;
            context.drawImage(sourceImage, 0, 0, textureCanvas.width, textureCanvas.height);
            templeTexture = new THREE.CanvasTexture(textureCanvas);
            templeTexture.colorSpace = THREE.SRGBColorSpace;
            templeTexture.anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy());
            templeTexture.minFilter = THREE.LinearFilter;
            templeTexture.magFilter = THREE.LinearFilter;
            imagePanelMaterial.map = templeTexture;
            imagePanelMaterial.needsUpdate = true;
        };
        sourceImage.src = templeImageUrl;
    }

    // Restrained floating dust / soft diya ember particles
    const particleCount = quality === 'high' ? 80 : quality === 'medium' ? 45 : 20;
    const positions = new Float32Array(particleCount * 3);
    for (let i = 0; i < particleCount; i++) {
        positions[i * 3] = (Math.random() - 0.5) * 14;
        positions[i * 3 + 1] = Math.random() * 6 - 1.5;
        positions[i * 3 + 2] = (Math.random() - 0.5) * 6;
    }

    const particleGeo = new THREE.BufferGeometry();
    particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometries.push(particleGeo);

    const particleMat = new THREE.PointsMaterial({
        color: 0xe8d59e,
        size: 0.06,
        transparent: true,
        opacity: 0.65,
    });
    const particles = new THREE.Points(particleGeo, particleMat);
    scene.add(particles);

    const resize = () => {
        const parent = canvas.parentElement;
        if (!parent) return;
        const w = parent.clientWidth;
        const h = parent.clientHeight;
        renderer.setSize(w, h, false);
        camera.aspect = w / Math.max(1, h);
        camera.updateProjectionMatrix();
    };
    resize();
    window.addEventListener('resize', resize);

    // Desktop-only subtle pointer parallax
    let targetX = 0;
    let targetY = 0;
    const isTouch = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
    const onPointerMove = (e) => {
        if (isTouch) return;
        targetX = (e.clientX / window.innerWidth - 0.5) * 0.6;
        targetY = (e.clientY / window.innerHeight - 0.5) * 0.35;
    };
    window.addEventListener('pointermove', onPointerMove, { passive: true });

    let rafId = null;
    let isVisible = true;
    let isInViewport = true;
    let disposed = false;

    const clock = new THREE.Clock();

    const renderFrame = () => {
        if (disposed || !isVisible || !isInViewport) {
            rafId = null;
            return;
        }
        const t = clock.getElapsedTime();
        camera.position.x += (targetX + Math.sin(t * 0.18) * 0.25 - camera.position.x) * 0.04;
        camera.position.y += (2.2 - targetY - camera.position.y) * 0.04;
        camera.lookAt(1.2, 0.5, -1.0);

        particles.rotation.y = t * 0.02;
        diyaLight.intensity = 2.0 + Math.sin(t * 2.4) * 0.18;
        if (imagePanel) {
            imagePanel.rotation.y = Math.sin(t * 0.25) * 0.025;
            imagePanel.position.y = 0.1 + Math.sin(t * 0.35) * 0.08;
        }

        renderer.render(scene, camera);
        rafId = requestAnimationFrame(renderFrame);
    };

    const startLoop = () => {
        if (!rafId && !disposed && isVisible && isInViewport) {
            clock.start();
            rafId = requestAnimationFrame(renderFrame);
        }
    };

    const onVisibility = () => {
        isVisible = !document.hidden;
        if (isVisible) startLoop();
    };
    document.addEventListener('visibilitychange', onVisibility);

    let observer = null;
    if ('IntersectionObserver' in window) {
        observer = new IntersectionObserver((entries) => {
            isInViewport = entries[0]?.isIntersecting ?? true;
            if (isInViewport) startLoop();
        }, { threshold: 0.05 });
        observer.observe(canvas);
    }

    const poster = document.getElementById('hero-poster');
    if (poster) {
        poster.style.opacity = '0.28';
    }

    startLoop();

    const cleanup = () => {
        if (disposed) return;
        disposed = true;
        if (rafId) cancelAnimationFrame(rafId);
        window.removeEventListener('resize', resize);
        window.removeEventListener('pointermove', onPointerMove);
        document.removeEventListener('visibilitychange', onVisibility);
        observer?.disconnect();

        geometries.forEach((g) => g.dispose());
        stoneMaterial.dispose();
        goldMaterial.dispose();
        particleMat.dispose();
        templeTexture?.dispose();
        imageFrameMaterial?.dispose();
        imagePanelMaterial?.dispose();
        renderer.dispose();
    };

    window.addEventListener('aalaya:motion-changed', (e) => {
        if (e.detail?.reduced) {
            cleanup();
            canvas.style.display = 'none';
            if (poster) poster.style.opacity = '0.9';
        }
    });

    window.addEventListener('pagehide', cleanup);

    return cleanup;
}

