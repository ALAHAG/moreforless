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

/**
 * Product detail: variant selection, gallery and lightbox in one component.
 *
 * They share the selected colour, so keeping them together avoids a second
 * source of truth and cross-component events. Wholesale pricing is never in
 * this data — that is rendered server-side for approved trade buyers only.
 */
Alpine.data('productDetail', (variants = [], images = []) => ({
    variants,
    images,
    size: null,
    colour: null,
    index: 0,
    lightbox: false,
    touchStartX: null,
    trigger: null,

    init() {
        // If an axis has only one option, choose it — nobody wants to click
        // "One size" before seeing a price.
        const sizes = this.axis('size');
        const colours = this.axis('colour');

        if (sizes.length === 1) this.size = sizes[0];
        if (colours.length === 1) this.colour = colours[0];
    },

    axis(key) {
        return [...new Set(this.variants.map((v) => v[key]).filter(Boolean))];
    },

    // ------------------------------------------------------------- variants

    /** Selected only when every axis in use has a value and a variant matches. */
    get selected() {
        const needsSize = this.axis('size').length > 0;
        const needsColour = this.axis('colour').length > 0;

        if ((needsSize && !this.size) || (needsColour && !this.colour)) {
            return null;
        }

        return this.variants.find(
            (v) => (!needsSize || v.size === this.size) && (!needsColour || v.colour === this.colour)
        ) ?? null;
    },

    get selectedPriceLabel() {
        return this.selected?.priceLabel ?? null;
    },

    get selectedLabel() {
        return [this.selected?.size, this.selected?.colour].filter(Boolean).join(' / ');
    },

    selectSize(value) {
        this.size = this.size === value ? null : value;
    },

    selectColour(value) {
        this.colour = this.colour === value ? null : value;
        // Otherwise you could be looking at a navy photo with Black selected.
        this.index = 0;
    },

    /** A size is offered only if it exists alongside the chosen colour. */
    sizeAvailable(value) {
        return this.variants.some((v) => v.size === value && (!this.colour || v.colour === this.colour));
    },

    colourAvailable(value) {
        return this.variants.some((v) => v.colour === value && (!this.size || v.size === this.size));
    },

    // -------------------------------------------------------------- gallery

    /**
     * Images for the current colour, plus those that apply to every colour.
     * With no colour chosen, all images show.
     */
    get visible() {
        if (!this.colour) {
            return this.images;
        }

        const matching = this.images.filter((i) => i.colour === this.colour || i.colour === null);

        // A colour with no photos of its own falls back to the shared set
        // rather than leaving an empty gallery.
        return matching.length > 0 ? matching : this.images.filter((i) => i.colour === null);
    },

    get current() {
        return this.visible[this.index] ?? this.visible[0] ?? null;
    },

    get hasGallery() {
        return this.visible.length > 1;
    },

    goTo(i) {
        const count = this.visible.length;
        if (count === 0) return;
        this.index = (i + count) % count;
    },

    next() {
        this.goTo(this.index + 1);
    },

    prev() {
        this.goTo(this.index - 1);
    },

    isCurrent(i) {
        return this.index === i;
    },

    // ------------------------------------------------------------- lightbox

    open(i = null) {
        if (i !== null) this.goTo(i);

        this.trigger = document.activeElement;
        this.lightbox = true;

        // Stop the page scrolling behind the overlay.
        document.body.style.overflow = 'hidden';

        this.$nextTick(() => this.$refs.close?.focus());
    },

    close() {
        this.lightbox = false;
        document.body.style.overflow = '';

        // Return focus where it came from, so keyboard users are not dumped
        // at the top of the document.
        this.trigger?.focus?.();
        this.trigger = null;
    },

    onTouchStart(event) {
        this.touchStartX = event.changedTouches[0].screenX;
    },

    onTouchEnd(event) {
        if (this.touchStartX === null) return;

        const delta = event.changedTouches[0].screenX - this.touchStartX;

        if (Math.abs(delta) > 50) {
            delta < 0 ? this.next() : this.prev();
        }

        this.touchStartX = null;
    },
}));


/**
 * Launch countdown. The target arrives as an ISO string with its UTC offset,
 * so the browser's own timezone cannot shift it.
 */
Alpine.data('countdown', (targetIso) => ({
    target: Date.parse(targetIso),
    days: 0,
    hours: 0,
    minutes: 0,
    seconds: 0,
    passed: false,
    timer: null,

    init() {
        // An unparseable date hides the countdown rather than rendering NaN.
        if (Number.isNaN(this.target)) {
            this.passed = true;
            return;
        }

        this.tick();
        this.timer = setInterval(() => this.tick(), 1000);

        // Stop the interval when the component goes away.
        this.$el.addEventListener('alpine:destroyed', () => clearInterval(this.timer));
    },

    tick() {
        const remaining = this.target - Date.now();

        if (remaining <= 0) {
            this.passed = true;
            this.days = this.hours = this.minutes = this.seconds = 0;
            clearInterval(this.timer);
            return;
        }

        const second = 1000;
        const minute = second * 60;
        const hour = minute * 60;
        const day = hour * 24;

        this.days = Math.floor(remaining / day);
        this.hours = Math.floor((remaining % day) / hour);
        this.minutes = Math.floor((remaining % hour) / minute);
        this.seconds = Math.floor((remaining % minute) / second);
    },

    pad(value) {
        return String(value).padStart(2, '0');
    },
}));

Alpine.start();
