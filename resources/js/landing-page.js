import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = () =>
    typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

function initMagneticButtons() {
    if (prefersReducedMotion()) {
        return;
    }
    document.querySelectorAll('[data-magnetic-btn]').forEach((btn) => {
        const strength = 0.35;
        const onMove = (e) => {
            const r = btn.getBoundingClientRect();
            const cx = r.left + r.width / 2;
            const cy = r.top + r.height / 2;
            const dx = (e.clientX - cx) * strength;
            const dy = (e.clientY - cy) * strength;
            gsap.to(btn, { x: dx, y: dy, duration: 0.35, ease: 'power3.out' });
        };
        const reset = () => gsap.to(btn, { x: 0, y: 0, duration: 0.55, ease: 'elastic.out(1,0.5)' });
        btn.addEventListener('mousemove', onMove);
        btn.addEventListener('mouseleave', reset);
    });
}

function initParallax(blobs, visual) {
    if (prefersReducedMotion() || !blobs.length) {
        return;
    }
    let raf = 0;
    let mx = 0;
    let my = 0;
    const onMove = (e) => {
        mx = (e.clientX / window.innerWidth - 0.5) * 2;
        my = (e.clientY / window.innerHeight - 0.5) * 2;
        if (raf) {
            return;
        }
        raf = requestAnimationFrame(() => {
            raf = 0;
            blobs.forEach((el, i) => {
                const f = (i + 1) * 8;
                gsap.to(el, {
                    x: mx * f,
                    y: my * f,
                    duration: 0.8,
                    ease: 'power2.out',
                    overwrite: 'auto',
                });
            });
            if (visual) {
                gsap.to(visual, {
                    rotateY: mx * 6,
                    rotateX: -my * 5,
                    duration: 0.9,
                    ease: 'power2.out',
                    transformPerspective: 900,
                    overwrite: 'auto',
                });
            }
        });
    };
    window.addEventListener('mousemove', onMove, { passive: true });
}

function initNavScroll(nav) {
    if (!nav) {
        return;
    }
    const onScroll = () => {
        if (window.scrollY > 28) {
            nav.classList.add('is-scrolled');
        } else {
            nav.classList.remove('is-scrolled');
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

export function initSafiLanding() {
    const reduced = prefersReducedMotion();

    const splitLeft = document.querySelector('[data-split-left]');
    const splitRight = document.querySelector('[data-split-right]');
    const nav = document.querySelector('[data-safi-nav]');
    const blobs = gsap.utils.toArray('.safi-blob');
    const visual = document.querySelector('[data-safi-visual]');

    initNavScroll(nav);

    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    if (splitLeft) {
        const leftBits = splitLeft.querySelectorAll('[data-split-eyebrow], h1, [data-split-tagline], [data-split-cta]');
        tl.from(leftBits, {
            x: reduced ? 0 : -72,
            opacity: 0,
            duration: reduced ? 0.35 : 0.85,
            stagger: reduced ? 0 : 0.12,
        });
    }

    if (splitRight) {
        tl.from(
            splitRight,
            {
                x: reduced ? 0 : 80,
                opacity: 0,
                duration: reduced ? 0.35 : 0.95,
            },
            reduced ? 0 : 0.08,
        );
    }

    initMagneticButtons();
    initParallax(blobs, visual);

    gsap.utils.toArray('[data-safi-section]').forEach((section) => {
        const items = section.querySelectorAll('[data-safi-reveal]');
        if (!items.length) {
            return;
        }
        gsap.from(items, {
            opacity: 0,
            y: 44,
            duration: reduced ? 0.3 : 0.75,
            stagger: reduced ? 0 : 0.08,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: section,
                start: 'top 86%',
                toggleActions: 'play none none none',
            },
        });
    });

    const statNums = document.querySelectorAll('[data-stat-value]');
    statNums.forEach((el) => {
        const end = Number(el.dataset.statValue || 0);
        const obj = { v: 0 };
        const locale = document.documentElement.lang || 'fr';
        ScrollTrigger.create({
            trigger: el,
            start: 'top 90%',
            once: true,
            onEnter: () => {
                gsap.to(obj, {
                    v: end,
                    duration: reduced ? 0.35 : 1.55,
                    ease: 'power2.out',
                    onUpdate: () => {
                        el.textContent = Math.round(obj.v).toLocaleString(locale);
                    },
                });
            },
        });
    });

    ScrollTrigger.refresh();
}
