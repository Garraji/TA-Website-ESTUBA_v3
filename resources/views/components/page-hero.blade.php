@props([
    'title',
    'subtitle' => null,
    'eyebrow' => 'Informasi Sekolah',
    'icon' => 'bi bi-stars',
])

<section class="bg-white border-b border-slate-200/80">
    <div class="max-w-6xl mx-auto px-4 py-7 md:py-9">
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-r from-white to-slate-50 px-5 py-5 md:px-8 md:py-7 shadow-sm">
            <div class="absolute inset-y-0 left-0 w-1 bg-gradient-to-b from-primary to-secondary" aria-hidden="true"></div>

            <div class="flex items-start gap-4">
                <div class="hidden sm:inline-flex w-11 h-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary border border-primary/20">
                    <i class="{{ $icon }} text-lg"></i>
                </div>

                <div class="max-w-4xl">
                    <p class="inline-flex items-center gap-2 text-[11px] md:text-xs font-semibold uppercase tracking-[0.16em] text-primary/75">
                        <i class="sm:hidden {{ $icon }}"></i>
                        <span>{{ $eyebrow }}</span>
                    </p>

                    <h1 class="mt-1.5 text-2xl md:text-3xl font-bold text-primary leading-tight">
                        {{ $title }}
                    </h1>

                    @if($subtitle)
                        <p class="mt-2 text-sm md:text-base text-slate-600 leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
