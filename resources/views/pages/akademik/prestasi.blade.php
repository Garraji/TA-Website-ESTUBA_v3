<x-layouts.app-layout>
@php
$title = 'Prestasi - SDN 1 Banjaran';

$achievements = [
    ['year' => 2024, 'month' => 11, 'title' => 'Juara 1 Lomba Cerdas Cermat Tingkat Nasional', 'category' => 'Akademik', 'level' => 'Nasional', 'description' => 'Tim SDN 1 Banjaran meraih juara pertama dalam kompetisi cerdas cermat se-Indonesia dengan mempertahankan posisi di lima besar dari ribuan sekolah peserta. Prestasi ini membuktikan kualitas akademik dan dedikasi siswa-siswi kami dalam belajar.'],
    ['year' => 2024, 'month' => 10, 'title' => 'Juara 1 Futsal Cabang Dinas Pendidikan', 'category' => 'Olahraga', 'level' => 'Kota', 'description' => 'Tim futsal anak laki-laki SDN 1 Banjaran berhasil mempertahankan gelar juara dalam turnamen futsal tingkat kota dengan performa yang sangat mengesankan di setiap pertandingan.'],
    ['year' => 2024, 'month' => 9, 'title' => 'Juara 2 Karnaval Seni Rupa se-Jawa Barat', 'category' => 'Seni', 'level' => 'Provinsi', 'description' => 'Karya-karya seni rupa siswa SDN 1 Banjaran menempati urutan kedua dalam festival seni rupa tingkat provinsi, menunjukkan kreativitas dan bakat seni yang luar biasa.'],
    ['year' => 2024, 'month' => 8, 'title' => 'Adiwiyata Sekolah (Program Lingkungan)', 'category' => 'Lingkungan', 'level' => 'Nasional', 'description' => 'SDN 1 Banjaran memperoleh sertifikasi Adiwiyata nasional karena komitmen dalam pelestarian lingkungan dan pembangunan berkelanjutan, dengan program ramah lingkungan yang komprehensif.'],
    ['year' => 2024, 'month' => 6, 'title' => 'Juara Hafidz Quran Cabang Dinas', 'category' => 'Agama', 'level' => 'Kota', 'description' => 'Program Tahfidz Quran SDN 1 Banjaran mencapai prestasi gemilang dengan siswa meraih juara dalam kompetisi hafalan Quran tingkat kota yang diprakarsai oleh Cabang Dinas Pendidikan.'],
    ['year' => 2024, 'month' => 5, 'title' => 'Juara Umum Pekan Olahraga Sekolah', 'category' => 'Olahraga', 'level' => 'Kota', 'description' => 'SDN 1 Banjaran meraih predikat juara umum dalam pekan olahraga pelajar tingkat kota dengan perolehan medali emas di berbagai cabang olahraga dari atletik hingga bola voli.'],
    ['year' => 2024, 'month' => 4, 'title' => 'Juara Robot Kreatif Tingkat Nasional', 'category' => 'Teknologi', 'level' => 'Nasional', 'description' => 'Tim robotika SDN 1 Banjaran meraih juara dalam kompetisi robot kreatif nasional yang menampilkan inovasi teknologi anak-anak dalam merancang dan memprogram robot cerdas.'],
    ['year' => 2023, 'month' => 11, 'title' => 'Sekolah Berprestasi Cabang Dinas Pendidikan', 'category' => 'Penghargaan Umum', 'level' => 'Kota', 'description' => 'SDN 1 Banjaran menerima penghargaan sebagai sekolah berprestasi dengan memberikan kontribusi terbaik dalam dunia pendidikan dasar dan pembangunan masyarakat.'],
];

$categories = ['Semua', 'Akademik', 'Olahraga', 'Seni', 'Agama', 'Lingkungan', 'Teknologi', 'Penghargaan Umum'];
$years = ['Semua', 2024, 2023, 2022];
@endphp

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Prestasi SDN 1 Banjaran</h1>
        <p class="text-lg text-secondary">Pencapaian gemilang yang membanggakan siswa, orang tua, dan masyarakat</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <div x-data="{
        selectedCategory: 'Semua',
        selectedYear: 'Semua',
        achievements: {{ json_encode($achievements) }},
        get filteredAchievements() {
            return this.achievements.filter(a => {
                const categoryMatch = this.selectedCategory === 'Semua' || a.category === this.selectedCategory;
                const yearMatch = this.selectedYear === 'Semua' || a.year == this.selectedYear;
                return categoryMatch && yearMatch;
            }).sort((a, b) => {
                if (a.year !== b.year) return b.year - a.year;
                return b.month - a.month;
            });
        }
    }">
        <!-- Filters -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <div>
                <label class="font-bold text-primary mb-2 block">Filter Kategori:</label>
                <div class="flex flex-wrap gap-2">
                    <template x-for="category in {{ json_encode($categories) }}" :key="category">
                        <button @click="selectedCategory = category"
                                :class="selectedCategory === category ? 'bg-primary text-white' : 'bg-white text-primary border-2 border-primary'"
                                class="px-3 py-1 rounded-lg font-semibold transition text-sm">
                            <span x-text="category"></span>
                        </button>
                    </template>
                </div>
            </div>
            <div>
                <label class="font-bold text-primary mb-2 block">Filter Tahun:</label>
                <div class="flex flex-wrap gap-2">
                    <template x-for="year in {{ json_encode($years) }}" :key="year">
                        <button @click="selectedYear = year"
                                :class="selectedYear === year ? 'bg-primary text-white' : 'bg-white text-primary border-2 border-primary'"
                                class="px-3 py-1 rounded-lg font-semibold transition text-sm">
                            <span x-text="year === 'Semua' ? 'Semua' : year"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Achievements Timeline -->
        <div class="space-y-6">
            <template x-for="(achievement, index) in filteredAchievements" :key="index">
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition" x-show="true" x-transition>
                    <div class="flex flex-col md:flex-row">
                        <!-- Date/Badge -->
                        <div class="bg-gradient-to-br from-primary to-secondary text-white p-6 md:w-48 flex flex-col items-center justify-center">
                            <p class="text-3xl font-bold" x-text="achievement.year"></p>
                            <p class="text-sm text-gray-200">
                                <span x-text="new Date(achievement.year, achievement.month-1).toLocaleDateString('id-ID', {month: 'long'})"></span>
                            </p>
                            <div class="mt-3 text-center">
                                <span class="bg-accent text-primary text-xs font-bold px-3 py-1 rounded-full" x-text="achievement.category"></span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex-1">
                            <h3 class="text-xl font-bold text-primary mb-2" x-text="achievement.title"></h3>
                            <p class="text-sm text-secondary font-semibold mb-3"><i class="bi bi-geo-alt mr-1 text-accent"></i>Tingkat: <span x-text="achievement.level"></span></p>
                            <p class="text-gray-600 leading-relaxed" x-text="achievement.description"></p>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Empty State -->
            <template x-if="filteredAchievements.length === 0">
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">Tidak ada prestasi yang sesuai dengan filter</p>
                </div>
            </template>
        </div>
    </div>
</section>

<!-- Achievement Summary -->
<section class="bg-background py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-primary text-center mb-12">Ringkasan Prestasi</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="text-4xl font-bold text-primary mb-2">120+</div>
                <p class="text-gray-600 font-semibold">Total Prestasi Diraih</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="text-4xl font-bold text-accent mb-2">25+</div>
                <p class="text-gray-600 font-semibold">Tingkat Nasional</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="text-4xl font-bold text-secondary mb-2">45+</div>
                <p class="text-gray-600 font-semibold">Tingkat Provinsi</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="text-4xl font-bold text-primary mb-2">50+</div>
                <p class="text-gray-600 font-semibold">Tingkat Kota</p>
            </div>
        </div>
    </div>
</section>

<!-- Areas of Excellence -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-primary text-center mb-12">Area Keunggulan Kami</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-blue-50 rounded-lg p-6 text-center">
            <div class="mb-3"><i class="bi bi-book-half text-2xl text-accent"></i></div>
            <h3 class="font-bold text-primary mb-2">Akademik</h3>
            <p class="text-sm text-gray-600">Lomba cerdas cermat, olimpiade sains, dan kompetisi akademik lainnya</p>
        </div>
        <div class="bg-orange-50 rounded-lg p-6 text-center">
            <div class="mb-3"><i class="bi bi-lightning-charge text-2xl text-accent"></i></div>
            <h3 class="font-bold text-primary mb-2">Olahraga</h3>
            <p class="text-sm text-gray-600">Futsal, bola voli, atletik, dan berbagai cabang olahraga lainnya</p>
        </div>
        <div class="bg-pink-50 rounded-lg p-6 text-center">
            <div class="mb-3"><i class="bi bi-palette text-2xl text-accent"></i></div>
            <h3 class="font-bold text-primary mb-2">Seni & Budaya</h3>
            <p class="text-sm text-gray-600">Seni rupa, tari tradisional, musik, dan karnaval seni</p>
        </div>
        <div class="bg-teal-50 rounded-lg p-6 text-center">
            <div class="mb-3"><i class="bi bi-cpu text-2xl text-accent"></i></div>
            <h3 class="font-bold text-primary mb-2">Teknologi</h3>
            <p class="text-sm text-gray-600">Robotika, coding, dan inovasi teknologi pendidikan</p>
        </div>
    </div>
</section>

</x-layouts.app-layout>
