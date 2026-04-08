<x-layouts.app-layout>

<!-- Hero Section -->
<section class="bg-primary text-white py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Visi Kami</h1>
        <p class="text-2xl text-accent italic font-semibold">
            "{{ $visi }}"
        </p>
    </div>
</section>

<!-- Misi Section -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-4xl font-bold text-primary text-center mb-4">Misi Kami</h2>
    @php
    $misiGradients = [
        'from-[#1a3a6b] to-[#2D68C4]',
        'from-[#2D68C4] to-[#4a90d9]',
        'from-[#4a90d9] to-[#6aaee8]',
        'from-[#2D68C4] to-[#1a3a6b]',
        'from-[#163460] to-[#2D68C4]',
        'from-[#3a7bd5] to-[#5fa8e8]',
    ];
    $misiIcons = [
        'bi bi-journal-richtext',
        'bi bi-person-check-fill',
        'bi bi-calendar-check-fill',
        'bi bi-moon-stars-fill',
        'bi bi-shield-check',
        'bi bi-tree-fill',
        'bi bi-globe-asia-australia',
        'bi bi-flag-fill',
        'bi bi-people-fill',
    ];
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 mt-12">
        @foreach($misi as $i => $item)
        @php
            $g    = $misiGradients[$i % count($misiGradients)];
            $icon = $misiIcons[$i % count($misiIcons)];
        @endphp
        <div class="bg-gradient-to-br {{ $g }} text-white rounded-lg p-8 hover:shadow-lg transition">
            <div class="mb-3"><i class="{{ $icon }} text-2xl text-accent"></i></div>
            <p class="leading-relaxed">{{ $item }}</p>
        </div>
        @endforeach
    </div>
</section>

<!-- Values Section -->
<section class="bg-background py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-primary text-center mb-12">Nilai-Nilai Inti Kami</h2>
        <p class="text-center text-gray-700 max-w-4xl mx-auto leading-relaxed mb-4">{{ $valuesIntro }}</p>
        <p class="text-center font-semibold text-primary mb-12">Semboyan: #banggamelayanibangsa</p>
        @php
            $featuredValue = $values[0] ?? null;
            $otherValues = array_slice($values, 1);
        @endphp

        @if($featuredValue)
        <article class="bg-primary text-white rounded-2xl shadow-md p-8 md:p-10 mb-8 text-center">
            <div class="mx-auto mb-4 h-16 w-16 rounded-full bg-white/15 text-accent flex items-center justify-center">
                <i class="{{ $featuredValue['icon'] ?? 'bi bi-star-fill' }} text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-3">{{ $featuredValue['name'] ?? '-' }}</h3>
            <p class="leading-relaxed max-w-3xl mx-auto text-white/90">{{ $featuredValue['description'] ?? '' }}</p>
        </article>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 lg:gap-8 items-stretch">
            @foreach($otherValues as $val)
            <article class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 p-6 text-center h-full flex flex-col">
                <div class="mx-auto mb-4 h-14 w-14 rounded-full bg-accent/15 text-accent flex items-center justify-center">
                    <i class="{{ $val['icon'] ?? 'bi bi-star-fill' }} text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-primary mb-2">{{ $val['name'] ?? '-' }}</h3>
                <p class="text-gray-600 leading-relaxed mt-1">{{ $val['description'] ?? '' }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Komitmen Section -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-4xl font-bold text-primary text-center mb-12">Komitmen Kami</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h3 class="text-2xl font-bold text-primary mb-4">Untuk Siswa</h3>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Memberikan pendidikan yang merata dan adil untuk semua siswa</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Mengembangkan kepercayaan diri dan kemandirian siswa</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Menciptakan suasana belajar yang menyenangkan dan menginspirasi</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Membimbing siswa menjadi individu yang berbudi pekerti luhur</span>
                </li>
            </ul>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8">
            <h3 class="text-2xl font-bold text-primary mb-4">Untuk Orang Tua</h3>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Memberikan transparansi penuh tentang perkembangan anak</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Melibatkan orang tua dalam proses pendidikan anak</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Memberikan layanan komunikasi yang responsif dan baik</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Menjalin hubungan kemitraan yang kuat dan saling mendukung</span>
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-primary text-white py-12">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Mari Bersama Mewujudkan Visi dan Misi Kami</h2>
        <p class="text-lg mb-6">Daftarkan anak Anda dan jadilah bagian dari keluarga SDN 1 Banjaran</p>
        <a href="{{ route('kontak') }}" class="bg-accent hover:bg-yellow-600 text-primary font-bold px-8 py-3 rounded-lg transition inline-block">
            Hubungi Kami Sekarang
        </a>
    </div>
</section>

</x-layouts.app-layout>
