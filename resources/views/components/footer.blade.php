<!-- Footer Component -->
@php
    $socialFacebook = \App\Models\SiteSetting::get('social_facebook', '');
    $socialInstagram = \App\Models\SiteSetting::get('social_instagram', '');
    $socialYoutube = \App\Models\SiteSetting::get('social_youtube', '');
    $socialTwitter = \App\Models\SiteSetting::get('social_twitter', '');
    $socialTiktok = \App\Models\SiteSetting::get('social_tiktok', '');
    $socialWhatsapp = \App\Models\SiteSetting::get('social_whatsapp', '');
@endphp

<footer class="bg-gradient-to-br from-[#1a1a1a] to-[#0f0f0f] text-white mt-0">
    <!-- Main Footer Content -->
    <div class="max-w-6xl mx-auto px-4 py-7">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-5">
            <!-- About School -->
            <div class="space-y-2.5 group">
                <div class="flex items-center space-x-2.5 mb-2">
                    <img src="{{ asset('images/logo_sd.png') }}" alt="Logo SDN 1 Banjaran" class="h-10 w-auto object-contain flex-shrink-0" height="40" loading="lazy" decoding="async">
                    <div>
                        <h4 class="font-bold text-base leading-tight">SDN 1 Banjaran</h4>
                        <p class="text-xs text-secondary">Sekolah Dasar Negeri</p>
                    </div>
                </div>
                <p class="text-gray-300 text-[13px] leading-relaxed">
                    SDN 1 Banjaran berkomitmen menyediakan pendidikan berkualitas dengan standar internasional untuk mengembangkan potensi maksimal setiap peserta didik.
                </p>
                <div class="flex space-x-2 pt-1">
                    @if($socialFacebook)
                    <a href="{{ $socialFacebook }}" target="_blank" rel="noopener noreferrer" title="Facebook" class="w-8 h-8 bg-secondary/20 hover:bg-secondary rounded-full flex items-center justify-center transition duration-300 transform hover:scale-110">
                        <i class="bi bi-facebook text-secondary text-xs"></i>
                    </a>
                    @endif
                    @if($socialInstagram)
                    <a href="{{ $socialInstagram }}" target="_blank" rel="noopener noreferrer" title="Instagram" class="w-8 h-8 bg-secondary/20 hover:bg-secondary rounded-full flex items-center justify-center transition duration-300 transform hover:scale-110">
                        <i class="bi bi-instagram text-secondary text-xs"></i>
                    </a>
                    @endif
                    @if($socialYoutube)
                    <a href="{{ $socialYoutube }}" target="_blank" rel="noopener noreferrer" title="YouTube" class="w-8 h-8 bg-secondary/20 hover:bg-secondary rounded-full flex items-center justify-center transition duration-300 transform hover:scale-110">
                        <i class="bi bi-youtube text-secondary text-xs"></i>
                    </a>
                    @endif
                    @if($socialTwitter)
                    <a href="{{ $socialTwitter }}" target="_blank" rel="noopener noreferrer" title="X / Twitter" class="w-8 h-8 bg-secondary/20 hover:bg-secondary rounded-full flex items-center justify-center transition duration-300 transform hover:scale-110">
                        <i class="bi bi-twitter-x text-secondary text-xs"></i>
                    </a>
                    @endif
                    @if($socialTiktok)
                    <a href="{{ $socialTiktok }}" target="_blank" rel="noopener noreferrer" title="TikTok" class="w-8 h-8 bg-secondary/20 hover:bg-secondary rounded-full flex items-center justify-center transition duration-300 transform hover:scale-110">
                        <i class="bi bi-tiktok text-secondary text-xs"></i>
                    </a>
                    @endif
                    @if($socialWhatsapp)
                    <a href="{{ $socialWhatsapp }}" target="_blank" rel="noopener noreferrer" title="WhatsApp" class="w-8 h-8 bg-secondary/20 hover:bg-secondary rounded-full flex items-center justify-center transition duration-300 transform hover:scale-110">
                        <i class="bi bi-whatsapp text-secondary text-xs"></i>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-semibold text-sm mb-3 text-accent uppercase tracking-wider flex items-center">
                    <i class="bi bi-link-45deg mr-2"></i>Menu Utama
                </h4>
                <ul class="space-y-1.5">
                    <li><a href="/" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Beranda</a></li>
                    <li><a href="{{ route('profil.tentang') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Tentang Kami</a></li>
                    <li><a href="{{ route('profil.visi-misi') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Visi & Misi</a></li>
                    <li><a href="{{ route('akademik.kurikulum') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Kurikulum</a></li>
                    <li><a href="{{ route('kegiatan.berita') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Berita</a></li>
                    <li><a href="{{ route('kegiatan.galeri') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Galeri</a></li>
                    <li><a href="{{ route('kontak') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Kontak</a></li>
                </ul>
            </div>

            <!-- Services & Features -->
            <div>
                <h4 class="font-semibold text-sm mb-3 text-accent uppercase tracking-wider flex items-center">
                    <i class="bi bi-gear mr-2"></i>Layanan
                </h4>
                <ul class="space-y-1.5">
                    <li><a href="{{ route('akademik.jadwal') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Jadwal Pelajaran</a></li>
                    <li><a href="{{ route('akademik.prestasi') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Prestasi Siswa</a></li>
                    <li><a href="{{ route('profil.guru') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Tenaga Pendidik</a></li>
                    <li><a href="{{ route('kegiatan.ekstrakurikuler') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Ekstrakurikuler</a></li>
                    <li><a href="{{ route('profil.kepala-sekolah') }}" class="text-gray-300 text-sm hover:text-secondary transition duration-200 flex items-center hover:translate-x-1"><i class="bi bi-chevron-right text-accent mr-2 text-xs"></i>Kepala Sekolah</a></li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div>
                <h4 class="font-semibold text-sm mb-3 text-accent uppercase tracking-wider flex items-center">
                    <i class="bi bi-telephone mr-2"></i>Hubungi Kami
                </h4>
                <div class="space-y-2.5">
                    <div class="flex items-start space-x-2.5">
                        <div class="w-4 h-4 bg-accent rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="bi bi-pin-map text-[10px] text-primary "></i>
                        </div>
                        <div>
                            <p class="font-semibold text-xs mb-0.5">Alamat</p>
                            <p class="text-gray-300 text-xs">Jl. Ngreco, Karangsari, Banjaran<br>Kec. Bangsri, Kab. Jepara 59453</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2.5">
                        <div class="w-4 h-4 bg-accent rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-telephone text-[10px] text-primary "></i>
                        </div>
                        <div>
                            <p class="font-semibold text-xs mb-0.5">Telepon</p>
                            <p class="text-gray-300 text-xs">087722947376</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2.5">
                        <div class="w-4 h-4 bg-accent rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-envelope text-[10px] text-primary "></i>
                        </div>
                        <div>
                            <p class="font-semibold text-xs mb-0.5">Email</p>
                            <p class="text-gray-300 text-xs">esde1banjaran@gmail.com</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2.5">
                        <div class="w-4 h-4 bg-accent rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-clock text-[10px] text-primary "></i>
                        </div>
                        <div>
                            <p class="font-semibold text-xs mb-0.5">Jam Kerja</p>
                            <p class="text-gray-300 text-xs">Senin - Jumat: 07:00 - 14:00</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('kontak') }}" class="mt-3 inline-block bg-accent hover:bg-yellow-600 text-primary text-sm font-bold px-4 py-1.5 rounded-lg transition duration-300 shadow-md hover:shadow-accent/50">
                    <i class="bi bi-envelope mr-2"></i>Kirim Pesan
                </a>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-700 pt-3">
            <!-- Bottom Footer -->
            <div class="grid md:grid-cols-3 gap-4 text-center md:text-left text-xs text-gray-500">
                <div>
                    <p><i class="bi bi-c-circle mr-1"></i>2024 SDN 1 Banjaran. Hak Cipta Dilindungi.</p>
                </div>
                <div class="flex justify-center md:justify-start space-x-4">
                    <a href="#" class="hover:text-secondary transition">Kebijakan Privasi</a>
                    <span>|</span>
                    <a href="#" class="hover:text-secondary transition">Syarat & Ketentuan</a>
                </div>
                <div class="flex justify-center md:justify-end items-center space-x-2">
                    <span>Dikembangkan dengan</span>
                    <i class="bi bi-heart text-accent"></i>
                    <span>untuk pendidikan Indonesia</span>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Footer Scripts -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
    });
</script>
