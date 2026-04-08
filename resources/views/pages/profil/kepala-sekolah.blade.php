<x-layouts.app-layout>

@php
    $ppRaw = $principal['principal_photo'] ?? '';
    $ppUrl = $ppRaw
        ? (str_starts_with($ppRaw, 'http') ? $ppRaw : asset('storage/' . $ppRaw))
        : null;
@endphp

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Kepala Sekolah</h1>
        <p class="text-lg text-secondary">Profil resmi pimpinan SD Negeri 1 Banjaran</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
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
                        @if(!empty($principal['principal_position']))
                        <p class="text-blue-200 text-sm mt-0.5">{{ $principal['principal_position'] }}</p>
                        @endif
                    </div>
                </div>

                <div class="p-5 border-t border-gray-100">
                    <dl class="space-y-3 text-sm text-gray-700">
                        @if(!empty($principal['principal_nip']))
                        <div>
                            <dt class="font-semibold text-primary">NIP</dt>
                            <dd>{{ $principal['principal_nip'] }}</dd>
                        </div>
                        @endif

                        @if(!empty($principal['principal_since']))
                        <div>
                            <dt class="font-semibold text-primary">Menjabat Sejak</dt>
                            <dd>{{ $principal['principal_since'] }}</dd>
                        </div>
                        @endif

                        @if(!empty($principal['principal_phone']))
                        <div>
                            <dt class="font-semibold text-primary">Nomor Telepon / HP</dt>
                            <dd>{{ $principal['principal_phone'] }}</dd>
                        </div>
                        @endif

                        @if(!empty($principal['principal_email']))
                        <div>
                            <dt class="font-semibold text-primary">Email Kepala Sekolah</dt>
                            <dd class="break-all">{{ $principal['principal_email'] }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <!-- Main Narrative -->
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
                <div class="space-y-3">
                    @forelse($education as $row)
                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                        <p class="font-semibold text-primary">{{ $row['degree'] ?? '-' }}</p>
                        <p class="text-sm text-gray-700">{{ $row['institution'] ?? '-' }}</p>
                        @if(!empty($row['year']))
                        <p class="text-xs text-gray-500 mt-1">{{ $row['year'] }}</p>
                        @endif
                    </div>
                    @empty
                    <p class="text-sm text-gray-500 italic">Data riwayat pendidikan belum tersedia.</p>
                    @endforelse
                </div>
            </div>

            <!-- Riwayat Karir / Jabatan Sebelumnya -->
            <div>
                <h2 class="text-2xl font-bold text-primary mb-4">Riwayat Karir / Jabatan Sebelumnya</h2>
                <div class="space-y-3">
                    @forelse($career as $row)
                    <div class="bg-background rounded-lg border border-gray-200 p-4">
                        <p class="font-semibold text-primary">{{ $row['position'] ?? '-' }}</p>
                        <p class="text-sm text-gray-700">{{ $row['institution'] ?? '-' }}</p>
                        @if(!empty($row['year']))
                        <p class="text-xs text-gray-500 mt-1">{{ $row['year'] }}</p>
                        @endif
                    </div>
                    @empty
                    <p class="text-sm text-gray-500 italic">Data riwayat karir belum tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

</x-layouts.app-layout>
