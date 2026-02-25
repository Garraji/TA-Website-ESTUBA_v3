<x-layouts.app-layout>
@php
    $spmbFormUrl = 'https://forms.gle/contoh-link-spmb';
@endphp

<section class="bg-primary text-white py-14" data-section="spmb-hero">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <span class="inline-flex items-center gap-2 bg-white/15 px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase mb-4">
            <i class="bi bi-mortarboard-fill text-accent"></i>
            Sistem Penerimaan Murid Baru
        </span>
        <h1 class="text-4xl md:text-5xl font-bold mb-4">SPMB SDN 1 Banjaran</h1>
        <p class="max-w-3xl mx-auto text-blue-100 text-base md:text-lg">
            Seluruh informasi pendaftaran murid baru tersedia pada halaman ini. Silakan baca alur, syarat, dan jadwal pendaftaran sebelum mengisi formulir.
        </p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-16" data-section="spmb-info">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-md p-7 border border-gray-100" data-anim="fade-up" data-delay="0">
                <h2 class="text-2xl font-bold text-primary mb-4 flex items-center gap-2">
                    <i class="bi bi-info-circle-fill text-accent"></i>Informasi SPMB
                </h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    SPMB adalah proses resmi penerimaan murid baru SDN 1 Banjaran untuk tahun ajaran berjalan. Proses pendaftaran dilakukan secara online melalui Google Form resmi sekolah.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Pastikan data yang diisi valid dan sesuai dokumen pendukung agar proses verifikasi berjalan lancar.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-md p-7 border border-gray-100" data-anim="fade-up" data-delay="100">
                <h2 class="text-2xl font-bold text-primary mb-5 flex items-center gap-2">
                    <i class="bi bi-list-check text-accent"></i>Alur Pendaftaran
                </h2>
                <ol class="space-y-3 text-gray-700 text-sm md:text-base">
                    <li class="flex gap-3"><span class="w-7 h-7 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center flex-shrink-0">1</span><span>Baca informasi dan syarat pendaftaran pada halaman ini.</span></li>
                    <li class="flex gap-3"><span class="w-7 h-7 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center flex-shrink-0">2</span><span>Klik tombol <strong>Daftar SPMB</strong> untuk membuka Google Form resmi.</span></li>
                    <li class="flex gap-3"><span class="w-7 h-7 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center flex-shrink-0">3</span><span>Isi seluruh data calon murid dan orang tua secara lengkap.</span></li>
                    <li class="flex gap-3"><span class="w-7 h-7 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center flex-shrink-0">4</span><span>Unggah dokumen sesuai ketentuan pada formulir.</span></li>
                    <li class="flex gap-3"><span class="w-7 h-7 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center flex-shrink-0">5</span><span>Tunggu konfirmasi dari panitia melalui kontak yang didaftarkan.</span></li>
                </ol>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-background border-2 border-primary/20 rounded-xl p-6 shadow-sm" data-anim="fade-up" data-delay="160">
                <h3 class="font-bold text-primary text-lg mb-4 flex items-center gap-2">
                    <i class="bi bi-file-earmark-text-fill text-accent"></i>Syarat Umum
                </h3>
                <ul class="space-y-3 text-sm text-gray-700">
                    <li class="flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-0.5"></i><span>Akta kelahiran calon murid.</span></li>
                    <li class="flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-0.5"></i><span>Kartu keluarga (KK).</span></li>
                    <li class="flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-0.5"></i><span>KTP orang tua/wali.</span></li>
                    <li class="flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-0.5"></i><span>Pas foto terbaru calon murid.</span></li>
                </ul>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100" data-anim="fade-up" data-delay="220">
                <h3 class="font-bold text-primary text-lg mb-3 flex items-center gap-2">
                    <i class="bi bi-calendar-event-fill text-accent"></i>Periode Pendaftaran
                </h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Periode dan gelombang pendaftaran mengikuti pengumuman resmi sekolah. Pantau halaman ini secara berkala untuk pembaruan jadwal terbaru.
                </p>
            </div>
        </div>
    </div>

    <div class="mt-10 text-center" data-anim="zoom-in" data-delay="260">
        <a href="{{ $spmbFormUrl }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center gap-2 bg-accent hover:bg-yellow-500 text-primary font-bold px-7 py-3 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg hover:scale-105 active:scale-95">
            <i class="bi bi-box-arrow-up-right"></i>
            Daftar SPMB (Google Form)
        </a>
        <p class="text-xs text-gray-500 mt-3">Silakan ganti link Google Form pada variabel <strong>$spmbFormUrl</strong> di file halaman ini.</p>
    </div>
</section>
</x-layouts.app-layout>
