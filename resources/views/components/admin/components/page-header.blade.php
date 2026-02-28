@props([
    'title',
    'back'         => null,
    'backUrl'      => null,
    'backLabel'    => 'Kembali',
    'createRoute'  => null,
    'createUrl'    => null,
    'createLabel'  => 'Tambah Baru',
])

@php
    $resolvedBack   = $back ?? $backUrl ?? null;
    $resolvedCreate = $createRoute ?? $createUrl ?? null;
@endphp

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        @if($resolvedBack)
            <a href="{{ $resolvedBack }}"
               class="inline-flex items-center justify-center w-9 h-9 bg-white border border-gray-200 text-gray-500 rounded-xl hover:bg-gray-50 hover:text-gray-700 transition shadow-sm flex-shrink-0">
                <i class="bi bi-arrow-left text-sm"></i>
            </a>
        @endif
        <h1 class="text-xl font-extrabold text-gray-900 leading-tight">{{ $title }}</h1>
    </div>
    <div class="flex items-center gap-2 flex-shrink-0">
        @if($resolvedCreate)
            <a href="{{ $resolvedCreate }}"
               class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 active:scale-95 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all shadow-sm">
                <i class="bi bi-plus-lg"></i> {{ $createLabel }}
            </a>
        @endif
        @if($slot->isNotEmpty())
            {{ $slot }}
        @endif
    </div>
</div>
