@php
$facilities = [
    ['name' => 'Perpustakaan Digital', 'image' => 'https://picsum.photos/640/420?random=211', 'description' => 'Koleksi bacaan fisik dan digital untuk mendukung literasi, riset, dan budaya membaca siswa.', 'capacity' => '80 siswa'],
    ['name' => 'Laboratorium Komputer', 'image' => 'https://picsum.photos/640/420?random=212', 'description' => 'Fasilitas komputer modern untuk pembelajaran TIK, coding dasar, dan eksplorasi teknologi.', 'capacity' => '32 unit'],
    ['name' => 'Lapangan Serbaguna', 'image' => 'https://picsum.photos/640/420?random=213', 'description' => 'Area aktivitas olahraga dan upacara sekolah yang mendukung pembinaan fisik serta karakter.', 'capacity' => '2 lapangan'],
    ['name' => 'Ruang Kelas Nyaman', 'image' => 'https://picsum.photos/640/420?random=214', 'description' => 'Kelas terang, bersih, dan ventilasi baik untuk menciptakan suasana belajar yang fokus dan aman.', 'capacity' => '24 kelas'],
    ['name' => 'Mushola Sekolah', 'image' => 'https://picsum.photos/640/420?random=215', 'description' => 'Tempat ibadah yang representatif untuk pembinaan spiritual dan kegiatan keagamaan harian.', 'capacity' => '120 jamaah'],
    ['name' => 'UKS & Kesehatan', 'image' => 'https://picsum.photos/640/420?random=216', 'description' => 'Layanan kesehatan dasar dan ruang istirahat siswa dengan pendampingan guru piket dan petugas.', 'capacity' => '10 tempat tidur'],
];
@endphp

<!-- Fasilitas Sekolah -->
<section class="bg-background py-16" data-section="fasilitas">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-primary text-center mb-4">Fasilitas Sekolah</h2>
        <p class="text-center text-gray-600 mb-12">Sarana pendukung belajar yang lengkap untuk menciptakan pengalaman pendidikan terbaik</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($facilities as $index => $facility)
                <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 border border-transparent hover:border-primary/20 group"
                         data-anim="fade-up"
                         data-delay="{{ $index * 100 }}">
                    <div class="relative aspect-[16/10] overflow-hidden">
                        <img src="{{ $facility['image'] }}"
                             alt="{{ $facility['name'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                                decoding="async"
                                width="640"
                                height="420">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent"></div>
                    </div>

                    <div class="p-6">
                        <h3 class="font-bold text-primary text-lg mb-2 group-hover:text-secondary transition-colors duration-200">{{ $facility['name'] }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ $facility['description'] }}</p>
                        <p class="inline-flex items-center gap-2 text-xs font-semibold text-secondary bg-secondary/10 px-3 py-1 rounded-full">
                            <i class="bi bi-people-fill text-accent"></i>
                            {{ $facility['capacity'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>