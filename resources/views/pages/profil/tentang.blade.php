<x-layouts.app-layout>

<!-- Hero Section -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">Tentang SDN 1 Banjaran</h1>
        <p class="text-lg text-secondary">Mengenal lebih dekat sejarah dan profil sekolah kami</p>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Sejarah Singkat -->
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-primary mb-4">Sejarah Singkat</h2>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    SD Negeri 1 Banjaran merupakan salah satu sekolah dasar negeri yang berada di wilayah Kecamatan Bangsri, Kabupaten Jepara. SDN 1 Banjaran didirikan pada 1 April 1985 dengan SK Pendirian No. 421.2/0020/VI/95.
                </p>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    Lokasi sekolah berada di jalan utama Banjaran-Srikandang, tepatnya di RT 02 RW 08 Dukuh Nglembah, Desa Banjaran. Posisi ini cukup strategis sehingga mudah dijangkau oleh peserta didik dan masyarakat sekitar.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    SDN 1 Banjaran telah terakreditasi A dengan Nomor SK Akreditasi 1347/BAN-SM/SK/2021 pada tanggal 8 Desember 2021. Capaian ini menjadi bukti komitmen sekolah dalam menjaga mutu layanan pendidikan secara berkelanjutan.
                </p>
            </div>

            <!-- Identitas Sekolah -->
            <div class="bg-background p-8 rounded-lg mb-10">
                <h2 class="text-3xl font-bold text-primary mb-6">Identitas Sekolah</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">NPSN</p>
                        <p class="text-lg font-bold text-primary">{{ $school['school_npsn'] ?? '20209150' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">Status Sekolah</p>
                        <p class="text-lg font-bold text-primary">Negeri</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">Akreditasi</p>
                        <p class="text-lg font-bold text-accent">{{ $school['school_accreditation'] ?? 'A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">Kepala Sekolah</p>
                        <p class="text-lg font-bold text-primary">{{ $principalName }}</p>
                    </div>
                </div>
            </div>

            <!-- Nilai-Nilai Inti -->
            <div>
                <h2 class="text-3xl font-bold text-primary mb-6">Nilai-Nilai Inti</h2>
                <p class="text-gray-700 mb-6 leading-relaxed">{{ $valuesIntro }}</p>
                @php
                    $featuredValue = $values[0] ?? null;
                    $otherValues = array_slice($values, 1);
                @endphp

                @if($featuredValue)
                <article class="bg-primary text-white rounded-lg p-6 mb-5">
                    <h3 class="font-bold text-lg mb-2">
                        <i class="{{ $featuredValue['icon'] }} mr-2 text-accent"></i>{{ $featuredValue['name'] }}
                    </h3>
                    <p class="text-sm leading-relaxed text-white/90">{{ $featuredValue['description'] }}</p>
                </article>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($otherValues as $val)
                    <div class="bg-white border-l-4 border-accent p-4 rounded">
                        <h3 class="font-bold text-primary mb-2"><i class="{{ $val['icon'] }} mr-2 text-accent text-base"></i>{{ $val['name'] }}</h3>
                        <p class="text-sm text-gray-600">{{ $val['description'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Info Card -->
            <div class="bg-primary text-white rounded-lg p-6">
                <h3 class="font-bold text-lg mb-4">Informasi Cepat</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-check text-accent"></i>
                        <span>Berdiri sejak {{ $school['school_established'] ?? '1985' }}</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-check text-accent"></i>
                        <span>Terakreditasi {{ $school['school_accreditation'] ?? 'A' }}</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-check text-accent"></i>
                        <span>136 Siswa Aktif</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-check text-accent"></i>
                        <span>13 Guru dan Tenaga Pendidik</span>
                    </li>
                </ul>
            </div>

            <!-- Related Links -->
            <div class="bg-background p-6 rounded-lg">
                <h3 class="font-bold text-primary mb-4">Halaman Terkait</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('profil.visi-misi') }}" class="text-primary hover:text-secondary font-semibold text-sm">→ Visi & Misi</a></li>
                    <li><a href="{{ route('profil.kepala-sekolah') }}" class="text-primary hover:text-secondary font-semibold text-sm">→ Kepala Sekolah</a></li>
                    <li><a href="{{ route('profil.guru') }}" class="text-primary hover:text-secondary font-semibold text-sm">→ Tenaga Pendidik</a></li>
                    <li><a href="{{ route('akademik.kurikulum') }}" class="text-primary hover:text-secondary font-semibold text-sm">→ Kurikulum</a></li>
                </ul>
            </div>

            <!-- Contact Card -->
            <div class="bg-white border-2 border-primary rounded-lg p-6">
                <h3 class="font-bold text-primary mb-4">Hubungi Kami</h3>
                <p class="text-sm text-gray-600 mb-3">Ada pertanyaan tentang sekolah kami?</p>
                <a href="{{ route('kontak') }}" class="bg-accent hover:bg-yellow-600 text-primary font-bold px-4 py-2 rounded text-sm w-full text-center block transition">
                    Kirim Pesan
                </a>
            </div>
        </div>
    </div>
</section>

</x-layouts.app-layout>
