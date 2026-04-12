<!-- Fasilitas Sekolah -->
<section class="bg-background py-16" data-section="fasilitas">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-8">
            <p class="section-kicker mx-auto">Fasilitas</p>
            <h2 class="section-display text-center mt-3 mb-3">Fasilitas Sekolah</h2>
            <p class="section-description text-center mb-12">Sarana pendukung belajar yang lengkap untuk menciptakan pengalaman pendidikan terbaik</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($facilities as $index => $facility)
                <article class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl transition-all duration-300 border border-slate-100 hover:border-primary/20 group card-interactive"
                         data-reveal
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
                        <p class="text-sm text-slate-600 leading-relaxed mb-4">{{ $facility->description }}</p>
                        <p class="inline-flex items-center gap-2 text-xs font-semibold text-secondary bg-secondary/10 px-3 py-1 rounded-full {{ empty($facility->capacity) ? 'hidden' : '' }}">
                            <i class="bi bi-people-fill text-accent"></i>
                            {{ $facility->capacity }}
                        </p>
                    </div>
                </article>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-14 bg-white rounded-xl border border-gray-200">
                    <div class="mb-3"><i class="bi bi-building text-3xl text-primary/40"></i></div>
                    <p class="text-gray-500 font-medium">Data fasilitas belum tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
