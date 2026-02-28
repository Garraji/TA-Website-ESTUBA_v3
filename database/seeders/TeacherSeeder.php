<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            ['name' => 'Hj. Siti Nurhaliza, S.Pd.', 'subject' => 'Guru Kelas', 'education' => 'S1 PGSD - UPI', 'experience' => '22 Tahun', 'sort_order' => 1],
            ['name' => 'Bapak Drs. Wahyu Santoso', 'subject' => 'Matematika', 'education' => 'S1 Pendidikan Mat. - ITB', 'experience' => '18 Tahun', 'sort_order' => 2],
            ['name' => 'Ibu Rina Marlina, S.Pd.', 'subject' => 'B. Indonesia', 'education' => 'S1 PBSI - UNPAD', 'experience' => '15 Tahun', 'sort_order' => 3],
            ['name' => 'Bapak Eko Prasetyo, S.Pd.', 'subject' => 'PJOK', 'education' => 'S1 Pend. Olahraga - UNJ', 'experience' => '12 Tahun', 'sort_order' => 4],
            ['name' => 'Ibu Dewi Rahayu, S.Ag.', 'subject' => 'PAI', 'education' => 'S1 PAI - UIN SGD', 'experience' => '10 Tahun', 'sort_order' => 5],
            ['name' => 'Bapak Agus Hermawan, S.Pd.', 'subject' => 'IPA', 'education' => 'S1 Pend. IPA - UNNES', 'experience' => '8 Tahun', 'sort_order' => 6],
            ['name' => 'Ibu Fitri Handayani, S.Pd.', 'subject' => 'Guru Kelas', 'education' => 'S1 PGSD - UPI', 'experience' => '14 Tahun', 'sort_order' => 7],
            ['name' => 'Bapak Denny Saputra, S.Pd.', 'subject' => 'Seni Budaya', 'education' => 'S1 Pend. Seni - ISI', 'experience' => '9 Tahun', 'sort_order' => 8],
            ['name' => 'Ibu Yuli Astuti, S.Pd.', 'subject' => 'Guru Kelas', 'education' => 'S1 PGSD - UNTIRTA', 'experience' => '11 Tahun', 'sort_order' => 9],
            ['name' => 'Bapak Rudi Cahyono, S.Kom.', 'subject' => 'TIK', 'education' => 'S1 Teknik Informatika - UNIKOM', 'experience' => '6 Tahun', 'sort_order' => 10],
            ['name' => 'Ibu Neni Suryani, S.Pd.', 'subject' => 'B. Inggris', 'education' => 'S1 Pend. B. Inggris - UNPAD', 'experience' => '13 Tahun', 'sort_order' => 11],
            ['name' => 'Bapak Hendra Gunawan, S.Pd.', 'subject' => 'IPS', 'education' => 'S1 Pend. IPS - UNY', 'experience' => '7 Tahun', 'sort_order' => 12],
            ['name' => 'Ibu Lina Oktaviani, A.Md.', 'subject' => 'Pustakawan', 'education' => 'D3 Ilmu Perpustakaan - UNPAD', 'experience' => '5 Tahun', 'sort_order' => 13],
            ['name' => 'Bapak Sigit Purnomo, S.Pd.', 'subject' => 'Guru Kelas', 'education' => 'S1 PGSD - UPI', 'experience' => '16 Tahun', 'sort_order' => 14],
            ['name' => 'Ibu Ani Sulistyowati, S.Pd.', 'subject' => 'PKn', 'education' => 'S1 Pend. Kewarganegaraan - UNDIP', 'experience' => '20 Tahun', 'sort_order' => 15],
            ['name' => 'Bapak Faisal Rahman, S.Pd.I.', 'subject' => 'PAI', 'education' => 'S1 PAI - IAIN Bandung', 'experience' => '4 Tahun', 'sort_order' => 16],
            ['name' => 'Ibu Ratna Dewi, S.Pd.', 'subject' => 'Guru Kelas', 'education' => 'S1 PGSD - UT', 'experience' => '17 Tahun', 'sort_order' => 17],
            ['name' => 'Bapak Bambang Susilo, S.Pd.', 'subject' => 'Matematika', 'education' => 'S1 Pend. Matematika - UnHAS', 'experience' => '19 Tahun', 'sort_order' => 18],
            ['name' => 'Ibu Sri Wahyuni, S.Pd.', 'subject' => 'Guru Kelas', 'education' => 'S1 PGSD - STIKIP', 'experience' => '10 Tahun', 'sort_order' => 19],
            ['name' => 'Bapak Teguh Prawoto, S.Pd.', 'subject' => 'Pramuka', 'education' => 'S1 Pend. Non Formal - UPI', 'experience' => '25 Tahun', 'sort_order' => 20],
        ];

        foreach ($teachers as $teacher) {
            Teacher::firstOrCreate(
                ['name' => $teacher['name']],
                [...$teacher, 'photo' => null, 'is_active' => true]
            );
        }
    }
}
