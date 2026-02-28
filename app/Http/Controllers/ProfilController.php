<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Teacher;

class ProfilController extends Controller
{
    public function tentang()
    {
        $school        = SiteSetting::group('school');
        $visi          = SiteSetting::get('vision_text', '');
        $misi          = json_decode(SiteSetting::get('mission_points', '[]'), true) ?? [];
        $values        = json_decode(SiteSetting::get('core_values', '[]'), true) ?? [];
        $principalName = SiteSetting::get('principal_name', '');
        return view('pages.profil.tentang', compact('school', 'visi', 'misi', 'values', 'principalName'));
    }

    public function visiMisi()
    {
        $visi   = SiteSetting::get('vision_text', '');
        $misi   = json_decode(SiteSetting::get('mission_points', '[]'), true) ?? [];
        $values = json_decode(SiteSetting::get('core_values', '[]'), true) ?? [];
        return view('pages.profil.visi-misi', compact('visi', 'misi', 'values'));
    }

    public function kepalaSekolah()
    {
        $principal  = SiteSetting::group('principal');
        $education  = json_decode($principal['principal_education'] ?? '[]', true) ?? [];
        $career     = json_decode($principal['principal_career'] ?? '[]', true) ?? [];
        return view('pages.profil.kepala-sekolah', compact('principal', 'education', 'career'));
    }

    public function guru()
    {
        $teachers = Teacher::active()->get();
        return view('pages.profil.guru', compact('teachers'));
    }
}
