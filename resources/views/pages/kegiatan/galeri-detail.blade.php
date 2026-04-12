<x-layouts.app-layout>

<!-- Back Button -->
<section class="bg-primary text-white py-4">
    <div class="max-w-6xl mx-auto px-4">
        <a href="{{ route('kegiatan.galeri') }}" class="text-secondary hover:text-accent inline-flex items-center gap-1 text-sm">
            <i class="bi bi-arrow-left"></i> Kembali ke Galeri
        </a>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 page-surface py-12"
    x-data="{
        lightboxOpen: false,
        currentIndex: 0,
        photos: {{ json_encode($gallery->photos->map(fn($p) => ['src' => $p->src_url, 'caption' => $p->caption])->values()) }},
        open(index) {
            this.currentIndex = index;
            this.lightboxOpen = true;
            document.body.style.overflow = 'hidden';
        },
        close() {
            this.lightboxOpen = false;
            document.body.style.overflow = '';
        },
        next() { if (this.currentIndex < this.photos.length - 1) this.currentIndex++; },
        prev() { if (this.currentIndex > 0) this.currentIndex--; }
    }"
    @keydown.escape.window="close()"
    @keydown.arrow-right.window="lightboxOpen && next()"
    @keydown.arrow-left.window="lightboxOpen && prev()">

    <!-- Header -->
    <div class="relative mb-8 overflow-hidden rounded-xl border border-primary/25 bg-gradient-to-r from-primary/20 via-secondary/15 to-slate-50 px-4 py-4 md:px-5">
        <div class="pointer-events-none absolute -left-5 top-0 h-full w-10 -skew-x-[20deg] bg-primary/30" aria-hidden="true"></div>
        <p class="relative inline-flex items-center gap-2 rounded-md border border-primary/25 bg-white/75 px-2.5 py-1 text-[10px] md:text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-600 mb-2">
            <i class="bi bi-images text-primary/90"></i>
            <span>Galeri Kegiatan</span>
        </p>
        <h1 class="relative text-2xl md:text-3xl font-bold text-slate-800">{{ $gallery->title }}</h1>
        <div class="flex items-center gap-4 flex-wrap">
            <span class="bg-accent text-primary px-4 py-1.5 rounded-full text-sm font-bold">{{ $gallery->category }}</span>
            <span class="text-gray-600 text-sm"><i class="bi bi-images mr-1"></i>{{ $gallery->photos->count() }} Foto</span>
            <span class="text-gray-600 text-sm"><i class="bi bi-calendar3-event mr-1"></i>{{ $gallery->formatted_date }}</span>
        </div>
        @if($gallery->description)
            <p class="text-gray-600 mt-3 max-w-2xl">{{ $gallery->description }}</p>
        @endif
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($gallery->photos as $index => $photo)
            <div @click="open({{ $index }})"
                 class="relative group cursor-pointer rounded-xl overflow-hidden shadow-md hover:shadow-xl transition h-48">
                <img src="{{ $photo->src_url }}" alt="{{ $photo->caption }}"
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                     loading="lazy"
                     decoding="async">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition flex flex-col items-center justify-center gap-2">
                    <i class="bi bi-arrows-fullscreen text-white text-2xl opacity-0 group-hover:opacity-100 transition"></i>
                    @if($photo->caption)
                        <p class="text-white text-xs text-center px-3 opacity-0 group-hover:opacity-100 transition leading-snug line-clamp-2">
                            {{ $photo->caption }}
                        </p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Lightbox -->
    <div x-show="lightboxOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] bg-black/95 flex flex-col"
         @click.self="close()">

        <!-- Header -->
        <div class="flex items-center justify-between px-4 md:px-8 py-4 flex-shrink-0">
            <p class="text-gray-400 text-sm">
                <span x-text="currentIndex + 1"></span> / <span x-text="photos.length"></span>
            </p>
            <button @click="close()" class="text-gray-400 hover:text-white text-2xl p-2 hover:bg-white/10 rounded-full transition">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <!-- Foto Utama -->
        <div class="flex-1 flex items-center justify-center relative px-4 min-h-0">
            <button @click="prev()" :disabled="currentIndex === 0"
                    class="absolute left-2 md:left-6 z-10 w-12 h-12 flex items-center justify-center bg-white/10 hover:bg-white/25 disabled:opacity-20 disabled:cursor-not-allowed text-white rounded-full transition backdrop-blur-sm">
                <i class="bi bi-chevron-left text-lg"></i>
            </button>

            <div class="max-w-4xl w-full flex flex-col items-center">
                <img :src="photos[currentIndex]?.src" :alt="photos[currentIndex]?.caption"
                     class="max-h-[65vh] w-auto max-w-full rounded-xl shadow-2xl object-contain">
                <p class="text-gray-300 text-sm mt-4 text-center px-4" x-text="photos[currentIndex]?.caption"></p>
            </div>

            <button @click="next()" :disabled="currentIndex === photos.length - 1"
                    class="absolute right-2 md:right-6 z-10 w-12 h-12 flex items-center justify-center bg-white/10 hover:bg-white/25 disabled:opacity-20 disabled:cursor-not-allowed text-white rounded-full transition backdrop-blur-sm">
                <i class="bi bi-chevron-right text-lg"></i>
            </button>
        </div>

        <!-- Thumbnails -->
        <div class="flex-shrink-0 px-4 py-4">
            <div class="flex gap-2 overflow-x-auto pb-1 justify-center"
                 style="scrollbar-width: thin; scrollbar-color: #ffffff40 transparent;">
                <template x-for="(photo, index) in photos" :key="index">
                    <button @click="currentIndex = index"
                            class="flex-shrink-0 w-14 h-14 rounded-lg overflow-hidden border-2 transition-all duration-200"
                            :class="currentIndex === index ? 'border-accent scale-110 shadow-lg' : 'border-transparent opacity-50 hover:opacity-100'">
                        <img :src="photo.src" :alt="'Foto ' + (index + 1)" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </button>
                </template>
            </div>
        </div>
    </div>

</section>

</x-layouts.app-layout>
