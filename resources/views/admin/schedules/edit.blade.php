<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="'Edit Jadwal Kelas ' . $classGrade"
        :backUrl="route('admin.schedules.index')"
    />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <form action="{{ route('admin.schedules.update', $classGrade) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="academic_year" value="{{ $schedule->academic_year ?? '2024/2025' }}">
            <input type="hidden" name="class_grade" value="{{ $classGrade }}">

            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-gray-700">
                        Kelas {{ $classGrade }} &mdash; Tahun Ajaran {{ $schedule->academic_year ?? '2024/2025' }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5">Isi nama mata pelajaran pada setiap kolom hari.</p>
                </div>
                <div class="flex space-x-2">
                    <button type="submit"
                            class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                        <i class="bi bi-check-lg mr-1"></i>Simpan Jadwal
                    </button>
                </div>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <ul class="list-disc list-inside text-xs text-red-600 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 text-xs">
                    <thead class="bg-primary/5">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold text-gray-600 border border-gray-200 w-24">Jam</th>
                            @foreach($days as $day)
                                <th class="px-3 py-2 text-center font-semibold text-gray-600 border border-gray-200">{{ $day }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($timeSlots as $slot)
                            @if(in_array($slot, $istirahat))
                                {{-- Baris Istirahat --}}
                                <tr class="bg-yellow-50">
                                    <td class="px-3 py-1.5 border border-gray-200 text-gray-500 font-medium">{{ $slot }}</td>
                                    <td colspan="{{ count($days) }}" class="px-3 py-1.5 border border-gray-200 text-center font-semibold text-yellow-700 tracking-widest">
                                        ISTIRAHAT
                                    </td>
                                </tr>
                            @else
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-1 border border-gray-200 text-gray-600 font-medium whitespace-nowrap">{{ $slot }}</td>
                                    @foreach($days as $day)
                                        <td class="p-0.5 border border-gray-200">
                                            <input
                                                type="text"
                                                name="slots[{{ $slot }}][{{ $day }}]"
                                                value="{{ old("slots.{$slot}.{$day}", $schedule->slots[$slot][$day] ?? '') }}"
                                                class="w-full text-xs border-0 bg-transparent focus:ring-1 focus:ring-blue-300 rounded px-1 py-0.5"
                                                placeholder="—"
                                            >
                                        </td>
                                    @endforeach
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                    <i class="bi bi-check-lg mr-1"></i>Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
