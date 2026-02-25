<x-layouts.app-layout>
@php
$title = 'Tentang Kami - SDN 1 Banjaran';
@endphp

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
                    SDN 1 Banjaran berdiri pada tahun 1985 dengan visi untuk memberikan pendidikan berkualitas bagi anak-anak di wilayah Banjaran, Bandung. Dimulai dari sebuah bangunan sederhana dengan fasilitas terbatas, kini SDN 1 Banjaran telah berkembang menjadi sekolah dasar modern dengan fasilitas lengkap dan prestasi yang gemilang.
                </p>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    Selama kurang lebih 40 tahun, sekolah ini terus berinovasi dalam meningkatkan kualitas pendidikan. Kami telah menghasilkan ribuan alumni yang tersebar di berbagai bidang, dari akademisi, profesional, hingga tokoh masyarakat yang berkontribusi nyata bagi pembangunan bangsa.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Komitmen kami adalah tetap menjadi pilihan utama orang tua dalam mendidik anak-anak mereka, dengan mempertahankan nilai-nilai moral, meningkatkan prestasi akademik, dan mengembangkan potensi lokal maupun global.
                </p>
            </div>

            <!-- Identitas Sekolah -->
            <div class="bg-background p-8 rounded-lg mb-10">
                <h2 class="text-3xl font-bold text-primary mb-6">Identitas Sekolah</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">NPSN</p>
                        <p class="text-lg font-bold text-primary">20209150</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">Status Sekolah</p>
                        <p class="text-lg font-bold text-primary">Negeri</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">Akreditasi</p>
                        <p class="text-lg font-bold text-accent">A</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">Kepala Sekolah</p>
                        <p class="text-lg font-bold text-primary">Dr. Ahmad Suryanto, S.Pd., M.Pd.</p>
                    </div>
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-primary mb-6">Visi & Misi</h2>
                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-secondary mb-3">Visi</h3>
                    <div class="bg-blue-50 border-l-4 border-primary p-4 rounded">
                        <p class="text-gray-700 leading-relaxed italic">
                            "Menjadi sekolah dasar unggulan yang menghasilkan generasi penerus yang berkarakter mulia, cerdas, inovatif, dan beriman kepada Tuhan Yang Maha Esa."
                        </p>
                    </div>
                </div>

                <div class="mb-8">
                    <h3 class="text-xl font-bold text-secondary mb-4">Misi</h3>
                    <ol class="space-y-3">
                        <li class="flex items-start space-x-3">
                            <span class="text-accent font-bold">1.</span>
                            <span class="text-gray-700">Memberikan pendidikan yang berkualitas tinggi dengan pendekatan kurikulum modern dan holistik.</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <span class="text-accent font-bold">2.</span>
                            <span class="text-gray-700">Mengembangkan bakat, minat, dan potensi setiap siswa melalui berbagai program internal dan eksternal.</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <span class="text-accent font-bold">3.</span>
                            <span class="text-gray-700">Membina karakter siswa yang berakhlak mulia, disiplin, dan bertanggung jawab.</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <span class="text-accent font-bold">4.</span>
                            <span class="text-gray-700">Menciptakan lingkungan belajar yang aman, nyaman, dan kondusif untuk semua warga sekolah.</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <span class="text-accent font-bold">5.</span>
                            <span class="text-gray-700">Menjalin kerjasama yang harmonis dengan orang tua, masyarakat, dan stakeholder pendidikan.</span>
                        </li>
                    </ol>
                </div>
            </div>

            <!-- Nilai-Nilai Inti -->
            <div>
                <h2 class="text-3xl font-bold text-primary mb-6">Nilai-Nilai Inti</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white border-l-4 border-accent p-4 rounded">
                        <h3 class="font-bold text-primary mb-2"><i class="bi bi-heart mr-2 text-accent text-base"></i>Religius</h3>
                        <p class="text-sm text-gray-600">Beriman dan bertakwa kepada Tuhan Yang Maha Esa sesuai agama dan kepercayaan masing-masing.</p>
                    </div>
                    <div class="bg-white border-l-4 border-accent p-4 rounded">
                        <h3 class="font-bold text-primary mb-2"><i class="bi bi-mortarboard mr-2 text-accent text-base"></i>Intelektual</h3>
                        <p class="text-sm text-gray-600">Memberikan prioritas pada pembelajaran berkualitas dan pengembangan pengetahuan berkelanjutan.</p>
                    </div>
                    <div class="bg-white border-l-4 border-accent p-4 rounded">
                        <h3 class="font-bold text-primary mb-2"><i class="bi bi-heart mr-2 text-accent text-base"></i>Humanis</h3>
                        <p class="text-sm text-gray-600">Menghargai setiap individu dengan semangat kemanusiaan yang tinggi dan empati sosial.</p>
                    </div>
                    <div class="bg-white border-l-4 border-accent p-4 rounded">
                        <h3 class="font-bold text-primary mb-2"><i class="bi bi-trophy mr-2 text-accent text-base"></i>Berprestasi</h3>
                        <p class="text-sm text-gray-600">Mendorong setiap siswa meraih prestasi optimal sesuai potensi dan kemampuan mereka.</p>
                    </div>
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
                        <span>Berdiri sejak 1985</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-check text-accent"></i>
                        <span>Terakreditasi A</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-check text-accent"></i>
                        <span>450 Siswa Aktif</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="bi bi-check text-accent"></i>
                        <span>35 Tenaga Pendidik</span>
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
