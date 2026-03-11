<x-layouts.app-layout>

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Kepala Sekolah</h1>
        <p class="text-lg text-secondary">Pemimpin yang berdedikasi untuk kemajuan SDN 1 Banjaran</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                @php
                    $ppRaw = $principal['principal_photo'] ?? '';
                    $ppUrl = $ppRaw
                        ? (str_starts_with($ppRaw, 'http') ? $ppRaw : asset('storage/' . $ppRaw))
                        : null;
                @endphp
                <div class="relative overflow-hidden" style="aspect-ratio: 3/4;">
                    @if($ppUrl)
                        <img src="{{ $ppUrl }}"
                             alt="{{ $principal['principal_name'] ?? 'Kepala Sekolah' }}"
                             class="w-full h-full object-cover object-top">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-7xl font-bold">
                            {{ strtoupper(substr($principal['principal_name'] ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-primary/90 via-primary/50 to-transparent px-5 py-5">
                        <p class="text-white font-bold text-base leading-tight">{{ $principal['principal_name'] ?? 'Kepala Sekolah' }}</p>
                        <p class="text-blue-200 text-sm mt-0.5">{{ $principal['principal_title'] ?? '' }}</p>
                    </div>
                </div>
                <div class="p-5 text-sm text-gray-600 space-y-2 border-t border-gray-100">
                    @if(!empty($principal['principal_since']))
                    <p class="flex items-center gap-2"><i class="bi bi-calendar-check text-primary"></i> <span><strong>Sejak:</strong> {{ $principal['principal_since'] }}</span></p>
                    @endif
                </div>
            </div>

            <!-- Quick Info -->
            <div class="bg-primary text-white rounded-lg p-6 mt-6">
                <h3 class="font-bold text-lg mb-4">Kontak</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-envelope-fill"></i>
                        <span>kepala@sdn1banjaran.id</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-telephone-fill"></i>
                        <span>(022) 5947-1234 ext. 101</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-clock-fill"></i>
                        <span>Senin-Jumat 08:00-14:00</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Biography -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Profil Singkat -->
            <div>
                <h2 class="text-3xl font-bold text-primary mb-4">Profil Singkat</h2>
                <p class="text-gray-700 leading-relaxed">
                    {{ $principal['principal_bio'] ?? '' }}
                </p>
            </div>

            <!-- Sambutan Kepala Sekolah -->
            @if(!empty($principal['principal_greeting']))
            <div>
                <h2 class="text-2xl font-bold text-primary mb-4">Sambutan Kepala Sekolah</h2>
                <blockquote class="border-l-4 border-accent pl-5 py-2 bg-yellow-50 rounded-r-xl">
                    <p class="text-gray-700 leading-relaxed italic whitespace-pre-line">{{ $principal['principal_greeting'] }}</p>
                </blockquote>
            </div>
            @endif

            <!-- Riwayat Pendidikan -->
            <div>
                <h2 class="text-2xl font-bold text-primary mb-4">Riwayat Pendidikan</h2>
                <div class="space-y-4">
                    @forelse($education as $edu)
                    <div class="border-l-4 border-accent p-4">
                        <p class="font-bold text-primary">{{ $edu['degree'] }}</p>
                        <p class="text-sm text-gray-600">{{ $edu['institution'] }} | {{ $edu['year'] }}</p>
                    </div>
                    @empty
                    <p class="text-gray-500 text-sm italic">Data belum tersedia.</p>
                    @endforelse
                </div>
            </div>

            <!-- Pengalaman Kerja -->
            <div>
                <h2 class="text-2xl font-bold text-primary mb-4">Pengalaman Kerja</h2>
                <div class="space-y-4">
                    @forelse($career as $job)
                    <div class="border-l-4 border-primary p-4 bg-background rounded">
                        <p class="font-bold text-primary">{{ $job['position'] }}</p>
                        <p class="text-sm text-gray-600">{{ $job['institution'] }} | {{ $job['year'] }}</p>
                    </div>
                    @empty
                    <p class="text-gray-500 text-sm italic">Data belum tersedia.</p>
                    @endforelse
                </div>
            </div>

            <!-- Prestasi & Penghargaan -->
            <div>
                <h2 class="text-2xl font-bold text-primary mb-4">Prestasi & Penghargaan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-yellow-50 border-l-4 border-accent p-4 rounded">
                        <p class="font-bold text-primary text-sm">2024</p>
                        <p class="text-sm text-gray-700">Kepala Sekolah Terbaik Tingkat Kota</p>
                    </div>
                    <div class="bg-yellow-50 border-l-4 border-accent p-4 rounded">
                        <p class="font-bold text-primary text-sm">2023</p>
                        <p class="text-sm text-gray-700">Penghargaan Inovasi Pendidikan Nasional</p>
                    </div>
                    <div class="bg-yellow-50 border-l-4 border-accent p-4 rounded">
                        <p class="font-bold text-primary text-sm">2022</p>
                        <p class="text-sm text-gray-700">Sekolah Adiwiyata Program Lingkungan</p>
                    </div>
                    <div class="bg-yellow-50 border-l-4 border-accent p-4 rounded">
                        <p class="font-bold text-primary text-sm">2021</p>
                        <p class="text-sm text-gray-700">Sertifikat Kepemimpinan Pendidikan Internasional</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

</x-layouts.app-layout>
