<x-layouts.app-layout>
@php
$title = ($article->title ?? 'Berita') . ' - SDN 1 Banjaran';
@endphp

<!-- Breadcrumb -->
<section class="bg-primary text-white py-6">
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex items-center gap-2 text-sm text-blue-200">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('kegiatan.berita') }}" class="hover:text-white transition">Berita & Artikel</a>
            <span>/</span>
            <span class="text-white truncate max-w-xs">{{ $article->title }}</span>
        </div>
    </div>
</section>

<!-- Article Content -->
<section class="max-w-4xl mx-auto px-4 py-10">

    <!-- Gambar Utama -->
    <div class="rounded-2xl overflow-hidden shadow-md mb-8">
        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-72 md:h-96 object-cover">
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 md:p-10 mb-8">

        <!-- Meta -->
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <span class="text-xs font-bold px-3 py-1 rounded-full {{ $categoryColors[$article->category] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $article->category }}
            </span>
            <span class="text-sm text-gray-400">
                <i class="bi bi-calendar3-event mr-1"></i>{{ $article->formatted_date }}
            </span>
            <span class="text-sm text-gray-400">
                <i class="bi bi-person-circle mr-1"></i>{{ $article->author }}
            </span>
        </div>

        <!-- Judul -->
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight mb-6">
            {{ $article->title }}
        </h1>

        <!-- Konten -->
        <div class="prose prose-blue max-w-none text-gray-600 leading-relaxed text-base">
            {!! $article->content !!}
        </div>

        <!-- Share -->
        <div class="border-t border-gray-100 mt-8 pt-6">
            <p class="font-bold text-gray-700 mb-3 text-sm"><i class="bi bi-share mr-2"></i>Bagikan Artikel:</p>
            <div class="flex flex-wrap gap-3">
                <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . url()->current()) }}"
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
    @if($related->isNotEmpty())
    <div>
        <h2 class="text-2xl font-bold text-primary mb-6">Artikel Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($related as $rel)
                <a href="{{ route('kegiatan.berita.detail', $rel->slug) }}"
                   class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex flex-col">
                    <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-full h-36 object-cover">
                    <div class="p-4 flex-1 flex flex-col">
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full w-fit mb-2 {{ $categoryColors[$rel->category] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $rel->category }}
                        </span>
                        <h3 class="font-bold text-gray-800 text-sm leading-snug line-clamp-2 flex-1">{{ $rel->title }}</h3>
                        <p class="text-xs text-gray-400 mt-2">{{ $rel->formatted_date }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

</section>

</x-layouts.app-layout>
