<!-- Fasilitas Sekolah -->
<section class="bg-background py-16" data-section="fasilitas">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-primary text-center mb-4">Fasilitas Sekolah</h2>
        <p class="text-center text-gray-600 mb-12">Sarana pendukung belajar yang lengkap untuk menciptakan pengalaman pendidikan terbaik</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($facilities as $index => $facility)
                <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 border border-transparent hover:border-primary/20 group"
                         data-anim="fade-up"
                         data-delay="{{ $index * 100 }}">
                    <div class="relative aspect-[16/10] overflow-hidden">
                        <img src="{{ $facility->image_url }}"
                             alt="{{ $facility->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             loading="lazy"
                             decoding="async"
                             width="640"
                             height="420">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent"></div>
                    </div>

                    <div class="p-6">
                        <h3 class="font-bold text-primary text-lg mb-2 group-hover:text-secondary transition-colors duration-200">{{ $facility->name }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ $facility->description }}</p>
                        @if($facility->capacity)
                        <p class="inline-flex items-center gap-2 text-xs font-semibold text-secondary bg-secondary/10 px-3 py-1 rounded-full">
                            <i class="bi bi-people-fill text-accent"></i>
                            {{ $facility->capacity }}
                        </p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center text-sm text-gray-500">Data fasilitas belum tersedia.</div>
            @endforelse
        </div>
    </div>
</section>
