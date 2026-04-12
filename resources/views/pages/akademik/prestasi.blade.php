<x-layouts.app-layout>

<x-page-hero
    title="Prestasi SDN 1 Banjaran"
    subtitle="Pencapaian gemilang yang membanggakan siswa, orang tua, dan masyarakat."
    eyebrow="Program Akademik"
    icon="bi bi-trophy-fill"
/>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 page-surface py-16">
    <div x-data="{
        achievements: {{ json_encode($achievementsArray) }},
        monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
        monthLabel(month) {
            const idx = Number(month) - 1;
            return (idx >= 0 && idx < this.monthNames.length) ? this.monthNames[idx] : '-';
        },
        get filteredAchievements() {
            return this.achievements.sort((a, b) => {
                if (a.year !== b.year) return b.year - a.year;
                return (b.month || 0) - (a.month || 0);
            });
        }
    }">
        <!-- Achievements Timeline -->
        <div class="space-y-5 md:space-y-6">
            <template x-for="(achievement, index) in filteredAchievements" :key="index">
                <div class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-[0_18px_42px_-28px_rgba(17,42,89,0.6)] hover:shadow-[0_24px_50px_-26px_rgba(12,38,84,0.75)] transition-all duration-300" x-show="true" x-transition>
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-secondary via-accent to-primary"></div>
                    <div class="grid grid-cols-1 md:grid-cols-[220px_1fr]">
                        <div class="relative h-44 md:h-full overflow-hidden bg-gradient-to-br from-primary to-secondary">
                            <template x-if="achievement.photo">
                                <img :src="achievement.photo" :alt="achievement.title" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" decoding="async">
                            </template>
                            <template x-if="!achievement.photo">
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-primary to-secondary text-white/90">
                                    <div class="text-center">
                                        <i class="bi bi-trophy-fill text-4xl"></i>
                                        <p class="mt-2 text-xs font-semibold uppercase tracking-[0.15em]">Prestasi Siswa</p>
                                    </div>
                                </div>
                            </template>

                            <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-black/10 to-transparent"></div>
                            <div class="absolute left-3 top-3">
                                <span class="inline-flex rounded-full bg-accent px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-primary" x-text="achievement.category"></span>
                            </div>
                            <div class="absolute bottom-3 left-3 rounded-lg bg-white/20 px-3 py-2 text-white backdrop-blur-sm border border-white/25">
                                <p class="text-lg font-extrabold leading-none" x-text="achievement.year"></p>
                                <p class="text-[11px] leading-tight text-white/90" x-text="monthLabel(achievement.month)"></p>
                            </div>
                        </div>

                        <div class="p-5 md:p-6">
                            <div class="mb-3 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">
                                    <i class="bi bi-geo-alt-fill text-accent"></i>
                                    <span x-text="achievement.level"></span>
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full bg-secondary/10 px-3 py-1 text-xs font-semibold text-secondary">
                                    <i class="bi bi-calendar2-week"></i>
                                    <span x-text="achievement.date"></span>
                                </span>
                            </div>
                            <h3 class="text-lg md:text-2xl font-bold text-primary mb-2 leading-snug" x-text="achievement.title"></h3>
                            <p class="text-sm md:text-base text-gray-600 leading-relaxed" x-text="achievement.description"></p>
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
