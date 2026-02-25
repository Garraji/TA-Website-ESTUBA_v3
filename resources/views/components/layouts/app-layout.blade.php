<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SDN 1 Banjaran - Sekolah Dasar berkualitas dengan pendidikan holistik, fasilitas modern, dan prestasi gemilang. Membentuk generasi berakhlak mulia dan berprestasi.">
    <meta name="keywords" content="SDN 1 Banjaran, Sekolah Dasar, Pendidikan, Bandung">
    <meta name="author" content="SDN 1 Banjaran">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="{{ $title ?? 'SDN 1 Banjaran' }} - Sekolah Dasar Negeri 1 Banjaran">
    <meta property="og:description" content="Sekolah Dasar berkualitas dengan pendidikan holistik dan fasilitas modern">
    <meta name="theme-color" content="#2D68C4">
    
    <title>{{ $title ?? 'Beranda' }} - SDN 1 Banjaran</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans text-[#161616] bg-[#F8FAFC] antialiased" x-data="appState()" x-init="init()" @scroll.window="onScroll()">
    <!-- Skip to main content link for accessibility -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-primary focus:text-white focus:px-4 focus:py-2 focus:rounded">
        Lompat ke konten utama
    </a>

    <!-- Loading Screen -->
    <div id="loadingScreen" x-show="loading"
         x-transition:leave="transition ease-in-out duration-700"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] flex items-center justify-center"
         style="background: linear-gradient(135deg, #1a3a6b 0%, #2D68C4 60%, #1e90d4 100%);">

        <div class="text-center select-none">

            <!-- SVG Ukir Animasi -->
            <div class="relative mx-auto mb-6" style="width: 140px; height: 140px;">

                <!-- Lingkaran luar berputar perlahan -->
                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 140 140" fill="none">
                    <circle cx="70" cy="70" r="64"
                        stroke="rgba(255,255,255,0.10)"
                        stroke-width="1.5"/>
                    <circle cx="70" cy="70" r="64"
                        stroke="rgba(255,210,0,0.5)"
                        stroke-width="1.5"
                        stroke-dasharray="100 302"
                        stroke-linecap="round"
                        style="animation: rotateRing 3s linear infinite; transform-origin: 70px 70px;"/>
                    <circle cx="70" cy="70" r="64"
                        stroke="rgba(255,210,0,0.25)"
                        stroke-width="1"
                        stroke-dasharray="40 362"
                        stroke-linecap="round"
                        style="animation: rotateRing 3s linear infinite reverse; transform-origin: 70px 70px;"/>
                </svg>

                <!-- Bintang sudut ukir -->
                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 140 140" fill="none"
                     style="animation: fadePulse 2s ease-in-out infinite;">
                    <circle cx="70" cy="6"  r="2.5" fill="rgba(255,210,0,0.7)"/>
                    <circle cx="70" cy="134" r="2.5" fill="rgba(255,210,0,0.7)"/>
                    <circle cx="6"  cy="70" r="2.5" fill="rgba(255,210,0,0.7)"/>
                    <circle cx="134" cy="70" r="2.5" fill="rgba(255,210,0,0.7)"/>
                    <circle cx="25" cy="25" r="1.8" fill="rgba(255,255,255,0.4)"/>
                    <circle cx="115" cy="25" r="1.8" fill="rgba(255,255,255,0.4)"/>
                    <circle cx="25" cy="115" r="1.8" fill="rgba(255,255,255,0.4)"/>
                    <circle cx="115" cy="115" r="1.8" fill="rgba(255,255,255,0.4)"/>
                </svg>

                <!-- Logo sekolah di tengah -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="relative">
                        <!-- Efek cahaya di belakang logo -->
                        <div class="absolute inset-0 rounded-full"
                             style="background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%); width: 90px; height: 90px; top: -5px; left: -5px;"></div>
                        <div class="relative z-10 rounded-full flex items-center justify-center overflow-hidden"
                             style="width: 72px; height: 72px; background: white; box-shadow: 0 0 24px rgba(255,210,0,0.35), 0 0 0 3px rgba(255,255,255,0.3);">
                            <img src="{{ asset('images/logo_sd.png') }}"
                                 alt="Logo SDN 1 Banjaran"
                                 style="width: 58px; height: 58px; object-fit: contain;">
                        </div>
                    </div>
                </div>

                <!-- Ukiran garis diagonal -->
                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 140 140" fill="none">
                    <line x1="70" y1="6" x2="70" y2="20"
                          stroke="rgba(255,210,0,0.6)" stroke-width="1.5" stroke-linecap="round"
                          style="animation: carveLine 1.8s ease-in-out infinite alternate;"/>
                    <line x1="70" y1="120" x2="70" y2="134"
                          stroke="rgba(255,210,0,0.6)" stroke-width="1.5" stroke-linecap="round"
                          style="animation: carveLine 1.8s ease-in-out infinite alternate 0.3s;"/>
                    <line x1="6" y1="70" x2="20" y2="70"
                          stroke="rgba(255,210,0,0.6)" stroke-width="1.5" stroke-linecap="round"
                          style="animation: carveLine 1.8s ease-in-out infinite alternate 0.6s;"/>
                    <line x1="120" y1="70" x2="134" y2="70"
                          stroke="rgba(255,210,0,0.6)" stroke-width="1.5" stroke-linecap="round"
                          style="animation: carveLine 1.8s ease-in-out infinite alternate 0.9s;"/>
                </svg>

            </div>

            <!-- Teks -->
            <div style="animation: fadeSlideUp 0.8s ease-out both;">
                <p class="text-white font-bold text-xl tracking-widest uppercase"
                   style="letter-spacing: 0.25em; text-shadow: 0 0 20px rgba(255,210,0,0.3);">
                    SDN 1 Banjaran
                </p>
                <p class="text-blue-200 text-xs mt-1 tracking-widest uppercase" style="letter-spacing: 0.2em;">
                    Sekolah Dasar Negeri
                </p>
            </div>

            <!-- Progress dots -->
            <div class="flex justify-center gap-2 mt-6">
                <span class="w-1.5 h-1.5 rounded-full bg-yellow-300"
                      style="animation: dotPulse 1.2s ease-in-out infinite 0s;"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-yellow-300"
                      style="animation: dotPulse 1.2s ease-in-out infinite 0.2s;"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-yellow-300"
                      style="animation: dotPulse 1.2s ease-in-out infinite 0.4s;"></span>
            </div>
        </div>

        <style>
            @keyframes rotateRing {
                from { transform: rotate(0deg); }
                to   { transform: rotate(360deg); }
            }
            @keyframes fadePulse {
                0%, 100% { opacity: 0.4; }
                50%       { opacity: 1; }
            }
            @keyframes carveLine {
                0%   { opacity: 0.2; stroke-width: 1; }
                100% { opacity: 1;   stroke-width: 2; }
            }
            @keyframes fadeSlideUp {
                from { opacity: 0; transform: translateY(12px); }
                to   { opacity: 1; transform: translateY(0); }
            }
            @keyframes dotPulse {
                0%, 100% { opacity: 0.2; transform: scale(0.8); }
                50%       { opacity: 1;   transform: scale(1.3); }
            }
        </style>
    </div>

    <!-- Scroll Progress Bar -->
    <div class="fixed top-0 left-0 right-0 h-1 bg-gradient-to-r from-primary via-secondary to-accent z-40 transition-all duration-200" :style="{ width: scrollPercentage + '%' }" role="progressbar" :aria-valuenow="Math.round(scrollPercentage)" aria-valuemin="0" aria-valuemax="100" aria-label="Progress scroll halaman"></div>

    <!-- Header -->
    @include('components.header')

    <!-- Main Content -->
    <main class="min-h-screen" id="main-content">
        {{ $slot }}
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/6281234567890?text=Halo, saya ingin bertanya tentang SDN 1 Banjaran" 
       target="_blank" 
       rel="noopener noreferrer"
       aria-label="Chat via WhatsApp"
       x-show="scrollY > 200"
       x-transition:enter="transition ease-out duration-300"
       x-transition:leave="transition ease-in duration-200"
       class="fixed bottom-8 right-8 bg-green-500 hover:bg-green-600 text-white rounded-full p-4 shadow-lg hover:shadow-2xl transition-all z-40 hover:scale-110 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-500">
        <i class="fab fa-whatsapp text-2xl" aria-hidden="true"></i>
        <span class="sr-only">Hubungi kami melalui WhatsApp</span>
    </a>

    <!-- Back to Top Button -->
    <button @click="scrollToTop()" 
            x-show="scrollY > 300"
            x-transition:enter="transition ease-out duration-300"
            x-transition:leave="transition ease-in duration-200"
            aria-label="Kembali ke atas halaman"
            class="fixed bottom-8 right-24 bg-primary hover:bg-blue-700 text-white rounded-full p-3 shadow-lg hover:shadow-2xl transition-all z-40 hover:scale-110 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <script>
        // Ensure appState is available
        if (typeof appState === 'undefined') {
            window.appState = () => {
                return {
                    loading: true,
                    loadingStart: Date.now(),
                    scrollY: 0,
                    scrollPercentage: 0,
                    mobileMenuOpen: false,

                    init() {
                        // Loading awal halaman
                        setTimeout(() => {
                            this.loading = false;
                        }, Math.max(1500, 1500 - (Date.now() - this.loadingStart)));
                        this.onScroll();

                        // Loading saat navigasi antar halaman
                        this.initNavLoading();
                    },

                    initNavLoading() {
                        const self = this;

                        document.addEventListener('click', function(e) {
                            const link = e.target.closest('a');
                            if (!link) return;

                            const href = link.getAttribute('href');
                            if (!href) return;

                            // Abaikan: anchor, javascript, external, mailto, tel, download, blank
                            if (
                                href.startsWith('#') ||
                                href.startsWith('javascript') ||
                                href.startsWith('mailto') ||
                                href.startsWith('tel') ||
                                href.startsWith('http') ||
                                link.hasAttribute('download') ||
                                link.getAttribute('target') === '_blank'
                            ) return;

                            // Abaikan jika halaman tujuan sama
                            const currentPath = window.location.pathname;
                            try {
                                const targetPath = new URL(href, window.location.origin).pathname;
                                if (currentPath === targetPath) return;
                            } catch(err) { return; }

                            // Tampilkan loading lalu navigasi
                            e.preventDefault();
                            self.loading = true;

                            setTimeout(() => {
                                window.location.href = href;
                            }, 350);
                        });

                        // Matikan loading saat halaman di-restore dari cache (tombol back)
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
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    }
                };
            };
        }

        // Initialize Intersection Observer for scroll animations
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('[data-animate]').forEach(el => {
                observer.observe(el);
            });

            // Counter animation for stats
            document.querySelectorAll('[data-counter]').forEach(el => {
                const target = parseInt(el.dataset.counter);
                if (!isNaN(target)) {
                    let current = 0;
                    const duration = 2000;
                    const increment = target / (duration / 16);
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            el.textContent = target.toLocaleString('id-ID');
                            clearInterval(timer);
                        } else {
                            el.textContent = Math.floor(current).toLocaleString('id-ID');
                        }
                    }, 16);
                }
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            const mobileMenu = document.querySelector('[data-mobile-menu]');
            const menuToggle = document.querySelector('[data-menu-toggle]');
            
            if (mobileMenu && menuToggle && !mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) {
                // Auto-close mobile menu on click outside
            }
        });
    </script>
</body>
</html>