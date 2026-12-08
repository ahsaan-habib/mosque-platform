// Homepage motion: sections rise in as they scroll into view, cards tilt
// towards the pointer, and the 3D renders drift with the page. Everything here
// is decoration, so it all stands down for reduced motion, and the page reads
// the same with this file missing (content is only hidden once `hx-js` is set).

const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

root.classList.add('hx-js');

const revealItems = document.querySelectorAll('[data-hx-reveal]');

if (reduceMotion || !('IntersectionObserver' in window)) {
    revealItems.forEach((item) => item.classList.add('is-visible'));
} else {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.12 },
    );

    revealItems.forEach((item) => observer.observe(item));
}

const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

if (!reduceMotion && finePointer) {
    document.querySelectorAll('[data-hx-tilt]').forEach((card) => {
        const maxDegrees = Number(card.dataset.hxTilt) || 6;

        card.addEventListener('pointermove', (event) => {
            const rect = card.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;

            card.style.setProperty('--hx-rx', `${(-y * maxDegrees).toFixed(2)}deg`);
            card.style.setProperty('--hx-ry', `${(x * maxDegrees).toFixed(2)}deg`);
            card.style.setProperty('--hx-mx', `${((x + 0.5) * 100).toFixed(1)}%`);
            card.style.setProperty('--hx-my', `${((y + 0.5) * 100).toFixed(1)}%`);
        });

        card.addEventListener('pointerleave', () => {
            card.style.setProperty('--hx-rx', '0deg');
            card.style.setProperty('--hx-ry', '0deg');
        });
    });
}

if (!reduceMotion) {
    const layers = [...document.querySelectorAll('[data-hx-parallax]')];
    let ticking = false;

    const update = () => {
        const viewport = window.innerHeight;

        layers.forEach((layer) => {
            const rect = layer.getBoundingClientRect();
            // Clamped, so a render far off screen is not parked hundreds of
            // pixels away from where it belongs.
            const offset = Math.max(-1, Math.min(1, (rect.top + rect.height / 2 - viewport / 2) / viewport));
            const strength = Number(layer.dataset.hxParallax) || 20;

            layer.style.setProperty('--hx-py', `${(offset * -strength).toFixed(1)}px`);
        });

        ticking = false;
    };

    if (layers.length) {
        window.addEventListener(
            'scroll',
            () => {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(update);
                }
            },
            { passive: true },
        );
        update();
    }
}
