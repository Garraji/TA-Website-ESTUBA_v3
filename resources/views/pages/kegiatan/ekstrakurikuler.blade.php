<x-layouts.app-layout>
@php
$title = 'Ekstrakurikuler - SDN 1 Banjaran';
@endphp

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Program Ekstrakurikuler</h1>
        <p class="text-lg text-secondary">Berbagai pilihan kegiatan untuk mengembangkan bakat dan minat</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16"
    x-data="{
        modalOpen: false,
        active: null,
        open(ekskul) {
            this.active = ekskul;
            this.modalOpen = true;
            document.body.style.overflow = 'hidden';
        },
        close() {
            this.modalOpen = false;
            this.active = null;
            document.body.style.overflow = '';
        }
    }"
    @keydown.escape.window="close()">

    <!-- Grid Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($extracurricularsArray as $ekskul)
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col">
                <!-- Header dengan icon -->
                <div class="bg-gradient-to-r from-primary to-secondary p-5 text-center">
                    <i class="{{ $ekskul['icon'] }} text-3xl text-white"></i>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <h3 class="font-bold text-primary text-lg mb-2">{{ $ekskul['name'] }}</h3>
                    <p class="text-sm text-gray-500 mb-4 flex-1">{{ $ekskul['description'] }}</p>
                    <div class="space-y-1.5 text-xs text-gray-600 mb-5 bg-gray-50 rounded-xl p-3">
                        <p><i class="bi bi-calendar3-event text-primary mr-2"></i>{{ $ekskul['day'] }}</p>
                        <p><i class="bi bi-person-workspace text-primary mr-2"></i>{{ $ekskul['instructor'] }}</p>
                    </div>
                    <button
                        @click="open({{ json_encode($ekskul) }})"
                        class="w-full bg-accent hover:bg-yellow-500 text-primary font-bold px-4 py-2.5 rounded-xl transition-all duration-200 hover:shadow-md active:scale-95 text-sm">
                        <i class="bi bi-info-circle mr-2"></i>Pelajari Lebih Lanjut
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- ============ MODAL DETAIL ============ -->
    <div x-show="modalOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm flex items-center justify-center p-4"
         @click.self="close()">

        <div x-show="modalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">

            <template x-if="active">
                <div>
                    <!-- Header Modal -->
                    <div class="bg-gradient-to-r from-primary to-secondary p-8 text-center relative">
                        <button @click="close()"
                                class="absolute top-3 right-3 text-white/70 hover:text-white text-xl w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/20 transition">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        <div class="mb-3"><i :class="active.icon + ' text-3xl text-primary'"></i></div>
                        <h2 class="text-2xl font-bold text-white" x-text="active.name"></h2>
                    </div>

                    <!-- Body Modal -->
                    <div class="p-6">
                        <!-- Deskripsi -->
                        <p class="text-gray-600 text-sm leading-relaxed mb-5" x-text="active.description"></p>

                        <!-- Info detail -->
                        <div class="space-y-3 bg-gray-50 rounded-xl p-4 mb-5">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-calendar3-event text-primary text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide">Jadwal Latihan</p>
                                    <p class="text-sm font-semibold text-gray-700" x-text="active.day"></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-person-workspace text-primary text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide">Pembimbing</p>
                                    <p class="text-sm font-semibold text-gray-700" x-text="active.instructor"></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-people text-primary text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide">Terbuka untuk</p>
                                    <p class="text-sm font-semibold text-gray-700">Kelas 1 – 6 (semua siswa)</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-tag text-primary text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide">Biaya</p>
                                    <p class="text-sm font-semibold text-green-600">Gratis (fasilitas sekolah)</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol aksi -->
                        <div class="flex gap-3">
                            <a href="{{ route('kontak') }}"
                               class="flex-1 bg-primary hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-sm text-center transition">
                                <i class="bi bi-envelope mr-2"></i>Daftar Sekarang
                            </a>
                            <button @click="close()"
                                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 rounded-xl text-sm transition">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

</section>

<!-- Ekstra Benefits -->
<section class="bg-background py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-primary text-center mb-12">Manfaat Ekstrakurikuler</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-3"><i class="bi bi-star-fill text-2xl text-accent"></i></div>
                <h3 class="font-bold text-primary mb-2">Pengembangan Bakat</h3>
                <p class="text-sm text-gray-600">Membantu siswa menemukan dan mengembangkan bakat alami mereka</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-3"><i class="bi bi-people text-2xl text-accent "></i></div>
                <h3 class="font-bold text-primary mb-2">Keterampilan Sosial</h3>
                <p class="text-sm text-gray-600">Meningkatkan kemampuan berinteraksi dan bekerja sama dengan teman</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-3"><i class="bi bi-activity text-2xl text-accent "></i></div>
                <h3 class="font-bold text-primary mb-2">Kepercayaan Diri</h3>
                <p class="text-sm text-gray-600">Membangun rasa percaya diri melalui prestasi dan pencapaian</p>
            </div>
        </div>
    </div>
</section>

</x-layouts.app-layout>
