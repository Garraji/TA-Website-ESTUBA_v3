<?php

namespace Database\Seeders;

use App\Models\CurriculumSubject;
use Illuminate\Database\Seeder;

class CurriculumSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['name' => 'Pendidikan Agama Islam', 'icon' => 'bi bi-book-half', 'description' => 'Membangun pondasi keimanan, ketaqwaan, dan akhlak mulia siswa', 'grade' => 'Kelas 1–6', 'hours_per_week' => '3 Jam/Minggu', 'sort_order' => 1],
            ['name' => 'Pendidikan Pancasila (PKn)', 'icon' => 'bi bi-flag', 'description' => 'Membentuk karakter warga negara yang bertanggung jawab dan cinta tanah air', 'grade' => 'Kelas 1–6', 'hours_per_week' => '2 Jam/Minggu', 'sort_order' => 2],
            ['name' => 'Bahasa Indonesia', 'icon' => 'bi bi-chat-text', 'description' => 'Mengembangkan kemampuan literasi, komunikasi, dan apresiasi sastra', 'grade' => 'Kelas 1–6', 'hours_per_week' => '6 Jam/Minggu', 'sort_order' => 3],
            ['name' => 'Matematika', 'icon' => 'bi bi-calculator', 'description' => 'Melatih berpikir logis, analitis, dan kemampuan pemecahan masalah', 'grade' => 'Kelas 1–6', 'hours_per_week' => '5 Jam/Minggu', 'sort_order' => 4],
            ['name' => 'Ilmu Pengetahuan Alam (IPA)', 'icon' => 'bi bi-brilliance', 'description' => 'Mengembangkan rasa ingin tahu dan pemahaman tentang alam sekitar', 'grade' => 'Kelas 3–6', 'hours_per_week' => '4 Jam/Minggu', 'sort_order' => 5],
            ['name' => 'Ilmu Pengetahuan Sosial (IPS)', 'icon' => 'bi bi-globe', 'description' => 'Memahami lingkungan sosial, sejarah, dan geografi Indonesia', 'grade' => 'Kelas 3–6', 'hours_per_week' => '3 Jam/Minggu', 'sort_order' => 6],
            ['name' => 'Pendidikan Jasmani (PJOK)', 'icon' => 'bi bi-lightning-charge', 'description' => 'Menjaga kebugaran jasmani dan semangat sportivitas siswa', 'grade' => 'Kelas 1–6', 'hours_per_week' => '4 Jam/Minggu', 'sort_order' => 7],
            ['name' => 'Seni Budaya & Prakarya', 'icon' => 'bi bi-palette', 'description' => 'Mengasah kreativitas dan apresiasi seni budaya nusantara', 'grade' => 'Kelas 1–6', 'hours_per_week' => '3 Jam/Minggu', 'sort_order' => 8],
        ];

        foreach ($subjects as $subject) {
            CurriculumSubject::firstOrCreate(['name' => $subject['name']], $subject);
        }
    }
}
