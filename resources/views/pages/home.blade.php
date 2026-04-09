<x-layouts.app-layout>

<!-- Hero Section - Carousel -->
<section class="relative w-full h-[34svh] min-h-[220px] sm:min-h-[280px] md:h-screen overflow-hidden bg-primary" x-data="heroCarousel()" x-init="init()">
    @foreach($heroSlides as $index => $slide)
        <div class="absolute inset-0 w-full h-full bg-gray-300 transition-opacity duration-1000 ease-in-out"
             :class="currentSlide === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0'"
             :key="'slide-' + {{ $index }}">
              <img src="{{ $slide->image_url }}"
                  alt="{{ $slide->title }}"
                  class="w-full h-full object-cover object-[center_35%] md:object-center"
                  decoding="async"
                  @if($index === 0)
                  loading="eager"
                  fetchpriority="high"
                  @else
                  loading="lazy"
                  @endif>

              <div class="absolute inset-0 bg-black/40"></div>
            <div class="absolute inset-0 z-20 flex items-center justify-center px-2">
                <div class="text-center text-white max-w-3xl mx-auto px-4">
                    <h1 class="text-xl sm:text-2xl md:text-6xl font-bold mb-2 sm:mb-3 md:mb-4 drop-shadow-lg">{{ $slide->title }}</h1>
                    <p class="text-xs sm:text-sm md:text-2xl mb-3 sm:mb-5 md:mb-8 drop-shadow-lg">{{ $slide->subtitle }}</p>
                    @if($announcement->is_active)
                    <a href="{{ $announcement->link }}"
                       class="inline-flex items-center gap-2 sm:gap-3 bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/30 text-white px-3 sm:px-5 py-2 sm:py-3 rounded-full transition-all duration-300 hover:scale-105 shadow-lg group max-w-[92vw] sm:max-w-sm">
                        {{-- Dot animasi --}}
                        <span class="relative flex-shrink-0 w-3 h-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75
                                @if($announcement->type === 'success') bg-green-400
                                @elseif($announcement->type === 'warning') bg-yellow-400
                                @else bg-blue-300 @endif"></span>
                            <span class="relative inline-flex rounded-full w-3 h-3
                                @if($announcement->type === 'success') bg-green-400
                                @elseif($announcement->type === 'warning') bg-yellow-300
                                @else bg-blue-300 @endif"></span>
                        </span>
                        {{-- Teks notifikasi --}}
                        <span class="text-xs sm:text-sm font-medium italic truncate">{{ $announcement->text }}</span>
                        {{-- Label tombol --}}
                        <span class="flex-shrink-0 bg-accent text-primary text-[10px] sm:text-xs font-bold px-2 sm:px-3 py-1 rounded-full group-hover:bg-yellow-400 transition-colors duration-200">
                            {{ $announcement->label }} →
                        </span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    @endforeach

    <!-- Dots / Indicators -->
    <div class="absolute bottom-3 md:bottom-8 left-1/2 -translate-x-1/2 flex space-x-2 z-30">
        @foreach($heroSlides as $index => $slide)
            <button @click="goToSlide({{ $index }})"
                    :class="currentSlide === {{ $index }} ? 'bg-accent w-8 scale-100' : 'bg-white/60 w-2 hover:w-4 scale-90'"
                    class="h-2 rounded-full transition-all duration-300 hover:bg-accent focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2"
                    :aria-label="'Slide ' + {{ $index + 1 }}"
                    :aria-current="currentSlide === {{ $index }} ? 'true' : 'false'">
            </button>
        @endforeach
    </div>
</section>

<!-- Counter Statistics -->
<section class="bg-primary py-7 md:py-10" id="counter-section">
    <div class="max-w-5xl mx-auto px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            @foreach($stats as $index => $stat)
                <div class="text-center text-white group"
                     data-counter="true"
                     data-target="{{ $stat->number }}"
                     data-label="{{ $stat->label }}"
                     data-index="{{ $index }}">
                    <!-- Icon -->
                    <div class="w-9 h-9 md:w-11 md:h-11 mx-auto mb-2 md:mb-3 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-all duration-300">
                        @if($index === 0)
                            <i class="bi bi-person-lines-fill text-sm md:text-base text-accent"></i>
                        @elseif($index === 1)
                            <i class="bi bi-person-video3 text-sm md:text-base text-accent"></i>
                        @elseif($index === 2)
                            <i class="bi bi-trophy text-sm md:text-base text-accent"></i>
                        @else
                            <i class="bi bi-building text-sm md:text-base text-accent"></i>
                        @endif
                    </div>
                    <!-- Number -->
                    <div class="text-2xl md:text-3xl font-bold mb-1 tabular-nums">
                        <span class="counter-value">0</span>@if(strpos($stat->label, 'Tahun') === false && stripos($stat->label, 'Siswa') === false && stripos($stat->label, 'Pendidik') === false)<span class="text-yellow-300">+</span>@endif
                    </div>
                    <!-- Divider -->
                    <div class="w-7 md:w-8 h-0.5 bg-yellow-300 mx-auto my-1.5 md:my-2 rounded-full counter-bar" style="transform: scaleX(0); transform-origin: left;"></div>
                    <!-- Label -->
                    <p class="text-xs md:text-sm font-semibold text-blue-100">{{ $stat->label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Sambutan Kepala Sekolah -->
<section class="max-w-6xl mx-auto px-4 py-16" data-section="sambutan">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

        <!-- Kolom Foto -->
        <div class="flex justify-center" data-anim="slide-right">
            <div class="relative w-72">
                <!-- Dekorasi kotak biru di belakang -->
                <div class="absolute -bottom-3 -right-3 w-full h-full rounded-2xl bg-primary/10 border-2 border-primary/20"></div>
                <!-- Dekorasi titik-titik -->
                <div class="absolute -top-4 -left-4 w-20 h-20 opacity-20"
                     style="background-image: radial-gradient(circle, #2D68C4 1.5px, transparent 1.5px); background-size: 10px 10px;"></div>

                <!-- Frame foto -->
                <div class="relative rounded-2xl overflow-hidden shadow-xl border-4 border-white">
                    @php
                        $ppRaw = $principal['principal_photo'] ?? '';
                        $ppUrl = $ppRaw
                            ? (str_starts_with($ppRaw, 'http') ? $ppRaw : asset('storage/' . $ppRaw))
                            : 'https://picsum.photos/400/480?random=100';
                    @endphp
                    <img src="{{ $ppUrl }}"
                         alt="Kepala Sekolah"
                         class="w-full object-cover object-top"
                         loading="lazy"
                         decoding="async"
                         width="400"
                         height="480"
                         style="aspect-ratio: 10/14;">
                    <!-- Badge nama di bawah foto -->
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-primary/90 to-transparent px-4 py-4">
                        <p class="text-white font-bold text-sm leading-tight">{{ $principal['principal_name'] ?? 'Kepala Sekolah' }}</p>
                        <p class="text-blue-200 text-xs mt-0.5">Kepala Sekolah SDN 1 Banjaran</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Teks -->
        <div data-anim="slide-left">
            <!-- Label kecil -->
            <span class="inline-block bg-primary/10 text-primary text-xs font-bold px-3 py-1 rounded-full mb-3 uppercase tracking-wide">
                Sambutan Kepala Sekolah
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-5 leading-tight">
                Membangun Generasi<br><span class="text-primary">Berakhlak & Berprestasi</span>
            </h2>

            <!-- Teks sambutan dengan tanda petik -->
            <div class="relative pl-5 border-l-4 border-accent mb-5">
                <p class="text-gray-600 leading-relaxed text-sm md:text-base italic">
                    "{{ $principal['principal_greeting'] ?? 'Selamat datang di SDN 1 Banjaran.' }}"
                </p>
            </div>

            <p class="text-gray-600 leading-relaxed text-sm md:text-base mb-4">
                {{ $principal['principal_bio'] ?? '' }}
            </p>

            <!-- Tanda tangan area -->
            <div class="mt-6 flex items-center gap-4 pt-5 border-t border-gray-100">
                <div>
                    <p class="font-bold text-primary text-sm">{{ $principal['principal_name'] ?? 'Kepala Sekolah' }}</p>
                    <p class="text-xs text-gray-400">Kepala SDN 1 Banjaran{{ !empty($principal['principal_since']) ? ' · Sejak ' . $principal['principal_since'] : '' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Singkat -->
<section class="bg-background py-16" data-section="tentang">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-primary text-center mb-4 ">Mengapa Memilih SDN 1 Banjaran?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-12">
            <div class="bg-white p-6 rounded-lg text-center shadow-md hover:shadow-lg transition-all duration-300 card-interactive" data-anim="fade-up" data-delay="0">
                <div class="mb-3"><i class="bi bi-book-half text-3xl text-accent"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2">Kurikulum Terpadu</h3>
                <p class="text-sm text-gray-600">Pembelajaran mengikuti kurikulum nasional yang dipadukan dengan penguatan literasi, numerasi, dan karakter siswa.</p>
            </div>
            <div class="bg-white p-6 rounded-lg text-center shadow-md hover:shadow-lg transition-all duration-300 card-interactive" data-anim="fade-up" data-delay="120">
                <div class="mb-3"><i class="bi bi-person-video3 text-3xl text-accent"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2">Guru Berkualitas</h3>
                <p class="text-sm text-gray-600">Guru mendampingi siswa dengan sabar, komunikatif, dan aktif membangun kerja sama dengan orang tua.</p>
            </div>
            <div class="bg-white p-6 rounded-lg text-center shadow-md hover:shadow-lg transition-all duration-300 card-interactive" data-anim="fade-up" data-delay="240">
                <div class="mb-3"><i class="bi bi-trophy text-3xl text-accent"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2">Prestasi Terbukti</h3>
                <p class="text-sm text-gray-600">Siswa rutin mengikuti lomba akademik dan nonakademik di tingkat kecamatan hingga kabupaten.</p>
            </div>
            <div class="bg-white p-6 rounded-lg text-center shadow-md hover:shadow-lg transition-all duration-300 card-interactive" data-anim="fade-up" data-delay="360">
                <div class="mb-3"><i class="bi bi-star-fill text-3xl text-accent"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2">Lingkungan Mendukung</h3>
                <p class="text-sm text-gray-600">Lingkungan sekolah bersih, aman, dan ramah sehingga anak nyaman belajar serta berinteraksi setiap hari.</p>
            </div>
        </div>
    </div>
</section>
<!-- Prestasi Unggulan -->
<section class="bg-background py-16" data-section="prestasi">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-primary text-center mb-4 ">Prestasi Unggulan</h2>
        <p class="text-center text-gray-600 mb-12">Pencapaian gemilang yang membanggakan sepanjang tahun</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($achievements as $index => $achievement)
                <div class="transition-all duration-500 hover:-translate-y-2" data-anim="fade-up" data-delay="{{ $index * 130 }}">
                    @include('components.achievement-card', [
                        'title' => $achievement->title,
                        'category' => $achievement->category,
                        'level' => $achievement->level,
                        'date' => $achievement->date_label,
                        'description' => $achievement->description,
                        'photo' => $achievement->photo_url,
                    ])
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Berita Terbaru -->
<section class="max-w-6xl mx-auto px-4 py-16" data-section="berita">
    <h2 class="text-3xl md:text-4xl font-bold text-primary text-center mb-4 ">Berita Terbaru</h2>
    <p class="text-center text-gray-600 mb-12">Update terkini dan informasi seputar kegiatan SDN 1 Banjaran</p>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($news->take(6) as $index => $item)
            <div class="transition-all duration-500" data-anim="fade-up" data-delay="{{ $index * 120 }}">
                @include('components.news-card', [
                    'title' => $item->title,
                    'category' => $item->category,
                    'excerpt' => $item->excerpt,
                    'date' => $item->formatted_date,
                    'image' => $item->image_url,
                    'link' => route('kegiatan.berita')
                ])
            </div>
        @endforeach
    </div>
    <div class="text-center mt-10">
        <a href="{{ route('kegiatan.berita') }}" class="btn-primary hover:scale-105 active:scale-95 transition-transform">
            <i class="bi bi-newspaper mr-2"></i>Lihat Semua Berita
        </a>
    </div>
</section>

<!-- Galeri Preview -->
<section class="bg-background py-16" data-section="galeri">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-primary text-center mb-4 ">Galeri Kegiatan</h2>
        <p class="text-center text-gray-600 mb-12">Momen-momen berharga dari berbagai kegiatan sekolah</p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($galleries->take(8) as $index => $gallery)
                <div class="transition-all duration-300" data-anim="scale-up" data-delay="{{ $index * 90 }}">
                    @include('components.gallery-card', [
                        'title' => $gallery->title,
                        'image' => $gallery->cover_url,
                        'imageCount' => $gallery->photos_count ?? $gallery->photos()->count()
                    ])
                </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('kegiatan.galeri') }}" class="btn-primary hover:scale-105 active:scale-95 transition-transform">
                <i class="bi bi-images mr-2"></i>Lihat Semua Galeri
            </a>
        </div>
    </div>
</section>

@include('components.facilities-section')

<!-- Ekstrakurikuler -->
<section class="max-w-6xl mx-auto px-4 py-16" data-section="ekskul">
    <h2 class="text-3xl md:text-4xl font-bold text-primary text-center mb-4 ">Program Ekstrakurikuler</h2>
    <p class="text-center text-gray-600 mb-12">Berbagai pilihan kegiatan untuk mengembangkan bakat dan minat siswa</p>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($extracurriculars as $index => $ekskul)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-2xl transition-all duration-300 group cursor-pointer card-interactive" data-anim="fade-up" data-delay="{{ $index * 110 }}">
                <div class="mb-3 group-hover:scale-125 transition-transform duration-300"><i class="{{ $ekskul->icon }} text-3xl text-accent"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2 group-hover:text-secondary transition-colors duration-200">{{ $ekskul->name }}</h3>
                <p class="text-sm text-gray-600 mb-2 flex items-center gap-2">
                    <i class="bi bi-calendar3-event text-accent text-xs"></i>{{ $ekskul->day }}
                </p>
                <p class="text-sm text-secondary font-semibold flex items-center gap-2">
                    <i class="bi bi-clock text-accent text-xs"></i>{{ $ekskul->time_slot }}
                </p>
            </div>
        @endforeach
    </div>
</section>

<!-- Location & Maps -->
<section class="bg-background pt-16 pb-8" data-section="lokasi">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-primary text-center mb-12">Lokasi Kami</h2>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2" data-anim="slide-right">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d989.181!2d110.7821434!3d-6.5286726!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7123bdc190d7cb%3A0xf6d250b62565582c!2sSD%20Negeri%201%20BANJARAN!5e0!3m2!1sid!2sid!4v1741600000000!5m2!1sid!2sid"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                        class="rounded-xl shadow-lg w-full"></iframe>
            </div>
            <div class="space-y-4" data-anim="slide-left">
                <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 group card-interactive">
                    <h3 class="font-bold text-primary text-base mb-2 flex items-center gap-2 group-hover:text-secondary transition-colors">
                        <i class="bi bi-geo-alt text-accent"></i> Alamat
                    </h3>
                    <p class="text-gray-600 text-sm ml-6">Jl. Ngreco, Karangsari, Banjaran, Kec. Bangsri, Kabupaten Jepara, Jawa Tengah 59453</p>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 group card-interactive">
                    <h3 class="font-bold text-primary text-base mb-2 flex items-center gap-2 group-hover:text-secondary transition-colors">
                        <i class="bi bi-telephone text-accent"></i> Telepon
                    </h3>
                    <p class="text-gray-600 text-sm ml-6">6287722947376</p>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 group card-interactive">
                    <h3 class="font-bold text-primary text-base mb-2 flex items-center gap-2 group-hover:text-secondary transition-colors">
                        <i class="bi bi-envelope text-accent"></i> Email
                    </h3>
                    <p class="text-gray-600 text-sm ml-6">esde1banjaran@gmail.com</p>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 group">
                    <h3 class="font-bold text-primary text-base mb-2 flex items-center gap-2 group-hover:text-secondary transition-colors">
                        <i class="bi bi-clock text-accent"></i> Jam Kerja
                    </h3>
                    <p class="text-gray-600 text-sm ml-6">Senin – Jumat<br>07:00 – 16:00 WIB</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-primary py-10" data-section="cta">
    <div class="max-w-3xl mx-auto px-4 text-center text-white" data-anim="zoom-in">
        <h2 class="text-2xl font-semibold mb-2">Daftarkan Anak Anda Sekarang</h2>
        <a href="{{ route('kontak') }}" class="bg-accent hover:bg-yellow-500 text-primary font-semibold px-7 py-2.5 rounded-lg text-sm transition-all duration-200 inline-block hover:scale-105 active:scale-95 shadow-md hover:shadow-lg">
            <i class="bi bi-telephone mr-2"></i>Hubungi Kami
        </a>
    </div>
</section>


<style>
    /* =============================================
       SCROLL ANIMATION SYSTEM
       Tipe: slide-up, slide-left, slide-right,
             scale-up, zoom-in, flip-up
    ============================================= */

    [data-anim] {
        will-change: transform, opacity;
    }

    /* slide-up */
    [data-anim="slide-up"] {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    }
    [data-anim="slide-up"].anim-done {
        opacity: 1;
        transform: translateY(0);
    }

    /* fade-up: fade kuat + naik, paling natural */
    [data-anim="fade-up"] {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
    }
    [data-anim="fade-up"].anim-done {
        opacity: 1;
        transform: translateY(0);
    }

    /* slide-left (masuk dari kanan) */
    [data-anim="slide-left"] {
        opacity: 0;
        transform: translateX(60px);
        transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    }
    [data-anim="slide-left"].anim-done {
        opacity: 1;
        transform: translateX(0);
    }

    /* slide-right (masuk dari kiri) */
    [data-anim="slide-right"] {
        opacity: 0;
        transform: translateX(-60px);
        transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    }
    [data-anim="slide-right"].anim-done {
        opacity: 1;
        transform: translateX(0);
    }

    /* scale-up */
    [data-anim="scale-up"] {
        opacity: 0;
        transform: scale(0.88) translateY(24px);
        transition: opacity 0.6s cubic-bezier(0.34, 1.56, 0.64, 1),
                    transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    [data-anim="scale-up"].anim-done {
        opacity: 1;
        transform: scale(1) translateY(0);
    }

    /* zoom-in */
    [data-anim="zoom-in"] {
        opacity: 0;
        transform: scale(0.8);
        transition: opacity 0.7s cubic-bezier(0.34, 1.56, 0.64, 1),
                    transform 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    [data-anim="zoom-in"].anim-done {
        opacity: 1;
        transform: scale(1);
    }

    /* Section heading: fade + slide up saat masuk */
    [data-section] h2,
    [data-section] > div > h2,
    [data-section] > div > div > h2 {
        opacity: 0;
        transform: translateY(24px);
        transition: opacity 0.6s ease 0.05s, transform 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.05s;
    }
    [data-section].section-active h2,
    [data-section].section-active > div > h2,
    [data-section].section-active > div > div > h2 {
        opacity: 1;
        transform: translateY(0);
    }
    /* Sub-heading / deskripsi section */
    [data-section] > p.text-center,
    [data-section] > div > p.text-center,
    [data-section] > div > div > p.text-center {
        opacity: 0;
        transform: translateY(16px);
        transition: opacity 0.5s ease 0.2s, transform 0.5s ease 0.2s;
    }
    [data-section].section-active > p.text-center,
    [data-section].section-active > div > p.text-center,
    [data-section].section-active > div > div > p.text-center {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<script>
    // =============================================
    // UNIVERSAL SCROLL ANIMATION ENGINE
    // Mendukung: slide-up, slide-left, slide-right,
    //            scale-up, zoom-in
    // Reset + replay setiap kali masuk viewport
    // =============================================
    (function() {
        function initAnimations() {
            // Observer untuk elemen individual [data-anim]
            const elemObs = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    const el = entry.target;
                    const delay = parseInt(el.dataset.delay) || 0;
                    if (entry.isIntersecting) {
                        setTimeout(() => el.classList.add('anim-done'), delay);
                    } else {
                        el.classList.remove('anim-done');
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            // Observer untuk section — heading underline + trigger children
            const sectionObs = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('section-active');
                    } else {
                        entry.target.classList.remove('section-active');
                    }
                });
            }, { threshold: 0.08 });

            document.querySelectorAll('[data-anim]').forEach(el => elemObs.observe(el));
            document.querySelectorAll('[data-section]').forEach(el => sectionObs.observe(el));
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAnimations);
        } else {
            initAnimations();
        }
    })();

    function heroCarousel() {
        return {
            currentSlide: 0,
            slides: {{ $heroSlides->count() }},
            autoPlayInterval: null,

            init() {
                // Set initial slide
                this.currentSlide = 0;

                // Start auto-play
                this.startAutoPlay();
            },

            next() {
                this.currentSlide = (this.currentSlide + 1) % this.slides;
                this.resetAutoPlay();
            },

            prev() {
                this.currentSlide = (this.currentSlide - 1 + this.slides) % this.slides;
                this.resetAutoPlay();
            },

            goToSlide(index) {
                this.currentSlide = index % this.slides;
                this.resetAutoPlay();
            },

            startAutoPlay() {
                this.autoPlayInterval = setInterval(() => {
                    this.currentSlide = (this.currentSlide + 1) % this.slides;
                }, 5000);
            },

            resetAutoPlay() {
                clearInterval(this.autoPlayInterval);
                this.startAutoPlay();
            }
        }
    }

    // Counter Animation - triggers EVERY time section enters viewport
    function animateCounter(el) {
        const target = parseInt(el.dataset.target);
        const valueEl = el.querySelector('.counter-value');
        const barEl = el.querySelector('.counter-bar');
        const index = parseInt(el.dataset.index);
        const duration = 2500;
        const delay = index * 200;

        // Reset dulu sebelum animasi
        valueEl.textContent = '0';
        if (barEl) {
            barEl.style.transition = 'none';
            barEl.style.transform = 'scaleX(0)';
        }

        setTimeout(() => {
            // Animate bar
            if (barEl) {
                barEl.style.transition = 'transform 2s cubic-bezier(0.25, 1, 0.5, 1)';
                barEl.style.transform = 'scaleX(1)';
            }

            // Easing easeOutExpo - sangat smooth
            const easeOutExpo = t => t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
            const startTime = performance.now();

            const update = (currentTime) => {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easedProgress = easeOutExpo(progress);
                const current = Math.round(easedProgress * target);
                valueEl.textContent = current.toLocaleString('id-ID');

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    valueEl.textContent = target.toLocaleString('id-ID');
                }
            };
            requestAnimationFrame(update);
        }, delay);
    }

    // Observer tanpa .once — trigger SETIAP kali masuk viewport
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counters = entry.target.querySelectorAll('[data-counter="true"]');
                counters.forEach(counter => animateCounter(counter));
            }
        });
    }, { threshold: 0.4 });

    const counterSection = document.getElementById('counter-section');
    if (counterSection) counterObserver.observe(counterSection);
</script>
</x-layouts.app-layout>
