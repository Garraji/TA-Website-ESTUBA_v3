<x-layouts.app-layout>
@php
$title = 'Galeri - SDN 1 Banjaran';

$galleries = [
    [
        'title'    => 'Upacara Bendera Setiap Senin',
        'slug'     => 'upacara',
        'category' => 'Upacara',
        'date'     => 'Feb 2025',
        'cover'    => 'https://picsum.photos/600/400?random=101',
        'photos'   => [
            ['src' => 'https://picsum.photos/900/600?random=101', 'caption' => 'Pengibaran bendera dipimpin oleh siswa kelas 6'],
            ['src' => 'https://picsum.photos/900/600?random=102', 'caption' => 'Seluruh siswa berbaris rapi di lapangan'],
            ['src' => 'https://picsum.photos/900/600?random=103', 'caption' => 'Pembacaan Pancasila oleh pemimpin upacara'],
            ['src' => 'https://picsum.photos/900/600?random=104', 'caption' => 'Amanat kepala sekolah'],
            ['src' => 'https://picsum.photos/900/600?random=105', 'caption' => 'Paduan suara menyanyikan lagu nasional'],
            ['src' => 'https://picsum.photos/900/600?random=106', 'caption' => 'Suasana khidmat upacara bendera'],
            ['src' => 'https://picsum.photos/900/600?random=107', 'caption' => 'Paskibra SDN 1 Banjaran'],
            ['src' => 'https://picsum.photos/900/600?random=108', 'caption' => 'Foto bersama setelah upacara'],
        ],
    ],
    [
        'title'    => 'Field Trip ke Taman Safari',
        'slug'     => 'field-trip',
        'category' => 'Kegiatan',
        'date'     => 'Jan 2025',
        'cover'    => 'https://picsum.photos/600/400?random=111',
        'photos'   => [
            ['src' => 'https://picsum.photos/900/600?random=111', 'caption' => 'Keberangkatan dari sekolah pukul 07.00'],
            ['src' => 'https://picsum.photos/900/600?random=112', 'caption' => 'Tiba di Taman Safari Prigen'],
            ['src' => 'https://picsum.photos/900/600?random=113', 'caption' => 'Berkeliling safari dengan bus'],
            ['src' => 'https://picsum.photos/900/600?random=114', 'caption' => 'Siswa melihat satwa dari dekat'],
            ['src' => 'https://picsum.photos/900/600?random=115', 'caption' => 'Sesi edukasi tentang konservasi hewan'],
            ['src' => 'https://picsum.photos/900/600?random=116', 'caption' => 'Makan siang bersama di area piknik'],
            ['src' => 'https://picsum.photos/900/600?random=117', 'caption' => 'Foto bersama guru pendamping'],
            ['src' => 'https://picsum.photos/900/600?random=118', 'caption' => 'Bermain di taman hiburan Taman Safari'],
            ['src' => 'https://picsum.photos/900/600?random=119', 'caption' => 'Oleh-oleh kenangan field trip'],
            ['src' => 'https://picsum.photos/900/600?random=120', 'caption' => 'Perjalanan pulang penuh cerita'],
            ['src' => 'https://picsum.photos/900/600?random=121', 'caption' => 'Kenangan bersama kelas 4'],
            ['src' => 'https://picsum.photos/900/600?random=122', 'caption' => 'Sampai di sekolah dengan selamat'],
        ],
    ],
    [
        'title'    => 'Pelantikan OSIS 2025',
        'slug'     => 'osis',
        'category' => 'Organisasi',
        'date'     => 'Jan 2025',
        'cover'    => 'https://picsum.photos/600/400?random=131',
        'photos'   => [
            ['src' => 'https://picsum.photos/900/600?random=131', 'caption' => 'Persiapan upacara pelantikan OSIS'],
            ['src' => 'https://picsum.photos/900/600?random=132', 'caption' => 'Pembacaan SK pengurus OSIS baru'],
            ['src' => 'https://picsum.photos/900/600?random=133', 'caption' => 'Penyematan pin oleh kepala sekolah'],
            ['src' => 'https://picsum.photos/900/600?random=134', 'caption' => 'Sambutan ketua OSIS terpilih'],
            ['src' => 'https://picsum.photos/900/600?random=135', 'caption' => 'Foto bersama pengurus OSIS 2025/2026'],
            ['src' => 'https://picsum.photos/900/600?random=136', 'caption' => 'Ramah tamah setelah pelantikan'],
        ],
    ],
    [
        'title'    => 'Acara Hari Olahraga',
        'slug'     => 'olahraga',
        'category' => 'Olahraga',
        'date'     => 'Dec 2024',
        'cover'    => 'https://picsum.photos/600/400?random=141',
        'photos'   => [
            ['src' => 'https://picsum.photos/900/600?random=141', 'caption' => 'Senam bersama membuka hari olahraga'],
            ['src' => 'https://picsum.photos/900/600?random=142', 'caption' => 'Lomba lari sprint antar kelas'],
            ['src' => 'https://picsum.photos/900/600?random=143', 'caption' => 'Pertandingan futsal semifinal'],
            ['src' => 'https://picsum.photos/900/600?random=144', 'caption' => 'Lomba tarik tambang antar kelas'],
            ['src' => 'https://picsum.photos/900/600?random=145', 'caption' => 'Final bola voli guru vs siswa'],
            ['src' => 'https://picsum.photos/900/600?random=146', 'caption' => 'Penyerahan piala juara umum'],
            ['src' => 'https://picsum.photos/900/600?random=147', 'caption' => 'Selebrasi tim pemenang futsal'],
            ['src' => 'https://picsum.photos/900/600?random=148', 'caption' => 'Pertandingan estafet beregu'],
            ['src' => 'https://picsum.photos/900/600?random=149', 'caption' => 'Lomba balap karung yang seru'],
            ['src' => 'https://picsum.photos/900/600?random=150', 'caption' => 'Foto penutupan hari olahraga'],
        ],
    ],
    [
        'title'    => 'Workshop Literasi Digital',
        'slug'     => 'literasi',
        'category' => 'Ekstra',
        'date'     => 'Dec 2024',
        'cover'    => 'https://picsum.photos/600/400?random=151',
        'photos'   => [
            ['src' => 'https://picsum.photos/900/600?random=151', 'caption' => 'Pembukaan workshop literasi digital'],
            ['src' => 'https://picsum.photos/900/600?random=152', 'caption' => 'Narasumber memaparkan materi'],
            ['src' => 'https://picsum.photos/900/600?random=153', 'caption' => 'Praktik langsung di lab komputer'],
            ['src' => 'https://picsum.photos/900/600?random=154', 'caption' => 'Sesi diskusi kelompok siswa'],
            ['src' => 'https://picsum.photos/900/600?random=155', 'caption' => 'Sertifikat peserta workshop'],
        ],
    ],
    [
        'title'    => 'Pentas Seni Akhir Tahun',
        'slug'     => 'pentas-seni',
        'category' => 'Seni',
        'date'     => 'Nov 2024',
        'cover'    => 'https://picsum.photos/600/400?random=161',
        'photos'   => [
            ['src' => 'https://picsum.photos/900/600?random=161', 'caption' => 'Gladi resik pentas seni'],
            ['src' => 'https://picsum.photos/900/600?random=162', 'caption' => 'Tari Saman oleh siswa kelas 5'],
            ['src' => 'https://picsum.photos/900/600?random=163', 'caption' => 'Drama musikal kelas 6'],
            ['src' => 'https://picsum.photos/900/600?random=164', 'caption' => 'Penampilan angklung gabungan'],
            ['src' => 'https://picsum.photos/900/600?random=165', 'caption' => 'Tari tradisional Jaipongan'],
            ['src' => 'https://picsum.photos/900/600?random=166', 'caption' => 'Pameran lukisan siswa'],
            ['src' => 'https://picsum.photos/900/600?random=167', 'caption' => 'Penampilan vokal kelas 4'],
            ['src' => 'https://picsum.photos/900/600?random=168', 'caption' => 'Stand up comedy siswa kelas 6'],
            ['src' => 'https://picsum.photos/900/600?random=169', 'caption' => 'Penampilan pantomim'],
            ['src' => 'https://picsum.photos/900/600?random=170', 'caption' => 'Penutupan oleh kepala sekolah'],
            ['src' => 'https://picsum.photos/900/600?random=171', 'caption' => 'Foto bersama semua penampil'],
            ['src' => 'https://picsum.photos/900/600?random=172', 'caption' => 'Hadiah untuk penampil terbaik'],
        ],
    ],
];

$categories = ['Semua', 'Upacara', 'Olahraga', 'Seni', 'Organisasi', 'Kegiatan', 'Ekstra'];
@endphp

<!-- Hero -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Galeri Kegiatan</h1>
        <p class="text-lg text-secondary">Momen-momen berharga dari berbagai kegiatan sekolah</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-12"
    x-data="{
        selectedCategory: 'Semua',
        galleries: {{ json_encode($galleries) }},

        // Lightbox state
        lightboxOpen: false,
        activeAlbum: null,
        currentIndex: 0,

        get filteredGalleries() {
            if (this.selectedCategory === 'Semua') return this.galleries;
            return this.galleries.filter(g => g.category === this.selectedCategory);
        },

        openAlbum(gallery) {
            this.activeAlbum = gallery;
            this.currentIndex = 0;
            this.lightboxOpen = true;
            document.body.style.overflow = 'hidden';
        },

        closeLightbox() {
            this.lightboxOpen = false;
            this.activeAlbum = null;
            document.body.style.overflow = '';
        },

        nextPhoto() {
            if (this.activeAlbum && this.currentIndex < this.activeAlbum.photos.length - 1) {
                this.currentIndex++;
            }
        },

        prevPhoto() {
            if (this.currentIndex > 0) {
                this.currentIndex--;
            }
        },

        goTo(index) {
            this.currentIndex = index;
        }
    }"
    @keydown.escape.window="closeLightbox()"
    @keydown.arrow-right.window="lightboxOpen && nextPhoto()"
    @keydown.arrow-left.window="lightboxOpen && prevPhoto()">

    <!-- Filter Kategori -->
    <div class="flex flex-wrap gap-2 mb-10">
        @foreach($categories as $cat)
            <button @click="selectedCategory = '{{ $cat }}'"
                    :class="selectedCategory === '{{ $cat }}' ? 'bg-primary text-white shadow-md' : 'bg-white text-primary border-2 border-primary hover:bg-blue-50'"
                    class="px-4 py-1.5 rounded-full font-semibold transition-all duration-200 text-sm">
                {{ $cat }}
            </button>
        @endforeach
    </div>

    <!-- Gallery Grid — animasi hover tetap dipertahankan -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <template x-for="gallery in filteredGalleries" :key="gallery.slug">
            <div @click="openAlbum(gallery)"
                 class="relative rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 group cursor-pointer h-64">

                <!-- Cover Image — scale on hover -->
                <img :src="gallery.cover"
                     :alt="gallery.title"
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">

                <!-- Overlay muncul saat hover -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent
                            opacity-0 group-hover:opacity-100 transition-all duration-300
                            flex flex-col justify-end p-5">
                    <span class="text-xs font-bold bg-accent text-primary px-2 py-0.5 rounded-full w-fit mb-2"
                          x-text="gallery.category"></span>
                    <h3 class="font-bold text-white text-lg leading-tight" x-text="gallery.title"></h3>
                    <div class="flex items-center gap-3 mt-2">
                        <span class="text-gray-300 text-xs">
                            <i class="bi bi-images mr-1"></i>
                            <span x-text="gallery.photos.length + ' foto'"></span>
                        </span>
                        <span class="text-gray-300 text-xs">
                            <i class="bi bi-calendar3-event mr-1"></i>
                            <span x-text="gallery.date"></span>
                        </span>
                    </div>
                    <div class="mt-3 flex items-center gap-2 text-accent text-sm font-bold">
                        <i class="bi bi-arrows-fullscreen text-xs"></i> Buka Album
                    </div>
                </div>

                <!-- Badge jumlah foto di pojok (selalu terlihat) -->
                <div class="absolute top-3 right-3 bg-black/50 text-white text-xs px-2 py-1 rounded-full backdrop-blur-sm">
                    <i class="bi bi-images mr-1"></i>
                    <span x-text="gallery.photos.length"></span>
                </div>
            </div>
        </template>

        <!-- Empty State -->
        <template x-if="filteredGalleries.length === 0">
            <div class="col-span-3 text-center py-20">
                <div class="mb-4"><i class="bi bi-images text-4xl text-primary opacity-30"></i></div>
                <p class="text-gray-500 font-semibold">Tidak ada album di kategori ini.</p>
            </div>
        </template>
    </div>

    <!-- ===================== LIGHTBOX MODAL ===================== -->
    <div x-show="lightboxOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] bg-black/95 flex flex-col"
         @click.self="closeLightbox()">

        <!-- Header Lightbox -->
        <div class="flex items-center justify-between px-4 md:px-8 py-4 flex-shrink-0">
            <div>
                <h3 class="text-white font-bold text-lg" x-text="activeAlbum?.title"></h3>
                <p class="text-gray-400 text-sm">
                    <span x-text="currentIndex + 1"></span> /
                    <span x-text="activeAlbum?.photos.length"></span> foto
                </p>
            </div>
            <!-- Tutup -->
            <button @click="closeLightbox()"
                    class="text-gray-400 hover:text-white transition text-2xl p-2 hover:bg-white/10 rounded-full">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <!-- Foto Utama -->
        <div class="flex-1 flex items-center justify-center relative px-4 min-h-0">

            <!-- Tombol Prev -->
            <button @click="prevPhoto()"
                    :disabled="currentIndex === 0"
                    class="absolute left-2 md:left-6 z-10 w-12 h-12 flex items-center justify-center
                           bg-white/10 hover:bg-white/25 disabled:opacity-20 disabled:cursor-not-allowed
                           text-white rounded-full transition-all duration-200 backdrop-blur-sm">
                <i class="bi bi-chevron-left text-lg"></i>
            </button>

            <!-- Gambar -->
            <template x-if="activeAlbum">
                <div class="relative max-w-4xl w-full flex flex-col items-center">
                    <img :src="activeAlbum.photos[currentIndex].src"
                         :alt="activeAlbum.photos[currentIndex].caption"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="max-h-[60vh] w-auto max-w-full rounded-xl shadow-2xl object-contain">
                    <!-- Caption -->
                    <p class="text-gray-300 text-sm mt-4 text-center px-4"
                       x-text="activeAlbum.photos[currentIndex].caption"></p>
                </div>
            </template>

            <!-- Tombol Next -->
            <button @click="nextPhoto()"
                    :disabled="activeAlbum && currentIndex === activeAlbum.photos.length - 1"
                    class="absolute right-2 md:right-6 z-10 w-12 h-12 flex items-center justify-center
                           bg-white/10 hover:bg-white/25 disabled:opacity-20 disabled:cursor-not-allowed
                           text-white rounded-full transition-all duration-200 backdrop-blur-sm">
                <i class="bi bi-chevron-right text-lg"></i>
            </button>
        </div>

        <!-- Thumbnail Strip -->
        <div class="flex-shrink-0 px-4 py-4">
            <div class="flex gap-2 overflow-x-auto pb-1 justify-center"
                 style="scrollbar-width: thin; scrollbar-color: #ffffff40 transparent;">
                <template x-if="activeAlbum">
                    <template x-for="(photo, index) in activeAlbum.photos" :key="index">
                        <button @click="goTo(index)"
                                class="flex-shrink-0 w-14 h-14 rounded-lg overflow-hidden border-2 transition-all duration-200"
                                :class="currentIndex === index
                                    ? 'border-accent scale-110 shadow-lg shadow-accent/30'
                                    : 'border-transparent opacity-50 hover:opacity-100'">
                            <img :src="photo.src" :alt="'Foto ' + (index + 1)"
                                 class="w-full h-full object-cover">
                        </button>
                    </template>
                </template>
            </div>
        </div>

    </div>

</section>

</x-layouts.app-layout>
