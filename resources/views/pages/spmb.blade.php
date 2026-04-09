<x-layouts.app-layout>
@php
$spmbFormUrl    = \App\Models\SiteSetting::get('spmb_form_url', '');
$spmbFormActive = \App\Models\SiteSetting::get('spmb_form_active', '1');
$spmbNote       = \App\Models\SiteSetting::get('spmb_note', '');
$spmbSchoolYear = \App\Models\SiteSetting::get('spmb_school_year', '2025/2026');
$spmbBannerText = \App\Models\SiteSetting::get('spmb_banner_text', '');
$spmbAboutTitle = \App\Models\SiteSetting::get('spmb_about_title', 'Apa itu SPMB / PPDB?');
$spmbAboutP1    = \App\Models\SiteSetting::get('spmb_about_p1', 'SPMB (Sistem Penerimaan Murid Baru) atau yang sebelumnya dikenal sebagai PPDB (Penerimaan Peserta Didik Baru) adalah proses resmi penerimaan calon siswa baru di SDN 1 Banjaran pada awal tahun ajaran.');
$spmbAboutP2    = \App\Models\SiteSetting::get('spmb_about_p2', 'Pendaftaran dilaksanakan secara transparan dan mengacu pada ketentuan dari Dinas Pendidikan Kabupaten Jepara.');
$spmbAboutP3    = \App\Models\SiteSetting::get('spmb_about_p3', 'Silakan lengkapi data pendaftaran melalui formulir online yang tersedia pada halaman ini.');
$spmbInfoSubtitle = \App\Models\SiteSetting::get('spmb_info_subtitle', 'Batas waktu pengiriman persyaratan dan narahubung SPMB Tahun Ajaran ' . $spmbSchoolYear);
$spmbDeadlineDate = \App\Models\SiteSetting::get('spmb_deadline_date', '11 Juli 2026');

$spmbRequirements = json_decode(\App\Models\SiteSetting::get('spmb_requirements', '[]'), true) ?? [];
if (empty($spmbRequirements)) {
    $spmbRequirements = [
        ['text' => 'Mengisi formulir atau link pendaftaran.'],
        ['text' => 'Fotokopi Kartu Keluarga.'],
        ['text' => 'Fotokopi Akta Kelahiran.'],
        ['text' => 'Fotokopi STKB TK (boleh menyusul).'],
        ['text' => 'Fotokopi PKH/KKS/KPS/KIP (jika punya).'],
    ];
}

$spmbContacts = json_decode(\App\Models\SiteSetting::get('spmb_contacts', '[]'), true) ?? [];
if (empty($spmbContacts)) {
    $spmbContacts = [
        ['name' => 'Bu Mahmudah', 'phone' => '6285165662411'],
        ['name' => 'Pak Sahal', 'phone' => '6285263256114'],
        ['name' => 'Pak Nuryanto', 'phone' => '6281215577100'],
        ['name' => 'Bu Windarti', 'phone' => '6282327099084'],
    ];
}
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
    <div class="bg-white border border-gray-200 rounded-2xl p-8 lg:p-10">
        <span class="inline-block bg-primary/10 text-primary text-xs font-semibold px-3 py-1 rounded-full mb-4 tracking-wide uppercase">Tentang SPMB / PPDB</span>
        <h2 class="text-3xl font-bold text-gray-800 mb-4 leading-snug">{{ $spmbAboutTitle }}</h2>
        <p class="text-gray-600 leading-relaxed mb-4">
            {!! nl2br(e($spmbAboutP1)) !!}
        </p>
        <p class="text-gray-600 leading-relaxed mb-4">
            {!! nl2br(e($spmbAboutP2)) !!}
        </p>
        <p class="text-gray-600 leading-relaxed">
            {!! nl2br(e($spmbAboutP3)) !!}
        </p>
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

<!-- Batas Waktu, Persyaratan, dan Narahubung -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-primary mb-2 text-center">Informasi Pendaftaran</h2>
    <p class="text-gray-500 text-center mb-10">{{ $spmbInfoSubtitle }}</p>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-red-50 border border-red-200 rounded-xl p-6 lg:col-span-1">
            <h3 class="text-lg font-bold text-red-700 mb-2 flex items-center gap-2">
                <i class="bi bi-alarm-fill"></i>
                Batas Waktu
            </h3>
            <p class="text-sm text-gray-700">Pengiriman persyaratan pendaftaran paling lambat:</p>
            <p class="text-2xl font-extrabold text-red-700 mt-2">{{ $spmbDeadlineDate }}</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6 lg:col-span-2">
            <h3 class="text-lg font-bold text-primary mb-4 flex items-center gap-2">
                <i class="bi bi-file-earmark-check-fill text-accent"></i>
                Persyaratan Pendaftaran
            </h3>
            <ul class="space-y-3 text-sm text-gray-700">
                @foreach($spmbRequirements as $row)
                    <li class="flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-0.5"></i><span>{{ $row['text'] ?? '' }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="bg-primary/5 border border-primary/20 rounded-xl p-6 mt-6">
        <h3 class="text-lg font-bold text-primary mb-4 flex items-center gap-2">
            <i class="bi bi-telephone-fill text-accent"></i>
            Narahubung
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
            @foreach($spmbContacts as $contact)
                @php
                    $phoneRaw = preg_replace('/\D+/', '', $contact['phone'] ?? '');
                    $waPhone = str_starts_with($phoneRaw, '0') ? '62' . substr($phoneRaw, 1) : $phoneRaw;
                @endphp
                <a href="{{ $waPhone ? 'https://wa.me/' . $waPhone : '#' }}" target="_blank" rel="noopener noreferrer" class="bg-green-50 border border-green-200 rounded-lg p-4 hover:bg-green-100 transition">
                    <p class="font-bold text-gray-800">{{ $contact['name'] ?? '-' }}</p>
                    <p class="text-green-700 font-semibold inline-flex items-center gap-1.5 mt-1">
                        <i class="bi bi-whatsapp"></i>{{ $contact['phone'] ?? '-' }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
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
            <a href="{{ route('kontak') }}"
               class="inline-flex items-center justify-center gap-2 bg-white/20 hover:bg-white/30 text-white font-bold px-8 py-3 rounded-xl transition border border-white/30">
                <i class="bi bi-envelope-fill"></i> Hubungi Kami
            </a>
        </div>
    </div>
</section>
</x-layouts.app-layout>
