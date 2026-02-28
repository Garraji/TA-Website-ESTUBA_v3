<x-layouts.app-layout>
@php
$title = 'SPMB / PPDB - SDN 1 Banjaran';
$spmbFormUrl    = \App\Models\SiteSetting::get('spmb_form_url', '');
$spmbFormActive = \App\Models\SiteSetting::get('spmb_form_active', '1');
$spmbNote       = \App\Models\SiteSetting::get('spmb_note', '');
$spmbSchoolYear = \App\Models\SiteSetting::get('spmb_school_year', '2025/2026');
$spmbBannerText = \App\Models\SiteSetting::get('spmb_banner_text', '');
@endphp

<!-- Hero -->
<section class="bg-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold mb-2">SPMB / PPDB SDN 1 Banjaran</h1>
        <p class="text-lg text-secondary">Penerimaan Peserta Didik Baru &mdash; Tahun Ajaran {{ $spmbSchoolYear }}</p>
    </div>
</section>

<!-- Banner Info -->
<section class="bg-yellow-50 border-b border-yellow-200 py-4">
    <div class="max-w-6xl mx-auto px-4 flex items-center gap-3">
        <i class="bi bi-megaphone-fill text-yellow-500 text-xl flex-shrink-0"></i>
        <p class="text-yellow-800 text-sm font-medium">
            {{ $spmbBannerText ?: 'Informasi resmi PPDB akan diumumkan melalui website ini. Waspada terhadap pihak yang mengatasnamakan sekolah dalam proses pendaftaran.' }}
        </p>
    </div>
</section>

<!-- Penjelasan SPMB -->
<section class="max-w-6xl mx-auto px-4 py-14">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <!-- Teks -->
        <div>
            <span class="inline-block bg-primary/10 text-primary text-xs font-semibold px-3 py-1 rounded-full mb-4 tracking-wide uppercase">Tentang SPMB / PPDB</span>
            <h2 class="text-3xl font-bold text-gray-800 mb-4 leading-snug">
                Apa itu SPMB / PPDB?
            </h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                <strong>SPMB (Sistem Penerimaan Murid Baru)</strong> atau yang sebelumnya dikenal sebagai <strong>PPDB (Penerimaan Peserta Didik Baru)</strong> adalah proses resmi penerimaan calon siswa baru ke jenjang Sekolah Dasar yang diselenggarakan setiap awal tahun ajaran.
            </p>
            <p class="text-gray-600 leading-relaxed mb-4">
                SDN 1 Banjaran membuka pendaftaran siswa baru melalui mekanisme yang transparan, adil, dan mengacu pada ketentuan dari <strong>Dinas Pendidikan Kabupaten Bandung</strong>. Proses seleksi mengutamakan jalur <strong>zonasi</strong>, <strong>afirmasi</strong>, dan <strong>perpindahan tugas orang tua</strong>.
            </p>
            <p class="text-gray-600 leading-relaxed">
                Dengan bergabung di SDN 1 Banjaran, putra-putri Anda akan mendapatkan pendidikan berkualitas yang memadukan akademik, pembentukan karakter, dan pengembangan kreativitas sejak dini.
            </p>
        </div>
        <!-- Info Boxes -->
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 text-center">
                <i class="bi bi-people-fill text-blue-500 text-3xl mb-2 block"></i>
                <p class="font-bold text-gray-800 text-sm">Jalur Zonasi</p>
                <p class="text-xs text-gray-500 mt-1">Prioritas berdasarkan jarak domisili ke sekolah</p>
            </div>
            <div class="bg-green-50 border border-green-100 rounded-xl p-5 text-center">
                <i class="bi bi-heart-fill text-green-500 text-3xl mb-2 block"></i>
                <p class="font-bold text-gray-800 text-sm">Jalur Afirmasi</p>
                <p class="text-xs text-gray-500 mt-1">Untuk keluarga tidak mampu & penyandang disabilitas</p>
            </div>
            <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5 text-center">
                <i class="bi bi-briefcase-fill text-yellow-500 text-3xl mb-2 block"></i>
                <p class="font-bold text-gray-800 text-sm">Jalur Mutasi</p>
                <p class="text-xs text-gray-500 mt-1">Perpindahan tugas orang tua/wali</p>
            </div>
            <div class="bg-purple-50 border border-purple-100 rounded-xl p-5 text-center">
                <i class="bi bi-calendar-check-fill text-purple-500 text-3xl mb-2 block"></i>
                <p class="font-bold text-gray-800 text-sm">TA {{ $spmbSchoolYear }}</p>
                <p class="text-xs text-gray-500 mt-1">Pendaftaran dibuka Mei–Juni 2025</p>
            </div>
        </div>
    </div>
</section>

<!-- Tombol Daftar Sekarang -->
<section class="bg-primary/5 border-y border-primary/10 py-12">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <i class="bi bi-pen-fill text-accent text-5xl mb-4 block"></i>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Daftarkan Putra/Putri Anda Sekarang</h2>
        <p class="text-gray-500 text-sm mb-6 max-w-lg mx-auto">
            Isi formulir pendaftaran online berikut untuk memulai proses SPMB. Pastikan data yang Anda masukkan sesuai dengan dokumen resmi.
        </p>

        @if($spmbFormActive)
            @if($spmbFormUrl)
                <a href="{{ $spmbFormUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 bg-primary text-white font-bold px-10 py-4 rounded-xl hover:bg-primary/90 transition shadow-lg shadow-primary/30 text-lg">
                    <i class="bi bi-box-arrow-up-right"></i> Isi Formulir Pendaftaran
                </a>
                @if($spmbNote)
                <p class="text-xs text-gray-400 mt-4"><i class="bi bi-info-circle mr-1"></i>{{ $spmbNote }}</p>
                @endif
            @else
                <div class="inline-flex items-center gap-2 bg-gray-200 text-gray-500 font-bold px-10 py-4 rounded-xl cursor-not-allowed text-lg">
                    <i class="bi bi-hourglass-split"></i> Formulir Belum Tersedia
                </div>
                <p class="text-xs text-gray-400 mt-4">Link formulir pendaftaran akan segera tersedia. Pantau terus halaman ini.</p>
            @endif
        @else
            <div class="inline-flex items-center gap-2 bg-gray-200 text-gray-500 font-bold px-10 py-4 rounded-xl cursor-not-allowed text-lg">
                <i class="bi bi-lock-fill"></i> Pendaftaran Ditutup
            </div>
            <p class="text-xs text-gray-400 mt-4">Pendaftaran saat ini sedang ditutup. Ikuti informasi pembukaan melalui website ini.</p>
        @endif
    </div>
</section>

<!-- Jadwal PPDB -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-primary mb-2 text-center">Jadwal Pendaftaran</h2>
    <p class="text-gray-500 text-center mb-10">Rencana jadwal PPDB Tahun Ajaran {{ $spmbSchoolYear }}</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $jadwalDefault = [
            ['no'=>'01','label'=>'Pengumuman PPDB',   'tanggal'=>'1 Mei',       'icon'=>'bi-megaphone'],
            ['no'=>'02','label'=>'Pendaftaran Online','tanggal'=>'12–20 Mei',   'icon'=>'bi-laptop'],
            ['no'=>'03','label'=>'Verifikasi Berkas', 'tanggal'=>'22–26 Mei',   'icon'=>'bi-file-check'],
            ['no'=>'04','label'=>'Pengumuman Hasil',  'tanggal'=>'1 Juni',      'icon'=>'bi-check-circle'],
            ['no'=>'05','label'=>'Daftar Ulang',      'tanggal'=>'3–7 Juni',    'icon'=>'bi-pencil-square'],
            ['no'=>'06','label'=>'Masa Orientasi',    'tanggal'=>'14 Juli',     'icon'=>'bi-mortarboard'],
            ['no'=>'07','label'=>'Awal Pembelajaran', 'tanggal'=>'14 Juli',     'icon'=>'bi-flag'],
        ];
        $jadwalDb  = json_decode(\App\Models\SiteSetting::get('spmb_schedule', '[]'), true) ?? [];
        $jadwal    = !empty($jadwalDb) ? $jadwalDb : $jadwalDefault;
        $jadwalPalette = [
            ['color'=>'bg-blue-50 border-blue-200',    'badge'=>'bg-blue-100 text-blue-700'],
            ['color'=>'bg-green-50 border-green-200',  'badge'=>'bg-green-100 text-green-700'],
            ['color'=>'bg-yellow-50 border-yellow-200','badge'=>'bg-yellow-100 text-yellow-700'],
            ['color'=>'bg-purple-50 border-purple-200','badge'=>'bg-purple-100 text-purple-700'],
            ['color'=>'bg-orange-50 border-orange-200','badge'=>'bg-orange-100 text-orange-700'],
            ['color'=>'bg-pink-50 border-pink-200',    'badge'=>'bg-pink-100 text-pink-700'],
            ['color'=>'bg-primary/5 border-primary/20','badge'=>'bg-primary/10 text-primary'],
        ];
        @endphp
        @foreach($jadwal as $i => $j)
        @php $pal = $jadwalPalette[$i % count($jadwalPalette)]; @endphp
        <div class="border rounded-xl p-5 {{ $pal['color'] }} flex items-start gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-white flex items-center justify-center shadow-sm">
                <i class="bi {{ $j['icon'] ?? 'bi-calendar3' }} text-primary text-lg"></i>
            </div>
            <div>
                <span class="inline-block text-xs font-bold px-2 py-0.5 rounded-full mb-1.5 {{ $pal['badge'] }}">Tahap {{ $j['no'] ?? str_pad($i+1,2,'0',STR_PAD_LEFT) }}</span>
                <p class="font-bold text-gray-800 text-sm leading-snug">{{ $j['label'] }}</p>
                <p class="text-xs text-gray-500 mt-1"><i class="bi bi-calendar3 mr-1"></i>{{ $j['tanggal'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
    <p class="text-center text-sm text-gray-400 mt-4">* Jadwal dapat berubah sesuai kebijakan Dinas Pendidikan. Pantau terus halaman ini.</p>
</section>

<!-- CTA -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <div class="bg-gradient-to-r from-primary to-blue-700 rounded-2xl p-10 text-white text-center">
        <i class="bi bi-backpack2 text-6xl mb-4 opacity-80 block"></i>
        <h2 class="text-3xl font-bold mb-3">Bergabunglah Bersama Kami</h2>
        <p class="text-white/80 max-w-xl mx-auto mb-8 leading-relaxed">
            Jadikan SDN 1 Banjaran sebagai tempat awal perjalanan pendidikan buah hati Anda. Kami berkomitmen memberikan pendidikan terbaik yang menyeimbangkan akademik, karakter, dan kreativitas.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @if($spmbFormActive && $spmbFormUrl)
            <a href="{{ $spmbFormUrl }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-2 bg-white text-primary font-bold px-8 py-3 rounded-xl hover:bg-gray-100 transition">
                <i class="bi bi-pen-fill"></i> Daftar Sekarang
            </a>
            @endif
            <a href="{{ route('kontak') }}"
               class="inline-flex items-center justify-center gap-2 bg-white/20 hover:bg-white/30 text-white font-bold px-8 py-3 rounded-xl transition border border-white/30">
                <i class="bi bi-envelope-fill"></i> Hubungi Kami
            </a>
        </div>
    </div>
</section>
</x-layouts.app-layout>
