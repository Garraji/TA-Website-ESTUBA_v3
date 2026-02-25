<x-layouts.app-layout>
@php
$title = 'Berita & Artikel - SDN 1 Banjaran';

$articles = [
    [
        'title'    => 'Pelaksanaan Tes Kesehatan Awal Tahun Ajaran',
        'slug'     => 'tes-kesehatan',
        'category' => 'Kesehatan',
        'date'     => '20 Feb 2025',
        'author'   => 'Ibu Siti Nurhaliza',
        'image'    => 'https://picsum.photos/800/400?random=11',
        'excerpt'  => 'Semua siswa baru telah menjalani pemeriksaan kesehatan menyeluruh oleh tim medis profesional untuk memastikan kondisi kesehatan optimal sebelum memulai kegiatan belajar.',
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
        'content'  => '<p>Memasuki bulan Februari, seluruh guru SDN 1 Banjaran mulai mengintensifkan persiapan Ujian Akhir Semester (UAS) 2 yang dijadwalkan berlangsung pada akhir Mei 2025. Rapat koordinasi guru dilaksanakan setiap Rabu untuk menyelaraskan materi dan kisi-kisi soal.</p><p class="mt-4">Setiap guru mata pelajaran diwajibkan menyetor kisi-kisi soal paling lambat akhir Maret. Soal akan divalidasi oleh tim kurikulum sebelum digandakan dan didistribusikan ke kelas.</p><p class="mt-4">Selain itu, sekolah juga menyelenggarakan program Bimbingan Belajar sore hari bagi siswa kelas 6 yang akan menghadapi ujian kelulusan. Program ini gratis dan dipandu langsung oleh wali kelas masing-masing.</p><p class="mt-4">Orang tua diimbau untuk turut mendukung anak belajar di rumah dan memastikan waktu istirahat yang cukup menjelang ujian.</p>',
    ],
    [
        'title'    => 'Turnamen Futsal Antar Kelas Berakhir dengan Sukses',
        'slug'     => 'turnamen-futsal',
        'category' => 'Olahraga',
        'date'     => '12 Feb 2025',
        'author'   => 'Bapak Hendra Gunawan',
        'image'    => 'https://picsum.photos/800/400?random=14',
        'excerpt'  => 'Kelas 5 meraih juara umum dalam event olahraga terbesar sekolah dengan menampilkan permainan yang solid dan penuh semangat sportivitas.',
        'content'  => '<p>Turnamen Futsal Antar Kelas SDN 1 Banjaran Tahun 2025 resmi berakhir pada Sabtu, 12 Februari. Ajang tahunan ini diikuti oleh 12 tim yang mewakili kelas 3 hingga kelas 6, dengan total 144 peserta.</p><p class="mt-4">Di babak final, Kelas 5 berhasil mengalahkan Kelas 6 dengan skor 3-1 dalam pertandingan yang berlangsung sengit. Kapten tim Kelas 5, Rizki Aditya, dinobatkan sebagai pemain terbaik turnamen.</p><p class="mt-4">Piala dan medali diserahkan langsung oleh Kepala Sekolah di hadapan seluruh siswa dan guru yang hadir menyaksikan final. Turnamen ini selain menjadi ajang olahraga juga mempererat kebersamaan antar kelas.</p><p class="mt-4">"Kami bangga dengan sportivitas yang ditunjukkan semua peserta. Menang atau kalah, yang terpenting adalah semangat juang dan kerja sama tim," ujar Bapak Hendra selaku penanggung jawab kegiatan.</p>',
    ],
    [
        'title'    => 'Kunjungan Ke Museum Geologi Bandung',
        'slug'     => 'kunjungan-museum',
        'category' => 'Kegiatan',
        'date'     => '10 Feb 2025',
        'author'   => 'Ibu Ratna Wijaya',
        'image'    => 'https://picsum.photos/800/400?random=15',
        'excerpt'  => 'Siswa kelas 4 melakukan pembelajaran experiential di Museum Geologi Bandung untuk memahami formasi bumi dan sejarah alam secara langsung.',
        'content'  => '<p>Sebanyak 60 siswa kelas 4 SDN 1 Banjaran mengunjungi Museum Geologi Bandung pada Senin, 10 Februari 2025. Kegiatan ini merupakan bagian dari program pembelajaran berbasis pengalaman (experiential learning) yang rutin diadakan setiap semester.</p><p class="mt-4">Di museum, siswa dipandu oleh pemandu wisata profesional yang menjelaskan koleksi fosil, batuan, dan peta geologi Indonesia. Siswa antusias bertanya dan mengamati berbagai spesimen yang dipajang.</p><p class="mt-4">Guru pendamping, Ibu Ratna Wijaya, menjelaskan bahwa kunjungan ini bertujuan memperkuat pemahaman siswa tentang materi IPA dan IPS yang sedang dipelajari di kelas. "Belajar langsung dari objek nyata jauh lebih berkesan dibanding hanya membaca buku," katanya.</p><p class="mt-4">Setelah kunjungan, siswa diminta membuat laporan perjalanan yang akan dikumpulkan sebagai tugas mingguan.</p>',
    ],
    [
        'title'    => 'Pembentukan Pengurus OSIS 2025/2026',
        'slug'     => 'pembentukan-osis',
        'category' => 'Organisasi',
        'date'     => '08 Feb 2025',
        'author'   => 'Ibu Eva Kushandwini',
        'image'    => 'https://picsum.photos/800/400?random=16',
        'excerpt'  => 'Pelantikan pengurus organisasi siswa dimulai dengan upacara khidmat dan dihadiri oleh kepala sekolah serta seluruh dewan guru.',
        'content'  => '<p>SDN 1 Banjaran resmi melantik Pengurus OSIS periode 2025/2026 dalam sebuah upacara yang khidmat pada Jumat, 8 Februari 2025. Sebanyak 15 siswa terpilih melalui proses pemilihan demokratis yang berlangsung selama dua minggu.</p><p class="mt-4">Ketua OSIS terpilih, Naila Putri Ramadhan dari Kelas 6, menyampaikan visinya untuk menjadikan OSIS sebagai wadah kreativitas dan kepemimpinan siswa. "Kami akan berusaha menghadirkan program-program yang bermanfaat dan menyenangkan bagi seluruh warga sekolah," ujarnya dalam pidato pelantikan.</p><p class="mt-4">Kepala Sekolah berpesan agar pengurus OSIS menjalankan amanah dengan penuh tanggung jawab dan menjadi teladan bagi teman-temannya. Pelantikan diakhiri dengan foto bersama dan ramah tamah.</p>',
    ],
];

$categories = ['Semua', 'Akademik', 'Event', 'Kesehatan', 'Kegiatan', 'Olahraga', 'Organisasi'];

$categoryColors = [
    'Akademik'    => 'bg-blue-100 text-blue-700',
    'Event'       => 'bg-purple-100 text-purple-700',
    'Kesehatan'   => 'bg-green-100 text-green-700',
    'Kegiatan'    => 'bg-yellow-100 text-yellow-700',
    'Olahraga'    => 'bg-orange-100 text-orange-700',
    'Organisasi'  => 'bg-pink-100 text-pink-700',
];
@endphp

<!-- Hero -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Berita & Artikel</h1>
        <p class="text-lg text-secondary">Update terkini seputar kegiatan SDN 1 Banjaran</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-12"
    x-data="{
        selectedCategory: 'Semua',
        search: '',
        articles: {{ json_encode($articles) }},
        get filtered() {
            return this.articles.filter(a => {
                const matchCat  = this.selectedCategory === 'Semua' || a.category === this.selectedCategory;
                const matchSearch = this.search === '' ||
                    a.title.toLowerCase().includes(this.search.toLowerCase()) ||
                    a.excerpt.toLowerCase().includes(this.search.toLowerCase());
                return matchCat && matchSearch;
            });
        }
    }">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- ===================== ARTIKEL ===================== -->
        <div class="lg:col-span-3">

            <!-- Filter Kategori -->
            <div class="mb-6 flex flex-wrap gap-2">
                @foreach($categories as $cat)
                    <button @click="selectedCategory = '{{ $cat }}'"
                            :class="selectedCategory === '{{ $cat }}' ? 'bg-primary text-white shadow-md' : 'bg-white text-primary border-2 border-primary hover:bg-blue-50'"
                            class="px-4 py-1.5 rounded-full font-semibold transition-all duration-200 text-sm">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <!-- Hasil pencarian info -->
            <p class="text-sm text-gray-500 mb-4" x-show="search !== '' || selectedCategory !== 'Semua'">
                Menampilkan <span class="font-bold text-primary" x-text="filtered.length"></span> artikel
                <span x-show="selectedCategory !== 'Semua'"> dalam kategori <span class="font-bold text-primary" x-text="selectedCategory"></span></span>
                <span x-show="search !== ''"> untuk "<span class="font-bold text-primary" x-text="search"></span>"</span>
            </p>

            <!-- Articles List -->
            <div class="space-y-6">
                <template x-for="article in filtered" :key="article.slug">
                    <article class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 flex flex-col md:flex-row">
                        <!-- Gambar -->
                        <div class="md:w-56 flex-shrink-0">
                            <img :src="article.image" :alt="article.title"
                                 class="w-full h-48 md:h-full object-cover">
                        </div>
                        <!-- Konten -->
                        <div class="p-5 flex flex-col flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-xs font-bold px-3 py-1 rounded-full"
                                      :class="{
                                          'bg-blue-100 text-blue-700': article.category === 'Akademik',
                                          'bg-purple-100 text-purple-700': article.category === 'Event',
                                          'bg-green-100 text-green-700': article.category === 'Kesehatan',
                                          'bg-yellow-100 text-yellow-700': article.category === 'Kegiatan',
                                          'bg-orange-100 text-orange-700': article.category === 'Olahraga',
                                          'bg-pink-100 text-pink-700': article.category === 'Organisasi',
                                      }"
                                      x-text="article.category"></span>
                                <span class="text-xs text-gray-400" x-text="article.date"></span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2 leading-snug" x-text="article.title"></h3>
                            <p class="text-sm text-gray-500 mb-4 flex-1 line-clamp-2" x-text="article.excerpt"></p>
                            <div class="flex items-center justify-between mt-auto">
                                <span class="text-xs text-gray-400">
                                    <i class="bi bi-person-circle mr-1 text-accent"></i>
                                    <span x-text="article.author"></span>
                                </span>
                                <a :href="'/kegiatan/berita/' + article.slug"
                                   class="text-primary hover:text-secondary font-bold text-sm flex items-center gap-1 hover:gap-2 transition-all duration-200">
                                    Baca Selengkapnya <i class="bi bi-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </template>

                <!-- Empty State -->
                <div x-show="filtered.length === 0" class="text-center py-16 bg-white rounded-2xl">
                    <div class="mb-4"><i class="bi bi-inbox text-4xl text-accent opacity-50"></i></div>
                    <p class="text-gray-500 font-semibold">Tidak ada artikel ditemukan.</p>
                    <button @click="selectedCategory = 'Semua'; search = ''"
                            class="mt-4 text-primary underline text-sm hover:text-secondary">
                        Reset filter
                    </button>
                </div>
            </div>
        </div>

        <!-- ===================== SIDEBAR ===================== -->
        <div class="space-y-6">

            <!-- Search -->
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-search mr-2 text-accent"></i>Cari Artikel</h3>
                <div class="relative">
                    <input type="text"
                           x-model="search"
                           placeholder="Ketik judul atau kata kunci..."
                           class="w-full pl-4 pr-10 py-2 border-2 border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary transition">
                    <button x-show="search !== ''" @click="search = ''"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-400 transition">
                        <i class="bi bi-x-lg text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- Kategori -->
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-tags mr-2 text-accent"></i>Kategori</h3>
                <ul class="space-y-2">
                    @foreach($categories as $cat)
                        @if($cat !== 'Semua')
                            <li>
                                <button @click="selectedCategory = '{{ $cat }}'; window.scrollTo({top:0, behavior:'smooth'})"
                                        class="w-full text-left flex items-center justify-between px-3 py-2 rounded-xl hover:bg-blue-50 transition group"
                                        :class="selectedCategory === '{{ $cat }}' ? 'bg-blue-50 font-bold text-primary' : 'text-gray-600'">
                                    <span class="text-sm">{{ $cat }}</span>
                                    <span class="text-xs bg-gray-100 group-hover:bg-primary group-hover:text-white px-2 py-0.5 rounded-full transition"
                                          x-text="articles.filter(a => a.category === '{{ $cat }}').length"></span>
                                </button>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <!-- Artikel Terbaru -->
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-clock mr-2 text-accent"></i>Artikel Terbaru</h3>
                <ul class="space-y-3">
                    @foreach(array_slice($articles, 0, 4) as $article)
                        <li class="flex gap-3 group">
                            <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}"
                                 class="w-14 h-14 object-cover rounded-lg flex-shrink-0">
                            <div>
                                <a href="/kegiatan/berita/{{ $article['slug'] }}"
                                   class="text-xs font-semibold text-gray-700 group-hover:text-primary transition line-clamp-2">
                                    {{ $article['title'] }}
                                </a>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $article['date'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</section>

</x-layouts.app-layout>
