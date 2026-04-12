<x-layouts.app-layout>

<x-page-hero
    title="Kurikulum SDN 1 Banjaran"
    subtitle="Pendekatan pembelajaran holistik, adaptif, dan inovatif untuk setiap peserta didik."
    eyebrow="Program Akademik"
    icon="bi bi-journal-richtext"
/>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 page-surface py-16">
    <!-- Kurikulum Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
        <div class="lg:col-span-2">
            <h2 class="text-3xl font-bold text-primary mb-4">Pendekatan Kurikulum</h2>
            <p class="text-gray-700 leading-relaxed mb-4">
                Kurikulum Merdeka menekankan pembelajaran yang berpusat pada peserta didik (student-centered learning), dengan fokus pada pengembangan kompetensi, karakter, dan minat bakat siswa. Pendekatan ini memberi fleksibilitas bagi guru untuk menyesuaikan metode dan materi pembelajaran sesuai kebutuhan siswa, serta mendorong pembelajaran berbasis proyek (project-based learning) dan penguatan Profil Pelajar Pancasila.
            </p>
            <p class="text-gray-700 leading-relaxed mb-4">
                Keunggulan / ciri khas kurikulum:
            </p>
            <ul class="space-y-2 text-gray-700 mb-4">
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Lebih fleksibel dan adaptif terhadap kebutuhan siswa</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Fokus pada materi esensial (tidak terlalu padat)</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Mendorong pembelajaran berbasis proyek (Projek Penguatan Profil Pelajar Pancasila / P5)</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Menekankan pengembangan karakter dan soft skills</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Memberikan kebebasan bagi guru dalam merancang pembelajaran</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-check text-accent mt-1"></i>
                    <span>Mendukung pembelajaran diferensiasi sesuai kemampuan siswa</span>
                </li>
            </ul>
        </div>

        <!-- Curriculum Summary Card -->
        <div class="card-blue-gradient rounded-lg p-6 self-start">
            <h3 class="font-bold text-lg">Dokumen struktur kurikulum resmi</h3>
            <ul class="mt-4 space-y-3 text-sm text-gray-100 leading-relaxed">
                <li class="flex items-start space-x-3">
                    <i class="bi bi-file-earmark-text text-accent mt-0.5"></i>
                    <span>Panduan Pembelajaran dan Asesmen Kurikulum Merdeka dari Kemendikbudristek</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-file-earmark-text text-accent mt-0.5"></i>
                    <span>Keputusan Kepala BSKAP Kemendikbudristek No. 046/H/KR/2022 (tentang Capaian Pembelajaran)</span>
                </li>
                <li class="flex items-start space-x-3">
                    <i class="bi bi-file-earmark-text text-accent mt-0.5"></i>
                    <span>Struktur kurikulum pada platform Merdeka Mengajar (PMM) atau situs resmi Kemendikbud</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Subject List -->
    <h2 class="text-3xl font-bold text-primary mb-8">Mata Pelajaran Inti</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($subjects as $subject)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex items-start space-x-4">
                    <div><i class="{{ $subject->icon }} text-2xl text-accent"></i></div>
                    <div class="flex-1">
                        <h3 class="font-bold text-primary text-lg mb-2">{{ $subject->name }}</h3>
                        <p class="text-sm text-gray-600 mb-3">{{ $subject->description }}</p>
                        <div class="flex items-center justify-between text-xs text-secondary font-semibold">
                            <span><i class="bi bi-book mr-1"></i>Kelas {{ $subject->grade }}</span>
                            <span>⏰ {{ $subject->hours_per_week }} jam/minggu</span>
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
