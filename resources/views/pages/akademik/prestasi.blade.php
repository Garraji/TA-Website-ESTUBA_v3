<x-layouts.app-layout>
@php
$title = 'Prestasi - SDN 1 Banjaran';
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
        achievements: {{ json_encode($achievementsArray) }},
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
