<x-layouts.app-layout>
<!-- Mock Data -->
@php
$heroSlides = [
    [
        'title' => 'Selamat Datang di SDN 1 Banjaran',
        'subtitle' => 'Wujudkan Potensi Penuh Anak Anda dengan Pendidikan Berkualitas',
        'image' => 'https://picsum.photos/1920/600?random=1'
    ],
    [
        'title' => 'Prestasi Unggulan',
        'subtitle' => 'Raih Juara Nasional 2024 - Lomba Cerdas Cermat',
        'image' => 'https://picsum.photos/1920/600?random=2'
    ],
    [
        'title' => 'Aktivitas Seru',
        'subtitle' => 'Program Ekstrakurikuler yang Mengembangkan Potensi Anak',
        'image' => 'https://picsum.photos/1920/600?random=3'
    ]
];


// ============================================
// PENGUMUMAN TERBARU - Edit bagian ini untuk update notifikasi
// Ganti 'active' => true untuk aktifkan, false untuk sembunyikan
// ============================================
$announcement = [
    'active'  => false,
    'text'    => '',
    'link'    => '#',
    'label'   => '',
    'type'    => 'info',
];

$achievements = [
    ['title' => 'Juara 1 Lomba Cerdas Cermat', 'category' => 'Akademik', 'level' => 'Nasional', 'date' => '15 Nov 2024', 'description' => 'Prestasi gemilang tim SDN 1 Banjaran di ajang tingkat nasional'],
    ['title' => 'Juara 1 Futsal Cabang Dinas', 'category' => 'Olahraga', 'level' => 'Kota', 'date' => '10 Nov 2024', 'description' => 'Tim futsal kami mempertahankan gelar juara di tingkat kota'],
    ['title' => 'Juara 2 Karnaval Seni Rupa', 'category' => 'Seni', 'level' => 'Provinsi', 'date' => '05 Nov 2024', 'description' => 'Karya seni anak-anak SDN 1 diakui di tingkat provinsi'],
    ['title' => 'Juara Hafidz Quran', 'category' => 'Agama', 'level' => 'Kota', 'date' => '01 Nov 2024', 'description' => 'Program tahfidz quran mencapai prestasi gemilang']
];

$news = [
    ['title' => 'Pelaksanaan Tes Kesehatan Awal Tahun Ajaran', 'category' => 'Kesehatan', 'excerpt' => 'Semua siswa baru telah menjalani pemeriksaan kesehatan menyeluruh...', 'date' => '20 Feb 2025'],
    ['title' => 'Workshop Parenting untuk Orang Tua', 'category' => 'Event', 'excerpt' => 'Orang tua siswa diajak sharing tentang mendampingi belajar anak...', 'date' => '18 Feb 2025'],
    ['title' => 'Persiapan Ujian Akhir Semester 2', 'category' => 'Akademik', 'excerpt' => 'Tim guru intensif menyiapkan soal-soal ujian yang berkualitas...', 'date' => '15 Feb 2025'],
    ['title' => 'Turnamen Futsal Antar Kelas Berakhir', 'category' => 'Olahraga', 'excerpt' => 'Kelas 5B meraih juara umum dalam event olahraga terbesar...', 'date' => '12 Feb 2025'],
    ['title' => 'Kunjungan Ke Museum Geologi Bandung', 'category' => 'Kegiatan', 'excerpt' => 'Siswa kelas 4 melakukan pembelajaran experiential di museum...', 'date' => '10 Feb 2025'],
    ['title' => 'Pembentukan Pengurus OSIS 2025/2026', 'category' => 'Organisasi', 'excerpt' => 'Pelantikan pengurus organisasi siswa dimulai dengan upacara khidmat...', 'date' => '08 Feb 2025']
];

$extracurriculars = [
    ['name' => 'Pramuka', 'day' => 'Jum\'at', 'time' => '14:00-16:00', 'icon' => 'bi bi-tree'],
    ['name' => 'Tahfidz Quran', 'day' => 'Senin & Rabu', 'time' => '13:00-14:00', 'icon' => 'bi bi-book-half'],
    ['name' => 'Futsal', 'day' => 'Selasa & Kamis', 'time' => '15:00-16:30', 'icon' => 'bi bi-lightning-charge'],
    ['name' => 'Melukis', 'day' => 'Rabu', 'time' => '14:00-15:30', 'icon' => 'bi bi-palette'],
    ['name' => 'Robotika', 'day' => 'Senin', 'time' => '15:00-16:30', 'icon' => 'bi bi-cpu'],
    ['name' => 'Tari Tradisional', 'day' => 'Kamis', 'time' => '13:00-14:30', 'icon' => 'bi bi-music-note']
];

$stats = [
    ['number' => 450, 'label' => 'Siswa Aktif'],
    ['number' => 35, 'label' => 'Tenaga Pendidik'],
    ['number' => 120, 'label' => 'Prestasi Diraih'],
    ['number' => 1985, 'label' => 'Tahun Berdiri']
];

$galleries = [
    'Upacara Bendera Setiap Senin',
    'Field Trip ke Taman Safari',
    'Pelantikan OSIS 2025',
    'Acara Hari Olahraga',
    'Workshop Literasi Digital',
    'Pentas Seni Akhir Tahun',
    'Gathering Orang Tua Murid',
    'Kelas Bersih Program Lingkungan'
];
@endphp

<!-- Hero Section - Carousel -->
<section class="relative w-full h-screen overflow-hidden bg-primary" x-data="heroCarousel()" x-init="init()">
    @foreach($heroSlides as $index => $slide)
        <div class="absolute inset-0 w-full h-full bg-gray-300 transition-opacity duration-1000 ease-in-out" 
             :class="currentSlide === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0'"
             :key="'slide-' + {{ $index }}">
            <img src="{{ $slide['image'] }}" 
                 alt="{{ $slide['title'] }}" 
                 class="w-full h-full object-cover"
                 loading="lazy">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center text-white max-w-3xl mx-auto px-4 ">
                    <h1 class="text-4xl md:text-6xl font-bold mb-4 drop-shadow-lg">{{ $slide['title'] }}</h1>
                    <p class="text-lg md:text-2xl mb-8 drop-shadow-lg">{{ $slide['subtitle'] }}</p>
                    @if($announcement['active'])
                    <a href="{{ $announcement['link'] }}" 
                       class="inline-flex items-center gap-3 bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/30 text-white px-5 py-3 rounded-full transition-all duration-300 hover:scale-105 shadow-lg group max-w-sm">
                        {{-- Dot animasi --}}
                        <span class="relative flex-shrink-0 w-3 h-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75
                                @if($announcement['type'] === 'success') bg-green-400
                                @elseif($announcement['type'] === 'warning') bg-yellow-400
                                @else bg-blue-300 @endif"></span>
                            <span class="relative inline-flex rounded-full w-3 h-3
                                @if($announcement['type'] === 'success') bg-green-400
                                @elseif($announcement['type'] === 'warning') bg-yellow-300
                                @else bg-blue-300 @endif"></span>
                        </span>
                        {{-- Teks notifikasi --}}
                        <span class="text-sm font-medium italic truncate">{{ $announcement['text'] }}</span>
                        {{-- Label tombol --}}
                        <span class="flex-shrink-0 bg-accent text-primary text-xs font-bold px-3 py-1 rounded-full group-hover:bg-yellow-400 transition-colors duration-200">
                            {{ $announcement['label'] }} →
                        </span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    @endforeach

    <!-- Carousel Controls -->
    <button @click="prev()" 
            aria-label="Slide sebelumnya"
            class="absolute left-6 top-1/2 -translate-y-1/2 z-30 bg-white/50 hover:bg-white text-primary p-3 rounded-full transition shadow-lg hover:shadow-xl duration-300 transform hover:scale-110">
        <i class="bi bi-chevron-left text-xl"></i>
    </button>
    <button @click="next()" 
            aria-label="Slide berikutnya"
            class="absolute right-6 top-1/2 -translate-y-1/2 z-30 bg-white/50 hover:bg-white text-primary p-3 rounded-full transition shadow-lg hover:shadow-xl duration-300 transform hover:scale-110">
        <i class="bi bi-chevron-right text-xl"></i>
    </button>

    <!-- Dots / Indicators -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex space-x-2 z-30">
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
<section class="bg-primary py-10" id="counter-section">
    <div class="max-w-5xl mx-auto px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($stats as $index => $stat)
                <div class="text-center text-white group"
                     data-counter="true"
                     data-target="{{ $stat['number'] }}"
                     data-label="{{ $stat['label'] }}"
                     data-index="{{ $index }}">
                    <!-- Icon -->
                    <div class="w-11 h-11 mx-auto mb-3 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-all duration-300">
                        @if($index === 0)
                            <i class="bi bi-person-lines-fill text-base text-accent"></i>
                        @elseif($index === 1)
                            <i class="bi bi-person-video3 text-base text-accent"></i>
                        @elseif($index === 2)
                            <i class="bi bi-trophy text-base text-accent"></i>
                        @else
                            <i class="bi bi-building text-base text-accent"></i>
                        @endif
                    </div>
                    <!-- Number -->
                    <div class="text-3xl font-bold mb-1 tabular-nums">
                        <span class="counter-value">0</span>@if(strpos($stat['label'], 'Tahun') === false)<span class="text-yellow-300">+</span>@endif
                    </div>
                    <!-- Divider -->
                    <div class="w-8 h-0.5 bg-yellow-300 mx-auto my-2 rounded-full counter-bar" style="transform: scaleX(0); transform-origin: left;"></div>
                    <!-- Label -->
                    <p class="text-sm font-semibold text-blue-100">{{ $stat['label'] }}</p>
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
                    <img src="https://picsum.photos/400/480?random=100"
                         alt="Kepala Sekolah"
                         class="w-full object-cover object-top"
                         style="aspect-ratio: 10/14;">
                    <!-- Badge nama di bawah foto -->
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-primary/90 to-transparent px-4 py-4">
                        <p class="text-white font-bold text-sm leading-tight">Dr. Ahmad Suryanto, S.Pd., M.Pd.</p>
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
                    "Assalamu'alaikum Wr. Wb. Selamat datang di SDN 1 Banjaran. Kami percaya bahwa setiap anak memiliki potensi unik yang perlu digali dan dikembangkan secara maksimal."
                </p>
            </div>

            <p class="text-gray-600 leading-relaxed text-sm md:text-base mb-4">
                Sebagai kepala sekolah, saya berkomitmen untuk menciptakan lingkungan belajar yang mendukung, aman, dan inspiratif bagi seluruh siswa. Dengan dukungan guru yang profesional, kami siap membimbing generasi muda menjadi individu yang berkarakter, cerdas, dan beriman.
            </p>
            <p class="text-gray-600 leading-relaxed text-sm md:text-base">
                Mari bersama-sama membangun masa depan yang lebih cerah untuk anak-anak kita.
            </p>

            <!-- Tanda tangan area -->
            <div class="mt-6 flex items-center gap-4 pt-5 border-t border-gray-100">
                <div>
                    <p class="font-bold text-primary text-sm">Dr. Ahmad Suryanto, S.Pd., M.Pd.</p>
                    <p class="text-xs text-gray-400">Kepala SDN 1 Banjaran · Sejak 2018</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Singkat -->
<section class="bg-background py-16" data-section="tentang">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-primary text-center mb-4 ">Mengapa Memilih SDN 1 Banjaran?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-12">
            <div class="bg-white p-6 rounded-lg text-center shadow-md hover:shadow-lg transition-all duration-300" data-anim="fade-up" data-delay="0">
                <div class="mb-3"><i class="bi bi-book-half text-3xl text-accent"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2">Kurikulum Terpadu</h3>
                <p class="text-sm text-gray-600">Pendekatan pembelajaran yang mengintegrasikan akademik, karakter, dan keterampilan 21st century</p>
            </div>
            <div class="bg-white p-6 rounded-lg text-center shadow-md hover:shadow-lg transition-all duration-300" data-anim="fade-up" data-delay="120">
                <div class="mb-3"><i class="bi bi-person-video3 text-3xl text-accent"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2">Guru Berkualitas</h3>
                <p class="text-sm text-gray-600">Tim pengajar profesional, berpengalaman, dan terus mengikuti perkembangan metode pembelajaran terbaru</p>
            </div>
            <div class="bg-white p-6 rounded-lg text-center shadow-md hover:shadow-lg transition-all duration-300" data-anim="fade-up" data-delay="240">
                <div class="mb-3"><i class="bi bi-trophy text-3xl text-accent"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2">Prestasi Terbukti</h3>
                <p class="text-sm text-gray-600">Ratusan siswa berprestasi tiap tahun dalam akademik, olahraga, dan seni tingkat nasional</p>
            </div>
            <div class="bg-white p-6 rounded-lg text-center shadow-md hover:shadow-lg transition-all duration-300" data-anim="fade-up" data-delay="360">
                <div class="mb-3"><i class="bi bi-star-fill text-3xl text-accent"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2">Lingkungan Mendukung</h3>
                <p class="text-sm text-gray-600">Budaya sekolah yang positif, aman, dan mendorong each child's potential to its fullest</p>
            </div>
        </div>
    </div>
</section>
<!-- Prestasi Unggulan -->
<section class="bg-background py-16" data-section="prestasi">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-primary text-center mb-4 ">Prestasi Unggulan</h2>
        <p class="text-center text-gray-600 mb-12">Pencapaian gemilang yang membanggakan sepanjang tahun</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($achievements as $index => $achievement)
                <div class="transition-all duration-500 hover:-translate-y-2" data-anim="fade-up" data-delay="{{ $index * 130 }}">
                    @include('components.achievement-card', [
                        'title' => $achievement['title'],
                        'category' => $achievement['category'],
                        'level' => $achievement['level'],
                        'date' => $achievement['date'],
                        'description' => $achievement['description']
                    ])
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Berita Terbaru -->
<section class="max-w-6xl mx-auto px-4 py-16" data-section="berita">
    <h2 class="text-4xl font-bold text-primary text-center mb-4 ">Berita Terbaru</h2>
    <p class="text-center text-gray-600 mb-12">Update terkini dan informasi seputar kegiatan SDN 1 Banjaran</p>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach(array_slice($news, 0, 6) as $index => $item)
            <div class="transition-all duration-500" data-anim="fade-up" data-delay="{{ $index * 120 }}">
                @include('components.news-card', [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'date' => $item['date'],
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
        <h2 class="text-4xl font-bold text-primary text-center mb-4 ">Galeri Kegiatan</h2>
        <p class="text-center text-gray-600 mb-12">Momen-momen berharga dari berbagai kegiatan sekolah</p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach(array_slice($galleries, 0, 8) as $index => $gallery)
                <div class="transition-all duration-300" data-anim="scale-up" data-delay="{{ $index * 90 }}">
                    @include('components.gallery-card', [
                        'title' => $gallery,
                        'imageCount' => rand(5, 10)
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

<!-- Ekstrakurikuler -->
<section class="max-w-6xl mx-auto px-4 py-16" data-section="ekskul">
    <h2 class="text-4xl font-bold text-primary text-center mb-4 ">Program Ekstrakurikuler</h2>
    <p class="text-center text-gray-600 mb-12">Berbagai pilihan kegiatan untuk mengembangkan bakat dan minat siswa</p>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($extracurriculars as $index => $ekskul)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer" data-anim="fade-up" data-delay="{{ $index * 110 }}">
                <div class="mb-3 group-hover:scale-125 transition-transform duration-300"><i class="{{ $ekskul['icon'] }} text-3xl text-primary"></i></div>
                <h3 class="font-bold text-primary text-lg mb-2 group-hover:text-secondary transition-colors duration-200">{{ $ekskul['name'] }}</h3>
                <p class="text-sm text-gray-600 mb-2 flex items-center gap-2">
                    <i class="bi bi-calendar3-event text-accent text-xs"></i>{{ $ekskul['day'] }}
                </p>
                <p class="text-sm text-secondary font-semibold flex items-center gap-2">
                    <i class="bi bi-clock text-accent text-xs"></i>{{ $ekskul['time'] }}
                </p>
            </div>
        @endforeach
    </div>
</section>

<!-- Location & Maps -->
<section class="bg-background pt-16 pb-8" data-section="lokasi">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-primary text-center mb-12">Lokasi Kami</h2>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2" data-anim="slide-right">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.2987537450937!2d107.543!3d-6.943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68a0bfbfbfbfbf%3A0x0!2sSDN%201%20Banjaran!5e0!3m2!1sid!2sid!4v1629968449453"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                        class="rounded-xl shadow-lg w-full"></iframe>
            </div>
            <div class="space-y-4" data-anim="slide-left">
                <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 group">
                    <h3 class="font-bold text-primary text-base mb-2 flex items-center gap-2 group-hover:text-secondary transition-colors">
                        <i class="bi bi-geo-alt text-accent"></i> Alamat
                    </h3>
                    <p class="text-gray-600 text-sm ml-6">Jl. Raya Banjaran No. 123, Banjaran, Bandung 40377</p>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 group">
                    <h3 class="font-bold text-primary text-base mb-2 flex items-center gap-2 group-hover:text-secondary transition-colors">
                        <i class="bi bi-telephone text-accent"></i> Telepon
                    </h3>
                    <p class="text-gray-600 text-sm ml-6">(022) 5947-1234</p>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 group">
                    <h3 class="font-bold text-primary text-base mb-2 flex items-center gap-2 group-hover:text-secondary transition-colors">
                        <i class="bi bi-envelope text-accent"></i> Email
                    </h3>
                    <p class="text-gray-600 text-sm ml-6">info@sdn1banjaran.id</p>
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
            slides: {{ count($heroSlides) }},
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