<x-layouts.app-layout>
@php
$title = 'Jadwal Pelajaran - SDN 1 Banjaran';

$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

// Time slots — sama untuk semua kelas
$timeSlots = [
    '07.00 – 07.35',
    '07.35 – 08.10',
    '08.10 – 08.45',
    '08.45 – 09.20',
    '09.20 – 09.35', // Istirahat
    '09.35 – 10.10',
    '10.10 – 10.45',
    '10.45 – 11.00', // Istirahat
    '11.00 – 11.35',
    '11.35 – 12.10',
];

$istirahat = ['09.20 – 09.35', '10.45 – 11.00'];

// Data jadwal per kelas - format: [waktu][hari] = mata pelajaran
$schedules = [

    '1' => [
        '07.00 – 07.35' => ['Senin' => 'Upacara',          'Selasa' => 'B. Indonesia',  'Rabu' => 'Matematika',     'Kamis' => 'Pend. Agama',   'Jumat' => 'B. Indonesia'],
        '07.35 – 08.10' => ['Senin' => 'B. Indonesia',     'Selasa' => 'Matematika',    'Rabu' => 'B. Indonesia',   'Kamis' => 'Pend. Agama',   'Jumat' => 'Penjasorkes'],
        '08.10 – 08.45' => ['Senin' => 'Matematika',       'Selasa' => 'B. Indonesia',  'Rabu' => 'B. Indonesia',   'Kamis' => 'Pend. Agama',   'Jumat' => 'Penjasorkes'],
        '08.45 – 09.20' => ['Senin' => 'Matematika',       'Selasa' => 'Seni Rupa',     'Rabu' => 'Penjasorkes',    'Kamis' => 'Matematika',    'Jumat' => 'Penjasorkes'],
        '09.20 – 09.35' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '09.35 – 10.10' => ['Senin' => 'Pend. Agama',      'Selasa' => 'Matematika',    'Rabu' => 'IPA',            'Kamis' => 'Matematika',    'Jumat' => 'B. Jawa'],
        '10.10 – 10.45' => ['Senin' => 'Pend. Agama',      'Selasa' => 'IPA',           'Rabu' => 'IPA',            'Kamis' => 'IPS',           'Jumat' => 'B. Jawa'],
        '10.45 – 11.00' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '11.00 – 11.35' => ['Senin' => 'IPS',              'Selasa' => 'IPS',           'Rabu' => 'B. Inggris',     'Kamis' => 'Seni Rupa',     'Jumat' => '-'],
        '11.35 – 12.10' => ['Senin' => 'IPS',              'Selasa' => '-',             'Rabu' => 'B. Inggris',     'Kamis' => '-',             'Jumat' => '-'],
    ],

    '2' => [
        '07.00 – 07.35' => ['Senin' => 'Upacara',          'Selasa' => 'Matematika',    'Rabu' => 'B. Indonesia',   'Kamis' => 'IPA',           'Jumat' => 'Penjasorkes'],
        '07.35 – 08.10' => ['Senin' => 'Matematika',       'Selasa' => 'Matematika',    'Rabu' => 'B. Indonesia',   'Kamis' => 'IPA',           'Jumat' => 'Penjasorkes'],
        '08.10 – 08.45' => ['Senin' => 'Matematika',       'Selasa' => 'B. Indonesia',  'Rabu' => 'Pend. Agama',    'Kamis' => 'IPS',           'Jumat' => 'Penjasorkes'],
        '08.45 – 09.20' => ['Senin' => 'B. Indonesia',     'Selasa' => 'B. Indonesia',  'Rabu' => 'Pend. Agama',    'Kamis' => 'IPS',           'Jumat' => 'Seni Rupa'],
        '09.20 – 09.35' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '09.35 – 10.10' => ['Senin' => 'IPA',              'Selasa' => 'IPS',           'Rabu' => 'Matematika',     'Kamis' => 'B. Indonesia',  'Jumat' => 'B. Jawa'],
        '10.10 – 10.45' => ['Senin' => 'IPA',              'Selasa' => 'IPS',           'Rabu' => 'Matematika',     'Kamis' => 'B. Indonesia',  'Jumat' => 'B. Jawa'],
        '10.45 – 11.00' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '11.00 – 11.35' => ['Senin' => 'B. Inggris',       'Selasa' => 'Pend. Agama',   'Rabu' => 'Seni Rupa',      'Kamis' => 'Matematika',    'Jumat' => '-'],
        '11.35 – 12.10' => ['Senin' => 'B. Inggris',       'Selasa' => 'Pend. Agama',   'Rabu' => '-',              'Kamis' => '-',             'Jumat' => '-'],
    ],

    '3' => [
        '07.00 – 07.35' => ['Senin' => 'Upacara',          'Selasa' => 'B. Indonesia',  'Rabu' => 'IPA',            'Kamis' => 'Matematika',    'Jumat' => 'Penjasorkes'],
        '07.35 – 08.10' => ['Senin' => 'B. Indonesia',     'Selasa' => 'B. Indonesia',  'Rabu' => 'IPA',            'Kamis' => 'Matematika',    'Jumat' => 'Penjasorkes'],
        '08.10 – 08.45' => ['Senin' => 'B. Indonesia',     'Selasa' => 'Matematika',    'Rabu' => 'Matematika',     'Kamis' => 'Pend. Agama',   'Jumat' => 'Penjasorkes'],
        '08.45 – 09.20' => ['Senin' => 'Matematika',       'Selasa' => 'Matematika',    'Rabu' => 'Matematika',     'Kamis' => 'Pend. Agama',   'Jumat' => 'B. Inggris'],
        '09.20 – 09.35' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '09.35 – 10.10' => ['Senin' => 'IPS',              'Selasa' => 'IPA',           'Rabu' => 'B. Indonesia',   'Kamis' => 'IPS',           'Jumat' => 'B. Inggris'],
        '10.10 – 10.45' => ['Senin' => 'IPS',              'Selasa' => 'IPA',           'Rabu' => 'B. Indonesia',   'Kamis' => 'IPS',           'Jumat' => 'Seni Rupa'],
        '10.45 – 11.00' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '11.00 – 11.35' => ['Senin' => 'Pend. Agama',      'Selasa' => 'B. Jawa',       'Rabu' => 'Seni Rupa',      'Kamis' => 'B. Indonesia',  'Jumat' => '-'],
        '11.35 – 12.10' => ['Senin' => 'Pend. Agama',      'Selasa' => 'B. Jawa',       'Rabu' => '-',              'Kamis' => 'B. Indonesia',  'Jumat' => '-'],
    ],

    '4' => [
        '07.00 – 07.35' => ['Senin' => 'Upacara',          'Selasa' => 'IPA',           'Rabu' => 'B. Indonesia',   'Kamis' => 'Matematika',    'Jumat' => 'Penjasorkes'],
        '07.35 – 08.10' => ['Senin' => 'Matematika',       'Selasa' => 'IPA',           'Rabu' => 'B. Indonesia',   'Kamis' => 'Matematika',    'Jumat' => 'Penjasorkes'],
        '08.10 – 08.45' => ['Senin' => 'Matematika',       'Selasa' => 'IPA',           'Rabu' => 'Seni Rupa',      'Kamis' => 'Pend. Agama',   'Jumat' => 'Penjasorkes'],
        '08.45 – 09.20' => ['Senin' => 'B. Indonesia',     'Selasa' => 'Matematika',    'Rabu' => 'Seni Rupa',      'Kamis' => 'Pend. Agama',   'Jumat' => 'B. Jawa'],
        '09.20 – 09.35' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '09.35 – 10.10' => ['Senin' => 'B. Indonesia',     'Selasa' => 'IPS',           'Rabu' => 'Pend. Agama',    'Kamis' => 'IPS',           'Jumat' => 'B. Jawa'],
        '10.10 – 10.45' => ['Senin' => 'IPS',              'Selasa' => 'IPS',           'Rabu' => 'Pend. Agama',    'Kamis' => 'B. Indonesia',  'Jumat' => 'B. Inggris'],
        '10.45 – 11.00' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '11.00 – 11.35' => ['Senin' => 'B. Inggris',       'Selasa' => 'Matematika',    'Rabu' => 'IPA',            'Kamis' => 'Seni Rupa',     'Jumat' => '-'],
        '11.35 – 12.10' => ['Senin' => 'B. Inggris',       'Selasa' => 'Matematika',    'Rabu' => 'IPA',            'Kamis' => '-',             'Jumat' => '-'],
    ],

    '5' => [
        '07.00 – 07.35' => ['Senin' => 'Upacara',          'Selasa' => 'Matematika',    'Rabu' => 'IPA',            'Kamis' => 'B. Indonesia',  'Jumat' => 'Penjasorkes'],
        '07.35 – 08.10' => ['Senin' => 'B. Indonesia',     'Selasa' => 'Matematika',    'Rabu' => 'IPA',            'Kamis' => 'B. Indonesia',  'Jumat' => 'Penjasorkes'],
        '08.10 – 08.45' => ['Senin' => 'B. Indonesia',     'Selasa' => 'IPA',           'Rabu' => 'IPS',            'Kamis' => 'Matematika',    'Jumat' => 'Penjasorkes'],
        '08.45 – 09.20' => ['Senin' => 'Matematika',       'Selasa' => 'IPA',           'Rabu' => 'IPS',            'Kamis' => 'Matematika',    'Jumat' => 'B. Inggris'],
        '09.20 – 09.35' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '09.35 – 10.10' => ['Senin' => 'IPS',              'Selasa' => 'B. Indonesia',  'Rabu' => 'Matematika',     'Kamis' => 'Pend. Agama',   'Jumat' => 'B. Inggris'],
        '10.10 – 10.45' => ['Senin' => 'IPS',              'Selasa' => 'B. Indonesia',  'Rabu' => 'Matematika',     'Kamis' => 'Pend. Agama',   'Jumat' => 'Seni Rupa'],
        '10.45 – 11.00' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '11.00 – 11.35' => ['Senin' => 'Pend. Agama',      'Selasa' => 'B. Jawa',       'Rabu' => 'B. Inggris',     'Kamis' => 'IPS',           'Jumat' => '-'],
        '11.35 – 12.10' => ['Senin' => 'Pend. Agama',      'Selasa' => 'B. Jawa',       'Rabu' => 'B. Inggris',     'Kamis' => 'Seni Rupa',     'Jumat' => '-'],
    ],

    '6' => [
        '07.00 – 07.35' => ['Senin' => 'Upacara',          'Selasa' => 'Matematika',    'Rabu' => 'B. Indonesia',   'Kamis' => 'IPA',           'Jumat' => 'Penjasorkes'],
        '07.35 – 08.10' => ['Senin' => 'Matematika',       'Selasa' => 'Matematika',    'Rabu' => 'B. Indonesia',   'Kamis' => 'IPA',           'Jumat' => 'Penjasorkes'],
        '08.10 – 08.45' => ['Senin' => 'Matematika',       'Selasa' => 'IPA',           'Rabu' => 'Matematika',     'Kamis' => 'IPS',           'Jumat' => 'Penjasorkes'],
        '08.45 – 09.20' => ['Senin' => 'B. Indonesia',     'Selasa' => 'IPA',           'Rabu' => 'Matematika',     'Kamis' => 'IPS',           'Jumat' => 'B. Inggris'],
        '09.20 – 09.35' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '09.35 – 10.10' => ['Senin' => 'B. Indonesia',     'Selasa' => 'IPS',           'Rabu' => 'Pend. Agama',    'Kamis' => 'B. Indonesia',  'Jumat' => 'B. Inggris'],
        '10.10 – 10.45' => ['Senin' => 'IPA',              'Selasa' => 'IPS',           'Rabu' => 'Pend. Agama',    'Kamis' => 'B. Indonesia',  'Jumat' => 'B. Jawa'],
        '10.45 – 11.00' => ['Senin' => 'Istirahat',        'Selasa' => 'Istirahat',     'Rabu' => 'Istirahat',      'Kamis' => 'Istirahat',     'Jumat' => 'Istirahat'],
        '11.00 – 11.35' => ['Senin' => 'Seni Rupa',        'Selasa' => 'B. Inggris',    'Rabu' => 'IPS',            'Kamis' => 'Pend. Agama',   'Jumat' => 'B. Jawa'],
        '11.35 – 12.10' => ['Senin' => 'Seni Rupa',        'Selasa' => 'B. Inggris',    'Rabu' => 'IPS',            'Kamis' => 'Pend. Agama',   'Jumat' => '-'],
    ],
];

// Warna per mata pelajaran
$subjectColors = [
    'B. Indonesia'  => 'bg-blue-50 text-blue-800 border-blue-300',
    'Matematika'    => 'bg-red-50 text-red-800 border-red-300',
    'IPA'           => 'bg-green-50 text-green-800 border-green-300',
    'IPS'           => 'bg-yellow-50 text-yellow-800 border-yellow-300',
    'B. Inggris'    => 'bg-purple-50 text-purple-800 border-purple-300',
    'Seni Rupa'     => 'bg-pink-50 text-pink-800 border-pink-300',
    'Penjasorkes'   => 'bg-orange-50 text-orange-800 border-orange-300',
    'Pend. Agama'   => 'bg-teal-50 text-teal-800 border-teal-300',
    'B. Jawa'       => 'bg-lime-50 text-lime-800 border-lime-300',
    'Upacara'       => 'bg-indigo-50 text-indigo-800 border-indigo-300',
    'Istirahat'     => 'bg-gray-100 text-gray-500 border-gray-200',
    '-'             => 'bg-white text-gray-300 border-gray-100',
];

$classes = ['1', '2', '3', '4', '5', '6'];
@endphp

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Jadwal Pelajaran</h1>
        <p class="text-lg text-secondary">Struktur pembelajaran Tahun Ajaran 2025/2026</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-12" x-data="{ selectedClass: '1' }">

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
            <span class="text-gray-500 text-sm">— Tahun Pelajaran 2025/2026 | Semester Genap</span>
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
                            $isBreak = in_array($time, $istirahat);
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
                                    $subject = $slots[$time][$day] ?? '-';
                                    $colorClass = $subjectColors[$subject] ?? 'bg-white text-gray-400 border-gray-100';
                                @endphp
                                <td class="px-2 py-2 text-center">
                                    @if($isBreak)
                                        <span class="text-xs text-gray-400 italic">Istirahat</span>
                                    @elseif($subject === '-')
                                        <span class="text-gray-300">—</span>
                                    @else
                                        <span class="inline-block w-full px-2 py-1.5 rounded-lg border text-xs font-semibold {{ $colorClass }}">
                                            {{ $subject }}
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
