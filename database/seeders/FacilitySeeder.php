<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Perpustakaan Digital',
                'description' => 'Koleksi bacaan fisik dan digital untuk mendukung literasi, riset, dan budaya membaca siswa.',
                'capacity' => '80 siswa',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Laboratorium Komputer',
                'description' => 'Fasilitas komputer modern untuk pembelajaran TIK, coding dasar, dan eksplorasi teknologi.',
                'capacity' => '32 unit',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Lapangan Serbaguna',
                'description' => 'Area aktivitas olahraga dan upacara sekolah yang mendukung pembinaan fisik serta karakter.',
                'capacity' => '2 lapangan',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Ruang Kelas Nyaman',
                'description' => 'Kelas terang, bersih, dan ventilasi baik untuk menciptakan suasana belajar yang fokus dan aman.',
                'capacity' => '24 kelas',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Mushola Sekolah',
                'description' => 'Tempat ibadah yang representatif untuk pembinaan spiritual dan kegiatan keagamaan harian.',
                'capacity' => '120 jamaah',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'UKS & Kesehatan',
                'description' => 'Layanan kesehatan dasar dan ruang istirahat siswa dengan pendampingan guru piket dan petugas.',
                'capacity' => '10 tempat tidur',
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        $names = array_column($data, 'name');
        Facility::whereNotIn('name', $names)->delete();

        foreach ($data as $item) {
            Facility::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
