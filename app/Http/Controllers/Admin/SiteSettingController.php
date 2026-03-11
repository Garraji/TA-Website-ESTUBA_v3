<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    // ── School Profile ────────────────────────────────────────────────────────

    public function schoolProfile()
    {
        $school = SiteSetting::group('school');
        return view('admin.settings.school-profile', compact('school'));
    }

    public function updateSchoolProfile(Request $request)
    {
        $request->validate([
            'school_name'          => 'required|string|max:200',
            'school_npsn'          => 'nullable|string|max:20',
            'school_address'       => 'nullable|string|max:400',
            'school_phone'         => 'nullable|string|max:30',
            'school_email'         => 'nullable|email|max:100',
            'school_fax'           => 'nullable|string|max:30',
            'school_accreditation' => 'nullable|string|max:10',
            'school_established'   => 'nullable|string|max:10',
            'school_working_hours' => 'nullable|string|max:100',
        ]);

        $keys = [
            'school_name', 'school_npsn', 'school_address', 'school_phone',
            'school_email', 'school_fax', 'school_accreditation',
            'school_established', 'school_working_hours',
        ];

        foreach ($keys as $key) {
            SiteSetting::set($key, $request->input($key, ''), 'school');
        }

        return redirect()->route('admin.settings.school-profile')->with('success', 'Profil sekolah berhasil diperbarui.');
    }

    // ── Vision & Mission ─────────────────────────────────────────────────────

    public function visionMission()
    {
        $visi   = SiteSetting::get('vision_text', '');
        $misi   = json_decode(SiteSetting::get('mission_points', '[]'), true) ?? [];
        $values = json_decode(SiteSetting::get('core_values', '[]'), true) ?? [];
        return view('admin.settings.vision-mission', compact('visi', 'misi', 'values'));
    }

    public function updateVisionMission(Request $request)
    {
        $request->validate([
            'vision_text'      => 'required|string',
            'mission_points'   => 'nullable|array',
            'mission_points.*' => 'nullable|string|max:300',
            'core_values'      => 'nullable|array',
            'core_values.*.name' => 'nullable|string|max:100',
            'core_values.*.description' => 'nullable|string|max:300',
            'core_values.*.icon' => 'nullable|string|max:100',
        ]);

        SiteSetting::set('vision_text', $request->vision_text, 'visi-misi');

        $missions = array_filter($request->input('mission_points', []), fn($v) => !empty(trim($v)));
        SiteSetting::set('mission_points', json_encode(array_values($missions)), 'visi-misi');

        $values = collect($request->input('core_values', []))->filter(fn($v) => !empty($v['name']))->values()->toArray();
        SiteSetting::set('core_values', json_encode($values), 'visi-misi');

        return redirect()->route('admin.settings.vision-mission')->with('success', 'Visi & Misi berhasil diperbarui.');
    }

    // ── SPMB / PPDB ──────────────────────────────────────────────────────────────

    public function spmb()
    {
        $spmb = SiteSetting::group('spmb');
        $schedule = json_decode($spmb['spmb_schedule'] ?? '[]', true) ?? [];
        return view('admin.settings.spmb', compact('spmb', 'schedule'));
    }

    public function updateSpmb(Request $request)
    {
        $request->validate([
            'spmb_form_url'    => 'nullable|url|max:500',
            'spmb_form_active' => 'nullable|boolean',
            'spmb_note'        => 'nullable|string|max:300',
            'spmb_school_year' => 'nullable|string|max:20',
            'spmb_banner_text' => 'nullable|string|max:400',
            'schedule'         => 'nullable|array',
            'schedule.*.label' => 'nullable|string|max:100',
            'schedule.*.tanggal' => 'nullable|string|max:80',
            'schedule.*.icon'  => 'nullable|string|max:60',
        ]);

        SiteSetting::set('spmb_form_url',    $request->input('spmb_form_url', ''),  'spmb');
        SiteSetting::set('spmb_form_active', $request->has('spmb_form_active') ? '1' : '0', 'spmb');
        SiteSetting::set('spmb_note',        $request->input('spmb_note', ''),       'spmb');
        SiteSetting::set('spmb_school_year', $request->input('spmb_school_year', '2025/2026'), 'spmb');
        SiteSetting::set('spmb_banner_text', $request->input('spmb_banner_text', ''), 'spmb');

        // Save schedule as JSON (filter out empty rows)
        $schedule = collect($request->input('schedule', []))
            ->filter(fn($row) => !empty(trim($row['label'] ?? '')))
            ->values()
            ->map(fn($row, $i) => [
                'no'      => str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                'label'   => trim($row['label']),
                'tanggal' => trim($row['tanggal'] ?? ''),
                'icon'    => trim($row['icon'] ?? 'bi-calendar3'),
            ])
            ->toArray();

        SiteSetting::set('spmb_schedule', json_encode($schedule), 'spmb');

        return redirect()->route('admin.settings.spmb')->with('success', 'Pengaturan SPMB berhasil diperbarui.');
    }

    // ── Principal ─────────────────────────────────────────────────────────────

    public function principal()
    {
        $principal = SiteSetting::group('principal');
        $education = json_decode($principal['principal_education'] ?? '[]', true) ?? [];
        $career    = json_decode($principal['principal_career'] ?? '[]', true) ?? [];
        return view('admin.settings.principal', compact('principal', 'education', 'career'));
    }

    public function updatePrincipal(Request $request)
    {
        $request->validate([
            'principal_name'       => 'required|string|max:200',
            'principal_title'      => 'nullable|string|max:200',
            'principal_since'      => 'nullable|string|max:20',
            'principal_bio'        => 'nullable|string',
            'principal_greeting'   => 'nullable|string',
            'principal_photo'      => 'nullable|image|max:3072',
            'principal_education'  => 'nullable|array',
            'principal_career'     => 'nullable|array',
        ]);

        $keys = ['principal_name', 'principal_title', 'principal_since', 'principal_bio', 'principal_greeting'];
        foreach ($keys as $key) {
            SiteSetting::set($key, $request->input($key, ''), 'principal');
        }

        if ($request->hasFile('principal_photo')) {
            $old = SiteSetting::get('principal_photo');
            if ($old && !str_starts_with($old, 'http')) Storage::disk('public')->delete($old);
            $path = $request->file('principal_photo')->store('principal', 'public');
            SiteSetting::set('principal_photo', $path, 'principal');
        }

        $edu = collect($request->input('principal_education', []))->filter(fn($v) => !empty($v['degree']))->values()->toArray();
        SiteSetting::set('principal_education', json_encode($edu), 'principal');

        $career = collect($request->input('principal_career', []))->filter(fn($v) => !empty($v['position']))->values()->toArray();
        SiteSetting::set('principal_career', json_encode($career), 'principal');

        return redirect()->route('admin.settings.principal')->with('success', 'Data kepala sekolah berhasil diperbarui.');
    }

    // ── SEO Settings ──────────────────────────────────────────────────────────

    public function seo()
    {
        $globals  = SiteSetting::group('seo');
        $pages    = SiteSetting::group('seo_pages');

        // Define the ordered list of static pages with labels
        $pageList = [
            'seo_page_home'                     => 'Beranda',
            'seo_page_profil_tentang'            => 'Profil — Tentang Kami',
            'seo_page_profil_visi_misi'          => 'Profil — Visi & Misi',
            'seo_page_profil_kepala_sekolah'     => 'Profil — Kepala Sekolah',
            'seo_page_profil_guru'               => 'Profil — Dewan Guru',
            'seo_page_akademik_kurikulum'        => 'Akademik — Kurikulum',
            'seo_page_akademik_jadwal'           => 'Akademik — Jadwal Pelajaran',
            'seo_page_akademik_prestasi'         => 'Akademik — Prestasi',
            'seo_page_kegiatan_berita'           => 'Kegiatan — Berita & Artikel',
            'seo_page_kegiatan_galeri'           => 'Kegiatan — Galeri Foto',
            'seo_page_kegiatan_ekstrakurikuler'  => 'Kegiatan — Ekstrakurikuler',
            'seo_page_kontak'                    => 'Hubungi Kami',
            'seo_page_spmb'                      => 'SPMB / PPDB',
        ];

        // Parse each page's JSON into an array
        $pageData = [];
        foreach ($pageList as $key => $label) {
            $pageData[$key] = array_merge(
                ['title' => '', 'description' => '', 'og_image' => ''],
                json_decode($pages[$key] ?? '{}', true) ?? []
            );
        }

        return view('admin.settings.seo', compact('globals', 'pageList', 'pageData'));
    }

    public function updateSeo(Request $request)
    {
        $request->validate([
            'seo_site_name'           => 'required|string|max:100',
            'seo_title_separator'     => 'required|string|max:20',
            'seo_default_description' => 'nullable|string|max:500',
            'seo_default_og_image'    => 'nullable|url|max:500',
            'pages'                   => 'nullable|array',
            'pages.*.title'           => 'nullable|string|max:100',
            'pages.*.description'     => 'nullable|string|max:500',
            'pages.*.og_image'        => 'nullable|url|max:500',
        ]);

        // Global SEO settings
        SiteSetting::set('seo_site_name',           $request->input('seo_site_name', ''),           'seo');
        SiteSetting::set('seo_title_separator',     $request->input('seo_title_separator', ' - '),  'seo');
        SiteSetting::set('seo_default_description', $request->input('seo_default_description', ''), 'seo');
        SiteSetting::set('seo_default_og_image',    $request->input('seo_default_og_image', ''),    'seo');

        // Per-page SEO settings
        foreach ($request->input('pages', []) as $key => $data) {
            // Whitelist allowed page keys to prevent arbitrary key injection
            if (!preg_match('/^seo_page_[a-z0-9_]+$/', $key)) {
                continue;
            }
            SiteSetting::set($key, json_encode([
                'title'       => trim($data['title'] ?? ''),
                'description' => trim($data['description'] ?? ''),
                'og_image'    => trim($data['og_image'] ?? ''),
            ]), 'seo_pages');
        }

        return redirect()->route('admin.settings.seo')->with('success', 'Pengaturan SEO berhasil diperbarui.');
    }
}
