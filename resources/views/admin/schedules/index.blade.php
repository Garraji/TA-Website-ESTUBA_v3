<x-admin.layouts.app>
    <x-admin.components.page-header title="Jadwal Pelajaran" />

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        @for($i = 1; $i <= 6; $i++)
            @php
                $hasData = isset($schedules[$i]) && $schedules[$i] !== null;
            @endphp
            <a href="{{ route('admin.schedules.edit', ['classGrade' => $i]) }}"
               class="flex flex-col items-center justify-center bg-white rounded-xl shadow p-6 border-2 hover:shadow-md transition
                      {{ $hasData ? 'border-green-300 hover:border-green-400' : 'border-gray-200 hover:border-blue-300' }}">
                <div class="w-12 h-12 rounded-full flex items-center justify-center mb-3
                            {{ $hasData ? 'bg-green-100' : 'bg-gray-100' }}">
                    <span class="text-xl font-bold {{ $hasData ? 'text-green-600' : 'text-gray-500' }}">{{ $i }}</span>
                </div>
                <span class="text-sm font-semibold text-gray-800 mb-1">Kelas {{ $i }}</span>
                @if($hasData)
                    <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">Sudah diisi</span>
                @else
                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 font-medium">Belum diisi</span>
                @endif
            </a>
        @endfor
    </div>

    <p class="mt-6 text-sm text-gray-400">Klik kartu kelas untuk mengedit jadwal pelajaraan masing-masing kelas.</p>
</x-admin.layouts.app>
