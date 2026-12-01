const STORAGE_KEY = 'aalaya_reduced_motion';

function isReducedMotion() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return true;
    }
    if (document.body.classList.contains('reduce-motion')) {
        return true;
    }
    return localStorage.getItem(STORAGE_KEY) === 'true';
}

function initMobileDrawer() {
    const openBtn = document.getElementById('mobile-menu-open');
    const closeBtn = document.getElementById('mobile-menu-close');
    const drawer = document.getElementById('mobile-drawer');
    const backdrop = document.getElementById('mobile-drawer-backdrop');

    if (!openBtn || !drawer) return;

    const closeDrawer = () => {
        drawer.classList.add('hidden');
        openBtn.setAttribute('aria-expanded', 'false');
        openBtn.focus();
    };

    const openDrawer = () => {
        drawer.classList.remove('hidden');
        openBtn.setAttribute('aria-expanded', 'true');
        closeBtn?.focus();
    };

    openBtn.addEventListener('click', openDrawer);
    closeBtn?.addEventListener('click', closeDrawer);
    backdrop?.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
            closeDrawer();
        }
    });
}

function initMotionToggle() {
    const btn = document.getElementById('motion-toggle-btn');
    if (!btn) return;

    const applyState = () => {
        const reduced = isReducedMotion();
        document.body.classList.toggle('reduce-motion', reduced);
        btn.setAttribute('aria-pressed', reduced ? 'true' : 'false');

        document.querySelectorAll('video[data-motion-video]').forEach((video) => {
            if (reduced) {
                video.pause();
            } else {
                video.play().catch(() => video.pause());
            }
        });
    };

    applyState();

    btn.addEventListener('click', () => {
        const next = localStorage.getItem(STORAGE_KEY) !== 'true';
        localStorage.setItem(STORAGE_KEY, next ? 'true' : 'false');
        applyState();
        window.dispatchEvent(new CustomEvent('aalaya:motion-changed', { detail: { reduced: next } }));
    });
}

function initScrollReveals() {
    const elements = document.querySelectorAll('[data-reveal]');
    if (!elements.length || isReducedMotion() || !('IntersectionObserver' in window)) {
        return;
    }

    import('./motion/scrollExperience.js')
        .then((mod) => mod.initScrollExperience())
        .catch(() => {
            // Content remains fully visible if animation module fails to load
        });
}

function initHeroScene() {
    const canvas = document.getElementById('temple-hero-canvas');
    if (!canvas) return;

    if (isReducedMotion()) {
        canvas.style.display = 'none';
        return;
    }

    const loadScene = () => {
        import('./three/templeHero.js')
            .then((mod) => mod.mountTempleHero(canvas, canvas.dataset.templeImage))
            .catch(() => {
                // Keep static SVG poster visible on WebGL/import failure
                canvas.style.display = 'none';
            });
    };

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(loadScene, { timeout: 1200 });
    } else {
        setTimeout(loadScene, 200);
    }
}

function initTempleCardDepth() {
    if (isReducedMotion() || window.matchMedia('(pointer: coarse)').matches) return;

    document.querySelectorAll('[data-temple-3d-card]').forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            const rect = card.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;
            card.style.setProperty('--temple-rx', `${(-y * 5).toFixed(2)}deg`);
            card.style.setProperty('--temple-ry', `${(x * 7).toFixed(2)}deg`);
        }, { passive: true });

        card.addEventListener('pointerleave', () => {
            card.style.setProperty('--temple-rx', '0deg');
            card.style.setProperty('--temple-ry', '0deg');
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initMobileDrawer();
    initMotionToggle();
    initScrollReveals();
    initHeroScene();
    initTempleCardDepth();
});
