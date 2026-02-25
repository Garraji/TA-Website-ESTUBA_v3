<x-layouts.app-layout>
@php
$title = 'Kurikulum - SDN 1 Banjaran';

$subjects = [
    ['name' => 'Bahasa Indonesia', 'icon' => 'bi bi-book-half', 'description' => 'Pengembangan kemampuan berbahasa, literasi, dan apresiasi sastra Indonesia', 'grade' => '1-6', 'hours' => '10 jam/minggu'],
    ['name' => 'Matematika', 'icon' => 'bi bi-calculator', 'description' => 'Penalaran matematika, problem solving, dan aplikasi konsep dalam kehidupan', 'grade' => '1-6', 'hours' => '10 jam/minggu'],
    ['name' => 'Sains (IPA)', 'icon' => 'bi bi-droplet', 'description' => 'Eksplorasi dunia alam, eksperimen, dan pemahaman fenomena ilmiah', 'grade' => '1-6', 'hours' => '8 jam/minggu'],
    ['name' => 'Ilmu Pengetahuan Sosial', 'icon' => 'bi bi-globe2', 'description' => 'Memahami masyarakat, budaya, dan hubungan sosial dalam konteks historis', 'grade' => '1-6', 'hours' => '8 jam/minggu'],
    ['name' => 'Bahasa Inggris', 'icon' => 'bi bi-globe2', 'description' => 'Komunikasi global, listening, speaking, reading, dan writing', 'grade' => '1-6', 'hours' => '6 jam/minggu'],
    ['name' => 'Pendidikan Jasmani', 'icon' => 'bi bi-lightning-charge', 'description' => 'Pengembangan motorik, kesehatan, dan semangat sportivitas', 'grade' => '1-6', 'hours' => '4 jam/minggu'],
    ['name' => 'Seni Rupa', 'icon' => 'bi bi-palette', 'description' => 'Kreativitas visual, apresiasi seni, dan teknik melukis serta kerajinan', 'grade' => '1-6', 'hours' => '4 jam/minggu'],
    ['name' => 'Pendidikan Agama', 'icon' => 'bi bi-building', 'description' => 'Nilai-nilai spiritual, moral, dan ajaran agama sesuai kepercayaan masing-masing', 'grade' => '1-6', 'hours' => '2 jam/minggu'],
];
@endphp

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Kurikulum SDN 1 Banjaran</h1>
        <p class="text-lg text-secondary">Pendekatan pembelajaran holistik dan inovatif</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <!-- Kurikulum Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
        <div class="lg:col-span-2">
            <h2 class="text-3xl font-bold text-primary mb-4">Pendekatan Kurikulum</h2>
            <p class="text-gray-700 leading-relaxed mb-4">
                SDN 1 Banjaran menerapkan Kurikulum Merdeka yang fleksibel dan berorientasi pada pengembangan profil pelajar Pancasila. Kurikulum kami dirancang untuk mengembangkan tidak hanya aspek akademik, tetapi juga karakter, kreativitas, dan keterampilan abad ke-21.
            </p>
            <p class="text-gray-700 leading-relaxed mb-4">
                Pembelajaran di sekolah kami mengintegrasikan:
            </p>
            <ul class="space-y-2 text-gray-700 mb-4">
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span><strong>Pembelajaran Aktif:</strong> Student-centered learning yang mendorong siswa aktif berpartisipasi</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span><strong>Project-Based Learning:</strong> Pembelajaran berbasis proyek nyata yang relevan dengan kehidupan</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span><strong>Literasi Sains & Teknologi:</strong> Integrasi teknologi dalam pembelajaran modern</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span><strong>Pengembangan Karakter:</strong> Pembentukan nilai-nilai positif dan moral</span>
                </li>
            </ul>
        </div>

        <!-- Quick Stats -->
        <div class="bg-gradient-to-br from-primary to-secondary text-white rounded-lg p-8">
            <h3 class="font-bold text-lg mb-4">Ringkas Kurikulum</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-200">Framework</p>
                    <p class="font-bold text-xl">Kurikulum Merdeka</p>
                </div>
                <div>
                    <p class="text-sm text-gray-200">Total Jam Belajar</p>
                    <p class="font-bold text-xl">36 Jam/Minggu</p>
                </div>
                <div>
                    <p class="text-sm text-gray-200">Mata Pelajaran Inti</p>
                    <p class="font-bold text-xl">8 Subjek</p>
                </div>
                <div>
                    <p class="text-sm text-gray-200">Ekstrakurikuler</p>
                    <p class="font-bold text-xl">12+ Program</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Subject List -->
    <h2 class="text-3xl font-bold text-primary mb-8">Mata Pelajaran Inti</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($subjects as $subject)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex items-start space-x-4">
                    <div><i class="{{ $subject['icon'] }} text-2xl text-accent"></i></div>
                    <div class="flex-1">
                        <h3 class="font-bold text-primary text-lg mb-2">{{ $subject['name'] }}</h3>
                        <p class="text-sm text-gray-600 mb-3">{{ $subject['description'] }}</p>
                        <div class="flex items-center justify-between text-xs text-secondary font-semibold">
                            <span><i class="bi bi-book mr-1"></i>Kelas {{ $subject['grade'] }}</span>
                            <span>⏰ {{ $subject['hours'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Learning Standards -->
    <div class="mt-16">
        <h2 class="text-3xl font-bold text-primary mb-8">Standar Pembelajaran</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-blue-50 border-l-4 border-primary p-6 rounded">
                <h3 class="font-bold text-primary mb-3"><i class="bi bi-bullseye mr-2 text-accent"></i>Kompetensi Inti</h3>
                <p class="text-sm text-gray-700">Sikap spiritual, sikap sosial, pengetahuan, dan keterampilan yang harus dikuasai siswa di setiap jenjang.</p>
            </div>
            <div class="bg-cyan-50 border-l-4 border-secondary p-6 rounded">
                <h3 class="font-bold text-secondary mb-3"><i class="bi bi-bar-chart mr-2 text-accent"></i>Penilaian Berkelanjutan</h3>
                <p class="text-sm text-gray-700">Evaluasi formatif dan sumatif menggunakan berbagai metode untuk mengukur kemajuan siswa secara holistik.</p>
            </div>
            <div class="bg-yellow-50 border-l-4 border-accent p-6 rounded">
                <h3 class="font-bold text-accent mb-3"><i class="bi bi-arrow-repeat mr-2 text-accent"></i>Diferensiasi Pembelajaran</h3>
                <p class="text-sm text-gray-700">Pembelajaran disesuaikan dengan kecepatan belajar dan gaya belajar setiap individu siswa.</p>
            </div>
        </div>
    </div>
</section>

<!-- How We Teach -->
<section class="bg-background py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-primary text-center mb-12">Bagaimana Kami Mengajar</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="mb-3"><i class="bi bi-people text-2xl text-accent"></i></div>
                <h3 class="font-bold text-primary mb-2">Kolaboratif</h3>
                <p class="text-gray-600 text-sm">Kerja kelompok dan diskusi untuk membangun pemahaman bersama</p>
            </div>
            <div class="text-center">
                <div class="mb-3"><i class="bi bi-search text-2xl text-accent"></i></div>
                <h3 class="font-bold text-primary mb-2">Inquisitive</h3>
                <p class="text-gray-600 text-sm">Mendorong siswa bertanya, mengeksplorasi, dan menemukan jawaban sendiri</p>
            </div>
            <div class="text-center">
                <div class="mb-3"><i class="bi bi-leaf text-2xl text-accent"></i></div>
                <h3 class="font-bold text-primary mb-2">Berkembang</h3>
                <p class="text-gray-600 text-sm">Pembelajaran difokuskan pada pertumbuhan dan perbaikan berkelanjutan</p>
            </div>
            <div class="text-center">
                <div class="mb-3"><i class="bi bi-laptop text-2xl text-accent"></i></div>
                <h3 class="font-bold text-primary mb-2">Teknologi</h3>
                <p class="text-gray-600 text-sm">Integrasi tools digital untuk pembelajaran yang lebih interaktif</p>
            </div>
        </div>
    </div>
</section>

</x-layouts.app-layout>
