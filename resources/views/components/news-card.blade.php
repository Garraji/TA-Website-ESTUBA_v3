<!-- News Card Component -->
<div class="bg-white rounded-2xl border border-slate-100 shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden group cursor-pointer card-interactive" data-reveal>
    <div class="relative overflow-hidden h-40">
        <img src="{{ $image ?? 'https://picsum.photos/400/250?random=' . rand(1, 1000) }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" loading="lazy" decoding="async" width="400" height="250">
        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
    </div>
    <div class="p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="badge badge-primary">{{ $category ?? 'Umum' }}</span>
            <span class="text-xs text-gray-500 font-medium">{{ $date ?? now()->format('d M Y') }}</span>
        </div>
        <h3 class="font-bold text-primary text-lg leading-snug mb-2 line-clamp-2 group-hover:text-secondary transition-colors duration-200">{{ $title }}</h3>
        <p class="text-sm text-slate-600 line-clamp-2 mb-4">{{ $excerpt }}</p>
        <div>
            <a href="{{ $link ?? '#' }}" class="text-primary hover:text-secondary font-semibold text-sm inline-flex items-center gap-1 group/link">
                Baca Selengkapnya
                <i class="bi bi-arrow-right text-xs group-hover/link:translate-x-1 transition-transform duration-200"></i>
            </a>
        </div>
    </div>
</div>
