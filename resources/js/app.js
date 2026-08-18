import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.documentElement.classList.remove('no-js');

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Scroll-triggered fade-in. Mirrors the original Reveal.tsx: the component only
 * flips data-visible, the CSS owns the animation.
 */
Alpine.directive('reveal', (el, { expression }) => {
    const delay = Number(expression) || 0;
    el.style.transitionDelay = `${delay}ms`;

    if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
        el.dataset.visible = 'true';
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    el.dataset.visible = 'true';
                    observer.disconnect();
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -60px' }
    );

    observer.observe(el);
});

/** Header: translucent by default, solid with a shadow once scrolled. */
Alpine.data('siteHeader', () => ({
    open: false,
    scrolled: false,

    init() {
        this.onScroll();
        window.addEventListener('scroll', () => this.onScroll(), { passive: true });
    },

    onScroll() {
        this.scrolled = window.scrollY > 24;
    },

    toggle() {
        this.open = !this.open;
    },

    close() {
        this.open = false;
    },
}));

/**
 * Hero slider. Deliberately hand-rolled rather than pulling in a carousel
 * library — this needs cross-fade, autoplay and swipe, nothing more.
 */
Alpine.data('heroSlider', (count = 0, interval = 6000) => ({
    count,
    interval,
    current: 0,
    paused: false,
    timer: null,
    touchStartX: null,

    init() {
        if (this.count > 1 && !prefersReducedMotion()) {
            this.start();
        }

        // Don't animate against a backgrounded tab.
        document.addEventListener('visibilitychange', () => {
            document.hidden ? this.stop() : this.restart();
        });
    },

    start() {
        this.stop();
        this.timer = window.setInterval(() => {
            if (!this.paused) {
                this.next();
            }
        }, this.interval);
    },

    stop() {
        if (this.timer) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },

    restart() {
        if (this.count > 1 && !prefersReducedMotion()) {
            this.start();
        }
    },

    goTo(index) {
        this.current = (index + this.count) % this.count;
        this.restart();
    },

    next() {
        this.current = (this.current + 1) % this.count;
    },

    prev() {
        this.current = (this.current - 1 + this.count) % this.count;
    },

    pause() {
        this.paused = true;
    },

    resume() {
        this.paused = false;
    },

    onTouchStart(event) {
        this.touchStartX = event.changedTouches[0].screenX;
    },

    onTouchEnd(event) {
        if (this.touchStartX === null) {
            return;
        }

        const delta = event.changedTouches[0].screenX - this.touchStartX;

        if (Math.abs(delta) > 50) {
            delta < 0 ? this.goTo(this.current + 1) : this.goTo(this.current - 1);
        }

        this.touchStartX = null;
    },

    isActive(index) {
        return this.current === index;
    },
}));

Alpine.start();
