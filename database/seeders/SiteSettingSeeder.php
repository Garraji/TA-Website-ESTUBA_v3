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
            'school_npsn'          => '20204567',
            'school_address'       => 'Jl. Raya Banjaran No. 123, Banjaran, Bandung 40377',
            'school_phone'         => '(022) 5947-1234',
            'school_email'         => 'info@sdn1banjaran.id',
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
    }
}
