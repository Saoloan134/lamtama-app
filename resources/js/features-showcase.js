/**
 * Interactive Features Showcase
 * Animated tabs and interactive elements
 */

class FeaturesShowcase {
    constructor() {
        this.init();
    }

    init() {
        this.setupTabs();
        this.setupSliders();
    }

    setupTabs() {
        const tabButtons = document.querySelectorAll('[data-tab-btn]');
        const tabContents = document.querySelectorAll('[data-tab-content]');

        tabButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const tabName = button.dataset.tabBtn;
                this.activateTab(tabName, tabButtons, tabContents);
            });
        });
    }

    activateTab(tabName, buttons, contents) {
        buttons.forEach(btn => {
            btn.classList.toggle('active', btn.dataset.tabBtn === tabName);
        });

        contents.forEach(content => {
            if (content.dataset.tabContent === tabName) {
                content.style.display = 'block';
                content.classList.add('tab-active');
                setTimeout(() => content.style.opacity = '1', 10);
            } else {
                content.style.opacity = '0';
                setTimeout(() => content.style.display = 'none', 300);
            }
        });
    }

    setupSliders() {
        const sliders = document.querySelectorAll('[data-slider]');
        sliders.forEach(slider => {
            this.initSlider(slider);
        });
    }

    initSlider(slider) {
        const slides = slider.querySelectorAll('[data-slide]');
        const prevBtn = slider.querySelector('[data-slider-prev]');
        const nextBtn = slider.querySelector('[data-slider-next]');
        let currentSlide = 0;

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                this.showSlide(slider, currentSlide);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                currentSlide = (currentSlide + 1) % slides.length;
                this.showSlide(slider, currentSlide);
            });
        }

        // Auto-advance slides every 8 seconds
        setInterval(() => {
            currentSlide = (currentSlide + 1) % slides.length;
            this.showSlide(slider, currentSlide);
        }, 8000);
    }

    showSlide(slider, index) {
        const slides = slider.querySelectorAll('[data-slide]');
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
            slide.style.opacity = i === index ? '1' : '0';
        });
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new FeaturesShowcase();
});
