/**
 * Advanced Scroll Effects Library
 * - Text animations
 * - Number counting
 * - Progress bars
 * - Image reveals
 */

class ScrollEffects {
    constructor() {
        this.observers = new Map();
        this.init();
    }

    init() {
        this.setupIntersectionObserver();
        this.setupScrollProgress();
        this.setupParallax();
    }

    /**
     * Setup Intersection Observer for scroll animations
     */
    setupIntersectionObserver() {
        const observerOptions = {
            threshold: [0, 0.25, 0.5, 0.75, 1],
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.handleIntersection(entry);
                }
            });
        }, observerOptions);

        // Observe all elements with scroll effects
        document.querySelectorAll(
            '[data-scroll-animate], ' +
            '[data-count], ' +
            '[data-parallax], ' +
            '[data-reveal-image]'
        ).forEach(el => {
            observer.observe(el);
            this.observers.set(el, observer);
        });
    }

    /**
     * Handle element intersection
     */
    handleIntersection(entry) {
        const el = entry.target;
        const ratio = entry.intersectionRatio;

        if (el.dataset.scrollAnimate) {
            this.animateElement(el, ratio);
        }

        if (el.dataset.count && ratio > 0.5) {
            this.startCounting(el);
        }

        if (el.dataset.parallax) {
            this.applyParallax(el, ratio);
        }

        if (el.dataset.revealImage && ratio > 0.3) {
            this.revealImage(el);
        }
    }

    /**
     * Animate element based on scroll progress
     */
    animateElement(el, ratio) {
        const animationType = el.dataset.scrollAnimate;

        switch(animationType) {
            case 'fade-in':
                el.style.opacity = Math.min(ratio * 2, 1);
                break;
            case 'slide-up':
                el.style.transform = `translateY(${Math.max(40 - ratio * 40, 0)}px)`;
                el.style.opacity = Math.min(ratio * 2, 1);
                break;
            case 'slide-down':
                el.style.transform = `translateY(${Math.max(-40 + ratio * 40, -40)}px)`;
                el.style.opacity = Math.min(ratio * 2, 1);
                break;
            case 'scale':
                el.style.transform = `scale(${Math.min(ratio * 1.2, 1)})`;
                el.style.opacity = Math.min(ratio * 2, 1);
                break;
            case 'rotate':
                el.style.transform = `rotate(${ratio * 360}deg)`;
                el.style.opacity = Math.min(ratio * 2, 1);
                break;
        }
    }

    /**
     * Animate counting numbers
     */
    startCounting(el) {
        if (el.dataset.counting === 'true') return;
        
        el.dataset.counting = 'true';
        const target = parseInt(el.dataset.count);
        const duration = 2000;
        const start = Date.now();
        const prefix = el.dataset.countPrefix || '';
        const suffix = el.dataset.countSuffix || '';

        const update = () => {
            const elapsed = Date.now() - start;
            const progress = Math.min(elapsed / duration, 1);
            const easeOut = 1 - Math.pow(1 - progress, 3);
            const value = Math.floor(target * easeOut);
            
            el.textContent = prefix + value + suffix;

            if (progress < 1) {
                requestAnimationFrame(update);
            }
        };

        requestAnimationFrame(update);
    }

    /**
     * Setup scroll progress indicator
     */
    setupScrollProgress() {
        const progressBar = document.querySelector('[data-scroll-progress]');
        if (!progressBar) return;

        window.addEventListener('scroll', () => {
            const windowHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrolled = window.scrollY / windowHeight * 100;
            progressBar.style.width = scrolled + '%';
        });
    }

    /**
     * Setup parallax effect
     */
    setupParallax() {
        window.addEventListener('scroll', () => {
            document.querySelectorAll('[data-parallax]').forEach(el => {
                const parallaxValue = el.dataset.parallax || 0.5;
                const yPos = window.scrollY * parallaxValue;
                el.style.transform = `translateY(${yPos}px)`;
            });
        });
    }

    /**
     * Apply parallax transformation
     */
    applyParallax(el, ratio) {
        const speed = parseFloat(el.dataset.parallax) || 0.5;
        const offset = (1 - ratio) * 100 * speed;
        el.style.transform = `translateY(${offset}px)`;
    }

    /**
     * Reveal image with lazy loading
     */
    revealImage(el) {
        if (el.dataset.imagerevealed) return;
        el.dataset.imagerevealed = 'true';

        const src = el.dataset.revealImage;
        if (src) {
            const img = new Image();
            img.onload = () => {
                el.src = src;
                el.classList.add('image-revealed');
            };
            img.src = src;
        }
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.scrollEffects = new ScrollEffects();
    });
} else {
    window.scrollEffects = new ScrollEffects();
}
