<!-- Facility Card Component -->
<div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-2xl hover:scale-105 transition-all duration-300 hover:-translate-y-1 group cursor-pointer border-t-4 border-transparent group-hover:border-primary">
    <div class="text-6xl text-accent mb-4 group-hover:scale-125 transition-transform duration-300 group-hover:-rotate-6">
        {{ $icon ?? '🏫' }}
    </div>
    <h3 class="font-bold text-primary text-lg mb-2 group-hover:text-secondary transition-colors duration-200">{{ $name }}</h3>
    <p class="text-sm text-gray-600 mb-3 leading-relaxed">{{ $description }}</p>
    @if($capacity ?? null)
        <p class="text-xs text-secondary font-semibold flex items-center justify-center gap-1">
            <i class="bi bi-people-fill text-accent"></i>Kapasitas: {{ $capacity }}
        </p>
    @endif
</div>