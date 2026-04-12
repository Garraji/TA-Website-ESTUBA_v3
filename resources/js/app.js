import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
document.documentElement.classList.add('js-ready');

// ====================================
// Global Application State
// ====================================
window.appState = () => {
    return {
        loading: true,
        scrollY: 0,
        scrollPercentage: 0,
        mobileMenuOpen: false,
        searchOpen: false,

        init() {
            const loaderStart = performance.now();
            const minLoaderDuration = 700;
            const hideLoader = () => {
                const elapsed = performance.now() - loaderStart;
                const waitTime = Math.max(0, minLoaderDuration - elapsed);
                window.setTimeout(() => {
                    this.loading = false;
                }, waitTime);
            };
            if (document.readyState === 'complete') {
                hideLoader();
            } else {
                window.addEventListener('load', hideLoader, { once: true });
            }
            this.onScroll();
            this.initNavLoading();
        },

        initNavLoading() {
            const self = this;

            document.addEventListener('click', function(e) {
                const link = e.target.closest('a');
                if (!link) return;

                const href = link.getAttribute('href');
                if (!href) return;

                if (
                    href.startsWith('#') ||
                    href.startsWith('javascript') ||
                    href.startsWith('mailto') ||
                    href.startsWith('tel') ||
                    href.startsWith('http') ||
                    link.hasAttribute('download') ||
                    link.getAttribute('target') === '_blank'
                ) return;

                const currentPath = window.location.pathname;
                try {
                    const targetPath = new URL(href, window.location.origin).pathname;
                    if (currentPath === targetPath) return;
                } catch (err) {
                    return;
                }

                e.preventDefault();
                self.loading = true;

                setTimeout(() => {
                    window.location.href = href;
                }, 380);
            });

            window.addEventListener('pageshow', function(e) {
                if (e.persisted) {
                    self.loading = false;
                }
            });
        },

        onScroll() {
            this.scrollY = window.scrollY;
            const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
            this.scrollPercentage = scrollHeight > 0 ? (this.scrollY / scrollHeight) * 100 : 0;
        },

        scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    };
};

// ====================================
// Carousel Component
// ====================================
window.carousel = () => {
    return {
        currentSlide: 0,
        slides: [],
        autoplayInterval: null,

        init() {
            this.slides = document.querySelectorAll('[data-carousel-slide]');
            this.startAutoplay();
        },

        next() {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        },

        prev() {
            this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
        },

        goTo(index) {
            this.currentSlide = index;
        },

        startAutoplay() {
            this.autoplayInterval = setInterval(() => {
                this.next();
            }, 5000);
        },

        stopAutoplay() {
            clearInterval(this.autoplayInterval);
        }
    };
};

// ====================================
// Counter Component (For Stats)
// ====================================
window.counterUp = (element, target, duration = 2000) => {
    let current = 0;
    const increment = target / (duration / 16);

    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = Math.floor(target).toLocaleString('id-ID');
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current).toLocaleString('id-ID');
        }
    }, 16);
};

// ====================================
// Form Validator Component
// ====================================
window.formValidator = () => {
    return {
        formData: {
            name: '',
            email: '',
            phone: '',
            subject: '',
            message: ''
        },
        errors: {},
        success: false,
        loading: false,

        validate() {
            this.errors = {};

            if (!this.formData.name.trim()) {
                this.errors.name = 'Nama harus diisi';
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!this.formData.email.trim()) {
                this.errors.email = 'Email harus diisi';
            } else if (!emailRegex.test(this.formData.email)) {
                this.errors.email = 'Format email tidak valid';
            }

            if (!this.formData.phone.trim()) {
                this.errors.phone = 'Nomor telepon harus diisi';
            } else if (!/^[\d\s+-]+$/.test(this.formData.phone)) {
                this.errors.phone = 'Format nomor telepon tidak valid';
            }

            if (!this.formData.subject.trim()) {
                this.errors.subject = 'Subjek harus diisi';
            }

            if (!this.formData.message.trim()) {
                this.errors.message = 'Pesan harus diisi';
            } else if (this.formData.message.length < 10) {
                this.errors.message = 'Pesan minimal 10 karakter';
            }

            return Object.keys(this.errors).length === 0;
        },

        async submitForm() {
            if (!this.validate()) return;

            this.loading = true;
            // Simulated submission
            await new Promise(resolve => setTimeout(resolve, 1500));

            this.success = true;
            this.resetForm();
            this.loading = false;

            setTimeout(() => {
                this.success = false;
            }, 3000);
        },

        resetForm() {
            this.formData = {
                name: '',
                email: '',
                phone: '',
                subject: '',
                message: ''
            };
            this.errors = {};
        }
    };
};

// ====================================
// Accordion Component
// ====================================
window.accordion = () => {
    return {
        activeItem: null,

        toggle(item) {
            this.activeItem = this.activeItem === item ? null : item;
        },

        isActive(item) {
            return this.activeItem === item;
        }
    };
};

// ====================================
// Modal Component
// ====================================
window.modal = () => {
    return {
        isOpen: false,
        title: '',
        content: '',

        open(title, content) {
            this.title = title;
            this.content = content;
            this.isOpen = true;
            document.body.style.overflow = 'hidden';
        },

        close() {
            this.isOpen = false;
            document.body.style.overflow = 'auto';
        }
    };
};

// ====================================
// Intersection Observer for Scroll Animations
// ====================================
window.initScrollAnimations = () => {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in');
                if (entry.target.dataset.animation) {
                    entry.target.classList.add(`animate-${entry.target.dataset.animation}`);
                }
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('[data-animate]').forEach(el => {
        observer.observe(el);
    });
};

// ====================================
// Generic reveal animation for UI blocks
// ====================================
window.initModernReveals = () => {
    const revealEls = document.querySelectorAll('[data-reveal]:not([data-reveal-init])');
    if (!revealEls.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) {
        revealEls.forEach((el) => {
            el.classList.add('is-visible');
            el.setAttribute('data-reveal-init', 'true');
        });
        return;
    }

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;

            const delay = Number(entry.target.dataset.revealDelay || 0);
            window.setTimeout(() => {
                entry.target.classList.add('is-visible');
            }, delay);

            observer.unobserve(entry.target);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    });

    revealEls.forEach((el) => {
        el.setAttribute('data-reveal-init', 'true');
        revealObserver.observe(el);
    });
};

// ====================================
// Initialize Alpine
// ====================================
Alpine.start();

// Initialize scroll animations after DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.initScrollAnimations();
        window.initModernReveals();
    });
} else {
    window.initScrollAnimations();
    window.initModernReveals();
}
