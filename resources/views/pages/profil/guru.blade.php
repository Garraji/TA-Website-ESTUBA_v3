<x-layouts.app-layout>
@php
$title = 'Tenaga Pendidik - SDN 1 Banjaran';

$teachers = [
    ['name' => 'Ibu Siti Nurhaliza, S.Pd.', 'subject' => 'Bahasa Indonesia', 'education' => 'S1 Pendidikan Bahasa Indonesia', 'experience' => '12 tahun'],
    ['name' => 'Bapak Ade Prasetya, S.Pd.', 'subject' => 'Matematika', 'education' => 'S1 Pendidikan Matematika', 'experience' => '10 tahun'],
    ['name' => 'Ibu Ratna Wijaya, S.Pd.', 'subject' => 'IPA (Sains)', 'education' => 'S1 Pendidikan Sains', 'experience' => '8 tahun'],
    ['name' => 'Bapak Bambang Sutrisno, S.Pd.', 'subject' => 'IPS (Sosial)', 'education' => 'S1 Pendidikan IPS', 'experience' => '15 tahun'],
    ['name' => 'Ibu Dewi Lestari, S.Pd.', 'subject' => 'Bahasa Inggris', 'education' => 'S1 Pendidikan Bahasa Inggris', 'experience' => '9 tahun'],
    ['name' => 'Bapak Hendra Gunawan, S.Pd.', 'subject' => 'Pendidikan Jasmani', 'education' => 'S1 Pendidikan Jasmani', 'experience' => '11 tahun'],
    ['name' => 'Ibu Eva Kushandwini, S.Pd.', 'subject' => 'Seni Rupa', 'education' => 'S1 Pendidikan Seni Rupa', 'experience' => '7 tahun'],
    ['name' => 'Bapak Dede Rismanullah, S.Pd.', 'subject' => 'Pendidikan Agama Islam', 'education' => 'S1 Pendidikan Agama Islam', 'experience' => '13 tahun'],
    ['name' => 'Ibu Elly Widiastuti, S.Pd.', 'subject' => 'Kelas 1A', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '10 tahun'],
    ['name' => 'Bapak Rino Ferdiyanto, S.Pd.', 'subject' => 'Kelas 1B', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '8 tahun'],
    ['name' => 'Ibu Linda Suryani, S.Pd.', 'subject' => 'Kelas 2A', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '9 tahun'],
    ['name' => 'Bapak Sugeng Santoso, S.Pd.', 'subject' => 'Kelas 2B', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '6 tahun'],
    ['name' => 'Ibu Retno Wulandari, S.Pd.', 'subject' => 'Kelas 3A', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '11 tahun'],
    ['name' => 'Bapak Yusuf Hermawan, S.Pd.', 'subject' => 'Kelas 3B', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '7 tahun'],
    ['name' => 'Ibu Maya Pratiwi, S.Pd.', 'subject' => 'Kelas 4A', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '10 tahun'],
    ['name' => 'Bapak Arif Gunayanto, S.Pd.', 'subject' => 'Kelas 4B', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '8 tahun'],
    ['name' => 'Ibu Cheryl Simanjuntak, S.Pd.', 'subject' => 'Kelas 5A', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '9 tahun'],
    ['name' => 'Bapak Farhan Azhari, S.Pd.', 'subject' => 'Kelas 5B', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '6 tahun'],
    ['name' => 'Ibu Putri Handayani, S.Pd.', 'subject' => 'Kelas 6A', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '12 tahun'],
    ['name' => 'Bapak Irwan Suryanto, S.Pd.', 'subject' => 'Kelas 6B', 'education' => 'S1 Pendidikan Guru Kelas', 'experience' => '10 tahun'],
];

$subjects = ['Semua'];
foreach ($teachers as $teacher) {
    $subj = $teacher['subject'];
    if (!in_array($subj, $subjects)) {
        $subjects[] = $subj;
    }
}
@endphp

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Tim Tenaga Pendidik</h1>
        <p class="text-lg text-secondary">Profesional berpengalaman dan berdedikasi untuk pendidikan berkualitas</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <!-- Filter -->
    <div x-data="{
        selectedSubject: 'Semua',
        teachers: {{ json_encode($teachers) }},
        get filteredTeachers() {
            if (this.selectedSubject === 'Semua') return this.teachers;
            return this.teachers.filter(t => t.subject === this.selectedSubject);
        }
    }">
        <!-- Subject Filter -->
        <div class="mb-10 flex flex-wrap gap-2">
            <button @click="selectedSubject = 'Semua'" 
                    :class="selectedSubject === 'Semua' ? 'bg-primary text-white' : 'bg-white text-primary border-2 border-primary'"
                    class="px-4 py-2 rounded-lg font-semibold transition text-sm">
                Semua
            </button>
            @foreach(array_slice(array_unique(array_column($teachers, 'subject')), 0, 10) as $subject)
                <button @click="selectedSubject = '{{ $subject }}'" 
                        :class="selectedSubject === '{{ $subject }}' ? 'bg-primary text-white' : 'bg-white text-primary border-2 border-primary'"
                        class="px-4 py-2 rounded-lg font-semibold transition text-sm">
                    {{ $subject }}
                </button>
            @endforeach
        </div>

        <!-- Teachers Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5">
            <template x-for="(teacher, index) in filteredTeachers" :key="teacher.name">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col"
                     x-show="true"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0">

                    <!-- Foto Portrait -->
                    <div class="relative">
                        <!-- Badge Status -->
                        <span class="absolute top-2 right-2 z-10 bg-green-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow">
                            Aktif
                        </span>
                        <!-- Background header biru -->
                        <div class="bg-gradient-to-b from-blue-100 to-blue-50 pt-4 pb-0">
                            <!-- Foto persegi panjang vertikal -->
                            <div class="mx-4 overflow-hidden rounded-xl shadow-md" style="aspect-ratio: 3/4;">
                                <img :src="'https://picsum.photos/300/400?random=' + (index + 1)"
                                     :alt="teacher.name"
                                     class="w-full h-full object-cover object-top">
                            </div>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="p-4 flex flex-col flex-1 text-center">
                        <h3 class="font-bold text-gray-800 text-sm leading-tight mb-1" x-text="teacher.name"></h3>
                        <p class="text-primary text-xs font-semibold mb-1" x-text="teacher.subject"></p>
                        <p class="text-gray-400 text-xs mb-3" x-text="teacher.experience + ' pengalaman'"></p>
                        <div class="mt-auto"></div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>

<!-- Teacher Quality Highlights -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-primary text-center mb-12">Komitmen Kami Terhadap Kualitas Pendidik</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-3"><i class="bi bi-mortarboard text-2xl text-accent "></i></div>
            <h3 class="font-bold text-primary text-lg mb-2">Pendidikan Berkelanjutan</h3>
            <p class="text-gray-600 text-sm">Semua guru secara rutin mengikuti pelatihan dan workshop untuk meningkatkan kompetensi pedagogis dan profesional mereka.</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-3"><i class="bi bi-trophy text-2xl text-accent"></i></div>
            <h3 class="font-bold text-primary text-lg mb-2">Evaluasi Berkelanjutan</h3>
            <p class="text-gray-600 text-sm">Kinerja guru dievaluasi secara berkala dengan sistem yang adil dan transparan untuk memastikan kualitas mengajar.</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-3"><i class="bi bi-people text-2xl text-accent "></i></div>
            <h3 class="font-bold text-primary text-lg mb-2">Kolaborasi Tim</h3>
            <p class="text-gray-600 text-sm">Guru bekerja sama dalam tim untuk berbagi pengalaman, ide-ide inovatif, dan best practices dalam pembelajaran.</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-3"><i class="bi bi-lightbulb text-2xl text-accent"></i></div>
            <h3 class="font-bold text-primary text-lg mb-2">Inovasi Pembelajaran</h3>
            <p class="text-gray-600 text-sm">Guru diberdayakan untuk mengembangkan metode pembelajaran inovatif yang sesuai dengan kebutuhan siswa modern.</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-3"><i class="bi bi-heart text-2xl text-accent "></i></div>
            <h3 class="font-bold text-primary text-lg mb-2">Dedikasi Tinggi</h3>
            <p class="text-gray-600 text-sm">Setiap guru menunjukkan dedikasi yang tinggi untuk kesuksesan siswa di luar jam mengajar resmi.</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-3"><i class="bi bi-globe-asia-australia text-2xl text-accent "></i></div>
            <h3 class="font-bold text-primary text-lg mb-2">Global Perspective</h3>
            <p class="text-gray-600 text-sm">Guru mengintegrasikan perspektif global dalam pembelajaran untuk mempersiapkan siswa menghadapi dunia yang kompleks.</p>
        </div>
    </div>
</section>

</x-layouts.app-layout>
