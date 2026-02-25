<x-layouts.app-layout>
@php
$title = 'Kepala Sekolah - SDN 1 Banjaran';
@endphp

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
                <img src="https://picsum.photos/400/500?random=200" alt="Dr. Ahmad Suryanto" class="w-full h-96 object-cover">
                <div class="p-6 text-center">
                    <h3 class="text-2xl font-bold text-primary mb-1">Dr. Ahmad Suryanto</h3>
                    <p class="text-secondary font-semibold mb-4">S.Pd., M.Pd.</p>
                    <div class="space-y-3 text-sm text-gray-600">
                        <p><strong>Tugas Mulai:</strong> 1 Januari 2020</p>
                        <p><strong>Pendidikan Terakhir:</strong> S3 Pendidikan</p>
                        <p><strong>Pengalaman:</strong> 25 Tahun</p>
                    </div>
                </div>
            </div>

            <!-- Quick Info -->
            <div class="bg-primary text-white rounded-lg p-6 mt-6">
                <h3 class="font-bold text-lg mb-4">Kontak</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-envelope"></i>
                        <span>kepala@sdn1banjaran.id</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-phone"></i>
                        <span>(022) 5947-1234 ext. 101</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-clock"></i>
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
                <p class="text-gray-700 leading-relaxed mb-4">
                    <strong>Dr. Ahmad Suryanto, S.Pd., M.Pd.</strong> adalah pemimpin yang berpengalaman lebih dari 25 tahun di dunia pendidikan. Sebagai kepala SDN 1 Banjaran sejak 2020, beliau membawa visi transformasi pendidikan yang holistik dan berkelanjutan. 
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Dengan latar belakang akademis yang kuat dan pengalaman mengelola berbagai institusi pendidikan, Dr. Ahmad memiliki komitmen yang dalam untuk meningkatkan kualitas pembelajaran dan pengembangan karakter siswa. Gaya kepemimpinannya yang inspiratif dan collaborative telah membawa SDN 1 Banjaran meraih banyak prestasi gemilang.
                </p>
            </div>

            <!-- Riwayat Pendidikan -->
            <div>
                <h2 class="text-2xl font-bold text-primary mb-4">Riwayat Pendidikan</h2>
                <div class="space-y-4">
                    <div class="border-l-4 border-accent p-4">
                        <p class="font-bold text-primary">S3 Pendidikan (Doktor)</p>
                        <p class="text-sm text-gray-600">Universitas Indonesia | 2015-2018</p>
                        <p class="text-sm text-gray-700 mt-1">Spesialisasi: Manajemen Pendidikan dan Kepemimpinan Sekolah</p>
                    </div>
                    <div class="border-l-4 border-accent p-4">
                        <p class="font-bold text-primary">S2 Pendidikan (Master)</p>
                        <p class="text-sm text-gray-600">Universitas Pendidikan Indonesia | 2010-2013</p>
                        <p class="text-sm text-gray-700 mt-1">Spesialisasi: Administrasi Pendidikan</p>
                    </div>
                    <div class="border-l-4 border-accent p-4">
                        <p class="font-bold text-primary">S1 Pendidikan (Sarjana)</p>
                        <p class="text-sm text-gray-600">Universitas Negeri Bandung | 1999-2003</p>
                        <p class="text-sm text-gray-700 mt-1">Spesialisasi: Pendidikan Umum</p>
                    </div>
                </div>
            </div>

            <!-- Pengalaman Kerja -->
            <div>
                <h2 class="text-2xl font-bold text-primary mb-4">Pengalaman Kerja</h2>
                <div class="space-y-4">
                    <div class="border-l-4 border-primary p-4 bg-background rounded">
                        <p class="font-bold text-primary">Kepala Sekolah</p>
                        <p class="text-sm text-gray-600">SDN 1 Banjaran | 2020 - Sekarang</p>
                        <p class="text-sm text-gray-700 mt-1">Memimpin transformasi kurikulum, meningkatkan prestasi, dan mengembangkan fasilitas sekolah.</p>
                    </div>
                    <div class="border-l-4 border-primary p-4 bg-background rounded">
                        <p class="font-bold text-primary">Wakil Kepala Sekolah</p>
                        <p class="text-sm text-gray-600">SDN Sukagalih | 2015-2020</p>
                        <p class="text-sm text-gray-700 mt-1">Mengelola kurikulum, pengembangan staf, dan program ekstrakurikuler.</p>
                    </div>
                    <div class="border-l-4 border-primary p-4 bg-background rounded">
                        <p class="font-bold text-primary">Guru Kelas VI</p>
                        <p class="text-sm text-gray-600">SD Cikao | 2003-2015</p>
                        <p class="text-sm text-gray-700 mt-1">Pembelajaran di kelas, bimbingan siswa, dan koordinasi dengan orang tua.</p>
                    </div>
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

            <!-- Filosofi Kepemimpinan -->
            <div class="bg-primary text-white rounded-lg p-8">
                <h3 class="text-2xl font-bold mb-4">Filosofi Kepemimpinan</h3>
                <p class="text-base leading-relaxed">
                    "Kepemimpinan yang baik bukanlah tentang memerintah, tetapi tentang melayani dengan hati. Saya percaya bahwa setiap siswa memiliki potensi unik yang perlu digali dan dikembangkan dengan penuh ketulusan. Tugas kita sebagai pendidik adalah menciptakan lingkungan yang aman, mendukung, dan inspiratif sehingga mereka dapat tumbuh menjadi individu yang berguna bagi masyarakat."
                </p>
            </div>
        </div>
    </div>
</section>

</x-layouts.app-layout>
