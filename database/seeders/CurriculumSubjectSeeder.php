<?php

namespace Database\Seeders;

use App\Models\CurriculumSubject;
use Illuminate\Database\Seeder;

class CurriculumSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['name' => 'PAI', 'icon' => 'bi bi-book-half', 'description' => 'Membangun pondasi keimanan, ketaqwaan, dan akhlak mulia siswa', 'grade' => 'Kelas 1–6', 'hours_per_week' => '3 Jam/Minggu', 'sort_order' => 1],
            ['name' => 'Pend. Pancasila', 'icon' => 'bi bi-flag', 'description' => 'Membentuk karakter warga negara yang bertanggung jawab dan cinta tanah air', 'grade' => 'Kelas 1–6', 'hours_per_week' => '2 Jam/Minggu', 'sort_order' => 2],
            ['name' => 'B. Indonesia', 'icon' => 'bi bi-chat-text', 'description' => 'Mengembangkan kemampuan literasi, komunikasi, dan apresiasi sastra', 'grade' => 'Kelas 1–6', 'hours_per_week' => '6 Jam/Minggu', 'sort_order' => 3],
            ['name' => 'Matematika', 'icon' => 'bi bi-calculator', 'description' => 'Melatih berpikir logis, analitis, dan kemampuan pemecahan masalah', 'grade' => 'Kelas 1–6', 'hours_per_week' => '5 Jam/Minggu', 'sort_order' => 4],
            ['name' => 'IPAS', 'icon' => 'bi bi-globe', 'description' => 'Integrasi pembelajaran sains dan sosial untuk memahami fenomena alam serta kehidupan bermasyarakat', 'grade' => 'Kelas 3–6', 'hours_per_week' => '5 Jam/Minggu', 'sort_order' => 5],
            ['name' => 'PJOK', 'icon' => 'bi bi-lightning-charge', 'description' => 'Menjaga kebugaran jasmani dan semangat sportivitas siswa', 'grade' => 'Kelas 1–6', 'hours_per_week' => '4 Jam/Minggu', 'sort_order' => 6],
            ['name' => 'B. Jawa', 'icon' => 'bi bi-translate', 'description' => 'Penguatan kemampuan berbahasa daerah serta pelestarian budaya lokal', 'grade' => 'Kelas 1–6', 'hours_per_week' => '2 Jam/Minggu', 'sort_order' => 7],
            ['name' => 'B. Inggris', 'icon' => 'bi bi-chat-square-text', 'description' => 'Pengenalan komunikasi bahasa Inggris dasar secara kontekstual', 'grade' => 'Kelas 3–6', 'hours_per_week' => '2 Jam/Minggu', 'sort_order' => 8],
            ['name' => 'Seni Rupa', 'icon' => 'bi bi-palette', 'description' => 'Mengasah kreativitas visual dan ekspresi artistik siswa', 'grade' => 'Kelas 1–6', 'hours_per_week' => '2 Jam/Minggu', 'sort_order' => 9],
            ['name' => 'Seni Ukir', 'icon' => 'bi bi-brush', 'description' => 'Mengembangkan keterampilan motorik halus melalui karya seni ukir dasar', 'grade' => 'Kelas 4–6', 'hours_per_week' => '1 Jam/Minggu', 'sort_order' => 10],
            ['name' => 'Edu Wisata', 'icon' => 'bi bi-tree', 'description' => 'Pembelajaran kontekstual melalui kegiatan edukatif di luar kelas', 'grade' => 'Kelas 1–6', 'hours_per_week' => '1 Jam/Minggu', 'sort_order' => 11],
        ];

        $subjectNames = array_column($subjects, 'name');

        foreach ($subjects as $subject) {
            CurriculumSubject::updateOrCreate(['name' => $subject['name']], $subject);
        }

        CurriculumSubject::whereNotIn('name', $subjectNames)->delete();
    }
}
