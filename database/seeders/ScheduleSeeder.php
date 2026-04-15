<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $classSchedules = [
            1 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'PAI', 'Rabu' => 'PJOK', 'Kamis' => 'B. Indonesia', 'Jumat' => "Senam / Jum'at Sehat", 'Sabtu' => 'Matematika'],
                '07.35 – 08.10' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'PAI', 'Rabu' => 'PJOK', 'Kamis' => 'B. Indonesia', 'Jumat' => '-', 'Sabtu' => 'Seni Rupa'],
                '08.10 – 08.45' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'B. Jawa', 'Rabu' => 'Matematika', 'Kamis' => 'PJOK', 'Jumat' => 'Matematika', 'Sabtu' => 'Pend. Pancasila'],
                '08.45 – 09.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '09.00 – 09.35' => ['Senin' => 'B. Jawa', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Matematika', 'Kamis' => 'PJOK', 'Jumat' => 'Matematika', 'Sabtu' => 'B. Indonesia'],
                '09.35 – 10.10' => ['Senin' => 'PAI', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Seni Rupa', 'Kamis' => 'Pend. Pancasila', 'Jumat' => 'B. Indonesia', 'Sabtu' => 'Edu Wisata'],
                '10.10 – 10.45' => ['Senin' => 'PAI', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Seni Rupa', 'Kamis' => 'Pend. Pancasila', 'Jumat' => 'B. Indonesia', 'Sabtu' => '-'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '11.00 – 11.35' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '11.50 – 12.25' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '12.25 – 13.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
            ],
            2 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'PJOK', 'Rabu' => 'PAI', 'Kamis' => 'B. Indonesia', 'Jumat' => "Senam / Jum'at Sehat", 'Sabtu' => 'Pend. Pancasila'],
                '07.35 – 08.10' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'PJOK', 'Rabu' => 'PAI', 'Kamis' => 'B. Indonesia', 'Jumat' => '-', 'Sabtu' => 'B. Indonesia'],
                '08.10 – 08.45' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'PAI', 'Rabu' => 'Seni Rupa', 'Kamis' => 'Pend. Pancasila', 'Jumat' => 'B. Indonesia', 'Sabtu' => 'PJOK'],
                '08.45 – 09.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '09.00 – 09.35' => ['Senin' => 'Matematika', 'Selasa' => 'PAI', 'Rabu' => 'Seni Rupa', 'Kamis' => 'Pend. Pancasila', 'Jumat' => 'B. Indonesia', 'Sabtu' => 'PJOK'],
                '09.35 – 10.10' => ['Senin' => 'Matematika', 'Selasa' => 'B. Indonesia', 'Rabu' => 'B. Jawa', 'Kamis' => 'Matematika', 'Jumat' => 'Matematika', 'Sabtu' => 'Seni Rupa'],
                '10.10 – 10.45' => ['Senin' => 'B. Indonesia', 'Selasa' => 'B. Indonesia', 'Rabu' => 'B. Jawa', 'Kamis' => 'Matematika', 'Jumat' => 'Matematika', 'Sabtu' => 'Edu Wisata'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '11.00 – 11.35' => ['Senin' => 'B. Indonesia', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '11.50 – 12.25' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '12.25 – 13.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
            ],
            3 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'Matematika', 'Rabu' => 'B. Indonesia', 'Kamis' => 'Pend. Pancasila', 'Jumat' => "Senam / Jum'at Sehat", 'Sabtu' => 'PJOK'],
                '07.35 – 08.10' => ['Senin' => 'PAI', 'Selasa' => 'Matematika', 'Rabu' => 'B. Indonesia', 'Kamis' => 'Pend. Pancasila', 'Jumat' => '-', 'Sabtu' => 'PJOK'],
                '08.10 – 08.45' => ['Senin' => 'PAI', 'Selasa' => 'Matematika', 'Rabu' => 'PAI', 'Kamis' => 'IPAS', 'Jumat' => 'B. Indonesia', 'Sabtu' => 'Matematika'],
                '08.45 – 09.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '09.00 – 09.35' => ['Senin' => 'B. Indonesia', 'Selasa' => 'IPAS', 'Rabu' => 'PAI', 'Kamis' => 'IPAS', 'Jumat' => 'B. Indonesia', 'Sabtu' => 'Pend. Pancasila'],
                '09.35 – 10.10' => ['Senin' => 'B. Indonesia', 'Selasa' => 'IPAS', 'Rabu' => 'PJOK', 'Kamis' => 'IPAS', 'Jumat' => 'Matematika', 'Sabtu' => 'Seni Rupa'],
                '10.10 – 10.45' => ['Senin' => 'B. Indonesia', 'Selasa' => 'IPAS', 'Rabu' => 'PJOK', 'Kamis' => 'B. Inggris', 'Jumat' => 'Matematika', 'Sabtu' => 'Edu Wisata'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '11.00 – 11.35' => ['Senin' => 'Persiapan & Sholat Dzuhur', 'Selasa' => 'Persiapan & Sholat Dzuhur', 'Rabu' => 'Persiapan & Sholat Dzuhur', 'Kamis' => 'Persiapan & Sholat Dzuhur', 'Jumat' => 'Persiapan & Sholat Dzuhur', 'Sabtu' => 'Persiapan & Sholat Dzuhur'],
                '11.50 – 12.25' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'B. Jawa', 'Rabu' => 'Seni Rupa', 'Kamis' => 'B. Inggris', 'Jumat' => '-', 'Sabtu' => '-'],
                '12.25 – 13.00' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'B. Jawa', 'Rabu' => 'Seni Rupa', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
            ],
            4 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'B. Inggris', 'Rabu' => 'B. Jawa', 'Kamis' => 'PJOK', 'Jumat' => "Senam / Jum'at Sehat", 'Sabtu' => 'B. Indonesia'],
                '07.35 – 08.10' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'B. Inggris', 'Rabu' => 'B. Jawa', 'Kamis' => 'PJOK', 'Jumat' => '-', 'Sabtu' => 'Matematika'],
                '08.10 – 08.45' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'Matematika', 'Rabu' => 'Matematika', 'Kamis' => 'IPAS', 'Jumat' => 'PAI', 'Sabtu' => 'IPAS'],
                '08.45 – 09.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '09.00 – 09.35' => ['Senin' => 'PJOK', 'Selasa' => 'Matematika', 'Rabu' => 'Matematika', 'Kamis' => 'IPAS', 'Jumat' => 'PAI', 'Sabtu' => 'Pend. Pancasila'],
                '09.35 – 10.10' => ['Senin' => 'PJOK', 'Selasa' => 'Matematika', 'Rabu' => 'Pend. Pancasila', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PAI', 'Sabtu' => 'Seni Ukir'],
                '10.10 – 10.45' => ['Senin' => 'IPAS', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Pend. Pancasila', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PAI', 'Sabtu' => 'Edu Wisata'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '11.00 – 11.35' => ['Senin' => 'Persiapan & Sholat Dzuhur', 'Selasa' => 'Persiapan & Sholat Dzuhur', 'Rabu' => 'Persiapan & Sholat Dzuhur', 'Kamis' => 'Persiapan & Sholat Dzuhur', 'Jumat' => 'Persiapan & Sholat Dzuhur', 'Sabtu' => 'Persiapan & Sholat Dzuhur'],
                '11.50 – 12.25' => ['Senin' => 'IPAS', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Seni Rupa', 'Kamis' => 'B. Indonesia', 'Jumat' => '-', 'Sabtu' => '-'],
                '12.25 – 13.00' => ['Senin' => 'IPAS', 'Selasa' => 'B. Indonesia', 'Rabu' => 'Seni Rupa', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
            ],
            5 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'Matematika', 'Rabu' => 'Matematika', 'Kamis' => 'PAI', 'Jumat' => "Senam / Jum'at Sehat", 'Sabtu' => 'Pend. Pancasila'],
                '07.35 – 08.10' => ['Senin' => 'PJOK', 'Selasa' => 'Matematika', 'Rabu' => 'Matematika', 'Kamis' => 'PAI', 'Jumat' => '-', 'Sabtu' => 'B. Indonesia'],
                '08.10 – 08.45' => ['Senin' => 'PJOK', 'Selasa' => 'Pend. Pancasila', 'Rabu' => 'Matematika', 'Kamis' => 'Pend. Pancasila', 'Jumat' => 'IPAS', 'Sabtu' => 'Matematika'],
                '08.45 – 09.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '09.00 – 09.35' => ['Senin' => 'B. Indonesia', 'Selasa' => 'Pend. Pancasila', 'Rabu' => 'IPAS', 'Kamis' => 'Pend. Pancasila', 'Jumat' => 'IPAS', 'Sabtu' => 'IPAS'],
                '09.35 – 10.10' => ['Senin' => 'B. Indonesia', 'Selasa' => 'B. Jawa', 'Rabu' => 'IPAS', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PJOK', 'Sabtu' => 'Seni Ukir'],
                '10.10 – 10.45' => ['Senin' => 'B. Indonesia', 'Selasa' => 'B. Jawa', 'Rabu' => 'IPAS', 'Kamis' => 'B. Indonesia', 'Jumat' => 'PJOK', 'Sabtu' => 'Edu Wisata'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '11.00 – 11.35' => ['Senin' => 'Persiapan & Sholat Dzuhur', 'Selasa' => 'Persiapan & Sholat Dzuhur', 'Rabu' => 'Persiapan & Sholat Dzuhur', 'Kamis' => 'Persiapan & Sholat Dzuhur', 'Jumat' => 'Persiapan & Sholat Dzuhur', 'Sabtu' => 'Persiapan & Sholat Dzuhur'],
                '11.50 – 12.25' => ['Senin' => 'Seni Rupa', 'Selasa' => 'B. Inggris', 'Rabu' => 'PAI', 'Kamis' => 'B. Indonesia', 'Jumat' => '-', 'Sabtu' => '-'],
                '12.25 – 13.00' => ['Senin' => 'Seni Rupa', 'Selasa' => 'B. Inggris', 'Rabu' => 'PAI', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
            ],
            6 => [
                '07.00 – 07.35' => ['Senin' => 'Upacara', 'Selasa' => 'B. Inggris', 'Rabu' => 'IPAS', 'Kamis' => 'Pend. Pancasila', 'Jumat' => "Senam / Jum'at Sehat", 'Sabtu' => 'Pend. Pancasila'],
                '07.35 – 08.10' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'B. Inggris', 'Rabu' => 'IPAS', 'Kamis' => 'Pend. Pancasila', 'Jumat' => '-', 'Sabtu' => 'B. Indonesia'],
                '08.10 – 08.45' => ['Senin' => 'Pend. Pancasila', 'Selasa' => 'PJOK', 'Rabu' => 'IPAS', 'Kamis' => 'PAI', 'Jumat' => 'PJOK', 'Sabtu' => 'IPAS'],
                '08.45 – 09.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '09.00 – 09.35' => ['Senin' => 'B. Indonesia', 'Selasa' => 'PJOK', 'Rabu' => 'Matematika', 'Kamis' => 'PAI', 'Jumat' => 'PJOK', 'Sabtu' => 'Matematika'],
                '09.35 – 10.10' => ['Senin' => 'B. Indonesia', 'Selasa' => 'PAI', 'Rabu' => 'Matematika', 'Kamis' => 'B. Indonesia', 'Jumat' => 'IPAS', 'Sabtu' => 'Seni Ukir'],
                '10.10 – 10.45' => ['Senin' => 'B. Indonesia', 'Selasa' => 'PAI', 'Rabu' => 'Matematika', 'Kamis' => 'B. Indonesia', 'Jumat' => 'IPAS', 'Sabtu' => 'Edu Wisata'],
                '10.45 – 11.00' => ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
                '11.00 – 11.35' => ['Senin' => 'Persiapan & Sholat Dzuhur', 'Selasa' => 'Persiapan & Sholat Dzuhur', 'Rabu' => 'Persiapan & Sholat Dzuhur', 'Kamis' => 'Persiapan & Sholat Dzuhur', 'Jumat' => 'Persiapan & Sholat Dzuhur', 'Sabtu' => 'Persiapan & Sholat Dzuhur'],
                '11.50 – 12.25' => ['Senin' => 'B. Jawa', 'Selasa' => 'Matematika', 'Rabu' => 'Seni Rupa', 'Kamis' => 'B. Indonesia', 'Jumat' => '-', 'Sabtu' => '-'],
                '12.25 – 13.00' => ['Senin' => 'B. Jawa', 'Selasa' => 'Matematika', 'Rabu' => 'Seni Rupa', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-'],
            ],
        ];

        foreach ($classSchedules as $classGrade => $data) {
            Schedule::updateOrCreate(
                ['class_grade' => $classGrade, 'academic_year' => '2025/2026'],
                ['data' => $data]
            );
        }
    }
}
