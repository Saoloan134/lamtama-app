/**
 * Home Page Interactive Animations
 * - Scroll animations
 * - Counter animations
 * - Parallax effects
 * - Card interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    initScrollAnimations();
    initCounterAnimations();
    initParallaxEffect();
    initCardAnimations();
    initButtonAnimations();
});

/**
 * Initialize scroll reveal animations
 */
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all sections and cards
    document.querySelectorAll(
        '.dignity-section, .testi-section, .packages-section, ' +
        '.dignity-card, .testi-card, .package-card-snippet'
    ).forEach(el => {
        el.classList.add('scroll-reveal');
        observer.observe(el);
    });
}

/**
 * Initialize counter animations for stats
 */
function initCounterAnimations() {
    const counters = document.querySelectorAll('[data-count]');
    
    const counterObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.dataset.counted) {
                animateCounter(entry.target);
                entry.target.dataset.counted = 'true';
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));
}

/**
 * Animate counter from 0 to target value
 */
function animateCounter(element) {
    const target = parseInt(element.dataset.count);
    const duration = 2000; // 2 seconds
    const start = Date.now();
    const isPercentage = element.textContent.includes('%');

    const update = () => {
        const elapsed = Date.now() - start;
        const progress = Math.min(elapsed / duration, 1);
        const value = Math.floor(target * progress);
        
        element.textContent = isPercentage ? value + '%' : value;

        if (progress < 1) {
            requestAnimationFrame(update);
        }
    };

    requestAnimationFrame(update);
}

/**
 * Initialize parallax effect on hero section
 */
function initParallaxEffect() {
    const hero = document.querySelector('.hero');
    if (!hero) return;

    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        const offset = scrollY * 0.5; // Parallax factor
        
        // Subtle parallax movement
        hero.style.backgroundPosition = `center ${offset}px`;
    });
}

/**
 * Initialize interactive card animations
 */
function initCardAnimations() {
    const cards = document.querySelectorAll('.dignity-card, .package-card-snippet');
    
    cards.forEach(card => {
        // Hover lift effect
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });

        // Stagger animation on load
        const index = Array.from(cards).indexOf(card);
        card.style.animation = `fadeInUp 0.6s ease-out ${index * 0.1}s both`;
    });
}

/**
 * Initialize button animations
 */
function initButtonAnimations() {
    const buttons = document.querySelectorAll('.cta-button');
    
    buttons.forEach(button => {
        // Ripple effect on click
        button.addEventListener('click', function(e) {
            createRipple(e, this);
        });

        // Hover glow effect
        button.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 8px 32px rgba(0, 0, 0, 0.2)';
        });

        button.addEventListener('mouseleave', function() {
            this.style.boxShadow = 'none';
        });
    });
}

/**
 * Create ripple effect on button click
 */
function createRipple(event, button) {
    const ripple = document.createElement('span');
    const rect = button.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;

    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    ripple.classList.add('ripple');

    button.appendChild(ripple);

    setTimeout(() => ripple.remove(), 600);
}

/**
 * Smooth scroll anchor links
 */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

// Initialize smooth scroll
initSmoothScroll();

// Expose for external use
window.HomeAnimations = {
    initScrollAnimations,
    initCounterAnimations,
    initParallaxEffect,
    initCardAnimations,
    initButtonAnimations
};
