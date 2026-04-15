<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\CurriculumSubject;
use App\Models\Schedule;
use App\Services\SeoService;

class AkademikController extends Controller
{
    public function kurikulum()
    {
        $subjects = CurriculumSubject::ordered()->get();

        $ipa = $subjects->first(fn($subject) => preg_match('/\bIPA\b/i', $subject->name) === 1);
        $ips = $subjects->first(fn($subject) => preg_match('/\bIPS\b/i', $subject->name) === 1);

        if ($ipa || $ips) {
            $subjects = $subjects
                ->reject(fn($subject) => preg_match('/\bIPA\b|\bIPS\b/i', $subject->name) === 1)
                ->values();

            $ipasSubject = new CurriculumSubject([
                'name'           => 'Ilmu Pengetahuan Alam dan Sosial (IPAS)',
                'icon'           => $ipa?->icon ?: $ips?->icon ?: 'bi bi-globe',
                'description'    => 'Integrasi pembelajaran sains dan sosial untuk memahami fenomena alam serta kehidupan bermasyarakat secara kontekstual',
                'grade'          => $ipa?->grade ?: $ips?->grade ?: 'Kelas 3–6',
                'hours_per_week' => '5 Jam/Minggu',
                'sort_order'     => min($ipa?->sort_order ?? 999, $ips?->sort_order ?? 999),
            ]);

            $subjects = $subjects
                ->push($ipasSubject)
                ->sortBy('sort_order')
                ->values();
        }

        $seo      = SeoService::forPage('akademik_kurikulum', route('akademik.kurikulum'));
        return view('pages.akademik.kurikulum', compact('subjects', 'seo'));
    }

    public function jadwal()
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        $defaultTimeSlots = [
            '07.00 – 07.35', '07.35 – 08.10', '08.10 – 08.45',
            '08.45 – 09.00', '09.00 – 09.35', '09.35 – 10.10',
            '10.10 – 10.45', '10.45 – 11.00', '11.00 – 11.35',
            '11.50 – 12.25', '12.25 – 13.00',
        ];

        $breakIndexes = [3, 7];

        $subjectColors = [
            'B. Indonesia'  => 'bg-blue-50 text-blue-800 border-blue-300',
            'Matematika'    => 'bg-red-50 text-red-800 border-red-300',
            'IPAS'          => 'bg-green-50 text-green-800 border-green-300',
            'Pend. Pancasila' => 'bg-purple-50 text-purple-800 border-purple-300',
            'PAI'           => 'bg-emerald-50 text-emerald-800 border-emerald-300',
            'PJOK'          => 'bg-orange-50 text-orange-800 border-orange-300',
            'Seni Rupa'     => 'bg-pink-50 text-pink-800 border-pink-300',
            'Seni Ukir'     => 'bg-fuchsia-50 text-fuchsia-800 border-fuchsia-300',
            'B. Inggris'    => 'bg-cyan-50 text-cyan-800 border-cyan-300',
            'B. Jawa'       => 'bg-amber-50 text-amber-800 border-amber-300',
            'Edu Wisata'    => 'bg-lime-50 text-lime-800 border-lime-300',
            "Senam / Jum'at Sehat" => 'bg-teal-50 text-teal-800 border-teal-300',
            'Persiapan & Sholat Dzuhur' => 'bg-indigo-50 text-indigo-800 border-indigo-300',
            'Upacara'       => 'bg-red-50 text-red-800 border-red-200',
            '-'             => 'bg-gray-50 text-gray-400 border-gray-200',
        ];

        $classes = ['1', '2', '3', '4', '5', '6'];

        
        $scheduleRecords = Schedule::orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get()
            ->unique('class_grade')
            ->keyBy('class_grade');

        $timeSlots = $defaultTimeSlots;
        foreach ($classes as $class) {
            $record = $scheduleRecords->get((int) $class);
            if ($record && is_array($record->data) && !empty($record->data)) {
                $timeSlots = array_keys($record->data);
                break;
            }
        }

        $schedules = [];
        $academicYears = [];
        foreach ($classes as $class) {
            $record = $scheduleRecords->get((int) $class);
            $schedules[$class] = $record ? $record->data : [];
            $academicYears[$class] = $record?->academic_year ?? '-';
        }

        $seo = SeoService::forPage('akademik_jadwal', route('akademik.jadwal'));

        return view('pages.akademik.jadwal', compact(
            'days', 'timeSlots', 'breakIndexes', 'subjectColors', 'classes', 'schedules', 'academicYears', 'seo'
        ));
    }

    public function prestasi()
    {
        $achievements = Achievement::orderByDesc('year')->orderByDesc('month')->get();
        $categories   = ['Semua'] + $achievements->pluck('category')->unique()->values()->toArray();
        $years        = ['Semua'] + $achievements->pluck('year')->unique()->sortDesc()->values()->toArray();

        
        $achievementsArray = $achievements->map(fn($a) => [
            'year'        => $a->year,
            'month'       => $a->month,
            'title'       => $a->title,
            'category'    => $a->category,
            'level'       => $a->level,
            'description' => $a->description,
            'date'        => $a->date_label,
            'photo'       => $a->photo_url,
        ])->toArray();

        $seo = SeoService::forPage('akademik_prestasi', route('akademik.prestasi'));

        return view('pages.akademik.prestasi', compact('achievementsArray', 'categories', 'years', 'seo'));
    }
}
