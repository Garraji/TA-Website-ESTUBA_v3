<x-layouts.app-layout>
<!-- Gallery Detail Page -->
<section class="bg-primary text-white py-6">
    <div class="max-w-6xl mx-auto px-4">
        <a href="{{ route('kegiatan.galeri') }}" class="text-secondary hover:text-accent mb-4 inline-block">← Kembali ke Galeri</a>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-12">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-primary mb-2">Judul Galeri</h1>
        <div class="flex items-center space-x-4 flex-wrap">
            <span class="bg-accent text-primary px-4 py-2 rounded-full text-sm font-bold">Kategori</span>
            <span class="text-gray-600">12 Foto</span>
            <span class="text-gray-600">Feb 2025</span>
        </div>
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @for($i = 1; $i <= 12; $i++)
            <div class="relative group cursor-pointer rounded-lg overflow-hidden shadow-md hover:shadow-lg transition h-48">
                <img src="https://picsum.photos/400/300?random={{ $i + 100 }}" alt="Gallery Image" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition flex items-center justify-center">
                    <i class="fas fa-expand text-white text-3xl opacity-0 group-hover:opacity-100 transition"></i>
                </div>
            </div>
        @endfor
    </div>
</section>

</x-layouts.app-layout>
