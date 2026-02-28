<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $days      = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $timeSlots = [
            '07.00 – 07.35', '07.35 – 08.10', '08.10 – 08.45',
            '08.45 – 09.20', '09.20 – 09.35', '09.35 – 10.10',
            '10.10 – 10.45', '10.45 – 11.00', '11.00 – 11.35',
            '11.35 – 12.10',
        ];
        $istirahat = ['09.20 – 09.35', '10.45 – 11.00'];

        $classSchedules = [
            1 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Matematika', 'Kamis' => 'PAI', 'Jumat' => 'PJOK'],
                '07.35 – 08.10' => ['Senin' => 'B. Indonesia', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Matematika', 'Kamis' => 'PAI', 'Jumat' => 'PJOK'],
                '08.10 – 08.45' => ['Senin' => 'Matematika', 'Selasa' => 'Matematika', 'Rabu' => 'B. Indonesia', 'Kamis' => 'PKn', 'Jumat' => 'Seni Budaya'],
                '08.45 – 09.20' => ['Senin' => 'Matematika', 'Selasa' => 'PKn', 'Rabu' => 'B. Indonesia', 'Kamis' => 'B. Indonesia', 'Jumat' => 'Seni Budaya'],
                '09.20 – 09.35' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '09.35 – 10.10' => ['Senin' => 'PAI', 'Selasa' => 'Seni Budaya', 'Rabu' => 'PKn', 'Kamis' => 'Matematika', 'Jumat' => '-'],
                '10.10 – 10.45' => ['Senin' => 'PAI', 'Selasa' => 'Seni Budaya', 'Rabu' => 'PKn', 'Kamis' => 'Matematika', 'Jumat' => '-'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '11.00 – 11.35' => ['Senin' => 'PJOK', 'Selasa' => 'B. Indonesia', 'Rabu' => 'PAI', 'Kamis' => '-', 'Jumat' => '-'],
                '11.35 – 12.10' => ['Senin' => 'PJOK', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
            ],
            2 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'Matematika', 'Rabu' => 'B. Indonesia', 'Kamis' => 'PJOK', 'Jumat' => 'PAI'],
                '07.35 – 08.10' => ['Senin' => 'Matematika', 'Selasa' => 'Matematika', 'Rabu' => 'B. Indonesia', 'Kamis' => 'PJOK', 'Jumat' => 'PAI'],
                '08.10 – 08.45' => ['Senin' => 'Matematika', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Matematika', 'Kamis' => 'PKn', 'Jumat' => 'Seni Budaya'],
                '08.45 – 09.20' => ['Senin' => 'PKn', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Matematika', 'Kamis' => 'B. Indonesia', 'Jumat' => 'Seni Budaya'],
                '09.20 – 09.35' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '09.35 – 10.10' => ['Senin' => 'Seni Budaya', 'Selasa' => 'PAI', 'Rabu' => 'PKn', 'Kamis' => 'Matematika', 'Jumat' => '-'],
                '10.10 – 10.45' => ['Senin' => 'Seni Budaya', 'Selasa' => 'PAI', 'Rabu' => 'PKn', 'Kamis' => '-', 'Jumat' => '-'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '11.00 – 11.35' => ['Senin' => 'B. Indonesia', 'Selasa' => 'PJOK', 'Rabu' => 'PAI', 'Kamis' => '-', 'Jumat' => '-'],
                '11.35 – 12.10' => ['Senin' => '-', 'Selasa' => 'PJOK', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
            ],
            3 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'IPA', 'Rabu' => 'Matematika', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PJOK'],
                '07.35 – 08.10' => ['Senin' => 'B. Indonesia', 'Selasa' => 'IPA', 'Rabu' => 'Matematika', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PJOK'],
                '08.10 – 08.45' => ['Senin' => 'Matematika', 'Selasa' => 'B. Indonesia', 'Rabu' => 'IPA', 'Kamis' => 'Matematika', 'Jumat' => 'PAI'],
                '08.45 – 09.20' => ['Senin' => 'Matematika', 'Selasa' => 'IPS', 'Rabu' => 'IPA', 'Kamis' => 'PKn', 'Jumat' => 'PAI'],
                '09.20 – 09.35' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '09.35 – 10.10' => ['Senin' => 'PAI', 'Selasa' => 'Matematika', 'Rabu' => 'IPS', 'Kamis' => 'IPA', 'Jumat' => 'Seni Budaya'],
                '10.10 – 10.45' => ['Senin' => 'IPS', 'Selasa' => 'PKn', 'Rabu' => 'B. Indonesia', 'Kamis' => 'IPA', 'Jumat' => 'Seni Budaya'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '11.00 – 11.35' => ['Senin' => 'PKn', 'Selasa' => 'Seni Budaya', 'Rabu' => 'PAI', 'Kamis' => 'B. Indonesia', 'Jumat' => '-'],
                '11.35 – 12.10' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
            ],
            4 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'B. Indonesia', 'Rabu' => 'IPA', 'Kamis' => 'Matematika', 'Jumat' => 'PJOK'],
                '07.35 – 08.10' => ['Senin' => 'Matematika', 'Selasa' => 'Matematika', 'Rabu' => 'IPA', 'Kamis' => 'Matematika', 'Jumat' => 'PJOK'],
                '08.10 – 08.45' => ['Senin' => 'Matematika', 'Selasa' => 'IPS', 'Rabu' => 'B. Indonesia', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PAI'],
                '08.45 – 09.20' => ['Senin' => 'B. Indonesia', 'Selasa' => 'IPS', 'Rabu' => 'IPS', 'Kamis' => 'IPA', 'Jumat' => 'PAI'],
                '09.20 – 09.35' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '09.35 – 10.10' => ['Senin' => 'IPS', 'Selasa' => 'IPA', 'Rabu' => 'Matematika', 'Kamis' => 'PAI', 'Jumat' => 'Seni Budaya'],
                '10.10 – 10.45' => ['Senin' => 'IPA', 'Selasa' => 'PAI', 'Rabu' => 'PKn', 'Kamis' => 'PKn', 'Jumat' => 'Seni Budaya'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '11.00 – 11.35' => ['Senin' => 'PKn', 'Selasa' => 'B. Indonesia', 'Rabu' => 'PAI', 'Kamis' => 'Seni Budaya', 'Jumat' => '-'],
                '11.35 – 12.10' => ['Senin' => 'B. Inggris', 'Selasa' => 'B. Inggris', 'Rabu' => 'B. Inggris', 'Kamis' => '-', 'Jumat' => '-'],
            ],
            5 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'IPA', 'Rabu' => 'Matematika', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PAI'],
                '07.35 – 08.10' => ['Senin' => 'Matematika', 'Selasa' => 'IPA', 'Rabu' => 'Matematika', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PAI'],
                '08.10 – 08.45' => ['Senin' => 'Matematika', 'Selasa' => 'B. Indonesia', 'Rabu' => 'IPA', 'Kamis' => 'IPS', 'Jumat' => 'PJOK'],
                '08.45 – 09.20' => ['Senin' => 'B. Indonesia', 'Selasa' => 'Matematika', 'Rabu' => 'IPA', 'Kamis' => 'IPS', 'Jumat' => 'PJOK'],
                '09.20 – 09.35' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '09.35 – 10.10' => ['Senin' => 'IPS', 'Selasa' => 'IPS', 'Rabu' => 'B. Indonesia', 'Kamis' => 'Matematika', 'Jumat' => 'Seni Budaya'],
                '10.10 – 10.45' => ['Senin' => 'IPA', 'Selasa' => 'PKn', 'Rabu' => 'IPS', 'Kamis' => 'IPA', 'Jumat' => 'Seni Budaya'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '11.00 – 11.35' => ['Senin' => 'PKn', 'Selasa' => 'B. Inggris', 'Rabu' => 'PAI', 'Kamis' => 'PKn', 'Jumat' => '-'],
                '11.35 – 12.10' => ['Senin' => 'B. Inggris', 'Selasa' => '-', 'Rabu' => 'B. Inggris', 'Kamis' => '-', 'Jumat' => '-'],
            ],
            6 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'Matematika', 'Rabu' => 'B. Indonesia', 'Kamis' => 'IPA', 'Jumat' => 'PAI'],
                '07.35 – 08.10' => ['Senin' => 'Matematika', 'Selasa' => 'Matematika', 'Rabu' => 'B. Indonesia', 'Kamis' => 'IPA', 'Jumat' => 'PAI'],
                '08.10 – 08.45' => ['Senin' => 'Matematika', 'Selasa' => 'IPA', 'Rabu' => 'Matematika', 'Kamis' => 'Matematika', 'Jumat' => 'PJOK'],
                '08.45 – 09.20' => ['Senin' => 'B. Indonesia', 'Selasa' => 'IPA', 'Rabu' => 'IPS', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PJOK'],
                '09.20 – 09.35' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '09.35 – 10.10' => ['Senin' => 'IPS', 'Selasa' => 'B. Indonesia', 'Rabu' => 'IPA', 'Kamis' => 'IPS', 'Jumat' => 'Seni Budaya'],
                '10.10 – 10.45' => ['Senin' => 'IPS', 'Selasa' => 'PKn', 'Rabu' => 'IPA', 'Kamis' => 'PKn', 'Jumat' => 'Seni Budaya'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-'],
                '11.00 – 11.35' => ['Senin' => 'PKn', 'Selasa' => 'B. Inggris', 'Rabu' => 'PAI', 'Kamis' => 'B. Indonesia', 'Jumat' => '-'],
                '11.35 – 12.10' => ['Senin' => 'B. Inggris', 'Selasa' => 'IPS', 'Rabu' => 'B. Inggris', 'Kamis' => '-', 'Jumat' => '-'],
            ],
        ];

        foreach ($classSchedules as $classGrade => $data) {
            Schedule::updateOrCreate(
                ['class_grade' => $classGrade, 'academic_year' => '2024/2025'],
                ['data' => $data]
            );
        }
    }
}
