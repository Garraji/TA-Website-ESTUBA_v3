<x-layouts.app-layout>
@php
$title = 'Berita & Artikel - SDN 1 Banjaran';

// Data semua artikel — nanti diganti query DB
$allArticles = [
    [
        'title'    => 'Pelaksanaan Tes Kesehatan Awal Tahun Ajaran',
        'slug'     => 'tes-kesehatan',
        'category' => 'Kesehatan',
        'date'     => '20 Feb 2025',
        'author'   => 'Ibu Siti Nurhaliza',
        'image'    => 'https://picsum.photos/800/400?random=11',
        'excerpt'  => 'Semua siswa baru telah menjalani pemeriksaan kesehatan menyeluruh oleh tim medis profesional untuk memastikan kondisi kesehatan optimal.',
        'content'  => '<p>Dalam rangka menyambut tahun ajaran baru, SDN 1 Banjaran mengadakan pemeriksaan kesehatan menyeluruh bagi seluruh siswa baru. Kegiatan ini bekerja sama dengan Puskesmas Banjaran yang menurunkan tim medis lengkap ke sekolah.</p><p class="mt-4">Pemeriksaan meliputi pengecekan tinggi dan berat badan, pemeriksaan mata, gigi, dan telinga, serta skrining tekanan darah. Sebanyak 75 siswa baru mengikuti pemeriksaan ini secara tertib dan antusias.</p><p class="mt-4">Kepala sekolah, Dr. Ahmad Suryanto, menyampaikan bahwa kesehatan siswa adalah prioritas utama sekolah. "Kami ingin memastikan setiap anak dalam kondisi prima sehingga dapat menyerap pelajaran dengan optimal," ujarnya.</p><p class="mt-4">Hasil pemeriksaan akan dikirimkan kepada orang tua masing-masing siswa sebagai bahan evaluasi dan tindak lanjut bila diperlukan.</p>',
    ],
    [
        'title'    => 'Workshop Parenting untuk Orang Tua Siswa',
        'slug'     => 'workshop-parenting',
        'category' => 'Event',
        'date'     => '18 Feb 2025',
        'author'   => 'Bapak Ahmad Suryanto',
        'image'    => 'https://picsum.photos/800/400?random=12',
        'excerpt'  => 'Orang tua siswa diajak untuk sharing dan diskusi tentang mendampingi belajar anak di era digital dengan metode parenting modern yang efektif.',
        'content'  => '<p>SDN 1 Banjaran menggelar Workshop Parenting bertema "Mendampingi Anak Belajar di Era Digital" yang dihadiri oleh lebih dari 120 orang tua siswa. Acara berlangsung di Aula Sekolah pada Sabtu, 18 Februari 2025.</p><p class="mt-4">Narasumber utama adalah Psikolog Pendidikan dari Universitas Pendidikan Indonesia, Dr. Hani Rahmawati, M.Psi. Beliau memaparkan strategi praktis mendampingi anak belajar di tengah gempuran gadget dan media sosial.</p><p class="mt-4">Peserta tampak antusias mengikuti sesi tanya jawab yang berlangsung interaktif. Banyak orang tua mengaku mendapat pencerahan baru mengenai cara komunikasi yang efektif dengan anak.</p><p class="mt-4">Workshop ini rencananya akan diadakan secara rutin setiap semester sebagai bagian dari program kemitraan sekolah dan keluarga.</p>',
    ],
    [
        'title'    => 'Persiapan Ujian Akhir Semester 2 Sudah Dimulai',
        'slug'     => 'persiapan-uas',
        'category' => 'Akademik',
        'date'     => '15 Feb 2025',
        'author'   => 'Ibu Linda Suryani',
        'image'    => 'https://picsum.photos/800/400?random=13',
        'excerpt'  => 'Tim guru intensif menyiapkan soal-soal ujian yang berkualitas dan representatif untuk mengukur pemahaman siswa secara menyeluruh.',
        'content'  => '<p>Memasuki bulan Februari, seluruh guru SDN 1 Banjaran mulai mengintensifkan persiapan Ujian Akhir Semester (UAS) 2 yang dijadwalkan berlangsung pada akhir Mei 2025. Rapat koordinasi guru dilaksanakan setiap Rabu untuk menyelaraskan materi dan kisi-kisi soal.</p><p class="mt-4">Setiap guru mata pelajaran diwajibkan menyetor kisi-kisi soal paling lambat akhir Maret. Soal akan divalidasi oleh tim kurikulum sebelum digandakan dan didistribusikan ke kelas.</p><p class="mt-4">Selain itu, sekolah juga menyelenggarakan program Bimbingan Belajar sore hari bagi siswa kelas 6 yang akan menghadapi ujian kelulusan.</p>',
    ],
    [
        'title'    => 'Turnamen Futsal Antar Kelas Berakhir dengan Sukses',
        'slug'     => 'turnamen-futsal',
        'category' => 'Olahraga',
        'date'     => '12 Feb 2025',
        'author'   => 'Bapak Hendra Gunawan',
        'image'    => 'https://picsum.photos/800/400?random=14',
        'excerpt'  => 'Kelas 5 meraih juara umum dalam event olahraga terbesar sekolah dengan permainan yang solid dan penuh sportivitas.',
        'content'  => '<p>Turnamen Futsal Antar Kelas SDN 1 Banjaran Tahun 2025 resmi berakhir pada Sabtu, 12 Februari. Ajang tahunan ini diikuti oleh 12 tim yang mewakili kelas 3 hingga kelas 6, dengan total 144 peserta.</p><p class="mt-4">Di babak final, Kelas 5 berhasil mengalahkan Kelas 6 dengan skor 3-1. Kapten tim Kelas 5, Rizki Aditya, dinobatkan sebagai pemain terbaik turnamen.</p><p class="mt-4">"Kami bangga dengan sportivitas yang ditunjukkan semua peserta. Menang atau kalah, yang terpenting adalah semangat juang dan kerja sama tim," ujar Bapak Hendra.</p>',
    ],
    [
        'title'    => 'Kunjungan Ke Museum Geologi Bandung',
        'slug'     => 'kunjungan-museum',
        'category' => 'Kegiatan',
        'date'     => '10 Feb 2025',
        'author'   => 'Ibu Ratna Wijaya',
        'image'    => 'https://picsum.photos/800/400?random=15',
        'excerpt'  => 'Siswa kelas 4 melakukan pembelajaran experiential di Museum Geologi Bandung untuk memahami formasi bumi secara langsung.',
        'content'  => '<p>Sebanyak 60 siswa kelas 4 SDN 1 Banjaran mengunjungi Museum Geologi Bandung pada Senin, 10 Februari 2025. Kegiatan ini merupakan bagian dari program pembelajaran berbasis pengalaman yang rutin diadakan setiap semester.</p><p class="mt-4">Di museum, siswa dipandu oleh pemandu wisata profesional yang menjelaskan koleksi fosil, batuan, dan peta geologi Indonesia. Siswa antusias bertanya dan mengamati berbagai spesimen yang dipajang.</p><p class="mt-4">Setelah kunjungan, siswa diminta membuat laporan perjalanan yang akan dikumpulkan sebagai tugas mingguan.</p>',
    ],
    [
        'title'    => 'Pembentukan Pengurus OSIS 2025/2026',
        'slug'     => 'pembentukan-osis',
        'category' => 'Organisasi',
        'date'     => '08 Feb 2025',
        'author'   => 'Ibu Eva Kushandwini',
        'image'    => 'https://picsum.photos/800/400?random=16',
        'excerpt'  => 'Pelantikan pengurus organisasi siswa dimulai dengan upacara khidmat dan dihadiri kepala sekolah serta seluruh dewan guru.',
        'content'  => '<p>SDN 1 Banjaran resmi melantik Pengurus OSIS periode 2025/2026 dalam sebuah upacara yang khidmat pada Jumat, 8 Februari 2025. Sebanyak 15 siswa terpilih melalui proses pemilihan demokratis yang berlangsung selama dua minggu.</p><p class="mt-4">Ketua OSIS terpilih, Naila Putri Ramadhan dari Kelas 6, menyampaikan visinya untuk menjadikan OSIS sebagai wadah kreativitas dan kepemimpinan siswa.</p><p class="mt-4">Kepala Sekolah berpesan agar pengurus OSIS menjalankan amanah dengan penuh tanggung jawab dan menjadi teladan bagi teman-temannya.</p>',
    ],
];

// Cari artikel berdasarkan slug dari URL
$article = collect($allArticles)->firstWhere('slug', $slug ?? '');

// Artikel terkait — kategori sama, bukan artikel yang sedang dibaca
$related = collect($allArticles)
    ->filter(fn($a) => $article && $a['category'] === $article['category'] && $a['slug'] !== ($article['slug'] ?? ''))
    ->take(3)
    ->values()
    ->all();

// Jika tidak ada terkait dari kategori sama, ambil artikel lain
if (empty($related) && $article) {
    $related = collect($allArticles)
        ->filter(fn($a) => $a['slug'] !== $article['slug'])
        ->take(3)
        ->values()
        ->all();
}

$categoryColors = [
    'Akademik'   => 'bg-blue-100 text-blue-700',
    'Event'      => 'bg-purple-100 text-purple-700',
    'Kesehatan'  => 'bg-green-100 text-green-700',
    'Kegiatan'   => 'bg-yellow-100 text-yellow-700',
    'Olahraga'   => 'bg-orange-100 text-orange-700',
    'Organisasi' => 'bg-pink-100 text-pink-700',
];
@endphp

<!-- Breadcrumb -->
<section class="bg-primary text-white py-6">
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex items-center gap-2 text-sm text-blue-200">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('kegiatan.berita') }}" class="hover:text-white transition">Berita & Artikel</a>
            <span>/</span>
            <span class="text-white truncate max-w-xs">{{ $article['title'] ?? 'Artikel' }}</span>
        </div>
    </div>
</section>

@if($article)
<!-- Article Content -->
<section class="max-w-4xl mx-auto px-4 py-10">

    <!-- Gambar Utama -->
    <div class="rounded-2xl overflow-hidden shadow-md mb-8">
        <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="w-full h-72 md:h-96 object-cover">
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 md:p-10 mb-8">

        <!-- Meta -->
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <span class="text-xs font-bold px-3 py-1 rounded-full {{ $categoryColors[$article['category']] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $article['category'] }}
            </span>
            <span class="text-sm text-gray-400">
                <i class="bi bi-calendar3-event mr-1"></i>{{ $article['date'] }}
            </span>
            <span class="text-sm text-gray-400">
                <i class="bi bi-person-circle mr-1"></i>{{ $article['author'] }}
            </span>
        </div>

        <!-- Judul -->
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight mb-6">
            {{ $article['title'] }}
        </h1>

        <!-- Konten -->
        <div class="prose prose-blue max-w-none text-gray-600 leading-relaxed text-base">
            {!! $article['content'] !!}
        </div>

        <!-- Share -->
        <div class="border-t border-gray-100 mt-8 pt-6">
            <p class="font-bold text-gray-700 mb-3 text-sm"><i class="bi bi-share mr-2"></i>Bagikan Artikel:</p>
            <div class="flex flex-wrap gap-3">
                <a href="https://wa.me/?text={{ urlencode($article['title'] . ' - ' . url()->current()) }}"
                   target="_blank"
                   class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                   target="_blank"
                   class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">
                    <i class="fab fa-facebook"></i> Facebook
                </a>
                <button onclick="navigator.clipboard.writeText('{{ url()->current() }}'); alert('Link disalin!')"
                        class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl text-sm font-semibold transition">
                    <i class="bi bi-link-45deg"></i> Salin Link
                </button>
            </div>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <a href="{{ route('kegiatan.berita') }}"
       class="inline-flex items-center gap-2 text-primary hover:text-secondary font-semibold transition mb-10">
        <i class="bi bi-arrow-left text-sm"></i> Kembali ke Semua Berita
    </a>

    <!-- Artikel Terkait -->
    @if(!empty($related))
    <div>
        <h2 class="text-2xl font-bold text-primary mb-6">Artikel Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($related as $rel)
                <a href="/kegiatan/berita/{{ $rel['slug'] }}"
                   class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex flex-col">
                    <img src="{{ $rel['image'] }}" alt="{{ $rel['title'] }}" class="w-full h-36 object-cover">
                    <div class="p-4 flex-1 flex flex-col">
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full w-fit mb-2 {{ $categoryColors[$rel['category']] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $rel['category'] }}
                        </span>
                        <h3 class="font-bold text-gray-800 text-sm leading-snug line-clamp-2 flex-1">{{ $rel['title'] }}</h3>
                        <p class="text-xs text-gray-400 mt-2">{{ $rel['date'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

</section>

@else
<!-- 404 Artikel tidak ditemukan -->
<section class="max-w-4xl mx-auto px-4 py-24 text-center">
    <div class="mb-6"><i class="bi bi-newspaper text-5xl text-primary opacity-30"></i></div>
    <h2 class="text-2xl font-bold text-gray-700 mb-3">Artikel tidak ditemukan</h2>
    <p class="text-gray-500 mb-6">Artikel yang kamu cari mungkin sudah dipindahkan atau dihapus.</p>
    <a href="{{ route('kegiatan.berita') }}" class="bg-primary text-white px-6 py-3 rounded-xl font-bold hover:bg-blue-700 transition">
        ← Kembali ke Berita
    </a>
</section>
@endif

</x-layouts.app-layout>
