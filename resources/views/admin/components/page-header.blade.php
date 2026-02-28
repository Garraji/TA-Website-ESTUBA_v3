{{-- Admin page header component --}}
@props(['title', 'createUrl' => null, 'createRoute' => null, 'createLabel' => 'Tambah Baru', 'backUrl' => null, 'backRoute' => null, 'backLabel' => 'Kembali'])

@php
    $resolvedCreate = $createUrl ?? $createRoute ?? null;
    $resolvedBack   = $backUrl ?? $backRoute ?? null;
@endphp

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        @if($resolvedBack)
        <a href="{{ $resolvedBack }}"
           class="inline-flex items-center justify-center w-9 h-9 bg-white border border-gray-200/80 text-gray-500 rounded-xl hover:bg-gray-50 hover:text-gray-700 hover:border-gray-300 transition-all shadow-sm flex-shrink-0">
            <i class="bi bi-arrow-left text-sm"></i>
        </a>
        @endif
        <div>
            <h1 class="text-xl font-extrabold text-gray-900 leading-tight">{{ $title }}</h1>
            @isset($subtitle)
            <p class="text-sm text-gray-400 mt-0.5">{{ $subtitle }}</p>
            @endisset
        </div>
    </div>
    <div class="flex gap-2 flex-shrink-0">
        @if($resolvedCreate)
        <a href="{{ $resolvedCreate }}"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 active:scale-95 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all shadow-sm">
            <i class="bi bi-plus-lg"></i> {{ $createLabel }}
        </a>
        @endif
        {{ $slot ?? '' }}
    </div>
</div>
