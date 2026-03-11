<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Services\SeoService;

class ProfilController extends Controller
{
    public function tentang()
    {
        $school        = SiteSetting::group('school');
        $visi          = SiteSetting::get('vision_text', '');
        $misi          = json_decode(SiteSetting::get('mission_points', '[]'), true) ?? [];
        $values        = json_decode(SiteSetting::get('core_values', '[]'), true) ?? [];
        $principalName = SiteSetting::get('principal_name', '');
        $seo           = SeoService::forPage('profil_tentang', route('profil.tentang'));
        return view('pages.profil.tentang', compact('school', 'visi', 'misi', 'values', 'principalName', 'seo'));
    }

    public function visiMisi()
    {
        $visi   = SiteSetting::get('vision_text', '');
        $misi   = json_decode(SiteSetting::get('mission_points', '[]'), true) ?? [];
        $values = json_decode(SiteSetting::get('core_values', '[]'), true) ?? [];
        $seo    = SeoService::forPage('profil_visi_misi', route('profil.visi-misi'));
        return view('pages.profil.visi-misi', compact('visi', 'misi', 'values', 'seo'));
    }

    public function kepalaSekolah()
    {
        $principal  = SiteSetting::group('principal');
        $education  = json_decode($principal['principal_education'] ?? '[]', true) ?? [];
        $career     = json_decode($principal['principal_career'] ?? '[]', true) ?? [];
        $seo        = SeoService::forPage('profil_kepala_sekolah', route('profil.kepala-sekolah'));
        return view('pages.profil.kepala-sekolah', compact('principal', 'education', 'career', 'seo'));
    }

    public function guru()
    {
        $teachers = Teacher::active()->get();
        $seo      = SeoService::forPage('profil_guru', route('profil.guru'));
        return view('pages.profil.guru', compact('teachers', 'seo'));
    }
}
