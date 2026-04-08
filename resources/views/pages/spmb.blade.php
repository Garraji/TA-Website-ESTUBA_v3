<x-layouts.app-layout>
@php
$spmbFormUrl    = \App\Models\SiteSetting::get('spmb_form_url', '');
$spmbFormActive = \App\Models\SiteSetting::get('spmb_form_active', '1');
$spmbNote       = \App\Models\SiteSetting::get('spmb_note', '');
$spmbSchoolYear = \App\Models\SiteSetting::get('spmb_school_year', '2025/2026');
$spmbBannerText = \App\Models\SiteSetting::get('spmb_banner_text', '');
$spmbMainDeadline = \App\Models\SiteSetting::get('spmb_main_deadline', '30 Juni 2026');

$spmbContactsDefault = [
    ['name' => 'Bu Mahmudah', 'phone' => '6285165662411'],
    ['name' => 'Pak Sahal', 'phone' => '6285263256114'],
    ['name' => 'Pak Nuryanto', 'phone' => '6281215577100'],
    ['name' => 'Bu Windarti', 'phone' => '6282327099084'],
];
$spmbContactsDb = json_decode(\App\Models\SiteSetting::get('spmb_contacts', '[]'), true) ?? [];
$spmbContacts = count($spmbContactsDb) ? $spmbContactsDb : $spmbContactsDefault;

$spmbRequirementsDefault = [
    'Mengisi Formulir atau Link Pendaftaran',
    'Fotokopi Kartu Keluarga',
    'Fotokopi Akta Kelahiran',
    'Fotokopi STKB TK (boleh menyusul)',
    'Fotokopi PKH/KKS/KPS/KIP (jika punya)',
];
$spmbRequirementsDb = json_decode(\App\Models\SiteSetting::get('spmb_requirements', '[]'), true) ?? [];
$spmbRequirements = count($spmbRequirementsDb) ? $spmbRequirementsDb : $spmbRequirementsDefault;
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
    <div>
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
                SDN 1 Banjaran membuka pendaftaran siswa baru melalui mekanisme yang transparan, sederhana, dan mengacu pada ketentuan dari <strong>Dinas Pendidikan Kabupaten Jepara</strong>. Pada jenjang SD, proses ini berfokus pada kelengkapan administrasi tanpa penyeleksian jalur.
            </p>
            <p class="text-gray-600 leading-relaxed">
                Orang tua/wali cukup mengisi formulir pendaftaran dan melengkapi berkas sesuai persyaratan yang tercantum pada halaman ini.
            </p>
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

<!-- Tenggat Waktu dan Berkas -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-primary mb-2 text-center">Tenggat Waktu Penting</h2>
    <p class="text-gray-500 text-center mb-10">Informasi batas waktu pendaftaran SDN 1 Banjaran Tahun Ajaran {{ $spmbSchoolYear }}</p>
    <p class="text-center text-base sm:text-lg font-semibold text-primary mb-8">Deadline Utama: {{ $spmbMainDeadline }} (23.59 WIB)</p>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h4 class="text-lg font-bold text-gray-800 mb-2">Narahubung SPMB</h4>
            <p class="text-sm text-gray-500 mb-4">Klik tombol berikut untuk menghubungi panitia melalui WhatsApp.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($spmbContacts as $contact)
                    @php
                        $name = trim((string) ($contact['name'] ?? ''));
                        $phoneDisplay = trim((string) ($contact['phone'] ?? ''));
                        $waNumber = preg_replace('/\D+/', '', $phoneDisplay);
                        if ($waNumber && str_starts_with($waNumber, '0')) {
                            $waNumber = '62' . substr($waNumber, 1);
                        }
                    @endphp
                    @if($name !== '' && $waNumber !== '')
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-between gap-2 px-4 py-3 rounded-xl border border-green-200 bg-green-50 hover:bg-green-100 text-green-800 transition">
                        <span class="font-semibold text-sm">{{ $name }}</span>
                        <span class="text-xs">{{ $phoneDisplay }}</span>
                    </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <h4 class="text-lg font-bold text-gray-800 mb-4">Persyaratan Pendaftaran</h4>
            <ul class="space-y-3 text-sm text-gray-600">
                @foreach($spmbRequirements as $requirement)
                <li class="flex items-start gap-2"><i class="bi bi-check-circle-fill text-green-500 mt-0.5"></i><span>{{ $requirement }}</span></li>
                @endforeach
            </ul>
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
