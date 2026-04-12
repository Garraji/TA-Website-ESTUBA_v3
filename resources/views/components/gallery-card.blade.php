<!-- Gallery Card Component -->
<div class="relative rounded-2xl border border-slate-100 overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 group cursor-pointer h-64 card-interactive" data-reveal>
    <img src="{{ $image ?? 'https://picsum.photos/400/400?random=' . rand(1, 1000) }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" loading="lazy" decoding="async" width="400" height="400">
    <div class="absolute inset-0 bg-gradient-to-b from-black/0 to-black/0 group-hover:from-black/20 group-hover:to-black/60 transition-all duration-300 flex flex-col items-end justify-end p-4">
        <div class="text-white opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 w-full">
            <h3 class="font-bold text-lg leading-tight mb-1">{{ $title }}</h3>
            <p class="text-xs flex items-center gap-1">
                <i class="bi bi-images text-accent"></i>{{ $imageCount ?? 6 }} foto
            </p>
        </div>
        <div class="absolute inset-0 border-2 border-accent/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl"></div>
    </div>
</div>
