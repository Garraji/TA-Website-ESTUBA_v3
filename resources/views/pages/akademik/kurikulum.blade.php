<x-layouts.app-layout>

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Kurikulum SDN 1 Banjaran</h1>
        <p class="text-lg text-secondary">Implementasi Kurikulum Merdeka yang berpusat pada peserta didik</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <!-- Kurikulum Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
        <div class="lg:col-span-2">
            <h2 class="text-3xl font-bold text-primary mb-4">Pendekatan Kurikulum</h2>
            <p class="text-gray-700 leading-relaxed mb-4">
                Kurikulum Merdeka menekankan pembelajaran yang berpusat pada peserta didik (student-centered learning), dengan fokus pada pengembangan kompetensi, karakter, dan minat bakat siswa.
            </p>
            <p class="text-gray-700 leading-relaxed mb-4">
                Pendekatan ini memberi fleksibilitas bagi guru untuk menyesuaikan metode dan materi pembelajaran sesuai kebutuhan siswa, serta mendorong pembelajaran berbasis proyek (project-based learning) dan penguatan Profil Pelajar Pancasila.
            </p>
        </div>

        <!-- Dokumen Resmi -->
        <div class="bg-gradient-to-br from-primary to-secondary text-white rounded-lg p-8">
            <h3 class="font-bold text-lg mb-4">Dokumen Struktur Kurikulum Resmi</h3>
            <ul class="space-y-3 text-sm leading-relaxed">
                <li>Panduan Pembelajaran dan Asesmen Kurikulum Merdeka dari Kemendikbudristek.</li>
                <li>Keputusan Kepala BSKAP Kemendikbudristek No. 046/H/KR/2022 (tentang Capaian Pembelajaran).</li>
                <li>Struktur kurikulum pada platform Merdeka Mengajar (PMM) atau situs resmi Kemendikbud.</li>
            </ul>
        </div>
    </div>

    <!-- Keunggulan Kurikulum -->
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-primary mb-8">Keunggulan / Ciri Khas Kurikulum</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                <p class="text-gray-700 leading-relaxed">Lebih fleksibel dan adaptif terhadap kebutuhan siswa.</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                <p class="text-gray-700 leading-relaxed">Fokus pada materi esensial (tidak terlalu padat).</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                <p class="text-gray-700 leading-relaxed">Mendorong pembelajaran berbasis proyek (Projek Penguatan Profil Pelajar Pancasila / P5).</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                <p class="text-gray-700 leading-relaxed">Menekankan pengembangan karakter dan soft skills.</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                <p class="text-gray-700 leading-relaxed">Memberikan kebebasan bagi guru dalam merancang pembelajaran.</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                <p class="text-gray-700 leading-relaxed">Mendukung pembelajaran diferensiasi sesuai kemampuan siswa.</p>
            </div>
        </div>
    </div>

    <!-- Subject List -->
    <h2 class="text-3xl font-bold text-primary mb-8">Mata Pelajaran</h2>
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

</section>

</x-layouts.app-layout>
