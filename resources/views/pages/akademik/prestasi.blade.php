<x-layouts.app-layout>

<x-page-hero
    title="Prestasi SDN 1 Banjaran"
    subtitle="Pencapaian gemilang yang membanggakan siswa, orang tua, dan masyarakat."
    eyebrow="Program Akademik"
    icon="bi bi-trophy-fill"
/>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <div x-data="{
        achievements: {{ json_encode($achievementsArray) }},
        get filteredAchievements() {
            return this.achievements.sort((a, b) => {
                if (a.year !== b.year) return b.year - a.year;
                return b.month - a.month;
            });
        }
    }">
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
                    <p class="text-gray-500 text-lg">Tidak ada data prestasi.</p>
                </div>
            </template>
        </div>
    </div>
</section>

<!-- Pembinaan Prestasi -->
<section class="bg-background py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-primary text-center mb-2">Pembinaan Prestasi</h2>
        <p class="text-center text-gray-600 mb-10">Kami mendampingi siswa agar berani mencoba, belajar, dan berkembang melalui berbagai kegiatan.</p>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-xl font-bold text-primary mb-4"><i class="bi bi-diagram-3-fill text-accent mr-2"></i>Yang Kami Lakukan</h3>
                <ul class="space-y-3 text-sm text-gray-700">
                    <li class="flex items-start gap-2"><i class="bi bi-check-circle-fill text-accent mt-0.5"></i><span>Mengajak siswa ikut kegiatan sesuai minat dan bakat.</span></li>
                    <li class="flex items-start gap-2"><i class="bi bi-check-circle-fill text-accent mt-0.5"></i><span>Latihan rutin bersama guru pembimbing.</span></li>
                    <li class="flex items-start gap-2"><i class="bi bi-check-circle-fill text-accent mt-0.5"></i><span>Memberi motivasi agar siswa percaya diri dan semangat belajar.</span></li>
                </ul>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-xl font-bold text-primary mb-4"><i class="bi bi-people-fill text-accent mr-2"></i>Dukungan Bersama</h3>
                <p class="text-sm text-gray-700 leading-relaxed mb-4">
                    Prestasi anak akan lebih baik jika sekolah dan orang tua saling bekerja sama. Kami terus berkomunikasi agar perkembangan siswa bisa dipantau bersama.
                </p>
                <div class="rounded-xl bg-primary/5 border border-primary/10 p-4">
                    <p class="text-sm text-primary font-semibold mb-2">Komitmen Kami</p>
                    <p class="text-sm text-gray-700 leading-relaxed">Memberikan kesempatan yang sama bagi setiap siswa untuk berkembang dan meraih prestasi terbaiknya.</p>
                </div>
            </div>
        </div>
    </div>
</section>

</x-layouts.app-layout>
