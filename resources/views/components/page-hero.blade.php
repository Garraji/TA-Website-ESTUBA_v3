@props([
    'title',
    'subtitle' => null,
    'eyebrow' => 'Informasi Sekolah',
    'icon' => 'bi bi-stars',
])

<section class="relative overflow-hidden border-b border-primary/25 bg-gradient-to-br from-[#e8f1ff] via-[#f5f9ff] to-[#ecf9ff]">
    <div class="pointer-events-none absolute -left-14 top-0 h-full w-28 -skew-x-[20deg] bg-primary/25" aria-hidden="true"></div>
    <div class="pointer-events-none absolute right-8 top-3 hidden md:block text-6xl text-primary/20" aria-hidden="true">
        <i class="{{ $icon }}"></i>
    </div>
    <div class="pointer-events-none absolute -bottom-24 right-0 h-64 w-64 rounded-full bg-secondary/35 blur-3xl" aria-hidden="true"></div>

    <div class="relative max-w-6xl mx-auto px-4 py-6 md:py-8">
        <div class="relative pl-4 md:pl-6 pr-2">
            <div class="absolute left-0 top-1 h-16 w-1.5 rounded-full bg-gradient-to-b from-primary to-secondary" aria-hidden="true"></div>

            <p class="inline-flex items-center gap-2 rounded-md border border-primary/25 bg-white/75 px-2.5 py-1 text-[10px] md:text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-600">
                <i class="{{ $icon }} text-primary"></i>
                <span>{{ $eyebrow }}</span>
            </p>

            <h1 class="mt-2 max-w-4xl text-[1.75rem] md:text-[2.35rem] font-extrabold leading-tight text-[#102d5c] tracking-[-0.02em]">
                {{ $title }}
            </h1>

            @if($subtitle)
                <p class="mt-2.5 max-w-3xl text-sm md:text-base text-slate-700/95 leading-relaxed">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>
</section>
