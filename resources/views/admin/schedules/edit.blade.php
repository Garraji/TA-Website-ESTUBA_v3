<x-admin.layouts.app>
    <x-admin.components.page-header
        :title="'Edit Jadwal Kelas ' . $classGrade"
        :backUrl="route('admin.schedules.index')"
    />

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <form action="{{ route('admin.schedules.update', $classGrade) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="original_academic_year" value="{{ $schedule->academic_year ?? '2024/2025' }}">
            <input type="hidden" name="class_grade" value="{{ $classGrade }}">

            <div class="flex items-start justify-between mb-4 gap-4">
                <div class="flex-1">
                    <h3 class="text-sm font-semibold text-gray-700">Kelas {{ $classGrade }}</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Isi nama mata pelajaran pada setiap kolom hari.</p>
                    <div class="mt-3 max-w-xs">
                        <label for="academic_year" class="block text-xs font-medium text-gray-600 mb-1">Tahun Pelajaran</label>
                        <input
                            id="academic_year"
                            type="text"
                            name="academic_year"
                            value="{{ old('academic_year', $schedule->academic_year ?? '2024/2025') }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-primary"
                            placeholder="Contoh: 2025/2026"
                            required
                        >
                    </div>

                    <p class="mt-3 text-xs text-gray-500">Tips: klik kolom mata pelajaran untuk memilih dari daftar mapel.</p>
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

            <datalist id="subject-options">
                <option value="B. Indonesia"></option>
                <option value="Matematika"></option>
                <option value="IPAS"></option>
                <option value="PKn"></option>
                <option value="PAI"></option>
                <option value="PJOK"></option>
                <option value="Seni Budaya"></option>
                <option value="B. Inggris"></option>
                <option value="Prakarya"></option>
                <option value="Pembina"></option>
                <option value="Upacara"></option>
            </datalist>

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
                            @php
                                $slotIndex = $loop->index;
                                $isBreak = in_array($slotIndex, $breakIndexes, true);
                            @endphp

                            @if($isBreak)
                                {{-- Baris Istirahat --}}
                                <tr class="bg-yellow-50">
                                    <td class="px-2 py-1.5 border border-gray-200 text-gray-500 font-medium">
                                        <input type="hidden" name="original_times[{{ $slotIndex }}]" value="{{ $slot }}">
                                        <input
                                            type="text"
                                            name="times[{{ $slotIndex }}]"
                                            value="{{ old("times.{$slotIndex}", $slot) }}"
                                            class="w-full text-xs border border-yellow-200 bg-yellow-50 focus:ring-1 focus:ring-yellow-300 rounded px-2 py-1"
                                        >
                                    </td>
                                    <td colspan="{{ count($days) }}" class="px-3 py-1.5 border border-gray-200 text-center font-semibold text-yellow-700 tracking-widest">
                                        ISTIRAHAT
                                    </td>
                                </tr>
                            @else
                                <tr class="hover:bg-gray-50">
                                    <td class="px-2 py-1 border border-gray-200 text-gray-600 font-medium whitespace-nowrap">
                                        <input type="hidden" name="original_times[{{ $slotIndex }}]" value="{{ $slot }}">
                                        <input
                                            type="text"
                                            name="times[{{ $slotIndex }}]"
                                            value="{{ old("times.{$slotIndex}", $slot) }}"
                                            class="w-full text-xs border border-gray-200 bg-white focus:ring-1 focus:ring-blue-300 rounded px-2 py-1"
                                        >
                                    </td>
                                    @foreach($days as $day)
                                        <td class="p-0.5 border border-gray-200">
                                            <input
                                                type="text"
                                                name="slots[{{ $slot }}][{{ $day }}]"
                                                value="{{ old("slots.{$slot}.{$day}", $schedule->data[$slot][$day] ?? ($schedule->data[str_replace('.', '_', $slot)][$day] ?? '')) }}"
                                                list="subject-options"
                                                class="w-full text-xs border-0 bg-transparent focus:ring-1 focus:ring-blue-300 rounded px-1 py-0.5"
                                                placeholder="Pilih mapel"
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
