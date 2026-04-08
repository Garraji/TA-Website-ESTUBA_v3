<!-- Header Component -->
@php
    $socialFacebook = \App\Models\SiteSetting::get('social_facebook', '');
    $socialInstagram = \App\Models\SiteSetting::get('social_instagram', '');
    $socialYoutube = \App\Models\SiteSetting::get('social_youtube', '');
@endphp

<header x-data="{
    isSticky: false,
    mobileMenuOpen: false,
    activeDropdown: null,
    dropdownTimer: null
}"
@scroll.window="isSticky = window.scrollY > 0"
class="sticky top-0 z-40 bg-white transition-all duration-300"
:class="isSticky ? 'shadow-lg border-b-4 border-accent' : 'shadow-md'">
    <!-- Top Bar Info -->
    <div class="bg-gradient-to-r from-primary to-secondary text-white text-xs py-2 hidden md:block">
        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <span><i class="bi bi-geo-alt mr-1"></i>Jl. Ngreco, Karangsari, Banjaran, Kec. Bangsri, Kab. Jepara 59453</span>
                <span><i class="bi bi-telephone mr-1"></i>087722947376</span>
                <span><i class="bi bi-envelope mr-1"></i>esde1banjaran@gmail.com</span>
            </div>
            <div class="flex items-center space-x-3">
                @if($socialFacebook)
                <a href="{{ $socialFacebook }}" target="_blank" rel="noopener noreferrer" class="h-6 w-6 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/40 transition">
                    <i class="bi bi-facebook text-sm"></i>
                </a>
                @endif
                @if($socialInstagram)
                <a href="{{ $socialInstagram }}" target="_blank" rel="noopener noreferrer" class="h-6 w-6 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/40 transition">
                    <i class="bi bi-instagram text-sm"></i>
                </a>
                @endif
                @if($socialYoutube)
                <a href="{{ $socialYoutube }}" target="_blank" rel="noopener noreferrer" class="h-6 w-6 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/40 transition">
                    <i class="bi bi-youtube text-sm"></i>
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="bg-primary text-white">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <!-- Logo & Branding -->
            <a href="/" class="flex min-w-0 items-center space-x-3 hover:opacity-90 transition mr-3 sm:mr-8">
                <img src="{{ asset('images/logo_sd.png') }}" alt="Logo SDN 1 Banjaran" class="h-10 w-auto object-contain flex-shrink-0" height="40" loading="eager" decoding="async" fetchpriority="high">
                <div class="min-w-0">
                    <p class="font-bold text-base sm:text-lg leading-tight truncate">SDN 1 Banjaran</p>
                    <p class="text-xs text-secondary font-medium truncate">Sekolah Dasar Negeri</p>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center space-x-1">
                <a href="/" class="px-4 py-2 hover:bg-white/10 rounded transition font-medium duration-200">
                    <i class="bi bi-house mr-2"></i>Beranda
                </a>

                <!-- Profil Dropdown -->
                <div @mouseenter="clearTimeout(dropdownTimer); activeDropdown = 'profil'" @mouseleave="dropdownTimer = setTimeout(() => activeDropdown = null, 200)" class="relative">
                    <button class="px-4 py-2 hover:bg-white/10 rounded transition font-medium duration-200 flex items-center space-x-1">
                        <span><i class="bi bi-person-circle mr-1"></i>Profil</span>
                        <i class="bi bi-chevron-down text-xs transition-transform" :class="activeDropdown === 'profil' ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="activeDropdown === 'profil'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute left-0 mt-0 w-56 bg-white text-[#161616] rounded-lg shadow-2xl border-t-4 border-accent overflow-hidden py-2 z-50">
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
                    <button class="px-4 py-2 hover:bg-white/10 rounded transition font-medium duration-200 flex items-center space-x-1">
                        <span><i class="bi bi-book mr-1"></i>Akademik</span>
                        <i class="bi bi-chevron-down text-xs transition-transform" :class="activeDropdown === 'akademik' ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="activeDropdown === 'akademik'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute left-0 mt-0 w-56 bg-white text-[#161616] rounded-lg shadow-2xl border-t-4 border-accent overflow-hidden py-2 z-50">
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
                    <button class="px-4 py-2 hover:bg-white/10 rounded transition font-medium duration-200 flex items-center space-x-1">
                        <span><i class="bi bi-calendar3 mr-1"></i>Kegiatan</span>
                        <i class="bi bi-chevron-down text-xs transition-transform" :class="activeDropdown === 'kegiatan' ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="activeDropdown === 'kegiatan'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute left-0 mt-0 w-56 bg-white text-[#161616] rounded-lg shadow-2xl border-t-4 border-accent overflow-hidden py-2 z-50">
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

                <a href="{{ route('spmb') }}" class="ml-2 bg-secondary hover:bg-secondary/90 text-primary font-bold px-4 py-2 rounded-lg transition shadow-md hover:shadow-lg">
                    <i class="bi bi-mortarboard mr-2"></i>SPMB
                </a>

                <!-- CTA Button -->
                <a href="{{ route('kontak') }}" class="ml-2 bg-accent hover:bg-yellow-600 text-primary font-bold px-4 py-2 rounded-lg transition shadow-md hover:shadow-lg">
                    <i class="bi bi-envelope mr-2"></i>Hubungi
                </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" data-menu-toggle class="lg:hidden flex-shrink-0 text-2xl hover:text-primary transition duration-200" :class="mobileMenuOpen ? 'text-primary' : ''">
                <i :class="mobileMenuOpen ? 'bi bi-x-lg' : 'bi bi-list'"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 max-h-0"
             x-transition:enter-end="opacity-100 max-h-screen"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 max-h-screen"
             x-transition:leave-end="opacity-0 max-h-0"
             data-mobile-menu
             class="lg:hidden bg-gradient-to-b from-blue-700 to-blue-800 px-4 py-4 border-t-2 border-secondary/30 overflow-hidden">
            <div class="space-y-2">
                <a href="/" @click="mobileMenuOpen = false" class="block hover:bg-white/10 hover:text-secondary rounded px-4 py-3 transition font-medium duration-200">
                    <i class="bi bi-house mr-2"></i>Beranda
                </a>

                <details class="cursor-pointer group rounded px-4">
                    <summary class="hover:bg-white/10 rounded transition font-medium duration-200 py-3 flex items-center justify-between">
                        <span><i class="bi bi-person-circle mr-2"></i>Profil</span>
                        <i class="bi bi-chevron-right group-open:rotate-90 transition-transform duration-200"></i>
                    </summary>
                    <div class="ml-4 mt-2 space-y-2 text-sm border-l-2 border-secondary/50 pl-4 pb-2">
                        <a href="{{ route('profil.tentang') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Tentang Kami</a>
                        <a href="{{ route('profil.visi-misi') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Visi & Misi</a>
                        <a href="{{ route('profil.kepala-sekolah') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Kepala Sekolah</a>
                        <a href="{{ route('profil.guru') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Tenaga Pendidik</a>
                    </div>
                </details>

                <details class="cursor-pointer group rounded px-4">
                    <summary class="hover:bg-white/10 rounded transition font-medium duration-200 py-3 flex items-center justify-between">
                        <span><i class="bi bi-book mr-2"></i>Akademik</span>
                        <i class="bi bi-chevron-right group-open:rotate-90 transition-transform duration-200"></i>
                    </summary>
                    <div class="ml-4 mt-2 space-y-2 text-sm border-l-2 border-secondary/50 pl-4 pb-2">
                        <a href="{{ route('akademik.kurikulum') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Kurikulum</a>
                        <a href="{{ route('akademik.jadwal') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Jadwal Pelajaran</a>
                        <a href="{{ route('akademik.prestasi') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Prestasi</a>
                    </div>
                </details>

                <details class="cursor-pointer group rounded px-4">
                    <summary class="hover:bg-white/10 rounded transition font-medium duration-200 py-3 flex items-center justify-between">
                        <span><i class="bi bi-calendar3 mr-2"></i>Kegiatan</span>
                        <i class="bi bi-chevron-right group-open:rotate-90 transition-transform duration-200"></i>
                    </summary>
                    <div class="ml-4 mt-2 space-y-2 text-sm border-l-2 border-secondary/50 pl-4 pb-2">
                        <a href="{{ route('kegiatan.berita') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Berita & Artikel</a>
                        <a href="{{ route('kegiatan.galeri') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Galeri</a>
                        <a href="{{ route('kegiatan.ekstrakurikuler') }}" @click="mobileMenuOpen = false" class="block hover:text-secondary transition py-2">Ekstrakurikuler</a>
                    </div>
                </details>

                <a href="{{ route('spmb') }}" @click="mobileMenuOpen = false" class="block bg-secondary hover:bg-secondary/90 text-primary font-bold px-4 py-3 rounded-lg transition mt-2 text-center shadow-md hover:shadow-lg">
                    <i class="bi bi-mortarboard mr-2"></i>SPMB
                </a>

                <a href="{{ route('kontak') }}" @click="mobileMenuOpen = false" class="block bg-accent hover:bg-yellow-600 text-primary font-bold px-4 py-3 rounded-lg transition mt-4 text-center">
                    <i class="bi bi-envelope mr-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </nav>
</header>
