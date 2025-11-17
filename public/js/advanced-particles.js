/**
 * Advanced Interactive Particles & Effects
 * Adds animated particles, shape morphing, and more wow factor
 */

class AdvancedParticles {
    constructor() {
        this.particles = [];
        this.init();
    }

    init() {
        this.createParticleBackgrounds();
        this.initMorphingShapes();
        this.initTextReveal();
        this.initProgressBars();
        this.initScrollSpy();
        this.initFloatingCTA();
    }

    /**
     * Create animated particle backgrounds
     */
    createParticleBackgrounds() {
        const sections = document.querySelectorAll('[data-particles]');
        sections.forEach(section => {
            this.addParticlesToSection(section);
        });
    }

    addParticlesToSection(section) {
        const canvas = document.createElement('canvas');
        canvas.className = 'particle-canvas';
        canvas.width = section.offsetWidth;
        canvas.height = section.offsetHeight;
        
        section.insertBefore(canvas, section.firstChild);
        
        const ctx = canvas.getContext('2d');
        const particles = [];
        
        // Create particles
        for (let i = 0; i < 20; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                radius: Math.random() * 3 + 1,
                vx: (Math.random() - 0.5) * 2,
                vy: (Math.random() - 0.5) * 2,
                opacity: Math.random() * 0.5 + 0.1
            });
        }

        const animate = () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = 'rgba(40, 66, 64, 0.1)';

            particles.forEach((p, i) => {
                p.x += p.vx;
                p.y += p.vy;

                // Bounce off edges
                if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
                if (p.y < 0 || p.y > canvas.height) p.vy *= -1;

                // Draw particle
                ctx.globalAlpha = p.opacity;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fill();

                // Draw connections
                particles.slice(i + 1).forEach(p2 => {
                    const dx = p.x - p2.x;
                    const dy = p.y - p2.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < 150) {
                        ctx.globalAlpha = (1 - dist / 150) * p.opacity * 0.3;
                        ctx.strokeStyle = 'rgba(40, 66, 64, 0.5)';
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.stroke();
                    }
                });
            });

            requestAnimationFrame(animate);
        };

        animate();
    }

    /**
     * Morphing shapes animation
     */
    initMorphingShapes() {
        document.querySelectorAll('[data-morph-shape]').forEach(el => {
            el.addEventListener('mouseenter', function() {
                this.style.animation = 'morphShape 0.6s ease-in-out';
            });
        });
    }

    /**
     * Text reveal on hover
     */
    initTextReveal() {
        document.querySelectorAll('[data-reveal-text]').forEach(el => {
            const text = el.textContent;
            el.innerHTML = text.split('').map((char, i) => 
                `<span style="animation: revealChar 0.5s ease-out ${i * 0.02}s both;">${char}</span>`
            ).join('');

            el.addEventListener('mouseenter', function() {
                this.querySelectorAll('span').forEach((span, i) => {
                    span.style.animation = `revealChar 0.5s ease-out ${i * 0.02}s both`;
                });
            });
        });
    }

    /**
     * Animated progress bars
     */
    initProgressBars() {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.dataset.animated) {
                    // Animate the fill bars
                    const fills = entry.target.querySelectorAll('.progress-fill');
                    const numbers = entry.target.querySelectorAll('.stat-number');
                    
                    fills.forEach((fill, idx) => {
                        const number = numbers[idx];
                        const target = parseInt(number.dataset.count);
                        const duration = 2000;
                        const start = Date.now();
                        
                        const update = () => {
                            const elapsed = Date.now() - start;
                            const progress = Math.min(elapsed / duration, 1);
                            const easeOut = 1 - Math.pow(1 - progress, 3);
                            const value = Math.floor(target * easeOut);
                            
                            fill.style.width = value + '%';
                            
                            if (progress < 1) {
                                requestAnimationFrame(update);
                            }
                        };
                        
                        requestAnimationFrame(update);
                    });
                    
                    entry.target.dataset.animated = 'true';
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.stats-grid').forEach(el => {
            observer.observe(el);
        });
    }

    /**
     * Scroll spy navigation highlighting
     */
    initScrollSpy() {
        const navLinks = document.querySelectorAll('[data-scroll-spy]');
        const sections = document.querySelectorAll('[data-section-id]');

        const highlightSection = () => {
            let current = '';

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;

                if (window.scrollY >= sectionTop - 200) {
                    current = section.dataset.sectionId;
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.dataset.scrollSpy === current) {
                    link.classList.add('active');
                    link.style.borderBottomColor = '#284240';
                }
            });
        };

        window.addEventListener('scroll', highlightSection);
    }

    /**
     * Floating CTA button
     */
    initFloatingCTA() {
        const floatingBtn = document.querySelector('[data-floating-cta]');
        if (!floatingBtn) return;

        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            floatingBtn.style.transform = `translateY(${Math.sin(scrolled * 0.01) * 10}px)`;
        });

        floatingBtn.addEventListener('click', (e) => {
            const ripple = document.createElement('span');
            ripple.style.animation = 'rippleFloat 0.6s ease-out';
            floatingBtn.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.advancedParticles = new AdvancedParticles();
    });
} else {
    window.advancedParticles = new AdvancedParticles();
}
