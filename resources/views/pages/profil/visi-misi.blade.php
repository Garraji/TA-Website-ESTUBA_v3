<x-layouts.app-layout>

<x-page-hero
    title="Visi Misi"
    subtitle="Arah dan tujuan pendidikan SDN 1 Banjaran."
    eyebrow="Arah Pendidikan"
    icon="bi bi-bullseye"
/>

<!-- Visi Section -->
<section class="max-w-6xl mx-auto px-4 page-surface pt-10 pb-4">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 md:p-8 shadow-sm">
        <h2 class="text-3xl font-bold mb-3">Visi Kami</h2>
        <p class="text-base font-normal text-gray-700 leading-relaxed">
            {{ $visi }}
        </p>
    </div>
</section>

<!-- Misi Section -->
<section class="max-w-6xl mx-auto px-4 page-surface py-12">
    <h2 class="text-3xl font-bold text-primary text-center mb-2">Misi Kami</h2>
    <p class="text-center text-gray-600 mb-8">Langkah nyata untuk mewujudkan visi sekolah.</p>
    @php
    $misiIcons = ['bi bi-book-half', 'bi bi-star-fill', 'bi bi-heart', 'bi bi-building', 'bi bi-people', 'bi bi-rocket'];
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($misi as $i => $item)
        @php
            $icon = $misiIcons[$i % count($misiIcons)];
        @endphp
        <div class="bg-white border border-slate-200 rounded-2xl p-5 md:p-6 shadow-sm hover:shadow-md transition">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-accent border border-slate-200 inline-flex items-center justify-center shrink-0">
                    <i class="{{ $icon }}"></i>
                </div>
                <div>
                    <p class="text-slate-700 leading-relaxed">{{ $item }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Values Section -->
<section class="bg-background py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-primary text-center mb-2">Nilai-Nilai Inti BerAKHLAK</h2>
        <p class="text-center text-gray-600 mb-8">Berorientasi Pelayanan, Akuntabel, Kompeten, Harmonis, Loyal, Adaptif, Kolaboratif.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @php
                $berakhlakValues = [
                    [
                        'icon' => 'bi bi-chat-heart',
                        'name' => 'Berorientasi Pelayanan',
                        'description' => 'Ramah, cekatan, solutif, dan dapat diandalkan dalam melayani masyarakat.',
                    ],
                    [
                        'icon' => 'bi bi-shield-check',
                        'name' => 'Akuntabel',
                        'description' => 'Jujur, disiplin, dan bertanggung jawab atas setiap amanah yang diberikan.',
                    ],
                    [
                        'icon' => 'bi bi-mortarboard',
                        'name' => 'Kompeten',
                        'description' => 'Terus belajar dan meningkatkan kemampuan untuk hasil kerja terbaik.',
                    ],
                    [
                        'icon' => 'bi bi-people',
                        'name' => 'Harmonis',
                        'description' => 'Saling peduli dan menghargai perbedaan demi lingkungan kerja yang kondusif.',
                    ],
                    [
                        'icon' => 'bi bi-flag',
                        'name' => 'Loyal',
                        'description' => 'Berdedikasi tinggi dan mengutamakan kepentingan bangsa dan negara.',
                    ],
                    [
                        'icon' => 'bi bi-arrow-repeat',
                        'name' => 'Adaptif',
                        'description' => 'Terbuka pada perubahan, inovatif, dan sigap menghadapi tantangan baru.',
                    ],
                    [
                        'icon' => 'bi bi-diagram-3',
                        'name' => 'Kolaboratif',
                        'description' => 'Membangun kerja sama sinergis lintas pihak untuk tujuan bersama.',
                    ],
                ];
            @endphp
            @foreach($berakhlakValues as $val)
            <div class="bg-white border-l-4 border-accent p-4 rounded">
                <h3 class="font-bold text-primary mb-2"><i class="{{ $val['icon'] }} mr-2 text-accent text-base"></i>{{ $val['name'] }}</h3>
                <p class="text-sm text-gray-600">{{ $val['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Komitmen Section -->
<section class="max-w-6xl mx-auto px-4 page-surface py-16">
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
