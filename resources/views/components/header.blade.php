@php
    $schoolSettings = \App\Models\SiteSetting::group('school');
    $socialFacebook = trim($schoolSettings['social_facebook'] ?? '');
    $socialInstagram = trim($schoolSettings['social_instagram'] ?? '');
    $socialYoutube = trim($schoolSettings['social_youtube'] ?? '');
@endphp

<!-- Header Component -->
<header x-data="{
    isSticky: false,
    mobileMenuOpen: false,
    activeMobileSection: null,
    activeDropdown: null,
    dropdownTimer: null,
    toggleMobileMenu() {
        this.mobileMenuOpen = !this.mobileMenuOpen;
    },
    toggleMobileSection(section) {
        this.activeMobileSection = this.activeMobileSection === section ? null : section;
    },
    closeMobileMenu() {
        this.mobileMenuOpen = false;
        this.activeMobileSection = null;
    }
}"
@scroll.window="isSticky = window.scrollY > 0"
@resize.window="if (window.innerWidth >= 1024) mobileMenuOpen = false"
@keydown.escape.window="closeMobileMenu()"
class="sticky top-0 z-[70] bg-white transition-all duration-300"
:class="isSticky ? 'shadow-[0_16px_32px_-22px_rgba(16,45,92,0.75)] border-b border-accent/45 backdrop-blur-sm bg-white/95' : 'shadow-md border-b border-transparent'">
    <!-- Top Bar Info -->
    <div class="bg-gradient-to-r from-primary to-secondary text-white text-xs py-2 hidden md:block">
        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <span><i class="bi bi-geo-alt mr-1"></i>Jl. Ngreco, Karangsari, Banjaran, Kec. Bangsri, Kab. Jepara 59453</span>
                <span><i class="bi bi-telephone mr-1"></i>6287722947376</span>
                <span><i class="bi bi-envelope mr-1"></i>esde1banjaran@gmail.com</span>
            </div>
            <div class="flex items-center space-x-3">
                @if($socialFacebook !== '')
                    <a href="{{ $socialFacebook }}" target="_blank" rel="noopener noreferrer" class="h-6 w-6 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/40 transition" aria-label="Facebook SDN 1 Banjaran">
                        <i class="bi bi-facebook text-sm"></i>
                    </a>
                @endif
                @if($socialInstagram !== '')
                    <a href="{{ $socialInstagram }}" target="_blank" rel="noopener noreferrer" class="h-6 w-6 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/40 transition" aria-label="Instagram SDN 1 Banjaran">
                        <i class="bi bi-instagram text-sm"></i>
                    </a>
                @endif
                @if($socialYoutube !== '')
                    <a href="{{ $socialYoutube }}" target="_blank" rel="noopener noreferrer" class="h-6 w-6 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/40 transition" aria-label="YouTube SDN 1 Banjaran">
                        <i class="bi bi-youtube text-sm"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="bg-primary text-white relative overflow-visible border-b border-white/20 shadow-[0_12px_28px_-20px_rgba(6,22,46,0.8)]">
        <div class="pointer-events-none absolute inset-0 opacity-35" style="background: linear-gradient(110deg, rgba(255,255,255,0.08), rgba(255,255,255,0) 30%, rgba(255,255,255,0.1) 62%, rgba(255,255,255,0));"></div>
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
            <!-- Logo & Branding -->
            <a href="/" class="min-w-0 flex items-center space-x-3 hover:opacity-90 transition mr-1 sm:mr-3 lg:mr-8">
                <div class="w-10 h-10 flex items-center justify-center overflow-hidden flex-shrink-0">
                    <img src="{{ asset('images/logo_sd.png') }}" alt="Logo SDN 1 Banjaran" class="w-full h-full object-contain" width="40" height="40" loading="eager" decoding="async" fetchpriority="high">
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-base sm:text-lg leading-tight truncate text-white">SDN 1 Banjaran</p>
                    <p class="text-xs text-blue-100 font-medium truncate">Sekolah Dasar Negeri</p>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center space-x-1">
                <a href="/" class="px-4 py-2 hover:bg-white/12 rounded-lg transition font-medium duration-200 border border-transparent hover:border-white/15">
                    <i class="bi bi-house mr-2"></i>Beranda
                </a>

                <!-- Profil Dropdown -->
                <div @mouseenter="clearTimeout(dropdownTimer); activeDropdown = 'profil'" @mouseleave="dropdownTimer = setTimeout(() => activeDropdown = null, 200)" class="relative">
                    <button class="px-4 py-2 hover:bg-white/12 rounded-lg transition font-medium duration-200 flex items-center space-x-1 border border-transparent hover:border-white/15">
                        <span><i class="bi bi-person-circle mr-1"></i>Profil</span>
                        <i class="bi bi-chevron-down text-xs transition-transform" :class="activeDropdown === 'profil' ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="activeDropdown === 'profil'" x-cloak style="display:none;"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute left-0 mt-0 w-56 bg-white text-[#161616] rounded-lg shadow-2xl border-t-4 border-accent overflow-hidden py-2 z-[90]">
                        <a href="{{ route('profil.tentang') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-info-circle mr-2"></i>Tentang Kami
                        </a>
                        <a href="{{ route('profil.visi-misi') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-bullseye mr-2"></i>Visi & Misi
                        </a>
                        <a href="{{ route('profil.kepala-sekolah') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-person-badge mr-2"></i>Kepala Sekolah
                        </a>
                        <a href="{{ route('profil.guru') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-person-video3 mr-2"></i>Tenaga Pendidik
                        </a>
                    </div>
                </div>

                <!-- Akademik Dropdown -->
                <div @mouseenter="clearTimeout(dropdownTimer); activeDropdown = 'akademik'" @mouseleave="dropdownTimer = setTimeout(() => activeDropdown = null, 200)" class="relative">
                    <button class="px-4 py-2 hover:bg-white/12 rounded-lg transition font-medium duration-200 flex items-center space-x-1 border border-transparent hover:border-white/15">
                        <span><i class="bi bi-book mr-1"></i>Akademik</span>
                        <i class="bi bi-chevron-down text-xs transition-transform" :class="activeDropdown === 'akademik' ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="activeDropdown === 'akademik'" x-cloak style="display:none;"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute left-0 mt-0 w-56 bg-white text-[#161616] rounded-lg shadow-2xl border-t-4 border-accent overflow-hidden py-2 z-[90]">
                        <a href="{{ route('akademik.kurikulum') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-mortarboard mr-2"></i>Kurikulum
                        </a>
                        <a href="{{ route('akademik.jadwal') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-calendar3-event mr-2"></i>Jadwal Pelajaran
                        </a>
                        <a href="{{ route('akademik.prestasi') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-trophy mr-2"></i>Prestasi
                        </a>
                    </div>
                </div>

                <!-- Kegiatan Dropdown -->
                <div @mouseenter="clearTimeout(dropdownTimer); activeDropdown = 'kegiatan'" @mouseleave="dropdownTimer = setTimeout(() => activeDropdown = null, 200)" class="relative">
                    <button class="px-4 py-2 hover:bg-white/12 rounded-lg transition font-medium duration-200 flex items-center space-x-1 border border-transparent hover:border-white/15">
                        <span><i class="bi bi-calendar3 mr-1"></i>Kegiatan</span>
                        <i class="bi bi-chevron-down text-xs transition-transform" :class="activeDropdown === 'kegiatan' ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="activeDropdown === 'kegiatan'" x-cloak style="display:none;"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute left-0 mt-0 w-56 bg-white text-[#161616] rounded-lg shadow-2xl border-t-4 border-accent overflow-hidden py-2 z-[90]">
                        <a href="{{ route('kegiatan.berita') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-newspaper mr-2"></i>Berita & Artikel
                        </a>
                        <a href="{{ route('kegiatan.galeri') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-images mr-2"></i>Galeri
                        </a>
                        <a href="{{ route('kegiatan.ekstrakurikuler') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-primary font-regular duration-150 border-l-4 border-transparent hover:border-accent transition">
                            <i class="bi bi-star-fill mr-2"></i>Ekstrakurikuler
                        </a>
                    </div>
                </div>

                <a href="{{ route('spmb') }}" class="ml-2 bg-secondary hover:bg-secondary/90 text-primary font-bold px-4 py-2 rounded-xl transition-all duration-200 ease-out transform-gpu hover:-translate-y-1 active:translate-y-px active:scale-[0.97] shadow-md hover:shadow-xl active:shadow-sm">
                    <i class="bi bi-mortarboard mr-2"></i>SPMB
                </a>

                <!-- CTA Button -->
                <a href="{{ route('kontak') }}" class="ml-2 bg-accent hover:bg-yellow-500 text-primary font-bold px-4 py-2 rounded-xl transition-all duration-200 ease-out transform-gpu hover:-translate-y-1 active:translate-y-px active:scale-[0.97] shadow-md hover:shadow-xl active:shadow-sm">
                    <i class="bi bi-envelope mr-2"></i>Hubungi
                </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button @click="toggleMobileMenu()" data-menu-toggle class="lg:hidden h-11 w-11 inline-flex items-center justify-center rounded-xl border border-white/25 bg-white/10 text-2xl hover:bg-white/20 transition-all duration-250 transform-gpu active:scale-95 active:rotate-3 shadow-sm" :class="mobileMenuOpen ? 'text-primary bg-white shadow-md ring-2 ring-white/35' : 'text-white'" aria-label="Toggle menu navigasi mobile" :aria-expanded="mobileMenuOpen ? 'true' : 'false'">
                <i :class="mobileMenuOpen ? 'bi bi-x-lg rotate-180 scale-110' : 'bi bi-list rotate-0 scale-100'" class="transition-transform duration-300 ease-out"></i>
            </button>
        </div>

        <div x-show="mobileMenuOpen" x-cloak style="display:none;"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/35 lg:hidden z-40"
             @click="closeMobileMenu()"
             aria-hidden="true"></div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-cloak style="display:none;"
               x-transition:enter="transition ease-out duration-260"
               x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98] max-h-0"
               x-transition:enter-end="opacity-100 translate-y-0 scale-100 max-h-screen"
               x-transition:leave="transition ease-in duration-180"
               x-transition:leave-start="opacity-100 translate-y-0 scale-100 max-h-screen"
               x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98] max-h-0"
             data-mobile-menu
             @click.outside="closeMobileMenu()"
             class="lg:hidden absolute left-0 right-0 top-full z-50 bg-gradient-to-b from-blue-700 to-blue-800 px-4 pt-3 pb-4 border-t border-secondary/30 overflow-hidden max-h-[calc(100vh-5.5rem)] overflow-y-auto shadow-2xl">
            <div class="space-y-2">
                <div class="grid grid-cols-2 gap-2 pb-2 border-b border-white/15">
                    <a href="{{ route('spmb') }}" @click="closeMobileMenu()" class="block bg-secondary hover:bg-secondary/90 text-primary font-bold px-3 py-2.5 rounded-lg transition text-center text-sm shadow-sm" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                        <i class="bi bi-mortarboard mr-1"></i>SPMB
                    </a>
                    <a href="{{ route('kontak') }}" @click="closeMobileMenu()" class="block bg-accent hover:bg-yellow-500 text-primary font-bold px-3 py-2.5 rounded-lg transition text-center text-sm shadow-sm" x-transition:enter="transition ease-out duration-250 delay-50" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                        <i class="bi bi-envelope mr-1"></i>Kontak
                    </a>
                </div>

                <a href="/" @click="closeMobileMenu()" class="block hover:bg-white/10 hover:text-secondary rounded-lg px-4 py-3 transition font-medium duration-200" x-transition:enter="transition ease-out duration-250 delay-75" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                    <i class="bi bi-house mr-2"></i>Beranda
                </a>

                <div class="rounded-lg px-4">
                    <button type="button" @click="toggleMobileSection('profil')" class="w-full hover:bg-white/10 rounded-lg transition font-medium duration-200 py-3 flex items-center justify-between">
                        <span><i class="bi bi-person-circle mr-2"></i>Profil</span>
                        <i class="bi bi-chevron-right transition-transform duration-250" :class="activeMobileSection === 'profil' ? 'rotate-90' : ''"></i>
                    </button>
                    <div x-show="activeMobileSection === 'profil'" x-cloak style="display:none;"
                         x-transition:enter="transition ease-out duration-220"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-160"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="ml-4 mt-2 space-y-2 text-sm border-l-2 border-secondary/50 pl-4 pb-2">
                        <a href="{{ route('profil.tentang') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Tentang Kami</a>
                        <a href="{{ route('profil.visi-misi') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Visi & Misi</a>
                        <a href="{{ route('profil.kepala-sekolah') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Kepala Sekolah</a>
                        <a href="{{ route('profil.guru') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Tenaga Pendidik</a>
                    </div>
                </div>

                <div class="rounded-lg px-4">
                    <button type="button" @click="toggleMobileSection('akademik')" class="w-full hover:bg-white/10 rounded-lg transition font-medium duration-200 py-3 flex items-center justify-between">
                        <span><i class="bi bi-book mr-2"></i>Akademik</span>
                        <i class="bi bi-chevron-right transition-transform duration-250" :class="activeMobileSection === 'akademik' ? 'rotate-90' : ''"></i>
                    </button>
                    <div x-show="activeMobileSection === 'akademik'" x-cloak style="display:none;"
                         x-transition:enter="transition ease-out duration-220"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-160"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="ml-4 mt-2 space-y-2 text-sm border-l-2 border-secondary/50 pl-4 pb-2">
                        <a href="{{ route('akademik.kurikulum') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Kurikulum</a>
                        <a href="{{ route('akademik.jadwal') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Jadwal Pelajaran</a>
                        <a href="{{ route('akademik.prestasi') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Prestasi</a>
                    </div>
                </div>

                <div class="rounded-lg px-4">
                    <button type="button" @click="toggleMobileSection('kegiatan')" class="w-full hover:bg-white/10 rounded-lg transition font-medium duration-200 py-3 flex items-center justify-between">
                        <span><i class="bi bi-calendar3 mr-2"></i>Kegiatan</span>
                        <i class="bi bi-chevron-right transition-transform duration-250" :class="activeMobileSection === 'kegiatan' ? 'rotate-90' : ''"></i>
                    </button>
                    <div x-show="activeMobileSection === 'kegiatan'" x-cloak style="display:none;"
                         x-transition:enter="transition ease-out duration-220"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-160"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="ml-4 mt-2 space-y-2 text-sm border-l-2 border-secondary/50 pl-4 pb-2">
                        <a href="{{ route('kegiatan.berita') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Berita & Artikel</a>
                        <a href="{{ route('kegiatan.galeri') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Galeri</a>
                        <a href="{{ route('kegiatan.ekstrakurikuler') }}" @click="closeMobileMenu()" class="block hover:text-secondary transition py-2">Ekstrakurikuler</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
