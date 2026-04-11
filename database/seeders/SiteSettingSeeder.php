<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        // School Profile
        $schoolSettings = [
            'school_name'          => 'SDN 1 Banjaran',
            'school_npsn'          => '20318935',
            'school_address'       => 'Jl. Ngreco, Karangsari, Banjaran, Kec. Bangsri, Kabupaten Jepara, Jawa Tengah 59453',
            'school_phone'         => '6287722947376',
            'school_email'         => 'esde1banjaran@gmail.com',
            'school_fax'           => '(022) 5947-1235',
            'school_accreditation' => 'A',
            'school_established'   => '1985',
            'school_working_hours' => 'Senin – Jumat, 07:00 – 16:00 WIB',
        ];

        foreach ($schoolSettings as $key => $value) {
            SiteSetting::set($key, $value, 'school');
        }

        // Vision & Mission
        SiteSetting::set('vision_text',
            'Terwujudnya peserta didik yang beriman, berakhlak mulia, cerdas, terampil, dan berwawasan global.',
            'visi-misi'
        );

        $misi = [
            'Menyelenggarakan pembelajaran yang aktif, inovatif, kreatif, efektif, dan menyenangkan.',
            'Membentuk karakter siswa yang beriman, bertaqwa, dan berakhlak mulia.',
            'Mengembangkan potensi akademik dan non-akademik setiap peserta didik.',
            'Menciptakan lingkungan sekolah yang kondusif, bersih, aman, dan nyaman.',
            'Menjalin kerjasama yang harmonis antara sekolah, orang tua, dan masyarakat.',
            'Meningkatkan kompetensi profesional tenaga pendidik secara berkelanjutan.',
        ];
        SiteSetting::set('mission_points', json_encode($misi), 'visi-misi');

        $values = [
            ['name' => 'Integritas', 'description' => 'Jujur, konsisten, dan bertanggung jawab dalam setiap tindakan', 'icon' => 'bi bi-shield-check'],
            ['name' => 'Inovatif', 'description' => 'Selalu mencari cara baru yang lebih baik dalam pembelajaran', 'icon' => 'bi bi-lightbulb'],
            ['name' => 'Kolaboratif', 'description' => 'Bekerja sama untuk mencapai tujuan bersama yang lebih besar', 'icon' => 'bi bi-people'],
            ['name' => 'Berprestasi', 'description' => 'Striving for excellence in academics, sports and character', 'icon' => 'bi bi-trophy'],
        ];
        SiteSetting::set('core_values', json_encode($values), 'visi-misi');

        // Principal
        SiteSetting::set('principal_name', 'Dr. Ahmad Suryanto, S.Pd., M.Pd.', 'principal');
        SiteSetting::set('principal_title', 'S.Pd., M.Pd., Ph.D.', 'principal');
        SiteSetting::set('principal_since', '2018', 'principal');
        SiteSetting::set('principal_bio',
            'Dr. Ahmad Suryanto adalah pemimpin berdedikasi dengan pengalaman lebih dari 20 tahun di dunia pendidikan. Beliau memiliki komitmen kuat dalam membangun ekosistem belajar yang menyenangkan dan bermutu tinggi.',
            'principal'
        );
        SiteSetting::set('principal_greeting',
            "Assalamu'alaikum Wr. Wb.\n\nSelamat datang di SDN 1 Banjaran. Kami percaya bahwa setiap anak memiliki potensi unik yang perlu digali dan dikembangkan secara maksimal.\n\nSebagai kepala sekolah, saya berkomitmen untuk menciptakan lingkungan belajar yang mendukung, aman, dan inspiratif bagi seluruh siswa.",
            'principal'
        );

        $education = [
            ['degree' => 'S1 Pendidikan Dasar', 'institution' => 'Universitas Pendidikan Indonesia', 'year' => '1998'],
            ['degree' => 'S2 Manajemen Pendidikan', 'institution' => 'Universitas Gadjah Mada', 'year' => '2005'],
            ['degree' => 'S3 Ilmu Pendidikan', 'institution' => 'Universitas Negeri Jakarta', 'year' => '2015'],
        ];
        SiteSetting::set('principal_education', json_encode($education), 'principal');

        $career = [
            ['position' => 'Guru Kelas', 'institution' => 'SDN 2 Banjaran', 'year' => '1999–2008'],
            ['position' => 'Wakil Kepala Sekolah', 'institution' => 'SDN 3 Soreang', 'year' => '2008–2018'],
            ['position' => 'Kepala Sekolah', 'institution' => 'SDN 1 Banjaran', 'year' => '2018–Sekarang'],
        ];
        SiteSetting::set('principal_career', json_encode($career), 'principal');

        // ── SEO Global Settings ───────────────────────────────────────────────
        SiteSetting::set('seo_site_name',           'SDN 1 Banjaran',                                                    'seo');
        SiteSetting::set('seo_title_separator',     ' - ',                                                               'seo');
        SiteSetting::set('seo_default_description', 'SDN 1 Banjaran — Sekolah Dasar berkualitas dengan pendidikan holistik, fasilitas modern, dan prestasi gemilang. Membentuk generasi berakhlak mulia dan berprestasi.',  'seo');
        SiteSetting::set('seo_default_og_image',    '',                                                                  'seo');

        // ── SEO Per-Page Settings ─────────────────────────────────────────────
        $seoPages = [
            'seo_page_home' => [
                'title'       => 'Beranda',
                'description' => 'Selamat datang di SDN 1 Banjaran — sekolah dasar berkualitas di Banjaran, Bandung. Pendidikan holistik, fasilitas modern, dan prestasi akademik maupun non-akademik terbaik.',
                'og_image'    => '',
            ],
            'seo_page_profil_tentang' => [
                'title'       => 'Tentang Kami',
                'description' => 'Mengenal lebih dekat SDN 1 Banjaran: sejarah, profil sekolah, visi-misi, serta komitmen kami dalam mencetak generasi unggul dan berakhlak mulia.',
                'og_image'    => '',
            ],
            'seo_page_profil_visi_misi' => [
                'title'       => 'Visi & Misi',
                'description' => 'Visi dan misi SDN 1 Banjaran: mewujudkan peserta didik yang beriman, berakhlak mulia, cerdas, terampil, dan berwawasan global.',
                'og_image'    => '',
            ],
            'seo_page_profil_kepala_sekolah' => [
                'title'       => 'Kepala Sekolah',
                'description' => 'Profil kepala sekolah SDN 1 Banjaran: latar belakang pendidikan, pengalaman, dan komitmen dalam memajukan kualitas pendidikan.',
                'og_image'    => '',
            ],
            'seo_page_profil_guru' => [
                'title'       => 'Dewan Guru',
                'description' => 'Kenali tim pendidik SDN 1 Banjaran — guru-guru berpengalaman dan berdedikasi yang membimbing setiap siswa menuju prestasi terbaik.',
                'og_image'    => '',
            ],
            'seo_page_akademik_kurikulum' => [
                'title'       => 'Kurikulum',
                'description' => 'Kurikulum SDN 1 Banjaran mengacu pada Kurikulum Merdeka yang mengedepankan pembelajaran aktif, kreatif, inovatif, dan menyenangkan.',
                'og_image'    => '',
            ],
            'seo_page_akademik_jadwal' => [
                'title'       => 'Jadwal Pelajaran',
                'description' => 'Jadwal pelajaran SDN 1 Banjaran untuk setiap kelas. Cek jadwal belajar harian siswa dari kelas 1 hingga kelas 6.',
                'og_image'    => '',
            ],
            'seo_page_akademik_prestasi' => [
                'title'       => 'Prestasi',
                'description' => 'Daftar prestasi SDN 1 Banjaran di bidang akademik, olahraga, seni, dan kegiatan lainnya di tingkat kecamatan, kabupaten, provinsi, hingga nasional.',
                'og_image'    => '',
            ],
            'seo_page_kegiatan_berita' => [
                'title'       => 'Berita & Artikel',
                'description' => 'Ikuti berita terkini dan artikel informatif dari SDN 1 Banjaran — kegiatan sekolah, prestasi siswa, dan perkembangan dunia pendidikan.',
                'og_image'    => '',
            ],
            'seo_page_kegiatan_galeri' => [
                'title'       => 'Galeri Foto',
                'description' => 'Galeri foto kegiatan SDN 1 Banjaran: dokumentasi pembelajaran, upacara, perlombaan, kunjungan edukatif, dan momen berkesan lainnya.',
                'og_image'    => '',
            ],
            'seo_page_kegiatan_ekstrakurikuler' => [
                'title'       => 'Ekstrakurikuler',
                'description' => 'Program ekstrakurikuler SDN 1 Banjaran: ragam kegiatan pengembangan bakat dan minat siswa di luar jam pelajaran.',
                'og_image'    => '',
            ],
            'seo_page_kontak' => [
                'title'       => 'Hubungi Kami',
                'description' => 'Hubungi SDN 1 Banjaran untuk informasi pendaftaran, pertanyaan, atau keperluan lainnya. Kami siap membantu Anda.',
                'og_image'    => '',
            ],
            'seo_page_spmb' => [
                'title'       => 'SPMB / PPDB',
                'description' => 'Informasi Sistem Penerimaan Murid Baru (SPMB/PPDB) SDN 1 Banjaran: jadwal, persyaratan, dan cara mendaftar.',
                'og_image'    => '',
            ],
        ];

        foreach ($seoPages as $key => $value) {
            SiteSetting::set($key, json_encode($value), 'seo_pages');
        }
    }
}
