import './bootstrap';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

function initializeFlashAlert() {
    const payload = document.querySelector('[data-flash-alert]');
    if (!payload) return;

    try {
        const alert = JSON.parse(payload.textContent);
        Swal.fire({
            icon: alert.icon ?? 'success',
            title: alert.title ?? 'Success',
            text: alert.message,
            confirmButtonText: 'OK',
            confirmButtonColor: '#0568ea',
            background: '#ffffff',
            color: '#0f1137',
            customClass: { popup: 'rounded-2xl' },
        });
    } finally {
        payload.remove();
    }
}

function initializeHeroSliders() {
    document.querySelectorAll('[data-hero-slider]:not([data-initialized])').forEach((slider) => {
        slider.dataset.initialized = 'true';
        const slides = [...slider.querySelectorAll('[data-hero-slide]')];
        const dots = [...slider.querySelectorAll('[data-hero-dot]')];
        const currentLabel = slider.querySelector('[data-hero-current]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let activeIndex = 0;
        let timer;
        let touchStartX = 0;

        const show = (index, direction = null) => {
            const nextIndex = (index + slides.length) % slides.length;
            slider.dataset.heroDirection = direction ?? (nextIndex < activeIndex ? 'previous' : 'next');
            activeIndex = nextIndex;
            slides.forEach((slide, slideIndex) => {
                const active = slideIndex === activeIndex;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            });
            dots.forEach((dot, dotIndex) => {
                const active = dotIndex === activeIndex;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-current', active ? 'true' : 'false');
            });
            if (currentLabel) currentLabel.textContent = String(activeIndex + 1).padStart(2, '0');
            slider.classList.remove('is-progressing');
            void slider.offsetWidth;
            if (!reducedMotion) slider.classList.add('is-progressing');
        };

        const stop = () => { window.clearInterval(timer); slider.classList.add('is-paused'); };
        const start = () => {
            stop();
            slider.classList.remove('is-paused');
            if (!reducedMotion && slides.length > 1) timer = window.setInterval(() => show(activeIndex + 1, 'next'), 6500);
        };

        slider.querySelector('[data-hero-previous]')?.addEventListener('click', () => { show(activeIndex - 1, 'previous'); start(); });
        slider.querySelector('[data-hero-next]')?.addEventListener('click', () => { show(activeIndex + 1, 'next'); start(); });
        dots.forEach((dot, index) => dot.addEventListener('click', () => { show(index, index < activeIndex ? 'previous' : 'next'); start(); }));
        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', start);
        slider.addEventListener('focusin', stop);
        slider.addEventListener('focusout', start);
        slider.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') { event.preventDefault(); show(activeIndex - 1, 'previous'); start(); }
            if (event.key === 'ArrowRight') { event.preventDefault(); show(activeIndex + 1, 'next'); start(); }
        });
        slider.addEventListener('touchstart', (event) => { touchStartX = event.changedTouches[0]?.clientX ?? 0; }, { passive: true });
        slider.addEventListener('touchend', (event) => {
            const distance = (event.changedTouches[0]?.clientX ?? touchStartX) - touchStartX;
            if (Math.abs(distance) < 45) return;
            show(activeIndex + (distance < 0 ? 1 : -1), distance < 0 ? 'next' : 'previous');
            start();
        }, { passive: true });
        show(0, 'next');
        start();
    });
}

function initializeAgencySidebar() {
    const root = document.querySelector('[data-sidebar-root]');
    const openButton = document.querySelector('[data-sidebar-open]');
    if (!root || !openButton || root.dataset.initialized) return;

    root.dataset.initialized = 'true';
    const closeButtons = root.querySelectorAll('[data-sidebar-close]');
    const panel = root.querySelector('.agency-sidebar__panel');
    let previousFocus = null;

    const close = () => {
        root.classList.remove('is-open');
        root.setAttribute('aria-hidden', 'true');
        openButton.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('sidebar-open');
        previousFocus?.focus();
    };

    const open = () => {
        previousFocus = document.activeElement;
        root.classList.add('is-open');
        root.setAttribute('aria-hidden', 'false');
        openButton.setAttribute('aria-expanded', 'true');
        document.body.classList.add('sidebar-open');
        window.setTimeout(() => panel?.querySelector('button, a')?.focus(), 50);
    };

    openButton.addEventListener('click', open);
    closeButtons.forEach((button) => button.addEventListener('click', close));
    root.querySelectorAll('a').forEach((link) => link.addEventListener('click', close));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && root.classList.contains('is-open')) close();
    });
}

function initializeMobileMenu() {
    document.querySelectorAll('.mobile-menu:not([data-initialized])').forEach((menu) => {
        menu.dataset.initialized = 'true';
        const toggle = menu.querySelector('.mobile-menu__toggle');
        const panel = menu.querySelector('.mobile-menu__panel');
        const closeControls = menu.querySelectorAll('[data-mobile-menu-close]');
        let closeTimer;
        let previousFocus = null;

        const open = () => {
            window.clearTimeout(closeTimer);
            previousFocus = document.activeElement;
            menu.open = true;
            document.body.classList.add('mobile-menu-open');
            requestAnimationFrame(() => {
                menu.classList.add('is-open');
                toggle?.setAttribute('aria-expanded', 'true');
                window.setTimeout(() => panel?.querySelector('button, a, summary')?.focus(), 360);
            });
        };

        const close = ({ restoreFocus = true } = {}) => {
            if (!menu.open) return;
            menu.classList.remove('is-open');
            toggle?.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('mobile-menu-open');
            closeTimer = window.setTimeout(() => {
                menu.open = false;
                if (restoreFocus) previousFocus?.focus();
            }, 380);
        };

        toggle?.setAttribute('aria-expanded', 'false');
        toggle?.addEventListener('click', (event) => {
            event.preventDefault();
            menu.open ? close() : open();
        });
        closeControls.forEach((control) => control.addEventListener('click', () => close()));
        menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => close({ restoreFocus: false })));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && menu.open) close();
        });
    });
}

function initializeTestimonialCarousels() {
    document.querySelectorAll('[data-testimonial-carousel]:not([data-initialized])').forEach((carousel) => {
        carousel.dataset.initialized = 'true';
        const viewport = carousel.querySelector('[data-testimonial-viewport]');
        const track = carousel.querySelector('[data-testimonial-track]');
        const cards = [...track.querySelectorAll('[data-testimonial-card]')];
        const dots = [...carousel.querySelectorAll('[data-testimonial-dot]')];
        const previous = carousel.querySelector('[data-testimonial-prev]');
        const next = carousel.querySelector('[data-testimonial-next]');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let current = 0;
        let timer;
        let pointerStart = null;

        if (!cards.length) return;

        cards.forEach((card) => {
            const clone = card.cloneNode(true);
            clone.classList.remove('is-active');
            clone.setAttribute('aria-hidden', 'true');
            track.append(clone);
        });

        const stepWidth = () => {
            const gap = Number.parseFloat(getComputedStyle(track).gap) || 0;
            return cards[0].getBoundingClientRect().width + gap;
        };

        const moveTrack = (animate = true) => {
            track.style.transition = animate && !reduceMotion ? '' : 'none';
            track.style.transform = `translate3d(${-current * stepWidth()}px, 0, 0)`;
        };

        const updateState = (index) => {
            const activeIndex = ((index % cards.length) + cards.length) % cards.length;
            track.querySelectorAll('[data-testimonial-card]').forEach((card) => {
                card.classList.toggle('is-active', Number(card.dataset.testimonialCard) === activeIndex);
            });
            dots.forEach((dot, dotIndex) => {
                const active = dotIndex === activeIndex;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-current', active ? 'true' : 'false');
            });
        };

        const select = (index, animate = true) => {
            current = index;
            updateState(current);
            moveTrack(animate);
        };

        const goNext = () => select(current + 1);
        const goPrevious = () => {
            if (current === 0) {
                current = cards.length;
                moveTrack(false);
                track.getBoundingClientRect();
            }
            select(current - 1);
        };

        const stop = () => window.clearInterval(timer);
        const start = () => {
            stop();
            if (!reduceMotion && cards.length > 1) timer = window.setInterval(goNext, 4500);
        };

        track.addEventListener('transitionend', (event) => {
            if (event.propertyName !== 'transform' || current < cards.length) return;
            current = 0;
            moveTrack(false);
        });
        dots.forEach((dot, index) => dot.addEventListener('click', () => {
            select(index);
            start();
        }));
        previous?.addEventListener('click', () => {
            goPrevious();
            start();
        });
        next?.addEventListener('click', () => {
            goNext();
            start();
        });
        carousel.addEventListener('mouseenter', stop);
        carousel.addEventListener('mouseleave', start);
        carousel.addEventListener('focusin', stop);
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) start();
        });
        viewport.addEventListener('pointerdown', (event) => {
            pointerStart = event.clientX;
        });
        viewport.addEventListener('pointerup', (event) => {
            if (pointerStart === null) return;
            const distance = event.clientX - pointerStart;
            pointerStart = null;
            if (Math.abs(distance) < 45) return;
            distance < 0 ? goNext() : goPrevious();
            start();
        });
        viewport.addEventListener('pointercancel', () => { pointerStart = null; });
        window.addEventListener('resize', () => moveTrack(false), { passive: true });
        document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
        select(0, false);
        start();
    });
}

document.addEventListener('DOMContentLoaded', initializeHeroSliders);
document.addEventListener('DOMContentLoaded', initializeFlashAlert);
document.addEventListener('DOMContentLoaded', initializeAgencySidebar);
document.addEventListener('DOMContentLoaded', initializeMobileMenu);
document.addEventListener('DOMContentLoaded', initializeTestimonialCarousels);
document.addEventListener('livewire:navigated', () => {
    initializeFlashAlert();
    initializeHeroSliders();
    initializeAgencySidebar();
    initializeMobileMenu();
    initializeTestimonialCarousels();
});
