<!-- Testimonial Card Component -->
<div class="bg-white rounded-2xl border border-slate-100 shadow-md hover:shadow-2xl p-6 transition-all duration-300 hover:-translate-y-1 group cursor-pointer border-l-4 border-l-transparent hover:border-l-primary card-interactive" data-reveal>
    <div class="flex items-center mb-4">
        <div class="relative">
            <img src="https://picsum.photos/60/60?random={{ rand(1, 1000) }}" alt="{{ $name }}" class="w-12 h-12 rounded-full mr-4 object-cover group-hover:scale-110 transition-transform duration-300" loading="lazy" decoding="async" width="60" height="60">
            <div class="absolute inset-0 rounded-full border-2 border-accent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        </div>
        <div>
            <h3 class="font-bold text-primary group-hover:text-secondary transition-colors duration-200">{{ $name }}</h3>
            <p class="text-xs text-secondary font-medium">{{ $role ?? 'Orang Tua Siswa' }}</p>
        </div>
    </div>
    <div class="flex text-accent mb-3 gap-1">
        @for($i = 0; $i < 5; $i++)
            <i class="bi bi-star-fill text-xs"></i>
        @endfor
    </div>
    <p class="text-slate-600 italic leading-relaxed">{{ $content }}</p>
    <div class="mt-4 text-accent opacity-0 group-hover:opacity-100 transition-opacity duration-300 text-sm">
        <i class="bi bi-quote"></i>
    </div>
</div>
