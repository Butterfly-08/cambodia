import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initScrollExperience() {
    const sections = gsap.utils.toArray('[data-reveal]');
    if (!sections.length) return () => {};

    const ctx = gsap.context(() => {
        sections.forEach((section) => {
            gsap.from(section, {
                opacity: 0,
                y: 18,
                duration: 0.6,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: section,
                    start: 'top 88%',
                    once: true,
                },
            });
        });
    });

    const cleanup = () => {
        ctx.revert();
        ScrollTrigger.getAll().forEach((t) => t.kill());
    };

    window.addEventListener('pagehide', cleanup);
    window.addEventListener('aalaya:motion-changed', (e) => {
        if (e.detail?.reduced) cleanup();
    });

    return cleanup;
}

