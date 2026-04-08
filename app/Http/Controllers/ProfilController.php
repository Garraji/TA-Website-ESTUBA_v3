<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Services\SeoService;

class ProfilController extends Controller
{
    private function berakhlakContent(): array
    {
        return [
            'intro' => 'BerAKHLAK adalah core values (nilai dasar) ASN yang diluncurkan Presiden Jokowi pada 2021 untuk menyeragamkan nilai-nilai dasar ASN di Indonesia. Merupakan akronim dari Berorientasi Pelayanan, Akuntabel, Kompeten, Harmonis, Loyal, Adaptif, dan Kolaboratif, dengan semboyan #banggamelayanibangsa.',
            'items' => [
                [
                    'icon' => 'bi bi-people-fill',
                    'name' => 'Berorientasi Pelayanan',
                    'description' => 'Memahami dan memenuhi kebutuhan masyarakat, ramah, cekatan, solutif, dan dapat diandalkan.',
                ],
                [
                    'icon' => 'bi bi-patch-check-fill',
                    'name' => 'Akuntabel',
                    'description' => 'Bertanggung jawab atas kepercayaan yang diberikan, jujur, disiplin, berintegritas tinggi, dan menggunakan kekayaan negara secara efisien.',
                ],
                [
                    'icon' => 'bi bi-mortarboard-fill',
                    'name' => 'Kompeten',
                    'description' => 'Terus belajar dan mengembangkan kapabilitas diri, meningkatkan kompetensi, dan melaksanakan tugas dengan kualitas terbaik.',
                ],
                [
                    'icon' => 'bi bi-heart-fill',
                    'name' => 'Harmonis',
                    'description' => 'Saling peduli dan menghargai perbedaan, menghargai setiap orang apa pun latar belakangnya, serta membangun lingkungan kerja kondusif.',
                ],
                [
                    'icon' => 'bi bi-flag-fill',
                    'name' => 'Loyal',
                    'description' => 'Berdedikasi dan mengutamakan kepentingan bangsa dan negara, setia kepada NKRI, serta menjaga nama baik sesama ASN, pimpinan, instansi, dan negara.',
                ],
                [
                    'icon' => 'bi bi-lightning-charge-fill',
                    'name' => 'Adaptif',
                    'description' => 'Terus berinovasi dan antusias dalam menggerakkan ataupun menghadapi perubahan, cepat menyesuaikan diri, dan bertindak proaktif.',
                ],
                [
                    'icon' => 'bi bi-diagram-3-fill',
                    'name' => 'Kolaboratif',
                    'description' => 'Membangun kerja sama yang sinergis, memberi kesempatan berbagai pihak untuk berkontribusi, dan terbuka dalam bekerja sama.',
                ],
            ],
        ];
    }

    public function tentang()
    {
        $school        = SiteSetting::group('school');
        $visi          = SiteSetting::get('vision_text', '');
        $misi          = json_decode(SiteSetting::get('mission_points', '[]'), true) ?? [];
        $berakhlak     = $this->berakhlakContent();
        $values        = $berakhlak['items'];
        $valuesIntro   = $berakhlak['intro'];
        $principalName = SiteSetting::get('principal_name', '');
        $seo           = SeoService::forPage('profil_tentang', route('profil.tentang'));
        return view('pages.profil.tentang', compact('school', 'visi', 'misi', 'values', 'valuesIntro', 'principalName', 'seo'));
    }

    public function visiMisi()
    {
        $visi   = SiteSetting::get('vision_text', '');
        $misi   = json_decode(SiteSetting::get('mission_points', '[]'), true) ?? [];
        $berakhlak = $this->berakhlakContent();
        $values = $berakhlak['items'];
        $valuesIntro = $berakhlak['intro'];
        $seo    = SeoService::forPage('profil_visi_misi', route('profil.visi-misi'));
        return view('pages.profil.visi-misi', compact('visi', 'misi', 'values', 'valuesIntro', 'seo'));
    }

    public function kepalaSekolah()
    {
        $principal = SiteSetting::group('principal');
        $education = json_decode($principal['principal_education'] ?? '[]', true) ?? [];
        $career = json_decode($principal['principal_career'] ?? '[]', true) ?? [];
        $seo = SeoService::forPage('profil_kepala_sekolah', route('profil.kepala-sekolah'));

        return view('pages.profil.kepala-sekolah', compact('principal', 'education', 'career', 'seo'));
    }

    public function guru()
    {
        $teachers = Teacher::active()->get();
        $seo      = SeoService::forPage('profil_guru', route('profil.guru'));
        return view('pages.profil.guru', compact('teachers', 'seo'));
    }
}
