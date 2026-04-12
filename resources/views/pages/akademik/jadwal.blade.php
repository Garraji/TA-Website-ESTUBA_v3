<x-layouts.app-layout>

<x-page-hero
    title="Jadwal Pelajaran"
    subtitle="Struktur pembelajaran yang teratur untuk mendukung proses belajar yang efektif."
    eyebrow="Program Akademik"
    icon="bi bi-calendar3"
/>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 page-surface py-12" x-data="{ selectedClass: '1' }">

    <!-- Class Selector -->
    <div class="mb-8">
        <p class="font-bold text-primary mb-3 text-lg">Pilih Kelas:</p>
        <div class="flex flex-wrap gap-2">
            @foreach($classes as $cls)
                <button @click="selectedClass = '{{ $cls }}'"
                        :class="selectedClass === '{{ $cls }}' ? 'bg-primary text-white shadow-md scale-105' : 'bg-white text-primary border-2 border-primary hover:bg-blue-50'"
                        class="px-6 py-2 rounded-xl font-bold transition-all duration-200 text-sm">
                    Kelas {{ $cls }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Schedule Tables - satu per kelas -->
    @foreach($schedules as $cls => $slots)
    <div x-show="selectedClass === '{{ $cls }}'"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0">
        <!-- Info Bar -->
        <div class="bg-primary/5 border border-primary/20 rounded-xl px-5 py-3 mb-4 flex items-center gap-3">
            <i class="bi bi-easel text-accent"></i>
            <span class="font-semibold text-primary">Kelas {{ $cls }}</span>
            <span class="text-gray-500 text-sm">— Tahun Pelajaran {{ $academicYears[$cls] ?? '-' }}</span>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-x-auto">
            <table class="w-full text-sm min-w-[700px]">
                <thead>
                    <tr class="bg-primary text-white">
                        <th class="px-4 py-3 text-left font-bold w-36 rounded-tl-2xl">Waktu</th>
                        @foreach($days as $day)
                            <th class="px-3 py-3 text-center font-bold {{ $loop->last ? 'rounded-tr-2xl' : '' }}">{{ $day }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($timeSlots as $time)
                        @php
                            $isBreak = in_array($loop->index, $breakIndexes, true);
                        @endphp
                        <tr class="{{ $isBreak ? 'bg-gray-50' : 'hover:bg-blue-50/30' }} transition-colors border-b border-gray-100">
                            <!-- Kolom Waktu -->
                            <td class="px-4 py-2 font-semibold text-xs text-gray-600 bg-gray-50 border-r border-gray-200 whitespace-nowrap">
                                @if($isBreak)
                                    <span class="text-gray-400 italic"><i class="bi bi-cup-hot mr-1 text-accent opacity-70"></i>{{ $time }}</span>
                                @else
                                    {{ $time }}
                                @endif
                            </td>

                            <!-- Kolom per Hari -->
                            @foreach($days as $day)
                                @php
                                    $subject = $slots[$time][$day] ?? ($slots[str_replace('.', '_', $time)][$day] ?? '-');
                                    $displaySubject = in_array(strtoupper($subject), ['IPA', 'IPS'], true) ? 'IPAS' : $subject;
                                    $colorClass = $subjectColors[$displaySubject] ?? 'bg-white text-gray-400 border-gray-100';
                                @endphp
                                <td class="px-2 py-2 text-center">
                                    @if($isBreak)
                                        <span class="text-xs text-gray-400 italic">Istirahat</span>
                                    @elseif($subject === '-')
                                        <span class="text-gray-300">—</span>
                                    @else
                                        <span class="inline-block w-full px-2 py-1.5 rounded-lg border text-xs font-semibold {{ $colorClass }}">
                                            {{ $displaySubject }}
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach

    <!-- Legend -->
    <div class="mt-8 bg-white rounded-2xl shadow-sm p-6">
        <h3 class="font-bold text-primary text-base mb-4"><i class="bi bi-palette mr-2 text-accent"></i>Keterangan Warna</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2">
            @foreach($subjectColors as $subject => $color)
                @if(!in_array($subject, ['-', 'Istirahat']))
                    <div class="flex items-center gap-2">
                        <span class="inline-block px-3 py-1 rounded-lg border text-xs font-semibold {{ $color }}">{{ $subject }}</span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<!-- Info Jadwal -->
<section class="bg-background py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-primary text-center mb-8">Informasi Jadwal</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-clock mr-2 text-accent"></i>Jam Operasional</h3>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li><strong>Masuk:</strong> 07.00 WIB</li>
                    <li><strong>Pulang:</strong> 12.10 WIB</li>
                    <li><strong>Hari:</strong> Senin – Jumat</li>
                </ul>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-cup-hot mr-2 text-accent"></i>Waktu Istirahat</h3>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li><strong>Istirahat 1:</strong> 09.20 – 09.35</li>
                    <li><strong>Istirahat 2:</strong> 10.45 – 11.00</li>
                    <li><strong>Aktivitas:</strong> Makan & bermain</li>
                </ul>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-book mr-2 text-accent"></i>Jam Pelajaran</h3>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li><strong>Durasi:</strong> 35 menit per sesi</li>
                    <li><strong>Total:</strong> 8 sesi per hari</li>
                    <li><strong>Senam:</strong> Jum'at pagi</li>
                </ul>
            </div>
        </div>
    </div>
</section>

</x-layouts.app-layout>
