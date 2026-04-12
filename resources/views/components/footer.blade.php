<!-- Footer Component -->
@php
    $schoolSettings = \App\Models\SiteSetting::group('school');
    $socialFacebook = trim($schoolSettings['social_facebook'] ?? '');
    $socialInstagram = trim($schoolSettings['social_instagram'] ?? '');
    $socialYoutube = trim($schoolSettings['social_youtube'] ?? '');
@endphp

<footer class="relative mt-0 overflow-hidden border-t border-primary/15 bg-gradient-to-b from-[#0f2f66] to-[#0a1d42] text-white">
    <div class="pointer-events-none absolute -left-24 -top-20 h-72 w-72 rounded-full bg-secondary/25 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-16 bottom-0 h-64 w-64 rounded-full bg-accent/15 blur-3xl"></div>

    <div class="relative max-w-6xl mx-auto px-4 pt-10 pb-6">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo_sd.png') }}" alt="Logo SDN 1 Banjaran" class="h-11 w-11 object-contain" width="44" height="44" loading="lazy" decoding="async">
                    <div>
                        <h3 class="text-lg font-bold leading-tight text-white">SDN 1 Banjaran</h3>
                        <p class="text-xs text-blue-100">Sekolah Dasar Negeri</p>
                    </div>
                </div>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-blue-100/90">
                    SDN 1 Banjaran berkomitmen menyediakan pendidikan berkualitas untuk mengembangkan potensi akademik, karakter, dan kreativitas setiap peserta didik.
                </p>
                <div class="mt-4 flex items-center gap-2">
                    @if($socialFacebook !== '')
                        <a href="{{ $socialFacebook }}" target="_blank" rel="noopener noreferrer" title="Facebook" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-blue-100 transition hover:bg-white/20 hover:text-white" aria-label="Facebook SDN 1 Banjaran">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif
                    @if($socialInstagram !== '')
                        <a href="{{ $socialInstagram }}" target="_blank" rel="noopener noreferrer" title="Instagram" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-blue-100 transition hover:bg-white/20 hover:text-white" aria-label="Instagram SDN 1 Banjaran">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                    @if($socialYoutube !== '')
                        <a href="{{ $socialYoutube }}" target="_blank" rel="noopener noreferrer" title="YouTube" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-blue-100 transition hover:bg-white/20 hover:text-white" aria-label="YouTube SDN 1 Banjaran">
                            <i class="bi bi-youtube"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-3">
                <h4 class="text-sm font-semibold uppercase tracking-[0.14em] text-accent">Menu Utama</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-blue-100/95">
                    <li><a href="/" class="transition hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('profil.tentang') }}" class="transition hover:text-white">Tentang Kami</a></li>
                    <li><a href="{{ route('profil.visi-misi') }}" class="transition hover:text-white">Visi & Misi</a></li>
                    <li><a href="{{ route('akademik.kurikulum') }}" class="transition hover:text-white">Kurikulum</a></li>
                    <li><a href="{{ route('kegiatan.berita') }}" class="transition hover:text-white">Berita</a></li>
                    <li><a href="{{ route('kegiatan.galeri') }}" class="transition hover:text-white">Galeri</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h4 class="text-sm font-semibold uppercase tracking-[0.14em] text-accent">Layanan</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-blue-100/95">
                    <li><a href="{{ route('akademik.jadwal') }}" class="transition hover:text-white">Jadwal Pelajaran</a></li>
                    <li><a href="{{ route('akademik.prestasi') }}" class="transition hover:text-white">Prestasi Siswa</a></li>
                    <li><a href="{{ route('profil.guru') }}" class="transition hover:text-white">Tenaga Pendidik</a></li>
                    <li><a href="{{ route('kegiatan.ekstrakurikuler') }}" class="transition hover:text-white">Ekstrakurikuler</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h4 class="text-sm font-semibold uppercase tracking-[0.14em] text-accent">Kontak Sekolah</h4>
                <div class="mt-4 space-y-3 text-sm text-blue-100/95">
                    <p class="flex items-start gap-2"><i class="bi bi-geo-alt mt-0.5 text-accent"></i><span>Jl. Ngreco, Karangsari, Banjaran, Kec. Bangsri, Kab. Jepara 59453</span></p>
                    <p class="flex items-center gap-2"><i class="bi bi-telephone text-accent"></i><span>6287722947376</span></p>
                    <p class="flex items-center gap-2"><i class="bi bi-envelope text-accent"></i><span>esde1banjaran@gmail.com</span></p>
                    <p class="flex items-center gap-2"><i class="bi bi-clock text-accent"></i><span>Senin - Jumat: 07:00 - 15:00</span></p>
                </div>
                <a href="{{ route('kontak') }}" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-accent px-4 py-2 text-sm font-bold text-primary transition hover:bg-yellow-500">
                    <i class="bi bi-envelope"></i>Kirim Pesan
                </a>
            </div>
        </div>

        <div class="mt-8 border-t border-white/15 pt-4">
            <div class="flex flex-col items-center justify-between gap-2 text-center text-xs text-blue-200/80 md:flex-row md:text-left">
                <p>2026 &copy; SD Negeri 1 Banjaran, All Right Reserved.</p>
                <p>dikembangkan oleh: Tegar Aji Rahmad</p>
            </div>
        </div>
    </div>
</footer>
